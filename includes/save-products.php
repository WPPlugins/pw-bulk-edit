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

if ( ! class_exists( 'PWBE_Save_Products' ) ) :

final class PWBE_Save_Products {

	public function save( $products ) {
		global $wpdb;

		$wpdb->show_errors();

		$columns = PWBE_SQL_Builder::get_product_columns();

		$full_update_product_ids = array();

		foreach( $products as $product ) {

			// Reset the time limit for each product to give time to process everything.
			set_time_limit( 60 );

			$table = $this->get_table_name( $columns, $product['field'] );

			if ( $table == 'post' ) {
				$update_query = $wpdb->prepare( "UPDATE {$wpdb->posts} SET $product[field] = %s WHERE ID = %d", $product['value'], $product['post_id'] );
				if ( $wpdb->last_error !== '' ) { $wpdb->print_error(); return 'failure'; }

				$wpdb->query( $update_query );
				if ( $wpdb->last_error !== '' ) { $wpdb->print_error(); return 'failure'; }

			} else if ( $table == 'meta' ) {
				if ( $product['value'] == PW_Bulk_Edit::NULL ) {
					delete_post_meta( $product['post_id'], $product['field'] );
				} else {
					update_post_meta( $product['post_id'], $product['field'], $product['value'] );
				}

				if ( $product['field'] == '_regular_price' ) {
					if ( strpos($product['product_type'], 'subscription') !== false ) {
						update_post_meta( 'post', $product['post_id'], '_subscription_price', $product['value'] );
					}
				}

				// Keep track of any products whose prices or sale dates have changed. We'll need to reprocess them.
				if ( in_array( $product['field'], array( '_regular_price', '_sale_price', '_sale_price_dates_from', '_sale_price_dates_to' ) ) ) {
					if ( !in_array( $product['post_id'], $full_update_product_ids ) ) {
						$full_update_product_ids[] = $product['post_id'];
					}
				}
			}

			if ( $product['post_id'] != $product['parent_post_id'] ) {
				WC_Product_Variable::sync( $product['parent_post_id'] );
				WC_Product_Variable::sync_stock_status( $product['parent_post_id'] );
			}

			wc_delete_product_transients( $product['post_id'] );
		}

		if ( !empty( $full_update_product_ids ) ) {
			//
			// Ensure product price is accurate for any changed prices.
			//
			$placeholders = implode( ', ', array_fill( 0, count( $full_update_product_ids ), '%d' ) );
			$where_clause = $wpdb->prepare( "post.ID IN ($placeholders) ", $full_update_product_ids );
			if ( $wpdb->last_error !== '' ) { $wpdb->print_error(); return 'failure'; }

			$price_changes = $wpdb->get_results("
				SELECT
					post.ID,
					regular_price.meta_value AS _regular_price,
					sale_price.meta_value AS _sale_price,
					sale_price_dates_from.meta_value AS _sale_price_dates_from,
					sale_price_dates_to.meta_value AS _sale_price_dates_to
				FROM
					{$wpdb->posts} AS post
				LEFT JOIN
					{$wpdb->postmeta} AS regular_price ON (regular_price.post_id = post.ID AND regular_price.meta_key = '_regular_price')
				LEFT JOIN
					{$wpdb->postmeta} AS sale_price ON (sale_price.post_id = post.ID AND sale_price.meta_key = '_sale_price')
				LEFT JOIN
					{$wpdb->postmeta} AS sale_price_dates_from ON (sale_price_dates_from.post_id = post.ID AND sale_price_dates_from.meta_key = '_sale_price_dates_from')
				LEFT JOIN
					{$wpdb->postmeta} AS sale_price_dates_to ON (sale_price_dates_to.post_id = post.ID AND sale_price_dates_to.meta_key = '_sale_price_dates_to')
				WHERE
					$where_clause
			");
			if ( $wpdb->last_error !== '' ) { $wpdb->print_error(); return 'failure'; }

			foreach ( $price_changes as $pc ) {
				$this->save_product_price(
					$pc->ID,
					$pc->_regular_price,
					$pc->_sale_price,
					$pc->_sale_price_dates_from ? date_i18n( 'Y-m-d', $pc->_sale_price_dates_from ) : '',
					$pc->_sale_price_dates_to ? date_i18n( 'Y-m-d', $pc->_sale_price_dates_to ) : ''
				);
			}
		}

		$wpdb->hide_errors();

		return 'success';
	}

	function get_table_name( $columns, $field ) {
		foreach ( $columns as $column ) {
			if ( $column['field'] === $field ) {
				return $column['table'];
			}
		}

		return null;
	}

	function save_product_price( $product_id, $regular_price, $sale_price = '', $date_from = '', $date_to = '' ) {
		$product_id    = absint( $product_id );
		$regular_price = wc_format_decimal( $regular_price );
		$sale_price    = $sale_price === '' ? '' : wc_format_decimal( $sale_price );
		$date_from     = wc_clean( $date_from );
		$date_to       = wc_clean( $date_to );

		update_post_meta( $product_id, '_regular_price', $regular_price );
		update_post_meta( $product_id, '_sale_price', $sale_price );

		// Save Dates
		update_post_meta( $product_id, '_sale_price_dates_from', $date_from ? strtotime( $date_from ) : '' );
		update_post_meta( $product_id, '_sale_price_dates_to', $date_to ? strtotime( $date_to ) : '' );

		if ( $date_to && ! $date_from ) {
			$date_from = strtotime( 'NOW', current_time( 'timestamp' ) );
			update_post_meta( $product_id, '_sale_price_dates_from', $date_from );
		}

		// Update price if on sale
		if ( '' !== $sale_price && '' === $date_to && '' === $date_from ) {
			update_post_meta( $product_id, '_price', $sale_price );
		} else {
			update_post_meta( $product_id, '_price', $regular_price );
		}

		if ( '' !== $sale_price && $date_from && strtotime( $date_from ) < strtotime( 'NOW', current_time( 'timestamp' ) ) ) {
			update_post_meta( $product_id, '_price', $sale_price );
		}

		if ( $date_to && strtotime( $date_to ) < strtotime( 'NOW', current_time( 'timestamp' ) ) ) {
			update_post_meta( $product_id, '_price', $regular_price );
			update_post_meta( $product_id, '_sale_price_dates_from', '' );
			update_post_meta( $product_id, '_sale_price_dates_to', '' );
		}
	}
}

endif;

?>