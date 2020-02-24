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
<input type="hidden" custom="Hidden Element" name="hidden" value="sfsfsf">
</form>
<script>
    $(document).ready(function(){
        $('.razorpay-payment-button').click();
    });
</script>
