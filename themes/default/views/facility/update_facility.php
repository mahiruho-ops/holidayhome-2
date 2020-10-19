<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($sel_facility);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Update inventory</h2>
    </div>
    <div class="box-content">
      <p class="introtext">
          <?= lang('enter_info'); ?>
      </p>
      <div class="row">
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_name">Item Name</label>
              <input type="text" name="facility_name" id="facility_name" class="form-control" value="<?=set_value('facility_name',$sel_facility->name)?>" required>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_quantity">Quantity</label>
              <input type="text" name="facility_quantity" id="facility_quantity" class="form-control text-right" value="<?=set_value('facility_quantity',$sel_facility->quantity)?>" required min="0">
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_price">Price</label>
              <input type="text" name="facility_price" id="facility_price" class="form-control text-right" value="<?=set_value('facility_price',$sel_facility->price)?>" min="0" required>
            </div>
          </div> 
          <div class="col-lg-12">
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
      </div>
    </div>
</div>
<?= form_close() ?>

<script type="text/javascript">
$(document).on('keyup','#facility_price',function(){
  if($(this).val()!=''){
    if(!$.isNumeric($(this).val())){
      toastr.error("Please Enter only numeric value");
      $(this).val('');
    }
  }
});
</script>