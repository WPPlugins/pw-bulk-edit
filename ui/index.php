<div class="wrap" id="pwbe-main">

	<div class="pwbe-title-container">
		<span class="pwbe-pull-right">
			<a href="<?php echo $help_url; ?>" target="_blank" class="pwbe-link"><i class="fa fa-fw fa-life-ring pwbe-link"></i> Help</a>
		</span>
		<span class="pwbe-title">PW WooCommerce Bulk Edit </span>
		<span class="pwbe-version">v<?php echo $version; ?></span>

		<div>by <a href="https://www.pimwick.com" target="_blank" class="pwbe-link">Pimwick, LLC</a></div>
	</div>

	<?php include( 'intro.php' ); ?>

	<?php include( 'dropdown-templates.php' ); ?>

	<?php include( 'filters.php' ); ?>

	<div id="pwbe-message"><!--// Filed by Ajax calls //--></div>

	<?php include( 'processing.php' ); ?>

	<div id="pwbe-results"><!--// Filed by Ajax calls //--></div>
</div>
