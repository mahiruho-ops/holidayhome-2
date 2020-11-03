<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php
$wm = array('0' => lang('no'), '1' => lang('yes'));
$ps = array('0' => lang("disable"), '1' => lang("enable"));
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-cog"></i><?= lang('system_settings'); ?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('update_info'); ?></p>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo form_open_multipart("", $attrib);
        ?>
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <label for="password_update_days">Password update</label>
                    <input type="text" class="form-control" value="<?=set_value('password_update_days',$setting->password_update_days)?>" name="password_update_days" id="password_update_days" min="0"/>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="advance_booking_days">Advance booking days</label>
                    <input type="text" class="form-control" value="<?=set_value('advance_booking_days',$setting->advance_booking_days)?>" name="advance_booking_days" id="advance_booking_days" min="0"/>
                </div>
            </div>

            <div class="col-md-4">
                <div class="form-group">
                    <label for="management_preference">Management preference</label>
                    <input type="text" class="form-control" value="<?=set_value('management_preference',$setting->management_preference)?>" name="management_preference" id="management_preference" min="0"/>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="management_booking_in_a_month">Management booking per month</label>
                    <input type="text" class="form-control" value="<?=set_value('management_booking_in_a_month',$setting->management_booking_in_a_month)?>" name="management_booking_in_a_month" id="management_booking_in_a_month" min="0"/>
                </div>
            </div>
            <div style="clear: both; height: 10px;"></div>
            <div class="col-md-12">
                <div class="form-group">
                    <div class="controls">
                        <button type="submit" class="btn btn-primary">Update Settings</button>
                        
                    </div>
                </div>
            </div>
        </div>
        <?= form_close(); ?>
    </div>
</div>
<br/>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-cog"></i>Contact information</h2>
    </div>
    <div class="box-content">

        <?php
            $k = 1;
            foreach($contacts as $contact)
            {
            ?>
            <div class="panel panel-primary">
                <div class="panel-heading">
                    <h4 class="panel-title" style="color:black;font-weight:bold;"><?=$contact->addressName?></h4>
                </div>
                <div class="panel-content">
                    <?= form_open("setting/updatecontact",$attrib)?>

                    <div class="panel-body">
                        <input type="hidden" name="contactId" value="<?=$contact->id?>"/>
                        <div class="form-row">
                            <div class="col-sm-6 col-md-5">
                                <div class="form-group">
                                    <label for="addressName_<?=$k?>">Address Name</label>
                                    <input type="text" name="addressName" id="addressName_<?=$k?>" value="<?=$contact->addressName?>" class="form-control" required/>
                                </div>

                                <div class="form-group">
                                    <label for="addressLine1_<?=$k?>">Address Line 1</label>
                                    <input type="text" name="addressLine1" id="addressLine1_<?=$k?>" value="<?=$contact->addressLine1?>" class="form-control" required/>
                                </div>

                                <div class="form-group">
                                    <label for="addressLine2_<?=$k?>">Address Line 2</label>
                                    <input type="text" name="addressLine2" id="addressLine2_<?=$k?>" value="<?=$contact->addressLine2?>" class="form-control"/>
                                </div>

                                <div class="form-group">
                                    <label for="pin_<?=$k?>">Pin code</label>
                                    <input type="text" name="pin" id="pin_<?=$k?>" value="<?=$contact->pinCode?>" class="form-control" required/>
                                </div>
                            </div>
                            <div class="col-sm-6 col-md-5 col-md-offset-2">
                                <div class="form-group">
                                    <label for="city_<?=$k?>">City</label>
                                    <input type="text" name="city" id="city_<?=$k?>" value="<?=$contact->city?>" class="form-control" required/>
                                </div>

                                <div class="form-group">
                                    <label for="state_<?=$k?>">State</label>
                                    <input type="text" name="state" id="state_<?=$k?>" value="<?=$contact->state?>" class="form-control"/>
                                </div>

                                <div class="form-group">
                                    <label for="contact_<?=$k?>">Contact number</label>
                                    <input type="text" name="contact" id="contact_<?=$k?>" value="<?=$contact->contact?>" class="form-control"/>
                                </div>

                                <div class="form-group">
                                    <label for="email_<?=$k?>">Email</label>
                                    <input type="email" name="email" id="email_<?=$k?>" value="<?=$contact->email?>" class="form-control"/>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="panel-footer">
                        <div style="display:flex; justify-content:space-between;">
                            <button type="submit" class="btn btn-warning">Update</button>
                            <a href="#" class="btn btn-danger" data-toggle="popover" title="Delete Contact" data-placement="left" data-content="<p>Are you sure you want to delete this?</p><div class='btn-group'><a href='<?=base_url('setting/deletecontact/'.$contact->id)?>' class='btn btn-danger btn-sm'>Yes</a><button type='button' class='btn btn-default btn-sm'>No</button></div>" data-html="true" data-trigger="focus">Delete</a>
                        </div>
                    </div>
                    <?=form_close();?>
                </div>
            </div>
            <?php
            $k++;
            }
        ?>


        <div class="panel panel-default">
            <div class="panel-heading">
                <h4 class="panel-title">New contact</h4>
            </div>
            <div class="panel-content">
                <?= form_open('setting/newcontact',$attrib);?>
                <div class="panel-body">
                    <div class="form-row">
                        <div class="col-sm-6 col-md-5">
                            <div class="form-group">
                                <label for="newAddressName">Address Name</label>
                                <input type="text" name="newAddressName" id="newAddressName" value="<?=set_value("newAddressName")?>" class="form-control" required/>
                            </div>

                            <div class="form-group">
                                <label for="newAddressLine1">Address Line 1</label>
                                <input type="text" name="newAddressLine1" id="newAddressLine1" value="<?=set_value("newAddressLine1")?>" class="form-control" required/>
                            </div>

                            <div class="form-group">
                                <label for="newAddressLine2">Address Line 2</label>
                                <input type="text" name="newAddressLine2" id="newAddressLine2" value="<?=set_value("newAddressLine2")?>" class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="newPin">Pin code</label>
                                <input type="text" name="newPin" id="newPin" value="<?=set_value("newPin")?>" class="form-control" required/>
                            </div>
                        </div>
                        <div class="col-sm-6 col-md-5 col-md-offset-2">
                            <div class="form-group">
                                <label for="newCity">City</label>
                                <input type="text" name="newCity" id="newCity" value="<?=set_value("newCity")?>" class="form-control" required/>
                            </div>

                            <div class="form-group">
                                <label for="newState">State</label>
                                <input type="text" name="newState" id="newState" value="<?=set_value("newState")?>" class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="newContact">Contact number</label>
                                <input type="text" name="newContact" id="newContact" value="<?=set_value("newContact")?>" class="form-control"/>
                            </div>

                            <div class="form-group">
                                <label for="newEmail">Email</label>
                                <input type="email" name="newEmail" id="newEmail" value="<?=set_value("newEmail")?>" class="form-control"/>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="panel-footer">
                    <button type="submit" class="btn btn-primary">Save</button>
                </div>
                <?= form_close();?>
            </div>
        </div>
    </div>
</div>