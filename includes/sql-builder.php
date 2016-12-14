<?php

/*
Copyright (C) 2016 Pimwick, LLC

This program is free software; you can redistribute it and/or
modify it under the terms of the GNU General Public License
as published by the Free Software Foundation; either version 2
of the License, or (at your option) any later version.

This program is distributed in the hope that it will be useful,
but WITHOUT ANY WARRANTY; without even the implied warranty of
MERCHANTABILITY or FITNESS FOR A PARTICULAR PURPOSE.  See the
GNU General Public License for more details.

You should have received a copy of the GNU General Public License
along with this program; if not, write to the Free Software
Foundation, Inc., 51 Franklin Street, Fifth Floor, Boston, MA  02110-1301, USA.
*/

if ( ! class_exists( 'PWBE_SQL_Builder' ) ) :

final class PWBE_SQL_Builder {

	const MAX_RESULTS = 500000;

	public function get_products( $post ) {
		global $wpdb;

		$wpdb->show_errors();

		$common_fields = "
			post.ID AS post_id,
			post.post_content AS post_content,
			sku.meta_value AS _sku,
			regular_price.meta_value AS _regular_price,
			COALESCE(NULLIF(tax_status.meta_value, ''), 'taxable') AS _tax_status,
			COALESCE(tax_class.meta_value, '" . PW_Bulk_Edit::NULL . "') AS _tax_class,
			COALESCE(NULLIF(manage_stock.meta_value, ''), 'no') AS _manage_stock,
			CAST(stock.meta_value AS SIGNED) AS _stock,
			COALESCE(NULLIF(backorders.meta_value, ''), 'no') AS _backorders,
			COALESCE(NULLIF(stock_status.meta_value, ''), 'instock') AS _stock_status,
			COALESCE(NULLIF(visibility.meta_value, ''), '" . apply_filters( 'woocommerce_product_visibility_default' , 'visible' ) . "') AS _visibility,
			COALESCE(NULLIF(featured.meta_value, ''), 'no') AS _featured,
			post.post_status AS post_status,
			parent.ID AS parent_post_id,
			parent.post_title AS post_title
		";
		$common_fields = apply_filters( 'pwbe_common_fields', $common_fields );

		$common_joins = "
			LEFT JOIN
				{$wpdb->postmeta} AS sku ON (sku.post_id = post.ID AND sku.meta_key = '_sku')
			LEFT JOIN
				{$wpdb->postmeta} AS regular_price ON (regular_price.post_id = post.ID AND regular_price.meta_key = '_regular_price')
			LEFT JOIN
				{$wpdb->postmeta} AS tax_status ON (tax_status.post_id = post.ID AND tax_status.meta_key = '_tax_status')
			LEFT JOIN
				{$wpdb->postmeta} AS tax_class ON (tax_class.post_id = post.ID AND tax_class.meta_key = '_tax_class')
			LEFT JOIN
				{$wpdb->postmeta} AS manage_stock ON (manage_stock.post_id = post.ID AND manage_stock.meta_key = '_manage_stock')
			LEFT JOIN
				{$wpdb->postmeta} AS stock ON (stock.post_id = post.ID AND stock.meta_key = '_stock')
			LEFT JOIN
				{$wpdb->postmeta} AS backorders ON (backorders.post_id = post.ID AND backorders.meta_key = '_backorders')
			LEFT JOIN
				{$wpdb->postmeta} AS stock_status ON (stock_status.post_id = post.ID AND stock_status.meta_key = '_stock_status')
			LEFT JOIN
				{$wpdb->postmeta} AS featured ON (featured.post_id = post.ID AND featured.meta_key = '_featured')
			LEFT JOIN
				{$wpdb->postmeta} AS visibility ON (visibility.post_id = post.ID AND visibility.meta_key = '_visibility')
		";
		$common_joins = apply_filters( 'pwbe_common_joins', $common_joins );

		$common_where = $this->build_where_clause( '-0', $post['main_group_type'], $post );
		$common_where = apply_filters( 'pwbe_common_where', $common_where );

		$wpdb->query("DROP TABLE IF EXISTS pwbe_variations");
		$wpdb->query("CREATE TEMPORARY TABLE pwbe_variations (post_id INT, parent_post_id INT)");
		$wpdb->query("
			INSERT INTO pwbe_variations
				SELECT
					DISTINCT
					post.ID AS post_id,
					parent.ID AS parent_post_id
				FROM
					{$wpdb->posts} AS post
				JOIN
					{$wpdb->posts} AS parent ON (parent.ID = post.post_parent)
				$common_joins
				WHERE
					post.post_type = 'product_variation'
					AND ($common_where)
		");

		$wpdb->query("DROP TABLE IF EXISTS pwbe_products");
		$wpdb->query("CREATE TEMPORARY TABLE pwbe_products (post_id INT)");
		$wpdb->query("
			INSERT INTO pwbe_products
				SELECT
					DISTINCT
					post.ID AS post_id
				FROM
					{$wpdb->posts} AS post
				JOIN
					{$wpdb->posts} AS parent ON (parent.ID = post.ID)
				$common_joins
				WHERE
					post.post_type = 'product'
					AND (
						($common_where)
						OR post.ID IN (SELECT parent_post_id FROM pwbe_variations)
					)
		");

		// Set the time limit to a high value (3 hours = 10,800 seconds).
		set_time_limit( 10800 );

		$wpdb->query("SET SQL_BIG_SELECTS=1");

		$products = $wpdb->get_results("
			SELECT
				DISTINCT
				(
					SELECT
						terms.slug
					FROM
						`{$wpdb->term_relationships}` AS term_relationships
					JOIN
						`{$wpdb->term_taxonomy}` AS term_taxonomy ON (term_taxonomy.term_taxonomy_id = term_relationships.term_taxonomy_id)
					JOIN
						`{$wpdb->terms}` AS terms ON (terms.term_id = term_taxonomy.term_id)
					WHERE
						term_relationships.object_id = post.ID
						AND term_taxonomy.taxonomy = 'product_type'
					LIMIT 1
				) AS product_type,
				$common_fields
			FROM
				pwbe_products
			JOIN
				{$wpdb->posts} AS post ON (post.ID = pwbe_products.post_id)
			JOIN
				{$wpdb->posts} AS parent ON (parent.ID = post.ID)
			LEFT JOIN
				{$wpdb->posts} AS variation ON (variation.post_parent = post.ID AND variation.post_type = 'product_variation')
			$common_joins
			WHERE
				post.post_type = 'product'

			UNION ALL

			SELECT
				DISTINCT
				'variation' AS product_type,
				$common_fields
			FROM
				pwbe_variations
			JOIN
				{$wpdb->posts} AS post ON (post.ID = pwbe_variations.post_id)
			JOIN
				{$wpdb->posts} AS parent ON (parent.ID = post.post_parent)
			$common_joins
			WHERE
				post.post_type = 'product_variation'
				AND (
					SELECT
						terms.slug
					FROM
						`{$wpdb->term_relationships}` AS term_relationships
					JOIN
						`{$wpdb->term_taxonomy}` AS term_taxonomy ON (term_taxonomy.term_taxonomy_id = term_relationships.term_taxonomy_id)
					JOIN
						`{$wpdb->terms}` AS terms ON (terms.term_id = term_taxonomy.term_id)
					WHERE
						term_relationships.object_id = post.post_parent
						AND term_taxonomy.taxonomy = 'product_type'
					LIMIT 1
				) != 'simple'

			ORDER BY
				" . $this->build_order_by( $post ) . "
			LIMIT
				" . PWBE_SQL_Builder::MAX_RESULTS . "
		");

		$wpdb->hide_errors();

		return apply_filters( 'pwbe_filter_products', $products );
	}

	public static function get_filter_criteria() {
		global $wpdb;

		$filter_types = array(
			'Category'			=> array( 'value' => 'categories', 'type' => 'categories' ),
			'Description'		=> array( 'value' => 'post_content', 'type' => 'string' ),
			'Product Name'		=> array( 'value' => 'post_title', 'type' => 'string' ),
			'Regular Price'		=> array( 'value' => 'regular_price', 'type' => 'currency' ),
			'Sale Price'		=> array( 'value' => 'sale_price', 'type' => 'currency' ),
			'SKU'				=> array( 'value' => 'sku', 'type' => 'string' ),
			'Tag'				=> array( 'value' => 'tags', 'type' => 'tags' )
		);

		// Add any Attributes
		foreach ( wc_get_attribute_taxonomies() as $attribute ) {
			$name = $attribute->attribute_label;
			$value = wc_attribute_taxonomy_name( $attribute->attribute_name );

			$filter_types[$name] = array( 'value' => $value, 'type' => 'attributes' );
		}

		ksort( $filter_types );

		return $filter_types;
	}

	public static function get_product_columns() {

		$product_columns[] = array(
			'name' => 'Product Name',
			'type' => 'text',
			'table' => 'post',
			'field' => 'post_title',
			'readonly' => 'false',
			'visibility' => 'parent',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'Product Description',
			'type' => 'textarea',
			'table' => 'post',
			'field' => 'post_content',
			'readonly' => 'false',
			'visibility' => 'both',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'SKU',
			'type' => 'text',
			'table' => 'meta',
			'field' => '_sku',
			'readonly' => 'false',
			'visibility' => 'both',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'Regular Price',
			'type' => 'currency',
			'table' => 'meta',
			'field' => '_regular_price',
			'readonly' => 'false',
			'visibility' => 'variation',
			'sortable' => 'true'
		);

		if ( wc_tax_enabled() ) {
			$product_columns[] = array(
				'name' => 'Tax Status',
				'type' => 'select',
				'table' => 'meta',
				'field' => '_tax_status',
				'readonly' => 'false',
				'visibility' => 'parent',
				'sortable' => 'true'
			);

			$product_columns[] = array(
				'name' => 'Tax Class',
				'type' => 'select',
				'table' => 'meta',
				'field' => '_tax_class',
				'readonly' => 'false',
				'visibility' => 'both',
				'sortable' => 'true'
			);
		}

		if ( 'yes' === get_option( 'woocommerce_manage_stock' ) ) {
			$product_columns[] = array(
				'name' => 'Manage Stock',
				'type' => 'checkbox',
				'table' => 'meta',
				'field' => '_manage_stock',
				'readonly' => 'false',
				'visibility' => 'both',
				'sortable' => 'true'
			);

			$product_columns[] = array(
				'name' => 'Stock Quantity',
				'type' => 'number',
				'table' => 'meta',
				'field' => '_stock',
				'readonly' => 'false',
				'visibility' => 'both',
				'sortable' => 'true'
			);

			$product_columns[] = array(
				'name' => 'Allow Backorders?',
				'type' => 'select',
				'table' => 'meta',
				'field' => '_backorders',
				'readonly' => 'false',
				'visibility' => 'both',
				'sortable' => 'true'
			);

			$product_columns[] = array(
				'name' => 'Stock Status',
				'type' => 'select',
				'table' => 'meta',
				'field' => '_stock_status',
				'readonly' => 'false',
				'visibility' => 'variation',
				'sortable' => 'true'
			);
		}

		$product_columns[] = array(
			'name' => 'Catalog Visibility',
			'type' => 'select',
			'table' => 'meta',
			'field' => '_visibility',
			'readonly' => 'false',
			'visibility' => 'parent',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'Featured',
			'type' => 'checkbox',
			'table' => 'meta',
			'field' => '_featured',
			'readonly' => 'false',
			'visibility' => 'parent',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'Status',
			'type' => 'select',
			'table' => 'post',
			'field' => 'post_status',
			'readonly' => 'false',
			'visibility' => 'parent',
			'sortable' => 'true'
		);

		$product_columns[] = array(
			'name' => 'ID',
			'type' => 'number',
			'table' => 'post',
			'field' => 'post_id',
			'readonly' => 'true',
			'visibility' => 'both',
			'sortable' => 'true'
		);

		return apply_filters( 'pwbe_product_columns', $product_columns );
	}

	private function build_where_clause( $suffix, $group_type, $fields ) {
		global $wpdb;

		$sql = "(";

		// Inside each group, loop through the nested statements.
		for ($row_index = 0; $row_index < count( $fields['row'] ); $row_index++ ) {

			$field_name = '';
			$filter_type = '';
			$field_value = '';
			$field_value2 = '';

			if ( isset ( $fields[$row_index . 'filter_name' . $suffix] ) ) {
				$field_name = $fields[$row_index . 'filter_name' . $suffix];
			}

			if ( isset ( $fields[$row_index . 'filter_type' . $suffix] ) ) {
				$filter_type = $fields[$row_index . 'filter_type' . $suffix];
			}

			// Value is either filter_value or filter_select.
			if ( isset( $fields[$row_index . 'filter_value' . $suffix] ) ) {
				$field_value = $fields[$row_index . 'filter_value' . $suffix];

				// Value2 is optional
				if ( isset( $fields[$row_index . 'filter_value2' . $suffix] ) ) {
					$field_value2 = $fields[$row_index . 'filter_value2' . $suffix];
				}

			} else if ( isset( $fields[$row_index . 'filter_select' . $suffix] ) ) {
				$field_value = $fields[$row_index . 'filter_select' . $suffix];
			}

			switch ( $field_name ) {
				case 'pwbe_and':
				case 'pwbe_or':
					$row_sql .= $this->build_where_clause( "$suffix-$row_index", $field_name, $fields );
				break;

				case 'categories':
				case 'tags':
					$row_sql .= $this->terms_search( 'terms.term_taxonomy_id', $filter_type, $field_value );
				break;

				case 'post_content':
					$row_sql .= $this->string_search( 'parent.post_content', $filter_type, $field_value );
				break;

				case 'post_title':
					$row_sql .= $this->string_search( 'parent.post_title', $filter_type, $field_value );
				break;

				case 'regular_price':
					$row_sql .= $this->numeric_search( 'regular_price.meta_value', $filter_type, $field_value, $field_value2 );
				break;

				case 'sale_price':
					$row_sql .= $this->numeric_search( 'sale_price.meta_value', $filter_type, $field_value, $field_value2 );
				break;

				case 'post_excerpt':
					$row_sql .= $this->string_search( 'parent.post_exerpt', $filter_type, $field_value );
				break;

				case 'sku':
					$row_sql .= $this->string_search( 'sku.meta_value', $filter_type, $field_value );
				break;

				default:
					if ( substr( $field_name, 0, 3 ) == 'pa_' ) {

						$row_sql .= $this->attributes_search( $field_name, $filter_type, $field_value );

					} else {
						if ( $group_type == 'pwbe_and' ) {
							$row_sql .= " 1 = 1 ";

						} else if ( $group_type == 'pwbe_or' ) {
							$row_sql .= " 1 != 1  ";
						}
					}
				break;
			}

			$sql .= apply_filters( 'pwbe_where_clause', $row_sql, $field_name, $filter_type, $field_value, $field_value2, $group_type );

			if ( $group_type == 'pwbe_and' ) {
				$sql .= " AND ";

			} else if ( $group_type == 'pwbe_or' ) {
				$sql .= " OR  ";
			}
		}

		// Yank the trailing AND/OR.
		$sql = substr($sql, 0, -5);

		$sql .= ") ";

		return $sql;
	}

	private function string_search( $field_name, $filter_type, $value ) {
		global $wpdb;

		switch( $filter_type ) {
			case 'is':
				return $wpdb->prepare("$field_name = %s", $value);
			break;

			case 'is not':
				return $wpdb->prepare("$field_name != %s", $value);
			break;

			case 'contains':
				return $wpdb->prepare("$field_name LIKE %s", '%' . $value . '%');
			break;

			case 'does not contain':
				return $wpdb->prepare("$field_name NOT LIKE %s", '%' . $value . '%');
			break;

			case 'begins with':
				return $wpdb->prepare("$field_name LIKE %s", $value . '%');
			break;

			case 'ends with':
				return $wpdb->prepare("$field_name LIKE %s", '%' . $value);
			break;
		}
	}

	private function numeric_search( $field_name, $filter_type, $value, $value2 ) {
		global $wpdb;

		//$field_sql = "$field_name IS NOT NULL AND $field_name != '' AND CAST($field_name AS DECIMAL(12, 2))";
		$field_sql = "$field_name IS NOT NULL AND $field_name != '' AND $field_name";

		switch( $filter_type ) {
			case 'is':
				return $wpdb->prepare("$field_sql = %f", $value);
			break;

			case 'is not':
				return $wpdb->prepare("$field_sql != %f", $value);
			break;

			case 'is greater than':
				return $wpdb->prepare("$field_sql > %f", $value);
			break;

			case 'is less than':
				return $wpdb->prepare("$field_sql < %f", $value);
			break;

			case 'is in the range':
				return $wpdb->prepare("($field_sql >= %f AND CAST($field_name AS DECIMAL(12, 2)) <= %f)", $value, $value2);
			break;
		}
	}

	private function terms_search( $field_name, $filter_type, $values ) {
		global $wpdb;

		$placeholders = implode( ', ', array_fill( 0, count( $values ), '%d' ) );

		switch( $filter_type ) {
			case 'is any of':
			case 'is none of':
				$negator = ( $filter_type == 'is none of' ) ? 'NOT' : '';
				return $wpdb->prepare("$negator EXISTS (SELECT 1 FROM {$wpdb->term_relationships} AS terms WHERE terms.object_id = parent.ID AND $field_name IN ($placeholders))", $values);
			break;

			case 'is all of':
				array_push( $values, count($values) );
				return $wpdb->prepare("(SELECT COUNT(*) FROM {$wpdb->term_relationships} AS terms WHERE terms.object_id = parent.ID AND $field_name IN ($placeholders)) = %d", $values );
			break;

		}
	}

	private function attributes_search( $field_name, $filter_type, $values ) {
		global $wpdb;

		$term_ids = implode( ', ', array_fill( 0, count( $values ), '%d' ) );

		switch( $filter_type ) {
			case 'is any of':
			case 'is none of':
				$negator = ( $filter_type == 'is none of' ) ? 'NOT' : '';
				$simple_attribute = $wpdb->prepare("
					post.post_type != 'product_variation' AND (
						$negator EXISTS (
							SELECT 1
							FROM {$wpdb->term_relationships} AS r
							JOIN {$wpdb->term_taxonomy} AS t ON (t.term_taxonomy_id = r.term_taxonomy_id AND t.term_id IN ($term_ids))
							WHERE r.object_id = post.ID
						)
					)
				",
				$values);

				array_unshift( $values, wc_variation_attribute_name( $field_name ) );
				$variable_attribute = $wpdb->prepare("
					post.post_type = 'product_variation' AND (
						$negator EXISTS (
							SELECT 1
							FROM {$wpdb->postmeta} AS m
							WHERE
								m.post_id = post.ID
								AND m.meta_key = %s
								AND m.meta_value IN (SELECT t.slug FROM {$wpdb->terms} AS t WHERE t.term_id IN ($term_ids))
						)
					)
				",
				$values);

				return "($simple_attribute OR $variable_attribute)";
			break;

		}
	}

	private function build_order_by( $post ) {
		$order_by = 'post_title';

		if ( !empty( $post['order_by'] ) ) {
			foreach ( $this->get_product_columns() as $column ) {
				if ( $column['field'] === $post['order_by'] ) {
					$order_by = $column['field'];
					break;
				}
			}
		}

		if ( !empty( $post['order_by_desc'] ) ) {
			$order_by .= ' DESC';
		}

		$order_by .= ', post_title, parent_post_id, CASE WHEN product_type = \'variation\' THEN 1 ELSE 0 END';

		return $order_by;
	}
}

endif;

?>