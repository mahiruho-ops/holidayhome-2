<?php defined('BASEPATH') OR exit('No direct script access allowed');
// echo "<pre>";
// print_r($this->session->userdata());
// print_r($this->data);
// print_r($total_paid_amount);
// print_r($booking->gross_amount);
// die();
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
						<th>Room Description</th>
						<th>Room Number</th>
						<th>Rate</th>
						<th>Cost</th>
						<th>Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($success_room_detail) > 0)
						{
							$date1 = date_create($booking->from_date);
                            $date2 = date_create($booking->to_date);
                            $diff = date_diff($date1,$date2);
                            $total_room_price=0;
							foreach($success_room_detail as $key=>$room)
							{
								$total_room_price += $room->rate * $diff->days;
							?>
							<tr>
								<td><?=$room->name?> <b>For <?=$diff->days?> Night(s)</b></td>
								<td><?=$room->room_no?></td>
								<td><?=$room->rate?></td>
								<td><?=$room->rate?></td>
								<td><?=$room->rate * $diff->days?></td>
							</tr>
							<?php
							}
					?>
						<tr>
							<td colspan="4" style="text-align: right !important;">Total Room Price</td>
							<td><?=$total_room_price?></td>
						</tr>
						<tr>
							<td colspan="4" style="text-align: right !important;">GST@<?=$booking->tax_percentage?>%</td>
							<td><?=$booking->tax_amount?></td>
						</tr>
						<tr>
							<td colspan="4" style="text-align: right !important;">Additional Tax</td>
							<td><?=$booking->additional_tax?></td>
						</tr>
						<tr>
							<td colspan="4" style="text-align: right !important;">Coupon Discount</td>
							<td><?=$booking->coupon_discount?></td>
						</tr>
						<tr>
							<td colspan="4" style="text-align: right !important;">Additional Discount</td>
							<td><?=$booking->discount_amount?></td>
						</tr>
						<tr>
							<td colspan="4" style="text-align: right !important;">Gross Amount</td>
							<td><?=$booking->gross_amount?></td>
						</tr>
					<?php
						}
					?>
				</tbody>
			</table>
		</div>
		<div><h1>Payment List</h1></div>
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
							$$total_paid_amount=0;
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
							<td colspan="2" style="text-align: right !important;">Total Pay Amount</td>
							<td><?=$total_paid_amount?></td>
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
		<?php
			if($booking->status!='Canceled'){
				// $total_paid_amount =0;
				// foreach($success_payment_detail as $success_payment_detail_key => $success_payment_detail_value) {
				// 	$total_paid_amount +=$success_payment_detail_value->amount;
				// }
		?>
			<a href="<?=AUTHOR_URL."booking/cancel/".$id?>" class="btn btn-danger" data-toggle="modal" data-target="#myModal">Cancel</a>
		<?php
				if($booking->gross_amount != $total_paid_amount){
		?>
			<a href="<?=AUTHOR_URL."booking/pay/".$id.'/'.$this->helper->encrypt_sha1($booking->gross_amount).'/'.$this->helper->encrypt_sha1($total_paid_amount)?>" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Pay</a>
		<?php
				}
			}
		?>
	</div>
</div>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>