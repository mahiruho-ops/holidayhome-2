
<?php
  // var_dump($hotel['room_types']); die();
?>
<style type="text/css">
    .room-body .input-group-btn .btn{
        padding: 6px 12px;
    }
</style>
<div id="tour-slide" class="owl-carousel owl-theme">
    <?php
        $path = base_url('themes/default/assets/images/noimage.jpg');
        if(count($hotel['hotel_images']) > 0)
        {


            foreach ($hotel['hotel_images'] as $hotel_image_key => $hotel_image_value) {
                if(isset($hotel_image_value['image']) && !empty($hotel_image_value['image']))
                {
                    $path = base_url('assets/uploads/hotel_image/'.$hotel_image_value['image']);
                }
            ?>
            <div class="item">
                <img src="<?=$path?>" class="img-responsive" alt="">
            </div>
    <?php
            }
        }
        else
        {
        ?>
            <div class="item">
                <img src="<?=$path?>" class="img-responsive" alt="">
            </div>
            <div class="item">
                <img src="<?=$path?>" class="img-responsive" alt="">
            </div>  
        <?php
        }
    ?>
</div>

<?php
    echo form_open('checkout', 'id="hotel-form" data-toggle = "validator"');
    echo form_hidden('hotel_id',$hotel_id);
    echo form_hidden('checkin_date',$checkInDate);
    echo form_hidden('checkout_date',$checkOutDate);
    echo form_hidden('user_id',$this->session->userdata('user_id'));
    $date1 = date_create($checkInDate);
    $date2 = date_create($checkOutDate);
    $diff = date_diff($date1,$date2);
    $total_day= $diff->days==0?1:$diff->days;


    //hidden input for date range change only
    echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>set_value_get("checkin",get_cookie("checkin")),"type"=>"hidden"));
    echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>set_value_get("checkout",get_cookie("checkout")),"type"=>"hidden"));

    $arr = array(
        "city"=>set_value_get("city",get_cookie("city")),
        "state"=>set_value_get("state",get_cookie("state")),
        "searchString"=>set_value_get("searchString",get_cookie("searchString"))
    );
    // var_dump($arr);die();
    echo form_hidden($arr);
?>

<!-- tour details -->
<section class="tour-details-inner">
	<div class="container-fluid">
		<div class="row">
			<div class="col-sm-7 col-md-8">
			    <h1 class="mt-0 fw-700"><?=$hotel['hotel_detail']['hotel_name']?></h1>
                <address><?="{$hotel['hotel_detail']['addrs']}, {$hotel['hotel_detail']['street']}, {$hotel['hotel_detail']['cityName']} - {$hotel['hotel_detail']['pin_code']}"?></address>
                <h3 class="fw-bold">Description</h3>
                <div class="description">
                    <div class="short-desc">
                        <?=$hotel['hotel_detail']['description']?>
                    </div>
                    <?php
                        if(!empty($hotel['hotel_detail']['long_description']))
                        {
                        ?>
                            <button type="button" class="btn btn-link showLongDesc pl-0 pt-2 fw-bold" data-target="#long-desc" >Show More</button>
                            <div class="long-desc collapse" id="long-desc">
                                <?=$hotel['hotel_detail']['long_description']?>
                            <button type="button" class="btn btn-link hideLongDesc pl-0 pt-2 fw-bold" data-target="#long-desc" >Show Less</button>
                            </div>
                        <?php
                        }
                    ?>
                </div>
                <h3 class="fw-bold">Amenities</h3>
                <div class="row">
                    <?php
                        foreach ($hotel['amenities'] as $amenities_key => $amenities_value) {
                    ?>
                        <div class="col-sm-6 col-md-4">
                            <p class="mb-2"><?=$amenities_value['amenity_name']?> <?=empty($amenities_value['description'])?"":"(".$amenities_value['description'].")"?></p>
                        </div>

                    <?php
                        }
                    ?>
                </div>
                <h3 class="fw-bold">Choose your room</h3>
                <div class="separator"></div>
                <div class="tour_view_map">
                    <div class="row">
                        <?php
                        if(count($hotel['room_types'])>0){
                        	$i=0;
                        	foreach ($hotel['room_types'] as $room_types_key => $room_types_value) {
                                
                                foreach ($hotel['hotel_images'] as $key => $value) {
                                    if($value['show_img']=="Yes"){
                                        $image = $value['image'];
                                        break;
                                    }else{
                                        $image=$hotel['hotel_images'][0]['image'];
                                    }
                                }
                                
                                $not_select_room = array();
                                foreach ($room_types_value['available_rooms'] as $available_rooms_key => $available_rooms_value) {
                                    $not_select_room[$available_rooms_value['id']]=$available_rooms_value['id'];
                                }
                        		echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][price]',"value"=>$room_types_value['price_rule']['new_price'],"id"=>"price_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][category_id]',"value"=>$room_types_value['category_detail']['id'],"id"=>"category_id_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][hotel_category_id]',"value"=>$room_types_value['category_detail']['hotel_category_id'],"id"=>"hotel_category_id_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][adult_capacity]',"value"=>$room_types_value['category_detail']['adult_capacity'],"id"=>"adult_capacity_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][child_capacity]',"value"=>$room_types_value['category_detail']['child_capacity'],"id"=>"child_capacity_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][base_price]',"value"=>$room_types_value['category_detail']['price'],"id"=>"base_price_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][price_rule_name]',"value"=>$room_types_value['price_rule']['name'],"id"=>"price_rule_name_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][add_discount]',"value"=>$room_types_value['price_rule']['add_discount'],"id"=>"add_discount_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][rate_in_amount]',"value"=>$room_types_value['price_rule']['rate_in_amount'],"id"=>"rate_in_amount_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][rate_in_percentage]',"value"=>$room_types_value['price_rule']['rate_in_percentage'],"id"=>"rate_in_percentage_".$room_types_key));
					            echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][available_rooms]',"value"=>base64_encode(serialize($room_types_value['available_rooms'])),"id"=>"available_rooms_".$room_types_key));
                                echo form_input(array("type"=>"hidden","name"=>'roomTypes[' . $room_types_key.'][name]',"value"=>$room_types_value['category_detail']['name'],"id"=>"name_".$room_types_key));
                                echo form_input(array('type'=>"hidden",'name'=>'roomTypes[' . $room_types_key.'][not_select_room]',"value"=>implode($not_select_room,',')));
                        ?>
                        <div class="col-sm-12">
                        	<div class="hotel-list-content">
	                        	<div class="hotel-item">
	                        		<div class="room-image">
                                        <div class="img">
                                            <img class="img-thumbnail" src="<?=base_url('assets/uploads/hotel_image/'.$image)?>">
                                        </div>
                                    </div>
	                        		<div class="room-body">
                        				<h4 class="fw-bold" id="hotel_name_<?=$i?>"><?=$room_types_value['category_detail']['name']?></h4>
	                        			
                        				<p style="margin-bottom: 5px !important;color: #000000;"><strong>Room Facilities :
                        					<?php
                        						$facilities ='';
                        						foreach ($room_types_value['faclities'] as $room_facility_key => $room_facility_value) {
                        							$facilities.=$room_facility_value['name'].", ";
                        						}
                        						$facilities = empty($facilities)?"":substr($facilities,0,-1);
				                                $facilities = rtrim($facilities,",");
                        					?>
                        				</strong><?=$facilities?></p>
                        				<p style="margin-bottom: 5px !important;color: #000000;"><strong>Accommodates : </strong><?=$room_types_value['category_detail']['adult_capacity']?> Adult, <?=$room_types_value['category_detail']['child_capacity']?> Child</p>
                        				<div class="form-group form-row">
                        					<label class="col-xs-3 col-sm-4 pl-0 pt-6 pr-0">No. of Room : <?=count($room_types_value['available_rooms'])?></label>

                        					<div class="col-xs-4 col-sm-6">
                                                <div class="input-group">
                                                    <span class="input-group-btn">
                                                      <button class="btn btn-default" data-target="#<?=$room_types_key?>" data-incdec="dec" type="button">
                                                        <strong class="font">&minus;</strong>
                                                      </button>
                                                    </span>
                                                    <input type="number" name="roomTypes[<?=$room_types_key?>][roomCount]" id="<?=$room_types_key?>" class="form-control text-center room_count need_room_count_<?=$i?>" min="0" max="<?=count($room_types_value['available_rooms'])?>" value="<?=$i==0?1:""?>" data-disable-touch-keyboard>
                                                    <span class="input-group-btn">
                                                      <button class="btn btn-default" data-target="#<?=$room_types_key?>" data-incdec="inc" type="button">
                                                        <strong>&plus;</strong>
                                                      </button>
                                                    </span>
                                                </div>

                                            </div> 


                                            


                        				</div>
                        			</div>
                        			<div class="room-right">
                        				<div class="hotel-person">
                        				<?php
					                        if(isset($room_types_value['price_rule']['add_discount']) && $room_types_value['price_rule']['add_discount']=="discount")
					                        {
					                        ?>
					                        	<span class="color-blue">&#8377;<?=$room_types_value['price_rule']['new_price']?></span>
					                        	<span class="color-blue"><del>&#8377;<?=$room_types_value['price_rule']['price']?></del></span>
					                        <?php
					                        }
					                        else{
					                        ?>
					                        	<span class="color-blue">&#8377;<?=$room_types_value['price_rule']['new_price']?></span>
					                        <?php
					                        }
					                    ?>
                                        <!-- <table class="table table-bordered">
                                            <THEAD>
                                                <tr>
                                                    <th>Shareholder</th>
                                                    <th>General</th>
                                                </tr>

                                            </THEAD>
                                            <tbody>
                                                <tr>
                                                    <td><?=$this->sma->formatMoney($room_types_value['price_rule']['shareholder_price'])?></td>
                                                    <td><?=$this->sma->formatMoney($room_types_value['price_rule']['new_price'])?></td>

                                                </tr>
                                            </tbody>
                                        </table> -->
                                        <small>per room per night</small>
					                	</div>
                                    </div>
	                        	</div>
	                        </div>
                        </div>
                        <?php
                        		$i++;
                        	}
                        }else{
                        ?>
                        	<h1>All rooms are booked on your date.</h1>
                        <?php
                        }
                        ?>
                    </div>
                </div>
			</div>
			<div class="col-sm-5 col-md-4" >
                
                <!-- booking -->
                <div class="" >
                    <div class="panel">
                        <div class="panel-heading pb-0 pr-0 pl-0 pt-0">
                            <button type="button" class="btn thm-btn btn-block" data-toggle="collapse" data-target="#collapse-daterange-box" ><?=set_value_get("daterange",get_cookie('mcs_daterange'))?> (<?=$total_day?> Night)</button>
                        </div>
                        <div class="panel-body pr-0 pl-0 pt-0 collapse" id="collapse-daterange-box">
                            <button type="button" class="close" data-target="#collapse-daterange-box" data-toggle="collapse">&times;</button>
                            <div class="clearfix"></div>
                            <div class="input-group " >
                                <input type="text" class="form-control daterange" name="daterange" value="<?=set_value_get("daterange",get_cookie('mcs_daterange'))?>" id="daterange-sm" autocomplete="off" data-disable-touch-keyboard/>
                                <div class="input-group-btn">
                                    <button class="btn thm-btn" formaction="hotel" formmethod="get">Change</button>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="booking-form tour_booking">
                        <!-- <table class="table table-condensed" id='t'>
                            <thead>
                                <tr>
                                    <th colspan="2">
                                        <?=set_value_get("daterange",get_cookie('mcs_daterange'))?>
                                    </th>
                                </tr>
                            </thead>
                            <tbody></tbody>
                        </table> -->
                    	<table class="table table-condensed">
                            <thead id="t">
                                
                            </thead>
                            <tbody>
                        		<tr>
                        			<td>
                        				Room cost
                        				<input type="hidden" name="all_room_price" id="all_room_price">
                        			</td>
                        			<td style="text-align: right;" id="all_room_price_td"></td>
                        		</tr>
                                <tr>
                                    <td>
                                        
                                        <select name="coupon" id="coupon" class="form-control">
                                            <option value="">Select Coupon</option>
                                        </select>
                                        <input type="hidden" name="coupon_discount_amount"  id="coupon_discount_amount" value="0.00">
                                    </td>
                                    <td style="text-align: right;" id="coupon_discount_amount_td">0.00</td>
                                </tr>
                                <tr>
                                    <td>
                                        Room cost after coupon discount
                                        <input type="hidden" name="total_amount" id="total_amount" value="0.00">
                                    </td>
                                    <td style="text-align: right;" id="total_amount_td"></td>
                                </tr>
                        		<tr>
                        			<td>
                                        GST
                                        <input type="hidden" name="total_gst" id="total_gst">
                                    </td>
                        			<td style="text-align: right;" id="total_gst_td"></td>
                        		</tr>
                        		<tr>
                        			<td>
                                        Other charges
                                        <input type="hidden" name="service_charge" id="service_charge">
                                    </td>
                        			<td style="text-align: right;" id="service_charge_td"></td>
                        		</tr>
                        		<tr>
                        			<td>
                                        Total price
                                        <input type="hidden" name="gross_amount" id="gross_amount" value="0.00">
                                    </td>
                        			<td style="text-align: right;" id="gross_amount_td"></td>
                        		</tr>
                        		<tr>
                        			<td>
                                        Round off
                                        <input type="hidden" name="additional_discount" id="additional_discount" value="0.00">
                                    </td>
                        			<td style="text-align: right;" id="additional_discount_td"></td>
                        		</tr>
                        		<tr>
                        			<td>
                                        Net price
                                        <input type="hidden" name="pay_amount" id="pay_amount">
                                    </td>
                        			<td style="text-align: right;" id="pay_amount_td"></td>
                        		</tr>
                                <tr>
                                    <td colspan="2" class="clearfix">
                                        <span class="pull-left">Payment Mode</span>
                                        
                                       <div class="pull-right">
                                            <label class="radio-inline">
                                               <input type="radio" name="payment_mode" value="razorpay">
                                               RazorPay
                                           </label>
                                       
                                           <label class="radio-inline">
                                               <input type="radio" name="payment_mode" value="paytm">
                                               PayTm
                                           </label>
                                        </div>
                                        
                                    </td>
                                    <!-- <td style="text-align: right;">
                                        <select name="payment_mode" id="payment_mode" class="form-control">
                                            <option value="">Select Payment Mode</option>
                                            <option value="razorpay">RazorPay</option>
                                            <option value="paytm">PayTm</option>
                                        </select>
                                    </td> -->
                                </tr>
                            </tbody>
                    	</table>
                        
                        <?php
                            if($this->session->userdata('user_id')!=''){
                        ?>
	                        <button type="submit" class="btn btn-success btn-block pt-12 pb-12">Proceed to payment</button>
                    	<?php
                    		}else{
                    	?>
                    		<a href="<?=base_url('login')?>" class="thm-btn btn-block" >Please login to book</a>
                    	<?php
                    		}
                        ?>
                    
                        
                    </div>
                   <!--  <button type="button" data-toggle="modal" data-target="#contactModal" class="btn btn-success btn-block pt-12 pb-12">Contact us to book</button>

                    <div class="caution_money_text">
                        <p>Caution Money Per Room Per Booking is <?=$this->sma->formatMoney($hotel['hotel_detail']['caution_money'])?>.</p>
                    </div> -->
                </div>
                <!-- help center -->
                <!-- <div class="sidber-box help-widget">
                    <i class="flaticon-photographer-with-cap-and-glasses"></i>
                    <h4>Need <span>Help?</span></h4>
                    <a href="#" class="phone">+001620214460</a>
                    <small>Monday to Friday 9.00am - 7.30pm</small>
                </div> -->
            </div>
		</div>
	</div>
</section>

<?=form_close()?>
<script type="text/javascript">
var checkin_date = "<?=$checkInDate?>";
var checkout_date = "<?=$checkOutDate?>";
var day = <?=$total_day?>;
$(document).ready(function(){
    
    $('[data-incdec]').click(function(){
        var target = $($(this).data('target'));
        var min = parseInt(target.attr("min"));
        var max = parseInt(target.attr("max"));
        var roomCount = parseInt(target.val() ? target.val() : 0);
        var operation = $(this).data('incdec');
        if(operation == "inc")
        {
            if(roomCount != max)
            {
                target.val(roomCount + 1);
                target.change();
            }
            //target.val(roomCount == max ? roomCount : roomCount +1);
        }
        else
        {
            if(roomCount != min)
            {
                target.val(roomCount -1);
                target.change();
            }
            //target.val(roomCount == min ? roomCount : roomCount -1);   
        }
    });
    $.fn.calculate_room_price();
    $.fn.other_charge();
    $.fn.list_coupon();
    $("#total_amount_td").html((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
    $("#total_amount").val((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
});
// Start List all Coupon //
$.fn.list_coupon = function() {
    var array_data={};
    array_data['user_id'] = "<?=$this->session->userdata('user_id')?>";
    array_data['hotel_id']= "<?=$hotel_id?>";
    array_data['amount']= $("#all_room_price").val();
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
// End List all Coupon //
$(document).on("change",'.room_count',function(){
    var max_val = $(this).attr("max");
    if($(this).val()!=''){
        if(parseFloat(max_val) >= parseFloat($(this).val())){
            $.fn.calculate_room_price();
        }else{
            $(this).val('');
            alert("You can't enter more than value "+max_val);
            $.fn.calculate_room_price();
        }    
    }else{
        $.fn.calculate_room_price();
    }
});
$.fn.calculate_room_price = function(){
    var total_room_price=parseFloat(0);
    var total = parseFloat(0);
    var total_gst =parseFloat(0);
    var total_gst_price=parseFloat(0);
    var gst_price=parseFloat(0);
    $("#t").html("");
    $(".room_count").each(function(index){
        var id =$(this).attr("id");
        var room_price = $("#price_"+id).val();
        var required_room = parseFloat($(this).val());
        var gst='';
        if(room_price>0 && room_price<=1000){
            gst="0";
        }else if(room_price>1000 && room_price<=7500){
            gst="12";
        }else if(room_price>7500){
            gst="18";
        }
        if(required_room!='' && !isNaN(required_room)){
            total = parseFloat(parseFloat(room_price) * parseFloat(required_room) * parseFloat(day));
            $("#t").append('<tr><th>'+$("#hotel_name_"+index).text()+' x '+$(".need_room_count_"+index).val()+' Room(s)</th><th class="text-right">'+total.toFixed(2)+'</th></tr>');
            total_room_price += parseFloat(room_price) * parseFloat(required_room) * parseFloat(day) ;
            total_gst = parseFloat(total) * parseFloat(gst/100);
            total_gst_price += parseFloat(total_gst);
        }
    })
    $("#all_room_price_td").html((parseFloat(total_room_price)).toFixed(2));
    $("#all_room_price").val((parseFloat(total_room_price)).toFixed(2));
    $("#coupon_discount_amount").val("0.00");
    $("#coupon_discount_amount_td").html("0.00");
    $("#coupon").val("");
    $("#total_gst_td").html(total_gst_price.toFixed(2));
    $("#total_gst").val(total_gst_price.toFixed(2));
    $.fn.other_charge();
    $("#total_amount_td").html((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
    $("#total_amount").val((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
}
$.fn.other_charge = function(){
    var total_room_price = parseFloat($("#all_room_price").val());
    $.ajax({
        method:"POST",
        url:"<?=base_url('Ajax/calculate_other_tax')?>",
        data:{data:total_room_price,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        cache: false,
        success:function(res){
            $("#service_charge_td").html(parseFloat(res).toFixed(2));
            $("#service_charge").val(parseFloat(res).toFixed(2));
            $.fn.net_amount_calculation();
        }
    });
}
$(document).on("change","#coupon",function(){
    $.fn.coupon_charge_calculate();
});
$.fn.coupon_charge_calculate = function(){
    var coupon_id = $("#coupon").val();
    if(coupon_id!=''){
        $.ajax({
            method:"POST",
            url:"<?=base_url('Ajax/check_coupon_by_id')?>",
            data:{coupon_id:coupon_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType:"json",
            success:function(res){
                if(res.discountType=="flat"){
                    $("#coupon_discount_amount").val(parseFloat(res.discountValue).toFixed(2));
                    $("#coupon_discount_amount_td").html(parseFloat(res.discountValue).toFixed(2));
                }else{
                    var discount_val = (parseFloat($("#all_room_price").val()) * (parseFloat(res.discountValue) / 100)).toFixed(2);
                    if(parseFloat(res.maximumDiscount) >= parseFloat(discount_val)){
                        $("#coupon_discount_amount").val(parseFloat(discount_val).toFixed(2));
                        $("#coupon_discount_amount_td").html(parseFloat(discount_val).toFixed(2));
                    }else{
                        $("#coupon_discount_amount").val(parseFloat(res.maximumDiscount).toFixed(2));
                        $("#coupon_discount_amount_td").html(parseFloat(res.maximumDiscount).toFixed(2));
                    }
                }
                $("#total_amount_td").html((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
                $("#total_amount").val((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
                $.fn.net_amount_calculation();
            }
        });
    }
    else{

        $("#coupon_discount_amount").val("0.00");
        $("#coupon_discount_amount_td").html("0.00");
        $("#total_amount_td").html((parseFloat($("#all_room_price").val()) - parseFloat($("#coupon_discount_amount").val())).toFixed(2));
    }
}
$.fn.net_amount_calculation = function(){
    var total_amount = parseFloat($("#total_amount").val());
    var gst = parseFloat($("#total_gst").val());
    var service_charge = parseFloat($("#service_charge").val());
    var gross_amount=0;
    var exp_gross_amount=0;
    gross_amount = (parseFloat(total_amount) + parseFloat(gst) + parseFloat(service_charge)).toFixed(2);
    $("#gross_amount_td").html(gross_amount);
    $("#gross_amount").val(gross_amount);
    exp_gross_amount = gross_amount.split(".");
    $("#additional_discount_td").html("0."+exp_gross_amount[1]);
    $("#additional_discount").val("0."+exp_gross_amount[1]);
    $("#pay_amount_td").html(parseFloat(exp_gross_amount[0]).toFixed(2));
    $("#pay_amount").val(parseFloat(exp_gross_amount[0]).toFixed(2));
}
</script>