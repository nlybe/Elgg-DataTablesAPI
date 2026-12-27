/**
 * Elgg DataTables API plugin
 * @package datatables_api
 */

import $ from 'jquery';
import DataTable from 'datatables.net-dt';
import loadButtons from 'datatables_api/buttons';

const $config = $('.dt_hidden');
if ($config.length) {
	const options = {
		ajax: $config.data('ajaxsource'),
		pageLength: $config.data('limit'),
		lengthMenu: [10, 25, 50, {label: 'All', value: -1}],
		processing: true,
		serverSide: true,
		columns: String($config.data('titles')).split(',').map((name) => ({data: name})),
	};

	if ($config.data('buttons')) {
		options.layout = {
			topStart: [
				{buttons: await loadButtons()},
				'pageLength',
			],
		};
	}

	new DataTable('#dt_layout', options);
}
