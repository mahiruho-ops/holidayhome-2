<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Add Offer Condition</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_name">Offer Name</label>
                        <input type="text" name="offer_name" id="offer_name" class="form-control" value="<?=set_value('offer_name')?>" placeholder="Enter Offer Name">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_from">Offer From</label>
                        <input type="text" name="offer_from" placeholder="Enter Start Offer Date " id="offer_from" class="form-control datetime" value="<?=set_value('offer_from')?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_to">Offer To</label>
                        <input type="text" name="offer_to" placeholder="Enter End Offer Date" id="offer_to" class="form-control datetime" value="<?=set_value('offer_to')?>" autocomplete="off">
                    </div>
                </div>
                <!-- <div class="col-sm-4">
                    <div class="form-group">
                        <label for="hotel">Hotel</label>
                        <select name="hotel[]" id="hotel" class="form-control">
                            <option value="">Select Hotel</option>
                            <option value="0">All Hotel</option>
                            <?php
                                // foreach ($get_hotel as $get_hotel_key => $get_hotel_value) {
                                  // echo '<option value="'.$get_hotel_value->id.'">'.$get_hotel_value->hotel_name.'</option>';
                                // }
                            ?>
                        </select>
                    </div>
                </div> -->
                <!-- <div class="col-sm-4">
                    <div class="form-group">
                        <label for="room_type">Room Type</label>
                        <select name="room_type[]" id="room_type" class="form-control" multiple>
                            <option value="" readonly>Select room Type</option>
                            <?php
                                // foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) {
                                  // echo '<option value="'.$sel_room_type_value->id.'">'.$sel_room_type_value->name.'</option>';
                                // }
                            ?>
                        </select>
                    </div>
                </div> -->
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_condition">Condition</label>
                        <input type="text" name="offer_condition" id="offer_condition" class="form-control" value="<?=set_value('offer_condition')?>" autocomplete="off" placeholder="Enter Offer Condition">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_amount">Amount</label>
                        <input type="text" name="offer_rate_amount" id="offer_rate_amount" class="form-control" value="<?=set_value('offer_rate_amount')?>" autocomplete="off" placeholder="Enter Discount Rate in Amount" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_percentage">Percentage</label>
                        <input type="text" name="offer_rate_percentage" id="offer_rate_percentage" class="form-control" value="<?=set_value('offer_rate_percentage')?>" autocomplete="off" placeholder="Enter Discoutn Rate in Percentage" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_status">Offer Status</label>
                        <select name="offer_status" id="offer_status" class="form-control">
                            <option value="">Select Status</option>
                            <option value="Active">Active</option>
                            <option value="Deactive">Deactive</option>
                            <option value="coming_soon">Coming Soon</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading mainbg">Hotel List</div>
                        <div class="panel-body">
                            <table id="myTable" class="table">
                                <tbody>
                                    <tr>
                                        <td class="col-sm-6">
                                            <label for="hotel">Hotel</label>
                                        </td>
                                        <td class="col-sm-6">
                                            <label for="room_type">Room Type</label>
                                        </td>
                                        <td>
                                            <label>Action</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <select name="hotel_name_0" id="hotel_0" class="form-control">
                                                <option value="">Select Hotel</option>
                                                <option value="0">All Hotel</option>
                                                <?php
                                                    foreach ($get_hotel as $get_hotel_key => $get_hotel_value) {
                                                      echo '<option value="'.$get_hotel_value->id.'">'.$get_hotel_value->hotel_name.'</option>';
                                                    }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <select name="room_type_0[]" id="room_type_0" class="form-control" multiple>
                                                <option value="" readonly>Select room Type</option>
                                                <?php
                                                    foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) {
                                                      echo '<option value="'.$sel_room_type_value->id.'">'.$sel_room_type_value->name.'</option>';
                                                    }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <button type="button" id="addrow" class="btn btn-default btn-add">+</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <input type="hidden" name="total_row_id" id="total_row_id" value="0">
                  <button type="submit" class="btn btn-primary">sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<style type="text/css">
    .display{
      display: block;
    }
    .mar-top{
      margin-top: 30px;
    }
    .col-sm-12 table tbody td{
      text-align: left !important;
    }
</style> 
<script type="text/javascript">
$(document).ready(function(){
    if($("#offer_rate_amount").val()!=''){
        $("#offer_rate_percentage").attr('readonly',true);
    }
    if($("#offer_rate_percentage").val()!=''){
        $("#offer_rate_amount").attr('readonly',true);
    }
    var counter = 1;
    $("#addrow").click(function(){
        $("#myTable").append('<tr id="row_'+counter+'"><td><select name="hotel_name_'+counter+'" id="hotel_'+counter+'" class="form-control"><option value="">Select Hotel</option><option value="0">All Hotel</option><?php foreach ($get_hotel as $get_hotel_key => $get_hotel_value) { echo '<option value="'.$get_hotel_value->id.'">'.$get_hotel_value->hotel_name.'</option>'; } ?></select></td><td><select name="room_type_'+counter+'[]" id="room_type_'+counter+'" class="form-control" multiple><option value="" readonly>Select room Type</option><?php foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) { echo '<option value="'.$sel_room_type_value->id.'">'.$sel_room_type_value->name.'</option>'; } ?></select></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
        $("#hotel_"+counter).select2();
        $("#room_type_"+counter).select2();
        $("#total_row_id").val(counter);
        counter++;
    });
});
var remove_row = function(id){
    $("#row_"+id).remove();
}
function process(date){
    var dateTime = date.split(" ");
    var date = dateTime[0].split("/");
    var time = dateTime[1].split(":");

    //(year, month, day, hours, minutes, seconds, milliseconds)
    //subtract 1 from month because Jan is 0 and Dec is 11
    return new Date(date[2], (date[1]-1), date[0], time[0], time[1], 0, 0);
}
$("#offer_to").change(function(){
    var from_date = $("#offer_from").val();
    var to_date =  $(this).val();
    if(from_date!=''){
        if(process(from_date+':00')>process(to_date+':00')){
            toastr.error("Offer End Date can't before Offer Start Date !");
            $(this).val('');
        }
    }else{
        toastr.error("Please Select Offer Start Date !");
        $(this).val('');
        $("#offer_from").focus();
    }
});  
var chek_number= function(id){
    if(id=="offer_rate_amount"){
        if($("#"+id).val()!=''){
            if(!$.isNumeric($("#"+id).val())){
                toastr.error("Please Enter only numeric value");
                $("#"+id).val('');
                $("#offer_rate_percentage").attr('readonly',false);
            }else{
                $("#offer_rate_percentage").attr('readonly',true);    
            }
        }else{
            $("#offer_rate_percentage").attr('readonly',false);
        }
    }else{
        if($("#"+id).val()!=''){
            if(!$.isNumeric($("#"+id).val())){
                toastr.error("Please Enter only numeric value");
                $("#"+id).val('');
                $("#offer_rate_amount").attr('readonly',false);
            }else{
                $("#offer_rate_amount").attr('readonly',true);
            }
        }else{
            $("#offer_rate_amount").attr('readonly',false);
        }
    }
}
</script>