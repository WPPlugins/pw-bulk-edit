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

		$columns = PWBE_SQL_Builder::get_product_columns();

		foreach( $products as $product ) {
			$table = $this->get_table_name( $columns, $product['field'] );

			if ( $table == 'post' ) {
				$wpdb->query( $wpdb->prepare( "UPDATE {$wpdb->posts} SET $product[field] = %s WHERE ID = %d", $product['value'], $product['post_id'] ) );

			} else if ( $table == 'meta' ) {
				if ( $product['value'] == PW_Bulk_Edit::NULL ) {
					delete_metadata( 'post', $product['post_id'], $product['field'] );
				} else {
					update_metadata( 'post', $product['post_id'], $product['field'], $product['value'] );
				}
			}
		}
	}

	function get_table_name( $columns, $field ) {
		foreach ( $columns as $column ) {
			if ( $column['field'] === $field ) {
				return $column['table'];
			}
		}

		return null;
	}
}

endif;

?>