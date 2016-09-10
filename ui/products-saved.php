<div class="updated notice notice-success pwbe-products-updated-message">
	<p>
		<?php
			echo number_format( count($products) ) . ' product';
			if (count($products) != 1) { echo 's'; }
			echo ' updated.';
		?>
		<span id="pwbe-message-close" class="pwbe-pull-right">
			<i class="fa fa-close pwbe-link"></i>
		</span>
	</p>
</div>
<script>
	jQuery('#pwbe-message-close').click(function() {
		jQuery(this).closest('.pwbe-products-updated-message').remove();
	});
</script>