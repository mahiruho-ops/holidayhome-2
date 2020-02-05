<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'coupon/create', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Create New Coupon</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                
                <div class="form-row">
                    <div class="col-sm-12">
                        <h4>Coupon Validity</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="effectiveDate">Effective Date</label>
                            <input type="text" name="effectiveDate" id="effectiveDate" class="form-control datetime required" value="<?=set_value('effectiveDate')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" name="expiryDate" id="expiryDate" class="form-control datetime" value="<?=set_value('expiryDate')?>">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>User Group</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="groups">Groups</label>
                            <?= form_dropdown("groups",$groups,"",'id="groups" class="form-control" placeholder="Select Groups" multiple');?>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="departments">Departments</label>
                            <?= form_dropdown("departments",$departments,"",'id="departments" class="form-control" placeholder="Select Departments" multiple disabled');?>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Discount Condition &amp; Amount</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="minimumBillingAmount">Minimum Bill Amount</label>
                            <?= form_input("minimumBillingAmount",'','class="form-control text-right" id="minimumBillingAmount" required')?>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountType">Calucation Type</label>
                            <?= form_dropdown("discountType",array("percentage"=>"Percentage","flat"=>"Flat Amount"),"percentage",'class="form-control" id="discountType" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountValue">Percentage or Amount</label>
                            <?= form_input("discountValue",'','class="form-control text-right" id="discountValue" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="maximumDiscount">Maximum Discount</label>
                            <?= form_input("maximumDiscount",'','class="form-control text-right" id="maximumDiscount" disabled')?>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
