<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('hotel/add', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Add Facility</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="hotel_name">Hotel Name</label>
                    <input type="text" name="hotel_name" id="hotel_name" class="form-control" value="<?=set_value('hotel_name')?>" placeholder="Enter Hotel Name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="addrs	">Address</label>
                    <input type="text" name="addrs" id="addrs" class="form-control" value="<?=set_value('addrs')?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="streat">Streat</label>
                    <input type="text" name="streat" id="streat" class="form-control" value="<?=set_value('streat')?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" name="city" id="city" class="form-control" value="<?=set_value('city')?>"  placeholder="City name">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" name="state" id="state" class="form-control" value="<?=set_value('state')?>" placeholder="State name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country" class="form-control" value="<?=set_value('country')?>" placeholder="Country name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="pin_code">Pin Code</label>
                    <input type="text" name="pin_code" id="pin_code" class="form-control" value="<?=set_value('pin_code')?>" placeholder="Pin Code">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control" value="<?=set_value('latitude')?>" placeholder="Latitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control" value="<?=set_value('longitude')?>" placeholder="Longitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control" value="<?=set_value('contact')?>" placeholder="Contact">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" id="status" >
                      <option>-- Select Status --</option>
                      <option value="Active">Active</option>
                      <option value="Deactive">Deactive</option>
                      <option value="Comming_Soon">Comming Soon</option>
                    </select>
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
<style type="text/css">
  .display{
    display: block;
  }
  .mar-top{
    margin-top: 30px;
  }
</style> 