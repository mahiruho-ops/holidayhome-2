<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
        <?php
            $this->load->view($this->theme . 'search');
        ?>
        
    </div>
</div>
<?php
    if(isset($hotels))
    {
    ?>
        <div class="box">
            <div class="box-header">
                <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Result</h2>
            </div>
            <div class="box-content">
            <?php
                if(isset($hotels) && count($hotels) > 0)
                {
                    foreach($hotels as $hotel)
                    {
                        // echo "<pre>";
                        // print_r($hotel);
                    ?>
                    <a href="<?=$hotel['url']?>">
                        <div class="hotel-list">
                            <div class="row">
                                <div class="col-md-3 image">
                                    <img class="img-thumbnail" height="100px" src="<?=base_url('assets/uploads/hotel_image/').$hotel['hotel_images'][0]['image']?>"/>
                                </div>
                                <div class="col-md-9">
                                    <div class="panel panel-default hotel-box">
                                        <div class="panel-heading hotel-name">
                                            <h4 class="panel-title">
                                                <!-- <a href="<?=$hotel['url']?>"><?=$hotel['hotel_name']?></a> -->
                                                <?=$hotel['hotel_name']?>
                                            </h4>
                                        </div>
                                        <div class="panel-body hotel-body">
                                            <address>
                                                <?=$hotel['addrs']?><br>
                                                <?=$hotel['cityName'] . ", " .  $hotel['stateName'] . ", Pin - " . $hotel['pin_code']?><br>
                                                <abbr title="Phone">P:</abbr> <?=$hotel['contact']?>
                                            </address>
                                            <?php
                                                if(count($hotel['amenities']) > 0)
                                                {
                                                    foreach($hotel['amenities'] as $key=>$amenity){
                                                        // print_r($amenity);
                                                        echo "<i class='fa fa-check'></i> <strong>".$amenity->amenity_name."</strong>".(empty($amenity->description)?"":"(".$amenity->description.")") ."&emsp;";
                                                    }
                                                
                                                }
                                            ?>
                                        </div>
                                        <div class="panel-footer hotel-price clearfix">
                                            <div class="pull-left">
                                                <span>Rs. <?=$hotel['min_price']?>/night</span>
                                                
                                                <!-- <strong>per room per night</strong> -->
                                            </div>
                                            <div class="pull-right">
                                                <button type="button" class="btn btn-success btn-lg">Book Now</button>
                                            </div>
                                        </div>
                                    </div>
                                    
                                    
                                </div>
                            </div>
                        </div>
                    </a>
                    <?php
                    }
                }
                else{
                ?>
                    <p>No hotels found. Try another location.</p>
                <?php
                }
            ?>    
            </div>
        </div>
    <?php
    }
?>

