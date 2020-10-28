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