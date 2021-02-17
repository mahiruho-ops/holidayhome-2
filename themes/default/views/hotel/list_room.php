<?php defined('BASEPATH') OR exit('No direct script access allowed');
// print_r($hotel_id);
// die();
?>
<script type="text/javascript">
    //var dtypes = 
    $(document).ready(function () {
        var oTable = $('#rcvTable').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true,'bServerSide': true,
            'sAjaxSource': '<?= site_url('Ajax/get_hotel_room') ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>",
                    
                });
                aoData.push({
                    "name": "hotel_id",
                    "value": "<?=$hotel_id?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            "aoColumns": [{
                "bSortable": false,
                "mRender": checkbox
            },null, null,{"bSearchable":false},{"mRender":function(x){
                if(x == "Blocked")
                {
                    return "Management";
                }
                if(x == "Hold")
                {
                    return "Under maintainance";
                }
                return x;
            }},{"bSortable":false}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                $(nRow).find('td:eq(0),td:eq(1)').addClass('text-right');
                if(aData[5] == 'Deactive')
                {
                    $(nRow).find('li.hotel_room').remove();
                }        
            },
        }).fnSetFilteringDelay().dtFilter([
            
            {column_number: 1, filter_default_label: "[Room No]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[Floor No]", filter_type: "text", data: []},
            {
                column_number: 4, select_type: 'select2',
                select_type_options: {
                    placeholder: 'Status',
                    width: '100%',
                    style: 'width:100%;',
                    minimumResultsForSearch: -1,
                    allowClear: true
                },
                data: [{value: 'Available', label: 'Available'},{value:'Blocked',label:'Management'}, {value: 'Hold', label: 'Under maintainance'}]
            }
        ], "footer");
    });
</script>
<?php
    echo form_open('', 'id="action-form"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Room List ( Hotel Name : <?=$hotel_name?>)</h2>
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
                        <li>
                            <a href="<?="admin/hotel/add-room?id=$hotel_id"?>"><i class="fa fa-file-pdf-o"></i> New Room</a>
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
                            <th class="col-xs-2">Room No</th>
                            <th class="col-xs-2">Floor No</th>
                            <th class="col-xs-5">Room Type(Price, Child, Adult) </th>
                            <th class="col-xs-2">Status</th>
                            <th style="width:80px;" class="col-xs-2"><?php echo lang('actions'); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="6" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                            
                        </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                        <tr class="active">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th style="width:85px;">Actions</th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
</div>
<div style="display: none;">
        <input type="hidden" name="sel_val" id="sel_val" value="">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>
<script type="text/javascript">
$(document).ready(function () {
    $('#pdf').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_hotel_room/pdf/?v=')?>"+"<?=$hotel_id?>"+"&sel_val="+value;
        return false;
    });
    $('#xls').click(function (event) {
        var value=$('#sel_val').val();
        event.preventDefault();
        window.location.href = "<?=site_url('Ajax/get_hotel_room/0/xls/?v='.$hotel_id)?>"+"&sel_val="+value;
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