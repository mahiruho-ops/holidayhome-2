<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    // echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
    // print_r($user_dtl);
    // print_r($room_dtl);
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
                                            <td colspan="4" style="text-align: right !important;">Total Amount&nbsp;&nbsp;:</td>
                                            <td id="total_room_price"><input type="hidden" name="all_room_price" value="<?=$total_room_price?>"><?=$total_room_price?></td>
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
                                            // print_r($tax);
                                            foreach ($tax as $tax_key => $tax_value) {
                                        ?>
                                            <tr>
                                                <td colspan='3' style="text-align: right !important;">
                                                    <?=$tax_value->name?>
                                                </td>
                                                <td>
                                                    <div class="col-sm-11">
                                                        <input type="text" id="tax_charge_<?=$tax_key?>" name="tax_charge[]" class="form-control tax_charge" value="<?=$tax_value->value.($tax_value->type=="percent"?"%":"")?>">
                                                    </div>&nbsp;&nbsp;:
                                                </td>
                                                <td id="tax_charge_amount_<?=$tax_key?>"></td>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- <input type="hidden" name="total_row_id" id="total_row_id" value="0"> -->
                  <!-- <button type="submit" class="btn btn-primary">sumbit</button> -->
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
    
    
});
$(document).on("blur",".tax_charge",function(){
    var id = $(this).attr("id");
    alert($(this).val());
    // alert($(this).attr("id"));
});
</script>