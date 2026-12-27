/**
 * Elgg DataTables API plugin
 * @package datatables_api
 *
 * Loads the file export libraries, only when buttons are enabled
 */

export default async function loadButtons() {
	// order matters: vfs_fonts registers itself on pdfMake, html5 and print extend Buttons
	await import('datatables_api/jszip');
	await import('datatables_api/pdfmake');
	await import('datatables_api/vfs_fonts');
	await import('datatables.net-buttons-dt');
	await import('datatables.net-buttons/html5');
	await import('datatables.net-buttons/print');

	return ['copy', 'csv', 'pdf', 'print'];
}
