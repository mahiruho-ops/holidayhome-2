<?php defined('BASEPATH') OR exit('No direct script access allowed');

?>

    <script type="text/javascript">
        //var dtypes = 

        // $(document).ready(function () {

        //     var oTable = $('#rcvTable').dataTable({

        //         "aaSorting": [[2, "desc"]],

        //         "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],

        //         "iDisplayLength": <?= $Settings->rows_per_page ?>,

        //         'bProcessing': true,'bServerSide': true,

        //         'sAjaxSource': '<?= site_url('tasks/assigned_task') ?>',

        //         'fnServerData': function (sSource, aoData, fnCallback) {

        //             aoData.push({

        //                 "name": "<?= $this->security->get_csrf_token_name() ?>",

        //                 "value": "<?= $this->security->get_csrf_hash() ?>"

        //             });

        //             $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});

        //         },

        //         "aoColumns": [{

        //             "bSortable": false,

        //             "mRender": checkbox

        //         },{"bVisible":false}, {"mRender": fld}, null, null,null,null, null,null,{"bSortable":false}],

        //         'fnRowCallback': function (nRow, aData, iDisplayIndex) {

        //             // nRow.id = aData[14+taxColumn]; 

        //             if(aData[8] == 'CANCELED')

        //             {

        //                 nRow.className = "canceled-row";

        //                 $(nRow).find('button').prop('disabled',"disabled");

        //             }else if (aData[8] == 'PENDING') {

        //                 // nRow.className = "warning";

        //                 nRow.className = 'task-row';

        //                 $(nRow).attr('data-task_id',aData[0]).attr('data-tm_id',aData[1]);

        //                 $(nRow).find('li.add-item').remove();

        //                 //console.log($(nRow).find('li.add-item a'));

        //                 $(nRow).find('li.forward').remove();

        //                 $(nRow).find('li.close_link').remove();

        //                 $(nRow).find('li.sub-task').remove();

        //             }else if (aData[8] == 'ACCEPTED') {

        //                 nRow.className = 'task-row';

        //                 $(nRow).attr('data-task_id',aData[0]).attr('data-tm_id',aData[1]);

        //                 $(nRow).find('li.accept').remove();

        //                 $(nRow).find('li.reject').remove();

        //             }else if (aData[8] == 'REJECTED') {

        //                 nRow.className = 'task-row';

        //                 $(nRow).attr('data-task_id',aData[0]).attr('data-tm_id',aData[1]);

        //                 $(nRow).find('li.add-item').remove();

        //                 $(nRow).find('li.forward').remove();

        //                 $(nRow).find('li.accept').remove();

        //                 $(nRow).find('li.reject').remove();

        //                 $(nRow).find('li.close_link').remove();

        //                 $(nRow).find('li.sub-task').remove();

        //             }

        //             return nRow;

        //         },

        //     }).fnSetFilteringDelay().dtFilter([

        //         {column_number: 2, filter_default_label: "[YYYY-MM-DD]", filter_type: "text", data: []},

        //         {column_number: 3, filter_default_label: "[File ID]", filter_type: "text", data: []},

        //         {column_number: 4, filter_default_label: "[Client Name]", filter_type: "text", data: []},

        //         {column_number: 5, filter_default_label: "[Contact]", filter_type: "text", data: []},

        //         // {column_number: 5, filter_default_label: "[Type]", filter_type: "text", data: []},

        //         {column_number: 6, filter_default_label: "[Created By]", filter_type: "text", data: []},

        //         {column_number: 7, filter_default_label: "[From]", filter_type: "text", data: []},

        //         {column_number: 8, filter_default_label: "[Status]", filter_type: "text", data: []},

        //         // {

        //         //     column_number: 5, select_type: 'select2',

        //         //     select_type_options: {

        //         //         placeholder: 'Type',

        //         //         width: '100%',

        //         //         style: 'width:100%;',

        //         //         minimumResultsForSearch: -1,

        //         //         allowClear: true

        //         //     },

        //         //     data: <?=json_encode($dt_list);?>

        //         // }

        //     ], "footer");

        //     // $('#taskTable').DataTable({

        //     //     "ajax": '<?= site_url('tasks/get_forwarded_task') ?>'

        //     // });

        // });
    </script>

    <?php

    echo form_open('tasks/task_actions', 'id="action-form"');

?>

        <div class="box">

            <div class="box-header">

                <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Generate Cheque</h2>
                <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" class="toggle_up tip" title="Hide Form"><i
                            class="icon fa fa-toggle-up"></i></a></li>
                        <li class="dropdown"><a href="#" class="toggle_down tip" title="Show Form"><i
                            class="icon fa fa-toggle-down"></i></a></li>
                    </ul>
                </div>
                <div class="box-icon">
                    <ul class="btn-tasks">
                        <li class="dropdown"><a href="#" id="pdf" class="tip" title="Download as PDF"><i
                            class="icon fa fa-file-pdf-o"></i></a></li>
                        <li class="dropdown"><a href="#" id="xls" class="tip" title="Download as XLS"><i
                            class="icon fa fa-file-excel-o"></i></a></li>
                        <li class="dropdown"><a href="#" id="image" class="tip" title="Save as Image"><i
                            class="icon fa fa-file-picture-o"></i></a></li>
                    </ul>
                </div>

                <!-- <div class="box-icon">

            <ul class="btn-tasks">

                <li class="dropdown">

                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>

                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                        <li>

                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?></a>

                        </li>

                        <li>

                            <a href="#" id="pdf" data-action="export_pdf"><i class="fa fa-file-pdf-o"></i> <?= lang('export_to_pdf') ?></a>

                        </li>

                    </ul>

                </li>

            </ul>

        </div> -->

            </div>

            <div class="box-content">

                <div class="row">

                    <div class="col-lg-12">

                        <p class="introtext">
                            <?= lang('list_results'); ?>
                        </p>

                        <!-- <div class="table-responsive"> -->

                        <table id="rcvTable" cellpadding="0" cellspacing="0" border="0" class="table table-bordered table-hover table-striped">

                            <thead>

                                <tr>

                                    <th style="min-width:30px; width: 30px; text-align: center;">

                                        <input class="checkbox checkth" type="checkbox" name="check" />

                                    </th>

                                    <th>Bill No.</th>

                                    <th>Bank Name</th>

                                    <th >Bank A/c No.</th>

                                    <th>Supplier Name</th>

                                    <th>Cheque No.</th>

                                    <th>Cheque Date</th>

                                    <th>Delivery Date</th>

                                    <th>Cheque Amount</th>

                                    <th style="width:80px;">
                                        <?php echo lang('actions'); ?>
                                    </th>

                                </tr>

                            </thead>

                            <tbody>

                                <tr>

                                    <td colspan="10" class="dataTables_empty">
                                        <?= lang('loading_data_from_server') ?>
                                    </td>

                                </tr>

                            </tbody>

                            <tfoot class="dtFilter">

                                <tr class="active">

                                    <th style="min-width:30px; width: 30px; text-align: center;">

                                        <input class="checkbox checkft" type="checkbox" name="check" />

                                    </th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    <th></th>

                                    

                                    <th style="width:85px;">
                                        <?= lang("actions"); ?>
                                    </th>

                                </tr>

                            </tfoot>

                        </table>

                        <!-- </div> -->

                    </div>

                </div>

            </div>

        </div>

        <div style="display: none;">

            <input type="hidden" name="form_action" value="" id="form_action" />

            <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>

        </div>

        <?= form_close() ?>