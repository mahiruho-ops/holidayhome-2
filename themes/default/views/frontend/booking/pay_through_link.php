<style type="text/css">
	@media print{
		.hotel-image .img{display: none;}
		.printbutton{display: none;}
	}
</style>

<section class="dynamic-inner">
	<div class="container">
		<?php if ($message || $this->session->flashdata('message')) { ?>
            <div class="alert alert-success">
                <button data-dismiss="alert" class="close" type="button">×</button>
                <?= $message ? $message : $this->session->flashdata('message'); ?>
            </div>
        <?php } ?>
        <?php if ($error || $this->session->flashdata('error')) { ?>
            <div class="alert alert-danger">
                <button data-dismiss="alert" class="close" type="button">×</button>
                <?= $error ? $error : $this->session->flashdata('error'); ?>
            </div>
        <?php } ?>
        <?php if ($warning || $this->session->flashdata('warning')) { ?>
            <div class="alert alert-warning">
                <button data-dismiss="alert" class="close" type="button">×</button>
                <?= $warning ? $warning : $this->session->flashdata('warning'); ?>
            </div>
        <?php } ?>
		<div class="row">
	        	<div class="col-md-8 col-md-offset-2 col-sm-12">
			        <div class="hotel-item" id="panel_<?=$booking->booking_id?>">
			           
			            <div class="hotel-image">
			            	<div class="img">
			            		<img src="<?=base_url('assets/uploads/hotel_image/' . $hotel->image);?>" alt="<?=$hotel->hotel_name?>">
			            	</div>
			        	</div>
			            <div class="hotel-body">

			            	<h3>
			                    <?=$hotel->hotel_name?>
			                </h3>
			                <address>
			                    <?=$hotel->addrs?><br>
			                    <?=$hotel->cityName . ", " .  $hotel->stateName . ", Pin - " . $hotel->pin_code?><br>
			                </address>

			                <span><?="<strong>{$this->sma->hrsd($booking->from_date)}</strong> to <strong>{$this->sma->hrsd($booking->to_date)}</strong>"?></span>
			        	</div>
			            <div class="hotel-right">
			            	<div class="hotel-person">
			                	<span>&#8377;<?=$booking->gross_amount?></span>
			            	</div>
			            	<div class="booking_status">
			            		<?=$booking->status?>
			            	</div>
			            	<?= $this->sma->qrcode('link', urlencode(site_url(AUTHOR_URL."booking/checkin?id=".$id)), 2); ?>
			                
			            </div>
			         
			            
			            <div id="booking_detail_<?=$value->booking_id?>">
			                <div class="">
								<table class="table table-bordered">
									<thead>
										<tr>
											<th>Room Description</th>
											<th>Room Number</th>
											<th class="text-right">Rate</th>
											<th class="text-right">Amount</th>
										</tr>
									</thead>
									<tbody>
										<?php
											if(count($rooms) > 0)
											{
												foreach($rooms as $key=>$room)
												{
													$date1 = date_create(date("Y-m-d", strtotime($room->from_date)));
													$date2 = date_create(date("Y-m-d", strtotime($room->to_date)));
													$diff = date_diff($date1,$date2);
													$total_room_price=0;
													$day= $diff->days==0?1:$diff->days;
													$total_room_price += $room->rate * $day * $room->n_o_r;
												?>
												<tr>
													<td><?=$room->name?><br><strong><?=$room->n_o_r?> room(s)</strong> for <strong><?=$day?> night(s)</strong></td>
													
													<td><?=$room->room_nos?></td>
													<td class="text-right"><?=$this->sma->formatMoney($room->rate)?></td>
													<td class="text-right"><?=$this->sma->formatMoney($room->rate * $day * $room->n_o_r)?></td>
												</tr>
												<?php
												}
										?>
											<tr>
												<td colspan="3" style="text-align: right !important;">Total Room Price</td>
												<td class="text-right"><?=$this->sma->formatMoney($total_room_price)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">GST</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->tax_amount)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">Additional Tax</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->additional_tax)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">Coupon Discount</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->coupon_discount)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">Additional Discount</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->discount_amount)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">SD</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->sd)?></td>
											</tr>
											<tr>
												<td colspan="3" style="text-align: right !important;">Gross Amount</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->gross_amount)?></td>
											</tr>
										<?php
											}
										?>
									</tbody>
								</table>
							</div>

							<?php
								$total_paid_amount=0;
								if(count($payments) > 0)
								{
							?>
							<div class="table-responsive">
								<table class="table table-bordered">
									
									<thead>
										<tr>
											<th colspan="3" class="text-center">Payments</th>
										</tr>

									</thead>
									<thead>
										<tr>
											<th>Date</th>
											<th>Mode</th>
											<th class="text-right">Amount</th>
										</tr>
									</thead>
									<tbody>
										<?php
											
												
												foreach($payments as $success_payment_detail_key=>$success_payment_detail_value)
												{
													$total_paid_amount +=$success_payment_detail_value->amount;
										?>
												<tr>
													<td>
														<?=$this->sma->hrsd($success_payment_detail_value->create_date)?>
													</td>
													<td><?=strtoupper($success_payment_detail_value->payment_mode)?></td>
													<td class="text-right"><?=$this->sma->formatMoney($success_payment_detail_value->amount)?></td>
												</tr>
										<?php
												}
										?>
											<tr>
												<td colspan="2" class="text-right">Total Paid Amount</td>
												<td class="text-right"><?=$this->sma->formatMoney($total_paid_amount)?></td>
											</tr>
											<tr>
												<td colspan="2" class="text-right">Due Amount</td>
												<td class="text-right"><?=$this->sma->formatMoney($booking->gross_amount - $total_paid_amount)?></td>
											</tr>

										
											
									</tbody>
								</table>
							</div>
							<button class="btn thm-btn btn-block printbutton" onclick="window.print();">Print</button>
							<?php
								}
								if($total_paid_amount < $booking->gross_amount)
								{
									$data_result = array(
			                            'user_id' => $booking->user_id,
			                            'amount' => $booking->gross_amount-$total_paid_amount,
			                            'order_id' => $booking->order_id,
			                            
			                            'booking_id' => $booking->id,
			                            'client_id' => $booking->client_id
			                        );
									echo form_open('user/Booking/pay',"",$data_result);
			                        
								?>
									
									<div class="ml-5 mr-5 pb-5">
										<div class="payMode">
                                        	<span class="pull-left">Select payment method :</span>
                                        
                                        	<div class="radioBtns ">
                                            	<label class="radio-inline">
                                               		<input type="radio" name="payment_method" value="razorpay">
                                               RazorPay
                                           		</label>
                                       
	                                            <label class="radio-inline">
	                                               <input type="radio" name="payment_method" value="paytm">
	                                               PayTm
	                                            </label>
                                        	</div>
                                        
                                    	</div>
										<div class="mt-5 mb-5">
											<button class="btn btn-block thm-btn">
												Pay Now
											</button>
										</div>
									</div>

								<?php
									echo form_close();
								}
								// else
								// {
								// 	echo "<p>Paid</p>";
								// }
							?>

							
			            </div>
			        </div>
	    		</div>
    		</div>
<?php
		//var_dump($hotel,$booking,$booked_for,$rooms,$payments);
		?>


	</div>
</section>