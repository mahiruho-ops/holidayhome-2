<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'category/add', 'id="action-form" data-toggle = "validator"');
    // print_r(test_url());
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>New Room Type</h2>
    </div>
    <div class="box-content">
      <p class="introtext">
          <?= lang('enter_info'); ?>
      </p>
      <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label for="category_name">Name</label>
              <input type="text" name="category_name" placeholder="E.g - Non Ac Deluxe Room" id="category_name" class="form-control" value="<?=set_value('category_name')?>" autocomplete="off" pattern ="^\d*[a-zA-Z\s][a-zA-Z0-9\s]*$" required>
            </div>
          </div>
          <div class="col-sm-12">
            <div class="form-group">
              <label>Facilities</label>
              <select class="form-control" id="facility_name" name="facility_name[]" multiple placeholder="Select Facility name">
                <!-- <option value="0">Select Facility name</option> -->
                <?php
                  foreach ($sel_facility as $facility_key => $facility_value) {
                    echo '<option value="'.$facility_value->id.'">'.$facility_value->name.'</option>';
                  }
                ?>
              </select>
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
