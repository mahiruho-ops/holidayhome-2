<html>
   <head>
      
      <meta content="text/html; charset=UTF-8" http-equiv="content-type">
      <base href="<?= site_url() ?>"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Booking Receipt - HolidayHome</title>
      <link rel="shortcut icon" href="<?= $this->data['assets'] ?>images/favicon.ico"/>
      <link rel="stylesheet" type="text/css" href="http://localhost/holidayhome2/themes/default/assets/styles/booking_receipt.css">
      
	</head>
   <body class="c8">
   		<div class="print-button">
            <button onclick="window.print();">Print</button>
      </div>
      <div>
         <p class="c1"><span class="c2">Tel No :6292247188&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; e &ndash; mail : enfrcbl.sswf@gmail.com</span></p>
         <p class="c1 center-align"><span class="c9">Eastern &amp; North East Frontier Railway Co-operative Bank Welfare Fund</span></p>
         <p class="c10"><span class="c0">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</span></p>
         <p class="c1"><span style="display: block; margin: 20px 0.00px 10px 0; border: 2px solid #000000;"></span></p>
      </div>
      <p class="c1" style="text-align:right;">Date:<strong><?=$booking_date?></strong><br>Transaction CD:&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;<br>Money receipt no&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;</p>
      <p class="c1"><span class="c0">To,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
      <p class="c1"><span class="c0">The Caretaker,</span></p>
      <p class="c1"><span class="c0">Eastern &amp; North East Frontier Railway Co operative Bank Welfare fund</span></p>
      <p class="c1"><span class="c0">Place&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;Address&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;</span></p>
      <p class="c1"><span class="c0">Address&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;.</span></p>
      <p class="c1"><span class="c0">Sir,</span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      <p class="c1"><span class="c0">Please allow Mr. /Mrs. <strong><?=$customer_name?></strong> PF no. <strong><?=$pfno?></strong> SF no <strong><?=$share_account_no?></strong> resides at <strong><?=$address?></strong> to occupy AC/Non Ac Room no. /Cottage No. <strong><?=$room_no?></strong> from <strong><?=$from_date?></strong><span class="c1">&nbsp;to </span> <strong><?=$to_date?></strong> at <strong><?="$hotel_name at $hotel_city"?></strong>.</span></p>
      <p class="c1"><span class="c0">So that, we have Received sum of Rs. <strong class="c3"><?=$amount?>/- </strong><span class="c1">&nbsp;in</span><strong> <?=$mode?></strong> as accommodation charges and caution money.</span></p>
      <p class="c1"><span class="c0">&nbsp; </span></p>
      <p class="c1"><span class="c0">Please allow him to use furniture, beddings, utensils and cookeries &amp; persons (3+1).</span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      <p class="c1" style="text-align:right"><span class="c0">Dealing Assistant</span></p>
      <p class="c1"><span class="c0">Signature of Customer is attested </span></p>
      <p class="c1"><span class="c0">Mobile No : <strong><?=$sms_mobile?></strong></span></p>
      <p class="c1"><span class="c0">Contact person&rsquo;s name : <strong><?= ucwords($emergency_contact)?></strong></span></p>
      <p class="c1"><span class="c0">Contact person&rsquo;s Phone no : <strong><?=$emergency_contact_no?></strong></span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      <p class="c1 page_break"><span style="display: block; margin: 20px 0.00px 10px 0; border: 1px dotted #000000;"></span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      
      <p class="c1" style="text-align:right;"><span class="c0">Booking Ref no. : <strong><?=$booking_ref?></strong></span></p>
      <p class="c1 c6" style="text-align:right;"><span class="c0">Transaction CD : &hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;&hellip;</span></p>
      <p class="c1 c4"><span class="c0">To</span></p>
      <p class="c1 c4"><span class="c0">The Manager, </span></p>
      <p class="c1 c4"><span class="c0">Eastern &amp; North East Frontier Railway Co operative Bank Welfare fund,</span></p>
      <p class="c1 c4"><span class="c0">34 A &amp; B, Sashi Bhushan Dey Street, Kolkata &ndash; 700 012</span></p>
      <p class="c1 c4"><span class="c0">Sir,</span></p>
      <p class="c1"><span class="c0">This is to inform you the borrower Mr./Mrs <strong class="c3"><?=$customer_name?></strong> has availed the room no <strong class="c3"><?=$room_no?></strong> <span class="c1"> from </span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span> <strong class="c3"><?=$to_date?></strong>. Status of the room (s.) are as follows:-<br></span></p>
      <p></p>
      <p></p>
      <table style="width: 100%;">
            <thead>
                  <th>Room No</th>
                  <th>Damage marked (Yes / No)</th>
            </thead>
            <tbody>
                  <?php
                  foreach ($rooms as $room) {
                  ?>
                  <tr>
                        <td class="text-center"><?=$room?></td>
                        <td></td>
                  </tr>
                  <?php
                  }                 
                  ?>
            </tbody>
      </table>
      <p class="c1"><span class="c0">The security deposit taken at the time of booking is <strong class="c3"><?=$caution_money?></strong>.</span></p>
      <p class="c1" style="text-align:right;"><span class="c0">Yours faithfully </span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      <p class="c1"></p>
      <p class="c1 c7" style="text-align:right;"><span class="c0">Caretaker</span></p>
      <p class="c1 c5"><span class="c0"></span></p>
      <p class="c1"><span class="c0">N.B .(i) &nbsp;This portion must be submitted to the booking clerk for refund of security deposit duly signed by the &nbsp;</span></p>
      <p class="c1"><span class="c0">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;caretaker. </span></p>
      <p class="c1"><span class="c0">&nbsp; &nbsp; &nbsp; &nbsp; (ii) &nbsp;Please carry original ID proof with Xerox copy.</span></p>
      <p class="c1"><span class="c0">&nbsp; &nbsp; &nbsp; &nbsp; (iii) The time of Checkin and checkout are <?=$checkin_time?> and <?=$checkout_time?> respectively.</span></p>
      <p class="c1"><span class="c0">&nbsp; &nbsp; &nbsp; &nbsp; (iv) AC timing 11 A.M to 4 P.M and 8 P.M to 7 A.M . &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>


      <div class="print-button">
            <button onclick="window.print();">Print</button>
      </div>
   </body>
   <script type="text/javascript">
         window.print();
   </script>
   </body>
</html>