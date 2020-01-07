<script>
    //var dtypes = 
    $(document).ready(function () {
        var oTable = $('#closedTask').dataTable({
            "aaSorting": [[1, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('tasks/get_closed_task') ?>',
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
            },{"mRender": fld}, null, null,null,null, <?= $this->Admin ? 'null' :'{"bVisible":false}'?>,{"mRender": fld}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.className = 'task-row-closed';
                $(nRow).attr('data-task_id',aData[0]);
                return nRow;
            }
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[YYYY-MM-DD]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[File ID]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[Source Name]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[Contact]", filter_type: "text", data: []},
            // {column_number: 5, filter_default_label: "[Type]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[Created By]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[Closed By]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[YYYY-MM-DD]", filter_type: "text", data: []},
            //{column_number: 9, filter_default_label: "[Status]", filter_type: "text", data: []},
            // {
            //     column_number: 5, select_type: 'select2',
            //     select_type_options: {
            //         placeholder: 'Type',
            //         width: '100%',
            //         style: 'width:100%;',
            //         minimumResultsForSearch: -1,
            //         allowClear: true
            //     },
            //     data: <?=json_encode($dt_list);?>
            // }
        ], "footer");
        
    });
</script>
<?php
    echo form_open('tasks/task_actions', 'id="action-form"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-arrow-circle-o-right"></i>Closed Tasks</h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <!-- <li>
                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?></a>
                        </li> -->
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
                    <table id="closedTask" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth" type="checkbox" name="check"/>
                            </th>
                            <!-- <th>tm_id</th> -->
                            <th class="col-xs-1">Date</th>
                            <th class="col-xs-1">File ID</th>
                            <th class="col-xs-2">Source</th>
                            <th class="col-xs-1">Contact No</th>
                            <!-- <th class="col-xs-1">Type</th> -->
                            <th class="col-xs-2">Created By</th>
                            <th class="col-xs-2">Closed By</th>
                            <th class="col-xs-2">Closing Time</th>
                            <!-- <th class="col-xs-2">Status</th>
                            <th style="width:80px;"><?php echo lang('actions'); ?></th> -->
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="8" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                        </tr>
                        </tbody>
                        <tfoot class="dtFiltern">
                        <tr class="active">
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkft" type="checkbox" name="check"/>
                            </th>
                            <!-- <th></th> -->
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <!-- <th style="width:100px;"></th>
                             <th style="width:85px;"><?= lang("actions"); ?></th> -->
                        </tr>
                        </tfoot>
                    </table>
                </div>

            </div>

        </div>
    </div>
</div>

    <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
