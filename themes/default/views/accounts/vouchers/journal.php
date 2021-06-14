<?php defined('BASEPATH') OR exit('No direct script access allowed');

    echo form_open_multipart('', 'id="journal-form" data-toggle = "validator"');
    
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>New Voucher</h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        
        <div class="row">

            
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="voucher_type">Type</label>
                    <?php 
                        $arr = array(
                            'journal'=>'Journal',
                            'payment'=>'Payment',
                            'receipt'=>'Receipt'
                        );
                        echo form_dropdown('voucher_type',$arr,set_value('voucher_type'),'class="form-control" required id="voucher_type"')?>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="txn_date">Date</label>
                    <?=form_input('txn_date',set_value('txn_date'),'class="form-control date-no-future" required id="txn_date" readonly data-bv-message="Please select a valid date"')?>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="reference_no">Reference No</label>
                    <?=form_input('reference_no',set_value('reference_no'),'class="form-control" id="reference_no"')?>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="credit_ledger">Credit Ledger</label>
                    <?=form_input('credit_ledger',set_value('credit_ledger'),'class="form-control ledger_search" required id="credit_ledger"')?>
                </div>
            </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control autocomplete" id="add_debit_ledger" placeholder="Search ledger">
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="debitLedgerTable">
                <thead>
                    <tr>
                        <th class="col-sm-3">Debit Ledger</th>
                        <th class="col-sm-2">Purpose</th>
                        <th class="col-sm-2">Reference No.</th>
                        <th class="col-sm-2">Debit Amount</th>
                        <th class="col-sm-2">Narration</th>
                        <th class="col-xs-1" style="min-width:30px; width: -1px; text-align: center;"><i class="fa fa-times"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($_POST['item']) && count($_POST['item']) > 0)
                        {
                            foreach ($_POST['item'] as $key => $value) {
                            ?>
                            <tr id="<?=$key?>">
                            <td>
                                <input type="hidden" class="row_id" value="<?=$key?>">
                                <input type="hidden" class="ledger_id" name="item[<?=$key?>][id]" value='<?=$value['id']?>'/>
                                <input type="hidden" name="item[<?=$key?>][name]" value='<?=$value['name']?>'/>
                                <strong><?=$value['name']?></strong>
                            </td>
                            <td class="purpose_td">
                                <?=$value['purpose']?>
                                
                            </td>
                            <td class="reference_td">
                                <?=($value['purpose']=='purchase' || $value['purpose'] == 'booking' ? $value['reference'] : $value['alter_reference'])?>
                               
                            </td>
                            <td class="text-right amount_td">
                                <?=$value['amount']?>
                               
                            </td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][narration]" value="<?=$value['narration']?>" class="form-control item_new_narration"></div></td>
                            
                            <td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>
                            </tr>
                            <?php
                            }
                        }
                    ?>
                </tbody>
                <tfoot>
                   
                    <tr>
                        <td class="text-right">Total</td>
                        <td></td>
                        <td></td>
                        <td colspan="1" class="text-right"><input type="hidden" name="total_amount" value="<?=set_value('total_amount','0')?>" class="form-control text-right"><strong id="total_amount"><?=$this->sma->formatMoney(set_value('total_amount',0)=='' ? 0 : set_value('total_amount',0))?></strong></td>
                        <td></td>
                        <td></td>
                    </tr>
                    
                </tfoot>
            </table>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="narration">Note</label>
                    <textarea class="form-control skip" rows="4" name="narration" id="narration"><?=set_value('narration')?></textarea>
                </div>
            </div>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-info reset">Reset</button>        
    </div>

</div>
<?= form_close() ?>

