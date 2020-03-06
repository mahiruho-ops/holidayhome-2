
<?php
// echo PAYTM_TXN_URL;
// die();
header("Pragma: no-cache");
header("Cache-Control: no-cache");
header("Expires: 0");
// $this->load->view($this->theme.'paytm_gateway/config_paytm');
// $this->load->view($this->theme.'paytm_gateway/encdec_paytm');
include("../paytm_gateway/config_paytm.php");
include("../paytm_gateway/encdec_paytm.php");
?>
<html>
<head>
<title>Merchant Check Out Page</title>
</head>
<body>
	<h1>Please do not refresh this page...</h1>
        <?=form_open(PAYTM_TXN_URL,'name="f1"')?>
		<table border="1">
			<tbody>
            <?php
            
			echo $hidden;
			?>
			<input type="hidden" name="CHECKSUMHASH" value="<?php echo $checkSum ?>">
			</tbody>
		</table>
		<script type="text/javascript">
			document.f1.submit();
		</script>
	</form>
</body>
</html>