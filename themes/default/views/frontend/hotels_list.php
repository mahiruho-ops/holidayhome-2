
            <!-- page header -->
            <section class="header header-bg-2 hidden-sm hidden-xs">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <div class="header-content">
                                <div class="header-content-inner">
                                    <h1>Holiday Homes</h1>
                                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's
                                        standard dummy text ever since </p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>

            

            
            <?=$this->load->view(public_view. "include/search")?>
            
           
            <section class="hotel-inner">
                <div class="container">
                    <div class="row">
                        

                       
                        <div class="col-sm-4 col-md-3" id="filters">
                            <?php 
                                //var_dump(set_value("city"),set_value_get("city"));die();
                                echo form_open('hotel', 'id="action-form" data-toggle = "validator" method="GET"'); 
                                $arr = array(
                                    "city"=>set_value_get("city",get_cookie("city")),
                                    "state"=>set_value_get("state",get_cookie("state")),
                                    "hotel_id"=>set_value_get("hotel_id",empty(get_cookie("hotel_id"))?"":get_cookie("hotel_id")),
                                    "checkin"=>set_value_get("checkin",get_cookie("checkin")),
                                    "checkout"=>set_value_get("checkout",get_cookie("checkout")),
                                    "searchString"=>set_value_get("searchString",get_cookie("searchString")),
                                    "daterange"=>set_value_get("daterange",get_cookie('mcs_daterange')),

                                );
                                // var_dump($arr);die();
                                echo form_hidden($arr);
                            ?>

                            <div class="sidber-box text-center">
                                <button type="submit" class="thm-btn btn-block">Apply Filters</button>
                            </div>
                            <!-- Category -->
                            <div class="sidber-box cats-star">
                                <div class="cats-title">
                                    Room Type
                                </div>
                                <div class="checkbox-star">
                                    <?php
                                        foreach ($hotel_category as $hotel_category_key => $hotel_category_value) {
                                    ?>
                                        <div class="checkbox">
                                            <label>
                                                <input type="checkbox" class="hotel_category_id" name="filter[roomType][]" value="<?=$hotel_category_value->id?>" <?=set_checkbox_get("filter[roomType][]",$hotel_category_value->id)?>>
                                                <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                                <span class="star">
                                                <?=$hotel_category_value->name?>
                                                </span>
                                            </label>
                                        </div>
                                    <?php
                                        }
                                    ?>
                                </div>
                            </div>

                            <div class="sidber-box text-center">
                                <button type="submit" class="thm-btn btn-block">Apply Filters</button>
                            </div>
                            
                           <?= form_close() ?>
                            
                        </div>
                        <div class="col-sm-8 col-md-9">
                            <div class="hotel-list-content" id="hotel_list">
                                    <?php
                                        $image='';
                                        if(count($hotels)>0){
                                            foreach ($hotels as $hotels_key => $hotels_value) {
                                                foreach ($hotels_value['hotel_images'] as $key => $value) {
                                                    if($value['show_img']=="Yes"){
                                                        $image = $value['image'];
                                                        break;
                                                    }else{
                                                        $image=$hotels_value['hotel_images'][0]['image'];
                                                    }
                                                }
                                    ?>
                                            <a target="_blank" href="<?=$hotels_value['public_url']?>">
                                                <div class="hotel-item">
                                                    <!-- Hotel Image -->
                                                    <div class="hotel-image">
                                                        <div class="img">
                                                            <img src="<?=base_url('assets/uploads/hotel_image/'.$image)?>">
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
                                                        <ul class="facilities hidden-xs">
                                                        <?php
                                                            foreach ($hotels_value['amenities'] as $hotels_amenities_key => $hotels_amenities_value) {
                                                        ?>
                                                            <li><?=$hotels_amenities_value['amenity_name']?></li>
                                                        <?php
                                                            }
                                                        ?>
                                                        </ul>
                                                        <small class="client_view"><?=$hotels_value['client_details']->client_name;?></small>
                                                    </div>
                                                    <div class="hotel-right"> 
                                                        <div class="hotel-person"> 

                                                            <span class="color-blue">&#8377;<?=$hotels_value['min_price']?></span> 
                                                            <small>per room per night</small>
                                                        </div>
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
                                    </div>
                                    <!-- pagination -->
                                    <?php /* ?><div class="pagination-inner">
                                        <!-- pager -->
                                        <ul class="pager">
                                            <li class="previous"><a href="#">Previous</a></li>
                                            <li class="next"><a href="#">Next</a></li>
                                        </ul>
                                        <!-- pagination -->
                                        <ul class="pagination">
                                            <li><a href="#">1</a></li>
                                            <li class="active"><a href="#">2</a></li>
                                            <li><a href="#">3</a></li>
                                            <li><a href="#">4</a></li>
                                            <li><a href="#">...</a></li>
                                            <li><a href="#">15</a></li>
                                        </ul>
                                    </div><?php */ ?>
                            <div class="filter hidden-lg hidden-md hidden-sm">
                                <button class="btn btn-block btn-transparent" data-target="#filters" data-toggle="collapse">Filter</button>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Newsletter -->
            
        </div>


