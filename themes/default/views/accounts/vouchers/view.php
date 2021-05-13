<?php defined('BASEPATH') OR exit('No direct script access allowed');

   
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?="Voucher #" . $voucher->voucher_no?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" onclick="window.print();return false;"><i class="icon fa fa-print tip" data-placement="left" title="Print"></i></a>
                </li>
                
            </ul>
        </div>
    </div>
    <div class="box-content">
        <h2 class="header text-center only-print">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</h2>
        <h4 class="header text-center only-print">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</h4>
        
        <hr class="seperator only-print">
        <div class="row">
            <div class="col-sm-6">

                <p>
                    <strong>Date: </strong> <?=$this->sma->hrsd($voucher->txn_date)?><br>
                    <strong>Voucher No: </strong> <?=$voucher->voucher_no?><br>
                    <strong>Reference No: </strong> <?=$voucher->reference_no?><br>
                    <strong>Credit Ledger: </strong> <?=$voucher->transactions[0]->credit_ledger_name?><br>
                    <strong>Credit:</strong> <?=$this->sma->formatMoney($voucher->total_amount)?> (<?=numberTowords($voucher->total_amount)?>)
                </p>
            </div>
            <div class="col-sm-6">
                
                <p><strong>Narration: </strong><?=$voucher->narration?></p>

            </div>
        </div>
        
        <div class="table-responsive">
            <table class="table table-bordered table-hover printable">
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
                <tfoot class="printable">
                    <tr>
                        <td></td>
                        <td class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney($voucher->total_amount)?></td>
                        <td></td>
                    </tr>
                     <tr>
                        <td></td>
                        <td class="text-right">Total in words</td>
                        <td class="text-right"><?=numberTowords($voucher->total_amount)?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>

        <div class="text-right mt-40 only-print">
            <p style="text-decoration-line: overline;">&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;Signature&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;&nbsp;</p>
        </div>
        
    </div>
</div>

