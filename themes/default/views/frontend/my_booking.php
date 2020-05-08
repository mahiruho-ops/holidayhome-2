<section class="dynamic-inner">
    <div class="container">
    	
    		
        <?php
            if($error){
                echo $error;
            }
            if($msg){
                echo $msg;
            }
        ?>
        <?php
        	if($booking && count($booking) > 0)
        	{
            	foreach ($booking as $key => $value) {
        
        ?>
        	<div class="row">
	        	<div class="col-md-8 col-md-offset-2 col-sm-12">
			        <div class="hotel-item" id="panel_<?=$value->booking_id?>">
			           <!--  <div class="panel-heading">
			                <?="{$this->sma->hrsd($value->from_date)} to {$this->sma->hrsd($value->to_date)} |  $value->hotel_name"?>
			            </div> -->
			            <div class="hotel-image">
			            	<div class="img">
			            		<img src="<?=base_url('assets/uploads/hotel_image/' . $value->image);?>" alt="<?=$value->hotel_name?>">
			            	</div>
			        	</div>
			            <div class="hotel-body">

			            	<h3>
			                    <a href="<?=base_url('hotel?hotel_id='.urlencode($value->hotel_id) . "&hotel_name=" . urlencode($value->hotel_name));?>"><?=$value->hotel_name?></a>
			                </h3>
			                <address>
			                    <?=$value->addrs?><br>
			                    <?=$value->DistrictName . ", " .  $value->StateName . ", Pin - " . $value->pin_code?><br>
			                </address>

			                <span><?="<strong>{$this->sma->hrsd($value->from_date)}</strong> to <strong>{$this->sma->hrsd($value->to_date)}</strong>"?></span>
			        	</div>
			            <div class="hotel-right">
			            	<div class="hotel-person">
			                	<span>&#8377;<?=$value->gross_amount?></span>
			            	</div>
			                <button type="button" class="btn thm-btn" id="button_<?=$value->booking_id?>" data-toggle="collapse" data-target="#booking_detail_<?=$value->booking_id?>">View Details</button>
			            </div>
			            <?php
			               $booking_detail = $this->Booking_Model->get_booking_detail($value->booking_id);
			               $success_room_detail=$this->Booking_Model->getBookedRoomByBookingId($value->booking_id);
			               $canceled_room_detail=$this->Booking_Model->getCanceledRoomByBookingId($value->booking_id);
			               $success_payment_detail=$this->Payment_Model->getSuccessfullPaymentDetail($value->booking_id);
			               $failed_payment_detail=$this->Payment_Model->getFailedPaymentDetail($value->booking_id);
			               // $booked_for=$this->site->getUser($booking_detail->user_id);
			               // $hotel=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
			               // $hotel_images=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
			               
			            ?>
			            
			            <div id="booking_detail_<?=$value->booking_id?>" class="collapse">
			                <div class="table-responsive">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>Room Description</th>
											<th>Number Of Rooms</th>
											<th>Number Of Night</th>
											<th>Room Number</th>
											<th>Rate</th>
											<th>Amount</th>
										</tr>
									</thead>
									<tbody>
										<?php
											if(count($success_room_detail) > 0)
											{
												foreach($success_room_detail as $key=>$room)
												{
													$date1 = date_create(date("Y-m-d", strtotime($room->from_date)));
													$date2 = date_create(date("Y-m-d", strtotime($room->to_date)));
													$diff = date_diff($date1,$date2);
													$total_room_price=0;
													$day= $diff->days==0?1:$diff->days;
													$total_room_price += $room->rate * $day * $room->n_o_r;
												?>
												<tr>
													<td><?=$room->name?></td>
													<td><?=$room->n_o_r?></td>
													<td><?=$day?></td>
													<td><?=$room->room_nos?></td>
													<td><?=$room->rate?></td>
													<td><?=$room->rate * $day * $room->n_o_r?></td>
												</tr>
												<?php
												}
										?>
											<tr>
												<td colspan="5" style="text-align: right !important;">Total Room Price</td>
												<td><?=$total_room_price?></td>
											</tr>
											<tr>
												<td colspan="5" style="text-align: right !important;">GST@<?=$booking_detail->tax_percentage?>%</td>
												<td><?=$booking_detail->tax_amount?></td>
											</tr>
											<tr>
												<td colspan="5" style="text-align: right !important;">Additional Tax</td>
												<td><?=$booking_detail->additional_tax?></td>
											</tr>
											<tr>
												<td colspan="5" style="text-align: right !important;">Coupon Discount</td>
												<td><?=$booking_detail->coupon_discount?></td>
											</tr>
											<tr>
												<td colspan="5" style="text-align: right !important;">Additional Discount</td>
												<td><?=$booking_detail->discount_amount?></td>
											</tr>
											<tr>
												<td colspan="5" style="text-align: right !important;">Gross Amount</td>
												<td><?=$booking_detail->gross_amount?></td>
											</tr>
										<?php
											}
										?>
									</tbody>
								</table>
							</div>
							<h3>Payment List</h3>
							<div class="table-responsive">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>Payment Date</th>
											<th>Payment Mode</th>
											<th>Amount</th>
										</tr>
									</thead>
									<tbody>
										<?php
											if(count($success_payment_detail) > 0)
											{
												$total_paid_amount=0;
												foreach($success_payment_detail as $success_payment_detail_key=>$success_payment_detail_value)
												{
													$total_paid_amount +=$success_payment_detail_value->amount;
										?>
												<tr>
													<td>
														<?=$success_payment_detail_value->create_date?>
													</td>
													<td><?=$success_payment_detail_value->payment_mode?></td>
													<td><?=$success_payment_detail_value->amount?></td>
												</tr>
										<?php
												}
										?>
											<tr>
												<td colspan="2" style="text-align: right !important;">Total Paid Amount</td>
												<td><?=$total_paid_amount?></td>
											</tr>
											<tr>
												<td colspan="2" style="text-align: right !important;">Due Amount</td>
												<td><?=$booking_detail->gross_amount - $total_paid_amount?></td>
											</tr>
										<?php
											}else{
										?>
											<tr>
												<td colspan="3">No Data Found</td>
											</tr>
										<?php
											}
										?>
									</tbody>
								</table>
							</div>
			            </div>
			        </div>
	    		</div>
    		</div>
        <?php
            	}
        	}
        	else
        	{
    		?>
    			<div class="alert alert-info">
    				You are yet to experince our hotels, search below to book one.
    			</div>
        		<?=$this->load->view(public_view. "include/searchOnHome");?>
    		<?php
        	}
        ?>
    
		
	</div>
</section>
<script>
    var b_id="<?=$booking_id?>";
    $(document).ready(function(){
        $('#button_'+b_id).click();
        if(b_id!=''){
            $('html, body').animate({
                scrollTop: $("#panel_"+b_id).offset().top
            }, 2000);
        }
    });
    
</script>