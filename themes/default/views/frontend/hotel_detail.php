<?php
// print_r("<pre>");
// print_r($hotel);
	echo form_open('checkout', 'id="hotel-form" data-toggle = "validator"');
    echo form_hidden('hotel_id',$hotel_id);
    echo form_hidden('checkin_date',$checkInDate);
    echo form_hidden('checkout_date',$checkOutDate);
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
                    		<img src="<?=base_url('assets/uploads/hotel_image/'.$hotel_image_value['image'])?>" class="img-responsive" alt="">
                    	</div>
                    <?php
                    	}
                    ?>
                </div>
                <h3>Overview</h3>
                <p><?=$hotel['hotel_detail']['description']?>
                </p>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <ul class="list-ok">
                        	<!-- <li>Coffee machine</li> -->
                            <?php
                            // foreach ($variable as $key => $value) {
                                ?>
                                    <!-- <li>Coffee machine</li> -->
                                <?php
                            // }
                            
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="separator"></div>
                <div class="tour_view_map">
                    <div class="row">
                        <div class="col-sm-12">
                            <h3>Room's</h3>
                        </div>
                        <?php
                        if(count($hotel['room_types'])>0){
                        	foreach ($hotel['room_types'] as $room_types_key => $room_types_value) {
                        		echo form_hidden('roomTypes[' . $room_types_key.'][price]',$room_types_value['price_rule']['new_price']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][category_id]',$room_types_value['category_detail']['id']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][hotel_category_id]',$room_types_value['category_detail']['hotel_category_id']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][adult_capacity]',$room_types_value['category_detail']['adult_capacity']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][child_capacity]',$room_types_value['category_detail']['child_capacity']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][base_price]',$room_types_value['category_detail']['price']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][price_rule_name]',$room_types_value['price_rule']['name']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][add_discount]',$room_types_value['price_rule']['add_discount']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][rate_in_amount]',$room_types_value['price_rule']['rate_in_amount']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][rate_in_percentage]',$room_types_value['price_rule']['rate_in_percentage']);
					            echo form_hidden('roomTypes[' . $room_types_key.'][available_rooms]',base64_encode(serialize($room_types_value['available_rooms'])));
					            echo form_hidden('roomTypes[' . $room_types_key.'][name]',$room_types_value['category_detail']['name']);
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
                        					<input type="number" name="roomTypes[<?=$room_types_key?>][roomCount]" class="form-control input-sm" min="0" max="<?=count($room_types_value['available_rooms'])?>">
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
                        <!-- <form> -->
                            <div class="row">
                            	<table class="table table-responsive">
                            		<tr>
                            			<td>Total Amount</td>
                            			<td style="text-align: right;">1000</td>
                            		</tr>
                            		<tr>
                            			<td>GST</td>
                            			<td style="text-align: right;">100</td>
                            		</tr>
                            		<tr>
                            			<td>Total Service Charge</td>
                            			<td style="text-align: right;">50</td>
                            		</tr>
                            		<tr>
                            			<td>Coupon</td>
                            			<td>
                            				<select name="coupon" id="coupon" class="form-control">
                            					<option value="">Select Coupon</option>
                            					<option value="1">Coupon 1</option>
                            					<option value="2">Coupon 2</option>
                            					<option value="3">Coupon 3</option>
                            					<option value="4">Coupon 4</option>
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
                                <!-- <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Check in</label>
                                        <div class="icon-addon">
                                            <input type="text" placeholder="Date" class="form-control" id="datepicker1">
                                            <label class="glyphicon fa fa-calendar" title="email"></label>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Check out</label>
                                        <div class="icon-addon">
                                            <input type="text" placeholder="Check out" class="form-control" id="datepicker2">
                                            <label class="glyphicon fa fa-calendar" title="email"></label>
                                        </div>
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-6">
                                    <label>Adults</label>
                                    <div class="input-group number-spinner">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="dwn"><span class="glyphicon glyphicon-minus"></span></a>
                                        </span>
                                        <input type="text" class="form-control text-center" value="1">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="up"><span class="glyphicon glyphicon-plus"></span></a>
                                        </span>
                                    </div>
                                </div> -->
                                <!-- <div class=" col-sm-6">
                                    <label>Children</label>
                                    <div class="input-group number-spinner">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="dwn"><span class="glyphicon glyphicon-minus"></span></a>
                                        </span>
                                        <input type="text" class="form-control text-center" value="1">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="up"><span class="glyphicon glyphicon-plus"></span></a>
                                        </span>
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your Name">
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter Your Email">
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Number">
                                    </div>
                                </div> -->
                                <!-- <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Human verification</label>
                                        <input type="text" class="form-control" id="verify_booking" name="verify_booking" placeholder="Are you human? 3 + 1 =">
                                    </div>
                                </div> -->
                            </div>
                            <button type="submit" class="thm-btn btn-block">Book Now</button>
                            <!-- <a href="" class="thm-btn btn-block" data-toggle="modal" data-target="#myModal">Book now</a> -->
                        <!-- </form> -->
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