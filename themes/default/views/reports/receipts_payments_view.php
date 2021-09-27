<?php
// var_dump($daterange,$incomes,$expenses);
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
                    <td>&emsp;<?=$cash_from_date1[$i]['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_from_date1[$i]['balance'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_from_date2[$i]['balance'])?></td>
                </tr>
                <?php
                    $total_cash1 += $cash_from_date1[$i]['balance'];
                    $total_cash2 += $cash_from_date2[$i]['balance'];
                }
                ?>

                <?php
                for ($i=0; $i < count($bank_from_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$bank_from_date1[$i]['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_from_date1[$i]['balance'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_from_date2[$i]['balance'])?></td>
                </tr>
                <?php
                    $total_cash1 += $bank_from_date1[$i]['balance'];
                    $total_cash2 += $bank_from_date2[$i]['balance'];
                }
                ?>

                <?php
                $total_income1 += $total_cash1;
                $total_income2 += $total_cash2;
                foreach ($incomes as $income) {
                    $total_income1 += $income['first_date'];
                    $total_income2 += $income['second_date'];
                ?>
                <tr>
                    <td><?=$income['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($income['first_date'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($income['second_date'])?></td>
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
                    $total_expense1 += $expense['first_date'];
                    $total_expense2 += $expense['second_date'];
                ?>
                <tr>
                    <td><?=$expense['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($expense['first_date'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($expense['second_date'])?></td>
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
                    <td>&emsp;<?=$cash_to_date1[$i]['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_to_date1[$i]['balance'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($cash_to_date2[$i]['balance'])?></td>
                </tr>
                <?php
                    $total_cash1 += $cash_to_date1[$i]['balance'];
                    $total_cash2 += $cash_to_date2[$i]['balance'];
                }
                ?>

                <?php
                for ($i=0; $i < count($bank_to_date1); $i++) { 
                ?>
                <tr>
                    <td>&emsp;<?=$bank_to_date1[$i]['ledger_name']?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_to_date1[$i]['balance'])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($bank_to_date2[$i]['balance'])?></td>
                </tr>
                <?php
                    $total_cash1 += $bank_to_date1[$i]['balance'];
                    $total_cash2 += $bank_to_date2[$i]['balance'];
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