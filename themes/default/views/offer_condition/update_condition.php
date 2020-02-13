<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/update-condition/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_offer_room_type);
    
    // print_r($room_type_value);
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
                        <input type="text" name="offer_name" id="offer_name" class="form-control" value="<?=set_value('offer_name')?set_value('offer_name'):$get_offer_condition->name?>" placeholder="Enter Offer Name">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_from">Offer From</label>
                        <input type="text" name="offer_from" placeholder="Enter Start Offer Date " id="offer_from" class="form-control datetime" value="<?=set_value('offer_from')?set_value('offer_from'):$this->sma->hrld($get_offer_condition->discount_from)?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_to">Offer To</label>
                        <input type="text" name="offer_to" placeholder="Enter End Offer Date" id="offer_to" class="form-control datetime" value="<?=set_value('offer_to')?set_value('offer_to'):$this->sma->hrld($get_offer_condition->discount_to)?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_condition">Condition</label>
                        <input type="text" name="offer_condition" id="offer_condition" class="form-control" value="<?=set_value('offer_condition')?set_value('offer_condition'):$get_offer_condition->condition?>" autocomplete="off" placeholder="Enter Offer Condition">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_amount">Amount</label>
                        <input type="text" name="offer_rate_amount" id="offer_rate_amount" class="form-control" value="<?=set_value('offer_rate_amount')?set_value('offer_rate_amount'):($get_offer_condition->rate_in_amount==0.00?"":$get_offer_condition->rate_in_amount)?>" autocomplete="off" placeholder="Enter Discount Rate in Amount" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_percentage">Percentage</label>
                        <input type="text" name="offer_rate_percentage" id="offer_rate_percentage" class="form-control" value="<?=set_value('offer_rate_percentage')?set_value('offer_rate_percentage'):($get_offer_condition->rate_in_percentage==0.00?"":$get_offer_condition->rate_in_percentage)?>" autocomplete="off" placeholder="Enter Discoutn Rate in Percentage" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_status">Offer Status</label>
                        <select name="offer_status" id="offer_status" class="form-control">
                            <option value="0">Select Status</option>
                            <option value="Active" <?=($this->input->post('offer_status') ==  'Active'?'selected':($get_offer_condition->status=='Active'?'selected':''))?>>Active</option>
                            <option value="Deactive"  <?=($this->input->post('offer_status') ==  'Deactive'?'selected':($get_offer_condition->status=='Deactive'?'selected':''))?>>Deactive</option>
                            <option value="coming_soon" <?=($this->input->post('offer_status') ==  'coming_soon'?'selected':($get_offer_condition->status=='coming_soon'?'selected':''))?>>Coming Soon</option>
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
                                    <?php
                                        foreach ($get_offer_room_type as $key => $value) {
                                    ?>
                                        <tr <?=$key>0?'id=row_'.$key:''?>>
                                            <td>
                                                <select name="hotel_name_<?=$key?>" id="hotel_<?=$key?>" class="form-control">
                                                    <option value="">Select Hotel</option>
                                                    <option value="0">All Hotel</option>
                                                    <?php
                                                        foreach ($get_hotel as $get_hotel_key => $get_hotel_value) {
                                                          echo '<option value="'.$get_hotel_value->id.'" '.($get_hotel_value->id==$value->hotel_id?"selected":"").'>'.$get_hotel_value->hotel_name.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <select name="room_type_<?=$key?>[]" id="room_type_<?=$key?>" class="form-control" multiple>
                                                    <option value="" readonly>Select room Type</option>
                                                    <?php
                                                        foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) {
                                                          echo '<option value="'.$sel_room_type_value->id.'"'.(in_array($sel_room_type_value->id, $value->room)?"selected":"").'>'.$sel_room_type_value->name.'</option>';
                                                        }
                                                    ?>
                                                </select>
                                            </td>
                                            <td>
                                                <?php
                                                    if($key>0){
                                                ?>
                                                    <button type="button" class="ibtnDel btn btn-md btn-danger" id="<?=$key?>" onclick="remove_row(this.id)">-</button>
                                                <?php
                                                    }else{
                                                ?>
                                                    <button type="button" id="addrow" class="btn btn-default btn-add">+</button>
                                                <?php
                                                    }
                                                ?>
                                            </td>
                                        </tr>
                                    <?php
                                        }
                                    ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <input type="hidden" name="total_row_id" id="total_row_id" value="<?=$key?>">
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
    var counter = <?=$key+1?>;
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
