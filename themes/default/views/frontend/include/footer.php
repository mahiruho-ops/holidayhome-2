    </div>
    <div id="contactModal" class="modal fade" role="dialog">
        <div class="modal-dialog">

            <!-- Modal content-->
            <div class="modal-content">
            <div class="modal-header">
                <button type="button" class="close" data-dismiss="modal">&times;</button>
                <h4 class="modal-title">Contact information</h4>
            </div>
            <div class="modal-body">
                
                <?php
                    foreach($contacts as $contact)
                    {
                    ?>
                    <div class="panel panel-primary">
                        <div class="panel-heading">
                            <h4 class="panel-title"><?=$contact->addressName?></h4>
                        </div>
                        <div class="panel-body para-withot-margin">
                            <address>
                                <p><?=$contact->addressLine1?></p>
                                <?php
                                    if(isset($contact->addressLine2) && !empty($contact->addressLine2))
                                    {
                                    ?>
                                    <p><?=$contact->addressLine2?></p>
                                    <?php
                                    }
                                ?>
                                <p><?=$contact->city . " - " . $contact->pin . ", " . $contact->state?></p>
                                <?php
                                    if(isset($contact->contact) && !empty($contact->contact))
                                    {
                                    ?>
                                    <p>Contact : <a href="tel:<?=$contact->contact?>"><?=$contact->contact?></a></p>
                                    <?php
                                    }
                                ?>
                                <?php
                                    if(isset($contact->email) && !empty($contact->email))
                                    {
                                    ?>
                                    <p>Email : <a href="mailto:<?=$contact->email?>"><?=$contact->email?></a></p>
                                    <?php
                                    }
                                ?>

                            </address>
                        </div>
                    </div>
                    <?php
                    }
                ?>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
            </div>

        </div>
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
                    
                </div>
            </div>
            <div class="sub-footer">
                <div class="container">
                    <div class="row">
                        <div class="col-sm-5">
                            <!-- <p>Copyright KAMARHATI MUNICIPAL EMPLOYEE'S WELFARE SOCITY © <?=date("Y")?>. All rights reserved</p> -->
                        </div>
                        <div class="col-sm-7">
                            <p class="text-right">
                                Design, developed &amp; maintained by <a href="https:\\mahiruho.com">Mahiruho</a>
                            </p>
                            <!-- <div class="footer-menu">
                                <ul>
                                    <li><a href="#">Home</a></li>
                                    <li><a href="#">About</a></li>
                                    <li><a href="<?=base_url('contact')?>">Contact</a></li>
                                    
                                </ul>
                            </div> -->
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
   
