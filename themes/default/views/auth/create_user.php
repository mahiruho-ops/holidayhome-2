<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i><?= lang('create_user'); ?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>
            <?php $attrib = array( 'data-toggle' => 'validator', 'role' => 'form');
            echo form_open("auth/create_user", $attrib);
            // print_r($sel_hotel);
            ?>
            <div class="row">
                <div class="col-md-12">
                    <div class="col-md-5">
                        <div class="form-group">
                            <?php echo lang('first_name', 'first_name'); ?>
                            <div class="controls">
                                <?php echo form_input('first_name', set_value('first_name'), 'class="form-control" id="first_name" required="required" pattern=".{3,10}"'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php echo lang('last_name', 'last_name'); ?>
                            <div class="controls">
                                <?php echo form_input('last_name', set_value('last_name'), 'class="form-control" id="last_name" required="required"'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <?php echo lang('phone', 'phone'); ?>
                            <div class="controls">
                                <?php echo form_input('phone', set_value('phone'), 'class="form-control text-right" id="phone" pattern="^[0]{0,1}[0-9]{10}$" data-bv-regexp-message="Please enter a valid mobile number"'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php echo lang('email', 'email'); ?>
                            <div class="controls">
                                <input type="email" value="<?=set_value('email')?>" id="email" name="email" class="form-control"/>
                                <?php  //echo form_input('email', set_value('email'), 'class="form-control" id="email"');  ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <?= lang('gender', 'gender'); ?>
                            <?php
                            $ge[''] = array('male' => lang('male'), 'female' => lang('female'));
                            echo form_dropdown('gender', $ge, set_value('gender',''), 'class="tip form-control" id="gender" data-placeholder="' . lang("select") . ' ' . lang("gender") . '"');
                            ?>
                        </div>

                            <div class="form-group">
                            
                            <label for="address">Address</label>
                            <div class="controls">
                                <?php echo form_input('address', set_value('address'), 'class="form-control" id="address"'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="select2State">State</label>
                            <div class="controls">
                                <input type="text" class="form-control select2State" data-value="text" id="select2State" name="state" value="<?=set_value('state','')?>"/>
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="select2City">City</label>
                            <div class="controls">
                                <input type="text" class="form-control select2City" data-value="text" name="city" id="select2City" value="<?=set_value('city')?>"/>
                                
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pinCode">Pin Code</label>
                            <div class="controls">
                                <input type="text" class="form-control text-right" id="pinCode" name="pincode" pattern="^[0-9]{6}$" value="<?=set_value('pincode')?>" data-bv-regexp-message="Please enter a valid pin code"/>
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <div class="controls">
                                <input type="text" class="form-control date" id="dob" name="d_o_b" autocomplete="off" value="<?=set_value('d_o_b')?>" readonly/>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 col-md-offset-1">
                        
                        <div class="form-group">
                            <label for="pfno">PF Account No</label>
                            <div class="controls">
                                <input type="text" class="form-control" id="pfno" name="pfno" value="<?=set_value('pfno')?>" />
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="share_account_no">Share Account No</label>
                            <div class="controls">
                                <input type="text" class="form-control" id="share_account_no" name="share_account_no" value="<?=set_value('share_account_no')?>" />
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="shareholder">Is shareholder?</label>
                            <div class="checkbox">
                                
                                    <input type="checkbox" name="is_shareholder" id="shareholder" value="1" <?=set_checkbox("is_shareholder",1)?>/>
                                    Yes
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="management">From management?</label>
                            <div class="checkbox">
                                
                                    <input type="checkbox" name="is_management" id="management" value="1" <?=set_checkbox("is_management",1)?>/>
                                    Yes
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="allow_cash">Allow Cash</label>
                            <div class="checkbox">
                                
                                    <input type="checkbox" name="allow_cash" id="allow_cash" value="1" <?=set_checkbox("allow_cash",1)?>/>
                                    Yes
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="is_employee">Is Employee?</label>
                            <div class="checkbox">
                                
                                    <input type="checkbox" name="is_employee" id="is_employee" value="1" <?=set_checkbox("is_employee",1)?>/>
                                    Yes
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <?= lang('User_Status', 'status'); ?>
                            <?php
                            $opt = array(1 => lang('active'), 0 => lang('inactive'));
                            echo form_dropdown('status', $opt, set_value('status'), 'id="status" class="form-control select" style="width:100%;"');
                            ?>
                        </div>
                        <div class="form-group">
                            <?= lang("group", "group"); ?>
                            <?php
                            foreach ($groups as $group) {
                                    $gp[$group->id] = $group->description;
                            }
                            $group_id = (isset($_POST['group']) ? $_POST['group'] : '3');
                            echo form_dropdown('group', $gp, set_value('group',3), 'id="group" required="required" class="form-control select" style="width:100%;"');
                            ?>
                        </div>
                        
                        <div class="form-group">
                            <?= lang("Hotel", "hotel_id"); ?>
                            <?php
                                    $hm[] = "Select Hotel";
                            foreach ($sel_hotel as $hotel) {
                                    $hm[$hotel->id] = $hotel->hotel_name;
                            }
                            echo form_dropdown('hotel_id[]', $hm, set_value('hotel_id'), 'id="hotel_id" class="form-control select" multiple style="width:100%;" ');
                            ?>
                        </div>

                        <div class="clearfix"></div>
                            
                            
                            <div class="form-group">
                            <?php echo lang('username', 'username'); ?>
                            <div class="controls">
                                <input type="text" value="<?=set_value('username')?>" autocomplete="username" id="username" name="username" class="form-control"
                                        required="required" pattern=".{4,20}"/>
                            </div>
                        </div>
                        <div class="form-group">
                            <?php echo lang('password', 'password'); ?>
                            <div class="controls">
                                <?php echo form_password('password', '', 'autocomplete="new-password" class="form-control tip" id="password" required="required" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" data-bv-regexp-message="'.lang('pasword_hint').'"'); ?>
                                <span class="help-block"><?= lang('pasword_hint') ?></span>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php echo lang('confirm_password', 'confirm_password'); ?>
                            <div class="controls">
                                <?php echo form_password('confirm_password', '', 'autocomplete="new-password" class="form-control" id="confirm_password" required="required" data-bv-identical="true" data-bv-identical-field="password" data-bv-identical-message="' . lang('pw_not_same') . '"'); ?>
                            </div>
                        </div>

                        

                        <div class="row">
                            <div class="col-md-8">
                                <label class="checkbox" for="notify">
                                    <input type="checkbox" name="notify" value="1" id="notify" checked="checked"/>
                                    <?= lang('notify_user_by_email') ?>
                                </label>
                            </div>
                            <div class="clearfix"></div>
                        </div>

                    </div>

                </div>
            </div>
            
            <p><?php echo form_submit('add_user', lang('add_user'), 'class="btn btn-primary"'); ?><button type="reset" class="btn btn-info reset">Reset</button></p>
            

            <?php echo form_close(); ?>
    </div>
</div>

<script>
    var groups = <?=json_encode($groups)?>;
    var group_permissions = <?=json_encode($groupPermissions)?>;
    // $(function(){
    //     $("#group").change(function(){
            
    //         var group = $(this).val();

    //         var checkin_checkout_permission = group_permissions.find(x=>x.group_id==group && x.menu_name=="Booking" && (x.submenu_name=="Hotel_Checkin" || x.submenu_name=="Hotel_Checkout"))


    //         if(checkin_checkout_permission!=undefined){
    //             $("#hotel_id").prop('disabled',false);
    //         }else{
    //             $("#hotel_id").select2('val','');
    //             $("#hotel_id").prop('disabled',true);
    //         }
            
    //     }).change();

    // });

</script>

