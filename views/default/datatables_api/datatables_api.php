<?php
/**
 * Elgg DataTables API plugin
 * @package datatables_api
 */

use DatatablesApi\DatatablesApiOptions;

elgg_import_esm('datatables_api/datatables_api');
elgg_require_css('datatables.css');
$buttons = DatatablesApiOptions::areButtonsEnabled();
if ($buttons) {
    elgg_require_css('datatables.net-buttons-dt');
}

$col_sync_err = false;
$dt_header = '';
$dt_footer = '';
$dt_body = '';

// build table header 
$dt_titles = elgg_extract('dt_titles', $vars, '');
foreach ($dt_titles as $title) {
    $dt_header .= elgg_format_element('th', [], $title); 
}
$dt_titles_no = count($dt_titles);

// build table footer
$dt_sub_titles = elgg_extract('dt_footer', $vars, '');
if (is_array($dt_sub_titles) && count($dt_sub_titles) > 0) {
    foreach ($dt_sub_titles as $element) {
        $dt_footer .= elgg_format_element('th', [], $element); 
    }  
}
else {  // set same as header if not set
    $dt_footer = $dt_header; 
}

// build table data
$dt_data = elgg_extract('dt_data', $vars, '');
foreach ($dt_data as $row) {
    $dt_row = '';
    
    // we check if there is at least one column count difference
    if ($dt_titles_no != count($row)) {
        $col_sync_err = true;
    }
    foreach ($row as $d) {
        $dt_row .= elgg_format_element('td', [], $d); 
    }
    $dt_body .= elgg_format_element('tr', [], $dt_row); 
}

if ($col_sync_err) {
    elgg_register_error_message(elgg_echo('admin:datatables_api:column_mismatch'));
}
?>

<table id="dt_layout" class="display" cellspacing="0" width="100%"<?php echo $buttons ? ' data-buttons="1"' : ''; ?>>
    <thead>
        <tr>
            <?php echo $dt_header; ?>
        </tr>
    </thead>
    <tfoot>
        <tr>
            <?php echo $dt_footer; ?>
        </tr>
    </tfoot>
    <tbody>
        <?php echo $dt_body; ?>
    </tbody>
</table>

<?php
// unset variables
unset($dt_titles);
unset($dt_data);
unset($dt_sub_titles);
unset($vars);

