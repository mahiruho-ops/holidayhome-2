    </div>
    <!-- page-content -->
        <!-- Footer Section -->
        <?php
        if($v==null || $v !='search')
        {
        ?>
        <footer>
            <div class="container">
                <div class="row">
                    <!-- Address -->
                    <div class="col-sm-4 col-md-3">
                        <div class="footer-box address-inner">
                            <p>OFFICE OF THE MUNICIPAL COUNCILLORS, KAMARHATI </p>
                            <div class="address">
                                <i class="flaticon-placeholder"></i>
                                <p>1, M.M. Feeder Road, P.O. Belgharia<br>
                                     24-Parganas (North). Kolkata-700056, West-Bengal, India</p>
                            </div>
                            <div class="address">
                                <i class="flaticon-customer-service"></i>
                                <p> 033-25649580, 033-2544-3900</p>
                            </div>
                            <div class="address">
                                <i class="flaticon-mail"></i>
                                <p> <a href="mailto:kamarhati_municipality@rediffmail.com" class="__cf_email__">kamarhati_municipality@rediffmail.com</a></p>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-8 col-md-6">
                        <div class="row">
                            <div class="col-sm-offset-2 col-sm-4">
                                <div class="footer-box">
                                    <h4 class="footer-title">Information</h4>
                                    <ul class="categoty">
                                        
                                        <li><a href="#">About us</a></li>
                                        <li><a href="#">Online Enquiry</a></li>
                                        <li><a href="<?=base_url('contact')?>">Contact us</a></li>
                                        <li><a href="#">Terms and Conditions</a></li>
                                        <li><a href="#">Privacy &amp; Cookies Policy</a></li>
                                        
                                    </ul>
                                </div>
                            </div>
                            
                            <div class="col-sm-4">
                                <div class="footer-box">
                                    <h4 class="footer-title">Destinations</h4>
                                    <ul class="categoty">
                                        <li><a href="<?=base_url('hotel?city=641&state=36&searchString=kolkata')?>">Kolkata</a></li>
                                        <li><a href="<?=base_url('hotel?city=637&state=36&searchString=Darjeeling')?>">Darjeeling</a></li>
                                        <li><a href="<?=base_url('hotel?city=651&state=36&searchString=Jaldapara')?>">Jaldapara</a></li>
                                        <li><a href="<?=base_url('hotel?city=652&state=36&searchString=Dooars')?>">Dooars</a></li>
                                        <li><a href="<?=base_url('hotel?city=653&state=36&searchString=Siliguri')?>">Siliguri</a></li>
                                        <li><a href="<?=base_url('hotel?city=654&state=36&searchString=Digha')?>">Digha</a></li>
                                        <li><a href="<?=base_url('hotel?city=655&state=36&searchString=Sundarbans')?>">Sundarbans</a></li>
                                        <li><a href="<?=base_url('hotel?city=643&state=36&searchString=Murshidabad')?>">Murshidabad</a></li>
                                        <li><a href="<?=base_url('hotel?city=656&state=36&searchString=Raichak')?>">Raichak</a></li>
                                    </ul>
                                </div>
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-md-3 col-sm-6 hidden-sm">
                        <div class="footer-box">
                            <h4 class="footer-title">Flickr Gallery</h4>
                            <ul class="gallery-list">
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-1.jpg" alt=""></a></li>
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-2.jpg" alt=""></a></li>
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-3.jpg" alt=""></a></li>
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-4.jpg" alt=""></a></li>
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-5.jpg" alt=""></a></li>
                                <li> <a href="#"><img src="https://demo.mretailstore.com/holidayhome/themes/default/assets/frontend/images/flickr-6.jpg" alt=""></a></li>
                            </ul>
                        </div>
                    </div> -->
                </div>
            </div>
            <div class="sub-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-5">
                            <p>Copyright Kamarhati Municipality © 2020. All rights reserved</p>
                        </div>
                        <div class="col-sm-7">
                            <div class="footer-menu">
                                <ul>
                                    <li><a href="#">Home</a></li>
                                    <li><a href="#">About</a></li>
                                    <li><a href="<?=base_url('contact')?>">Contact</a></li>
                                   <!--  <li><a href="#">Blog</a></li> -->
                                    
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </footer>
        <?php
        }
        ?>
        
        
  </body>
        <script type="text/javascript">
            var site = {base_url:"<?=base_url()?>"};
        </script>
       
        <!-- jquery ui js -->
        <script src="<?=base_url('themes/default/assets/frontend/js/jquery-ui.min.js')?>" type="text/javascript"></script>
        <!-- bootstrap js -->
        <script src="<?=base_url('themes/default/assets/frontend/js/bootstrap.min.js')?>" type="text/javascript"></script>
        <!-- fraction slider js -->
        <script src="<?=base_url('themes/default/assets/frontend/js/jquery.fractionslider.js')?>" type="text/javascript"></script>
        <!-- owl carousel js --> 
        <script src="<?=base_url('themes/default/assets/frontend/owl-carousel/owl.carousel.min.js')?>" type="text/javascript"></script>
        <!-- counter -->
        <script src="<?=base_url('themes/default/assets/frontend/js/jquery.counterup.min.js')?>" type="text/javascript"></script>
        <script src="<?=base_url('themes/default/assets/waypoint/jquery.waypoints.min.js')?>" type="text/javascript"></script>
        <script src="<?=base_url('themes/default/assets/waypoint/shortcuts/inview.min.js')?>" type="text/javascript"></script>
        <!-- filter portfolio -->
        <script src="<?=base_url('themes/default/assets/frontend/js/jquery.shuffle.min.js')?>" type="text/javascript"></script>
        <script src="<?=base_url('themes/default/assets/frontend/js/portfolio.js')?>" type="text/javascript"></script>
        <!-- magnific popup -->
        <script src="<?=base_url('themes/default/assets/frontend/js/jquery.magnific-popup.min.js')?>" type="text/javascript"></script>
        <!-- range slider -->
        <script src="<?=base_url('themes/default/assets/frontend/js/ion.rangeSlider.min.js')?>" type="text/javascript"></script>
        <!-- <script src="<?=base_url('themes/default/assets/frontend/js/jquery.easing.min.js')?>" type="text/javascript"></script> -->
        <!-- custom -->
        <script src="<?=base_url('themes/default/assets/frontend/js/custom.js')?>" type="text/javascript"></script>
        <script type="text/javascript">
            $(document).ready(function() {
                if (Modernizr.touch) {
                    // Disable keyboard by adding readonly attribute to field
                    $('[data-disable-touch-keyboard]').attr('readonly', 'readonly');
                }

                <?php
                    if($v =='booking_hotel'){
                ?>

                $('.tour-details-inner').waypoint({
                  handler: function(direction) {
                    //console.log(this)
                    if(direction == "down")
                    {

                        $('#booking-box').addClass("fixed-booking-box");
                    }
                  },
                  offset: 70 
                });
                

                var inview = new Waypoint.Inview({
                  element: $('footer')[0],
                  enter: function(direction) {
                    console.log('Enter triggered with direction ' + direction)
                    //$('#booking-box').addClass("fixed-booking-box");
                    $('#booking-box').removeClass("fixed-booking-box").addClass("absolute-booking-box");
                  },
                 
                  exited: function(direction) {
                    console.log('Exited triggered with direction ' + direction)
                    $('#booking-box').removeClass("absolute-booking-box").addClass("fixed-booking-box");
                  }
                });

                new Waypoint.Inview({
                  element: $('#tour-slide')[0],
                  enter: function(direction) {
                    //console.log('Enter triggered with direction ' + direction)
                    $('#booking-box').removeClass("fixed-booking-box absolute-booking-box");
                  },
                  
                })
                <?php
                    }
                ?>
            });
        </script>
</html>
   
