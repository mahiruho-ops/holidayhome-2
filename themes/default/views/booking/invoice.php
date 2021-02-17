<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<style type="text/css">
	@media print{
		.hotel-image{display: none;}
		.printbutton{display: none;}
		.table-responsive .table td:first-child, .table-responsive .table th:first-child{
			display: table-cell;
		}
	}
</style>

<div class="box">
	<div class="box-header">
		<h2 class="blue">
			<?="{$this->sma->hrsd($booking->from_date)} to {$this->sma->hrsd($booking->to_date)} | <strong>$booked_for->fullName</strong> | $hotel->hotel_name"?>
		</h2>
	</div>
	<div class="box-content">
		<div class="row">
			<div class="col-md-6">
                <div class="row ">
                    <div class="col-md-2 hotel-image">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$hotel_images[0]['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$hotel->hotel_name?></h3>
                        <address>
                            <?=$hotel->addrs?><br>
                            <?=$hotel->cityName . ", " .  $hotel->stateName . ", Pin - " . $hotel->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$hotel->contact?>
                        </address>
                        <div class="no-print">
                        CheckIn Date = <?=date("D, d M Y, h:i A",strtotime($booking->from_date))?><br>
                        CheckOut Date = <?=date("D, d M Y, h:i A",strtotime($booking->to_date))?>
                    </div>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
            	<div class="row">
            		<div class="col-sm-6">
            		<?php $this->load->view($this->theme . 'customer',array('user_dtl'=>$booked_for))?>
            		</div>
            		<div class="col-sm-6 text-right">
            			<p><?=strtoupper($booking->status)?></p>
            			<?= $this->sma->qrcode('link', urlencode(site_url(AUTHOR_URL."booking/checkin?id=".$id)), 2); ?>
            		</div>
            	</div>
               <!--  <h3 class="header">
                    Booking For : <?="$booked_for->first_name $booked_for->last_name"?>
                </h3>
                <address>
                    <?=$booked_for->address?><br>
                    <?=$booked_for->cityName . ", " .  $booked_for->stateName . ", Pin - " . $booked_for->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$booked_for->phone?>
                </address> -->
            </div>
		</div>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Date</th>
						<th>Description</th>
						<th>Room No</th>
						<th>Quantity</th>
						<th>Rate</th>
						<th>Amount</th>
						<th>Gst</th>
						<th>Total</th>
					</tr>
				</thead>
				<tbody>
					<?php
						$total_room_gst=0;
						$total_room_amount=0;
						$total_amount =0;
						if(count($room_detail) > 0){
							foreach($room_detail as $room_detail_key=>$room_detail_value){
								$booking_from =  $room_detail_value->from_date;
								$exp_booking_from = explode(" ",$booking_from);
								$exp_booking_from_date = $exp_booking_from[0];
								$exp_booking_from_time = $exp_booking_from[1];
								$final_exp_booking_from_time = explode(":",$exp_booking_from_time);

								$booking_to =  $room_detail_value->to_date;
								$exp_booking_to = explode(" ",$booking_to);
								$exp_booking_to_date = $exp_booking_to[0];
								$exp_booking_to_time = $exp_booking_to[1];
								$final_exp_booking_to_time = explode(":",$exp_booking_to_time);

								$checkout = date("Y-m-d H:i:s", strtotime($room_detail[0]->checkout_time));
								$exp_checkout = explode(" ",$checkout);
								$exp_checkout_date = $exp_checkout[0];
								$exp_checkout_time = $exp_checkout[1];
								$final_exp_checkout_time = explode(":",$exp_checkout_time);

								if($exp_checkout_date>=$exp_booking_to_date){
									$diff = strtotime($exp_booking_from_date) - strtotime($exp_checkout_date); 
									$diff_day = abs(round($diff / 86400));
									if($final_exp_checkout_time[0]<=24 && $final_exp_checkout_time[0]>=$final_exp_booking_to_time[0]){
										if($final_exp_checkout_time[1]>$final_exp_booking_to_time[1]){
											$day = $diff_day+1;
										}else{
											$day = $diff_day;
										}
									}else{
										$day = $diff_day;
									}
								}else{
									$diff = strtotime($exp_booking_from_date) - strtotime($exp_booking_to_date); 
									$diff_day = abs(round($diff / 86400));
									$day = $diff_day;
								}




								//  Calculate Gst  //
								if($room_detail_value->rate>0 && $room_detail_value->rate<=1000){
                                    $gst=0;
                                }elseif ($room_detail_value->rate>1000 && $room_detail_value->rate<=7500) {
                                    $gst=12;
                                }elseif ($room_detail_value->rate>7500) {
                                    $gst=18;
								}
								//  Calculate Gst  //
								$room_amount = $room_detail_value->rate * $day * 1;
								$room_gst =$room_amount * ($gst/100);
								$total = $room_amount+$room_gst;
								$total_room_gst += $room_gst;
								$total_room_amount +=$room_amount;
								$total_amount +=$total;
								$total_saving = $booking->coupon_discount+$booking->discount_amount;
					?>
								<tr>
									<td><?=date('D, d M Y',strtotime($room_detail_value->from_date))?></td>
									<td><?=$room_detail_value->room_type?></td>
									<td><?=$room_detail_value->room_no?></td>
									<td>1 Room(s) X <?=$day?> day(s)</td>
									<td align='right'><?=number_format($room_detail_value->rate,2)?></td>
									<td align='right'><?=number_format($room_amount,2)?></td>
									<td align='right'><?=number_format($room_gst,2).'('.$room_detail_value->gst.'%)'?></td>
									<td align='right'><?=number_format($total,2)?></td>
								</tr>
					<?php
							}
							if($booking->additional_tax>0){
								$total_amount +=$booking->additional_tax;
					?>
								<tr>
									<td colspan="5" align='right'>Other Charges(If any)</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->additional_tax?></td>
								</tr>
					<?php
							}
					?>
								<tr>
									<td colspan="5" align='right'>Room Cost</td>
									<td align='right'><?=number_format($total_room_amount,2)?></td>
									<td align='right'><?=number_format($total_room_gst,2)?></td>
									<td align='right'><?=number_format($total_amount,2)?></td>
									<?php
										$total_amount += $booking->sd;
									?>
								</tr>
								<tr>
									<td colspan="5" align='right'>Caution Money</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->sd?></td>
								</tr>
								<tr class="hide">
									<td colspan="5" align='right'>Coupon Discount</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->coupon_discount?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Other Discount/Round Off</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->discount_amount?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Total Saving</td>
									<td></td>
									<td></td>
									<td align='right'><?=number_format($total_saving,2)?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Net Amount</td>
									<td></td>
									<td></td>
									<td align='right'><?=number_format(($total_amount-$total_saving),2)?></td>
								</tr>
					<?php
						}
					?>
					
					
				</tbody>
			</table>
		</div>
		<div class="printbutton">
        	<button type="button" class="btn btn-primary" id="print_invoice">Print Invoice</button>
        </div>
	</div>
</div>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>
<script>
$(document).ready(function(){
    $(document).on("click","#print_invoice",function(){
        window.print();
    });
});
</script>