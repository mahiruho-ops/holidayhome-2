<?php defined('BASEPATH') OR exit('No direct script access allowed');
$v = "";
if ($first_date) {
    $v .= "&first_date=" . $first_date;
}
if ($last_date) {
    $v .= "&last_date=" . $last_date;
}
if ($hotel_id) {
    $v .= "&hotel_id=" . $hotel_id;
}

?>
<script type="text/javascript">
    //var dtypes = 
    $(document).ready(function () {
        var oTable = $('#rcvTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('Ajax/get_booking_details/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                aoData.push({
                    "name": "first_date",
                    "value": "<?= $first_date ?>"+" "+"00:00:00"
                });
                aoData.push({
                    "name": "last_date",
                    "value": "<?= $last_date ?>"+" "+"23:59:59"
                });
                aoData.push({
                    "name": "hotel_id",
                    "value": "<?= $hotel_id ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [{"bVisible":false}, null, null,null,null,null,null,{"bSortable":false}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.className = 'booking-dtl';
                $(nRow).attr('data-booking_id',aData[7]);
                return nRow;
            },
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[Hotel Detail]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[User Detail]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[Status]", filter_type: "text", data: []},
        ], "footer");
    });
</script>

<div class="table-responsive">
        <table id="rcvTable" cellpadding="0" cellspacing="0" border="0"
                class="table table-bordered table-hover table-striped">
            <thead>
            <tr>
                <th></th>
                <th class="col-xs-2">Booking Date</th>
                <th class="col-xs-2">Check-In Date</th>
                <th class="col-xs-2">Check-Out Date</th>
                <th class="col-xs-2">Hotel Detail</th>
                <th class="col-xs-2">User Detail</th>
                <th class="col-xs-2">Status</th>
                <th style="width:80px;" class="col-xs-2"><?php echo lang('actions'); ?></th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td colspan="10" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
            </tr>
            </tbody>
            <tfoot class="dtFilter">
            <tr class="active">
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th></th>
                <th style="width:85px;"><?= lang("actions"); ?></th>
            </tr>
            </tfoot>
        </table>
    </div>
<script>
$(document).ready(function(){
    $('#pdf').click(function (event) {
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_booking_details/pdf/?v=1'.$v)?>";
        return false;
    });
    $('#xls').click(function (event) {
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_booking_details/0/xls/?v=1'.$v)?>";
        return false;
    });
})
</script>