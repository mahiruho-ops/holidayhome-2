<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?=$ledger->ledger_name?></h2>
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
                    <strong>Ledger name: </strong><?=$ledger->ledger_name?><br>
                    <strong>Group: </strong><?=$ledger->ledger_group_name?><br>
                    <strong>Classification: </strong><?=$ledger->classification?>
                    <!-- <strong>Opening Balance: </strong> <?=$this->sma->formatMoney($ledger->opening_balance)?><br> -->
                    <!-- <strong>Current Balance: </strong> <?=$this->sma->formatMoney($ledger->closing_balance)?><br> -->
                </p>
            </div>
            <div class="col-sm-6">
                <?php
                    if(!empty($ledger->description))
                    {
                    ?>
                    <p><strong>Description: </strong><?=$ledger->description?></p>
                    <?php
                    }
                ?>
            </div>
        </div>
        <form method="GET" class="no-print">
        <?php
            echo form_hidden('id',$ledger->id);
            echo form_input(array("name"=>"rf","class"=>"ledger-daterange-startdate","value"=>set_value_get("record_from"),"type"=>"hidden"));
            echo form_input(array("name"=>"rt","class"=>"ledger-daterange-enddate","value"=>set_value_get("record_to"),"type"=>"hidden"));
            $default_daterange =  date($this->dateFormats['php_sdate'],strtotime("-1 months")) .' - ' . date($this->dateFormats['php_sdate']);
            //var_dump($this->dateFormats['php_sdate'],$default_daterange);
        ?>
        <div class="form-horizontal">
    <div class="form-group">
       
        <div class="col-sm-6 col-lg-4">
            <input type="text" class="form-control ledgerDaterange" name="daterange" value="<?=set_value_get('daterange',$default_daterange)?>" id="daterange" readonly/>
        </div>
        <div class="col-sm-2">
            <input type="submit" class="btn btn-primary" value="Go"/>
        </div>
        
    </div>
</div>
</form>
<p class="only-print"><strong>Date Range:</strong> <?=set_value_get('daterange',$default_daterange)?></p>
<p><strong>Opening balance as on <?=$fromDate?>: </strong><?=$this->sma->formatMoney($opening_balance)?> (<?=numberTowords($opening_balance)?>)</p>
<p><strong>Closing balance as on <?=$toDate?>: </strong><?=$this->sma->formatMoney($closing_balance)?> (<?=numberTowords($closing_balance)?>)</p>
        <?php
        //var_dump($records);
        if(count($records) > 0)
        {
            $total_debit=0;
            $total_credit=0;
        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover printable">
                <thead>
                    <tr>
                        <th>Voucher No</th>
                        <th>Date</th>
                        <th>Ledger</th>
                        <th>Narration</th>
                        <th class="text-right">Debit</th>
                        <th class="text-right">Credit</th>
                        <th class="text-right">Closing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($records as $key => $record) {     
                            $debit_amount = "";
                            $credit_amount = "";
                            $ledger_name = "";
                            $closing="";
                            if($record->debit_ledger == $ledger->id)
                            {
                                $debit_amount = $this->sma->formatMoney($record->amount);
                                $total_debit += $record->amount;
                                $ledger_name = $record->credit_ledger_name;
                                $closing = $this->sma->formatMoney($record->debit_closing);
                            }
                            else
                            {
                                $credit_amount = $this->sma->formatMoney($record->amount);
                                $total_credit += $record->amount;
                                $ledger_name = $record->debit_ledger_name;
                                $closing = $this->sma->formatMoney($record->credit_closing);
                            }
                            ?>
                            <tr>
                                <td><a href="admin/vouchers/view?id=<?=$record->txn_id?>" target="_blank"><?=$record->voucher_no?></a></td>
                                <td><?=$record->txn_date?></td>
                                <td><?=$ledger_name?></td>
                                <td><?=$record->narration?></td>
                                <td class="text-right"><?=$debit_amount?></td>
                                <td class="text-right"><?=$credit_amount?></td>  
                                <td class="text-right"><?=$closing?></td>  
                            </tr>
                            <?php
                        }
                    ?>
                </tbody>
                <tfoot class="printable">
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td  class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_debit)?></td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_credit)?></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td></td>
                        <td></td>
                        <td></td>
                        <td  class="text-right">Total in words</td>
                        <td class="text-right"><?=numberTowords($total_debit)?></td>
                        <td class="text-right"><?=numberTowords($total_credit)?></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <?php
        }
        else
        {
        ?>
        <p>No records found for this date range.</p>
        <?php
        }
        ?>
    </div>
</div>

