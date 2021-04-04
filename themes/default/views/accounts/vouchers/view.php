<?php defined('BASEPATH') OR exit('No direct script access allowed');

   
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?="Voucher #" . $voucher->voucher_no?></h2>
    </div>
    <div class="box-content">
        
        <div class="row">
            <div class="col-sm-6">

                <p>
                    <strong>Date: </strong> <?=$this->sma->hrsd($voucher->txn_date)?><br>
                    <strong>Voucher No: </strong> <?=$voucher->voucher_no?><br>
                    <strong>Reference No: </strong> <?=$voucher->reference_no?><br>
                    <strong>Credit Ledger: </strong> <?=$voucher->transactions[0]->credit_ledger_name?><br>
                    <strong>Credit:</strong> <?=$this->sma->formatMoney($voucher->total_amount)?>
                </p>
            </div>
            <div class="col-sm-6">
                
                <p><strong>Narration: </strong><?=$voucher->narration?></p>
            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
                <thead>
                    <tr>
                        <th>Ledger</th>
                        <th>Narration</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Closing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($voucher->transactions as $key => $record) 
                        {     
                    ?>
                            <tr>
                                <td><?=$record->debit_ledger_name?></td>
                                
                                <td><?=$record->narration?></td>
                                <td class="text-right"><?=$this->sma->formatMoney($record->amount)?></td>
                                
                                <td class="text-right"><?=$this->sma->formatMoney($record->debit_closing)?></td>  
                            </tr>
                    <?php
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="2" class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney($voucher->total_amount)?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        
    </div>
</div>

