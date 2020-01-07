<?php defined('BASEPATH') OR exit('No direct script access allowed');

$v = "";

?>

<script type="text/javascript">

    //var dtypes = 

    $(document).ready(function () {

        var oTable = $('#rcvTable').dataTable({

            // "aaSorting": [[2, "desc"]],

            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],

            "iDisplayLength": <?= $Settings->rows_per_page ?>,

            'bProcessing': true,'bServerSide': true,

            'sAjaxSource': '<?= site_url('Ajax_controller/get_dob_list_detail?v=1' . $v) ?>',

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

            }, null, null, null,null, null, null,{"bSortable":false}]

        }).fnSetFilteringDelay().dtFilter([

            {column_number: 1, filter_default_label: "[Register No.]", filter_type: "text", data: []},

            {column_number: 2, filter_default_label: "[Reg. Sl. No.]", filter_type: "text", data: []},

            {column_number: 3, filter_default_label: "[Page No]", filter_type: "text", data: []},

            {column_number: 4, filter_default_label: "[Child Name]", filter_type: "text", data: []},

            {column_number: 5, filter_default_label: "[Date Of Birth]", filter_type: "text", data: []},

            {column_number: 6, filter_default_label: "[Father Name]", filter_type: "text", data: []},

        ], "footer");

    });

</script>



<div class="box">

    <div class="box-header">

        <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Registered Birth Lists</h2>

        <div class="box-icon">

            <ul class="btn-tasks">


                <li class="dropdown">

                    <!-- <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a> -->

                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">

                        <li>

                            <input type="hidden" name="sel_val" id="sel_val" value="">

                            <a href="#" id="excel" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?></a>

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

                <?php

                    // echo form_open('', 'id="action-form"');

                ?>

                <div class="table-responsive">

                    <table id="rcvTable" cellpadding="0" cellspacing="0" border="0"

                           class="table table-bordered table-hover table-striped">

                        <thead>

                        <tr>

                            <th style="min-width:30px; width: 30px; text-align: center;">

                                <input class="checkbox checkth" type="checkbox" name="check"/>

                            </th>

                            <th class="col-xs-2">Register No.</th>

                            <th class="col-xs-2">Reg. Sl. No.</th>

                            <!-- <th class="col-xs-2">Sex</th> -->

                            <th class="col-xs-2">Page No</th>

                            <!-- <th class="col-xs-2">Address</th> -->

                            <th class="col-xs-2">Child Name</th>

                            <!-- <th class="col-xs-2">Father Literacy</th>

                            <th class="col-xs-2">Father Occupation</th>

                            <th class="col-xs-2">Father Nationality</th>

                            <th class="col-xs-2">Father Religion</th>

                            <th class="col-xs-2">Father Cast</th> -->

                            <th class="col-xs-2">Date Of Birth</th>

                            <th class="col-xs-2">Father Name</th>

                            <!-- <th class="col-xs-2">Mother Literacy</th>

                            <th class="col-xs-2">Mother Occupation</th>

                            <th class="col-xs-2">Mother Nationality</th>

                            <th class="col-xs-2">Mother Religion</th>

                            <th class="col-xs-2">Mother Cast</th>

                            <th class="col-xs-2">Mother Complt_age</th>

                            <th class="col-xs-2">Ordr of Birth</th>

                            <th class="col-xs-2">Type of Attention</th>

                            <th class="col-xs-2">Info Name</th>

                            <th class="col-xs-2">Info Accsee</th>

                            <th class="col-xs-2">Sign of LIT</th>

                            <th class="col-xs-2">Sign of Registration</th> -->

                            <th style="width:80px;"><?php echo lang('actions'); ?></th>

                        </tr>

                        </thead>

                        <tbody>

                        <tr>

                            <td colspan="10" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>

                            

                        </tr>

                        </tbody>

                        <tfoot class="dtFilter">

                        <tr class="active">

                            <th style="min-width:30px; width: 30px; text-align: center;">

                                <input class="checkbox checkft" type="checkbox" name="check"/>

                            </th>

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

<div style="display: none;">

        <input type="hidden" name="form_action" value="" id="form_action"/>

        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>

    </div>

    <?//= form_close() ?>

<script type="text/javascript">

    $(document).ready(function () {

        $('#pdf').click(function (event) {

            var value=$('#sel_val').val();

            event.preventDefault();

            window.location.href = "<?=site_url('Ajax_controller/get_bank_list_detail/pdf/?v=1'.$v)?>"+"&sel_val="+value;

            return false;

        });

        $('#excel').click(function (event) {

            var value=$('#sel_val').val();

            event.preventDefault();

            window.location.href = "<?=site_url('Ajax_controller/get_bank_list_detail/0/xls/?v=1'.$v)?>"+"&sel_val="+value;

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