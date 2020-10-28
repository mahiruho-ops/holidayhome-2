<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?><!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title><?= $title ?></title>
    <script type="text/javascript">if (parent.frames.length !== 0) {
            top.location = '<?=site_url('pos')?>';
        }</script>
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <link href="<?= $assets ?>styles/theme.css" rel="stylesheet">
    <link href="<?= $assets ?>styles/style.css" rel="stylesheet">
    <!--[if lt IE 9]>
    <script src="<?= $assets ?>js/respond.min.js"></script>
    <![endif]-->
	
	
    <style>
        .btn {
            margin-top: 10px;
        }

        span#recaptcha_privacy {
            display: none;
        }

        .recaptchatable #recaptcha_response_field {
            height: 30px;
            border-right: 1px solid #CCA940 !important;
		
        }
    </style>
<meta name="google-site-verification" content="ivyXnniRqce37NQ-jcS9Vmht1JDmJpwxLC7c4CI0wxI" />
</head>

<body>
<!-- <noscript>
    <div class="global-site-notice noscript">
        <div class="notice-inner">
            <p><strong>JavaScript seems to be disabled in your browser.</strong><br>You must have JavaScript enabled in
                your browser to utilize the functionality of this website.</p>
        </div>
    </div>
</noscript> -->

<div class="container">
    <div class="row">
          <!----<div Class="col-sm-4"> <div class="text-center">
                    
                    <?php if ($Settings->logo2) {
                            echo '<img src="' . site_url() . 'assets/uploads/logos/doctor.png" alt="' . $Settings->site_name . '" style="margin:30px 0px; width: 30%;" />';
                        } ?></div></div>---->
               <div Class="col-sm-12"> <div class="text-center">
                    
                    <?php if ($Settings->logo2) {
                            echo '<img src="' . site_url() . 'themes/default/assets/images/logomretail-2.png" alt="' . $Settings->site_name . '" style="margin-bottom:10px;width: 25%;margin-top: 2%;" />';
                        } ?></div></div>
                 <!----<div Class="col-sm-4"> <div class="text-center">
                    
                    <?php if ($Settings->logo2) {
                            echo '<img src="' . site_url() . 'assets/uploads/logos/doctor.png" alt="' . $Settings->site_name . '" style="margin:30px 0px; width: 30%;" />';
                        } ?></div></div>---->

        <div id="content" class="col-sm-12 full">
            <div class="row">

                <div class="login-box login-shadow">
		
                    
                    <div style="clear:both; height:20px;"></div>
                    <div class="header bblue">
                        <?= lang('please_login') ?>
                    </div>
                    <?php if ($Settings->mmode) { ?>
                        <div class="alert alert-warning">
                            <button data-dismiss="alert" class="close" type="button">×</button>
                            <?= lang('site_is_offline') ?>
                        </div>
                    <?php }
                    if ($error) { ?>
                        <div class="alert alert-danger">
                            <button data-dismiss="alert" class="close" type="button">×</button>
                            <ul class="list-group"><?= $error; ?></ul>
                        </div>
                    <?php }
                    if ($message) { ?>
                        <div class="alert alert-success">
                            <button data-dismiss="alert" class="close" type="button">×</button>
                            <ul class="list-group"><?= $message; ?></ul>
                        </div>
                    <?php } ?>
                    <?php echo form_open("auth/login", 'class="login" data-toggle="validator"'); ?>
                    
                    <fieldset class="col-sm-12">
                         <p><?php echo lang('Login'); ?></p>
                        <div class="form-group">
                            <div class="controls row">
                                <div class="input-group col-sm-12">
                                    <!-- <input type="email" id="identity" name="identity" placeholder="<?= lang('email') ?>"
                                           class="form-control" required="required"/> -->
                                    <?php echo form_input($identity); ?>
                                    <span class="input-group-addon"><i class="fa fa-user"></i></span>
                                </div>
                            </div>
                        </div>
                         <p><?php echo lang('Password'); ?></p>
                        <div class="form-group">
                            <div class="controls row">
                                <div class="input-group col-sm-12">
                                    <?php echo form_input($password); ?>
                                    <span class="input-group-addon"><i class="fa fa-key"></i></span>
                                </div>
                            </div>
                        </div>


                        <!-- <div class="confirm">
                            <?php // echo form_checkbox('remember', '1', FALSE, 'id="remember"'); ?>
                             <label for="remember"><?= lang('remember_me') ?></label> 
                        </div> -->
                        <?php if ($Settings->captcha) { ?>
                            <div class="form-group">
                                <div class="controls row">

                                    <div class="row">
                                        <div class="col-sm-5">
                                            <span class="captcha-image"><?php echo $image; ?></span>
                                        </div>
                                        <div class="col-sm-7">
                                            <div class="input-group">
                                                <?php echo form_input($captcha); ?>
                                                <span class="input-group-addon"><a href="#" class="reload-captcha"><i
                                                            class="fa fa-refresh"></i></a></span>
                                            </div>
                                        </div>
                                    </div>

                                </div>
                            </div>

                        <?php } /* echo $recaptcha_html; */ ?>

                        <div class="row">
                            <?php echo form_submit('submit', lang('login'), 'class="btn btn-primary col-xs-6"'); ?>
                        </div>

                    </fieldset>

                    <?php echo form_close(); ?>
                    <div class="clearfix" style="height: 10px;"></div>
                
                    <?php if ($allow_reg) { ?><a href="register"
                                                 class="btn btn-success col-xs-4 col-xs-offset-1"><?php echo lang('register'); ?></a><?php } ?>
                    <a class="pull-right" href="http://mahiruho.com" style="padding: 10px 0px; color:#000;">Powered by Mahiruho</a>

                    <div class="clearfix"></div>

                </div>
            </div>

        </div>

    </div>
    <h2 style="padding-top:2%;" class="text-center">Technical support contact information : +91-00000 00000 </h2>
    <h2  class="text-center">Sales support contact information : +91 00000 00000</h2>

</div>


<script src="<?= $assets ?>js/jquery.js"></script>
<script src="<?= $assets ?>js/bootstrap.min.js"></script>
<script src="<?= $assets ?>js/validator.js"></script>
<script src="<?= $assets ?>js/jquery.cookie.js"></script>

<script>
    $(document).ready(function () {
        if ($("#identity").val() == "") {
            $("#identity").focus()
        } else {
            $("#password").focus();
        }
        $('.reload-captcha').click(function (event) {
            event.preventDefault();
            $.ajax({
                url: '<?=base_url();?>auth/reload_captcha',
                success: function (data) {
                    $('.captcha-image').html(data);
                }
            });
        });
        if ($.cookie('the_style')) {
            if ($.cookie('the_style') == 'light') {
                if ($('body').hasClass('bblack')) {
                    $('body, #content').removeClass('bblack');
                }
                if ($('body').hasClass('bblue')) {
                    $('body, #content').removeClass('bblue');
                }
            }
            if ($.cookie('the_style') == 'blue') {
                $('body, #content').addClass('bblue');
                $('.header').addClass('bblack');
            }
            if ($.cookie('the_style') == 'black') {
                $('body, #content').addClass('');
            }
        } else {
            $('body, #content').addClass('bblack');
        }

    });
</script>
<script>
  (function(i,s,o,g,r,a,m){i['GoogleAnalyticsObject']=r;i[r]=i[r]||function(){
  (i[r].q=i[r].q||[]).push(arguments)},i[r].l=1*new Date();a=s.createElement(o),
  m=s.getElementsByTagName(o)[0];a.async=1;a.src=g;m.parentNode.insertBefore(a,m)
  })(window,document,'script','https://www.google-analytics.com/analytics.js','ga');

  ga('create', 'UA-105634753-1', 'auto');
  ga('send', 'pageview');

</script>
</body>
</html>
