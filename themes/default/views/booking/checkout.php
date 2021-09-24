<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'booking/search', 'id="search-form" data-toggle = "validator"');
//var_dump($user_dtl);
?>
<div class="panel panel-success">
<div class="panel-heading">
    <h4 class="panel-title">
        
        <a data-toggle="collapse" href="#searchPanel"><?=$_GET['searchString'] . " | {$this->sma->hrsd($checkin_date)} - {$this->sma->hrsd($checkout_date)}"?></a>
    </h4>
    <!-- <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span> -->
</div>
<div class="panel-body panel-collapse collapse" id="searchPanel">
    <?php
        $this->load->view($this->theme . 'search');
    ?>
</div>
</div>
<?=form_close()?>
<?php
    echo form_open("admin/booking/finalstep", 'id="action-form" data-toggle = "validator"');
    echo form_hidden("hotel_id",$hotel_id);
    echo form_hidden("checkin_date",$checkin_date);
    echo form_hidden("checkout_date",$checkout_date);
    echo form_hidden('user[user_id]',$user_dtl->user_id);
    if(empty($user_dtl->user_id))
    {
        echo form_hidden('user[first_name]',$user_dtl->first_name);
        echo form_hidden('user[last_name]',$user_dtl->last_name);
        echo form_hidden('user[gender]',$user_dtl->gender);
        echo form_hidden('user[address]',$user_dtl->address);
        echo form_hidden('user[city]',$user_dtl->city);
        echo form_hidden('user[state]',$user_dtl->state);
        echo form_hidden('user[phone]',$user_dtl->phone);
        echo form_hidden('user[pincode]',$user_dtl->pincode);
        echo form_hidden('user[email]',$user_dtl->email);
    }
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-hotel"></i><?="{$hotel_detail['hotel_name']} | {$this->sma->hrsd($checkin_date)} - {$this->sma->hrsd($checkout_date)}"?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md-6">
                
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$hotel_images[0]['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$hotel_detail['hotel_name']?></h3>
                        <address>
                            <?=$hotel_detail['addrs']?><br>
                            <?=$hotel_detail['cityName'] . ", " .  $hotel_detail['stateName'] . ", Pin - " . $hotel_detail['pin_code']?><br>
                            <abbr title="Phone">P:</abbr> <?=$hotel_detail['contact']?>
                        </address>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <?php $this->load->view($this->theme . 'customer',array('user_dtl'=>$user_dtl))?>
               <!--  <h3 class="header">
                    Booking For : <?="$user_dtl->first_name $user_dtl->last_name"?><?php
                    if($user_dtl->is_management){
                    ?>
                        (Management)
                    <?php
                    }
                    ?>
                </h3>
                <address>
                    <?=$user_dtl->address?><br>
                    <?=$user_dtl->cityName . ", " .  $user_dtl->stateName . ", Pin - " . $user_dtl->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$user_dtl->phone?>
                </address> -->
                
            </div>
            <div class="col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Room Detail</h4>
                    </div>
                    <table class="table table-responsive">
                        <tbody>
                            <tr>
                                <td colspan="4" class="text-right">Booking type &nbsp;&nbsp;: </td>
                                <td class="text-right">
                                    <label><input type="radio" name="booking_type" value="general" id="generalCheck" <?=!isset($_GET['booking_type'])?'checked':($_GET['booking_type']=='general'?'checked':'')?>> General</label>
                                    <label><input type="radio" name="booking_type" value="inspection" id="inspectionCheck" <?=$_GET['booking_type']=='inspection'?'checked':''?>> Inspection</label>
                                </td>
                            </tr>
                        
                        
                            <tr>
                                <th>Room </th>                
                                <th>Allocate Room</th>
                                <th class="text-right">Rate/night</th>
                                <th class="text-right">Gst(%)</th>
                                <th class="text-right">Cost</th>
                            </tr>
                        
                        
                        <?php
                            $date1 = date_create($checkin_date);
                            $date2 = date_create($checkout_date);
                            $diff = date_diff($date1,$date2);
                            $total_room_price =0;
                            $total=0;
                            $total_gst = 0;
                            $total_gst_price =0;
                            $total_room_count = 0;
                            foreach ($room_dtl as $room_dtl_key => $room_dtl_value) {
                                if($room_dtl_value->roomCount == 0)
                                {
                                    continue;
                                }
                                
                                $gstObject = $this->sma->taxAsPerRate($taxes,$room_dtl_value->price);
                                //var_dump($gstObject);
                                $gst = $gstObject->tax_percentage;
                                $total = ($room_dtl_value->total_room_price * ($diff->days==0?1:$diff->days));
                                $total_gst = $total * ($gst/100);
                                $total_gst_price +=$total_gst;
                                $room_cost = ($room_dtl_value->total_room_price * ($diff->days==0?1:$diff->days));
                                $room_cost_with_gst = $room_cost + $total_gst;
                                $total_room_price+=$room_cost;
                                $total_room_count+=$room_dtl_value->roomCount;
                        ?>
                            <tr>
                                <td>
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][category_id]" value="<?=$room_dtl_value->category_id?>">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][categoryname]" value="<?=$room_dtl_value->categoryname?>">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][caution_money]" value="<?=$hotel_detail['caution_money']?>">
                                    <input type="hidden" id="room_count_<?=$room_dtl_key?>" name="room[<?=$room_dtl_key?>][room_count]" value="<?=$room_dtl_value->roomCount?>">
                                    <?=$room_dtl_value->categoryname?> x <?=$room_dtl_value->roomCount?> <b>Room(s)</b> For <?=($diff->days==0?1:$diff->days)?> Night(s)
                                </td>
                                <td>
                                    <div class="form-group">
                                    <select class="form-control room" data-maximum-selection-length="<?=$room_dtl_value->roomCount?>" name="room[<?=$room_dtl_key?>][room_id][]" id="room_<?=$room_dtl_key?>" multiple required>
                                        <?php
                                            $not_select_room = array();
                                            foreach ($room_dtl_value->room as $room_key => $room_value) {
                                                $not_select_room[$room_value->room_id]=$room_value->room_id;
                                            $val = $room_value->room_id."_".$room_value->room_no."_".($room_value->status=='Blocked'?'true':'false');
                                            $selected = "";
                                            if(isset($_GET['room']))
                                            {
                                                $selected = in_array($val,$_GET['room'][$room_dtl_key]['room_id'])?'selected':'';
                                            }
                                        ?>
                                            <option value="<?=$room_value->room_id?>_<?=$room_value->room_no?>_<?=$room_value->status=='Blocked'?'true':'false'?>" data-ismanagement='<?=$room_value->status=="Blocked"?"true":"false"?>' <?=$selected?>>
                                                <?=$room_value->room_no?>
                                                <?=$room_value->status=="Blocked"?"(M)":""?>        
                                            </option>
                                        <?php
                                            }
                                        ?>
                                    </select>
                        </div>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][not_select_room]" value="<?=implode($not_select_room,',')?>">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][rate]" value="<?=$room_dtl_value->price?>"><?=$this->sma->formatMoney($room_dtl_value->price)?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][gst_value]" value="<?=$total_gst?>">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][gst_rate]" value="<?=$gst?>">
                                    <?=$this->sma->formatMoney($total_gst) . ' (' . $gst . '%)'?>
                                </td>
                                <td class="text-right">
                                    <input type="hidden" name="room[<?=$room_dtl_key?>][cost]" value="<?=$room_cost?>"><?=$this->sma->formatMoney($room_cost)?>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                        <tr>
                            <td colspan="4" class="text-right">Room cost&nbsp;&nbsp;:</td>
                            <td id="total_room_price" class="text-right">
                                <input type="hidden" name="all_room_price" id="all_room_price" value="<?=$total_room_price?>"><?=$this->sma->formatMoney($total_room_price)?>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                                GST &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                <span id="gst_charge"><?=$this->sma->formatMoney($total_gst_price)?></span>
                                
                                <input type="hidden" name="gst_price" value="<?=$total_gst_price?>" id="gst_price">
                            </td>
                        </tr>
                        <tr class="hide">
                            <td colspan="3" class="text-right">
                                Coupon
                            </td>
                            <td class="text-right">
                                <div class="form-group col-sm-11">
                                    <select name="coupon" id="coupon" class="form-control coupon_select">
                                        <option value="">Select Coupon</option>
                                    </select>
                                </div>
                                <input type="hidden" name="coupon" id="hidden-coupon" disabled="">
                                 &nbsp;&nbsp;:
                            </td>
                            <td  class="text-right">
                                <span id="coupon_discount_amount_td">0.00</span>

                                <input type="hidden" name="coupon_discount_amount" id="coupon_discount_amount" value="0">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                                Subtotal amount &nbsp;&nbsp;:
                                <input type="hidden" id="total_amount_with_gst_coupon" value="<?=$total_room_price + $total_gst_price?>">
                            </td>
                            <td id="total_amount_td" class="text-right">0.00</td>
                            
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
                                <td colspan='3' class="text-right">
                                    <?=$tax_value->name?>
                                </td>
                                <td class="text-right">
                                    <div class="col-sm-11">
                                        <input type="hidden" name="tax_charge_id[]" value="<?=$tax_value->id?>">
                                        <input type="text" id="tax_charge_<?=$tax_key?>" name="tax_charge[]" class="form-control tax_charge text-right" value="<?=$tax_value->value.($tax_value->type=="percent"?"%":"")?>">
                                    </div>&nbsp;&nbsp;:
                                </td>
                                <td class="text-right">
                                    <input type="hidden" name="tax_charge_amount[]" id="tax_charge_amount_<?=$tax_key?>" value="<?=$tax_charge?>" class="form-control text-right" readonly>
                                    <span id="tax_charge_span_<?=$tax_key?>"><?=$this->sma->formatMoney($tax_charge)?></span>
                                </td>
                            </tr>
                        <?php
                            }
                        ?>
                        <input type="hidden" name="total_tax_charge" id="total_tax_charge" value="<?=$total_tax_charge?>">
                        <tr>
                            <td colspan="4" class="text-right">
                                Bill amount &nbsp;&nbsp;:
                                <input type="hidden" name="bill_amount" id="bill_amount" value="0.00">
                            </td>
                            <td id="bill_amount_td" class="text-right"></td>
                            
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                                Caution Money(<?=$total_room_count?> room(s)) &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                <input type="hidden" name="sd"  id="sd" min="0" class="form-control text-right" value="<?=$this->sma->formatDecimal($hotel_detail['caution_money'] * $total_room_count,2)?>" readonly>
                                <?=$this->sma->formatMoney($hotel_detail['caution_money'] * $total_room_count)?>
                            </td>
                        </tr>

                        <tr>
                            <td colspan="4" class="text-right">
                                Subtotal amount &nbsp;&nbsp;:
                            </td>
                            <td id="gross_amount_td" class="text-right"></td>
                            
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">
                                Additional discount &nbsp;&nbsp;:
                            </td>
                            <td class="text-right">
                                <input type="hidden" name="additional_discount" min="0" id="additional_discount" class="form-control text-right" value="">
                                <span id="additional_discount_currency">0.00</span>
                            </td>
                        </tr>
                        
                        <tr>
                            <td colspan="4" class="text-right">Net Payable Amount &nbsp;&nbsp;:</td>
                            <td class="text-right">
                                <span id="net_amount">0.00</span>
                                <input type="hidden" name="gross_amount" id="gross_amount" value="0.00">    
                            </td>
                        </tr>

                        <tr class="hide">
                            <td colspan="4" class="text-right text-success">
                                Paying now &nbsp;&nbsp;:
                            </td>
                            <td>
                                <input type="text" name="pay_amount" id="pay_amount" class="form-control text-right" value="0.00" autocomplete="off">
                            </td>
                        </tr>
                        <tr class="hide">
                            <td colspan="4" class="text-right text-danger">
                                Due &nbsp;&nbsp;:
                            </td>
                            <td class="text-right text-danger">
                                <span id="due_span"></span>
                                <input type="hidden" name="due_amount" id="due_amount" value="0.00" class="form-control text-right">
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">Payment mode &nbsp;&nbsp; :</td>
                            <td class="text-right">
                                <div class="form-group">
                                    <select name="payment_mode" id="payment_mode" class="form-control" required>
                                        <option value="">Select Payment Mode</option>
                                        <!-- <option value="pay_through_link">Send Payment Link</option> -->
                                       
                                        <!-- <option value="cash" <?=($loggedInUser->allow_cash ? '' : 'disabled');?>>Cash</option> -->
                                        <option value="cash" <?=$_GET['pm']=='cash'?'selected':''?>>Cash</option>
                                        <!-- <option value="razorpay">RazorPay</option>
                                        <option value="paytm">PayTm</option> -->
                                        <option value="bank" <?=$_GET['pm']=='bank'?'selected':''?>>Online</option>
                                    </select>
                                </div>
                                <span class="hide" id="paymentNotApplicable">Not Applicable</span>
                            </td>
                        </tr>
                        <tr>
                            <td colspan="4" class="text-right">Mobile number &nbsp;&nbsp; :</td>
                            <td>
                                <div class="form-group">
                                    <input type="text" name="sms_mobile" class="form-control" value="<?=$_GET['sm']?>" maxlength="10">
                                </div>
                            </td>
                        </tr>
                        <tr class="hide" id="link_email_tr">
                            <td colspan="4" class="text-right">Email address &nbsp;&nbsp; :</td>
                            <td>
                                <div class="form-group">
                                    <input type="email" name="link_email" class="form-control" value="<?=!empty($_GET['le']) ? $_GET['le'] : $user_dtl->email?>">
                                </div>
                            </td>
                        </tr>
                    </tbody>
                    </table>
                    
                </div>
            </div>
            <div class="col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Guest Detail</h4>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="form-row">
                                <div class="col-sm-12">
                                    <label for="kyc_name">Full name</label>
                                    <input type="text" name="kyc[name]" id="kyc_name" class="form-control" required="" value="<?=$_GET['kyc']['name']?>">
                                </div>
                                <div class="col-sm-12">
                                    <label for="kyc_address">Address</label>
                                    <textarea class="form-control skip" rows="4" name="kyc[address]" id="kyc_address" required="">
                                        <?=trim($_GET['kyc']['address'])?>
                                    </textarea>
                                </div>
                                <div class="col-sm-6">
                                    <label for="kyc_contact">Mobile No</label>
                                    <input type="text" name="kyc[contact]" id="kyc_contact" class="form-control" required="" value="<?=$_GET['kyc']['contact']?>">
                                </div>
                                <div class="col-sm-6">
                                    <label for="kyc_document_type">ID type</label>
                                    <select class="form-control" name="kyc[document_type]" id="kyc_document_type" required="">
                                        <option <?=$_GET['kyc']['document_type']=='Aadhar Card'?'selected':''?>>Aadhar Card</option>
                                        <option <?=$_GET['kyc']['document_type']=='Driving License'?'selected':''?>>Driving License</option>
                                        <option <?=$_GET['kyc']['document_type']=='PAN Card'?'selected':''?>>PAN Card</option>
                                        <option <?=$_GET['kyc']['document_type']=='Voter ID Card'?'selected':''?>>Voter ID Card</option>
                                    </select>
                                </div>
                                <div class="col-sm-6">
                                    <label for="kyc_document_no">ID number</label>
                                    <input type="text" name="kyc[document_no]" class="form-control" id="kyc_document_no" required="" value="<?=$_GET['kyc']['document_no']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Emergency Contact</h4>
                    </div>
                    <div class="panel-body">
                        <div class="form-group">
                            <div class="form-row">
                                <div class="col-sm-12">
                                    <label for="emergency_contact">Full name</label>
                                    <input type="text" name="emergency_contact" id="emergency_contact" class="form-control" required="" value="<?=$_GET['ec']?>">
                                </div>
                                
                                <div class="col-sm-6">
                                    <label for="emergency_contact_no">Mobile No</label>
                                    <input type="text" name="emergency_contact_no" id="emergency_contact_no" class="form-control" required="" value="<?=$_GET['ecn']?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-lg-12 clearfix">
                <button type="submit" class="btn btn-primary pull-right">Proceed</button>
            </div>
            
        </div>
    </div>
</div>

<?php
echo form_hidden('back_path',$_SERVER['QUERY_STRING']);
echo form_close();
?>

<script>
var temp_val ='';

var tax_key = <?=$tax_key?>;
$(document).ready(function(){
    // $("#payment_mode").change(function(){
        
    // });
    $("#inspectionCheck").on('ifChecked',function(){
        toastr.warning('This boking will go for approval.');
        $.fn.net_amount_calculation();
    })
    $("#generalCheck").on('ifChecked',function(){
        // toastr.warning('This boking will go for approval.');
        $.fn.net_amount_calculation();
    })
    $(document).on('change','#payment_mode',function(){
        if($(this).val()=='bank')
            $("#link_email_tr").removeClass('hide');
        else
            $("#link_email_tr").addClass('hide');
    })
    $('#payment_mode').change();
    $(document).on('change',".room",function(e){
        $(this.form).bootstrapValidator('updateStatus',$(this),'NOT_VALIDATED');
        var exp_id = $(this).attr("id").split("_");  
        var room_count = $("#room_count_"+exp_id[1]).val();
        var value = $(this).val();
        var id = $(this).attr("id");
        
        if(value!= null){
            if(parseInt(room_count) < value.length){
                toastr.error('You can not select more than room from room count !');
                value = temp_val;
                $("#"+id).select2('val',value);
                return false;
            }else if(parseInt(room_count) > value.length){
                $(this.form).bootstrapValidator('updateStatus',$(this),'INVALID');
            }
            else{
                temp_val = value;
            }
        }
        if(e.added)
        {
            if($(e.added.element[0]).data('ismanagement')==true)
            {
                toastr.warning("You have selected an management marked room, this booking request will go for approval.");
            }
        }
    });
    $("#total_amount_td").html(currencyFormat((parseFloat($("#all_room_price").val()) + parseFloat($("#gst_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2)));
    $("#total_amount").val((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
    $.fn.myFunction();
    $.fn.net_amount_calculation();

    $(document).on("blur",".tax_charge",function(){
        var sum = 0;
        var id = $(this).attr("id");
        var id_ext = id.split("_");
        var tax_charge_val = $("#tax_charge_"+id_ext[2]).val();
        var tax_charge_val_length = tax_charge_val.split("%");
        var tax_charge_amount = 0;
        if(tax_charge_val_length.length > 1 && tax_charge_val_length.length==2){
            tax_charge_amount = (parseFloat($("#all_room_price").val()) * parseFloat(tax_charge_val_length[0]) / 100).toFixed(2);
            $("#tax_charge_amount_"+id_ext[2]).val(tax_charge_amount);
            $("#tax_charge_span_" + id_ext[2]).html(currencyFormat(tax_charge_amount));
        }else{
            tax_charge_amount = parseFloat(tax_charge_val_length[0]).toFixed(2);
            $("#tax_charge_amount_"+id_ext[2]).val(tax_charge_amount);
            $("#tax_charge_span_" + id_ext[2]).html(currencyFormat(tax_charge_amount));
        }
        for (var index =0; index <= tax_key; index++) {
            sum = parseFloat(sum) + parseFloat($("#tax_charge_amount_"+index).val());
        }
        $("#total_tax_charge").val(parseFloat(sum).toFixed(2));
        $.fn.net_amount_calculation();
    });
    $(document).on("change","#coupon",function(){
        $.fn.coupon_charge_calculate();
    });
    $(document).on('keyup','#sd, #pay_amount',function(){
        $.fn.net_amount_calculation();
    });
    $(document).on('change','#additional_discount',$.fn.net_amount_calculation);
});
$.fn.myFunction = function() {
    var array_data={};
    array_data['user_id'] = <?=$user_dtl->user_id?>;
    array_data['hotel_id']= <?=$hotel_id?>;
    array_data['amount']= $("#all_room_price").val();
    var jsonString = JSON.stringify(array_data);
    $("#transparent-loading").fadeIn("slow");
    $.ajax({
        method:"POST",
        url:"<?=base_url('Ajax/check_coupon_for_user')?>",
        data:{data:jsonString,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        cache: false,
        success:function(res){
            $("#coupon").html(res);
            var options = $('#coupon').find('option');
            if(options.length > 1)
            {
                $("#coupon").val(options[1].value).trigger('change');
                if(options.length == 2){
                    $("#hidden-coupon").val(options[1].value).prop('disabled',false);
                    $("#coupon").prop('disabled',true);
                }
            }

            else
            {
                $("#transparent-loading").fadeOut("slow");
            }
        }
    });
}
$.fn.coupon_charge_calculate = function(){
    var coupon_id = $("#coupon").val();
    if(coupon_id!=''){
        $("#transparent-loading").fadeIn("slow");
        $.ajax({
            method:"POST",
            url:"<?=base_url('Ajax/check_coupon_by_id')?>",
            data:{coupon_id:coupon_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType:"json",
            success:function(res){
                if(res.discountType=="flat"){
                    $("#coupon_discount_amount").val(parseFloat(res.discountValue).toFixed(2));
                    $("#coupon_discount_amount_td").html(currencyFormat(parseFloat(res.discountValue).toFixed(2)));
                }else{
                    var discount_val = (parseFloat($("#all_room_price").val()) * (parseFloat(res.discountValue) / 100)).toFixed(2);
                    if(res.maximumDiscount==0 || parseFloat(res.maximumDiscount) >= parseFloat(discount_val)){
                        $("#coupon_discount_amount").val(parseFloat(discount_val).toFixed(2));
                        $("#coupon_discount_amount_td").html(currencyFormat(parseFloat(discount_val).toFixed(2)));
                    }else{
                        $("#coupon_discount_amount").val(parseFloat(res.maximumDiscount).toFixed(2));
                        $("#coupon_discount_amount_td").html(currencyFormat(parseFloat(res.maximumDiscount).toFixed(2)));
                    }
                }
                var total_amount_with_gst_coupon = parseFloat($("#all_room_price").val()) + parseFloat($('#gst_price').val())- parseFloat($("#coupon_discount_amount").val());
                $("#total_amount_with_gst_coupon").val(total_amount_with_gst_coupon);
                $("#total_amount_td").html(currencyFormat(total_amount_with_gst_coupon));
                //$("#total_amount").val((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
                $.fn.net_amount_calculation();
                $("#transparent-loading").fadeOut("slow");
            }
        });
    }
    else{
        var total_amount_with_gst_coupon = parseFloat($("#all_room_price").val()) + parseFloat($('#gst_price').val());
        $("#coupon_discount_amount").val("0.00");
        $("#coupon_discount_amount_td").html("0.00");
        $("#total_amount_with_gst_coupon").val(total_amount_with_gst_coupon);
        $("#total_amount_td").html(currencyFormat(total_amount_with_gst_coupon));
        $.fn.net_amount_calculation();
    }
}

$.fn.net_amount_calculation = function(){
    var total_amount = parseFloat($("#total_amount_with_gst_coupon").val());
    //var gst = parseFloat($("#gst_price").val());
    var service_charge = parseFloat($("#total_tax_charge").val());
    var sd = $("#sd").val();
    sd = sd == "" || isNaN(sd) ? 0 : parseFloat(sd);
    // var additional_discount = $("#additional_discount").val();
    var additional_discount;
    var bill_amount_td =parseFloat((total_amount + service_charge).toFixed(2)); 
    $("#bill_amount").val(bill_amount_td);
    $("#bill_amount_td").html(currencyFormat(bill_amount_td));
    var gross_amount = parseFloat((bill_amount_td + sd).toFixed(2));
    $("#gross_amount_td").html(currencyFormat(gross_amount));

    // additional_discount = (additional_discount.trim()=="" || isNaN(additional_discount) ?  gross_amount - Math.floor(gross_amount) : parseFloat(additional_discount)).toFixed(2);
    if($("#inspectionCheck").is(':checked'))
    {
        additional_discount = gross_amount;
        $("#payment_mode").val('cash').prop('disabled',true).closest('.form-group').hide();
        $("#paymentNotApplicable").addClass('show').removeClass('hide');
    }
    else
    {
        additional_discount = gross_amount - Math.floor(gross_amount);
        $("#payment_mode").prop('disabled',false).closest('.form-group').show();
        $("#paymentNotApplicable").removeClass('show').addClass('hide');
    }
    //$("#additional_discount_td").html("0."+exp_gross_amount[1]);
    $("#additional_discount").val(additional_discount);
    $("#additional_discount_currency").html(currencyFormat(additional_discount));
    var payable = gross_amount - additional_discount;
    $("#gross_amount").val(payable);
    $("#net_amount").html(currencyFormat(payable));
    // var paying_now = parseFloat($("#pay_amount").val());
    paying_now = payable;
    $("#pay_amount").val(payable);
    // if($("#pay_amount").val()==""){
    // }
    paying_now = payable;
    $("#due_amount").val(payable - paying_now);
    $("#due_span").html(currencyFormat(payable-paying_now));
}
</script>
