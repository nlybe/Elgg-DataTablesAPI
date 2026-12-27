<?php
/**
 * Elgg DataTables API plugin
 * @package datatables_api
 */

namespace DatatablesApi\Elgg;

use Elgg\DefaultPluginBootstrap;

class Bootstrap extends DefaultPluginBootstrap {

	/**
	 * {@inheritdoc}
	 */
	public function init() {
		// Libraries of the file export buttons. They are loaded from a CDN because their
		// npm-asset packages can not be installed together (conflicting "pako" requirements).
		// They are not ES modules, they register themselves on the window object.
		$cdn = 'https://cdnjs.cloudflare.com/ajax/libs';

		elgg_register_esm('datatables_api/jszip', "{$cdn}/jszip/3.10.1/jszip.min.js");
		elgg_register_esm('datatables_api/pdfmake', "{$cdn}/pdfmake/0.2.20/pdfmake.min.js");
		elgg_register_esm('datatables_api/vfs_fonts', "{$cdn}/pdfmake/0.2.20/vfs_fonts.js");
	}
}
