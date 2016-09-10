<span id="pwbe-dialog-content-select" class="pwbe-dialog-content" data-function="pwbeBulkEditorSelectHandler">
	<span class="pwbe-bulkedit-field-name"></span>:
	<p>
		&nbsp;&nbsp;&nbsp;&nbsp;<select class="pwbe-bulkedit-editor-select-field" />
	</p>
</span>
<script>

	function pwbeBulkEditorSelectHandler(action, oldValue) {
		var dialog = jQuery('#pwbe-dialog-content-select');
		var fieldName = dialog.attr('data-field-name');
		var dataField = dialog.attr('data-field');
		var select = dialog.find('.pwbe-bulkedit-editor-select-field');

		switch (action) {
			case 'init':
				dialog.find('.pwbe-bulkedit-field-name').text(fieldName);

				var optionsTemplate = jQuery('.pwbe-dropdown-template-' + dataField + ' option');
				if (!optionsTemplate || optionsTemplate.length == 0) {
					optionsTemplate = jQuery('.pwbe-dropdown-template-attributes-' + dataField + ' option');
				}
				var options = optionsTemplate.not('.pwbe-dropdown-visibility-variation').clone();
				options.appendTo(select);

				select.focus();
			break;

			case 'apply':
				return select.val();
			break;

			case 'reset':
				select.empty();
			break;
		}
	}

</script>