<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open("", 'id="action-form" data-toggle = "validator"');
    // print_r($user_dtl);
    // print_r($room_dtl);
    echo form_hidden("hotel_id",$hotel_id);
    echo form_hidden("user_id",$user_id);
    echo form_hidden("checkin_date",$checkin_date);
    echo form_hidden("checkout_date",$checkout_date);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <p>Booking For User</p>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="first_name">First Name</label>
                                            <input type="text" name="first_name" id="first_name" class="form-control" value="<?=$user_dtl->first_name?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="last_name">Last Name</label>
                                            <input type="text" name="last_name" id="last_name" class="form-control" value="<?=$user_dtl->last_name?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <input type="text" name="gender" id="gender" class="form-control" value="<?=ucwords($user_dtl->gender)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <input type="text" name="address" id="address" class="form-control" value="<?=$user_dtl->address?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" name="city" id="city" class="form-control" value="<?=$user_dtl->city?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="from-group">
                                            <label for="state">State</label>
                                            <input type="text" name="state" id="state" class="form-control" value="<?=$user_dtl->state?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <dov class="form-group">
                                            <label for="contact">Contact</label>
                                            <input type="text" name="contact" id="contact" class="form-control" value="<?=$user_dtl->phone?>">
                                        </dov>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <p>Booking Room</p>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <table class="table table-responsive">
                                        <tr>
                                            <td>Room Category</td>
                                            <td>Room Count</td>
                                            <td>Allocate Room</td>
                                            <td>Room Price</td>
                                            <td>Total Room Price</td>
                                        </tr>
                                        <?php
                                            $total_room_price =0;
                                            foreach ($room_dtl as $room_dtl_key => $room_dtl_value) {
                                                $total_room_price+=$room_dtl_value->total_room_price;
                                        ?>
                                            <tr>
                                                <td><input type="hidden" name="room_categoryname[]" value="<?=$room_dtl_value->categoryname?>"><?=$room_dtl_value->categoryname?></td>
                                                <td id="room_count_<?=$room_dtl_key?>"><input type="hidden" name="room_count[]" value="<?=$room_dtl_value->roomCount?>"><?=$room_dtl_value->roomCount?></td>
                                                <td>
                                                    <select class="form-control room" name="room[]" id="room_<?=$room_dtl_key?>" multiple>
                                                        <?php
                                                            foreach ($room_dtl_value->room as $room_key => $room_value) {
                                                        ?>
                                                            <option value="<?=$room_value->room_id?>"><?=$room_value->room_no?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </td>
                                                <td><input type="hidden" name="price[]" value="<?=$room_dtl_value->price?>"><?=$room_dtl_value->price?></td>
                                                <td><input type="hidden" name="total_room_price[]" value="<?=$room_dtl_value->total_room_price?>"><?=$room_dtl_value->total_room_price?></td>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">Room Amount&nbsp;&nbsp;:</td>
                                            <td id="total_room_price"><input type="hidden" name="all_room_price" id="all_room_price" value="<?=$total_room_price?>"><?=$total_room_price?></td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                GST &nbsp;&nbsp;&nbsp;&nbsp;
                                                <select id="gst" name="gst" style="width: 11%;">
                                                    <option>Select GST</option>
                                                    <option value="0">GST @0%</option>
                                                    <option value="5">GST @5%</option>
                                                    <option value="12">GST @12%</option>
                                                    <option value="18">GST @18%</option>
                                                    <option value="28">GST @28%</option>
                                                </select>
                                                &nbsp;&nbsp;:
                                            </td>
                                            <td id="gst_charge">0.00</td>
                                            <input type="hidden" name="gst_price" value="0.00" id="gst_price">
                                        </tr>
                                        <?php
                                            $total_tax_charge = '';
                                            foreach ($tax as $tax_key => $tax_value) {
                                                if($tax_value->type=="percent"){
                                                    $tax_charge = ($total_room_price * ($tax_value->value/100));
                                                }else{
                                                    $tax_charge =  $tax_value->value;
                                                }
                                                $total_tax_charge +=$tax_charge;
                                        ?>
                                            <tr>
                                                <td colspan='3' style="text-align: right !important;">
                                                    <?=$tax_value->name?>
                                                </td>
                                                <td style="text-align: right !important;">
                                                    <div class="col-sm-11">
                                                        <input type="hidden" name="tax_charge_id[]" value="<?=$tax_value->id?>">
                                                        <input type="text" id="tax_charge_<?=$tax_key?>" name="tax_charge[]" class="form-control tax_charge" value="<?=$tax_value->value.($tax_value->type=="percent"?"%":"")?>">
                                                    </div>&nbsp;&nbsp;:
                                                </td>
                                                <td>
                                                    <input type="text" name="tax_charge_amount[]" id="tax_charge_amount_<?=$tax_key?>" value="<?=$tax_charge?>" class="form-control" readonly>
                                                </td>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                        <input type="hidden" name="total_tax_charge" id="total_tax_charge" value="<?=$total_tax_charge?>">
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                Total Amount &nbsp;&nbsp; :
                                            </td>
                                            <td id="total_amount_td">0.00</td>
                                            <input type="hidden" name="total_amount" id="total_amount" value="0.00">
                                        </tr>
                                        <tr>
                                            <td colspan="3" style="text-align: right !important;">
                                                Coupon
                                            </td>
                                            <td style="text-align: right !important;">
                                                <div class="col-sm-11">
                                                    <select name="coupon" id="coupon" class="form-control coupon_select">
                                                        <option value="">Select Coupon</option>
                                                    </select>
                                                </div>
                                                 &nbsp;&nbsp; :
                                            </td>
                                            <td id="coupon_discount_amount_td">0.00</td>
                                            <input type="hidden" name="coupon_discount_amount" id="coupon_discount_amount" value="0.00">
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                Gross Amount &nbsp;&nbsp;:
                                            </td>
                                            <td id="gross_amount_td"></td>
                                            <input type="hidden" name="gross_amount" id="gross_amount" value="0.00">
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                Addition Discount
                                            </td>
                                            <td>
                                                <input type="text" name="addition_discount"  id="addition_discount" class="form-control" value="0.00">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                Pay Amount &nbsp;&nbsp; :
                                            </td>
                                            <td>
                                                <input type="text" name="pay_amount" id="pay_amount" class="form-control" value="0.00" autocomplete="off">
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">
                                                Due Amount &nbsp;&nbsp; :
                                            </td>
                                            <td>
                                                <input type="text" name="due_amount" id="due_amount" value="0.00" class="form-control" readonly>
                                            </td>
                                        </tr>
                                        <tr>
                                            <td colspan="4" style="text-align: right !important;">Payment Mode &nbsp;&nbsp; :</td>
                                            <td>
                                                <select name="payment_mode" id="payment_mode" class="form-control">
                                                    <option value="">Select Payment Mode</option>
                                                    <option value="Cash">Cash</option>
                                                    <option value="Razorpay">RazorPay</option>
                                                    <option value="Paytm">PayTm</option>
                                                </select>
                                            </td>
                                        </tr>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- <input type="hidden" name="total_row_id" id="total_row_id" value="0"> -->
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
    .coupon_select, .col-sm-12 table tbody td{
      text-align: left !important;
    }
</style>
<script>
var temp_val ='';
$(document).on('change',".room",function(){
    var exp_id = $(this).attr("id").split("_");    
    var room_count = $("#room_count_"+exp_id[1]).text();
    var value = $(this).val();
    var id = $(this).attr("id");
    if(value!= null){
        if(parseInt(room_count) < value.length){
            toastr.error('You can not select more than room from room count !');
            value = temp_val;
            $("#"+id).select2('val',value);
        }else{
            temp_val = value;
        }
    }
});
$(document).on("change","#gst",function(){
    var gst_val = $(this).val();
    var total_room_price = $("#total_room_price").text();
    $("#gst_charge").html((parseFloat(total_room_price) * (parseFloat(gst_val)/100)));
    $("#gst_price").val((parseFloat(total_room_price) * (parseFloat(gst_val)/100)));
    $("#total_amount_td").html(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#total_amount").val(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#gross_amount_td").html(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $("#gross_amount").val(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $("#addition_discount").val($("#gross_amount").val().split(".").length==2?"0."+$("#gross_amount").val().split(".")['1']:"0.00");
    $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
});
var tax_key = <?=$tax_key?>;
$(document).on("blur",".tax_charge",function(){
    var sum = 0;
    var id = $(this).attr("id");
    var id_ext = id.split("_");
    var tax_charge_val = $("#tax_charge_"+id_ext[2]).val();
    var tax_charge_val_length = tax_charge_val.split("%");
    if(tax_charge_val_length.length > 1 && tax_charge_val_length.length==2){
        $("#tax_charge_amount_"+id_ext[2]).val(parseFloat($("#all_room_price").val()) * parseFloat(tax_charge_val_length[0]) / 100);
    }else{
        $("#tax_charge_amount_"+id_ext[2]).val(tax_charge_val_length[0]);
    }
    for (var index =0; index <= tax_key; index++) {
        sum = parseFloat(sum) + parseFloat($("#tax_charge_amount_"+index).val());
    }
    $("#total_tax_charge").val(sum);
    $("#total_amount_td").html(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#total_amount").val(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#gross_amount_td").html(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $("#gross_amount").val(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $("#addition_discount").val($("#gross_amount").val().split(".").length==2?"0."+$("#gross_amount").val().split(".")['1']:"0.00");
    $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
});
$(document).ready(function () {
    $("#total_amount_td").html(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#total_amount").val(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
    $("#gross_amount_td").html(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $("#gross_amount").val(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
    $.fn.myFunction();
    $("#addition_discount").val($("#gross_amount").val().split(".").length==2?"0."+$("#gross_amount").val().split(".")['1']:"0.00");
    $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
});
$.fn.myFunction = function() {
    var array_data={};
    array_data['user_id'] = "1";
    array_data['hotel_id']="39";
    array_data['amount']= 1400;
    var jsonString = JSON.stringify(array_data);
    $.ajax({
        method:"POST",
        url:"<?=base_url('Ajax/check_coupon_for_user')?>",
        data:{data:jsonString,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        cache: false,
        success:function(res){
            $("#coupon").html(res);
        }
    });
}
$(document).on("change","#coupon",function(){
    var coupon_id = $("#coupon").val();
    if(coupon_id!=''){
        $.ajax({
            method:"POST",
            url:"<?=base_url('Ajax/check_coupon_by_id')?>",
            data:{coupon_id:coupon_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType:"json",
            success:function(res){
                if(res.discountType=="flat"){
                    $("#coupon_discount_amount").val(res.discountValue);
                    $("#coupon_discount_amount_td").html(res.discountValue);
                }else{
                    var discount_val = (parseFloat($("#total_amount").text()) * (parseFloat(res.discountValue) / 100)).toFixed(2);
                    if(parseFloat(res.maximumDiscount) >= parseFloat(discount_val)){
                        $("#coupon_discount_amount").val(discount_val);
                        $("#coupon_discount_amount_td").html(discount_val);
                    }else{
                        $("#coupon_discount_amount").val(res.maximumDiscount);
                        $("#coupon_discount_amount_td").html(res.maximumDiscount);
                    }
                }
                $("#total_amount_td").html(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
                $("#total_amount").val(parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) + parseFloat($("#total_tax_charge").val()));
                $("#gross_amount_td").html(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
                $("#gross_amount").val(parseFloat($("#total_amount").val()) - parseFloat($("#coupon_discount_amount").val()));
                $("#addition_discount").val($("#gross_amount").val().split(".").length==2?"0."+$("#gross_amount").val().split(".")['1']:"0.00");
                $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
            }
        });
    }
});
$(document).on("keyup","#addition_discount",function(){
    if($(this).val()!=''){
        if($.isNumeric($(this).val())){
            $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
        }else{
            $("#addition_discount").val($("#gross_amount").val().split(".").length==2?"0."+$("#gross_amount").val().split(".")['1']:"0.00");
            $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
            alert("Please Enter only Numeric value !");
        }    
    }else{
        $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()==''?"0.00":$("#addition_discount").val()) - parseFloat($("#pay_amount").val()));
    }
});
$(document).on("keyup","#pay_amount",function(){
    if($(this).val()!=''){
        if($.isNumeric($(this).val())){
            $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()==''?"0.00":$("#addition_discount").val()) - parseFloat($("#pay_amount").val()==""?"0.00":$("#pay_amount").val()));
        }else{
            alert("Please Enter only Numeric value !");
            $(this).val('');
            $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()==''?"0.00":$("#addition_discount").val()) - parseFloat($("#pay_amount").val()==""?"0.00":$("#pay_amount").val()));
        }
    }else{
        $("#due_amount").val(parseFloat($("#gross_amount").val()) - parseFloat($("#addition_discount").val()==''?"0.00":$("#addition_discount").val()) - parseFloat($("#pay_amount").val()==""?"0.00":$("#pay_amount").val()));
    }
});
</script>