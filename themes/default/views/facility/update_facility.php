<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'facility/update-facility/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($sel_facility);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Update Facility</h2>
    </div>
    <div class="box-content">
      <p class="introtext">
          <?= lang('enter_info'); ?>
      </p>
      <div class="row">
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_name">Facility Name</label>
              <input type="text" name="facility_name" id="facility_name" class="form-control" value="<?=set_value('facility_name')?set_value('facility_name'):$sel_facility->name?>" required>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_price">Price</label>
              <input type="text" name="facility_price" id="facility_price" class="form-control" value="<?=set_value('facility_price',0)?set_value('facility_price',0):$sel_facility->price?>" required>
            </div>
          </div> 
          <div class="col-lg-12">
            <button type="submit" class="btn btn-primary">Sumbit</button>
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