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
        <!-- <link href="<?= $assets ?>styles/toastr.min.css" rel="stylesheet"/> -->
        <link href="<?=base_url('themes/default/assets/frontend/css/base.css')?>" rel="stylesheet" type="text/css" />

        <link href="<?=base_url('themes/default/assets/frontend/css/style.css')?>" rel="stylesheet" type="text/css" />
        <link href="<?=base_url('themes/default/assets/frontend/css/responsive.css')?>" rel="stylesheet" type="text/css" />
        <link href="<?=base_url('themes/default/assets/frontend/css/spacing-helpers.less')?>" rel="stylesheet/less" type="text/css" />
        <script src="//cdnjs.cloudflare.com/ajax/libs/less.js/3.9.0/less.min.js" ></script>

        <script src="https://cdnjs.cloudflare.com/ajax/libs/modernizr/2.8.3/modernizr.min.js" integrity="sha256-0rguYS0qgS6L4qVzANq4kjxPLtvnp5nn2nB5G1lWRv4=" crossorigin="anonymous"></script>

    
        <!-- <script src="<?=base_url('themes/default/assets/js/jquery-2.0.3.min.js')?>" type="text/javascript">
        </script> -->
        <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript">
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
                <div class="container-fluid">
                <!--Brand and toggle get grouped for better mobile display-->
                <div class="navbar-header">
                    <!--
                    <?php
                        if (!$this->loggedIn) {
                        ?>
                            <a class="navbar-toggle collapsed" href="<?=base_url('login'); ?>">
                            
                                <span class="sr-only">Login / Signup</span><i class="fa fa-user"></i>
                            </a>
                        <?php
                        }
                        else{
                        ?>
                        <ul class="navbar-toggle collapsed">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                    aria-haspopup="true">Hi <?=$this->session->userdata('first_name')?> <span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <li><a class=""
                                            href="<?= site_url('mybooking')?>">My
                                            Booking</a></li>
                                    <li><a class=""
                                            href="<?= site_url('myprofile');?>/#profile-edit">My
                                            Profile</a></li>
                                    <li><a class=""
                                            href="<?= site_url('changePassword');?>/#change-password">Change
                                            Password</a></li>
                                    <li><a class="" href="<?= site_url('query');  ?>">My Query</a></li>
                                    <li><a class="" href="<?= site_url('logout');  ?>">Logout</a></li>
                                    
                                </ul>
                            </li>
                        </ul>
                    
                        <?php
                        }
                    ?>
                    -->
                    <!-- <button class="navbar-toggle collapsed thm-btn" type="button" data-toggle="collapse" data-target="#filters">Filters</button> -->
                    <a class="navbar-brand" href="<?=base_url()?>">
                        <img src="<?=base_url('themes/default/assets/frontend/images/logo.png')?>" class="img-resposive"
                            alt="">
                    </a>
                </div>
                <!--Collect the nav links, forms, and other content for toggling-->
                
                    <?php echo form_open('hotel', 'data-toggle = "validator" method="GET" class="navbar-form navbar-left nav-btn form-inline hidden-xs hidden-sm"'); 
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
                    
                    <div class="form-group">
                        <div class="input-group">
                            <input type="text" class="form-control locationAutoComplete" autofocus onclick="$(this).select();" placeholder="Search by location, or hotel" id="searchString-md" name="searchString" value="<?=set_value_get("searchString",get_cookie("searchString"))?>"/>
                            <input type="text" class="form-control daterange" name="daterange" id="daterange-md" value="<?=set_value_get("daterange",get_cookie('mcs_daterange'))?>" autocomplete="off" data-disable-touch-keyboard/>
                            <div class="input-group-btn">
                                <button type="submit" value="submit" name="submit" role="button" class="thm-btn">Search</button>
                            </div>
                        </div>
                    </div>
                    
                    
                    <?= form_close() ?>
                    
                    <!--
                    <?php
                        if (!$this->loggedIn) {
                            ?>
                    <ul class="nav navbar-nav navbar-right hidden-xs">
                        <li>
                            <a class="nav-btn" href="<?=base_url('login'); ?>">
                                <div class="thm-btn">Login / Signup</div>
                            </a>
                        </li>
                    </ul>
                   
                    <?php
                        }
                        else{
                    ?>
                    <div class="collapse navbar-collapse" id="logged-in-menu">
                        <ul class="nav navbar-nav navbar-right">
                            <li class="dropdown">
                                <a href="#" class="dropdown-toggle" data-toggle="dropdown" role="button"
                                    aria-haspopup="true">Hi <?=$this->session->userdata('first_name')?> <span
                                        class="caret"></span></a>
                                <ul class="dropdown-menu">
                                    <li><a class=""
                                            href="<?= site_url('mybooking')?>">My
                                            Booking</a></li>
                                    <li><a class=""
                                            href="<?= site_url('myprofile');?>/#profile-edit">My
                                            Profile</a></li>
                                    <li><a class=""
                                            href="<?= site_url('changePassword');?>/#change-password">Change
                                            Password</a></li>
                                    <li><a class="" href="<?= site_url('query');  ?>">My Query</a></li>
                                    <li><a class="" href="<?= site_url('logout');  ?>">Logout</a></li>
                                    
                                </ul>
                            </li>
                        </ul>
                    </div>
                    <?php
                        }
                    ?>
                    -->
                <!-- </div> -->
                 <!-- /.navbar-collapse -->
                
                </div>  
                <!-- /.container -->
            </nav>
            <!-- /.nav end -->
