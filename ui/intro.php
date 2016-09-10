<?php
	if ( get_option( 'pwbe_help_dismiss_intro' ) != 'true' ) {
		?>
		<div class="pwbe-intro">
			<p class="pwbe-intro-p">
				<i class="fa fa-rocket fa-3x fa-pull-left fa-fw" style="color: red;" aria-hidden="true"></i>
				PW Bulk Edit is a tremendously powerful way to update your WooCommerce product catalog. Finally, no more tedious clicking through countless pages making the same change to all products!
			</p>
			<p class="pwbe-intro-p">
				<i class="fa fa-lightbulb-o fa-3x fa-pull-left fa-fw" style="color: #D9D255;" aria-hidden="true"></i>
				Built with ease of use in mind, PW Bulk Edit is incredibly intuitive. Changes are visible and only applied when you are ready. PW Bulk Edit Pro lets you save your filters to make future updates a snap.
			</p>
			<p class="pwbe-intro-p">
				<i class="fa fa-coffee fa-3x fa-pull-left fa-fw" style="color: green;" aria-hidden="true"></i>
				Relax! You're in control of your WooCommerce product catalog with the power of PW Bulk Edit.
			</p>
			<button class="button button-primary pwbe-begin-button">Let's Begin!</button>
			<span class="pwbe-pull-right">
				<input type="checkbox" id="pwbe-dismiss-intro" /><label for="pwbe-dismiss-intro">Don't show this message again</label>
			</span>
		</div>
		<?php
	}
?>
