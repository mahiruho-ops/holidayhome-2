<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    //print_r($sel_facility);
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
              <label for="facility_name">Name</label>
              <input type="text" name="facility_name" id="facility_name" class="form-control" value="<?=set_value('facility_name',$sel_facility->name)?>" required>
            </div>
          </div>
          <div class="col-sm-4">
            <div class="form-group">
              <label for="facility_type">Type</label>
                        <select name="facility_type" id="facility_type" class="form-control" placeholder="Select Type" required>
                            <option value="<?=set_value('facility_type',$sel_facility->type)?>"><?=set_value('facility_type',$sel_facility->type)?></option>
                            <option value="Service" >Service</option>
                            <option value="Durable" >Durable</option>
                            <option value="Consumable" >Consumable</option>
                        </select>  
              <!-- <input type="text" name="facility_type" id="facility_type" class="form-control text-right" value="<?=set_value('facility_type',$sel_facility->type)?>" required min="0"> -->
            </div>
          </div>
          <div class="clearfix"></div>
          <!-- <div class="col-sm-4">
              <div class="form-group">
                  <label for="opening_quantity">Opening balance</label>
                  <?=form_input('opening_quantity',set_value('opening_quantity',$sel_facility->opening_quantity),'class="form-control" id="opening_quantity" data-bv-numeric="" required')?>
              </div>
          </div>
          <div class="col-sm-4">
              <div class="form-group">
                  <label for="opening_quantity_value">Opening quantity value</label>
                  <?=form_input('opening_quantity_value',set_value('opening_quantity_value',$sel_facility->opening_quantity_value),'class="form-control" id="opening_quantity_value" data-bv-numeric="" required')?>
              </div>
          </div>
          <div class="col-sm-4">
              <div class="form-group">
                  <label for="opening_quantity_date">Date</label>
                  <?=form_input('opening_quantity_date',set_value('opening_quantity_date',$this->sma->hrsd($sel_facility->opening_quantity_date)),'class="form-control date-no-future" required id="opening_quantity_date" readonly')?>
              </div>
          </div>
          <div class="col-sm-12">
            <div class="form-group">
              <label for="facility_description">Description</label>
              
              <textarea name="facility_description" id="facility_description" class="form-control skip" rows="4"><?=set_value('facility_description',$sel_facility->description)?></textarea>
                  
              
            </div>
          </div> --> 
          <div class="col-lg-12">
            <button type="button" onclick="window.location.reload()" class="btn btn-warning">Reset</button>
            <button type="submit" class="btn btn-primary">Submit</button>
          </div>
      </div>
    </div>
</div>
<?= form_close() ?>

<!-- <script type="text/javascript">
$(document).on('keyup','#facility_price',function(){
  if($(this).val()!=''){
    if(!$.isNumeric($(this).val())){
      toastr.error("Please Enter only numeric value");
      $(this).val('');
    }
  }
});
</script> -->