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
            "aaSorting": [[5, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('Ajax/get_booking_details/?v=1' . $v) ?>',
            //"autoWidth": false,
            "width":"90%",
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
            "aoColumns": [{"bSortable": false,"mRender": checkbox,"bSearchable":false}, null, null,null,null,null,null,null,{"bSearchable":false},{"mRender": currencyFormat},{"mRender": currencyFormat},{"mRender": currencyFormat},{"mRender": currencyFormat},{"mRender": currencyFormat},null,null,null,{"bSortable":false,"bSearchable":false}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.className = 'booking-dtl';
                $(nRow).attr('data-booking_id',aData[0]);
                return nRow;
            },
            // dom:'<"row"<"col-md-6 text-left"l><"col-md-6 text-right"f>><"table-responsive"t><"row"<"col-md-6 text-left"i><"col-md-6 text-right"p>>',
            // scrollX: true,
            //responsive: true,
            "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var booking=0,sd = 0,gst=0, discount=0,gross=0;
                for (var i = 0; i < aaData.length; i++) {
                    booking += parseFloat(aaData[aiDisplay[i]][9]);
                    sd += parseFloat(aaData[aiDisplay[i]][10]);
                    gst += parseFloat(aaData[aiDisplay[i]][11]);
                    discount += parseFloat(aaData[aiDisplay[i]][12]);
                    gross += parseFloat(aaData[aiDisplay[i]][13]);
                }
                var nCells = nRow.getElementsByTagName('th');
                nCells[9].innerHTML = currencyFormat(booking);
                nCells[10].innerHTML = currencyFormat(sd);
                nCells[11].innerHTML = currencyFormat(gst);
                nCells[12].innerHTML = currencyFormat(discount);
                nCells[13].innerHTML = currencyFormat(gross);
                
            }
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[Hotel Name]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[City or State]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[Booking Id]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[Customer Name]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[DD-MM-YYYY]", filter_type: "text", data: []},
            //{column_number: 8, filter_default_label: "[Room no]", filter_type: "text", data: []},
            {column_number: 14, filter_default_label: "[Payment mode]", filter_type: "select", data: ['BANK','CASH']},
            {column_number: 15, filter_default_label: "Status", filter_type: "select", data: ['Booked','Hold','Canceled','CheckIn','CheckOut','Incomplete','Waiting for approval','Rejected']},
            {column_number: 16, filter_default_label: "[Caution Money Refund]", filter_type: "text", data: ['SETTELED','UNSETTELED']},
        ], "footer");
    });
</script>

<div class="">
        <table id="rcvTable" cellpadding="0" cellspacing="0" border="0"
                class="table table-bordered table-hover table-striped">
            <thead>
            <tr>
                <th style="min-width:30px; width: 30px; text-align: center;">
                    <input class="checkbox checkth" type="checkbox" name="check"/>
                </th>
                <th>Holiday Home</th>
                <th data-priority="4">Location</th>
                <th data-priority="1">Booking ID</th>
                <th>Customer</th>
                <th>Booking Date</th>
                <th>Booked From</th>
                <th>Booked Upto</th>
                <th data-priority="5">Rooms</th>
                <th>Booking Amount</th>
                <th class="">Caution Money Amount</th>
                <th data-priority="6">GST Amount</th>
                <th data-priority="7">Discount Amount</th>
                <th>Total bill amount</th>
                <th data-priority="2">Payment Mode</th>
                <th style="min-width:100px; width: 100px;">Booking status</th>
                <th>Caution money refund status</th>
                <th style="width:80px;" class="col-xs-2"><?php echo lang('actions'); ?></th>
            </tr>
            </thead>
            <tbody>
            <tr>
                <td colspan="18" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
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
                <th></th>
                <th></th>
                <th></th>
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
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_booking_details/pdf/?v=1'.$v)?>"+"&sel_val="+value;
        return false;
    });
    $('#xls').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_booking_details/0/xls/?v=1'.$v)?>"+"&sel_val="+value;
        return false;
    });
})
var val = [];
var i=0;
$(document).on('ifChecked','.checkbox',function(){
    $(this).iCheck('check');
    if($(this).val()!='on')
    {
        val[i++] = $(this).val();
    }
    $('#sel_val').val(val);
});

$(document).on('ifUnchecked','.checkbox',function(){
    $(this).iCheck('uncheck');
    var del_val=$(this).val();
    var index = val.indexOf(del_val);
    if (index > -1) {
       val.splice(index, 1);
       i--;
    }
    // console.log(val);
    $('#sel_val').val(val);
});
</script>