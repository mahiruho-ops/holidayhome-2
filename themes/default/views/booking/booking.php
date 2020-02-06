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
            'sAjaxSource': '<?= site_url('Ajax/search_hotel') ?>',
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
            }, null, null,null,null,{"bSortable":false}],
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                if(aData[5] == 'Deactive')
                {
                    $(nRow).find('li.hotel_room').remove();
                }        
            },
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[Hotel Name]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[Address]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[Contact]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[City]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[Status]", filter_type: "text", data: []},
        ], "footer");
    });
</script>

    <?php
    echo form_open(AUTHOR_URL.'offer-condition/update-condition/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_offer_room_type);
    
    // print_r($room_type_value);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Hotel Booking</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="form-group">
                    <!-- <label for="offer_name">Search Location</label> -->
                    <div class="input-group">
                        <!-- <input class="typeahead form-control" type="text"> -->
                        <input type="text" name="title" class="form-control" id="title" placeholder="Search Location">
                          <span class="input-group-btn">
                            <button class="btn btn-primary" type="button"><i class="fa fa-search fa-fw"></i> Search</button>
                          </span>
                    </div>
                </div>
            </div>

            <div class="col-lg-12">
                <div class="table-responsive">
                    <table id="rcvTable" cellpadding="0" cellspacing="0" border="0"
                           class="table table-bordered table-hover table-striped">
                        <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth col-xs-1" type="checkbox" name="check"/>
                            </th>
                            <th class="col-xs-2">Hotel Name</th>
                            <th class="col-xs-2">Address</th>
                            <th class="col-xs-2">Contact</th>
                            <th class="col-xs-2">City</th>
                            <th class="col-xs-2">Status</th>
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
                        </tr>
                        </tfoot>
                    </table>
                </div>
                
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

<script type="text/javascript">
    $(document).ready(function(){
        $('#title').autocomplete({
            source: "<?php echo site_url('Booking_Controller/get_autocomplete');?>",
            select: function (event, ui) {
                $('[name="title"]').val(ui.item.label);
            }
        });

    });
</script>