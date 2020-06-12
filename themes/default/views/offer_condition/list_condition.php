<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<script type="text/javascript">
    //var dtypes = 
    $(document).ready(function () {
        var oTable = $('#rcvTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('Ajax/get_offer_condition') ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [{
                "bSortable": false,
                "mRender": checkbox
            },null, null, null, null, null,null,null,null,{"bSortable":false}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                $(nRow).find('td:eq(3),td:eq(4)').addClass('text-right');     
            },
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[Offer Name]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[From]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[To]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[Amount]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[Percantage]", filter_type: "text", data: []},
            // {column_number: 5, filter_default_label: "[Room Type]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[Type]", filter_type: "text", data: []},
            {column_number: 8, filter_default_label: "[Status]", filter_type: "text", data: []},
        ], "footer");
    });
</script>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Price Rule List</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <a href="#" id="xls" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?></a>
                        </li>
                        <li>
                            <a href="#" id="pdf" data-action="export_pdf"><i class="fa fa-file-pdf-o"></i> <?= lang('export_to_pdf') ?></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('list_results'); ?></p>
                <div class="table-responsive">
                    <table id="rcvTable" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth" type="checkbox" name="check"/>
                            </th>
                            <th class="col-xs-2">Offer Name</th>
                            <th class="col-xs-2">From</th>
                            <th class="col-xs-2">To</th>
                            <th class="col-xs-1">Amount</th>
                            <th class="col-xs-1">Percantage</th>
                            <th class="col-xs-2">Room Type</th>
                            <th class="col-xs-1">Type</th>
                            <th class="col-xs-2">Status</th>
                            <th style="width:80px;"><?php echo lang('actions'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="9" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                            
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
                            <th style="width:85px;"><?= lang("actions"); ?></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
</div>
<input type="hidden" name="sel_val" id="sel_val" value="">

<script type="text/javascript">
$(document).ready(function () {
    $(".dataTables_filter").remove();
    $('#pdf').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_offer_condition/pdf/?v=1')?>"+"&sel_val="+value;
        return false;
    });
    $('#xls').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_offer_condition/0/xls/?v=1')?>"+"&sel_val="+value;
        return false;
    });
});
var val = [];
var i=0;
$(document).on('ifChecked','.checkbox',function(){
    $(this).iCheck('check');
    if($(this).val()!='on')
    {
        val[i++] = $(this).val();
    }
    // console.log(val);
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