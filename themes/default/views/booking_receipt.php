<?php
      // var_dump($this->data);
      //var_dump($success_room_detail,array_column((array)$success_room_detail, 'room_no'));
?>

<html>
   <head>
      <meta content="text/html; charset=UTF-8" http-equiv="content-type">
      <base href="<?= site_url() ?>"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Booking Receipt - HolidayHome</title>
      <link rel="shortcut icon" href="<?= $this->data['assets'] ?>images/favicon.ico"/>
      <style type="text/css">
            @import url('https://themes.googleusercontent.com/fonts/css?kit=fpjTOVmNbO4Lz34iLyptLe-xRUSzNQ5029V6iQkeeUfC1sLxPJzfjSduea6t5jb8');

            @page {
                size: A4;
                margin: 15px 10px;
            }


            .page_break {
    page-break-before: always;
    page-break-after: always;
    /* padding: 5px; */
    }

            @media Print{
                  .print-button{
                        display: none;
                  }
            }
            .print-button{
                  text-align: center;
            }
            .print-button>button{
                  padding: 5px 10px;
            }
            body{
                  margin: 0 auto;
            }
            ol {
                  margin: 0;
                  padding: 0
            }

            table td,
            table th {
                  padding: 5px;
            }

            .c16 {
                  background-color: #c0c0c0;
                  -webkit-text-decoration-skip: none;
                  color: #000000;
                  font-weight: 700;
                  text-decoration: underline;
                  vertical-align: baseline;
                  text-decoration-skip-ink: none;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c19 {
                  -webkit-text-decoration-skip: none;
                  color: #000000;
                  font-weight: 400;
                  text-decoration: underline;
                  vertical-align: baseline;
                  text-decoration-skip-ink: none;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c21 {
                  -webkit-text-decoration-skip: none;
                  color: #000000;
                  font-weight: 700;
                  text-decoration: underline;
                  vertical-align: baseline;
                  text-decoration-skip-ink: none;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c5 {
                  -webkit-text-decoration-skip: none;
                  color: #000000;
                  font-weight: 700;
                  text-decoration: underline;
                  vertical-align: baseline;
                  text-decoration-skip-ink: none;
                  font-size: 11pt;
                  font-family: "Calibri";
                  /*font-style: italic*/
            }

            .c14 {
                  margin-left: 324pt;
                  padding-top: 0pt;
                  text-indent: 36pt;
                  padding-bottom: 0pt;
                  line-height: 1.5;
                  orphans: 2;
                  widows: 2;
                  text-align: center
            }

            .c8 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.0;
                  orphans: 2;
                  widows: 2;
                  text-align: justify;
                  height: 11pt
            }

            .c20 {
                  color: #000000;
                  font-weight: 700;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 12pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c1 {
                  color: #000000;
                  font-weight: 400;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c18 {
                  color: #000000;
                  font-weight: 700;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 16pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c3 {
                  color: #000000;
                  font-weight: 700;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c13 {
                  color: #000000;
                  font-weight: 400;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 18pt;
                  font-family: "Overlock";
                  font-style: normal
            }

            .c12 {
                  color: #000000;
                  font-weight: 700;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 11pt;
                  font-family: "Calibri";
                  font-style: italic
            }

            .c2 {
                  color: #000000;
                  font-weight: 400;
                  text-decoration: none;
                  vertical-align: baseline;
                  font-size: 10pt;
                  font-family: "Calibri";
                  font-style: normal
            }

            .c0 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.5;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            .c6 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.5;
                  orphans: 2;
                  widows: 2;
                  text-align: justify
            }

            .c7 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.0;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            .c11 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.5;
                  orphans: 2;
                  widows: 2;
                  text-align: justify
            }

            .c4 {
                  padding-top: 0pt;
                  padding-bottom: 0pt;
                  line-height: 1.0;
                  orphans: 2;
                  widows: 2;
                  text-align: center
            }

            .c22 {
                  background-color: #ffffff;
                  max-width: 552.2pt;
                  padding: 21.6pt 21.6pt 21.6pt 21.6pt
            }

            .c10 {
                  margin-left: 432pt;
                  text-indent: 36pt
            }

            .c17 {
                  margin-left: 360pt;
                  text-indent: 36pt
            }

            .c15 {
                  margin-left: 396pt;
                  text-indent: 36pt
            }

            .c9 {
                  height: 11pt
            }

            .title {
                  padding-top: 24pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 36pt;
                  padding-bottom: 6pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            .subtitle {
                  padding-top: 18pt;
                  color: #666666;
                  font-size: 24pt;
                  padding-bottom: 4pt;
                  font-family: "Georgia";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  font-style: italic;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            li {
                  color: #000000;
                  font-size: 11pt;
                  font-family: "Calibri"
            }

            p {
                  margin: 0;
                  color: #000000;
                  font-size: 11pt;
                  font-family: "Calibri"
            }

            h1 {
                  padding-top: 24pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 24pt;
                  padding-bottom: 6pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            h2 {
                  padding-top: 18pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 18pt;
                  padding-bottom: 4pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            h3 {
                  padding-top: 14pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 14pt;
                  padding-bottom: 4pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            h4 {
                  padding-top: 12pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 12pt;
                  padding-bottom: 2pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            h5 {
                  padding-top: 11pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 11pt;
                  padding-bottom: 2pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }

            h6 {
                  padding-top: 10pt;
                  color: #000000;
                  font-weight: 700;
                  font-size: 10pt;
                  padding-bottom: 2pt;
                  font-family: "Calibri";
                  line-height: 1.1500000000000001;
                  page-break-after: avoid;
                  orphans: 2;
                  widows: 2;
                  text-align: left
            }
            table{
                  margin: 10px auto;
            }
            table, th, td {
              border: 1px solid black;
              border-collapse: collapse;
            }
            
.text-center{
      text-align: center;
}
      </style>
   </head>
   <body class="c22">
      <div class="print-button">
            <button onclick="window.print();">Print</button>
      </div>
      <span style="position: absolute;left: 46%; font-size: medium;">Customer Copy</span>
      <p class="c7"><span class="c2" style="margin-left:44px;">Tel No : 033-2225 2906&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Fax : 033-2225 7068</span></p>
      <p class="c7"><span class="c2">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;033-2237 4733&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; e &ndash; mail : enfrcb.sswf@gmail.com</span></p>
      <p class="c4"><span class="c13">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</span></p>
      <p class="c4"><span class="c1">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</span></p>
      <p class="c4" style="border-bottom:5px solid"><span class="c3">Share holders &amp; Staff Welfare Fund</span></p>
      <p class="c4 c17"><span class="c12">&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;</span><span class="c5">Date :</span> <strong><?=$booking_date?></strong></p>
      <p class="c14"><span class="c21">Transaction CD :</span><span class="c1">&nbsp;</span></p>
      <p class="c7"><span class="c1">To,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
      <p class="c7"><span class="c3">The Caretaker, </span></p>
      <p class="c7"><span class="c1">E &amp; N.F.RAILWAY COOPERATIVE BANK Share Holder &amp; Staff Welfare</span></p>
      <p class="c7"><span class="c1">Fund Committee Holiday Home, Gour Badsahi Road (Near Fish Market)</span></p>
      <p class="c7"><span class="c19">Puri, Orissa. &nbsp; &nbsp; M- 09090312422</span></p>
      <p class="c11"><span class="c1">Sir,</span></p>
      <p class="c11"><span class="c1">Please allow Mr. /Mrs. </span><strong class="c3"><?=$customer_name?></strong><span class="c1">&nbsp;to occupy Room No./Cottage No. </span><strong class="c3"><?=$room_no?></strong> <span class="c1"> from </span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span> <strong class="c3"><?=$to_date?></strong> <span class="c1"> at <strong><?="$hotel_name at $hotel_city"?></strong>. AC timing 11 a.m 4 p.m &amp; 8 p.m. to 7 a.m check in <strong><?=$checkin_time?></strong> &amp; check out <strong><?=$checkout_time?></strong></span></p>
     
      <p class="c11"><span class="c1">Please allow him to use furniture, beddings, utensils and cookeries &amp; persons (3+1). </span></p>
      <p class="c7" style="padding-top: 20px"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Trustee Member</span></p>
      <p class="c8 c10"><span class="c1"></span></p>
      <p class="c11 c10"><span class="c3">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; CEO</span></p>
      <p class="c7"><span class="c1" style="text-decoration: overline;">Signature of Customer Is attested&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
      <p class="c7"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
      <p class="c7"><span class="c20">&lt;&gt;&lt;&gt;PLEASE CARRY ORIGINAL ID PROOF WITH XEROX COPY.&lt;&gt;&lt;&gt;</span></p>
      
      <p class="c0"><span class="c16">Customer Detail :</span><span class="c1">&nbsp;</span></p>
      <p class="c0"><span class="c1">Name : </span><strong class="c3"><?=$user_name?>; </strong><span class="c1">P.I. :</span><strong class="c3">&nbsp;<?=$pfno?></strong><span class="c1">; Share Folio No : </span><strong class="c3"><?=$share_account_no?>; &nbsp;</strong><span class="c1">L.F.No: </span><span class="c3">______________________</span></p>
      <p class="c0"><span class="c1">Address : <strong><?=$address?></strong></span></p>
      <!-- <p class="c0 c9"><span class="c1"></span></p> -->
      <p class="c0"><span class="c1">Mobile No : </span><strong><?=$sms_mobile?></strong></p>
      <p class="c0"><span class="c1">Contact Person&rsquo;s Name : </span><strong><?=$emergency_contact?></strong></p>
      <p class="c0"><span class="c1">Contact person&rsquo;s Number : </span><strong><?=$emergency_contact_no?></strong></p>


      <!-- <p style="border-bottom:2px dotted; margin-bottom: 10px"></p> -->


      <div class="page_break">
            
            <span style="position: absolute;left: 46%; font-size: medium;">Office Copy</span>
            <p class="c7"><span class="c2" style="margin-left:44px;">Tel No : 033-2225 2906&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; Fax : 033-2225 7068</span></p>
            <p class="c7"><span class="c2">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;033-2237 4733&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; e &ndash; mail : enfrcb.sswf@gmail.com</span></p>
            <p class="c4"><span class="c13">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</span></p>
            <p class="c4"><span class="c1">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</span></p>
            <p class="c4" style="border-bottom:5px solid"><span class="c3">Share holders &amp; Staff Welfare Fund</span></p>
            <p class="c4 c17"><span class="c12">&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;&nbsp; &nbsp; &nbsp;</span><span class="c5">Date :</span> <strong><?=$booking_date?></strong></p>
            <p class="c14"><span class="c21">Transaction CD :</span><span class="c1">&nbsp;</span></p>
            <p class="c7"><span class="c1">To,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
            <p class="c7"><span class="c3">The Caretaker, </span></p>
            <p class="c7"><span class="c1">E &amp; N.F.RAILWAY COOPERATIVE BANK Share Holder &amp; Staff Welfare</span></p>
            <p class="c7"><span class="c1">Fund Committee Holiday Home, Gour Badsahi Road (Near Fish Market)</span></p>
            <p class="c7"><span class="c19">Puri, Orissa. &nbsp; &nbsp; M- 09090312422</span></p>
            <p class="c11"><span class="c1">Sir,</span></p>
            <p class="c11"><span class="c1">Please allow Mr. /Mrs. </span><strong class="c3"><?=$customer_name?></strong><span class="c1">&nbsp;to occupy Room No./Cottage No. </span><strong class="c3"><?=$room_no?></strong> <span class="c1"> from </span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span> <strong class="c3"><?=$to_date?></strong> <span class="c1"> at <strong><?="$hotel_name at $hotel_city"?></strong>. AC timing 11 a.m 4 p.m &amp; 8 p.m. to 7 a.m check in <strong><?=$checkin_time?></strong> &amp; check out <strong><?=$checkout_time?></strong></span></p>
                  
            <p class="c11"><span class="c1">Please allow him to use furniture, beddings, utensils and cookeries &amp; persons (3+1). </span></p>
            <p class="c7" style="padding-top: 20px"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Trustee Member</span></p>
            <p class="c8 c10"><span class="c1"></span></p>
            <p class="c11 c10"><span class="c3">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; CEO</span></p>
            <p class="c7"><span class="c1" style="text-decoration: overline;">Signature of Customer Is attested&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
            <p class="c7"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
            <p class="c7"><span class="c20">&lt;&gt;&lt;&gt;PLEASE CARRY ORIGINAL ID PROOF WITH XEROX COPY.&lt;&gt;&lt;&gt;</span></p>
            
            <p class="c0"><span class="c16">Customer Detail :</span><span class="c1">&nbsp;</span></p>
            <p class="c0"><span class="c1">Name : </span><strong class="c3"><?=$user_name?>; </strong><span class="c1">P.I. :</span><strong class="c3">&nbsp;<?=$pfno?></strong><span class="c1">; Share Folio No : </span><strong class="c3"><?=$share_account_no?>; &nbsp;</strong><span class="c1">L.F.No: </span><span class="c3">______________________</span></p>
            <p class="c0"><span class="c1">Address : <strong><?=$address?></strong></span></p>
            
            <p class="c0"><span class="c1">Mobile No : </span><strong><?=$sms_mobile?></strong></p>
            <p class="c0"><span class="c1">Contact Person&rsquo;s Name : </span><strong><?=$emergency_contact?></strong></p>
            <p class="c0"><span class="c1">Contact person&rsquo;s Number : </span><strong><?=$emergency_contact_no?></strong></p>
      </div>
      

      <!-- <p style="border-bottom:2px dotted; margin-bottom: 50px"></p> -->
     <div class="page_break">
      <p class="c14" ><span class="c21">Booking Ref No.:</span> <strong><?=$booking_ref?></strong><span class="c1">&nbsp;</span></p>
      <p class="c14" style="margin-left: 315px;"><span class="c21">Transaction CD :</span><span class="c1">&nbsp;</span></p>
      <p class="c7"><span class="c1">To,&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</span></p>
      <p class="c7"><span class="c3">The Chief Executive Officer, </span></p>
      <p class="c7"><span class="c1">E &amp; N.F.RAILWAY COOPERATIVE BANK Staff Welfare Fund</span></p>
      <p class="c7"><span class="c1">34 A&B Sashi Bhusan Dey Street, Kolkata -700012</span></p>
      <p class="c11"><span class="c1">Sir,</span></p>
      <p class="c11"><span class="c1">This is to inform you that the borrower Mr. /Mrs. </span><strong class="c3"><?=$customer_name?></strong><span class="c1">&nbsp;has availed the room no. </span><strong class="c3"><?=$room_no?></strong> <span class="c1"> from </span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span> <strong class="c3"><?=$to_date?></strong>. Status of the room are as follows.</p>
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

      <p class="c11"><span class="c1">Total security deposit taken at the time of booking is </span><strong class="c3"><?=$caution_money?></strong></p>
      <p class="c7" style="padding-top: 20px"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Yours faithfully</span></p>
      <br>
      <br>
      <br>
      <br>
      <p class="c7" style="padding-top: 20px"><span class="c1">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Caretaker</span></p>
<br>
      <br>
      <br>
      <br>
      <p class="c11"><span class="c1">N.B : This portion must be submitted to the booking clerk for refund of security deposit duly
singed by care taker,</span></p>
</div>
      <div class="print-button">
            <button onclick="window.print();">Print</button>
      </div>
   </body>
   <script type="text/javascript">
         window.print();
   </script>
</html>