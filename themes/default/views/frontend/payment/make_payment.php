<?php defined('BASEPATH') OR exit('No direct script access allowed');
    echo form_open_multipart('', 'id="action-form" data-toggle = "validator"');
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
                    <input type="text" name="amount" id="amount" class="form-control">
                </div>
            </div>
            <div class="col-sm-6">
                <input type="radio" name="pay_method" class="form-control" id="pay_method" value="cash" checked> Cash &nbsp;
                <input type="radio" name="pay_method" id="pay_method1" class="form-control" value="razorpay"> Razorpay &nbsp;
                <input type="radio" name="pay_method" id="pay_method2" class="form-control" value="paytm"> Paytm &nbsp;
            </div>
            <div class="col-sm-6">
                <input type="button" value="submit" class="btn btn-primary" id="payment">
            </div>
        </div>
    </div>

</div>

<?= form_close() ?>

<style>
    .razorpay-payment-button {
        color: #ffffff;
        background-color: #7266ba;
        border-color: #7266ba;
        font-size: 14px;
        padding: 10px;
    }
</style>
<!-- <form action="Hotel_Controller/success_pay" method="POST">
    data-order_id="order_EJKRoYT2Mx1qMp" -->
<?=form_open('Hotel_Controller/success_pay')?>
<script
    src="https://checkout.razorpay.com/v1/checkout.js"
    data-key="rzp_test_LslSff1SYhm6qV" // Enter the Key ID generated from the Dashboard
    data-amount="100" // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise or INR 500.
    data-currency="INR"
    data-buttontext="Pay with Razorpay"
    data-name="Biplab Das"
    data-description="A Wild Sheep Chase is the third novel by Japanese author Haruki Murakami"
    data-image="https://example.com/your_logo.jpg"
    data-prefill.name="Biplab Das"
    data-prefill.email="biplab@gmail.com"
    data-prefill.contact="8981775087"
    data-theme.color="#F37254"
></script>
<input type="hidden" custom="Hidden Element" name="order_id" value="" id="order_id_hidd">
<input type="hidden" custom="Hidden Element" name="amount" value="" id="amount_hidd">
</form>
<script>
    $(document).ready(function(){
        $('.razorpay-payment-button').hide();
    });
    $('input[name=pay_method]').on('ifChecked',function(){
        // alert(this.value);
        if(this.value=='paytm'){
            $('#payment').attr('type','submit');
        }
        if(this.value=='razorpay'){
            $('#payment').attr('type','button');
        }
    });
    $('#payment').click(function(){
        // alert($('input[name=pay_method]:checked').val());
        if($('input[name=pay_method]:checked').val()=='razorpay'){
            $('#order_id_hidd').val($('#order_id').val());
            $('#amount_hidd').val($('#amount').val());
            $('.razorpay-payment-button').click();
        }
    });
</script>