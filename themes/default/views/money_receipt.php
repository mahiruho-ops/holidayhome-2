<html>
   <head>
      <meta content="text/html; charset=UTF-8" http-equiv="content-type">
      <base href="<?= site_url() ?>"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Money Receipt - HolidayHome</title>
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
                  padding: 0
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
                  font-style: italic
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
                  line-height: 1.0;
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
            .money-receipt{
                  margin-top: 11px;
                  border-bottom: 4px solid;
                  padding-bottom: 4px;
            }
            .money-receipt>span{
                  font-size: 27px;
                font-weight: bold;
                border: 4px solid;
                padding: 0px 7px;
                background: #BFBFBF;
                border-radius: 7px;
            }
            @media Print{
                 /* body{
                        margin:20% auto;
                  }*/
                  .print-button, .no-print{
                        display: none;
                  }

            }
      </style>
   </head>
   <body class="c22">
      <div class="print-button">
            <button onclick="window.print();">Print</button>
      </div>
      <span style="position: absolute;left: 46%; font-size: medium;">Customer Copy</span>
      <p class="c7"><span class="c2">Tel No : 033-2225 2906&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Fax : 033-2225 7068</span></p>
      <p class="c7"><span class="c2">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;033-2237 4733&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; e &ndash; mail : enfrcb.sswf@gmail.com</span></p>
      <p class="c4"><span class="c13">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</span></p>
      <p class="c4"><span class="c1">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</span></p>
      <p class="c4"><span class="c3">Share holders &amp; Staff Welfare Fund</span></p>
      <p class="c4 money-receipt"><span>Money receipt for <?=$hotel_name?> at <?=$hotel_city?></span></p>
      <p class="c4 c9"><span class="c1"></span></p>
      <p class="c0"><span class="c1">Receipt No :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; Date : <strong><?=$booking_date?></strong></span></p>
      <p class="c0"><span class="c1">Transaction CD : </span></p>
      <p class="c6"><span class="c1">Received from Sri /Sm. &nbsp;</span><strong class="c3"><?=$user_name?></strong><span class="c1">&nbsp;sum of Rupees </span><strong class="c3"><?=$amount?>/- </strong><span class="c1">&nbsp;in</span><strong> <?=$mode?></strong><span class="c1">, &nbsp;against the booking of </span><span class="c1">Room no &nbsp;</span><strong class="c3"><?=$room_no?> </strong><span class="c1">at </span><strong><?=$hotel_name?></strong><span class="c1">&nbsp;from &nbsp;</span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span><strong class="c3"><?=$to_date?> &nbsp;</strong><span class="c1">as </span><span class="c3">accommodation charges and caution money.</span></p>
      <br>
      <p class="c7"><span class="c18">Rs. : </span><strong><?=$amount_in_words?></strong></p>
      <p style="text-align: right; font-weight: bold;">DEALING ASSISTANT</p>


      <p style="border-bottom:2px dotted; margin: 75px 0 100px;" class="no-print"></p>
      <div class="page_break">
            <br>
            <br>
            <span style="position: absolute;left: 46%; font-size: medium;">Office Copy</span>
            <p class="c7"><span class="c2">Tel No : 033-2225 2906&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;Fax : 033-2225 7068</span></p>
            <p class="c7"><span class="c2">&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;033-2237 4733&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; &nbsp; e &ndash; mail : enfrcb.sswf@gmail.com</span></p>
            <p class="c4"><span class="c13">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</span></p>
            <p class="c4"><span class="c1">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</span></p>
            <p class="c4"><span class="c3">Share holders &amp; Staff Welfare Fund</span></p>
            <p class="c4 money-receipt"><span>Money receipt for <?=$hotel_name?> at <?=$hotel_city?></span></p>
            <p class="c4 c9"><span class="c1"></span></p>
            <p class="c0"><span class="c1">Receipt No :&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp; &nbsp; &nbsp; &nbsp; Date : <strong><?=$booking_date?></strong></span></p>
            <p class="c0"><span class="c1">Transaction CD : </span></p>
            <p class="c6"><span class="c1">Received from Sri /Sm. &nbsp;</span><strong class="c3"><?=$user_name?></strong><span class="c1">&nbsp;sum of Rupees </span><strong class="c3"><?=$amount?>/- </strong><span class="c1">&nbsp;in</span><strong> <?=$mode?></strong><span class="c1">, &nbsp;against the booking of </span><span class="c1">Room no &nbsp;</span><strong class="c3"><?=$room_no?> </strong><span class="c1">at </span><strong><?=$hotel_name?></strong><span class="c1">&nbsp;from &nbsp;</span><strong class="c3"><?=$from_date?></strong><span class="c1">&nbsp;to </span><strong class="c3"><?=$to_date?> &nbsp;</strong><span class="c1">as </span><span class="c3">accommodation charges and caution money.</span></p>
            <br>
            <p class="c7"><span class="c18">Rs. : </span><strong><?=$amount_in_words?></strong></p>
            <p style="text-align: right; font-weight: bold;">DEALING ASSISTANT</p>
      </div>
       <div class="print-button">
                  <button onclick="window.print();">Print</button>
      </div>
      </body>
      <script type="text/javascript">
         window.print();
   </script>
</html>