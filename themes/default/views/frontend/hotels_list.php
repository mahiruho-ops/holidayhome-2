<?php
// echo "<pre>";
// print_r($get_facilities);
// die();
?>
            <!-- page header -->
            <section class="header header-bg-4">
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

            <!-- booking -->
            <div class="container boking-inner">
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel_hotels_search">
                            <div class="panel-body">
                                <div class="tab-content">
                                
                                    <div class="tab-pane fade in active" id="tab2default">
                                        <?php echo form_open('hotels_list', 'id="action-form" data-toggle = "validator"'); 
                                        form_hidden('hotelid', 'hotelid');
                                        ?>
                                            <div class="row">
                                                <div class="col-xs-12 col-sm-9 col-md-10">
                                                    <div class="row panel-margin">
                                                        <div class="col-xs-6 col-sm-4 col-md-4 panel-padding">
                                                            <label>Search </label>
                                                            <div class="icon-addon">
                                                                <input type="text" name="location" class="form-control" id="location" placeholder="Search Location" value="">
                                                                <label class="glyphicon fa fa-search"  title="email"></label>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-4 col-md-4 panel-padding">
                                                            <label>Arrival</label>
                                                            <div class="icon-addon">
                                                                <input type="text" name="daterange" placeholder="DD-MM-YYYY" class="form-control" required/>
                                                                <label class="glyphicon fa fa-calendar"  title="email"></label>
                                                            </div>
                                                        </div>
                                                        <!-- <div class="col-xs-6 col-sm-4 col-md-2 panel-padding">
                                                            <label>Arrival</label>
                                                            <div class="icon-addon">
                                                                <input type="text" placeholder="Date" class="form-control" id="datepicker3" required/>
                                                                <label class="glyphicon fa fa-calendar"  title="email"></label>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-4 col-md-2 panel-padding">
                                                            <label>Going</label>
                                                            <div class="icon-addon">
                                                                <input type="text" placeholder="Date" class="form-control" id="datepicker4" required/>
                                                                <label class="glyphicon fa fa-calendar"  title="email"></label>
                                                            </div>
                                                        </div> -->
                                                        <div class="col-xs-6 col-sm-4 col-md-2 hidden-sm panel-padding">
                                                            <label>Person</label>
                                                            <!-- filters select -->
                                                            <div class="select-filters">
                                                                <select name="person" id="person2" required>
                                                                    <option value="1" selected="">1</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        <div class="col-xs-6 col-sm-4 col-md-2 hidden-sm panel-padding">
                                                            <label>Child</label>
                                                            <!-- filters select -->
                                                            <div class="select-filters">
                                                                <select name="child" id="child2" required>
                                                                    <option value="1" selected="">1</option>
                                                                    <option value="2">2</option>
                                                                    <option value="3">3</option>
                                                                    <option value="4">4</option>
                                                                </select>
                                                            </div>
                                                        </div>
                                                        
                                                    </div>
                                                </div>
                                                <div class="col-xs-12 col-sm-3 col-md-2">
                                                    <button type="submit" name="submit" value="submit" role="button" class="thm-btn">Search book</button>
                                                </div>
                                            </div>
                                        <?= form_close() ?>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- hotel -->
            <section class="hotel-inner">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-12">
                            <div class="tools-ber">
                                <div class="row">
                                    <div class="col-sm-3 col-md-3 hidden-xs">
                                        <div class="input-group custom-search">
                                            <input type="text" class="form-control" placeholder="Search" />
                                            <span class="input-group-btn">
                                                <button class="btn hotel-search" type="button">
                                                    <span class="fa fa-search"></span>
                                                </button>
                                            </span>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-3 col-md-2">
                                        <!-- filters select -->
                                        <div class="select-filters">
                                            <select name="sort_price" id="sort-price">
                                                <option value="" selected="">Sort by price</option>
                                                <option value="lower">Lowest price</option>
                                                <option value="higher">Highest price</option>
                                            </select>
                                        </div>
                                    </div>
                                    <div class="col-xs-6 col-sm-3 col-md-2">
                                        <!-- filters select -->
                                        <div class="select-filters">
                                            <select name="sort_price" id="sort-rank">
                                                <option value="" selected="">Sort by ranking</option>
                                                <option value="lower">Rank one</option>
                                                <option value="higher">Rank one</option>
                                            </select>
                                        </div>
                                    </div>
                                    
                                    <div class="col-sm-3 col-md-5 hidden-xs text-right">
                                        <a href="#hotels_list" data-toggle="tab" class="filters-btn" role="tab" aria-controls="hotels_list" aria-selected="true"><i class="flaticon-bulleted-list"></i></a>
                                        <a href="#hotels_grid" data-toggle="tab" class="filters-btn" role="tab" aria-controls="hotels_grid" aria-selected="true"><i class="flaticon-squares-gallery-grid-layout-interface-symbol"></i></a>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="col-sm-12">
                        </div>
                        <!-- sideber -->
                        <div class="col-sm-4 col-md-3">
                            <!-- price pips -->
                            <div class="sidber-box cats-price">
                                <div class="cats-title">
                                    Price
                                </div>
                                <div class="price-Pips">
                                    <input type="text" id="range" value="range" name="range" />
                                </div>
                            </div>
                            <!-- star -->
                            <div class="sidber-box cats-star">
                                <div class="cats-title">
                                    Star Category
                                </div>
                                <div class="checkbox-star">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            <span class="star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            <span class="star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            <span class="star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            <span class="star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                            </span>
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            <span class="star">
                                                <i class="fa fa-star"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                                <i class="fa fa-star-o"></i>
                                            </span>
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- Facility -->
                            <div class="sidber-box cats-facility">
                                <div class="cats-title">
                                    Facility
                                </div>
                                <div class="facility">
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Pet allowed
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Fitness center
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Restaurant
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Tour guides
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Groups allowed
                                        </label>
                                    </div>
                                    <div class="checkbox">
                                        <label>
                                            <input type="checkbox" value="">
                                            <span class="cr"><i class="cr-icon glyphicon glyphicon-ok"></i></span>
                                            Parking
                                        </label>
                                    </div>
                                </div>
                            </div>
                            <!-- help center -->
                            <div class="sidber-box help-widget">
                                <i class="flaticon-photographer-with-cap-and-glasses"></i>
                                <h4>Need <span>Help?</span></h4>
                                <a href="#" class="phone">+033-25649580</a>
                                <small>Monday to Friday 9.00am - 7.30pm</small>
                            </div>
                        </div>
                        <div class="col-sm-8 col-md-9">
                            <div class="tab-content" id="myTabContent">
                                <div class="tab-pane fade active in" id="hotels_list" role="tabpanel" aria-labelledby="home-tab">
                                    <div class="row">
                                        <div class="col-sm-12">
                                            <div class="hotel-list-content">
                                                <?php
                                                    foreach ($get_hotel as $key => $row) {
                                                       ?>
                                                        <div class="hotel-item">
                                                            <!-- hotel Image-->
                                                            <div class="hotel-image">
                                                                <a href="#">
                                                                    <div class="img"><img src="<?=base_url('assets/uploads/hotel_image/').$row->image?>"  alt="" class="img-responsive"></div>
                                                                </a>
                                                            </div>
                                                            <!-- hotel body-->
                                                            <div class="hotel-body">
                                                                <div class="ratting">
                                                                    <i class="fa fa-star"></i>
                                                                    <i class="fa fa-star"></i>
                                                                    <i class="fa fa-star"></i>
                                                                    <i class="fa fa-star-half-o"></i>
                                                                    <i class="fa fa-star-o"></i>
                                                                </div>
                                                                <!-- title-->
                                                                <h3><?=$row->hotel_name;?></h3>
                                                                <!-- Text Intro-->
                                                                <p class="addrs"><?=$row->adress;?></p>
                                                                <ul class="facilities">
                                                                    <li>TV</li>
                                                                    <li>AC</li>
                                                                    <li>Frezze</li>
                                                                </ul>
                                                                <p class="client_view"><?=$row->client_name;?></p>
                                                            </div>
                                                            <div class="hotel-right"> 
                                                                <div class="hotel-person">from 

                                                                    <span class="color-blue">&#8377; <?=$row->price?></span> 
                                                                person</div>
                                                                <a class="thm-btn" href="<?=base_url('hotel-detail/').$row->hotel_id;?>">Details</a>
                                                            </div>
                                                        </div>
                                                       <?php 
                                                    }
                                                ?>
                                            </div>
                                            <!-- pagination -->
                                            <div class="pagination-inner">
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="tab-pane fade" id="hotels_grid" role="tabpanel" aria-labelledby="profile-tab">

                                    <div class="row">
                                        <div class="col-sm-12">

                                            <div class="hotel-list-content">

                                                <div class="row grid-margin">

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-1.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-2.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-3.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-4.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-5.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-6.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-7.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-8.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-9.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-10.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-11.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                    <div class="col-md-4 col-sm-6 col-xs-12 grid-item">

                                                        <div class="grid-item-inner">

                                                            <div class="grid-img-thumb">

                                                                <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/hotel-370x370-12.jpg')?>" alt="1" class="img-responsive" /></a>

                                                            </div>

                                                            <div class="grid-content">

                                                                <div class="grid-price text-right">

                                                                    Only <span><sub>$</sub>785</span>

                                                                </div>

                                                                <div class="grid-text">

                                                                    <div class="place-name">Mariott Hotel</div>

                                                                    <div class="travel-times">

                                                                        <h4 class="pull-left">3 days 2 nights </h4>

                                                                        <span class="pull-right">

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                            <i class="fa fa-star"></i>

                                                                        </span>

                                                                    </div>

                                                                </div>

                                                            </div>

                                                        </div>

                                                    </div> <!-- ../grid item -->

                                                </div>

                                            </div>
                                            <!-- pagination -->
                                            <div class="pagination-inner">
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
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
            <!-- Newsletter -->
            <section class="get-offer">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-5">
                            <span>Subscribe to our Newsletter</span>
                            <h2>& Discover the best offers!</h2>
                        </div>
                        <div class="col-sm-7">
                            <div class="input-group">
                                <input type="text" class="form-control" placeholder="Enter Your Email" name="q">
                                <div class="input-group-btn">
                                    <button class="btn btn-default" type="submit"><i class="flaticon-paper-plane"></i> Subscribe</button>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>
        </div>


<script type="text/javascript">
  $('input[name="daterange"]').daterangepicker();

    $(document).ready(function(){
        $('#location').autocomplete({
            source: "<?php echo site_url('user/Home/get_autocomplete');?>",
            select: function (event, ui) {
                $('[name="location"]').val(ui.item.label);
                $('[name="hotelid"]').val(ui.item.id);
                console.log(ui.item);
            }
        });
    });
    $("submit").click(function(){
      $.ajax({
        url: "<?php echo site_url('user/Home/get_autocomplete');?>", 
        success: function(result){
                $("#hotel_list").html(result);
            }
        });
    });
</script>