<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Receipts &amp; Payments</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" onclick="window.print();return false;"><i class="icon fa fa-print tip" data-placement="left" title="Print"></i></a>
                </li>
                
            </ul>
        </div>
    </div>
    <div class="box-content">
      <!--   <h2 class="header text-center only-print">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</h2>
        <h4 class="header text-center only-print">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</h4>
        
        <hr class="seperator only-print"> -->
        
        <form method="GET" class="no-print">
        <?php
            
            echo form_input(array("name"=>"rf","class"=>"ledger-daterange-startdate","value"=>set_value_get("rf",$from_date),"type"=>"hidden"));
            echo form_input(array("name"=>"rt","class"=>"ledger-daterange-enddate","value"=>set_value_get("rt",$to_date),"type"=>"hidden"));
            
            //var_dump($this->dateFormats['php_sdate'],$default_daterange);
        ?>
        <div class="form-horizontal">
    <div class="form-group">
       
        <div class="col-sm-6 col-lg-4">
            <input type="text" class="form-control ledgerDaterange" name="daterange" value="<?=set_value_get('daterange',$daterange)?>" id="daterange" readonly/>
        </div>
        <div class="col-sm-2">
            <input type="submit" class="btn btn-primary" value="Go"/>
        </div>
        
    </div>
</div>
</form>
<!-- <p class="only-print"><strong>Date Range:</strong> <?=set_value_get('daterange',$default_daterange)?></p> -->
<?php
// var_dump($daterange,$incomes,$expenses);
if(isset($incomes) && isset($expenses))
{
   
    $this->load->view($this->theme .'reports/receipts_payments_view',array('incomes'=>$incomes,'expenses'=>$expenses,'cash_from_date1'=>$cash_from_date1,'cash_from_date2'=>$cash_from_date2,'cash_to_date1'=>$cash_to_date1,'cash_to_date2'=>$cash_to_date2,'bank_from_date1'=>$bank_from_date1,'bank_to_date1'=>$bank_to_date1,'bank_from_date2'=>$bank_from_date2,'bank_to_date2'=>$bank_to_date2,'daterange'=>$daterange,'daterange2'=>$daterange2));
      
    

}
?>
      
    </div>
</div>

