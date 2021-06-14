<?php defined('BASEPATH') OR exit('No direct script access allowed');

    echo form_open_multipart('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$ledger->id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?=$ledger->ledger_name?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        <div class="row">
            
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="ledger_name">Ledger name</label>
                        <?=form_input('ledger_name',set_value('ledger_name',$ledger->ledger_name),'class="form-control" maxlength="500" required id="ledger_name" pattern ="^\d*[a-zA-Z\s][a-zA-Z0-9\s]*$"')?>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="ledger_group_id">Group</label>
                        <?php echo form_dropdown_multilevel("ledger_group_id",$ledger_groups,set_value('ledger_group_id',$ledger->ledger_group_id),'class="form-control" id="ledger_group_id" required')?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="opening_balance">Opening balance</label>
                        <?=form_input('opening_balance',set_value('opening_balance',$ledger->opening_balance),'class="form-control" id="opening_balance" required data-bv-numeric=""')?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="opening_balance_date">Date</label>
                        <?=form_input('opening_balance_date',set_value('opening_balance_date',$this->sma->hrsd($ledger->opening_balance_date)),'class="form-control date-no-future" required id="opening_balance_date" readonly')?>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="description">Description</label>
                        <textarea class="form-control skip" rows="4" name="description" id="description"><?=set_value('description',$ledger->description)?></textarea>
                    </div>
                </div>
      
                <div class="col-lg-12">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-info reset">Reset</button>
                </div>
            
        </div>
    </div>
</div>
<?= form_close() ?>
