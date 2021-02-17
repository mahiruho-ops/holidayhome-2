<?php defined('BASEPATH') OR exit('No direct script access allowed');
    echo form_open(AUTHOR_URL.'booking/incomplete?id='.urlencode($booking_id).'&order_id='.urlencode($order_id), 'id="search-form" data-toggle = "validator"');
    echo form_hidden("booking_id",$booking_id);
    echo form_hidden("order_id",$order_id);
    echo form_hidden('user_id',$booking->user_id);
    echo form_hidden('gross_amount',$booking->gross_amount);
    echo form_hidden('client_id',$booking->client_id);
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
            	<?php $this->load->view($this->theme . 'customer',array('user_dtl'=>$booked_for))?>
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
							<td colspan="3" style="text-align: right !important;">Room Cost</td>
							<td class="text-right"><?=$booking->total_room_amount?></td>
						</tr>
						<tr class="hide">
							<td colspan="3" style="text-align: right !important;">Coupon Discount</td>
							<td class="text-right"><?=$booking->coupon_discount?></td>
						</tr>
						<tr>
							<td colspan="3" class="text-right">Taxable amount</td>
							<td class="text-right"><?=$booking->total_room_amount - $booking->coupon_discount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">GST</td>
							<td class="text-right"><?=$booking->tax_amount?></td>
						</tr>
						<tr>
							<td colspan="3" style="text-align: right !important;">Additional Tax</td>
							<td class="text-right"><?=$booking->additional_tax?></td>
						</tr>
						<tr>
							<td colspan="3" class="text-right">Bill amount</td>
							<td class="text-right"><?=$booking->total_amount?></td>
						</tr>

						<tr>
							<td colspan="3" class="text-right">Caution Money</td>
							<td class="text-right"><?=$booking->sd?></td>
						</tr>

						<tr>
							<td colspan="3" class="text-right">Subtotal</td>
							<td class="text-right"><?=$booking->total_amount + $booking->sd?></td>
						</tr>

						<tr>
							<td colspan="3" style="text-align: right !important;">Additional Discount</td>
							<td class="text-right"><?=$booking->discount_amount?></td>
						</tr>
						<tr class="hide">
							<td colspan="3" style="text-align: right !important;">Gross Amount</td>
							<td class="text-right"><?=$booking->gross_amount?></td>
						</tr>
                        <tr>
							<td colspan="3" style="text-align: right !important;">Payable Amount</td>
							<td class="text-right">
                                <input type="hidden" name="pay_amount" id="pay_amount" class="form-control text-right" value="<?=$booking->gross_amount?>" autocomplete="off">
                                <span><?=$booking->gross_amount?></span>
                            </td>
						</tr>
                        <tr class="hide">
							<td colspan="3" style="text-align: right !important;">Due Amount</td>
							<td class="text-right">
                                <input type="text" name="due_amount" id="due_amount" value="0.00" class="form-control text-right" readonly>
                            </td>
						</tr>
                        <tr>
                            <td colspan="3" style="text-align: right !important;">Payment Mode &nbsp;&nbsp; :</td>
                            <td class="text-right">
                            	<input type="hidden" name="payment_mode" value="<?=$booking->payment_mode?>">
                            	<span>
                            		<?=$booking->payment_mode=='bank'?'Send Payment Link' : 'Cash'?>
                            	</span>
                                <!-- <select name="payment_mode" id="payment_mode" class="form-control" required>
                                    <option value="">Select Payment Mode</option>
                                    <option value="pay_through_link">Send Payment Link</option>
                                    <option value="cash">Cash</option>
                                    <option value="razorpay">RazorPay</option>
                                    <option value="paytm">PayTm</option>
                                </select> -->
                            </td>
                        </tr>
                        <?php if($booking->payment_mode=='bank'){?>
                        <tr id="link_email_tr">
                            <td colspan="3" class="text-right">Email address &nbsp;&nbsp; :</td>
                            <td>
                                <div class="form-group">
                                    <input type="email" name="link_email" class="form-control" value="<?=$booked_for->email?>">
                                </div>
                            </td>
                        </tr>
					<?php
							}
						}
					?>
				</tbody>
			</table>
            <div class="col-lg-12 clearfix">
                <button type="submit" class="btn btn-primary pull-right">Proceed</button>
            </div>
		</div>
	</div>
</div>
<?=form_close()?>
<style type="text/css">
.mt-2{
	margin-top: 2% !important;
}
</style>
<script>
	$(document).ready(function(){
		
		$(document).on('change','#payment_mode',function(){
	        if($(this).val()=='pay_through_link')
	            $("#link_email_tr").removeClass('hide');
	        else
	            $("#link_email_tr").addClass('hide');
	    });
		$(document).on('blur',"#pay_amount",function(){
		    if($("#pay_amount").val()==''){
		        $("#pay_amount").val("<?=$booking->gross_amount?>");
		        $("#due_amount").val("0.00");
		    }
		});
		$(document).on("keyup","#pay_amount",function(){
		    var pay_amount = (parseFloat(<?=$booking->gross_amount?>)).toFixed(2);
		    if($("#pay_amount").val()!=''){
		        if(parseFloat(pay_amount) >= parseFloat($("#pay_amount").val())){
		            $("#due_amount").val((parseFloat(pay_amount) - parseFloat($("#pay_amount").val())).toFixed(2));
		        }else{
		            toastr.error('Payable amount can not be more than Rs. '+pay_amount);
		            $("#pay_amount").val("<?=$booking->gross_amount?>");
		            $("#due_amount").val("0.00");
		        }
		    }
		});
	});
</script>