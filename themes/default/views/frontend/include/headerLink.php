
<!DOCTYPE html>
<html>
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
                <div class="container">
                <!--Brand and toggle get grouped for better mobile display-->
                <div class="navbar-header">
                    

                    <a class="navbar-brand" href="<?=base_url()?>">
                        <img src="<?=base_url('themes/default/assets/frontend/images/logo.png')?>" class="img-resposive"
                            alt="">
                    </a>
                </div>
                
                
                </div>  
                <!-- /.container -->
            </nav>
            <!-- /.nav end -->