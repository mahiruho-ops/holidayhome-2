
<!-- <div class="slider-wrapper">
    <div class="responisve-container">
        <div class="slider">
            <div class="fs_loader"></div>
            <div class="slide">
                <p class="uc" data-position="150,360" data-in="top" data-step="1" data-out="top" data-ease-in="easeOutBounce">Welcome to </p>
                <p class="slider-titele" data-position="210,200" data-in="left"  data-step="2" data-delay="100">KMC Holiday Home</p>
                
            </div>
            <div class="slide">
                <p class="uc" data-position="150,360" data-in="top" data-step="1" data-out="top">Welcome to </p>
                <p class="slider-titele" data-position="210,200" data-in="bottom"  data-step="2" data-delay="100">KMC Holiday Home</p>
                <p class="slider-text" data-position="270,100" data-in="bottom" data-out="right" data-step="2" data-delay="1000">
                    Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been<br>
                    the industry's standard dummy text ever since the 1500s, when an unknown printer took  
                </p>
                <a href="#" class="thm-btn" data-position="370,435" data-in="bottom" data-out="right" data-step="2" data-delay="1500">Read More</a>
            </div>
        </div>
    </div>
</div> -->


<section class="header header-bg-1 hidden-sm hidden-xs">
                <div class="container">
                    <div class="row">
                        <div class="col-md-8 col-md-offset-2">
                            <div class="header-content">
                                <div class="header-content-inner">
                                    <h1>Holiday Homes</h1>
                                    <p>Find hotels and home at best prices</p>
                                    
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </section>


   <div class="container boking-inner">
    <div class="row">
        <div class="col-sm-12">
            <div id="search-panel" class="panel">
                <div class="panel-heading">
                    <!-- <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab2default" data-toggle="tab"> <i class="flaticon-cabin"></i>Search Hotel</a></li>
                        
                    </ul> -->

                </div>
                <div class="panel-body">
                     <?php echo form_open('hotel', 'id="action-form" data-toggle = "validator" method="GET"'); 
                                $arr = array(
                                    "city"=>set_value_get("city",get_cookie("city")),
                                    "state"=>set_value_get("state",get_cookie("state")),
                                    "hotel_id"=>set_value_get("hotel_id",empty(get_cookie("hotel_id"))?"":get_cookie("hotel_id"))
                                );
                                // var_dump($arr);die();
                                echo form_hidden($arr);
                                echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>set_value_get("checkin",get_cookie("checkin")),"type"=>"hidden"));
                                echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>set_value_get("checkout",get_cookie("checkout")),"type"=>"hidden"));
                            ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-9">
                                        <div class="row panel-margin">
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Search </label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control locationAutoComplete" autofocus onclick="$(this).select();" placeholder="Search by location, or hotel" name="searchString" value="<?=set_value_get("searchString",get_cookie("searchString"))?>"/>
                                                    <label class="glyphicon fa fa-search"  title="email"></label>
                                                </div>
                                            </div>
                                            
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Arrival</label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control daterange" name="daterange" value="<?=set_value_get("daterange",get_cookie('mcs_daterange'))?>" autocomplete="off" data-disable-touch-keyboard/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-3">
                                        <button type="submit" value="submit" name="submit" role="button" class="thm-btn">Search &amp; book</button>
                                    </div>
                                </div>
                            <?= form_close() ?>
                    <!-- <div class="tab-content">
                    
                        <div class="tab-pane fade in active" id="tab2default">
                           
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>

<!-- booking -->
<!-- service -->
<!-- <section class="service-inner">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="title">
                    <h2>Our Service</h2>
                    <p>This is Amazing Travel Agency !</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="col-sm-3 inner-box">
                    <article>
                        <div class="icon"><span class="flaticon-placeholder"></span></div>
                        <div class="content-text">
                            <h5>Diverse Destination</h5>
                            <p>Lorem Ipsum is simply dummy text of the printing.</p>
                        </div>
                    </article>
                </div>
                <div class="col-sm-3 inner-box">
                    <article>
                        <div class="icon"><span class="flaticon-map"></span></div>
                        <div class="content-text">
                            <h5>Fast Booking</h5>
                            <p>Lorem Ipsum is simply dummy text of the printing.</p>
                        </div>
                    </article>
                </div>
                <div class="col-sm-3 inner-box">
                    <article>
                        <div class="icon"><span class="flaticon-lemonade"></span></div>
                        <div class="content-text">
                            <h5>Drinks Included</h5>
                            <p>Lorem Ipsum is simply dummy text of the printing.</p>
                        </div>
                    </article>
                </div>
                <div class="col-sm-3 inner-box">
                    <article>
                        <div class="icon"><span class="flaticon-party"></span></div>
                        <div class="content-text">
                            <h5>After Partys</h5>
                            <p>Lorem Ipsum is simply dummy text of the printing.</p>
                        </div>
                    </article>
                </div>
            </div>
        </div>
    </div>
</section>    -->

<!-- destination -->
<section class="destination">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="title">
                    <h2>Popular Destination</h2>
                    <p>This is Amazing Travel Agency !</p>
                </div>
            </div>
        </div>
        <div class="row thm-margin">
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/udaipur-beach.jpg')?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Digha</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=654&state=36&searchString=Digha')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Udaipur Beach</h5>
                        <h4>Digha</h4>
                    </div>
                    <div class="dest-icon">
                        <!-- <i class="flaticon-earth-globe" data-toggle="tooltip" data-placement="top" title="15 Tours"></i> -->
                        <!-- <i class="flaticon-ship" data-toggle="tooltip" data-placement="top" title="9 Criuses"></i> -->
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/darjeeling-rain-clouds-sunset.jpg')?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Darjeeling</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=637&state=36&searchString=Darjeeling')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Rain Clouds Sunset</h5>
                        <h4>Darjeeling</h4>
                    </div>
                    <div class="dest-icon">
                        <!-- <i class="flaticon-earth-globe" data-toggle="tooltip" data-placement="top" title="15 Tours"></i>
                        <i class="flaticon-ship" data-toggle="tooltip" data-placement="top" title="9 Criuses"></i> -->
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/JALDAPARA-WILDLIFE-SANCTUARY.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Jaldapara</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=651&state=36&searchString=Jaldapara')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Wildlife Sanctuary</h5>
                        <h4>Jaldapara</h4>
                    </div>
                    <div class="dest-icon">
                        
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/SILIGURI.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Siliguri</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=653&state=36&searchString=Siliguri')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Gateway of North East India</h5>
                        <h4>Siliguri</h4>
                    </div>
                    <div class="dest-icon">
                        
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/Sundarban.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Sundarban</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=655&state=36&searchString=Sundarbans')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Home of the Bengal Tigers</h5>
                        <h4>Sundarban</h4>
                    </div>
                    <div class="dest-icon">
                       
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/DOOARS.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Dooars</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=652&state=36&searchString=Dooars')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Gateway to Bhutan</h5>
                        <h4>Dooars</h4>
                    </div>
                    <div class="dest-icon">
                        
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 hidden-sm thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/KURSEONG.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Kurseong</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=657&state=36&searchString=Kurseong')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Land of White Orchids</h5>
                        <h4>Kurseong</h4>
                    </div>
                    <div class="dest-icon">
                        
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
            <div class="col-md-3 col-sm-4 hidden-sm thm-padding">
                <div class="destination-grid">
                    <a href="#"><img src="<?=base_url('themes/default/assets/frontend/images/DURGAPUR.jpg');?>" class="img-responsive" alt=""></a>
                    <div class="mask">
                        <h2>Durgapur</h2>
                        <p>It is a long established fact that a reader will be distracted by the readable content</p>
                        <a href="<?=base_url('hotel?city=658&state=36&searchString=Durgapur')?>" class="thm-btn">Hotels</a>
                    </div>
                    <div class="dest-name">
                        <h5>Steel Capital of East India</h5>
                        <h4>Durgapur</h4>
                    </div>
                    <div class="dest-icon">
                       
                        <!-- <i class="flaticon-transport" data-toggle="tooltip" data-placement="top" title="31 Flights"></i> -->
                        <i class="flaticon-front" data-toggle="tooltip" data-placement="top" title="83 Hotels"></i>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>
            
<!-- Testimonial section -->
<div class="reference home-ref">
    <div class="container">
        <div class="row">
            <div class="col-md-6 col-md-offset-3">
                <div class="title">
                    <h2>References</h2>
                    <p>Lorem Ipsum is simply dummy text of the printing and typesetting industry</p>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="testimonials">
                <div class="carousel" data-ride="carousel" id="quote-carousel">
                    <div class="carousel-inner">
                        <!-- Quote 1 -->  
                        <div class="item col-sm-10 col-sm-offset-1">
                            <blockquote>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium
                                aliquam architecto beatae dolorem, enim error eveniet harum iste molestias
                                neque nisi placeat possimus quaerat quam repudiandae sint soluta unde vero.
                                <span class="author">- Andrew Adams, Google Inc</span>
                            </blockquote>
                        </div>
                        <!-- Quote 2 -->  
                        <div class="item col-sm-10 col-sm-offset-1">
                            <blockquote>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium
                                aliquam architecto beatae doloremaliquam architecto beatae dolorem, enim error
                                eveniet harum iste molestias neque nisi placeat.
                                <span class="author">- Jhon Smith, Facebook Inc</span>
                            </blockquote>
                        </div>
                        <!-- Quote 3 -->
                        <div class="item col-sm-10 col-sm-offset-1 active">
                            <blockquote>
                                Lorem ipsum dolor sit amet, consectetur adipisicing elit. Accusantium
                                aliquam architecto beatae dolorem, enim error eveniet harum iste molestias
                                neque nisi placeat possimus quaerat quam repudiandae sint.
                                <span class="author">- Bob Smith, Fitbit</span>
                            </blockquote>
                        </div>
                    </div>
                    <!-- Bottom Carousel Indicators -->
                    <ol class="carousel-indicators">
                        <li data-target="#quote-carousel" data-slide-to="0" class=""><img class="img-responsive " src="<?=base_url('themes/default/assets/frontend/images/avtar-1.jpg');?>" alt=""></li>
                        <li data-target="#quote-carousel" data-slide-to="1" class=""><img class="img-responsive" src="<?=base_url('themes/default/assets/frontend/images/avtar-2.jpg');?>" alt=""></li>
                        <li data-target="#quote-carousel" data-slide-to="2" class="active"><img class="img-responsive" src="<?=base_url('themes/default/assets/frontend/images/avtar-3.jpg');?>" alt=""></li>
                    </ol>
                </div>
            </div>
        </div>
    </div>
</div>
           
<!-- Counter -->
<section class="counter-inner">
    <div class="container">
        <div class="row">
            <div class="col-sm-4">
                <div class="count-content">
                    <div class="count-icon">
                        <i class="flaticon-earth-globe"></i>
                    </div>
                    <div class="count">
                        <h1 class="count-number">348</h1>
                        <div class="count-text">Destinations</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="count-content">
                    <div class="count-icon">
                        <i class="flaticon-cabin"></i>
                    </div>
                    <div class="count">
                        <h1 class="count-number">89</h1>
                        <div class="count-text">Hotels</div>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="count-content">
                    <div class="count-icon">
                        <i class="flaticon-photographer-with-cap-and-glasses"></i>
                    </div>
                    <div class="count">
                        <h1 class="count-number">987</h1>
                        <div class="count-text">Tourists</div>
                    </div>
                </div>
            </div>
            
        </div>
    </div>
</section>

<!-- Newsletter -->
<!-- <section class="get-offer">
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
</section> -->
</div>
