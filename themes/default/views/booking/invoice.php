<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue">
			<?="{$this->sma->hrsd($booking->from_date)} to {$this->sma->hrsd($booking->to_date)} | <strong>$booked_for->fullName</strong> | $hotel->hotel_name"?>
		</h2>
	</div>
	<div class="box-content">
		<div class="row">
			<div class="col-md-6">
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$hotel_images[0]['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$hotel->hotel_name?></h3>
                        <address>
                            <?=$hotel->addrs?><br>
                            <?=$hotel->cityName . ", " .  $hotel->stateName . ", Pin - " . $hotel->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$hotel->contact?>
                        </address>
                        CheckIn Date = <?=date("D, d M Y, h:i A",strtotime($room_detail[0]->checkin_time))?><br>
                        CheckOut Date = <?=date("D, d M Y, h:i A",strtotime($room_detail[0]->checkout_time))?>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="header">
                    Booking For : <?="$booked_for->first_name $booked_for->last_name"?>
                </h3>
                <address>
                    <?=$booked_for->address?><br>
                    <?=$booked_for->cityName . ", " .  $booked_for->stateName . ", Pin - " . $booked_for->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$booked_for->phone?>
                </address>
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
								</tr>
								<tr>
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
									<td colspan="5" align='right'>Total Room Cost</td>
									<td></td>
									<td></td>
									<td align='right'><?=number_format(($total_amount-$total_saving),2)?></td>
								</tr>
					<?php
						}
					?>
					<tr>
						<th colspan="8" class='text-center'>Expanses</th>
					</tr>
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
					<?php
						$total_exp_amount=0;
						$total_exp_gst = 0;
						$total_exp_total = 0;
						if(count($sel_extea_exp)>0){
							foreach ($sel_extea_exp as $sel_extea_exp_key => $sel_extea_exp_value) {
								$amount = $sel_extea_exp_value->quantity*$sel_extea_exp_value->rate;
								$gst_amount = $amount *($sel_extea_exp_value->gst/100);
								$total = $amount + $gst_amount;
								$total_exp_amount +=$amount; 
								$total_exp_gst +=$gst_amount;
								$total_exp_total +=$total;
					?>
								<tr>
									<td><?=date('D, d M Y H:i:s',strtotime($sel_extea_exp_value->order_date))?></td>
									<td><?=$sel_extea_exp_value->description?></td>
									<td class='text-right'><?=$sel_extea_exp_value->room_no?></td>
									<td class='text-right'><?=number_format($sel_extea_exp_value->quantity,2)?></td>
									<td class='text-right'><?=number_format($sel_extea_exp_value->rate,2)?></td>
									<td class='text-right'><?=number_format($amount,2)?></td>
									<td class='text-right'><?=number_format($gst_amount,2).'('.$sel_extea_exp_value->gst.'%)'?></td>
									<td class='text-right'><?=number_format($total,2)?></td>
								</tr>
					<?php
							}
					?>
								<tr>
									<td colspan="5" align='right'>Total Expanses</td>
									<td class='text-right'><?=number_format($total_exp_amount,2)?></td>
									<td class='text-right'><?=number_format($total_exp_gst,2)?></td>
									<td class='text-right'><?=number_format($total_exp_total,2)?></td>
								</tr>

					<?php
						}else{
					?>
						<tr>
							<td colspan=8>No Data Found....</td>
						</tr>
					<?php
						}
						$grand_amount = $total_room_amount+$total_exp_amount ;
						$grand_gst = $total_room_gst+$total_exp_gst ;
						$grand_total_amount = ($total_amount-$total_saving)+$total_exp_total ;
					?>
					<tr>
						<td colspan="5" align='right'>Grand Total</td>
						<td class='text-right'><?=number_format($grand_amount,2)?></td>
						<td class='text-right'><?=number_format($grand_gst,2)?></td>
						<td class='text-right'><?=number_format($grand_total_amount,2)?></td>
					</tr>
				</tbody>
			</table>
		</div>
        <button type="button" class="btn btn-primary" id="print_invoice">Print Invoice</button>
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