<?php
// print_r($user);
// die();

?>

<style>
    .razorpay-payment-button {
        color: #ffffff;
        background-color: #7266ba;
        border-color: #7266ba;
        font-size: 14px;
        padding: 10px;
    }
</style>
<!-- <form action="Hotel_Controller/success_pay" method="POST"> -->
<?=form_open('Payment_Controller/razorpay_success')?>

<script
    src="https://checkout.razorpay.com/v1/checkout.js"
    data-key="<?=$client_dtl->razorpay_dataKey?>" // Enter the Key ID generated from the Dashboard
    data-amount="<?=$amount*100?>" // Amount is in currency subunits. Default currency is INR. Hence, 50000 refers to 50000 paise or INR 500.
    data-currency="INR"
    data-order_id="<?=$razorpay_order_id?>"
    data-buttontext="Pay with Razorpay"
    data-name="<?=$client_dtl->client_name?>"
    data-description="Holiday Home"
    data-image="https://example.com/your_logo.jpg"
    data-prefill.name="<?=$user->first_name?> <?=$user->last_name?>"
    data-prefill.email="<?=$user->email?>"
    data-prefill.contact="<?=$user->phone?>"
    data-theme.color="#F37254"
></script>
<input type="hidden" custom="Hidden Element" name="order_id" value="<?=$order_id?>">
<input type="hidden" custom="Hidden Element" name="amount" value="<?=$amount?>">
</form>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/2.1.3/jquery.min.js" type="text/javascript">
        </script>
<script>
    $(document).ready(function(){
        $('.razorpay-payment-button').hide();
        $('.razorpay-payment-button').click();
    });
</script>
