<!DOCTYPE html>
<html lang="en" >

<head>
  <meta charset="UTF-8">
  <!-- <title>POS Receipt Template Html Css</title> -->
  <style>
  body {
    font-family: Calibri;
    color: black;
    letter-spacing: 0.89px;
    opacity: 1;
    font-weight: bold;
    margin: 0;

}
 /*@page { size: 58mm 100mm } */

    body.receipt .sheet { width: 64mm;     margin: 0 auto;height: auto; } 

  	#invoice-POS {
  box-shadow: 0 0 1in -0.25in rgba(0, 0, 0, 0.5);
  padding: 1mm;
  width: 64mm;
 /* margin-left: 20px;
  margin-right: 0px;
  margin-top: 0px;*/
  background: #FFF;
   margin: 0 auto;
}
#invoice-POS ::selection {
  background: #f31544;
  color: #FFF;
}
#invoice-POS ::moz-selection {
  background: #f31544;
  color: #FFF;
}
#invoice-POS h1 {
  font-size: 1.5em;
  color: #222;
}
#invoice-POS h2 {
  font-size: 10px;
  margin: 0;
    padding: 0;
}
#invoice-POS h3 {
  font-size: 1.2em;
  font-weight: 300;
  line-height: 2em;
}
#invoice-POS p {
  font-size:10px;
  color: #000000;
  letter-spacing: 0.89px;
      margin: 4px;
  /*line-height: 1.2em;*/
}
#invoice-POS #top, #invoice-POS #mid, #invoice-POS #bot {
  /* Targets all id with 'col-' */
  /*border-bottom: 1px solid #EEE;*/
}
#invoice-POS #top {
  /*min-height: 100px;*/
}
#invoice-POS #mid {
  /*min-height: 80px;*/
  padding-top: 2px;
  padding-bottom: 2px;
}
#invoice-POS #bot {
  min-height: 50px;
}
#invoice-POS #top .logo {
  height: 60px;
  width: 60px;
  background: url(http://michaeltruong.ca/images/logo1.png) no-repeat;
  background-size: 60px 60px;
}
#invoice-POS .clientlogo {
  float: left;
  height: 60px;
  width: 60px;
  background: url(http://michaeltruong.ca/images/client.jpg) no-repeat;
  background-size: 60px 60px;
  border-radius: 50px;
}
#invoice-POS .info {
  display: block;
  margin-left: 0;
}
#invoice-POS .title {
  float: right;
}
#invoice-POS .title p {
  text-align: right;
}
#invoice-POS table {
  width: 100%;
  border-collapse: collapse;
}
#invoice-POS .tabletitle {
  font-size: 7px;
  background: #EEE;
}
#invoice-POS .service {
    border-bottom: 1px solid #EEE;
    border-left: 1px solid #EEE;
    border-right: 1px solid #EEE;
}
#invoice-POS .item {
  width: 24mm;
}
#invoice-POS .itemtext {
    font-size: 10px;
    margin: 0px !important;
}
#invoice-POS #legalcopy {
  margin-top: 5mm;
}
#mid table {
    width: 100%;
    line-height: inherit;
    text-align: left;
    font-size: 7px;
}
#mid table td {
    padding: 1px;
    vertical-align: top;
    font-size: 10px;
    text-align: left;
}
.strong-padd {
    display: block;
    padding-bottom: 10px;
}
#mid table tr.top table td.title {
    font-size: 9px;
    line-height: 9px;
    color: #252525c2;
}
.f-left {
    text-align: center;
    font-size: 14px;
    font-weight: normal;
    letter-spacing: 0.5px;
    padding-top: 5px;
}
.f-left img
{
width: 100%;
}

table {
    border-collapse: collapse;
}

table, th, td {
       border: 1px solid #dddddd;
    text-align: left;
    padding: 5px;
    padding: 5px;
    padding-right: 0;
}
.button {
    background-color: #4CAF50;
    border: none;
    color: white;
    padding: 13px 14px;
    text-align: center;
    text-decoration: none;
    display: inline-block;
    font-size: 16px;
    margin: 5px 3px;
    cursor: pointer;
}
p.f-left{
	margin: 1px !important;
	font-size: 10px !important;
}

@media print {
	@page {
    margin: 0;
     size: 58mm;
    size: portrait;
}
  .godash{
    display: none;
  }
  .gobook{
    display: none;
  }
  body.receipt { width: 64mm }
  
  </style>
</head>
<body>

  
  <div id="invoice-POS">
    
    <center id="top">
      <div class="info"> 
        <div><img src="<?php echo base_url('assets/images/'); ?>english_logo.png" style="width: 100px;"></div>
        <h2>Kamarhati Municipality</h2>
        <div class="">
        	<div class="f-left">1, M.M. Feeder Road, P.O. Belgharia, 24-Parganas (North). Kolkata-700056</div>
        	<div class="f-left">033-25649580/ 033-25648646</div>
    	  </div>
        
        
        
      </div><!--End Info-->
    </center><!--End InvoiceTop-->
    <div id="mid">
      <div class="info">
        <div id="table">
						<table>
							<tr class="service">
								<td class="tableitem"><p class="itemtext">Recive From:</p></td>
								<td class="tableitem"><p class="itemtext"><?php echo $token_dtl->name; ?></p></td>
							</tr>
							<tr class="service">
								<td class="tableitem"><p class="itemtext">Regarding:</p></td>
								<td class="tableitem"><p class="itemtext"><?php echo $token_dtl->subject; ?></p></td>
							</tr>
              <tr class="service">
                <td class="tableitem"><p class="itemtext">File Id:</p></td>
                <td class="tableitem"><p class="itemtext"><?php echo $token_dtl->file_id; ?></p></td>
              </tr>
              <tr class="service">
                <td class="tableitem"><p class="itemtext">Date of Receipt:</p></td>
                <td class="tableitem"><p class="itemtext"><?php echo $token_dtl->entry_date; ?></p></td>
              </tr>
						</table>
					</div>
      </div>
    </div>
    <!--End Invoice Mid-->
    <div id="mid">
      <div class="info">
        <div id="table" >
						<table>
							<tr>
								<td style="border: none;font-weight:normal;"><p class="itemtext"><span>*</span>content not verified</p></td>
							</tr>
							
							<tr>
								<td style="border: none;font-weight:normal;"><p align="right">Signature</p></td>
							</tr>
						</table>
					</div>
      </div>
    </div>
    <!--End Invoice Mid-->
    
    <!--End Invoice Mid-->

   
  </div><!--End Invoice-->
  
  <script type="text/javascript">
        window.print();
  </script>

</body>

</html>
