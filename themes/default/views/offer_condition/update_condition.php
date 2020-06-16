<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/update-condition?id='.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_offer_room_type);
    
    // print_r($get_offer_condition);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-edit"></i><?=$get_offer_condition->name?></h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="offer_name">Name</label>
                    <input type="text" name="offer_name" id="offer_name" class="form-control" value="<?=set_value('offer_name')?set_value('offer_name'):$get_offer_condition->name?>" placeholder="Name">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="offer_condition">Description</label>
                    <!-- <textarea name="offer_condition" id="offer_condition" class="form-control" autocomplete="off" placeholder="Short Description"><?=set_value('offer_condition')?set_value('offer_condition'):$get_offer_condition->description?></textarea> -->
                    <input type="text" name="offer_condition" id="offer_condition" class="form-control" autocomplete="off" placeholder="Short Description" value="<?=set_value('offer_condition')?set_value('offer_condition'):$get_offer_condition->description?>">
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Rule Validity</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_from">Effective Date</label>
                    <input type="text" name="offer_from" placeholder="Expiry Date" id="offer_from" class="form-control datetime" value="<?=set_value('offer_from')?set_value('offer_from'):$this->sma->hrld($get_offer_condition->discount_from)?>" autocomplete="off">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_to">Expiry Date</label>
                    <input type="text" name="offer_to" placeholder="Expiry Date" id="offer_to" class="form-control datetime" value="<?=set_value('offer_to')?set_value('offer_to'):$this->sma->hrld($get_offer_condition->discount_to)?>" autocomplete="off">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label>Status</label>
                    <div class="radio">
                        <label><input type="radio" name="offer_status" value="Active" <?=($this->input->post('offer_status') ==  'Active'?'checked':($get_offer_condition->status=='Active'?'checked':''))?>/> Active</label>
                        <label><input type="radio" name="offer_status" value="Deactive" <?=($this->input->post('offer_status') ==  'Inactive'?'selected':($get_offer_condition->status=='Inactive'?'selected':''))?>/> Inactive</label>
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
                        <label><input type="radio" name="add_discount" value="discount" <?=($this->input->post('add_discount') ==  'discount'?'checked':($get_offer_condition->add_discount=='discount'?'checked':''))?>/> Discount</label>
                        <label><input type="radio" name="add_discount" value="add" <?=($this->input->post('add_discount') ==  'add'?'checked':($get_offer_condition->add_discount=='add'?'checked':''))?>/> Add</label>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_rate_amount">Amount</label>
                    <input type="text" name="offer_rate_amount" id="offer_rate_amount" class="form-control text-right" value="<?=set_value('offer_rate_amount')?set_value('offer_rate_amount'):($get_offer_condition->rate_in_amount==0.00?"":$get_offer_condition->rate_in_amount)?>" autocomplete="off" placeholder="Value as Amount" onkeyup="chek_number(this.id)";>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="offer_rate_percentage">Percentage</label>
                    <input type="text" name="offer_rate_percentage" id="offer_rate_percentage" class="form-control text-right" value="<?=set_value('offer_rate_percentage')?set_value('offer_rate_percentage'):($get_offer_condition->rate_in_percentage==0.00?"":$get_offer_condition->rate_in_percentage)?>" autocomplete="off" placeholder="Value as Percentage" onkeyup="chek_number(this.id)";>
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Select Hotel and Room Type</h4>
                <hr class="seperator">
            </div>

            <div class="col-sm-12">
                <table id="myTable" class="table">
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
                        <?php
                            if(count($get_offer_room_type) > 0)
                            {
                            foreach ($get_offer_room_type as $key => $value) {
                        ?>
                            <tr <?=$key>0?'id=row_'.$key:''?>>
                                <td>
                                    <?= form_dropdown("hotel_name[]",$hotels,$value->hotel_id,'class="form-control" ');?>
                                    
                                </td>
                                <td>
                                    <select name="room_type[<?=$key?>][]" class="form-control" placeholder="Select Room Type" multiple>
                                        <!-- <option value="" readonly>Select room Type</option> -->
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
                        }else{
                        ?>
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
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-sm-12">
                <input type="hidden" name="total_row_id" id="total_row_id" value="<?=$key?>">
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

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
