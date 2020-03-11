<!-- ffdsdsd -->
<?php
// echo "<pre>";
// print_r($booking);
// die();
//     die($booking->hotel_name);
?>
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

        <!-- <table class="table table-responsive table-bordered">
            <thead>
                <tr>
                    <th>Hotel Name</th>
                    <th>Check-in Date</th>
                    <th>Check-out Date</th>
                    <th>Amount</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                <?php
                    foreach ($booking as $key => $value) {
                ?>
                <tr>
                    <td><?=$value->hotel_name?></td>
                    <td><?=$this->sma->hrld($value->from_date)?></td>
                    <td><?=$this->sma->hrld($value->to_date)?></td>
                    <td><?=$value->gross_amount?></td>
                    <td><a href="<?=base_url('viewBooking/'.$this->helper->encrypt_sha1($value->booking_id))?>" class="btn btn-primary" role="button">View Details</a></td>
                </tr>
                <?php
                    }
                ?>
            </tbody>
        </table> -->
        <?php
            foreach ($booking as $key => $value) {
        ?>
        <div class="panel panel-default" id="panel_<?=$value->booking_id?>">
            <div class="panel-heading">
                <!-- <h2 class="blue"> -->
                <?="{$this->sma->hrsd($value->from_date)} to {$this->sma->hrsd($value->to_date)} |  $value->hotel_name"?>
                <!-- </h2> -->
            </div>
            <div class="panel-body">
                <div class="row">
                    <div class="col-sm-4">
                        <?=$value->hotel_name?>
                        <address>
                            <?=$value->addrs?><br>
                            <?=$value->DistrictName . ", " .  $value->StateName . ", Pin - " . $value->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$value->contact?>
                        </address>
                    </div>
                    <div class="col-sm-4">
                        Booking Amount : <?=$value->gross_amount?>
                    </div>
                    <?php
                    //    $this->data['booking']=$this->Booking_Model->get_booking_detail($this->helper->decrypt_sha1($id));
                       $booking_detail = $this->Booking_Model->get_booking_detail($value->booking_id);
                       $success_room_detail=$this->Booking_Model->getBookedRoomByBookingId($value->booking_id);
                       $canceled_room_detail=$this->Booking_Model->getCanceledRoomByBookingId($value->booking_id);
                       $success_payment_detail=$this->Payment_Model->getSuccessfullPaymentDetail($value->booking_id);
                       $failed_payment_detail=$this->Payment_Model->getFailedPaymentDetail($value->booking_id);
                       $booked_for=$this->site->getUser($booking_detail->user_id);
                       $hotel=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
                       $hotel_images=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
                    //    print_r($booking_detail);
                       
                    ?>
                    <div class="col-sm-4">
                    <button type="button" class="btn btn-info" id="button_<?=$booking_detail->id?>" data-toggle="collapse" data-target="#demo_<?=$booking_detail->id?>">View Details</button>
                    </div>
                    <div id="demo_<?=$booking_detail->id?>" class="collapse col-sm-12">
                        <!-- Lorem ipsum dolor sit amet, consectetur adipisicing elit,
                        sed do eiusmod tempor incididunt ut labore et dolore magna aliqua. Ut enim ad minim veniam,
                        quis nostrud exercitation ullamco laboris nisi ut aliquip ex ea commodo consequat. -->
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
							<td colspan="2" style="text-align: right !important;">Total Paid Amount</td>
							<td><?=$total_paid_amount?></td>
						</tr>
						<tr>
							<td colspan="2" style="text-align: right !important;">Due Amount</td>
							<td><?=$booking->gross_amount-$total_paid_amount?></td>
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
        ?>
    </div>
</section>
</div>
<style>

</style>
<script>
    // alert("<?=$booking_id?>");
    var b_id="<?=$booking_id?>";
    // alert(b_id);
    $(document).ready(function(){
        $('#button_'+b_id).click();
        if(b_id!=''){
            $('html, body').animate({
                scrollTop: $("#panel_"+b_id).offset().top
            }, 2000);
        }
    });
    
</script>