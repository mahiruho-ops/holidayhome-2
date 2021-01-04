<?php defined('BASEPATH') OR exit('No direct script access allowed');
// var_dump($caution_money_data ? $caution_money_data->refunded_to:$booked_for->fullName);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue">
			<?="{$this->sma->hrsd($booking->from_date)} to {$this->sma->hrsd($booking->to_date)} | <strong>$booked_for->fullName</strong> | $hotel->hotel_name | $booking->status"?>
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
            	<div class="row">
            		<div class="col-sm-6">
            			<h3 class="header">
		                    Booking For : <?="$booked_for->first_name $booked_for->last_name"?>
		                </h3>
		                <address>
		                    <?=$booked_for->address?><br>
		                    <?=$booked_for->cityName . ", " .  $booked_for->stateName . ", Pin - " . $booked_for->pincode?><br>
		                    <abbr title="Phone">P:</abbr> <?=$booked_for->phone?>
		                </address>
            		</div>
            		<div class="col-sm-6">
            			<?php
            				if($booking->status=='Booked' || $booking->status=="Hold"){
            					//echo urlencode(site_url(AUTHOR_URL."booking/checkin?id=".$id));
						?>
						
            			<?= $this->sma->qrcode('link', urlencode(site_url(AUTHOR_URL."booking/checkin?id=".$id)), 2); ?>
						<?php
							}
							elseif ($booking->status == 'Waiting for approval') {
							?>
								<h3>Waiting for approval</h3>
								<p><strong>Booking type: </strong><?=strtoupper($booking->booking_type)?></p>
								<p><strong>Management room: </strong><?=$booking->management_room ? "Yes" : "No"?></p>
								<p><strong>Payment mode: </strong><?=$booking->payment_mode == 'bank' ? 'Online' : 'Cash' ?></p>
							<?php
							}
							else
							{
							?>
							<h3><?=$booking->status?></h3>
							<?php
							}
						?>
            		</div>
            	</div>
                
            </div>
		</div>
		<div class="table-responsive mt-2">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Room Description</th>
						<th>Room Number</th>
						<th>Rate</th>
						<th>Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($success_room_detail) > 0)
						{
							$date1 = date_create(date("Y-m-d", strtotime($booking->from_date)));
                            $date2 = date_create(date("Y-m-d", strtotime($booking->to_date)));
                            $diff = date_diff($date1,$date2);
                            $total_room_price=0;
							$day= $diff->days==0?1:$diff->days;
							foreach($success_room_detail as $key=>$room)
							{
								$total_room_price += $room->rate * $day * $room->n_o_r;
							?>
							<tr>
								<td><?=$room->name?> x <?=$room->n_o_r?> <b>Room(s)</b> <b>For <?=$day?> Night(s)</b></td>
								<td class="text-right"><?=$room->room_nos?></td>
								<td class="text-right"><?=$room->rate?></td>
								<td class="text-right"><?=$room->rate * $day * $room->n_o_r?></td>
							</tr>
							<?php
							}
					?>
						<tr>
							<td colspan="3" style="text-align: right !important;">Total Room Price</td>
							<td class="text-right"><?=$total_room_price?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">GST Amount</td>
							<td class="text-right"><?=$booking->tax_amount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Additional Tax</td>
							<td class="text-right"><?=$booking->additional_tax?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Coupon Discount</td>
							<td class="text-right"><?=$booking->coupon_discount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Additional Discount</td>
							<td class="text-right"><?=$booking->discount_amount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">SD</td>
							<td class="text-right"><?=$booking->sd?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Gross Amount</td>
							<td class="text-right"><?=$booking->gross_amount?></td>
						</tr>
					<?php
						}
					?>
				</tbody>
			</table>
		</div>
		<?=form_open('','data-toggle = "validator"',array('id'=>$id))?>
		<div class="table-responsive">
			<table class="table table-bordered">
				<tbody>
					<tr>
						<td class="text-right"><strong>Security Deposit Amount</strong></td>
						<td class="text-right"><?=$this->sma->formatMoney($booking->sd)?></td>
					</tr>
					<?php
						//var_dump($damage_facility,$rooms);
						$refund_amount = $booking->sd;
						if($damage_facility && count($damage_facility) > 0)
						{
						?>
						<tr>
							<td colspan="2" class="text-center">
								<strong>Deduction</strong>
							</td>
						</tr>
						<?php
							foreach ($rooms as $room) 
							{

							?>
							<tr>
								<td class="text-right"><?="Damage in room #$room->room_no ($room->name)"?></td>
								<td class="text-right">
									<?php
									if(array_key_exists($room->room_no, $damage_facility))
									{
										echo "-" . $this->sma->formatMoney($room->caution_money);
										$refund_amount -= $room->caution_money;
									}
									else
									{
										echo $this->sma->formatMoney(0);
									}
									?>
								</td>
							</tr>
							<?php
							}
						}
						else
						{
						?>
						<tr>
							<td class="text-right">Deduction</td>
							<td class="text-right"><?=$this->sma->formatMoney(0)?></td>
						</tr>
						<?php
						}
					?>
					<tr>
						<td class="text-right"><strong>Refundable amount</strong></td>
						<td class="text-right">
							<?=$this->sma->formatMoney($refund_amount)?>
							<?=form_hidden('refunded_amount',$refund_amount)?>
						</td>
					</tr>
					<tr>
						<td class="text-right"><strong>Refund to</strong></td>
						<td class="text-right"><input type="text" name="refund_to" class="form-control form-control-sm" value="<?=set_value('refund_to',$caution_money_data ? $caution_money_data->refunded_to:$booked_for->fullName)?>" <?=$caution_money_data?'disabled':''?>></td>
					</tr>
					<?php
						if(!$caution_money_data){
					?>
					<tr>
						<td colspan="2" class="text-right">
							<button type="submit" class="btn btn-primary">Submit</button>
						</td>
					</tr>
					<?php
						}
					?>
				</tbody>
			</table>
		</div>
		
		<?=form_close()?>
		
	</div>
</div>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>
