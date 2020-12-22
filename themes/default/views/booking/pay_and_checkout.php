<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'booking/checkout_date', 'id="search-form" data-toggle = "validator"');
echo form_hidden('id',$id);
echo form_hidden("checkout_date",$checkout_date);
?>
<div class="panel panel-success">
<div class="panel-heading">
    <h4 class="panel-title">
        <a data-toggle="collapse" href="#searchPanel">CheckOut Date (<?=$this->sma->hrld($checkout_date)?>)</a>
    </h4>
</div>
<div class="panel-body panel-collapse collapse" id="searchPanel">
    <?php
        $this->load->view($this->theme . 'checkout');
    ?>
</div>
</div>
<?=form_close()?>
<?php
	echo form_open(AUTHOR_URL."booking/checkout", 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
	echo form_hidden("checkout_date",$checkout_date);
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

								$checkout = date("Y-m-d H:i:s", strtotime($checkout_date));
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
								$room_amount = $room_detail_value->rate *($day) * 1;
								$room_gst =$room_amount * ($gst/100);
								$total = $room_amount+$room_gst;
								$total_room_gst += $room_gst;
								$total_room_amount +=$room_amount;
								$total_amount = $booking->gross_amount;
								//$total_amount
								$total_saving = $booking->coupon_discount+$booking->discount_amount;
					?>
								<tr>
									<td><?=date('D, d M Y',strtotime($room_detail_value->from_date))?></td>
									<td><?=$room_detail_value->room_type?></td>
									<td><?=$room_detail_value->room_no?></td>
									<td>1 Room(s) X <?=$day?> day(s)</td>
									<td align='right'><?=number_format($room_detail_value->rate,2)?></td>
									<td align='right'><?=number_format($room_amount,2)?></td>
									<td align='right'><?=number_format($room_gst,2).'('.$gst.'%)'?></td>
									<td align='right'><?=number_format($total,2)?></td>
								</tr>
					<?php
							}
							if($booking->additional_tax>0){
								$total_amount +=$booking->additional_tax;
					?>
								<tr>
									<td colspan="5" align='right'>Other Charges</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->additional_tax?></td>
								</tr>
					<?php
							}
					?>
								<tr>
									<td colspan="5" align='right'>Room Cost = A</td>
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
									<td colspan="5" align='right'>Security Deposit</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->sd?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Other Discount/Round Off</td>
									<td></td>
									<td></td>
									<td align='right'><?=$booking->discount_amount?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Total Saving = B</td>
									<td></td>
									<td></td>
									<td align='right'><?=number_format($total_saving,2)?></td>
								</tr>
								<tr>
									<td colspan="5" align='right'>Gross Amount(A - B) = C</td>
									<td></td>
									<td></td>
									<td align='right'><?=number_format(($booking->gross_amount),2)?></td>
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
									<td><?=date('D, d M Y',strtotime($sel_extea_exp_value->order_date))?></td>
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
						<td colspan="5" align='right'>Grand Total(C + D) = E</td>
						<td class='text-right'><?=number_format($grand_amount,2)?></td>
						<td class='text-right'><?=number_format($grand_gst,2)?></td>
						<td class='text-right'><?=number_format($grand_total_amount,2)?></td>
					</tr>
					<tr>
						<th class='text-center' colspan='8'>Payments</th>
					</tr>
					<tr>
						<th>Date</th>
						<th class="text-center" colspan='7'>Mode</th>
					</tr>
					<?php
						$total_paid_amount=0;
						if(count($success_payment_detail) > 0){
							foreach($success_payment_detail as $success_payment_detail_key=>$success_payment_detail_value){
								$total_paid_amount +=$success_payment_detail_value->amount;
					?>
								<tr>
									<td><?=date('D, d M Y',strtotime($success_payment_detail_value->create_date))?></td>
									<td class="text-center" colspan='6'><?=$success_payment_detail_value->payment_mode?></td>
									<td class="text-right"><?=number_format($success_payment_detail_value->amount,2)?></td>
								</tr>
					<?php
							}
						}else{
					?>
						<tr>
							<td colspan="8">No Data Found</td>
						</tr>
					<?php
						}
					?>
					<tr>
						<td colspan="5" class="text-right">Total Paid = F</td>
						<td></td>
						<td></td>
						<td class="text-right"><?=number_format($total_paid_amount,2)?></td>
					</tr>
					<tr>
						<td class="text-right" colspan=5>Due(E - F)</td>
						<td></td>
						<td></td>
						<td class="text-right">
							<?=number_format(($grand_total_amount-$total_paid_amount),2)?>
							<input type="hidden" name="due_amount" id="due_amount" value="<?=number_format(($grand_total_amount-$total_paid_amount),2)?>">
						</td>
					</tr>
					<tr>
						<td class="text-right" colspan='5'>Paying Now</td>
						<td></td>
						<td></td>
						<td>
							<input type="text" name="pay_amount" id="pay_amount" class="form-control text-right" autocomplete="off" placeholder="Enter Pay Amount" value="<?=number_format(($grand_total_amount-$total_paid_amount),2)?>">
							<input type="hidden" name="payment_mode" value="cash">
						</td>
					</tr>
				</tbody>
			</table>
		</div>
			<button type="submit" name="pay" value="submit" class="btn btn-primary">Pay & CheckOut</button>
			<a href="<?=AUTHOR_URL."booking/pay?id=".urlencode($id).'&gross_amount='.$this->helper->encrypt_sha1($grand_total_amount,true).'&paid_amount='.$this->helper->encrypt_sha1($total_paid_amount,true)?>" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Pay Only</a>
	</div>
</div>
<?= form_close() ?>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>
<script>

// $(document).ready(function(){
// 	// $("#pay_amount").attr('readonly',true);
// 	$(document).on('change',"#payment_mode",function(){
// 		if($(this).val()!=''){
// 			$("#pay_amount").attr('readonly',false);
// 		}else{
// 			$("#pay_amount").val('');
// 			$("#pay_amount").attr('readonly',true);
// 		}
// 	});
// 	$(document).on('keyup',"#pay_amount",function(){
// 		var due_amount = parseFloat($("#due_amount").val());
// 		if($(this).val()!=''){
// 			if($.isNumeric($(this).val())){
// 				if(parseFloat(due_amount)>=parseFloat($(this).val())){
// 					$("#due_amount_td").html((parseFloat(due_amount)-parseFloat($(this).val())).toFixed(2));
// 				}else{
// 					$(this).val("");
// 					$("#due_amount_td").html(due_amount);
// 					toastr.error("You can't pay more than due amount !");
// 				}
// 			}else{
// 				toastr.error('Please Enter only Numeric value !');
// 				$(this).val('');
// 			}
// 		}else{
// 			$("#due_amount_td").html(due_amount);
// 		}
// 	});
	
// });
</script>