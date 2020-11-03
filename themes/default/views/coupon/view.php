<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>View Coupon</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                
                <div class="row">
                    <div class="col-sm-12">
                        <h4>Coupon Validity</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="coupon_id">Coupopn Code</label>
                            <input id="coupon_id" class="form-control" type="text" pattern="^[a-zA-Z0-9]{10}$" value="<?=$sel_coupon->couponCode?>" readonly>
                            
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="effectiveDate">Effective Date</label>
                            <input type="text" id="effectiveDate" class="form-control datetime required" value="<?=date("D, m M, Y H:i", strtotime($sel_coupon->effectiveDate))?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" id="expiryDate" class="form-control datetime" value="<?=date("D, m M, Y H:i", strtotime($sel_coupon->expiryDate))?>" readonly>
                        </div>
                    </div>
                    <?php
                        if($coupon_groups && count($coupon_groups)>0)
                        {
                        ?>
                            <div class="col-sm-12">
                                <h4>Group</h4>
                                <hr class="seperator">
                            </div>
                            <div class="col-sm-12">
                                <table class="table table-bordered">
                                    <thead>
                                        <tr>
                                            <th class="col-sm-6">Group Name</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        <?php
                                            foreach ($coupon_groups as $coupon_group) {
                                        ?>
                                            <tr>
                                                <?php
                                                    if($coupon_group['group_id']=='-1' && $coupon_group['name']==null)
                                                    {
                                                    ?>
                                                    <td>Shareholder</td>    
                                                    <?php
                                                    }
                                                    else{
                                                    ?>
                                                        <td><?=$coupon_group['description']?></td>
                                                    <?php
                                                    }
                                                ?>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                        </tbody>
                                </table>
                            </div>
                        <?php
                        }
                    ?>
                    
                    <?php
                        if($coupon_users && count($coupon_users) > 0)
                        {
                        ?>
                        <div class="col-sm-12">
                            <h4>Users</h4>
                            <hr class="seperator">
                        </div>
                        <div class="col-sm-12">
                        <table class="table table-bordered">
                            <thead>
                                <tr>
                                    <th class="col-sm-6">User name</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php
                                    foreach ($coupon_users as $coupon_user) {
                                ?>
                                    <tr>
                                        
                                        <td><?="{$coupon_user->first_name} {$coupon_user->last_name}"?></td>
                                           
                                    </tr>
                                <?php
                                    }
                                ?>
                                </tbody>
                        </table>
                    </div>
                        <?php        
                        }
                    ?>
                    <div class="col-sm-12">
                        <h4>Discount Condition &amp; Amount</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="minimumBillingAmount">Minimum Bill Amount</label>
                            <?= form_input("minimumBillingAmount",$sel_coupon->minimumBillingAmount,'class="form-control text-right" id="minimumBillingAmount" readonly')?>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountType">Discount Type</label>
                            <?= form_dropdown("discountType",array("percentage"=>"Percentage","flat"=>"Flat Amount"),$sel_coupon->discountType,'class="form-control" id="discountType" readonly')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountValue">Percentage or Amount</label>
                            <?= form_input("discountValue",$sel_coupon->discountValue,'class="form-control text-right" id="discountValue" readonly')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="maximumDiscount">Maximum Discount</label>
                            <?= form_input("maximumDiscount",$sel_coupon->maximumDiscount,'class="form-control text-right" id="maximumDiscount" readonly="true"')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="allowed_per_user">Allowed Per User</label>
                            <?= form_input("allowed_per_user",$sel_coupon->allowedPerUser,'class="form-control text-right" id="allowed_per_user" readonly="true"')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="visible_to_user">Visible To User</label>
                            <input type="text" class="form-control" value="<?=$sel_coupon->visibleToUser==1?"Yes":"No"?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="for_new_user">For New user</label>
                            <input type="text" class="form-control" value="<?=$sel_coupon->forNewUser==1?"Yes":"No"?>" readonly>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Terms And Condition</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <!-- <textarea name="description" id="description" disabled><?//=$sel_coupon->description?></textarea> -->
                            <input type="text" class="form-control" name="description" id="description" disabled value="<?=$sel_coupon->description?>">
                        </div>
                    </div>
                </div>
                
            </div>
        </div>
    </div>
</div>
<script>
    $(document).ready(function(){
        $("#discountType").prop("readonly","true");
    });
</script>
