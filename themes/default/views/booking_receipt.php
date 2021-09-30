<html>
   <head>
      
      <meta content="text/html; charset=UTF-8" http-equiv="content-type">
      <base href="<?= site_url() ?>"/>
      <meta name="viewport" content="width=device-width, initial-scale=1.0"/>
      <title>Booking Receipt - HolidayHome</title>
      <link rel="shortcut icon" href="<?= $this->data['assets'] ?>images/favicon.ico"/>
      <style type="text/css">
         @import url('https://themes.googleusercontent.com/fonts/css?kit=fpjTOVmNbO4Lz34iLyptLVumN3ATOVc2BoeDKcwJhFSBlbkwC-ttS3ymLGrmfXwSdapAe-bOKhAnBD_9Bm-1pg');
         @page {
                size: A4;
                margin: 15px 10px;
            }


           /* .page_break {
    page-break-before: always;
    page-break-after: always;
    
    }*/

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
             table td,
            table th {
                  padding: 5px;
            }
            
         ol.lst-kix_list_7-0 {
            list-style-type: none
         }

         .lst-kix_list_2-1>li {
            counter-increment: lst-ctn-kix_list_2-1
         }

         ol.lst-kix_list_9-0.start {
            counter-reset: lst-ctn-kix_list_9-0 0
         }

         .lst-kix_list_6-1>li {
            counter-increment: lst-ctn-kix_list_6-1
         }

         ol.lst-kix_list_7-4.start {
            counter-reset: lst-ctn-kix_list_7-4 0
         }

         .lst-kix_list_5-0>li {
            counter-increment: lst-ctn-kix_list_5-0
         }

         .lst-kix_list_9-0>li {
            counter-increment: lst-ctn-kix_list_9-0
         }

         ol.lst-kix_list_2-3.start {
            counter-reset: lst-ctn-kix_list_2-3 0
         }

         ol.lst-kix_list_7-5 {
            list-style-type: none
         }

         ol.lst-kix_list_7-6 {
            list-style-type: none
         }

         ol.lst-kix_list_7-7 {
            list-style-type: none
         }

         ol.lst-kix_list_7-8 {
            list-style-type: none
         }

         ol.lst-kix_list_7-1 {
            list-style-type: none
         }

         ol.lst-kix_list_7-2 {
            list-style-type: none
         }

         ol.lst-kix_list_11-8.start {
            counter-reset: lst-ctn-kix_list_11-8 0
         }

         ol.lst-kix_list_7-3 {
            list-style-type: none
         }

         ol.lst-kix_list_7-4 {
            list-style-type: none
         }

         ol.lst-kix_list_5-3.start {
            counter-reset: lst-ctn-kix_list_5-3 0
         }

         ol.lst-kix_list_12-0.start {
            counter-reset: lst-ctn-kix_list_12-0 0
         }

         .lst-kix_list_4-3>li {
            counter-increment: lst-ctn-kix_list_4-3
         }

         ol.lst-kix_list_3-7.start {
            counter-reset: lst-ctn-kix_list_3-7 0
         }

         ol.lst-kix_list_8-8.start {
            counter-reset: lst-ctn-kix_list_8-8 0
         }

         .lst-kix_list_3-2>li {
            counter-increment: lst-ctn-kix_list_3-2
         }

         ol.lst-kix_list_10-4.start {
            counter-reset: lst-ctn-kix_list_10-4 0
         }

         .lst-kix_list_7-2>li {
            counter-increment: lst-ctn-kix_list_7-2
         }

         .lst-kix_list_5-0>li:before {
            content: "" counter(lst-ctn-kix_list_5-0, decimal) ") "
         }

         ol.lst-kix_list_6-0 {
            list-style-type: none
         }

         ol.lst-kix_list_6-1 {
            list-style-type: none
         }

         .lst-kix_list_5-4>li {
            counter-increment: lst-ctn-kix_list_5-4
         }

         .lst-kix_list_1-4>li {
            counter-increment: lst-ctn-kix_list_1-4
         }

         ol.lst-kix_list_1-6.start {
            counter-reset: lst-ctn-kix_list_1-6 0
         }

         .lst-kix_list_5-3>li:before {
            content: "" counter(lst-ctn-kix_list_5-3, decimal) ". "
         }

         ol.lst-kix_list_9-5.start {
            counter-reset: lst-ctn-kix_list_9-5 0
         }

         .lst-kix_list_5-2>li:before {
            content: "" counter(lst-ctn-kix_list_5-2, lower-roman) ". "
         }

         .lst-kix_list_8-3>li {
            counter-increment: lst-ctn-kix_list_8-3
         }

         .lst-kix_list_5-1>li:before {
            content: "" counter(lst-ctn-kix_list_5-1, lower-latin) ". "
         }

         .lst-kix_list_5-7>li:before {
            content: "" counter(lst-ctn-kix_list_5-7, lower-latin) ". "
         }

         .lst-kix_list_5-6>li:before {
            content: "" counter(lst-ctn-kix_list_5-6, decimal) ". "
         }

         .lst-kix_list_5-8>li:before {
            content: "" counter(lst-ctn-kix_list_5-8, lower-roman) ". "
         }

         .lst-kix_list_9-4>li {
            counter-increment: lst-ctn-kix_list_9-4
         }

         ol.lst-kix_list_6-6 {
            list-style-type: none
         }

         ol.lst-kix_list_6-7 {
            list-style-type: none
         }

         .lst-kix_list_5-4>li:before {
            content: "" counter(lst-ctn-kix_list_5-4, lower-latin) ". "
         }

         ol.lst-kix_list_6-8 {
            list-style-type: none
         }

         .lst-kix_list_5-5>li:before {
            content: "" counter(lst-ctn-kix_list_5-5, lower-roman) ". "
         }

         ol.lst-kix_list_6-2 {
            list-style-type: none
         }

         ol.lst-kix_list_6-3 {
            list-style-type: none
         }

         ol.lst-kix_list_6-4 {
            list-style-type: none
         }

         ol.lst-kix_list_6-5 {
            list-style-type: none
         }

         ol.lst-kix_list_12-5.start {
            counter-reset: lst-ctn-kix_list_12-5 0
         }

         .lst-kix_list_6-1>li:before {
            content: "" counter(lst-ctn-kix_list_6-1, lower-latin) ". "
         }

         .lst-kix_list_6-3>li:before {
            content: "" counter(lst-ctn-kix_list_6-3, decimal) ". "
         }

         .lst-kix_list_6-5>li {
            counter-increment: lst-ctn-kix_list_6-5
         }

         .lst-kix_list_6-8>li {
            counter-increment: lst-ctn-kix_list_6-8
         }

         .lst-kix_list_6-0>li:before {
            content: "" counter(lst-ctn-kix_list_6-0, decimal) ") "
         }

         .lst-kix_list_6-4>li:before {
            content: "" counter(lst-ctn-kix_list_6-4, lower-latin) ". "
         }

         .lst-kix_list_3-6>li {
            counter-increment: lst-ctn-kix_list_3-6
         }

         .lst-kix_list_6-2>li:before {
            content: "" counter(lst-ctn-kix_list_6-2, lower-roman) ". "
         }

         .lst-kix_list_2-5>li {
            counter-increment: lst-ctn-kix_list_2-5
         }

         .lst-kix_list_2-8>li {
            counter-increment: lst-ctn-kix_list_2-8
         }

         ol.lst-kix_list_3-2.start {
            counter-reset: lst-ctn-kix_list_3-2 0
         }

         .lst-kix_list_6-8>li:before {
            content: "" counter(lst-ctn-kix_list_6-8, lower-roman) ". "
         }

         .lst-kix_list_6-5>li:before {
            content: "" counter(lst-ctn-kix_list_6-5, lower-roman) ". "
         }

         .lst-kix_list_6-7>li:before {
            content: "" counter(lst-ctn-kix_list_6-7, lower-latin) ". "
         }

         .lst-kix_list_6-6>li:before {
            content: "" counter(lst-ctn-kix_list_6-6, decimal) ". "
         }

         ol.lst-kix_list_10-6.start {
            counter-reset: lst-ctn-kix_list_10-6 0
         }

         .lst-kix_list_7-4>li:before {
            content: "" counter(lst-ctn-kix_list_7-4, lower-latin) ". "
         }

         .lst-kix_list_7-6>li:before {
            content: "" counter(lst-ctn-kix_list_7-6, decimal) ". "
         }

         ol.lst-kix_list_6-2.start {
            counter-reset: lst-ctn-kix_list_6-2 0
         }

         .lst-kix_list_7-2>li:before {
            content: "" counter(lst-ctn-kix_list_7-2, lower-roman) ". "
         }

         .lst-kix_list_7-6>li {
            counter-increment: lst-ctn-kix_list_7-6
         }

         .lst-kix_list_8-6>li {
            counter-increment: lst-ctn-kix_list_8-6
         }

         .lst-kix_list_12-6>li {
            counter-increment: lst-ctn-kix_list_12-6
         }

         ol.lst-kix_list_4-6.start {
            counter-reset: lst-ctn-kix_list_4-6 0
         }

         ol.lst-kix_list_9-7 {
            list-style-type: none
         }

         ol.lst-kix_list_9-8 {
            list-style-type: none
         }

         ol.lst-kix_list_3-0.start {
            counter-reset: lst-ctn-kix_list_3-0 0
         }

         ol.lst-kix_list_9-3 {
            list-style-type: none
         }

         ol.lst-kix_list_9-4 {
            list-style-type: none
         }

         .lst-kix_list_5-7>li {
            counter-increment: lst-ctn-kix_list_5-7
         }

         ol.lst-kix_list_9-5 {
            list-style-type: none
         }

         .lst-kix_list_7-8>li:before {
            content: "" counter(lst-ctn-kix_list_7-8, lower-roman) ". "
         }

         ol.lst-kix_list_9-6 {
            list-style-type: none
         }

         .lst-kix_list_4-7>li {
            counter-increment: lst-ctn-kix_list_4-7
         }

         ol.lst-kix_list_9-0 {
            list-style-type: none
         }

         ol.lst-kix_list_9-1 {
            list-style-type: none
         }

         ol.lst-kix_list_9-2 {
            list-style-type: none
         }

         ol.lst-kix_list_2-5.start {
            counter-reset: lst-ctn-kix_list_2-5 0
         }

         .lst-kix_list_9-8>li {
            counter-increment: lst-ctn-kix_list_9-8
         }

         .lst-kix_list_4-1>li:before {
            content: "" counter(lst-ctn-kix_list_4-1, lower-latin) ". "
         }

         .lst-kix_list_4-3>li:before {
            content: "" counter(lst-ctn-kix_list_4-3, decimal) ". "
         }

         .lst-kix_list_4-5>li:before {
            content: "" counter(lst-ctn-kix_list_4-5, lower-roman) ". "
         }

         .lst-kix_list_1-8>li {
            counter-increment: lst-ctn-kix_list_1-8
         }

         .lst-kix_list_10-5>li {
            counter-increment: lst-ctn-kix_list_10-5
         }

         ol.lst-kix_list_1-4.start {
            counter-reset: lst-ctn-kix_list_1-4 0
         }

         .lst-kix_list_3-5>li {
            counter-increment: lst-ctn-kix_list_3-5
         }

         ol.lst-kix_list_1-1.start {
            counter-reset: lst-ctn-kix_list_1-1 0
         }

         ol.lst-kix_list_4-4.start {
            counter-reset: lst-ctn-kix_list_4-4 0
         }

         .lst-kix_list_6-4>li {
            counter-increment: lst-ctn-kix_list_6-4
         }

         ol.lst-kix_list_9-2.start {
            counter-reset: lst-ctn-kix_list_9-2 0
         }

         .lst-kix_list_9-3>li {
            counter-increment: lst-ctn-kix_list_9-3
         }

         .lst-kix_list_11-2>li {
            counter-increment: lst-ctn-kix_list_11-2
         }

         ol.lst-kix_list_2-8.start {
            counter-reset: lst-ctn-kix_list_2-8 0
         }

         ol.lst-kix_list_8-8 {
            list-style-type: none
         }

         .lst-kix_list_12-3>li:before {
            content: "" counter(lst-ctn-kix_list_12-3, decimal) ". "
         }

         ol.lst-kix_list_7-6.start {
            counter-reset: lst-ctn-kix_list_7-6 0
         }

         ol.lst-kix_list_8-4 {
            list-style-type: none
         }

         .lst-kix_list_12-1>li:before {
            content: "" counter(lst-ctn-kix_list_12-1, lower-latin) ". "
         }

         ol.lst-kix_list_8-5 {
            list-style-type: none
         }

         ol.lst-kix_list_8-6 {
            list-style-type: none
         }

         ol.lst-kix_list_8-7 {
            list-style-type: none
         }

         ol.lst-kix_list_8-0 {
            list-style-type: none
         }

         ol.lst-kix_list_8-1 {
            list-style-type: none
         }

         ol.lst-kix_list_8-2 {
            list-style-type: none
         }

         ol.lst-kix_list_8-3 {
            list-style-type: none
         }

         .lst-kix_list_10-4>li {
            counter-increment: lst-ctn-kix_list_10-4
         }

         ol.lst-kix_list_5-8.start {
            counter-reset: lst-ctn-kix_list_5-8 0
         }

         .lst-kix_list_1-3>li {
            counter-increment: lst-ctn-kix_list_1-3
         }

         .lst-kix_list_12-5>li:before {
            content: "" counter(lst-ctn-kix_list_12-5, lower-roman) ". "
         }

         ol.lst-kix_list_12-2.start {
            counter-reset: lst-ctn-kix_list_12-2 0
         }

         .lst-kix_list_12-7>li:before {
            content: "" counter(lst-ctn-kix_list_12-7, lower-latin) ". "
         }

         ol.lst-kix_list_6-0.start {
            counter-reset: lst-ctn-kix_list_6-0 0
         }

         .lst-kix_list_4-2>li {
            counter-increment: lst-ctn-kix_list_4-2
         }

         ol.lst-kix_list_3-1 {
            list-style-type: none
         }

         ol.lst-kix_list_3-2 {
            list-style-type: none
         }

         ol.lst-kix_list_3-3 {
            list-style-type: none
         }

         ol.lst-kix_list_3-4.start {
            counter-reset: lst-ctn-kix_list_3-4 0
         }

         .lst-kix_list_5-1>li {
            counter-increment: lst-ctn-kix_list_5-1
         }

         ol.lst-kix_list_3-4 {
            list-style-type: none
         }

         ol.lst-kix_list_3-0 {
            list-style-type: none
         }

         ol.lst-kix_list_11-6 {
            list-style-type: none
         }

         ol.lst-kix_list_11-7 {
            list-style-type: none
         }

         ol.lst-kix_list_11-8 {
            list-style-type: none
         }

         .lst-kix_list_1-1>li {
            counter-increment: lst-ctn-kix_list_1-1
         }

         .lst-kix_list_7-1>li {
            counter-increment: lst-ctn-kix_list_7-1
         }

         ol.lst-kix_list_11-2 {
            list-style-type: none
         }

         ol.lst-kix_list_11-3 {
            list-style-type: none
         }

         ol.lst-kix_list_2-6.start {
            counter-reset: lst-ctn-kix_list_2-6 0
         }

         .lst-kix_list_3-0>li:before {
            content: "" counter(lst-ctn-kix_list_3-0, decimal) ") "
         }

         ol.lst-kix_list_11-4 {
            list-style-type: none
         }

         ol.lst-kix_list_11-5 {
            list-style-type: none
         }

         ol.lst-kix_list_11-0 {
            list-style-type: none
         }

         ol.lst-kix_list_11-1 {
            list-style-type: none
         }

         .lst-kix_list_4-0>li {
            counter-increment: lst-ctn-kix_list_4-0
         }

         .lst-kix_list_8-0>li {
            counter-increment: lst-ctn-kix_list_8-0
         }

         .lst-kix_list_10-0>li {
            counter-increment: lst-ctn-kix_list_10-0
         }

         .lst-kix_list_3-4>li:before {
            content: "" counter(lst-ctn-kix_list_3-4, lower-latin) ". "
         }

         .lst-kix_list_3-3>li:before {
            content: "" counter(lst-ctn-kix_list_3-3, decimal) ". "
         }

         ol.lst-kix_list_3-5 {
            list-style-type: none
         }

         ol.lst-kix_list_3-6 {
            list-style-type: none
         }

         .lst-kix_list_8-0>li:before {
            content: "" counter(lst-ctn-kix_list_8-0, decimal) ". "
         }

         ol.lst-kix_list_3-7 {
            list-style-type: none
         }

         ol.lst-kix_list_3-8 {
            list-style-type: none
         }

         .lst-kix_list_8-7>li:before {
            content: "" counter(lst-ctn-kix_list_8-7, lower-latin) ". "
         }

         .lst-kix_list_3-8>li:before {
            content: "" counter(lst-ctn-kix_list_3-8, lower-roman) ". "
         }

         ol.lst-kix_list_10-7.start {
            counter-reset: lst-ctn-kix_list_10-7 0
         }

         .lst-kix_list_8-3>li:before {
            content: "" counter(lst-ctn-kix_list_8-3, decimal) ". "
         }

         .lst-kix_list_3-7>li:before {
            content: "" counter(lst-ctn-kix_list_3-7, lower-latin) ". "
         }

         .lst-kix_list_8-4>li:before {
            content: "" counter(lst-ctn-kix_list_8-4, lower-latin) ". "
         }

         .lst-kix_list_10-2>li {
            counter-increment: lst-ctn-kix_list_10-2
         }

         ol.lst-kix_list_8-5.start {
            counter-reset: lst-ctn-kix_list_8-5 0
         }

         .lst-kix_list_11-1>li:before {
            content: "" counter(lst-ctn-kix_list_11-1, lower-latin) ". "
         }

         .lst-kix_list_11-0>li:before {
            content: "" counter(lst-ctn-kix_list_11-0, decimal) ") "
         }

         ol.lst-kix_list_9-3.start {
            counter-reset: lst-ctn-kix_list_9-3 0
         }

         .lst-kix_list_8-8>li:before {
            content: "" counter(lst-ctn-kix_list_8-8, lower-roman) ". "
         }

         ol.lst-kix_list_2-2 {
            list-style-type: none
         }

         ol.lst-kix_list_2-3 {
            list-style-type: none
         }

         ol.lst-kix_list_2-4 {
            list-style-type: none
         }

         ol.lst-kix_list_7-2.start {
            counter-reset: lst-ctn-kix_list_7-2 0
         }

         ol.lst-kix_list_2-5 {
            list-style-type: none
         }

         ol.lst-kix_list_2-0 {
            list-style-type: none
         }

         ol.lst-kix_list_2-1 {
            list-style-type: none
         }

         .lst-kix_list_4-8>li:before {
            content: "" counter(lst-ctn-kix_list_4-8, lower-roman) ". "
         }

         ol.lst-kix_list_12-5 {
            list-style-type: none
         }

         ol.lst-kix_list_12-6 {
            list-style-type: none
         }

         .lst-kix_list_4-7>li:before {
            content: "" counter(lst-ctn-kix_list_4-7, lower-latin) ". "
         }

         ol.lst-kix_list_12-7 {
            list-style-type: none
         }

         ol.lst-kix_list_12-8 {
            list-style-type: none
         }

         ol.lst-kix_list_12-1 {
            list-style-type: none
         }

         ol.lst-kix_list_12-2 {
            list-style-type: none
         }

         ol.lst-kix_list_12-3 {
            list-style-type: none
         }

         ol.lst-kix_list_12-4 {
            list-style-type: none
         }

         ol.lst-kix_list_12-0 {
            list-style-type: none
         }

         ol.lst-kix_list_4-8.start {
            counter-reset: lst-ctn-kix_list_4-8 0
         }

         .lst-kix_list_8-4>li {
            counter-increment: lst-ctn-kix_list_8-4
         }

         ol.lst-kix_list_3-3.start {
            counter-reset: lst-ctn-kix_list_3-3 0
         }

         ol.lst-kix_list_10-8.start {
            counter-reset: lst-ctn-kix_list_10-8 0
         }

         ol.lst-kix_list_2-6 {
            list-style-type: none
         }

         ol.lst-kix_list_2-7 {
            list-style-type: none
         }

         ol.lst-kix_list_2-8 {
            list-style-type: none
         }

         .lst-kix_list_11-3>li {
            counter-increment: lst-ctn-kix_list_11-3
         }

         ol.lst-kix_list_7-1.start {
            counter-reset: lst-ctn-kix_list_7-1 0
         }

         ol.lst-kix_list_8-6.start {
            counter-reset: lst-ctn-kix_list_8-6 0
         }

         ol.lst-kix_list_8-0.start {
            counter-reset: lst-ctn-kix_list_8-0 0
         }

         .lst-kix_list_7-0>li:before {
            content: "" counter(lst-ctn-kix_list_7-0, decimal) ") "
         }

         .lst-kix_list_2-2>li {
            counter-increment: lst-ctn-kix_list_2-2
         }

         ol.lst-kix_list_4-7.start {
            counter-reset: lst-ctn-kix_list_4-7 0
         }

         ol.lst-kix_list_5-0 {
            list-style-type: none
         }

         .lst-kix_list_3-7>li {
            counter-increment: lst-ctn-kix_list_3-7
         }

         ol.lst-kix_list_5-1 {
            list-style-type: none
         }

         ol.lst-kix_list_9-7.start {
            counter-reset: lst-ctn-kix_list_9-7 0
         }

         ol.lst-kix_list_5-2 {
            list-style-type: none
         }

         .lst-kix_list_2-4>li:before {
            content: "" counter(lst-ctn-kix_list_2-4, lower-latin) ". "
         }

         .lst-kix_list_2-8>li:before {
            content: "" counter(lst-ctn-kix_list_2-8, lower-roman) ". "
         }

         .lst-kix_list_6-6>li {
            counter-increment: lst-ctn-kix_list_6-6
         }

         .lst-kix_list_7-3>li:before {
            content: "" counter(lst-ctn-kix_list_7-3, decimal) ". "
         }

         .lst-kix_list_10-0>li:before {
            content: "" counter(lst-ctn-kix_list_10-0, decimal) ") "
         }

         .lst-kix_list_9-7>li {
            counter-increment: lst-ctn-kix_list_9-7
         }

         ol.lst-kix_list_5-7 {
            list-style-type: none
         }

         ol.lst-kix_list_5-8 {
            list-style-type: none
         }

         ol.lst-kix_list_5-3 {
            list-style-type: none
         }

         .lst-kix_list_8-7>li {
            counter-increment: lst-ctn-kix_list_8-7
         }

         ol.lst-kix_list_5-4 {
            list-style-type: none
         }

         ol.lst-kix_list_3-8.start {
            counter-reset: lst-ctn-kix_list_3-8 0
         }

         ol.lst-kix_list_5-5 {
            list-style-type: none
         }

         ol.lst-kix_list_5-6 {
            list-style-type: none
         }

         .lst-kix_list_7-7>li:before {
            content: "" counter(lst-ctn-kix_list_7-7, lower-latin) ". "
         }

         ol.lst-kix_list_8-1.start {
            counter-reset: lst-ctn-kix_list_8-1 0
         }

         .lst-kix_list_9-5>li {
            counter-increment: lst-ctn-kix_list_9-5
         }

         .lst-kix_list_5-8>li {
            counter-increment: lst-ctn-kix_list_5-8
         }

         .lst-kix_list_10-4>li:before {
            content: "" counter(lst-ctn-kix_list_10-4, lower-latin) ". "
         }

         .lst-kix_list_10-8>li:before {
            content: "" counter(lst-ctn-kix_list_10-8, lower-roman) ". "
         }

         .lst-kix_list_4-0>li:before {
            content: "" counter(lst-ctn-kix_list_4-0, decimal) ") "
         }

         .lst-kix_list_4-4>li:before {
            content: "" counter(lst-ctn-kix_list_4-4, lower-latin) ". "
         }

         ol.lst-kix_list_2-2.start {
            counter-reset: lst-ctn-kix_list_2-2 0
         }

         .lst-kix_list_9-3>li:before {
            content: "" counter(lst-ctn-kix_list_9-3, decimal) ". "
         }

         ol.lst-kix_list_7-0.start {
            counter-reset: lst-ctn-kix_list_7-0 0
         }

         .lst-kix_list_12-8>li {
            counter-increment: lst-ctn-kix_list_12-8
         }

         ol.lst-kix_list_4-0 {
            list-style-type: none
         }

         ol.lst-kix_list_4-1 {
            list-style-type: none
         }

         ol.lst-kix_list_4-2 {
            list-style-type: none
         }

         ol.lst-kix_list_4-3 {
            list-style-type: none
         }

         .lst-kix_list_9-7>li:before {
            content: "" counter(lst-ctn-kix_list_9-7, lower-latin) ". "
         }

         .lst-kix_list_2-4>li {
            counter-increment: lst-ctn-kix_list_2-4
         }

         ol.lst-kix_list_3-6.start {
            counter-reset: lst-ctn-kix_list_3-6 0
         }

         .lst-kix_list_11-4>li:before {
            content: "" counter(lst-ctn-kix_list_11-4, lower-latin) ". "
         }

         .lst-kix_list_12-4>li:before {
            content: "" counter(lst-ctn-kix_list_12-4, lower-latin) ". "
         }

         .lst-kix_list_5-3>li {
            counter-increment: lst-ctn-kix_list_5-3
         }

         ol.lst-kix_list_4-8 {
            list-style-type: none
         }

         .lst-kix_list_7-4>li {
            counter-increment: lst-ctn-kix_list_7-4
         }

         .lst-kix_list_1-0>li:before {
            content: "" counter(lst-ctn-kix_list_1-0, decimal) ") "
         }

         ol.lst-kix_list_4-4 {
            list-style-type: none
         }

         .lst-kix_list_11-8>li:before {
            content: "" counter(lst-ctn-kix_list_11-8, lower-roman) ". "
         }

         .lst-kix_list_12-3>li {
            counter-increment: lst-ctn-kix_list_12-3
         }

         ol.lst-kix_list_4-5 {
            list-style-type: none
         }

         ol.lst-kix_list_2-0.start {
            counter-reset: lst-ctn-kix_list_2-0 0
         }

         ol.lst-kix_list_4-6 {
            list-style-type: none
         }

         .lst-kix_list_12-0>li:before {
            content: "" counter(lst-ctn-kix_list_12-0, decimal) ") "
         }

         ol.lst-kix_list_4-7 {
            list-style-type: none
         }

         ol.lst-kix_list_8-4.start {
            counter-reset: lst-ctn-kix_list_8-4 0
         }

         .lst-kix_list_1-4>li:before {
            content: "" counter(lst-ctn-kix_list_1-4, lower-latin) ". "
         }

         ol.lst-kix_list_3-5.start {
            counter-reset: lst-ctn-kix_list_3-5 0
         }

         .lst-kix_list_1-6>li {
            counter-increment: lst-ctn-kix_list_1-6
         }

         .lst-kix_list_10-7>li {
            counter-increment: lst-ctn-kix_list_10-7
         }

         .lst-kix_list_2-0>li:before {
            content: "" counter(lst-ctn-kix_list_2-0, decimal) ") "
         }

         ol.lst-kix_list_2-1.start {
            counter-reset: lst-ctn-kix_list_2-1 0
         }

         ol.lst-kix_list_8-3.start {
            counter-reset: lst-ctn-kix_list_8-3 0
         }

         .lst-kix_list_11-5>li {
            counter-increment: lst-ctn-kix_list_11-5
         }

         .lst-kix_list_4-5>li {
            counter-increment: lst-ctn-kix_list_4-5
         }

         ol.lst-kix_list_9-8.start {
            counter-reset: lst-ctn-kix_list_9-8 0
         }

         .lst-kix_list_1-8>li:before {
            content: "" counter(lst-ctn-kix_list_1-8, lower-roman) ". "
         }

         .lst-kix_list_12-8>li:before {
            content: "" counter(lst-ctn-kix_list_12-8, lower-roman) ". "
         }

         .lst-kix_list_8-2>li {
            counter-increment: lst-ctn-kix_list_8-2
         }

         .lst-kix_list_4-1>li {
            counter-increment: lst-ctn-kix_list_4-1
         }

         ol.lst-kix_list_12-6.start {
            counter-reset: lst-ctn-kix_list_12-6 0
         }

         .lst-kix_list_8-1>li {
            counter-increment: lst-ctn-kix_list_8-1
         }

         ol.lst-kix_list_8-2.start {
            counter-reset: lst-ctn-kix_list_8-2 0
         }

         ol.lst-kix_list_3-1.start {
            counter-reset: lst-ctn-kix_list_3-1 0
         }

         ol.lst-kix_list_6-6.start {
            counter-reset: lst-ctn-kix_list_6-6 0
         }

         .lst-kix_list_7-0>li {
            counter-increment: lst-ctn-kix_list_7-0
         }

         .lst-kix_list_11-0>li {
            counter-increment: lst-ctn-kix_list_11-0
         }

         ol.lst-kix_list_1-5.start {
            counter-reset: lst-ctn-kix_list_1-5 0
         }

         ol.lst-kix_list_9-6.start {
            counter-reset: lst-ctn-kix_list_9-6 0
         }

         .lst-kix_list_2-3>li {
            counter-increment: lst-ctn-kix_list_2-3
         }

         ol.lst-kix_list_4-5.start {
            counter-reset: lst-ctn-kix_list_4-5 0
         }

         .lst-kix_list_1-2>li {
            counter-increment: lst-ctn-kix_list_1-2
         }

         ol.lst-kix_list_11-2.start {
            counter-reset: lst-ctn-kix_list_11-2 0
         }

         .lst-kix_list_5-2>li {
            counter-increment: lst-ctn-kix_list_5-2
         }

         .lst-kix_list_9-2>li {
            counter-increment: lst-ctn-kix_list_9-2
         }

         ol.lst-kix_list_8-7.start {
            counter-reset: lst-ctn-kix_list_8-7 0
         }

         .lst-kix_list_10-3>li {
            counter-increment: lst-ctn-kix_list_10-3
         }

         .lst-kix_list_12-1>li {
            counter-increment: lst-ctn-kix_list_12-1
         }

         ol.lst-kix_list_1-0.start {
            counter-reset: lst-ctn-kix_list_1-0 0
         }

         .lst-kix_list_3-0>li {
            counter-increment: lst-ctn-kix_list_3-0
         }

         ol.lst-kix_list_4-0.start {
            counter-reset: lst-ctn-kix_list_4-0 0
         }

         ol.lst-kix_list_11-7.start {
            counter-reset: lst-ctn-kix_list_11-7 0
         }

         ol.lst-kix_list_2-4.start {
            counter-reset: lst-ctn-kix_list_2-4 0
         }

         ol.lst-kix_list_1-3 {
            list-style-type: none
         }

         ol.lst-kix_list_1-4 {
            list-style-type: none
         }

         .lst-kix_list_2-7>li:before {
            content: "" counter(lst-ctn-kix_list_2-7, lower-latin) ". "
         }

         .lst-kix_list_2-7>li {
            counter-increment: lst-ctn-kix_list_2-7
         }

         ol.lst-kix_list_1-5 {
            list-style-type: none
         }

         ol.lst-kix_list_1-6 {
            list-style-type: none
         }

         ol.lst-kix_list_1-0 {
            list-style-type: none
         }

         .lst-kix_list_2-5>li:before {
            content: "" counter(lst-ctn-kix_list_2-5, lower-roman) ". "
         }

         ol.lst-kix_list_1-1 {
            list-style-type: none
         }

         ol.lst-kix_list_1-2 {
            list-style-type: none
         }

         ol.lst-kix_list_10-3.start {
            counter-reset: lst-ctn-kix_list_10-3 0
         }

         ol.lst-kix_list_9-4.start {
            counter-reset: lst-ctn-kix_list_9-4 0
         }

         .lst-kix_list_10-1>li:before {
            content: "" counter(lst-ctn-kix_list_10-1, lower-latin) ". "
         }

         .lst-kix_list_7-7>li {
            counter-increment: lst-ctn-kix_list_7-7
         }

         ol.lst-kix_list_4-3.start {
            counter-reset: lst-ctn-kix_list_4-3 0
         }

         ol.lst-kix_list_1-7 {
            list-style-type: none
         }

         ol.lst-kix_list_1-8 {
            list-style-type: none
         }

         .lst-kix_list_10-7>li:before {
            content: "" counter(lst-ctn-kix_list_10-7, lower-latin) ". "
         }

         .lst-kix_list_7-8>li {
            counter-increment: lst-ctn-kix_list_7-8
         }

         .lst-kix_list_10-5>li:before {
            content: "" counter(lst-ctn-kix_list_10-5, lower-roman) ". "
         }

         .lst-kix_list_10-3>li:before {
            content: "" counter(lst-ctn-kix_list_10-3, decimal) ". "
         }

         .lst-kix_list_2-6>li {
            counter-increment: lst-ctn-kix_list_2-6
         }

         ol.lst-kix_list_7-3.start {
            counter-reset: lst-ctn-kix_list_7-3 0
         }

         .lst-kix_list_11-7>li {
            counter-increment: lst-ctn-kix_list_11-7
         }

         .lst-kix_list_9-2>li:before {
            content: "" counter(lst-ctn-kix_list_9-2, lower-roman) ". "
         }

         ol.lst-kix_list_5-7.start {
            counter-reset: lst-ctn-kix_list_5-7 0
         }

         .lst-kix_list_12-5>li {
            counter-increment: lst-ctn-kix_list_12-5
         }

         .lst-kix_list_5-5>li {
            counter-increment: lst-ctn-kix_list_5-5
         }

         .lst-kix_list_9-0>li:before {
            content: "" counter(lst-ctn-kix_list_9-0, decimal) ") "
         }

         .lst-kix_list_3-4>li {
            counter-increment: lst-ctn-kix_list_3-4
         }

         ol.lst-kix_list_10-7 {
            list-style-type: none
         }

         .lst-kix_list_9-6>li:before {
            content: "" counter(lst-ctn-kix_list_9-6, decimal) ". "
         }

         ol.lst-kix_list_10-8 {
            list-style-type: none
         }

         ol.lst-kix_list_10-3 {
            list-style-type: none
         }

         .lst-kix_list_9-4>li:before {
            content: "" counter(lst-ctn-kix_list_9-4, lower-latin) ". "
         }

         ol.lst-kix_list_10-4 {
            list-style-type: none
         }

         ol.lst-kix_list_10-5 {
            list-style-type: none
         }

         .lst-kix_list_11-3>li:before {
            content: "" counter(lst-ctn-kix_list_11-3, decimal) ". "
         }

         ol.lst-kix_list_10-6 {
            list-style-type: none
         }

         .lst-kix_list_6-3>li {
            counter-increment: lst-ctn-kix_list_6-3
         }

         ol.lst-kix_list_10-0 {
            list-style-type: none
         }

         ol.lst-kix_list_10-1 {
            list-style-type: none
         }

         ol.lst-kix_list_1-3.start {
            counter-reset: lst-ctn-kix_list_1-3 0
         }

         ol.lst-kix_list_10-2 {
            list-style-type: none
         }

         ol.lst-kix_list_12-1.start {
            counter-reset: lst-ctn-kix_list_12-1 0
         }

         ol.lst-kix_list_1-2.start {
            counter-reset: lst-ctn-kix_list_1-2 0
         }

         .lst-kix_list_11-5>li:before {
            content: "" counter(lst-ctn-kix_list_11-5, lower-roman) ". "
         }

         ol.lst-kix_list_6-1.start {
            counter-reset: lst-ctn-kix_list_6-1 0
         }

         .lst-kix_list_9-8>li:before {
            content: "" counter(lst-ctn-kix_list_9-8, lower-roman) ". "
         }

         .lst-kix_list_1-1>li:before {
            content: "" counter(lst-ctn-kix_list_1-1, lower-latin) ". "
         }

         .lst-kix_list_11-7>li:before {
            content: "" counter(lst-ctn-kix_list_11-7, lower-latin) ". "
         }

         .lst-kix_list_8-5>li {
            counter-increment: lst-ctn-kix_list_8-5
         }

         .lst-kix_list_1-3>li:before {
            content: "" counter(lst-ctn-kix_list_1-3, decimal) ". "
         }

         ol.lst-kix_list_10-5.start {
            counter-reset: lst-ctn-kix_list_10-5 0
         }

         .lst-kix_list_4-8>li {
            counter-increment: lst-ctn-kix_list_4-8
         }

         .lst-kix_list_1-7>li:before {
            content: "" counter(lst-ctn-kix_list_1-7, lower-latin) ". "
         }

         ol.lst-kix_list_2-7.start {
            counter-reset: lst-ctn-kix_list_2-7 0
         }

         .lst-kix_list_1-5>li:before {
            content: "" counter(lst-ctn-kix_list_1-5, lower-roman) ". "
         }

         ol.lst-kix_list_9-1.start {
            counter-reset: lst-ctn-kix_list_9-1 0
         }

         .lst-kix_list_5-6>li {
            counter-increment: lst-ctn-kix_list_5-6
         }

         ol.lst-kix_list_7-5.start {
            counter-reset: lst-ctn-kix_list_7-5 0
         }

         .lst-kix_list_2-1>li:before {
            content: "" counter(lst-ctn-kix_list_2-1, lower-latin) ". "
         }

         .lst-kix_list_2-3>li:before {
            content: "" counter(lst-ctn-kix_list_2-3, decimal) ". "
         }

         .lst-kix_list_11-8>li {
            counter-increment: lst-ctn-kix_list_11-8
         }

         .lst-kix_list_3-1>li {
            counter-increment: lst-ctn-kix_list_3-1
         }

         .lst-kix_list_9-1>li {
            counter-increment: lst-ctn-kix_list_9-1
         }

         ol.lst-kix_list_7-7.start {
            counter-reset: lst-ctn-kix_list_7-7 0
         }

         .lst-kix_list_3-1>li:before {
            content: "" counter(lst-ctn-kix_list_3-1, lower-latin) ". "
         }

         .lst-kix_list_3-2>li:before {
            content: "" counter(lst-ctn-kix_list_3-2, lower-roman) ". "
         }

         .lst-kix_list_8-1>li:before {
            content: "" counter(lst-ctn-kix_list_8-1, lower-latin) ". "
         }

         ol.lst-kix_list_1-8.start {
            counter-reset: lst-ctn-kix_list_1-8 0
         }

         .lst-kix_list_8-2>li:before {
            content: "" counter(lst-ctn-kix_list_8-2, lower-roman) ". "
         }

         .lst-kix_list_6-0>li {
            counter-increment: lst-ctn-kix_list_6-0
         }

         .lst-kix_list_3-5>li:before {
            content: "" counter(lst-ctn-kix_list_3-5, lower-roman) ". "
         }

         .lst-kix_list_12-0>li {
            counter-increment: lst-ctn-kix_list_12-0
         }

         ol.lst-kix_list_12-3.start {
            counter-reset: lst-ctn-kix_list_12-3 0
         }

         ol.lst-kix_list_11-5.start {
            counter-reset: lst-ctn-kix_list_11-5 0
         }

         .lst-kix_list_8-5>li:before {
            content: "" counter(lst-ctn-kix_list_8-5, lower-roman) ". "
         }

         .lst-kix_list_11-1>li {
            counter-increment: lst-ctn-kix_list_11-1
         }

         .lst-kix_list_8-6>li:before {
            content: "" counter(lst-ctn-kix_list_8-6, decimal) ". "
         }

         .lst-kix_list_2-0>li {
            counter-increment: lst-ctn-kix_list_2-0
         }

         .lst-kix_list_3-6>li:before {
            content: "" counter(lst-ctn-kix_list_3-6, decimal) ". "
         }

         ol.lst-kix_list_5-0.start {
            counter-reset: lst-ctn-kix_list_5-0 0
         }

         .lst-kix_list_11-2>li:before {
            content: "" counter(lst-ctn-kix_list_11-2, lower-roman) ". "
         }

         ol.lst-kix_list_4-2.start {
            counter-reset: lst-ctn-kix_list_4-2 0
         }

         ol.lst-kix_list_11-6.start {
            counter-reset: lst-ctn-kix_list_11-6 0
         }

         ol.lst-kix_list_12-4.start {
            counter-reset: lst-ctn-kix_list_12-4 0
         }

         ol.lst-kix_list_10-1.start {
            counter-reset: lst-ctn-kix_list_10-1 0
         }

         .lst-kix_list_4-4>li {
            counter-increment: lst-ctn-kix_list_4-4
         }

         ol.lst-kix_list_6-4.start {
            counter-reset: lst-ctn-kix_list_6-4 0
         }

         ol.lst-kix_list_5-6.start {
            counter-reset: lst-ctn-kix_list_5-6 0
         }

         ol.lst-kix_list_4-1.start {
            counter-reset: lst-ctn-kix_list_4-1 0
         }

         .lst-kix_list_7-3>li {
            counter-increment: lst-ctn-kix_list_7-3
         }

         ol.lst-kix_list_7-8.start {
            counter-reset: lst-ctn-kix_list_7-8 0
         }

         .lst-kix_list_12-4>li {
            counter-increment: lst-ctn-kix_list_12-4
         }

         ol.lst-kix_list_11-0.start {
            counter-reset: lst-ctn-kix_list_11-0 0
         }

         .lst-kix_list_3-3>li {
            counter-increment: lst-ctn-kix_list_3-3
         }

         ol.lst-kix_list_6-3.start {
            counter-reset: lst-ctn-kix_list_6-3 0
         }

         ol.lst-kix_list_10-2.start {
            counter-reset: lst-ctn-kix_list_10-2 0
         }

         .lst-kix_list_12-7>li {
            counter-increment: lst-ctn-kix_list_12-7
         }

         ol.lst-kix_list_5-5.start {
            counter-reset: lst-ctn-kix_list_5-5 0
         }

         .lst-kix_list_6-2>li {
            counter-increment: lst-ctn-kix_list_6-2
         }

         .lst-kix_list_2-6>li:before {
            content: "" counter(lst-ctn-kix_list_2-6, decimal) ". "
         }

         .lst-kix_list_7-1>li:before {
            content: "" counter(lst-ctn-kix_list_7-1, lower-latin) ". "
         }

         .lst-kix_list_7-5>li:before {
            content: "" counter(lst-ctn-kix_list_7-5, lower-roman) ". "
         }

         .lst-kix_list_9-6>li {
            counter-increment: lst-ctn-kix_list_9-6
         }

         ol.lst-kix_list_5-4.start {
            counter-reset: lst-ctn-kix_list_5-4 0
         }

         ol.lst-kix_list_11-1.start {
            counter-reset: lst-ctn-kix_list_11-1 0
         }

         ol.lst-kix_list_5-1.start {
            counter-reset: lst-ctn-kix_list_5-1 0
         }

         .lst-kix_list_6-7>li {
            counter-increment: lst-ctn-kix_list_6-7
         }

         .lst-kix_list_10-6>li {
            counter-increment: lst-ctn-kix_list_10-6
         }

         .lst-kix_list_11-6>li {
            counter-increment: lst-ctn-kix_list_11-6
         }

         .lst-kix_list_1-7>li {
            counter-increment: lst-ctn-kix_list_1-7
         }

         ol.lst-kix_list_10-0.start {
            counter-reset: lst-ctn-kix_list_10-0 0
         }

         .lst-kix_list_7-5>li {
            counter-increment: lst-ctn-kix_list_7-5
         }

         .lst-kix_list_11-4>li {
            counter-increment: lst-ctn-kix_list_11-4
         }

         .lst-kix_list_3-8>li {
            counter-increment: lst-ctn-kix_list_3-8
         }

         ol.lst-kix_list_6-8.start {
            counter-reset: lst-ctn-kix_list_6-8 0
         }

         .lst-kix_list_10-2>li:before {
            content: "" counter(lst-ctn-kix_list_10-2, lower-roman) ". "
         }

         .lst-kix_list_4-6>li {
            counter-increment: lst-ctn-kix_list_4-6
         }

         ol.lst-kix_list_1-7.start {
            counter-reset: lst-ctn-kix_list_1-7 0
         }

         .lst-kix_list_1-5>li {
            counter-increment: lst-ctn-kix_list_1-5
         }

         ol.lst-kix_list_6-5.start {
            counter-reset: lst-ctn-kix_list_6-5 0
         }

         .lst-kix_list_4-2>li:before {
            content: "" counter(lst-ctn-kix_list_4-2, lower-roman) ". "
         }

         .lst-kix_list_4-6>li:before {
            content: "" counter(lst-ctn-kix_list_4-6, decimal) ". "
         }

         .lst-kix_list_10-8>li {
            counter-increment: lst-ctn-kix_list_10-8
         }

         .lst-kix_list_10-6>li:before {
            content: "" counter(lst-ctn-kix_list_10-6, decimal) ". "
         }

         .lst-kix_list_9-1>li:before {
            content: "" counter(lst-ctn-kix_list_9-1, lower-latin) ". "
         }

         ol.lst-kix_list_12-7.start {
            counter-reset: lst-ctn-kix_list_12-7 0
         }

         ol.lst-kix_list_6-7.start {
            counter-reset: lst-ctn-kix_list_6-7 0
         }

         .lst-kix_list_12-2>li {
            counter-increment: lst-ctn-kix_list_12-2
         }

         .lst-kix_list_9-5>li:before {
            content: "" counter(lst-ctn-kix_list_9-5, lower-roman) ". "
         }

         .lst-kix_list_12-2>li:before {
            content: "" counter(lst-ctn-kix_list_12-2, lower-roman) ". "
         }

         ol.lst-kix_list_12-8.start {
            counter-reset: lst-ctn-kix_list_12-8 0
         }

         .lst-kix_list_11-6>li:before {
            content: "" counter(lst-ctn-kix_list_11-6, decimal) ". "
         }

         ol.lst-kix_list_11-3.start {
            counter-reset: lst-ctn-kix_list_11-3 0
         }

         .lst-kix_list_1-2>li:before {
            content: "" counter(lst-ctn-kix_list_1-2, lower-roman) ". "
         }

         .lst-kix_list_10-1>li {
            counter-increment: lst-ctn-kix_list_10-1
         }

         .lst-kix_list_1-0>li {
            counter-increment: lst-ctn-kix_list_1-0
         }

         .lst-kix_list_8-8>li {
            counter-increment: lst-ctn-kix_list_8-8
         }

         .lst-kix_list_1-6>li:before {
            content: "" counter(lst-ctn-kix_list_1-6, decimal) ". "
         }

         .lst-kix_list_12-6>li:before {
            content: "" counter(lst-ctn-kix_list_12-6, decimal) ". "
         }

         ol.lst-kix_list_11-4.start {
            counter-reset: lst-ctn-kix_list_11-4 0
         }

         .lst-kix_list_2-2>li:before {
            content: "" counter(lst-ctn-kix_list_2-2, lower-roman) ". "
         }

         ol.lst-kix_list_5-2.start {
            counter-reset: lst-ctn-kix_list_5-2 0
         }

         ol {
            margin: 0;
            padding: 0
         }

         table td,
         table th {
            padding: 0
         }

         .c0 {
            color: #000000;
            font-weight: 400;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 11pt;
            font-family: "Calibri";
            font-style: normal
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

         .c3 {
            color: #000000;
            font-weight: 700;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 11pt;
            font-family: "Calibri";
            font-style: normal
         }

         .c9 {
            color: #000000;
            font-weight: 400;
            text-decoration: none;
            vertical-align: baseline;
            font-size: 16pt;
            font-family: "Overlock";
            font-style: normal
         }

         .c1 {
            padding-top: 0pt;
            padding-bottom: 0pt;
            line-height: 1.5;
            orphans: 2;
            widows: 2;
            text-align: left;
         }

         .c10 {
            padding-top: 0pt;
            padding-bottom: 0pt;
            line-height: 1.0;
            orphans: 2;
            widows: 2;
            text-align: center
         }

         .c8 {
            background-color: #ffffff;
            max-width: 523.4pt;
            padding: 10pt 36pt 10pt 36pt;
         }

         .c4 {
            margin-left: 252pt;
            text-indent: -256.5pt
         }

         .c6 {
            margin-left: 252pt;
            text-indent: 36pt
         }

         .c5 {
            height: 11pt
         }

         .c7 {
            margin-left: 360pt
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
            padding-top: 12pt;
            color: #000000;
            font-weight: 700;
            font-size: 16pt;
            padding-bottom: 3pt;
            font-family: "Cambria";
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

         .center-align{
               text-align: center;
            }

            table{
                  margin: 10px auto;
            }
            table, th, td {
              border: 1px solid black;
              border-collapse: collapse;
            }
      </style>
      <!-- <link rel="stylesheet" type="text/css" href="http://localhost/holidayhome2/themes/default/assets/styles/booking_receipt.css"> -->
      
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