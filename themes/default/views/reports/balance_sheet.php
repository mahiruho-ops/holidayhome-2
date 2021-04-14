<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Balance Sheet</h2>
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
//var_dump($daterange,$incomes,$expenses);
if(isset($funds1))
{
    //var_dump($this->data);
    $total_income1 = 0;
    $total_income2 = 0;
    $total_expense1 = 0;
    $total_expense2 = 0;
?>
    <h3 class="header text-center">STAFF &amp; SHAREHOLDER'S WELFARE FUND OF EASTERN &amp; NORTH EAST FRONTIER RAILWAY CO-OPERATIVE BANK LIMITED</h3>
    <hr class="seperator">
    <h4 class="text-center">Balance sheet as at <?=date_format(date_create($to_date),'jS F, Y')?></h4>
    <div class="table">
        <table class="table printable">
            <thead>
                <tr>
                    <th></th>
                    <th><?=$daterange?></th>
                    <th><?=$daterange2?></th>
                </tr>
            </thead>
            <tbody>
                <tr>
                    <th>Fund and Liabilities</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">Amount</th>
                </tr>
            </tbody>
            <tbody class="subtotal-group">
                <?php
                $f = 0;
                foreach ($funds1 as $fund) {
                ?>
                <tr>
                    <td colspan="3"><?=$fund['ledger_name']?></td>
                </tr>
                <tr class="subtotal-row">
                    <td>&emsp;Balance as per last account</td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($fund['balance'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($funds2[$f]['balance'])?></td>
                </tr>
                <?php  
                $f += 1; 
                }
                ?>
                <tr class="subtotal-row">
                    <td>&emsp;Transfer from Income and Expenditure Account</td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($ie['result1'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($ie['result2'])?></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="text-right subtotal"><?php $total_fund1 = array_sum(array_column($funds1, 'balance')) + $ie['result1']; echo $this->sma->formatMoney($total_fund)?></td>
                    <td class="text-right subtotal"><?php $total_fund2 = array_sum(array_column($funds2, 'balance')) + $ie['result2']; echo $this->sma->formatMoney($total_fund2)?></td>
                </tr>
            </tbody>
            <tbody>
                <tr>
                    <td colspan="3">Liabilities</td>
                </tr>
                <?php
                foreach ($liabilities as $liability) {
                ?>
                <tr>
                    <td>&emsp;<?=$liability['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($liability['first_date'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($liability['second_date'])?></td>
                </tr>
                <?php   
                }
                ?>
                <tr>
                    <th>TOTAL</th>
                    <td class="text-right total"><?php $total_liability1 = $total_fund1 + array_sum(array_column($liabilities, 'first_date')); echo $this->sma->formatMoney($total_liability1)?></td>
                    <td class="text-right total"><?php $total_liability2 = $total_fund2 + array_sum(array_column($liabilities, 'second_date')); echo $this->sma->formatMoney($total_liability2)?></td>
                </tr>
                <tr>
                    <th colspan="3">Property and Assets</th>
                </tr>
                <tr>
                    <td colspan="3">Fixed Assets</td>
                </tr>
                <tr>
                    <td>&emsp;As per Schedule 1 attached</td>
                    <td class="text-right"><?=$this->sma->formatMoney($net_block['result1'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($net_block['result2'])?></td>
                </tr>
            </tbody>
            <tbody class="subtotal-group">
                <tr>
                    <td colspan="3">Cash and Bank Balances</td>
                </tr>
                <?php
                for ($i=0; $i < count($cash_to_date1); $i++) { 
                ?>
                <tr class="subtotal-row">
                    <td>&emsp;<?=$cash_to_date1[$i]['ledger_name']?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($cash_to_date1[$i]['balance'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($cash_to_date2[$i]['balance'])?></td>
                </tr>
                <?php
                }
                ?>

                <?php
                for ($i=0; $i < count($bank_to_date1); $i++) { 
                ?>
                <tr class="subtotal-row">
                    <td>&emsp;<?=$bank_to_date1[$i]['ledger_name']?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($bank_to_date1[$i]['balance'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($bank_to_date2[$i]['balance'])?></td>
                </tr>
                <?php
                }
                ?>
                <tr>
                    <td></td>
                    <td class="text-right subtotal"><?php $total_cb1 = array_sum(array_column($cash_to_date1, 'balance')) + array_sum(array_column($bank_to_date1, 'balance')); echo $this->sma->formatMoney($total_cb1)?></td>
                    <td class="text-right subtotal"><?php $total_cb2 = array_sum(array_column($cash_to_date2, 'balance')) + array_sum(array_column($bank_to_date2, 'balance')); echo $this->sma->formatMoney($total_cb2)?></td>
                </tr>
            </tbody>
            <tbody>
                <tr>
                    <td colspan="3">Loans and Advances</td>
                </tr>
            </tbody>
            
                <?php
                for ($i=0; $i < count($loans1); $i++) { 
                ?>
                <tbody class="subtotal-group">
                <tr>
                    <td colspan="3">&emsp;<?=$loans1[$i]['ledger_name']?></td>
                </tr>    
                <tr class="subtotal-row">
                    <td>&emsp;Balance as per last account</td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($loans1[$i]['balance'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($loans2[$i]['balance'])?></td>
                </tr>
                <tr class="subtotal-row">
                    <td>&emsp;Add: For the year</td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($loans_add[$i]['first_date'])?></td>
                    <td class="text-right subtotal-amount"><?=$this->sma->formatMoney($loans_add[$i]['second_date'])?></td>
                </tr>
                <tr>
                    <td></td>
                    <td class="text-right subtotal"><?=$this->sma->formatMoney($loans1[$i]['balance'] + $loans_add[$i]['first_date'])?></td>
                    <td class="text-right subtotal"><?=$this->sma->formatMoney($loans2[$i]['balance'] + $loans_add[$i]['second_date'])?></td>
                </tr>
                </tbody>
                <?php
                }
                ?>
                <tbody>
                <tr>
                    <th>TOTAL</th>
                    <td class="text-right total">
                        <?php
                        $total_loans1 = array_sum(array_column($loans1, 'balance')) + array_sum(array_column($loans_add, 'first_date'));
                        $total_assets1 = $net_block['result1'] + $total_cb1 + $total_loans1;

                        echo $this->sma->formatMoney($total_assets1);
                        ?>
                    </td>

                    <td class="text-right total">
                        <?php
                        $total_loans2 = array_sum(array_column($loans2, 'balance')) + array_sum(array_column($loans_add, 'second_date'));
                        $total_assets2 = $net_block['result2'] + $total_cb2 + $total_loans2;

                        echo $this->sma->formatMoney($total_assets2);
                        ?>
                    </td>
                </tr>


              

                

              
              
            </tbody>
        </table>
    </div>
<?php
}
?>
      
    </div>
</div>

