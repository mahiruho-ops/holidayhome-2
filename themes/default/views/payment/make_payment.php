<?php defined('BASEPATH') OR exit('No direct script access allowed');
    echo form_open_multipart(AUTHOR_URL.'hotel/add', 'id="action-form" data-toggle = "validator"');
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-building"></i>Payment</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="">Order Id : </label>
                    <input type="text" name="order_id" id="order_id" class="form-control">
                </div>
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="">Amount : </label>
                    <input type="text" name="order_id" id="order_id" class="form-control">
                </div>
            </div>
            <div class="col-sm-6">
                <input type="radio" name="pay_method" class="form-control" id="pay_method"> Cash &nbsp;
                <input type="radio" name="pay_method" id="pay_method1" class="form-control"> Razorpay &nbsp;
                <input type="radio" name="pay_method" id="pay_method2" class="form-control"> Paytm &nbsp;
            </div>
            <div class="col-sm-6">
                <input type="submit" value="submit" class="btn btn-primary">
            </div>
        </div>
    </div>

</div>

<?= form_close() ?>