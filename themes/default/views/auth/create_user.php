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
                                <?php echo form_input('first_name', '', 'class="form-control" id="first_name" required="required" pattern=".{3,10}"'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php echo lang('last_name', 'last_name'); ?>
                            <div class="controls">
                                <?php echo form_input('last_name', '', 'class="form-control" id="last_name" required="required"'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <?php echo lang('phone', 'phone'); ?>
                            <div class="controls">
                                <?php echo form_input('phone', '', 'class="form-control text-right" id="phone"'); ?>
                            </div>
                        </div>

                        <div class="form-group">
                            <?php echo lang('email', 'email'); ?>
                            <div class="controls">
                                <input type="email" id="email" name="email" class="form-control"/>
                                <?php /* echo form_input('email', '', 'class="form-control" id="email"'); */ ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <?= lang('gender', 'gender'); ?>
                            <?php
                            $ge[''] = array('male' => lang('male'), 'female' => lang('female'));
                            echo form_dropdown('gender', $ge, (isset($_POST['gender']) ? $_POST['gender'] : ''), 'class="tip form-control" id="gender" data-placeholder="' . lang("select") . ' ' . lang("gender") . '"');
                            ?>
                        </div>

                            <div class="form-group">
                            
                            <label for="address">Address</label>
                            <div class="controls">
                                <?php echo form_input('address', '', 'class="form-control" id="address"'); ?>
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="select2State">State</label>
                            <div class="controls">
                                <input type="text" class="form-control select2State" data-value="text" id="select2State" name="state" value="<?=(isset($_POST['state'])?$_POST['state']:"")?>"/>
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <label for="select2City">City</label>
                            <div class="controls">
                                <input type="text" class="form-control select2City" data-value="text" name="city" id="select2City" value="<?=(isset($_POST['city'])?$_POST['city']:"")?>"/>
                                
                            </div>
                        </div>

                        <div class="form-group">
                            <label for="pinCode">Pin Code</label>
                            <div class="controls">
                                <input type="text" class="form-control text-right" id="pinCode" name="pincode" pattern="[0-9]{6}|[0-9]{3}\s[0-9]{3}" value="<?=(isset($_POST['pincode'])?$_POST['pincode']:"")?>" data-bv-regexp-message="Please enter a valid pin code"/>
                                
                            </div>
                        </div>
                    </div>

                    <div class="col-md-5 col-md-offset-1">
                        <div class="form-group">
                            <label for="dob">Date of Birth</label>
                            <div class="controls">
                                <input type="text" class="form-control date" id="dob" name="d_o_b" value="<?=(isset($_POST['d_o_b'])?$_POST['d_o_b']:"")?>" />
                                
                            </div>
                        </div>
                        <div class="form-group">
                            <?= lang('status', 'status'); ?>
                            <?php
                            $opt = array(1 => lang('active'), 0 => lang('inactive'));
                            echo form_dropdown('status', $opt, (isset($_POST['status']) ? $_POST['status'] : ''), 'id="status" class="form-control select" style="width:100%;"');
                            ?>
                        </div>
                        <div class="form-group">
                            <?= lang("group", "group"); ?>
                            <?php
                            foreach ($groups as $group) {
                                    $gp[$group['id']] = $group['description'];
                            }
                            $group_id = (isset($_POST['group']) ? $_POST['group'] : '3');
                            echo form_dropdown('group', $gp, (isset($_POST['group']) ? $_POST['group'] : '3'), 'id="group" required="required" class="form-control select" style="width:100%;"');
                            ?>
                        </div>
                        <div class="form-group">
                            <?= lang("Department", "department_id"); ?>
                            <?php
                            foreach ($departments as $department) {
                                    $dp[] = "Select Department";
                                    $dp[$department->id] = $department->name;
                            }

                            echo form_dropdown('department_id', $dp, (isset($_POST['department_id']) ? $_POST['department_id'] : ''), 'id="department_id" required="required" class="form-control select" style="width:100%;" ' . ($group_id==3?"":"disabled"));
                            ?>
                        </div>
                        <div class="form-group">
                            <?= lang("Hotel", "hotel_id"); ?>
                            <?php
                                    $hm[] = "Select Hotel";
                            foreach ($sel_hotel as $hotel) {
                                    $hm[$hotel->id] = $hotel->hotel_name;
                            }
                            echo form_dropdown('hotel_id', $hm, (isset($_POST['hotel_id']) ? $_POST['hotel_id'] : ''), 'id="hotel_id" required="required" class="form-control select" style="width:100%;" ');
                            ?>
                        </div>

                        <div class="clearfix"></div>
                            
                            
                            <div class="form-group">
                            <?php echo lang('username', 'username'); ?>
                            <div class="controls">
                                <input type="text" autocomplete="username" id="username" name="username" class="form-control"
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
$(document).ready(function(){
    $("#hotel_id").prop('disabled',true);
});
    $(function(){
        $("#group").change(function(){
            // $("#department_id").prop("disabled",$(this).val()!=3)
            if($('#group').val()==6){
                $("#hotel_id").prop('disabled',false);
            }else{
                $("#hotel_id").prop('disabled',true);
            }
        });
    });
</script>

