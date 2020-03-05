<!DOCTYPE php>

<php lang="en">


<head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Hotel Booking</title>

        <!-- Favicons -->

        <link rel="shortcut icon" href="<?=base_url('themes/default/assets/frontend/images/favicon.png')?>" type="image/x-icon">

        <link rel="apple-touch-icon" type="image/x-icon" href="<?=base_url('assets/images/apple-touch-icon-57x57-precomposed.png')?>">

        <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72" href="<?=base_url('assets/images/apple-touch-icon-72x72-precomposed.png')?>">

        <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114" href="<?=base_url('assets/images/apple-touch-icon-114x114-precomposed.png')?>">
        
    <link rel="stylesheet" type="text/css" href="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.css" />

        <!-- Base Css -->

        <link href="<?=base_url('themes/default/assets/frontend/css/base.css')?>" rel="stylesheet" type="text/css"/>
         <!-- <link href="<?=base_url('themes/default/assets/frontend/css/jquery-ui.css')?>" 
            rel="stylesheet" type="text/css"/> -->
              <script src="<?=base_url('themes/default/assets/frontend/js/jquery-3.3.1.js')?>" type="text/javascript"></script>

    <script type="text/javascript" src="https://cdn.jsdelivr.net/jquery/latest/jquery.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/momentjs/latest/moment.min.js"></script>
    <script type="text/javascript" src="https://cdn.jsdelivr.net/npm/daterangepicker/daterangepicker.min.js"></script>
    <script src="<?=base_url('themes/default/assets/js/toastr.min.js')?>" type="text/javascript"></script>
<!-- <script type="text/javascript" src="<?= $assets ?>js/toastr.min.js"></script>   -->
<!-- <link href="<?= $assets ?>styles/toastr.min.css" rel="stylesheet"/> -->

    </head>

    <body>
<?php 
$url = $_SERVER['REQUEST_URI'];
$pageName = explode('/', $url)[2];
//die($pageName);
?>
        <!-- page loader -->

        <!-- <div class="se-pre-con"></div> -->

        <div id="page-content">

            <!-- navber -->

            <nav id="mainNav" class="navbar navbar-fixed-top">

                <!--Brand and toggle get grouped for better mobile display--> 
                <div class="navbar-header">

                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse" data-target="#bs-example-navbar-collapse-1">

                        <span class="sr-only">Toggle navigation</span><i class="fa fa-bars"></i>

                    </button>

                    <a class="navbar-brand" href="<?=base_url('')?>">

                        <img src="<?=base_url('themes/default/assets/frontend/images/logo.png')?>" class="img-resposive" alt="">

                    </a>

                </div>


                <!--Collect the nav links, forms, and other content for toggling--> 

                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

                    <ul class="nav navbar-nav">

                        <!-- <li class="<?=($pageName=='index.php'?'active':'')?>"><a href="<?=base_url('user/home/index')?>">Home</a></li> -->
                        <li class="<?=($pageName=='index.php'?'active':'')?>"><a href="<?=base_url('')?>">Home</a></li>

                        <!-- <li class="dropdown">

                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button" aria-haspopup="true">Pages <span class="caret"></span></a>

                            <ul class="dropdown-menu">

                                <li><a href="index.php">Home</a></li>

                                <li><a href="about.php">About</a></li>

                                <li><a href="tours.php">Tours</a></li>

                                <li><a href="tour_details.php">Tours Details</a></li>

                                <li><a href="destination.php">Destination</a></li>

                                <li><a href="destination_details.php">Destination Details</a></li>

                                <li class="dropdown-submenu">

                                    <a href="blog-grid-1.php" tabindex="-1" class="dropdown-toggle" data-toggle="dropdown">Blog</a>

                                    <ul class="dropdown-menu">

                                        <li><a href="blog-grid-1.php">Blog Grid One</a></li>

                                        <li><a href="blog-grid-2.php">Blog Grid Two</a></li>

                                    </ul>

                                </li>

                                <li class="dropdown-submenu">

                                    <a href="#" tabindex="-1" class="dropdown-toggle" data-toggle="dropdown">Hotels</a>

                                    <ul class="dropdown-menu">

                                        <li><a href="hotels-grid.php">Hotels Grid</a></li>

                                        <li><a href="hotels-list.php">Hotels List</a></li>

                                    </ul>

                                </li>

                                <li><a href="hotels-details.php">Hotels Details</a></li>

                                <li><a href="gallery.php">Gallery</a></li>

                                <li><a href="contact.php">Contact</a></li>

                            </ul>

                        </li> -->

                        <!-- <li><a href="tour_details.php">Tours</a></li> -->

                        <li class="<?=($pageName=='destination.php'?'active':'')?>"><a href="<?=base_url('destination')?>">Destinations</a></li>

                        <li class="<?=($pageName=='hotels-list.php'?'active':'')?>"><a href="<?=base_url('hotel')?>">Holiday Homes</a></li>

                        <!-- <li><a href="blog-grid-1.php">Blog</a></li> -->

                        <li class="<?=($pageName=='about.php'?'active':'')?>"><a href="<?=base_url('about')?>">About Us</a></li>

                        <li class="<?=($pageName=='contact.php'?'active':'')?>"><a href="<?=base_url('contact')?>">Contact Us</a></li>

                    </ul>
                    <?php
                        if (!$this->loggedIn) {
                            ?>
                    <ul class="nav navbar-nav navbar-right hidden-sm">

                        <li><a class="nav-btn" href="<?=base_url('login'); ?>"><div class="thm-btn">Login / Signup</div></a></li>

                    </ul>
                    <?php
                        }
                        else{
                    ?>
                        <ul class="nav navbar-nav navbar-right hidden-sm">

                        <li><a class="" href="<?= site_url('admin/logout');  ?>">Logout</a></li>
                        <li><a class="" href="<?= site_url('mybooking/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')))?>">My Booking</a></li>
                        <li><a class="" href="<?= site_url('myprofile/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')));?>">My Profile</a></li>
                        <li><a class="" href="<?= site_url('changePassword/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')));?>">Change Password</a></li>

                        </ul>
                    <?php
                        }
                    ?>

                </div> <!-- /.navbar-collapse --> 
                <!-- <div class="container">


                </div>  -->
                <!-- /.container --> 

            </nav> 

            <!-- /.nav end -->