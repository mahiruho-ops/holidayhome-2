<?php
	if(!empty($result)){
		foreach ($result as $result_key => $result_value) {
?>
		<div class="hotel_item">
			<div class="row">
				<div class="col-sm-3">
					<img width="100%" src='<?=base_url('assets/uploads/hotel_image/'.$result_value->hotel_images[0]->image)?>'>
				</div>
				<div class="col-sm-7">
					<div class="hotel_details">
						<h3 class="hotel_name"><?=$result_value->hotel_name?></h3>
						<p class="hotel_desc"><b>Hotel Description : </b> Please fill in the information below. The field labels marked with are required input fields.</p>
						<ul class="facilities">
							<?php
								if(!empty($result_value->amenities)){
									foreach ($result_value->amenities as $amenities_key => $amenities_value) {
							?>
										<li><?=$amenities_value->amenity_name?></li>
							<?php
									}
								}	
							?>
						</ul>
						<?php
							if(isset($result_value->add_discount)){
						?>
							<h3 class="hotel_price"><b>₹ <?=$result_value->new_price?> &nbsp;</b> <strike>₹ <?=$result_value->price?></strike></h3>
						<?php
							}else{
						?>
							<h3 class="hotel_price"><b>₹ <?=$result_value->new_price?> &nbsp;</b></strike></h3>
						<?php
							}
						?>
					</div>
				</div>
				<div class="col-sm-2 text-center">
					<a class="btn btn-success" href='<?=AUTHOR_URL."booking/book-hotel/".$this->helper->encrypt_sha1($result_value->hotel_id)."/".$this->helper->encrypt_sha1($CheckIn)."/".$this->helper->encrypt_sha1($CheckOut)?>'>Booked</a>
				</div>
			</div>
		</div>
<?php		
		}
	}else{
?>
		<div class="hotel_item">
			<div class="row">
				<div class="col-sm-12">
					<h1>No Hotel Found....</h1>
				</div>
			</div>
		</div>
<?php
	}
?>