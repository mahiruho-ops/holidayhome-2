<?php defined('BASEPATH') OR exit('No direct script access allowed');
    echo form_open('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Update Room Type</h2>
    </div>
    <div class="box-content">
      <p class="introtext">
          <?= lang('enter_info'); ?>
      </p>
      <div class="row">
          <div class="col-sm-12">
            <div class="form-group">
              <label for="category_name">Name</label>
              <input type="text" name="category_name" placeholder="E.g - Non Ac Deluxe Room" id="category_name" class="form-control" value="<?=set_value('category_name')?set_value('category_name'):$sel_category->name?>" pattern ="^\d*[a-zA-Z\s][a-zA-Z0-9\s]*$" required>
            </div>
          </div>

          <div class="col-sm-12">
            <div class="form-group">
              <label>Facilities</label>
              <?php
                $arr = array();
                $value_array = array();
                foreach ($sel_facility as $facility_key => $facility_value) {
                  
                  $arr[$facility_value->id] = $facility_value->name;
                }
                foreach ($sel_category->category_facility as $key => $value) {
                  $value_array[] = $value->facility_id;
                }
                echo form_dropdown('facility_name',$arr,$value_array,'class="form-control" id="facility_name" name="facility_name[]" multiple placeholder="Select Facility name"');
              ?>
              
            </div>
          </div>
           
         
          <div class="col-lg-12">
            <button type="button" class="btn btn-warning" onclick="window.location.reload()">Reset</button>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
      </div>
        
    </div>
</div>
<?= form_close() ?>

