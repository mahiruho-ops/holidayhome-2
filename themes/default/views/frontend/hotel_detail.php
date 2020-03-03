<?php
// print_r("<pre>");
	// print_r($hotel['room_types']);
?>
<!-- page header -->
<section class="header" style="background-image: url(https://localhost/HolidayHome/assets/uploads/hotel_image/7065120200206140309.jpeg);">
	<div class="container">
		<div class="row">
			<div class="col-md-8 col-md-offset-2">
				<div class="header-content">
					<div class="header-content-inner">
						<h1><?=$hotel['hotel_detail']['hotel_name']?></h1>
						<p>Lorem Ipsum is simply dummy text of the printing and typesetting industry. Lorem Ipsum has been the industry's standard dummy text ever since </p>
                        <div class="ui breadcrumb">
                        	<a href="<?=base_url()?>" class="section">Home</a>
                        	<div class="divider"> / </div>
                        	<div class="active section">Tour details</div>
                        </div>
					</div>
				</div>
			</div>
		</div>
	</div>
</section>
<!-- tour details -->
<section class="tour-details-inner">
	<div class="container">
		<div class="row">
			<div class="col-md-8 col-sm-8">
				<div id="tour-slide" class="owl-carousel owl-theme">
                    <?php
                    	foreach ($hotel['hotel_images'] as $hotel_image_key => $hotel_image_value) {
                    ?>
                    	<div class="item">
                    		<img src="<?=base_url('assets/uploads/hotel_image/'.$hotel_image_value['image'])?>" class="img-responsive" alt="">
                    	</div>
                    <?php
                    	}
                    ?>
                </div>
                <h3>Overview</h3>
                <p><?=$hotel['hotel_detail']['description']?>
                </p>
                <div class="row">
                    <div class="col-md-12 col-sm-12">
                        <ul class="list-ok">
                        	<!-- <li>Coffee machine</li> -->
                            <?php
                            // foreach ($variable as $key => $value) {
                                ?>
                                    <!-- <li>Coffee machine</li> -->
                                <?php
                            // }
                            
                            ?>
                        </ul>
                    </div>
                </div>
                <div class="separator"></div>
                <div class="tour_view_map">
                    <div class="row">
                        <div class="col-sm-12">
                            <h3>Room's</h3>
                        </div>
                        <?php
                        	foreach ($hotel['room_types'] as $room_types_key => $room_types_value) {
                        		// print_r("hello");
                        ?>
                        <div class="col-sm-12">
                        	<div class="hotel-list-content">
	                        	<div class="hotel-item">
	                        		<div class="hotel-image">
                                        <div class="img">
                                            <img class="img-thumbnail" src="https://dummyimage.com/100/ede4ed/fff.png">
                                        </div>
                                    </div>
	                        		<div class="hotel-body">
	                        			<div class="ratting">
	                        				<h5>Room Type Name</h5>
	                        			</div>
	                        			<div class="separator" style="margin: 5px auto !important;"></div>
                        				<p style="margin-bottom: 5px !important;color: #000000;"><strong>Room Facilities : </strong>A.C, T.V, Fan</p>
                        				<p style="margin-bottom: 5px !important;color: #000000;"><strong>Accommodates : </strong>2 Adult, 2 Child</p>
                        				<div class="form-group">
                        					<label>No. of Room : </label>
                        					<input type="number" name="" class="form-control input-sm" min="0" max="">
                        				</div>
                        			</div>
                        			<div class="hotel-right"> 
                                        <div class="hotel-person">from 

                                            <span class="color-blue">&#8377; <?=$hotels_value['min_price']?></span> 
                                        person</div>
                                        <button class="thm-btn">Details</button>
                                    </div>
	                        	</div>
	                        </div>
                        </div>
                        <?php
                        	}
                        ?>
                        <div class="col-sm-12">
                        	<div class="hotel-list-content">
                        		<div class="hotel-item">
                        			<div class="hotel-body">
                        				
                        			</div>
                        		</div>
                        	</div>
                        </div>
                        <!-- <div class="col-sm-6">
                            <iframe src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3681.735740226741!2d88.3742239144356!3d22.663639335335578!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x39f89c4c6d10077f%3A0xf3c88867c57e2f5a!2sKamarhati%20Municipality!5e0!3m2!1sen!2sin!4v1580467803627!5m2!1sen!2sin" width="100%" height="450" frameborder="0" style="border:0;" allowfullscreen="">
                            	
                            </iframe>
                        </div> -->
                        <!-- <div class="col-sm-6">
                            <div class="box_map">
                                <i class="flaticon-car"></i>
                                <h4>By Train/tube</h4>
                                <p>Per cu esse assentior delicatissimi, qui adipiscing dissentiunt mediocritatem in, dicat voluptaria no eam. No est alia eloquentiam. Has rebum vulputate adversarium no. Pro cibo delenit scripserit id.</p>
                            </div>
                            <div class="box_map">
                                <i class="flaticon-ship"></i>
                                <h4>By bus</h4>
                                <p>Per cu esse assentior delicatissimi, qui adipiscing dissentiunt mediocritatem in, dicat voluptaria no eam. No est alia eloquentiam. Has rebum vulputate adversarium no.</p>
                            </div>
                            <div class="box_map">
                                <i class="flaticon-car"></i>
                                <h4>By Taxi/cabs</h4>
                                <p>Per cu esse assentior delicatissimi, qui adipiscing dissentiunt mediocritatem in, dicat voluptaria no eam. No est alia eloquentiam. Has rebum vulputate adversarium no.</p>
                            </div>
                        </div> -->
                    </div>
                </div>
			</div>
			<div class="col-sm-4">
                <div class="sidber-box booking_price">
                    <div class="price">
                        <strong>$39</strong><small>per person</small>
                    </div>
                    <ul class="list-ok">
                        <li>Lorem ipsum dolor sit amet,</li>
                        <li>There are many variations</li>
                        <li>In pellentesque arcu at diam</li>
                        <li>Quisque nec ex quis </li>
                    </ul>
                    <div class="offer">*Free for childs under 8 years old</div>
                </div>
                <!-- booking -->
                <div class="sidber-box tags-widget">
                    <div class="cats-title">Booking</div>
                    <div class="booking-form tour_booking">
                        <form>
                            <div class="row">
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Check in</label>
                                        <div class="icon-addon">
                                            <input type="text" placeholder="Date" class="form-control" id="datepicker1">
                                            <label class="glyphicon fa fa-calendar" title="email"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <div class="form-group">
                                        <label>Check out</label>
                                        <div class="icon-addon">
                                            <input type="text" placeholder="Check out" class="form-control" id="datepicker2">
                                            <label class="glyphicon fa fa-calendar" title="email"></label>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-sm-6">
                                    <label>Adults</label>
                                    <div class="input-group number-spinner">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="dwn"><span class="glyphicon glyphicon-minus"></span></a>
                                        </span>
                                        <input type="text" class="form-control text-center" value="1">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="up"><span class="glyphicon glyphicon-plus"></span></a>
                                        </span>
                                    </div>
                                </div>
                                <div class=" col-sm-6">
                                    <label>Children</label>
                                    <div class="input-group number-spinner">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="dwn"><span class="glyphicon glyphicon-minus"></span></a>
                                        </span>
                                        <input type="text" class="form-control text-center" value="1">
                                        <span class="input-group-btn">
                                            <a class="btn btn-pm" data-dir="up"><span class="glyphicon glyphicon-plus"></span></a>
                                        </span>
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Name</label>
                                        <input type="text" class="form-control" id="name" name="name" placeholder="Enter your Name">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Email</label>
                                        <input type="text" class="form-control" id="email" name="email" placeholder="Enter Your Email">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Phone</label>
                                        <input type="text" class="form-control" id="phone" name="phone" placeholder="Phone Number">
                                    </div>
                                </div>
                                <div class="col-sm-12">
                                    <div class="form-group">
                                        <label>Human verification</label>
                                        <input type="text" class="form-control" id="verify_booking" name="verify_booking" placeholder="Are you human? 3 + 1 =">
                                    </div>
                                </div>
                            </div>
                            <a href="" class="thm-btn btn-block" data-toggle="modal" data-target="#myModal">Book now</a>
                        </form>
                    </div>
                </div>
                <!-- help center -->
                <div class="sidber-box help-widget">
                    <i class="flaticon-photographer-with-cap-and-glasses"></i>
                    <h4>Need <span>Help?</span></h4>
                    <a href="#" class="phone">+001620214460</a>
                    <small>Monday to Friday 9.00am - 7.30pm</small>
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