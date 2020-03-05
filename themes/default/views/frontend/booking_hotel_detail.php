<?php
// print_r("<pre>");
// print_r($hotel);
	echo form_open('checkout', 'id="hotel-form" data-toggle = "validator"');
    echo form_hidden('hotel_id',$hotel_id);
    echo form_hidden('checkin_date',$checkInDate);
    echo form_hidden('checkout_date',$checkOutDate);
    echo form_hidden('user_id',$this->session->userdata('user_id'));
    $date1 = date_create($checkInDate);
    $date2 = date_create($checkOutDate);
    $diff = date_diff($date1,$date2);
    $total_day= $diff->days==0?1:$diff->days;
    echo $total_day;
?>
<!-- page header -->
<section class="header" style="background-image: url(https://localhost/HolidayHome/assets/uploads/hotel_image/7065120200206140309.jpeg);">
	<div class="container">
		<div class="row">
			<div class="col-md-8 col-md-offset-2">
				<div class="header-content">
					<div class="header-content-inner">
						<h1><?=$hotel['hotel_detail']['hotel_name']?></h1>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since </p>
                        <div class="ui breadcrumb">
                        	<a href="<?=base_url()?>" class="section">Home</a>
                        	<div class="divider"> / </div>
                        	<div class="active section">Tour details</div>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- tour details -->
<section class="tour-details-inner">
	<div class="container">
		<div class="row">
			<div class="col-md-8 col-sm-8">
				<div id="tour-slide" class="owl-carousel owl-theme">
                    <?php
                    	foreach ($hotel['hotel_images'] as $hotel_image_key => $hotel_image_value) {
                    ?>
                    	<div class="item">
                    		<img style="width: 10%" src="<?=base_url('assets/uploads/hotel_image/'.$hotel_image_value['image'])?>" class="img-responsive" alt="">
                    	</div>
                    <?php
                    	}
                    ?>
                </div>
                <h3>Overview</h3>
                <p><?=$hotel['hotel_detail']['description']?>
                </p>
                <div class="separator"></div>
                <div class="tour_view_map">
                    <div class="row">
                        <div class="col-sm-12">
                            <h3>Room's</h3>
                        </div>
                        <?php
                        if(count($hotel['room_types'])>0){
                        	$i=0;
                        	foreach ($hotel['room_types'] as $room_types_key => $room_types_value) {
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
                        ?>
                        <div class="col-sm-12">
                        	<div class="hotel-list-content">
	                        	<div class="hotel-item">
	                        		<div class="hotel-image">
                                        <div class="img">
                                            <img class="img-thumbnail" src="<?=base_url('assets/uploads/hotel_image/'.$hotel['hotel_images'][0]['image'])?>">
                                        </div>
                                    </div>
	                        		<div class="hotel-body">
	                        			<div class="ratting">
	                        				<h5><?=$room_types_value['category_detail']['name']?></h5>
	                        			</div>
	                        			<div class="separator" style="margin: 5px auto !important;"></div>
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
                        				<div class="form-group">
                        					<label>No. of Room : </label>
                        					<input type="number" name="roomTypes[<?=$room_types_key?>][roomCount]" id="<?=$room_types_key?>" class="form-control input-sm room_count" min="0" max="<?=count($room_types_value['available_rooms'])?>" value="<?=$i==0?2:""?>">
                        				</div>
                        			</div>
                        			<div class="hotel-right">
                        				<div class="hotel-person">
                        				<?php
					                        if(isset($room_types_value['price_rule']['add_discount']) && $room_types_value['price_rule']['add_discount']=="discount")
					                        {
					                        ?>
					                        	<span class="color-blue">&#8377; <?=$room_types_value['price_rule']['new_price']?></span>
					                        	<span class="color-blue"><del>&#8377; <?=$room_types_value['price_rule']['price']?></del></span>/Night
					                        <?php
					                        }
					                        else{
					                        ?>
					                        	<span class="color-blue">&#8377; <?=$room_types_value['price_rule']['new_price']?></span>/Night
					                        <?php
					                        }
					                    ?>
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
                        	<h1>No Rooms Found.....</h1>
                        <?php
                        }
                        ?>
                    </div>
                </div>
			</div>
			<div class="col-sm-4">
                <div class="sidber-box tags-widget">
                	<div class="cats-title">Amenities</div>
                	<div class="booking-form tour_booking">
                		<div class="row">
                			<ul class="">
                				<?php
                					foreach ($hotel['amenities'] as $amenities_key => $amenities_value) {
                				?>
                					<li><?=$amenities_value['amenity_name']?></li>
                				<?php
                					}
                				?>
		                    </ul>
                		</div>
                	</div>
                </div>
                <!-- booking -->
                <div class="sidber-box tags-widget">
                    <div class="cats-title">Booking</div>
                    <div class="booking-form tour_booking">
                    	<?php
                    		if($this->session->userdata('user_id')!=''){
                    	?>
	                    	<div class="row">
	                        	<table class="table table-responsive">
	                        		<tr>
	                        			<td>
	                        				Total Amount
	                        				<input type="hidden" name="all_room_price" id="all_room_price">
	                        			</td>
	                        			<td style="text-align: right;" id="all_room_price_td"></td>
	                        		</tr>
	                        		<tr>
	                        			<td>
                                            GST
                                            <input type="hidden" name="total_gst" id="total_gst">
                                        </td>
	                        			<td style="text-align: right;" id="total_gst_td"></td>
	                        		</tr>
	                        		<tr>
	                        			<td>Total Service Charge</td>
	                        			<td style="text-align: right;"></td>
	                        		</tr>
	                        		<tr>
	                        			<td>Coupon</td>
	                        			<td>
	                        				<select name="coupon" id="coupon" class="form-control">
	                        					<option value="">Select Coupon</option>
	                        				</select>
	                        			</td>
	                        		</tr>
	                        		<tr>
	                        			<td>Gross Amount</td>
	                        			<td></td>
	                        		</tr>
	                        		<tr>
	                        			<td>Round Off</td>
	                        			<td></td>
	                        		</tr>
	                        		<tr>
	                        			<td>Net Amount</td>
	                        			<td></td>
	                        		</tr>
	                        	</table>
	                        </div>
	                        <button type="submit" class="thm-btn btn-block">Book Now</button>
                    	<?php
                    		}else{
                    	?>
                    		<a href="<?=base_url('login')?>" class="thm-btn btn-block" >Login</a>
                    	<?php
                    		}
                    	?>
                    </div>
                </div>
                <!-- help center -->
                <div class="sidber-box help-widget">
                    <i class="flaticon-photographer-with-cap-and-glasses"></i>
                    <h4>Need <span>Help?</span></h4>
                    <a href="#" class="phone">+001620214460</a>
                    <small>Monday to Friday 9.00am - 7.30pm</small>
                </div>
            </div>
		</div>
	</div>
</section>
<!-- Newsletter -->
<section class="get-offer">
    <div class="container">
        <div class="row">
            <div class="col-sm-5">
                <span>Subscribe to our Newsletter</span>
                <h2>& Discover the best offers!</h2>
            </div>
            <div class="col-sm-7">
                <div class="input-group">
                    <input type="text" class="form-control" placeholder="Enter Your Email" name="q">
                    <div class="input-group-btn">
                        <button class="btn btn-default" type="submit"><i class="flaticon-paper-plane"></i> Subscribe</button>
                    </div>
                </div>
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
    $.fn.calculate_room_price();
    // console.log(day);
});
$.fn.myFunction = function() {
    var array_data={};
    array_data['user_id'] = <?=$this->session->userdata('user_id')?>;
    array_data['hotel_id']= <?=$this->helper->decrypt_sha1($hotel_id)?>;
    array_data['amount']= $("#total_amount").val();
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
$(document).on("keyup",'.room_count',function(){
    var max_val = $(this).attr("max");
    if($(this).val()!=''){
        if(max_val >= $(this).val()){
            $.fn.calculate_room_price();
        }else{
            $(this).val('');
            toastr.error('You can not enter more than value '+max_val);
        }    
    }else{
        $.fn.calculate_room_price();
    }
    
    // $.fn.calculate_room_price();
});
$.fn.calculate_room_price = function(){
    var total_room_price=parseFloat(0);
    var total = parseFloat(0);
    var total_gst =parseFloat(0);
    var total_gst_price=parseFloat(0);
    var gst_price=parseFloat(0);
    $(".room_count").each(function(){
        var id =$(this).attr("id");
        var room_price = $("#price_"+id).val();
        var required_room = parseFloat($(this).val());
        var gst='';
        if(room_price>0 && room_price<=1000){
            gst="NIL";
        }else if(room_price>1000 && room_price<=7500){
            gst="12";
        }else if(room_price>7500){
            gst="18";
        }
        if(required_room!='' && !isNaN(required_room)){
            total = parseFloat(parseFloat(room_price) * parseFloat(required_room) * parseFloat(day));
            total_room_price += parseFloat(room_price) * parseFloat(required_room) * parseFloat(day) ;
            total_gst = parseFloat(total) * parseFloat(gst/100);
            total_gst_price += parseFloat(total_gst);
        }
    })
    $("#all_room_price_td").html(parseFloat(total_room_price));
    $("#all_room_price").val(parseFloat(total_room_price));
    $("#total_gst_td").html(total_gst_price);
    $("#total_gst").val(total_gst_price);
}
</script>