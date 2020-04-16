<?php
    if(count($hotels)>0){
        foreach ($hotels as $hotels_key => $hotels_value) {
?>
        <a target="_blank" href="<?=$hotels_value['public_url']?>">
            <div class="hotel-item">
                <!-- Hotel Image -->
                <div class="hotel-image">
                    <div class="img">
                        <img src="<?=base_url('assets/uploads/hotel_image/'.$hotels_value['hotel_images'][0]['image'])?>">
                    </div>
                </div>
                <!-- hotel Body -->
                <div class="hotel-body">
                    <div class="ratting">
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                        <i class="fa fa-star"></i>
                    </div>
                    <!-- Title -->
                    <h3><?=$hotels_value['hotel_name'];?></h3>
                    <!-- Text Intro -->
                    <p class="addrs"><?=$hotels_value['addrs']?></p>
                    <ul class="facilities">
                    <?php
                        foreach ($hotels_value['amenities'] as $hotels_amenities_key => $hotels_amenities_value) {
                    ?>
                        <li><?=$hotels_amenities_value['amenity_name']?></li>
                    <?php
                        }
                    ?>
                    </ul>
                    <p class="client_view"><?=$hotels_value['client_details']->client_name;?></p>
                </div>
                <div class="hotel-right"> 
                    <div class="hotel-person">from 

                        <span class="color-blue">&#8377; <?=$hotels_value['min_price']?></span> 
                    person</div>
                    <button class="thm-btn">Details</button>
                </div>
            </div>
        </a>
<?php  
        }
    }else{
?>
    <div class="hotel-item">
        <div class="hotel-body">
            <h1>Not Hotel found......</h1>
        </div>
    </div>
<?php
    }
?>