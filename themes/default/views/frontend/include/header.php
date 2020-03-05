<!DOCTYPE php>

<php lang="en">


    <head>

        <meta charset="utf-8">

        <meta http-equiv="X-UA-Compatible" content="IE=edge">

        <meta name="viewport" content="width=device-width, initial-scale=1">

        <title>Hotel Booking</title>

        <!-- Favicons -->

        <link rel="shortcut icon" href="<?=base_url('themes/default/assets/frontend/images/favicon.png')?>"
            type="image/x-icon">

        <link rel="apple-touch-icon" type="image/x-icon"
            href="<?=base_url('assets/images/apple-touch-icon-57x57-precomposed.png')?>">

        <link rel="apple-touch-icon" type="image/x-icon" sizes="72x72"
            href="<?=base_url('assets/images/apple-touch-icon-72x72-precomposed.png')?>">

        <link rel="apple-touch-icon" type="image/x-icon" sizes="114x114"
            href="<?=base_url('assets/images/apple-touch-icon-114x114-precomposed.png')?>">

        <!-- Base Css -->
    <link href="<?=base_url('themes/default/assets/frontend/css/base.css')?>" rel="stylesheet" type="text/css" />
    
    <script src="<?=base_url('themes/default/assets/js/jquery-2.0.3.min.js')?>" type="text/javascript">
        </script>
        <script src="<?=base_url('themes/default/assets/js/moment.min.js')?>" type="text/javascript"></script>
        <script src="<?=base_url('themes/default/assets/js/daterangepicker.min.js')?>" type="text/javascript">
        </script>
        <script src="<?=base_url('themes/default/assets/js/toastr.min.js')?>" type="text/javascript"></script>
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
                <div class="container">
                <!--Brand and toggle get grouped for better mobile display-->
                <div class="navbar-header">

                    <button type="button" class="navbar-toggle collapsed" data-toggle="collapse"
                        data-target="#bs-example-navbar-collapse-1">

                        <span class="sr-only">Toggle navigation</span><i class="fa fa-bars"></i>

                    </button>

                    <a class="navbar-brand" href="<?=base_url('')?>">

                        <img src="<?=base_url('themes/default/assets/frontend/images/logo.png')?>" class="img-resposive"
                            alt="">

                    </a>

                </div>


                <!--Collect the nav links, forms, and other content for toggling-->

                <div class="collapse navbar-collapse" id="bs-example-navbar-collapse-1">

                    <ul class="nav navbar-nav">

                        <li class="<?=($pageName=='index.php'?'active':'')?>"><a href="<?=base_url('')?>">Home</a></li>

                       

                        <li class="<?=($pageName=='destination.php'?'active':'')?>"><a
                                href="<?=base_url('destination')?>">Destinations</a></li>

                        <li class="<?=($pageName=='hotels-list.php'?'active':'')?>"><a
                                href="<?=base_url('hotel')?>">Holiday Homes</a></li>

                      

                        <li class="<?=($pageName=='about.php'?'active':'')?>"><a href="<?=base_url('about')?>">About
                                Us</a></li>

                        <li class="<?=($pageName=='contact.php'?'active':'')?>"><a
                                href="<?=base_url('contact')?>">Contact Us</a></li>

                    </ul>
                    <?php
                        if (!$this->loggedIn) {
                            ?>
                    <ul class="nav navbar-nav navbar-right hidden-sm">

                        <li><a class="nav-btn" href="<?=base_url('login'); ?>">
                                <div class="thm-btn">Login / Signup</div>
                            </a></li>

                    </ul>
                    <?php
                        }
                        else{
                    ?>

                    <ul class="nav navbar-nav navbar-right hidden-sm">
                        <li class="dropdown">

                            <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                aria-haspopup="true">Hi <?=$this->session->userdata('first_name')?> <span
                                    class="caret"></span></a>

                            <ul class="dropdown-menu">

                                <li><a class=""
                                        href="<?= site_url('mybooking/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')))?>">My
                                        Booking</a></li>
                                <li><a class=""
                                        href="<?= site_url('myprofile/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')));?>">My
                                        Profile</a></li>
                                <li><a class=""
                                        href="<?= site_url('changePassword/'.$this->helper->encrypt_sha1($this->session->userdata('user_id')));?>">Change
                                        Password</a></li>
                                <li><a class="" href="<?= site_url('logout');  ?>">Logout</a></li>
                            </ul>
                        </li>
                    </ul>
                    <?php
                        }
                    ?>

                </div> <!-- /.navbar-collapse -->
                


                </div>  
                <!-- /.container -->

            </nav>

            <!-- /.nav end -->