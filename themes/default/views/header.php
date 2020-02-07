<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
//var_dump($this->session->userdata('shop_type'));
?>
<!DOCTYPE html>
<html>
<head>
    
    <meta charset="utf-8"/>
    <meta name="keywords" content="HTML, CSS, XML, JavaScript"/>
    <base href="<?= site_url() ?>"/>
    <meta name="viewport" content="width=device-width, initial-scale=1.0"/>

    <title>HolidayHome</title>
    <link rel="shortcut icon" href="<?= $assets ?>images/icon.png"/>
    <link href="<?= $assets ?>styles/theme.css?v=1.0.2" rel="stylesheet"/>
    <link href="<?= $assets ?>styles/style.css?v=1.0.3" rel="stylesheet"/>
     <link href="<?= $assets ?>styles/bootstrap-treeview.css" rel="stylesheet"/>
     <link href="<?= $assets ?>styles/tree_view.css" rel="stylesheet"/>
     <link href="<?= $assets ?>styles/jquery-ui.css" rel="stylesheet"/>

    <script type="text/javascript" src="<?= $assets ?>js/jquery-3.3.1.js"></script>
    <!-- <script type="text/javascript" src="<?= $assets ?>js/jquery-ui.js"></script>     -->

     <script src="https://kit.fontawesome.com/ac7edd64de.js" crossorigin="anonymous"></script>

     
    <!-- <base href="https://demos.telerik.com/kendo-ui/dropdowntree/templates"> -->
    <!-- <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2019.2.619/styles/kendo.common-material.min.css" />
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2019.2.619/styles/kendo.material.min.css" />
    <link rel="stylesheet" href="https://kendo.cdn.telerik.com/2019.2.619/styles/kendo.material.mobile.min.css" />
 -->
    <!-- <script src="https://kendo.cdn.telerik.com/2019.2.619/js/jquery.min.js"></script> -->
    <!-- <script src="https://kendo.cdn.telerik.com/2019.2.619/js/kendo.all.min.js"></script> -->
    

    <?php

        if($m=='tasks' && $v=='view')
        {
        ?>
        <link href="<?= $assets ?>styles/task-detail.css?v=1.3.3" rel="stylesheet"/>
        <!-- <link href="<?= $assets ?>styles/task-detail.scss?v=1.0.0" rel="stylesheet"/> -->
        <?php
        }
    ?>
   <?php /* <script type="text/javascript" src="<?= $assets ?>js/jquery-3.2.1.min.js"></script>*/?>
    <script type="text/javascript" src="<?= $assets ?>js/jquery-2.0.3.min.js"></script>
    <!-- <script
  src="https://code.jquery.com/jquery-3.2.1.min.js"
  integrity="sha256-hwg4gsxgFZhOsEEamdOYGBf13FyQuiTwlAQgxVSNgt4="
  crossorigin="anonymous"></script> -->
    <script type="text/javascript" src="<?= $assets ?>js/jquery-migrate-1.2.1.min.js"></script>
    <!-- <script type="text/javascript" src="https://cdnjs.cloudflare.com/ajax/libs/jquery-migrate/3.0.0/jquery-migrate.min.js"></script> -->
    <!--[if lt IE 9]>
    <script src="<?= $assets ?>js/jquery.js"></script>
    <![endif]-->

    <noscript><style type="text/css">#loading { display: none; }</style></noscript>
    <?php if ($Settings->user_rtl) { ?>
        <link href="<?= $assets ?>styles/helpers/bootstrap-rtl.min.css" rel="stylesheet"/>
        <link href="<?= $assets ?>styles/style-rtl.css" rel="stylesheet"/>
        <script type="text/javascript">
            $(document).ready(function () { $('.pull-right, .pull-left').addClass('flip'); });
        </script>
    <?php } ?>
   <script type="text/javascript">
        // $(window).load(function () 
        //     $("#loading").fadeOut("slow");
        // });
        // $(document).ready(function(){
        //     $(".date").datetimepicker({
        //         endDate: new Date(),
        //         format: 'dd/mm/yyyy',
        //         // todayBtn: 1,
        //         autoclose: 1,
        //         minView: 2
        //     });
        // });
        
    </script>
   <meta name="google-site-verification" content="ivyXnniRqce37NQ-jcS9Vmht1JDmJpwxLC7c4CI0wxI" />
<script type="text/javascript">                                                                                                                                                                                                                                                                                                                                                                                                                                               </script></head>

<body>
<noscript>
    <div class="global-site-notice noscript">
        <div class="notice-inner">
            <p><strong>JavaScript seems to be disabled in your browser.</strong><br />You must have JavaScript enabled in
                your browser to utilize the functionality of this website.</p>
        </div>
    </div>
</noscript>
<div id="loading"></div>
<div id="app_wrapper">
    <header id="header" class="navbar">
        <div class="container">
            <a class="navbar-brand" href="<?=AUTHOR_URL ?>"><span class="logo"><img class="logo" src="themes/default/assets/images/logomretail.png" alt=""></span></a>
            
            <div class="btn-group visible-xs pull-right btn-visible-sm">
                <button class="navbar-toggle btn" type="button" data-toggle="collapse" data-target="#sidebar_menu">
                    <span class="fa fa-bars"></span>
                </button>
                <a href="<?= site_url('admin/users/profile/' . $this->session->userdata('user_id')); ?>" class="btn">
                    <span class="fa fa-user"></span>
                </a>
                <a href="<?= site_url('admin/logout'); ?>" class="btn">
                    <span class="fa fa-sign-out"></span>
                </a>
            </div>
            <div class="header-nav">
                <ul class="nav navbar-nav pull-right">

                    <li class="dropdown">
                        <a class="btn account dropdown-toggle" data-toggle="dropdown" href="#">
                            <img alt="" src="<?= $this->session->userdata('avatar') ? site_url() . 'assets/uploads/avatars/thumbs/' . $this->session->userdata('avatar') : base_url('assets/images/' . $this->session->userdata('gender') . '.png'); ?>" class="mini_avatar img-rounded"/>

                            <div class="user">
                                <span><?= lang('welcome') ?> <?= $this->session->userdata('username'); ?><br><small>(<?=($this->Admin ? 'Admin-' : 'Operator-') . ($department ? $department->name : '')?>)</small></span>
                            </div>
                        </a>
                        <ul class="dropdown-menu pull-right">
                            <li>
                                <a href="<?= site_url('users/profile/' . $this->session->userdata('user_id')); ?>">
                                    <i class="fa fa-user"></i> <?= lang('profile'); ?>
                                </a>
                            </li>
                            <?php if(!$this->Admin){?>
                            <li>
                                <a href="<?= site_url('users/profile/' . $this->session->userdata('user_id') . '/#cpassword'); ?>"><i class="fa fa-key"></i> <?= lang('change_password'); ?>
                                </a>
                            </li>
                            <?php }?>
                            <li class="divider"></li>
                            <li>
                                <a href="<?= site_url('admin/logout'); ?>">
                                    <i class="fa fa-sign-out"></i> <?= lang('logout'); ?>
                                </a>
                            </li>
                        </ul>
                    </li>

                </ul>
                
            </div>
        </div>
    </header>

   



    <div class="container" id="container">
        <div class="row" id="main-con">
        <table class="lt"><tr><td class="sidebar-con">
            <div id="sidebar-left" style="width:250px; position:fixed;">
                <div class="sidebar-nav nav-collapse collapse navbar-collapse" id="sidebar_menu">
                    <ul class="nav main-menu">
                        <li class="mm_welcome">
                            <a href="<?=AUTHOR_URL ?>">
                                <i class="fa fa-dashboard"></i>
                                <span class="text"> <?= lang('dashboard'); ?></span>
                            </a>
                        </li>
                        
                            <?php
                                if(!empty($menu))
                                {
                                    foreach ($menu as $key => $menu_val) 
                                    {
                            ?>
                                    <li class="<?=$menu_val->li_class_name?>">
                                        <a href="#" class="dropmenu">
                                            <i class="<?=$menu_val->icon_class?>"></i>
                                            <span class="text"><?=$menu_val->menu_name?></span>
                                            <span class="chevron closed"></span>
                                        </a>
                                        <ul>
                                            <?php
                                                foreach ($menu_val->child as $key => $sub_menu_val) 
                                                {
                                            ?>
                                                <li id="<?=$sub_menu_val->li_id?>">
                                                    <a class="submenu" href="<?=site_url($sub_menu_val->href)?>" <?=$sub_menu_val->page_type=='Model'?'data-toggle="modal" data-target="#myModal" oncontextmenu="return false;"':'' ?>>
                                                        <i class="<?=$sub_menu_val->i_class?>"></i>
                                                        <span class="text"><?=lang($sub_menu_val->submenu_name)?></span>
                                                    </a>
                                                </li>
                                            <?php
                                                }
                                            ?>
                                        </ul>
                                    </li>
                            <?php
                                    }
                                }
                            ?>
                            
                    
                    </ul>
                </div>
                <a href="#" id="main-menu-act" class="full visible-md visible-lg">
                    <i class="fa fa-angle-double-left"></i>
                </a>
            </div>
            </td><td class="content-con">
            <div id="content">
                <?php // echo $_SERVER["HTTP_REFERER"];?>
                <div class="row">
                    <div class="col-sm-12 col-md-12">
                        <ul class="breadcrumb">
                            <?php
                            foreach ($bc as $b) {
                                if ($b['link'] === '#') {
                                    echo '<li class="active">' . $b['page'] . '</li>';
                                } else {
                                    echo '<li><a href="' . $b['link'] . '">' . $b['page'] . '</a></li>';
                                }
                            }
                            ?>
                            <li class="right_log hidden-xs">
                                <?= lang('your_ip') . ' ' . $ip_address . " <span class='hidden-sm'>( " . lang('last_login_at') . ": " . date($dateFormats['php_ldate'], $this->session->userdata('old_last_login')) . " " . ($this->session->userdata('last_ip') != $ip_address ? lang('ip:') . ' ' . $this->session->userdata('last_ip') : '') . " )</span>" ?>
                            </li>
                        </ul>
                    </div>
                </div>
                <div class="row">
                    <div class="col-lg-12 hi">
                        <?php if ($message || $this->session->flashdata('message')) { ?>
                            <div class="alert alert-success">
                                <button data-dismiss="alert" class="close" type="button">×</button>
                                <?= $message ? $message : $this->session->flashdata('message'); ?>
                            </div>
                        <?php } ?>
                        <?php if ($error || $this->session->flashdata('error')) { ?>
                            <div class="alert alert-danger">
                                <button data-dismiss="alert" class="close" type="button">×</button>
                                <?= $error ? $error : $this->session->flashdata('error'); ?>
                            </div>
                        <?php } ?>
                        <?php if ($warning || $this->session->flashdata('warning')) { ?>
                            <div class="alert alert-warning">
                                <button data-dismiss="alert" class="close" type="button">×</button>
                                <?= $warning ? $warning : $this->session->flashdata('warning'); ?>
                            </div>
                        <?php } ?>
                        <?php
                        if ($info) {
                            foreach ($info as $n) {
                                if (!$this->session->userdata('hidden' . $n->id)) {
                                    ?>
                                    <div class="alert alert-info">
                                        <a href="#" id="<?= $n->id ?>" class="close hideComment external"
                                           data-dismiss="alert">&times;</a>
                                        <?= $n->comment; ?>
                                    </div>
                                <?php }
                            }
                        } ?>
                        <div class="alerts-con"></div>
                        
