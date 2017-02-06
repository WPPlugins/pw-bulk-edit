<div id="pwbe-results-container">
<?php
	$product_columns = PWBE_SQL_Builder::get_product_columns();

	if ( count($products) > 0 ) {
		?>
		<p class="pwbe-results-buttons">
			<button id="pwbe-product-save-button" class="button button-primary" title="Save Products" disabled="disabled"><i class='fa fa-floppy-o fa-fw' aria-hidden='true'></i> Save Changes</button>
			<button id="pwbe-product-undo-button" class="button button-secondary pwbe-product-undo-button" title="Undo" disabled="disabled"><i class='fa fa-undo fa-fw' aria-hidden='true'></i></button>
			<button id="pwbe-product-redo-button" class="button button-secondary" title="Redo" disabled="disabled"><i class='fa fa-repeat fa-fw' aria-hidden='true'></i></button>
			<button id="pwbe-product-discard-button" class="button pwbe-button-red" title="Discard All Changes" disabled="disabled"><i class='fa fa-refresh fa-fw' aria-hidden='true'></i></button>
			<span><?php echo number_format( count( $products ) ); ?> records found</span>
		</p>
		<form id="pwbe-results-form">
			<div class="pwbe-table pwbe-results-table">
				<div class="pwbe-thead">
					<div class="pwbe-tr">
						<div class="pwbe-td pwbe-results-table-td pwbe-results-table-header-td pwbe-row-checkbox"><input type="checkbox" class="pwbe-checkall" checked="checked" /></div>
						<div class="pwbe-td pwbe-results-table-td pwbe-results-table-header-td pwbe-view-in-woo">&nbsp;</div>
						<?php
							foreach ( $product_columns as $column ) {
								if ( $column['visibility'] != 'none' ) {
									echo "
										<div class='pwbe-td pwbe-results-table-td pwbe-results-table-header-td'>
											<span class='pwbe-header' data-type='$column[type]' data-field='$column[field]' data-readonly='$column[readonly]' data-sortable='$column[sortable]'>$column[name]</span>&nbsp;";

											if ( $_POST['order_by'] == $column['field'] ) {
												if ( empty( $_POST['order_by_desc'] ) ) {
													echo "<i class='fa fa-sort-asc' aria-hidden='true'></i>";
												} else {
													echo "<i class='fa fa-sort-desc' aria-hidden='true'></i>";
												}
											}

									echo '</div>';
								}
							}
						?>
					</div>
				</div>
				<div class="pwbe-tbody">
					<?php
						foreach ( $products as $product ) {
							?>
							<div class="pwbe-tr pwbe-product-tr <?php if ( $product->product_type == 'variation' ) { echo 'pwbe-tr-variation'; } else { echo 'pwbe-tr-product'; } ?>">
								<div class="pwbe-td pwbe-results-table-td pwbe-row-checkbox"><input class="pwbe-product-checkbox" id="pwbe-product-<?php echo $product->post_id; ?>" name="post[]" type="checkbox" value="<?php echo $product->post_id; ?>" checked="checked"></div>
								<div class="pwbe-td pwbe-results-table-td pwbe-view-in-woo">
									<?php
										if ( $product->product_type != 'variation' ) {
											?>
											<a class="pwbe-view-in-woo-link" target="_blank" title="View Product in WooCommerce" href="<?php echo get_edit_post_link( $product->post_id, 'edit' ); ?>"><i class="fa fa-external-link fa-fw" aria-hidden="true"></i></a>
											<?php
										}
									?>
								</div>
								<?php
									foreach ( $product_columns as $column ) {
										if ( $column['visibility'] != 'none' ) {
											echo pwbe_field( $product, $column );
										}
									}
								?>
							</div>
							<?php
						}
					?>
				</div>
			</div>
		</form>
		<div id="pwbe-bulkedit-dialog" class="pwbe-dialog">
			<div class="pwbe-dialog-heading">
				<i class="fa fa-database"></i> Bulk Edit <span class="pwbe-bulkedit-field-name"></span>
			</div>
			<div class="pwbe-dialog-container">
				<p>
					The Bulk Editor will make changes to all checked items in the grid.
				</p>

				<?php
					$editors = new DirectoryIterator( dirname( __FILE__ ) . '/bulk_editors' );
					foreach ( $editors as $editor ) {
						if ( strtolower( $editor->getExtension() ) == 'php' ) {
							include( $editor->getRealPath() );
						}
					}
				?>
				<div class="pwbe-dialog-button-container">
					<button id="pwbe-bulkedit-dialog-button-apply" class="button button-primary pwbe-dialog-button-apply">Apply</button>
					<button id="pwbe-bulkedit-dialog-button-cancel" class="button button-secondary pwbe-dialog-button-cancel">Cancel</a>
				</div>
			</div>
		</div>
		<?php
	} else {
		?>
		<h3>No products found matching the filter criteria. <i class="fa fa-frown-o" aria-hidden="true"></i></h3>
		<?php
	}
?>
</div>
<?php

function pwbe_field( $product, $column ) {

	$field = $column['field'];
	$input_type = $column['type'];
	$visibility = $column['visibility'];

	$readonly = '';

	if ( $column['readonly'] == 'true' ) {
		$readonly = 'pwbe-field-readonly';
	}

	$field_value = $product->{$field};
	$display_value = $field_value;

	switch ( $input_type ) {
		case 'select':
			$select_options = PW_Bulk_Edit::get_select_options();
			if ( isset( $select_options['attributes'][$field] ) ) {
				$select_options = $select_options['attributes'];
			}

			if ( isset( $select_options[$field][$field_value] ) ) {
				$field_value = htmlspecialchars( $field_value );
				$display_value = htmlspecialchars( $select_options[$field][$field_value]['name'] );
			}
		break;

		default:
			if ( !isset( $display_value ) || empty( $display_value ) ) {
				$display_value = 'n/a';
			}

			if ( !empty( $field_value ) ) {
				$field_value = htmlspecialchars( $field_value );
				$display_value = htmlspecialchars( $display_value );
			}
		break;
	}

	// Some fields are always hidden.
	switch ( $product->product_type ) {
		case 'variable':
			if ( $visibility != 'parent' && $visibility != 'both' ) {
				$readonly = 'pwbe-field-readonly';
				$field_value = '';
				$display_value = '<div class="pwbe-field-variable-product">Variable product</div>';
			}
		break;

		case 'variation':
			if ( $visibility != 'variation' && $visibility != 'both' ) {
				$readonly = 'pwbe-field-readonly';
				$field_value = '';

				if ( $field == 'post_title' ) {
					$display_value = '<div class="pwbe-field-variation" data-post-id="' . $product->parent_post_id . '">Variation of ' . substr( $product->post_title, 0, 100 ) . '</div>';
				} else {
					$display_value = '<div class="pwbe-field-variable-product">Same as parent</div>';
				}
			}
		break;
	}

	$html = "
		<div class='pwbe-td pwbe-results-table-td'>
			<div class='pwbe-field pwbe-field-$field $readonly'>
				<input type='hidden' name='pwbe_field_{$field}_{$product->post_id}' value='$field_value' class='pwbe-field-value' data-input-type='$input_type' data-original-value='$field_value' data-field='$field' data-post-id='{$product->post_id}' data-parent-post-id='{$product->parent_post_id}' data-product-type='{$product->product_type}' />
				<div class='pwbe-field-label'>$display_value</div>
			</div>
		</div>
	";

	return $html;
}