<?php
/**
 * Elgg DataTables API plugin
 * @package datatables_api
 */

use DatatablesApi\Elgg\Bootstrap;

$assets = __DIR__ . '/../../vendor/npm-asset';

return [
	'plugin' => [
		'name' => 'DataTables API',
		'version' => '6.15',
		'dependencies' => [],
	],
	'bootstrap' => Bootstrap::class,
	'settings' => [
		'file_export' => 'no',
	],
	'views' => [
		'default' => [
			'datatables.net.mjs' => $assets . '/datatables.net/js/dataTables.min.mjs',
			'datatables.net-dt.mjs' => $assets . '/datatables.net-dt/js/dataTables.dataTables.min.mjs',
			'datatables.css' => $assets . '/datatables.net-dt/css/dataTables.dataTables.min.css',

			// file export buttons
			'datatables.net-buttons.mjs' => $assets . '/datatables.net-buttons/js/dataTables.buttons.min.mjs',
			'datatables.net-buttons/html5.mjs' => $assets . '/datatables.net-buttons/js/buttons.html5.min.mjs',
			'datatables.net-buttons/print.mjs' => $assets . '/datatables.net-buttons/js/buttons.print.min.mjs',
			'datatables.net-buttons-dt.mjs' => $assets . '/datatables.net-buttons-dt/js/buttons.dataTables.min.mjs',
			'datatables.net-buttons-dt.css' => $assets . '/datatables.net-buttons-dt/css/buttons.dataTables.min.css',

		],
	],
	'view_extensions' => [
		'elgg.css' => [
			'datatables_api/datatables_api.css' => [],
		],
		'admin.css' => [
			'datatables_api/datatables_api_admin.css' => [],
		],
	],
];
