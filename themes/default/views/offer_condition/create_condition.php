<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Add New Rule</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="offer_name">Name</label>
                    <input type="text" name="offer_name" id="offer_name" class="form-control" value="<?=set_value('offer_name')?>" placeholder="Name" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="offer_condition">Description</label>
                    <!-- <textarea maxlength="100" class="form-control" id="offer_condition" name="offer_condition" value="<?=set_value('offer_condition')?>" placeholder="Short Description"></textarea> -->
                    <input type="text"  maxlength="100" class="form-control" id="offer_condition" name="offer_condition" value="<?=set_value('offer_condition')?>" placeholder="Short Description">
                    <!-- // <input type="text" name="offer_condition" id="offer_condition" class="form-control" value="<?=set_value('offer_condition')?>" autocomplete="off" placeholder="Enter Offer Condition"> -->
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Rule Validity</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_from">Effective Date</label>
                    <input type="text" name="offer_from" placeholder="Effective Date" id="offer_from" class="form-control datetime" value="<?=set_value('offer_from')?>" autocomplete="off" required>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_to">Expiry Date</label>
                    <input type="text" name="offer_to" placeholder="Expiry Date" id="offer_to" class="form-control datetime" value="<?=set_value('offer_to')?>" autocomplete="off" required>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label>Status</label>
                    <div class="radio">
                        <label><input type="radio" name="offer_status" value="Active" checked/> Active</label>
                        <label><input type="radio" name="offer_status" value="Inactive"/> Inactive</label>
                    </div>
                </div>
            </div>
            
            <div class="col-sm-12">
                <h4>Amount or Percentange</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label>Type</label>
                    <div class="radio">
                        <label><input type="radio" name="add_discount" value="discount" checked/> Discount</label>
                        <label><input type="radio" name="add_discount" value="add"/> Add</label>
                    </div>
                </div>
                
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_rate_amount">Amount</label>
                    <input type="text" name="offer_rate_amount" id="offer_rate_amount" class="form-control text-right" value="<?=set_value('offer_rate_amount')?>" autocomplete="off" placeholder="Value as Amount" onkeyup="chek_number(this.id)";>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_rate_percentage">Percentage</label>
                    <input type="text" name="offer_rate_percentage" id="offer_rate_percentage" class="form-control text-right" value="<?=set_value('offer_rate_percentage')?>" autocomplete="off" placeholder="Value as Percentage" onkeyup="chek_number(this.id)";>
                </div>
            </div>
            
            <div class="col-sm-12">
                <h4>Select Hotel and Room Type</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-12">
                <table id="myTable" class="table table-condensed">
                    <tbody>
                        <tr>
                            <td class="col-sm-6">
                                Hotel
                            </td>
                            <td class="col-sm-6">
                                Room Type
                            </td>
                            <td>
                                Action
                            </td>
                        </tr>
                        <tr>
                            <td>
                                <?= form_dropdown("hotel_name[]",$hotels,'0','class="form-control" ');?>
                                
                            </td>
                            <td>
                                <select name="room_type[0][]" class="form-control" placeholder="Select Room Type" multiple>
                                    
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
            <div class="col-sm-12">
                <input type="hidden" name="total_row_id" id="total_row_id" value="0">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-info reset">Reset</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

<script type="text/javascript">
$(document).ready(function(){
    $('.datetime').datetimepicker({
        startDate: new Date(),
        format: site.dateFormats.js_ldate, 
        fontAwesome: true, 
        language: 'sma', 
        weekStart: 1, 
        todayBtn: 1, 
        autoclose: 1, 
        todayHighlight: 1, 
        startView: 2, 
        forceParse: 0
    });
    if($("#offer_rate_amount").val()!=''){
        $("#offer_rate_percentage").attr('readonly',true);
    }
    if($("#offer_rate_percentage").val()!=''){
        $("#offer_rate_amount").attr('readonly',true);
    }
    var counter = 1;
    $("#addrow").click(function(){
        // $("#myTable").append('<tr id="row_'+counter+'"><td><select name="hotel_name_'+counter+'" id="hotel_'+counter+'" class="form-control"><option value="">Select Hotel</option><option value="0">All Hotel</option><?php foreach ($get_hotel as $get_hotel_key => $get_hotel_value) { echo '<option value="'.$get_hotel_value->id.'">'.$get_hotel_value->hotel_name.'</option>'; } ?></select></td><td><select name="room_type_'+counter+'[]" id="room_type_'+counter+'" class="form-control" multiple><option value="" readonly>Select room Type</option><?php foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) { echo '<option value="'.$sel_room_type_value->id.'">'.$sel_room_type_value->name.'</option>'; } ?></select></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
        var selectEle = `<?= form_dropdown("hotel_name[]",$hotels,'0','class="form-control select"');?>`;
        $("#myTable").append('<tr id="row_'+counter+'"><td>'+selectEle+'</td><td><select name="room_type['+counter+'][]" class="form-control" multiple><option value="" readonly>Select room Type</option><?php foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) { echo '<option value="'.$sel_room_type_value->id.'">'.$sel_room_type_value->name.'</option>'; } ?></select></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
        $("select").select2();
        $("#room_type_"+counter).select2();
        $("#total_row_id").val(counter);
        counter++;
    });
});
var remove_row = function(id){
    $("#row_"+id).remove();
}
function process(date){
    var month_array = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]
    var date = date;
    var dateTime = date.split(" ");
    var day = dateTime[1];
    var month = jQuery.inArray( dateTime[2].replace(/,/g , ''), month_array )+1;
    var year = dateTime[3];
    var time = dateTime[4].split(":");
    //(year, month, day, hours, minutes, seconds, milliseconds)
    //subtract 1 from month because Jan is 0 and Dec is 11
    return new Date(year, (month-1), day, time[0], time[1], 0, 0);
}
$("#offer_to").change(function(){
    var from_date = $("#offer_from").val();
    var to_date =  $(this).val();
    if(from_date!=''){
        if(process(from_date)>process(to_date)){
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