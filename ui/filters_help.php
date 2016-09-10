<?php
	if ( get_option( 'pwbe_help_minimize_filter_help' ) != 'true' ) {
		?>
		<div id="pwbe-filters-help-container" class="pwbe-filters-help-container">
			<span class="pwbe-filters-help-header pwbe-pull-left">
				<i class="fa fa-lightbulb-o" aria-hidden="true"></i> Tips
			</span>
			<span id="pwbe-filters-help-dismiss" class="pwbe-pull-right">
				<i class="fa fa-close pwbe-link"></i>
			</span>

			<ul class="fa-ul pwbe-filters-help-list">
				<li class="pwbe-filters-help-list-li"><i class="fa-li fa fa-percent fa-fw"></i>Use a percent sign as a wildcard in text filters.</li>
				<li class="pwbe-filters-help-list-li"><i class="fa-li fa fa-magic fa-fw"></i>Click on headers to sort or to make bulk changes.</li>
				<li class="pwbe-filters-help-list-li"><i class="fa-li fa fa-external-link fa-fw"></i>Click the link icon to view a product in WooCommerce.</li>
				<li class="pwbe-filters-help-list-li"><i class="fa-li fa fa-keyboard-o fa-fw fa-pull-left"></i>Use the Tab or Enter keys while editing to move around without clicking. Shift goes backwards.</li>
			</ul>
		</div>
		<?php
	}
?>