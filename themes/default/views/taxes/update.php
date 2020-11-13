<?php
    Defined('BASEPATH') OR exit('No direct script access allowed');
   // var_dump($tax);
    echo form_open('', 'data-toggle = "validator"');
?>
<div class="box">
	<div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Update Tax</h2>		
	</div>
	<div class="box-content">
		<p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
        	<div class="col-sm-6">
        		<div class="form-group">
                    <label for="taxName">Name</label>
                    <input type="text" name="name" id="taxName" class="form-control required" value="<?=set_value('taxName',$tax->name)?>" required autocomplete="off">
                </div>
        	</div>
        	<div class="col-sm-3">
                <div class="form-group">
                    <label for="effectiveDate">Effective Date</label>
                    <input type="text" name="effective_date" id="effectiveDate" class="form-control date required" value="<?=set_value('effective_date',$this->sma->hrsd($tax->effective_date))?>" required autocomplete="off">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="expiryDate">Expiry Date</label>
                    <input type="text" name="expiry_date" id="expiryDate" class="form-control date" value="<?=set_value('expiry_date',$this->sma->hrsd($tax->expiry_date))?>" required autocomplete="off">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="min_amount">Minimum Amount</label>
                    <?= form_input(array("name"=>"min_amount","value"=>set_value('min_amount',$tax->min_amount),"class"=>"form-control text-right", "id"=>"min_amount", "required"=>"required","type"=>"text","min"=>0,'placeholder'=>'Exclusive'))?>
                    <small>Exclusive</small>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="max_amount">Maximum Amount</label>
                    <?= form_input(array("name"=>"max_amount","value"=>set_value('max_amount',$tax->max_amount),"class"=>"form-control text-right", "id"=>"max_amount","type"=>"text","min"=>0,'placeholder'=>'Inclusive'))?>
                    <small>Inclusive</small>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="tax_percentage">Tax Percentage</label>
                    <?= form_input(array("name"=>"tax_percentage","value"=>set_value('tax_percentage',$tax->tax_percentage),"class"=>"form-control text-right", "id"=>"tax_percentage", "required"=>"required","type"=>"text","min"=>0,"max"=>100))?>
                </div>
            </div>
            <div class="col-lg-12">
              <button type="submit" class="btn btn-primary">Submit</button>
              <button type="reset" class="btn btn-info reset">Reset</button>
            </div>
        </div>
	</div>
</div>
<?=form_close()?>
