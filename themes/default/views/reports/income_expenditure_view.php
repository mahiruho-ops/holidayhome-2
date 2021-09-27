<?php
// var_dump($daterange,$incomes,$expenses);
// if(isset($incomes) && isset($expenses))
// {
    $total_income1 = 0;
    $total_income2 = 0;
    $total_expense1 = 0;
    $total_expense2 = 0;
?>
    <h3 class="header text-center">STAFF &amp; SHAREHOLDER'S WELFARE FUND OF EASTERN &amp; NORTH EAST FRONTIER RAILWAY CO-OPERATIVE BANK LIMITED</h3>
    <hr class="seperator">
    <h4 class="text-center">Income and Expenditure Account for the date range <?=$daterange?></h4>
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
                    <th>Income</th>
                    <th class="text-right">Amount</th>
                    <th class="text-right">Amount</th>
                </tr>
                <?php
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
                    <th>Expenditure</th>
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
                    <td>Balance [A-B] being excess of income over Expenditure for the year carried to General Fund</td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_income1 - $total_expense1)?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney($total_income2 - $total_expense2)?></td>
                </tr>
            </tbody>
        </table>
    </div>
<?php
//}
?>