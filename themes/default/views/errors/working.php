<!DOCTYPE HTML>

<html>

<head>

    <title><?php echo $title; ?></title>

    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>

    <link rel="stylesheet" type="text/css" href="<?php echo $assets; ?>styles/error_styles.css">

</head>

<body>

<div class="wrap">

    <div class="main">

        <h3><?php echo $Settings->site_name; ?></h3>



        <h1>Sorry for inconvenience.</h1>



        <p>The Page is Under Construction</p>

        <a class="btn" href="javascript:history.go(-1)">&laquo; Back</a>

        <a class="btn" href="<?php echo site_url(); ?>">Home &raquo;</a>

    </div>

    <div class="footer">

        <p>&copy; <?php echo date('Y') . ' ' . $Settings->site_name; ?></p>

    </div>

</div>

</body>

</html>

