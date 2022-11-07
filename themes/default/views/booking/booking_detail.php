<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue">
			<?="{$this->sma->hrsd($booking->from_date)} to {$this->sma->hrsd($booking->to_date)} | <strong>$booked_for->fullName</strong> | $hotel->hotel_name | $booking->status | ". ucfirst($booking->booking_type)?>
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
            			<?php $this->load->view($this->theme . 'customer',array('user_dtl'=>$booked_for))?>

            			<!-- <h3 class="header">
		                    Booking For : <?="$booked_for->first_name $booked_for->last_name"?>
		                </h3>
		                <address>
		                    <?=$booked_for->address?><br>
		                    <?=$booked_for->cityName . ", " .  $booked_for->stateName . ", Pin - " . $booked_for->pincode?><br>
		                    <abbr title="Phone">P:</abbr> <?=$booked_for->phone?>
		                </address> -->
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
								<p><strong>Payment mode: </strong><?=$booking->booking_type=='inspection' ? 'NA' : ($booking->payment_mode == 'bank' ? 'Online' : 'Cash') ?></p>
							<?php
								if(!empty($booking->approval_reason))
								{
									echo "<p><strong>Reason: </strong>".$booking->approval_reason."</p>";
								}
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
		<h4>Emergency Contact</h4>
		<hr class="seperator">
            			<p><strong>Name: </strong><?=$booking->emergency_contact?></p>
            			<p><strong>Mobile: </strong><?=$booking->emergency_contact_no?></p>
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
							<td colspan="3" style="text-align: right !important;">Caution Money</td>
							<td class="text-right"><?=$booking->sd?></td>
						</tr>
						<tr class="hide">
							<td colspan="3" style="text-align: right !important;">Coupon Discount</td>
							<td class="text-right"><?=$booking->coupon_discount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Additional Discount</td>
							<td class="text-right"><?=$booking->discount_amount?></td>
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
		<?php
		if(!empty($kyc))
		{
		?>
	        <div class="panel panel-default">
	            <div class="panel-heading">
	                <h4 class="panel-title">
	                    KYC Detail
	                </h4>
	            </div>
	            <div class="panel-body">
	                <h3 class="header">
	                    <?=$kyc->name?>
	                </h3>
	                <p><strong><?=$kyc->document_type?>: </strong><?=$kyc->document_no?></p>
	                <address>
	                    <?=$kyc->address?><br>
	                    <abbr title="Phone">P:</abbr> <?=$kyc->contact?>
	                </address>
	            </div>
	        </div>
		<?php
		}
		?>
            
		<div class="hide"><h3>Payment List</h3></div>
		<div class="table-responsive hide">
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
									<?=date("D, d M Y, h:i A",strtotime($success_payment_detail_value->create_date))?>
								</td>
								<td><?=$success_payment_detail_value->payment_mode?></td>
								<td class="text-right"><?=$success_payment_detail_value->amount?></td>
							</tr>
					<?php
							}
					?>
						<tr>
							<td colspan="2" style="text-align: right !important;">Total Paid Amount</td>
							<td class="text-right"><?=$total_paid_amount?></td>
						</tr>
						<?php
							if($booking->checkout_status=="No"){
						?>
							<tr>
								<td colspan="2" style="text-align: right !important;">Due Amount</td>
								<td class="text-right"><?=$booking->gross_amount-$total_paid_amount?></td>
							</tr>
						<?php
							}
						?>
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
			if(count($sel_checkin_details)>0){
		?>
		<div><h3>CheckIn List</h3></div>
		<div class="table-responsive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Person name</th>
						<th>Age</th>
						<th>Contact</th>
						<th>ID Type</th>
						<th>ID No</th>
						<th>CheckIn date</th>
					</tr>
				</thead>
				<tbody>
					<?php
						
							foreach ($sel_checkin_details as $sel_checkin_details_key => $sel_checkin_details_value) {
					?>
							<tr>
								<td><?=$sel_checkin_details_value->name?></td>
								<td class="text-right"><?=$sel_checkin_details_value->age?></td>
								<td class="text-right"><?=$sel_checkin_details_value->contact?></td>
								<td><?=$sel_checkin_details_value->id_type?></td>
								<td><?=$sel_checkin_details_value->id_no?></td>
								<td><?=date("D, d M Y, h:i A",strtotime($sel_checkin_details_value->checkin_date))?></td>
							</tr>
					<?php
							}
					?>
					
				</tbody>
			</table>
		</div>
		<?php
			}
		?>
		<?php
			if(count($sel_extea_exp)>0){
				foreach ($sel_extea_exp as $sel_extea_exp_key => $sel_extea_exp_value) {
		?>
		<div><h3>Extra Expenses List</h3></div>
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
						<th>Total amount</th>
						<?=$booking->status=="CheckOut"?'':'<th>Action</th>'?>
					</tr>
				</thead>
				<tbody>
					
							<tr>
								<td><?=date("D, d M Y, h:i A",strtotime($sel_extea_exp_value->order_date))?></td>
								<td class="text-right"><?=$sel_extea_exp_value->room_no?></td>
								<td><?=$sel_extea_exp_value->description?></td>
								<td class="text-right"><?=$sel_extea_exp_value->rate?></td>
								<td class="text-right"><?=$sel_extea_exp_value->quantity?></td>
								<td class="text-right"><?=$sel_extea_exp_value->gst." %"?></td>
								<td class="text-right"><?=$sel_extea_exp_value->total_amount?></td>
								<?php
									if($booking->status!="CheckOut"){
								?>
									<td>
										<a href="<?=AUTHOR_URL."booking/update_extraCharge?id=".$this->helper->encrypt_sha1($sel_extea_exp_value->id,true).'&booking_id='.$id.'&order_id='.$booking->order_id?>" class="btn btn-primary">Edit</a>
									</td>
								<?php
									}
								?>
							</tr>
					<?php
							}
						
					?>
				</tbody>
			</table>
		</div>
		<?php
		}
		?>
		<?php if($booking->status=='CheckIn' || $booking->status=="CheckOut"){?>
		<div><h3>Facilities</h3></div>
		<div class="table-resposive">
			<table class="table table-bordered">
				<thead>
					<tr>
						<th>Item</th>
						<th>Room No (type)</th>
						<th width="10%" class="text-center">Damaged?</th>
					</tr>	
				</thead>
				<tbody>
					<?php
						foreach ($facilities as $facility) {
						?>
						<tr>
							<td><?=$facility->name?></td>
							<td><?=$facility->room_no?> (<?=$facility->categoryName?>)</td>
							<td width="10%" class="text-center"><input type='checkbox' value='<?=$facility->id?>' class="damage_facility" <?= ($facility->damaged_status?'checked':'')?> <?=($booking->status=="CheckOut"?'disabled':'')?>/></td>
						</tr>
						<?php
						}
					?>
				</tbody>
			</table>
		</div>
		<?php
		}
		if($booking->status!="Incomplete"){
			if($booking->status != 'Canceled' && $booking->status != 'Rejected' && $booking->status != 'Waiting for approval')
			{
			?>
			<a href="<?=AUTHOR_URL."booking/invoice?id=".$id?>" class="btn btn-primary">Print Booking Details</a>
			<a href="<?=AUTHOR_URL."booking/booking-receipt?id=".$id?>" class="btn btn-primary" target="_blank">Booking Receipt</a>
			<!-- <a href="<?=AUTHOR_URL."booking/money-receipt?id=".$id?>" class="btn btn-primary" target="_blank">Money Receipt</a> -->
			<?php
			}
			if($booking->status=="CheckOut"){
		?>
			
			<a href="<?=AUTHOR_URL."booking/sd-adjustment?id=".$id?>" class="btn btn-primary">SD Adjustment</a>
		<?php
			}else{
				if($booking->status!='Canceled' && $booking->status !='Rejected'){
					if($booking->status=='Booked' || $booking->status=="Hold"){
		?>
						<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#cancel-modal">Cancel Booking</a>
						<a href="<?=AUTHOR_URL."booking/modify?id=".$id?>" class="btn btn-primary">Reschedule</a>
						<a href="<?=AUTHOR_URL."booking/checkin?id=".$id?>" class="btn btn-primary">Check-in</a>

						<div class="modal" id="cancel-modal">
							<div class="modal-dialog">
							    <div class="modal-content">
							        <div class="modal-header">
							            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
							            </button>
							            <h4 class="modal-title" id="myModalLabel">Cancel booking</h4>
							        </div>
							        <?php
							            
							            echo form_open('Booking_Controller/cancel_booking'); 
							            echo form_hidden('id',$id);
							        ?>
							        <div class="modal-body">
							        	<p><strong>Are you sure, you want to cancel this booking?</strong></p>
							        </div>
							        <div class="modal-footer">
							        	<?php
							        		if($this->Admin){
							        	?>
							        	<button class="btn btn-danger pull-left" type="submit" value="true" name="submit" >Cancel with full refund</button>
							        	<?php
							        	}
							        	?>
							        	<button class="btn btn-danger" type="submit" value="false" name="submit">Yes</button>
							            <?php // echo form_submit('submit', 'Yes', 'class="btn btn-danger"'); ?>
							            <button type="button" class="btn btn-default" data-dismiss="modal" aria-hidden="true">No</button>
							        </div>
							    </div>
							    <?php echo form_close(); ?>
							</div>
						</div>
						<?php
						//if($booking->gross_amount != $total_paid_amount){
		?>
						<!-- <a href="<?=AUTHOR_URL."booking/pay?id=".$id.'&gross_amount='.$this->helper->encrypt_sha1($booking->gross_amount,true).'&paid_amount='.$this->helper->encrypt_sha1($total_paid_amount,true)?>" class="btn btn-primary" data-toggle="modal" data-target="#myModal">Clear Dues</a> -->
		<?php
						//}
		
					}elseif ($booking->status == 'Waiting for approval') {
						// if($this->Admin){
		?>	
						<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal">Reject Booking</a>

						<div class="modal" id="rejectModal">
							<div class="modal-dialog">
							    <div class="modal-content">
							        <div class="modal-header">
							            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
							            </button>
							            <h4 class="modal-title" id="">Reject booking</h4>
							        </div>
							        <?php
							            
							            echo form_open('admin/booking/reject'); 
							            echo form_hidden('id',$id);
							        ?>
							        <div class="modal-body">
							        	<p><strong>Are you sure, you want to reject this booking?</strong></p>
							        </div>
							        <div class="modal-footer">
							            <?php echo form_submit('submit', 'Yes', 'class="btn btn-danger"'); ?>
							            <button type="button" class="btn btn-default" data-dismiss="modal" aria-hidden="true">No</button>
							        </div>
							    </div>
							    <?php echo form_close(); ?>
							</div>
						</div>
						<a href="<?=AUTHOR_URL."booking/approve?id=".$id?>" class="btn btn-primary">Approve</a>
		<?php
					// }
				}
					else{
		?>
						<!-- <a href="<?=AUTHOR_URL."booking/extraCharge?id=".$id."&order_id=".$booking->order_id?>" class="btn btn-primary">Extra Exp</a> -->
						<!-- <a href="<?=AUTHOR_URL."booking/checkout?id=".$id.'&checkout_date='.strtotime(date("Y-m-d H:i:s"))?>" class="btn btn-primary">CheckOut</a> -->
						<a href="<?=AUTHOR_URL."booking/checkout?id=".$id.'&checkout_date='.strtotime($booking->to_date)?>" class="btn btn-primary">CheckOut</a>
		<?php
					}
					
				}

			}
		}else{
		?>
			<a href="<?=AUTHOR_URL."booking/incomplete?id=".$id."&order_id=".$booking->order_id?>" class="btn btn-primary">Proceed to payment</a>
			<a href="#" class="btn btn-danger" data-toggle="modal" data-target="#rejectModal">Reject Booking</a>
			<div class="modal" id="rejectModal">
							<div class="modal-dialog">
							    <div class="modal-content">
							        <div class="modal-header">
							            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
							            </button>
							            <h4 class="modal-title" id="">Reject booking</h4>
							        </div>
							        <?php
							            
							            echo form_open('admin/booking/reject'); 
							            echo form_hidden('id',$id);
							        ?>
							        <div class="modal-body">
							        	<p><strong>Are you sure, you want to reject this booking?</strong></p>
							        </div>
							        <div class="modal-footer">
							            <?php echo form_submit('submit', 'Yes', 'class="btn btn-danger"'); ?>
							            <button type="button" class="btn btn-default" data-dismiss="modal" aria-hidden="true">No</button>
							        </div>
							    </div>
							    <?php echo form_close(); ?>
							</div>
						</div>
		<?php
		}
		?>
	</div>
</div>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>

<script type="text/javascript">
	$(document).ready(function(){
		
		$('.damage_facility').on('ifToggled', function(e){
			var ele = $(this);
		  	var damaged = ele.is(':checked');
		  	$.get('<?=base_url("Ajax/toggleBookingFacility")?>',{bookingFacilityId:ele.val(),isDamaged:damaged},function(data,status){
		  		if(status == 'success' && data)
		  		{
		  			toastr.success("Facility damaged status updated successfully.");
			  	}else{
			  		toastr.error('Something went wrong!!!');
			  		ele.prop('checked',!damaged).iCheck('update');
			  	}
            },'json');
		});
	});
</script>