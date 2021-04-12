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
//var_dump($daterange,$incomes,$expenses);
if(isset($incomes) && isset($expenses))
{
    $total_income1 = 0;
    $total_income2 = 0;
    $total_expense1 = 0;
    $total_expense2 = 0;
?>
    <h3 class="header text-center">STAFF &amp; SHAREHOLDER'S WELFARE FUND OF EASTERN &amp; NORTH EAST FRONTIER RAILWAY CO-OPERATIVE BANK LIMITED</h3>
    <hr class="seperator">
    <h4 class="text-center">Receipts & Payments Account for the date range <?=$daterange?></h4>
    <div class="table-responsive">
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
                    <th>Receipts</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">Amount</th>
                </tr>
                <tr>
                    <td colspan="3">Balance as on <?=date_format(date_create($from_date),'jS F, Y')?></td>
                </tr>
                <?php
                $total_cash1 = 0;
                $total_cash2 = 0;
                

                for ($i=0; $i < count($cash_from_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$cash_from_date1[$i]->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_from_date1[$i]->balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_from_date2[$i]->balance)?></td>
                </tr>
                <?php
                    $total_cash1 += $cash_from_date1[$i]->balance;
                    $total_cash2 += $cash_from_date2[$i]->balance;
                }
                ?>

                <?php
                for ($i=0; $i < count($bank_from_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$bank_from_date1[$i]->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_from_date1[$i]->balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_from_date2[$i]->balance)?></td>
                </tr>
                <?php
                    $total_cash1 += $bank_from_date1[$i]->balance;
                    $total_cash2 += $bank_from_date2[$i]->balance;
                }
                ?>

                <?php
                $total_income1 += $total_cash1;
                $total_income2 += $total_cash2;
                foreach ($incomes as $income) {
                    $total_income1 += $income->first_balance;
                    $total_income2 += $income->second_balance;
                ?>
                <tr>
                    <td><?=$income->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($income->first_balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($income->second_balance)?></td>
                </tr>
                <?php
                }
                ?>
                <tr>
                    <td>TOTAL[A]</td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_income1)?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_income2)?></td>
                </tr>
                <tr>
                    <th>Payments</th>
                    <th class="text-right"></th>
                    <th class="text-right"></th>
                </tr>
                <?php
                foreach ($expenses as $expense) {
                    $total_expense1 += $expense->first_balance;
                    $total_expense2 += $expense->second_balance;
                ?>
                <tr>
                    <td><?=$expense->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($expense->first_balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($expense->second_balance)?></td>
                </tr>
                <?php
                }
                ?>
                <tr>
                    <td>TOTAL[B]</td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_expense1)?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_expense2)?></td>
                </tr>
                <tr>
                    <td colspan="3">Balance [A-B] as on <?=date_format(date_create($to_date),'jS F, Y')?></td>
                    
                </tr>
                <?php
                $total_cash1 = 0;
                $total_cash2 = 0;
                

                for ($i=0; $i < count($cash_to_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$cash_to_date1[$i]->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_to_date1[$i]->balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_to_date2[$i]->balance)?></td>
                </tr>
                <?php
                    $total_cash1 += $cash_to_date1[$i]->balance;
                    $total_cash2 += $cash_to_date2[$i]->balance;
                }
                ?>

                <?php
                for ($i=0; $i < count($bank_to_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$bank_to_date1[$i]->ledger_name?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_to_date1[$i]->balance)?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_to_date2[$i]->balance)?></td>
                </tr>
                <?php
                    $total_cash1 += $bank_to_date1[$i]->balance;
                    $total_cash2 += $bank_to_date2[$i]->balance;
                }
                ?>

                <tr>
                    <td></td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_cash1)?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_cash2)?></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php
}
?>
      
    </div>
</div>

