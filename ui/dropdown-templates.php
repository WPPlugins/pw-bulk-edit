<?php
	/*
	 * Pre-fill some select boxes that can be reused on the grid and other forms.
	 *
	 */

	$select_options = PW_Bulk_Edit::get_select_options();

	$terms = get_terms( array( 'taxonomy' => 'product_cat', 'hide_empty' => false ) );
	$categories = array();
	$this->sort_terms_hierarchicaly( $terms, $categories );
	$category_options = $this->hierarchical_select( $categories );

	$tag_options = '';
	$tags = get_terms( array( 'taxonomy' => 'product_tag', 'hide_empty' => false ) );
	foreach ( $tags as $tag ) {
		$tag_options .= "<option value='{$tag->term_id}'>{$tag->name}</option>\n";
	}
?>
<div class="pwbe-dropdown-templates pwbe-hidden">
	<select class="pwbe-dropdown-template-_tax_status">
		<?php
			foreach ( $select_options['_tax_status'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<select class="pwbe-dropdown-template-_tax_class">
		<?php
			foreach ( $select_options['_tax_class'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<select class="pwbe-dropdown-template-_backorders">
		<?php
			foreach ( $select_options['_backorders'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<select class="pwbe-dropdown-template-_stock_status">
		<?php
			foreach ( $select_options['_stock_status'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<select class="pwbe-dropdown-template-_visibility">
		<?php
			foreach ( $select_options['_visibility'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<select class="pwbe-dropdown-template-post_status">
		<?php
			foreach ( $select_options['post_status'] as $value => $option ) {
				echo "<option value='$value' class='pwbe-dropdown-visibility-$option[visibility]'>$option[name]</option>\n";
			}
		?>
	</select>

	<?php
		foreach( $select_options['attributes'] as $attribute_name => $attributes ) {
			?>
			<select class="pwbe-dropdown-template-attributes-<?php echo $attribute_name; ?>">
				<?php
					foreach ( $attributes as $value => $attribute ) {
						echo "<option value='$value' class='pwbe-dropdown-visibility-$attribute[visibility]'>$attribute[name]</option>\n";
					}
				?>
			</select>
			<?php
		}
	?>

	<select class="pwbe-dropdown-template-categories">
		<?php
			echo $category_options;
		?>
	</select>

	<select class="pwbe-dropdown-template-tags">
		<?php
			echo $tag_options;
		?>
	</select>
</div>
