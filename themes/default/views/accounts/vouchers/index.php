<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<script type="text/javascript">
    //var dtypes = 
    $(document).ready(function () {
        var oTable = $('#voucherTable').dataTable({
            "aaSorting": [[1, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('Ajax/get_vouchers') ?>',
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
            },{"mRender":jsdate}, null,null,{mRender:formatMoney,'sClass':"text-right"},{'sClass':"text-upper"},{"bSortable":false, 'sClass':'text-center'}]
            
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[Date]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[Voucher No]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[Reference No]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[Amount]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[Type]", filter_type: "select", data: ['Journal','Payment','Receipt']},
        ], "footer");
    });
</script>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-universal-access"></i>Vouchers</h2>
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
        <p class="introtext"><?= lang('list_results'); ?></p>
        <div class="row">
            <div class="col-lg-12">
                
                <div class="table-responsive">
                    <table id="voucherTable" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth" type="checkbox" name="check"/>
                            </th>
                            <th class="col-xs-2">Date</th>
                            <th class="col-xs-2">Voucher No</th>
                            <th class="col-xs-2">Reference No</th>
                            <th class="col-xs-2">Amount</th>
                            <th class="col-xs-2">Type</th>
                            
                            <th style="width:80px;" class="col-xs-2"><?php echo lang('actions'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="7" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                            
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
                            
                            <th style="width:85px;"><?= lang("actions"); ?></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
</div>

<script type="text/javascript">
$(document).ready(function () {
    $('#pdf').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_vouchers/pdf/?v=1')?>";
        return false;
    });
    $('#xls').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_vouchers/0/xls/?v=1')?>";
        return false;
    });
});

</script>
