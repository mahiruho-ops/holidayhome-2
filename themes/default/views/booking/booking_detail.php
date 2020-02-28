<?php defined('BASEPATH') OR exit('No direct script access allowed');
// echo "<pre>";
// print_r($this->data);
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
					</tr>
				</thead>
				<tbody>
					<?php
						if(count($success_room_detail) > 0)
						{
							foreach($success_room_detail as $key=>$room)
							{
							?>
							<tr>
								<td>
									<?=$room->name?>
								</td>
								<td><?=$room->room_no?></td>
								<td><?=$room->rate?></td>
								<td><?=$room->rate?></td>
							</tr>
							<?php
							}
						}
					?>
				</tbody>
			</table>
		</div>
		<a href="<?=AUTHOR_URL."booking/cancel/".$id?>" class="btn btn-danger" data-toggle="modal" data-target="#myModal">Cancel</a>
	</div>
</div>