/**
 * Elgg DataTables API plugin
 * @package datatables_api
 */

import DataTable from 'datatables.net-dt';
import loadButtons from 'datatables_api/buttons';

const table = document.getElementById('dt_layout');
if (table) {
	const options = {};

	if (table.dataset.buttons) {
		options.layout = {
			topStart: {
				buttons: await loadButtons(),
			},
		};
	}

	new DataTable(table, options);
}
