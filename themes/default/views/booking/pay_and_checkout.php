<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'booking/checkout_date/'.$id.'/'.strtotime($checkout_date), 'id="search-form" data-toggle = "validator"');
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
	echo form_open(AUTHOR_URL."booking/checkout/".$id.'/'.strtotime($checkout_date), 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
	echo form_hidden("checkout_date",$checkout_date);
	$total_amount=0;
	$total_gst_amount =0;
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue">
			<?="{$this->sma->hrsd($booking->from_date)} to {$this->sma->hrsd($booking->to_date)} | <strong>$booked_for->fullName</strong> | $hotel->hotel_name"?>
		</h2>
	</div>
	<div class="box-content">
		<!-- <div class="row">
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
		</div> -->
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Room Description</th>
						<th>No Of Rooms</th>
						<th>For Day(s)</th>
						<th>Ext Day(s)</th>
						<th>Room Number</th>
						<th>Rate</th>
						<th>GST</th>
						<th>GST Amount</th>
						<th>Amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($room_detail) > 0)
						{
							$total_room_gst_amount=0;
							$total_room_amount=0;
							foreach($room_detail as $room_detail_key=>$room_detail_value)
							{
								//  Checkin Time calculation  //
								if($room_detail_value->hotel_checkin_time > date("H:i:s",strtotime($room_detail_value->checkin_time))){
									$ext_in_t = 0;
								}else{
									$ext_in_t = 1;
								}
								//  Checkin Time calculation  //
								
								//  Compare date between Booking From Date to booking to Date //
								$date1 = date_create(date("Y-m-d", strtotime($room_detail_value->from_date)));
								$date2 = date_create(date("Y-m-d", strtotime($room_detail_value->to_date)));
								$diff = date_diff($date1,$date2);
								$day= $diff->days==0?1:$diff->days;
								//  Compare date between Booking From Date to booking to Date //

								//  Compare Checkout Date  //
								$timestamp1 = date_create(date("Y-m-d", strtotime($checkout_date)));
								$timestamp2 = date_create(date("Y-m-d", strtotime($room_detail_value->to_date)));
								if($timestamp1 > $timestamp2){
									$checkout_time = date("H:i:s",strtotime($checkout_date));
									$ext_day_diff = date_diff($date2,$timestamp1);
									$ext_d= $ext_day_diff->days==0?1:$ext_day_diff->days;
									$hotel_checkout_time = $room_detail_value->hotel_checkout_time;
									if($checkout_time>$hotel_checkout_time){
										$ext_t=1;
									}else{
										$ext_t=0;
									}
									$ext_day = $ext_d+$ext_t+$ext_in_t;
								}else{
									if($date1==$date2){
										$checkout_time = date("H:i:s",strtotime($checkout_date));
										$hotel_checkout_time = $room_detail_value->hotel_checkout_time;
										if($checkout_time>$hotel_checkout_time){
											$ext_t=1;
										}else{
											$ext_t=0;
										}
										$ext_day = $ext_d+$ext_t+$ext_in_t;
									}
								}
								//  Compare Checkout Date  //

								//  Calculate Gst  //
								if($room_detail_value->rate>0 && $room_detail_value->rate<=1000){
                                    $gst=0;
                                }elseif ($room_detail_value->rate>1000 && $room_detail_value->rate<=7500) {
                                    $gst=12;
                                }elseif ($room_detail_value->rate>7500) {
                                    $gst=18;
								}
								//  Calculate Gst  //
								$gst_amount = (($day+$ext_day)*($room_detail_value->rate))*($gst/100);
								$room_amount = (($day+$ext_day)*($room_detail_value->rate));
								$total_room_gst_amount +=$gst_amount;
								$total_room_amount +=$room_amount;
								$total_amount +=$room_amount;
								$total_gst_amount +=$gst_amount;
					?>
						<tr>
							<td><?=$room_detail_value->room_type?></td>
							<td>1</td>
							<td><?=$day?></td>
							<td><?=$ext_day?></td>
							<td><?=$room_detail_value->room_no?></td>
							<td><?=$room_detail_value->rate?></td>
							<td><?=$gst." %"?></td>
							<td><?=$gst_amount?></td>
							<td><?=$room_amount?></td>
						</tr>
					<?php
							}
					?>
						<tr>
							<td colspan="7" style="text-align:right;">Total</td>
							<td><?=$total_room_gst_amount?></td>
							<td><?=$total_room_amount?></td>
						</tr>
					<?php
						}
					?>
				</tbody>
			</table>
		</div>
		<div><h1>Extra Expenses List</h1></div>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Order date</th>
						<th>Room No</th>
						<th>Item name</th>
						<th>Rate</th>
						<th>Quantity</th>
						<th>GST</th>
						<th>GST Amount</th>
						<th>Total amount</th>
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($sel_extea_exp)>0){
							$total_ext_exp_gst_amount=0;
							$total_ext_exp_amount=0;
							foreach ($sel_extea_exp as $sel_extea_exp_key => $sel_extea_exp_value) {
								$ext_exp_gst_val = (($sel_extea_exp_value->rate * $sel_extea_exp_value->quantity)*$sel_extea_exp_value->gst/100);
								$ext_exp_amount = $sel_extea_exp_value->rate * $sel_extea_exp_value->quantity;
								$total_ext_exp_gst_amount +=$ext_exp_gst_val; 
								$total_ext_exp_amount += $ext_exp_amount;
								$total_amount +=$ext_exp_amount;
								$total_gst_amount +=$ext_exp_gst_val;
					?>
							<tr>
								<td><?=$sel_extea_exp_value->order_date?></td>
								<td><?=$sel_extea_exp_value->room_no?></td>
								<td><?=$sel_extea_exp_value->description?></td>
								<td><?=$sel_extea_exp_value->rate?></td>
								<td><?=$sel_extea_exp_value->quantity?></td>
								<td><?=$sel_extea_exp_value->gst." %"?></td>
								<td><?=$ext_exp_gst_val?></td>
								<td><?=$ext_exp_amount?></td>
							</tr>
					<?php
							}
					?>
						<tr>
							<td colspan="6" style="text-align:right;">Total</td>
							<td><?=$total_ext_exp_gst_amount?></td>
							<td><?=$total_ext_exp_amount?></td>
						</tr>
					<?php
						}else{
					?>
						<tr>
							<td colspan=7>No Data Found....</td>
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
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th class="col-sm-10">Expenses</th>
						<th class="col-sm-2">Amount</th>
					</tr>
				</thead>
				<tbody>
					<tr>
						<td style="text-align:right;">Room and Other Charge</td>
						<td><?=$total_amount?></td>
					</tr>
					<tr>
						<td style="text-align:right;">Total CGST</td>
						<td><?=$total_gst_amount/2?></td>
					</tr>
					<tr>
						<td style="text-align:right;">Total SGST</td>
						<td><?=$total_gst_amount/2?></td>
					</tr>
					<tr>
						<td style="text-align:right">Total Expenses</td>
						<td><?=$total_amount+$total_gst_amount?></td>
					</tr>
					<tr>
						<td style="text-align:right">Total Paid amount</td>
						<td><?=$total_paid_amount?></td>
					</tr>
					<tr>
						<td style="text-align:right">Due amount</td>
						<td id="due_amount_td"><?=(($total_amount+$total_gst_amount)-$total_paid_amount)?></td>
						<input type="hidden" name="due_amount" id="due_amount" value="<?=(($total_amount+$total_gst_amount)-$total_paid_amount)?>">
					</tr>
					<tr>
						<td style="text-align:right">Payment mode</td>
						<td>
							<select name="payment_mode" id="payment_mode" class="form-control">
								<option value="">Select Payment Mode</option>
								<option value="cash">Cash</option>
							</select>
						</td>
					</tr>
					<tr>
						<td style="text-align:right">Total pay amount</td>
						<td>
							<input type="text" name="pay_amount" id="pay_amount" class="form-control" autocomplete="off" placeholder="Enter Pay Amount">
						</td>
					</tr>	
				</tbody>
			</table>
		</div>
		<!-- <div class="col-sm-12"> -->
			<button type="submit" name="pay" value="submit" class="btn btn-primary">Pay & CheckOut</button>
		<!-- </div> -->
		<?php
			// if($booking->status!='Canceled'){
			// 	if($room->checkin_time=='0000-00-00 00:00:00'){
		?>
			<!-- <a href="<?=AUTHOR_URL."booking/cancel/".$id?>" class="btn btn-danger" data-toggle="modal" data-target="#myModal">Cancel Booking</a> -->
			<!-- <a href="<?=AUTHOR_URL."booking/checkin/".$id?>" class="btn btn-primary">CheckIn</a> -->
		<?php
				// }else{
		?>
			<!-- <a href="<?=AUTHOR_URL."booking/extraCharge/".$id?>" class="btn btn-primary">Extra Exp</a> -->
			<!-- <a href="<?=AUTHOR_URL."booking/checkout/".$id?>" class="btn btn-primary">CheckOut</a> -->
		<?php
				// }
				// if($booking->gross_amount != $total_paid_amount){
		?>
			<!-- <a href="<?=AUTHOR_URL."booking/pay/".$id.'/'.$this->helper->encrypt_sha1($booking->gross_amount).'/'.$this->helper->encrypt_sha1($total_paid_amount)?>" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Clear Dues</a> -->
		<?php
				// }
			// }
		?>
	</div>
</div>
<?= form_close() ?>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>
<script>
$(document).ready(function(){
	$("#pay_amount").attr('readonly',true);
	$(document).on('change',"#payment_mode",function(){
		if($(this).val()!=''){
			$("#pay_amount").attr('readonly',false);
		}else{
			$("#pay_amount").val('');
			$("#pay_amount").attr('readonly',true);
		}
	});
	$(document).on('keyup',"#pay_amount",function(){
		var due_amount = parseFloat($("#due_amount").val());
		if($(this).val()!=''){
			if($.isNumeric($(this).val())){
				if(parseFloat(due_amount)>=parseFloat($(this).val())){
					$("#due_amount_td").html((parseFloat(due_amount)-parseFloat($(this).val())).toFixed(2));
				}else{
					$(this).val("");
					$("#due_amount_td").html(due_amount);
					toastr.error("You can't pay more than due amount !");
				}
			}else{
				toastr.error('Please Enter only Numeric value !');
				$(this).val('');
			}
		}else{
			$("#due_amount_td").html(due_amount);
		}
	});
});
</script>