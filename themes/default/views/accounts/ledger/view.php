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
        <form method="GET">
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
        <?php
        //var_dump($records);
        if(count($records) > 0)
        {
            $total_debit=0;
            $total_credit=0;
        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover">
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
                                <td><?=$record->voucher_no?></td>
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
                <tfoot>
                    <tr>
                        <td colspan="4" class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_debit)?></td>
                        <td class="text-right"><?=$this->sma->formatMoney($total_credit)?></td>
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

