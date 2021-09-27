<?php defined('BASEPATH') OR exit('No direct script access allowed');
// var_dump($success_room_detail);die();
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
		<h4>Emergency Contact</h4>
		<hr class="seperator">
		<p><strong>Name: </strong><?=$booking->emergency_contact?></p>
		<p><strong>Mobile: </strong><?=$booking->emergency_contact_no?></p>

		<?php
		    echo form_open('', 'id="reschedule-form" data-toggle = "validator"');
		     
		    echo form_hidden('id',$booking->id);
		    
		?>
		<div class="row">
			<div class="col-sm-12">
				    <div class="form-group row">
				    	<div class="col-sm-12">
				       		<label for="daterange-reschedule">Select Reschedule date</label>
				       	</div>
				       	<div class="col-sm-6">
				        
				            <input type="text" class="form-control date-no-past" readonly name="checkin" id="reschedule-startdate" value="<?=set_value('checkin',$this->sma->hrsd($booking->from_date))?>"/>
				        </div>
				        <div class="col-sm-6">
				        
				            <input type="text" class="form-control" name="checkout" readonly id="reschedule-enddate" value="<?=set_value('checkout',$this->sma->hrsd($booking->to_date))?>"/>
				        </div>
				        
				    </div>
		            <input type="submit" class="btn btn-primary" value="Go"/>
				<div class="form-horizontal">
				</div>
			</div>
		</div>
		<?= form_close() ?> 

	</div>
</div>

<script type="text/javascript">
	maxSpan = {'days':<?= (date_diff(date_create($booking->from_date),date_create($booking->to_date),true)->format("%a")) + 1?>};
	$(document).ready(function(){
		$("#reschedule-startdate").on('change',function(e){
			console.log(e);
			var start_date = $(this).datetimepicker().data('datetimepicker').date;
			var end_date = moment(start_date).add(<?= (date_diff(date_create($booking->from_date),date_create($booking->to_date),true)->format("%a")) + 1?>,'days').format();

			$("#reschedule-enddate").val(jsdate(end_date));
		});

		//$('#daterange-reschedule').data('daterangepicker').setStartDate = {'days':2}
		// $('.daterange').daterangepicker({
  //       	"maxSpan": {
		//         "days": 2
		//     },
  //   	})

	});
</script>
