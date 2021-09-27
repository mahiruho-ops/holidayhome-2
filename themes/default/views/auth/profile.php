<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($user);
 ?>

<div class="row">
    <div class="col-sm-12 text-left">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>
    </div>
    <div class="col-sm-2">
        <div class="row">
            <div class="col-sm-12 text-center">
                <div style="max-width:200px; margin: 0 auto;">
                    <?= $user->avatar ? '<img alt="" src="' . base_url() . 'assets/uploads/avatars/thumbs/' . $user->avatar . '" class="avatar">' : '<img alt="" src="' . base_url() . 'assets/images/' . $user->gender . '.png" class="avatar">'; ?>
                </div>
                <h4><?= lang('login_email'); ?></h4>
                <p style="word-wrap: break-word;"><i class="fa fa-envelope"></i> <?= $user->email; ?></p>
            </div>
        </div>
    </div>
    <div class="col-sm-10">
        <ul id="myTab" class="nav nav-tabs">
            <li class=""><a href="#edit" class="tab-grey"><?= lang('edit') ?></a></li>
            <?php if($id==$this->session->userdata('user_id') ){ ?>
                <li class=""><a href="#cpassword" class="tab-grey"><?= lang('change_password') ?></a></li>
            <?php } ?>
            <li class=""><a href="#avatar" class="tab-grey"><?= lang('avatar') ?></a></li>
        </ul>
        <div class="tab-content">
            <div id="edit" class="tab-pane fade in">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-edit nb"></i><?= lang('edit_profile'); ?></h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <?php 
                                    $attrib = array('class' => 'form-horizontal', 'data-toggle' => 'validator', 'role' => 'form');
                                    echo form_open('auth/edit_user/' . $user->id, $attrib);
                                ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <?php echo lang('first_name', 'first_name'); ?>
                                                <div class="controls">
                                                    <?php echo form_input('first_name', $user->first_name, 'class="form-control" id="first_name" required="required"'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <?php echo lang('last_name', 'last_name'); ?>
                                                <div class="controls">
                                                    <?php echo form_input('last_name', $user->last_name, 'class="form-control" id="last_name" required="required"'); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <?php echo lang('phone', 'phone'); ?>
                                                <div class="controls">
                                                    <input type="tel" name="phone" pattern="^[0]{0,1}[0-9]{10}$" class="form-control text-right" id="phone" value="<?= $user->phone ?>" data-bv-regexp-message="Please enter a valid mobile number"/>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <?php echo lang('email', 'email'); ?>
                                                <div class="controls">
                                                    <input type="email" id="email" name="email" class="form-control" value="<?=$user->email?>" />
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <?= lang('gender', 'gender'); ?>
                                                <div class="controls"> 
                                                    <?php
                                                        $ge[''] = array('male' => lang('male'), 'female' => lang('female'));
                                                        echo form_dropdown('gender', $ge, (isset($_POST['gender']) ? $_POST['gender'] : $user->gender), 'class="tip form-control" id="gender""');
                                                    ?>
                                                </div>
                                            </div>
                            				<div class="form-group">
                                                <label for="address">Address</label>
                                                <div class="controls">
                                                    <?php echo form_input('address', $user->address, 'class="form-control" id="address" '); ?>
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="select2State">State</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control select2State" data-value="text" id="select2State" name="state" value="<?=(isset($_POST['state'])?$_POST['state']:$user->state)?>"/>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="select2City">City</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control select2City" data-value="text" id="select2City" name="city" value="<?=(isset($_POST['city'])?$_POST['city']:$user->city)?>"/>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="pinCode">Pin Code</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control text-right" id="pinCode" name="pincode" pattern="[0-9]{6}|[0-9]{3}\s[0-9]{3}" value="<?=(isset($_POST['pincode'])?$_POST['pincode']:$user->pincode)?>" data-bv-regexp-message="Please enter a valid pin code"/>
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="dob">Date of Birth</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control date" id="dob" name="d_o_b" value="<?=(isset($_POST['d_o_b'])?$_POST['d_o_b']:$user->d_o_b)?>" readonly/>
                                                    
                                                </div>
                                            </div>
                                            
                                        </div>
                                        <?php if($can_update){?>
                                        <div class="col-md-6 col-md-offset-1">
                                            
                                            <div class="form-group">
                                                <label for="pfno">PF Account No</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control" id="pfno" name="pfno" value="<?=set_value('pfno',$user->pf_no)?>" />
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="share_account_no">Share Account No</label>
                                                <div class="controls">
                                                    <input type="text" class="form-control" id="share_account_no" name="share_account_no" value="<?=set_value('share_account_no',$user->share_account_no)?>" />
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="shareholder">Is shareholder?</label>
                                                <div class="checkbox">
                                                    
                                                        <input type="checkbox" name="is_shareholder" id="shareholder" value="1" <?=set_checkbox('is_shareholder',1,$user->is_shareholder==1)?> />
                                                        Yes
                                                    
                                                </div>
                                            </div>
                                            <div class="form-group">
                                                <label for="management">From management?</label>
                                                <div class="checkbox">
                                                    
                                                        <input type="checkbox" name="is_management" id="management" value="1" <?=set_checkbox('is_management',1,$user->is_management==1)?> />
                                                        Yes
                                                    
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="allow_cash">Allow Cash</label>
                                                <div class="checkbox">
                                                    
                                                        <input type="checkbox" name="allow_cash" id="allow_cash" value="1" <?=set_checkbox('allow_cash',1,$user->allow_cash==1)?>/>
                                                        Yes
                                                    
                                                </div>
                                            </div>

                                            <div class="form-group">
                                                <label for="is_employee">Is Employee?</label>
                                                <div class="checkbox">
                                                    
                                                        <input type="checkbox" name="is_employee" id="is_employee" value="1" <?=set_checkbox("is_employee",1,$user->is_employee==1)?>/>
                                                        Yes
                                                    
                                                </div>
                                            </div>
                                            
                                            <div class="form-group">
                                                <?= lang('status', 'status'); ?>
                                                <?php
                                                    $opt = array(1 => lang('active'), 0 => lang('inactive'));
                                                    echo form_dropdown('status', $opt, (isset($_POST['status']) ? $_POST['status'] : $user->active), 'id="status" required="required" class="form-control input-tip select" style="width:100%;"');
                                                ?>
                                            </div>
                                            
                                            <div class="form-group">
                                                <?= lang("group", "group"); ?>
                                                    <?php
                                                        foreach ($groups as $group) {
                                                            $gp[$group->id] = $group->description;
                                                        }
                                                        $group_id = (isset($_POST['group']) ? $_POST['group'] : $user->group_id);
                                                        echo form_dropdown('group', $gp, $group_id, 'id="group" required="required" class="form-control select" style="width:100%;"');
                                                    ?>
                                            </div>
                                            
                                            <div class="form-group">
                                                <?= lang("Hotel", "hotel_id"); ?>
                                                <?php
                                                        $hm[] = "Select Hotel";
                                                    foreach ($sel_hotel as $hotel) {
                                                            $hm[$hotel->id] = $hotel->hotel_name;
                                                    }
                                                    $hotel_id = set_value('hotel_id',$hotels);

                                                    echo form_dropdown('hotel_id[]', $hm, $hotel_id, 'id="hotel_id" class="form-control select" style="width:100%;" multiple');
                                                ?>
                                            </div>
                                            <?php
                                                if(empty($user->username))
                                                {
                                                ?>
                                                <div class="form-group">
                                                    <label for="username">Username</label>
                                                    <input type="text" class="form-control" name="username" value="<?=set_value('username')?>">
                                                </div>
                                                <?php
                                                }
                                                else
                                                {
                                                ?>
                                                <div class="form-group">
                                                    <label for="username">Username</label>
                                                    <input type="text" class="form-control" disabled value="<?=$user->username?>"/>
                                                </div>
                                                <?php    
                                                }
                                            ?>
                                            
                                            
                                            <?php // if($id!=$this->session->userdata('user_id') && $this->Admin){ ?>
                                                <div class="row">
                                                <div class="panel panel-warning">
                                                    <div class="panel-heading"><?= lang('if_you_need_to_rest_password_for_user') ?></div>
                                                    <div class="panel-body" style="padding: 5px;">
                                                        <div class="col-sm-12">      
                                                            <div class="form-group">
                                                                <?php echo lang('password', 'password'); ?>
                                                                <?php echo form_input($password,'','autocomplete="new-password"'); ?>
                                                            </div>
                                                            <div class="form-group">
                                                                <?php echo lang('confirm_password', 'password_confirm'); ?>
                                                                <?php echo form_input($password_confirm,'','autocomplete="new-password"'); ?>
                                                            </div>
                                                        </div>
                                                    </div>
                                                </div>
                                            </div>
                                            <?php ///} ?>
                                            
                                        </div>
                                        <?php }?>
                                    </div>
                                </div>
                                <?php echo form_hidden('id', $id); ?>
                                <?php echo form_hidden($csrf); ?>
                                <button type="button" class="btn btn-warning" onclick="window.location.reload()">Reset</button>
                                <?php echo form_submit('update', lang('update'), 'class="btn btn-primary"'); ?>
                                <?php echo form_close(); ?>
                            </div>
                            <!-- column -->
                        </div>
                        <!-- row -->
                    </div>
                    <!-- box-content -->
                </div>
                <!-- box -->
            </div>
            <!-- edit tab -->
            <?php if($id==$this->session->userdata('user_id') ){ ?>
            <div id="cpassword" class="tab-pane fade">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-key nb"></i><?= lang('change_password'); ?></h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <?php echo form_open("auth/change_password", 'id="change-password-form"'); ?>
                                <div class="row">
                                    <div class="col-md-12">
                                        <div class="col-md-5">
                                            <div class="form-group">
                                                <?php echo lang('old_password', 'curr_password'); ?> <br/>
                                                <?php echo form_password('old_password', '', 'class="form-control" id="curr_password" required="required" autocomplete="current-password"'); ?>
                                            </div>
                                            <div class="form-group">
                                                <label for="new_password"><?php echo sprintf(lang('new_password'), $min_password_length); ?></label>
                                                <br/>
                                                <?php echo form_password('new_password', '', 'class="form-control" autocomplete="new-password" id="new_password" required="required" pattern="(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}" data-bv-regexp-message="'.lang('pasword_hint').'"');
                                                ?>
                                                <span class="help-block"><?= lang('pasword_hint') ?></span>
                                            </div>
                                            <div class="form-group">
                                                <?php echo lang('confirm_password', 'new_password_confirm'); ?>
                                                <br/>
                                                <?php echo form_password('new_password_confirm', '', 'class="form-control" autocomplete="new-password" id="new_password_confirm" required="required" data-bv-identical="true" data-bv-identical-field="new_password" data-bv-identical-message="' . lang('pw_not_same') . '"');
                                                ?>
                                            </div>
                                            <?php echo form_input($user_id); ?>
                                            <p><?php echo form_submit('change_password', lang('change_password'), 'class="btn btn-primary"'); ?></p>
                                        </div>
                                    </div>
                                </div>
                                <?php echo form_close(); ?>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <?php }?>
            <div id="avatar" class="tab-pane fade">
                <div class="box">
                    <div class="box-header">
                        <h2 class="blue"><i class="fa-fw fa fa-file-picture-o nb"></i><?= lang('change_avatar'); ?></h2>
                    </div>
                    <div class="box-content">
                        <div class="row">
                            <div class="col-lg-12">
                                <div class="col-md-5">
                                    <div style="position: relative;">
                                        <?php if ($user->avatar) { ?>
                                        <img alt="" src="<?= base_url() ?>assets/uploads/avatars/<?= $user->avatar ?>" class="profile-image img-thumbnail">
                                        <a href="#" class="btn btn-danger btn-xs po" style="position: absolute; top: 0;" title="<?= lang('delete_avatar') ?>" data-content="<p><?= lang('r_u_sure') ?></p><a class='btn btn-block btn-danger po-delete' href='<?= site_url('auth/delete_avatar/' . $id . '/' . $user->avatar) ?>'> <?= lang('i_m_sure') ?></a> <button class='btn btn-block po-close'> <?= lang('no') ?></button>" data-html="true" rel="popover"><i class="fa fa-trash-o"></i></a>
                                        <br>
                                        <br>
                                        <?php } ?>
                                    </div>
                                    <?php echo form_open_multipart("auth/update_avatar"); ?>
                                        <div class="form-group">
                                            <?= lang("change_avatar", "change_avatar"); ?>
                                            <input type="file" data-browse-label="<?= lang('browse'); ?>" name="avatar" id="product_image" required="required" data-show-upload="false" data-show-preview="false" accept="image/*" class="form-control file"/>
                                        </div>
                                        <div class="form-group">
                                            <?php echo form_hidden('id', $id); ?>
                                            <?php echo form_hidden($csrf); ?>
                                            <?php echo form_submit('update_avatar', lang('update_avatar'), 'class="btn btn-primary"'); ?>
                                        </div>
                                    <?php echo form_close(); ?>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
            <!-- avatar tab pane -->
        </div>
        <!-- tab-content -->
    </div>
    <!-- col-sm-10 -->
</div>
<script>
    var groups = <?=json_encode($groups)?>;
    var group_permissions = <?=json_encode($groupPermissions)?>;
    $(function(){
        $('#change-password-form').bootstrapValidator({
                message: 'Please enter/select a value',
                submitButtons: 'input[type="submit"]'
        });
        
    
        // $("#group").change(function(){
            
        //     var group = $(this).val();

        //     var checkin_checkout_permission = group_permissions.find(x=>x.group_id==group && x.menu_name=="Booking" && (x.submenu_name=="Hotel_Checkin" || x.submenu_name=="Hotel_Checkout"))


        //     if(checkin_checkout_permission!=undefined){
        //         $("#hotel_id").prop('disabled',false);
        //     }else{
        //         $("#hotel_id").select2('val','');
        //         $("#hotel_id").prop('disabled',true);
        //     }
            
        // }).change();

    


    });

</script>