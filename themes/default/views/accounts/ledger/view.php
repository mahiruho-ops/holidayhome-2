<?php defined('BASEPATH') OR exit('No direct script access allowed');

   
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?=$ledger->ledger_name?></h2>
    </div>
    <div class="box-content">
        
        <div class="row">
            <div class="col-sm-12">

                <p>
                    <strong>Group: </strong> <?=$ledger->ledger_group_name?><br>
                    <strong>Opening Balance: </strong> <?=$this->sma->formatMoney($ledger->opening_balance)?><br>
                    <strong>Current Balance: </strong> <?=$this->sma->formatMoney($ledger->closing_balance)?><br>
                </p>
            </div>
        </div>
        <?php
        if(count($records) > 0)
        {
            $total_debit=0;
            $total_credit=0;
        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Date</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($records as $key => $record) {     
                            $debit_amount = "";
                            $credit_amount = "";
                            if($record->debit_ledger == $ledger->id)
                            {
                                $debit_amount = $this->sma->formatMoney($record->amount);
                                $total_debit += $record->amount;
                            }
                            else
                            {
                                $credit_amount = $this->sma->formatMoney($record->amount);
                                $total_credit += $record->amount;
                            }
                            ?>
                            <tr>
                                <td><?=$key+1?></td>
                                <td><?=$record->txn_date?></td>
                                <td class="text-right"><?=$debit_amount?></td>
                                <td class="text-right"><?=$credit_amount?></td>    
                            </tr>
                            <?php
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_debit)?></td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_credit)?></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php
        }
        ?>
    </div>
</div>

