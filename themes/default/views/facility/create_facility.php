<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'facility/add', 'id="action-form" data-toggle = "validator"');
    // print_r($this->Client_id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>New Facility</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="facility_name">Facility Name</label>
                    <input type="text" name="facility_name" id="facility_name" class="form-control" value="<?=set_value('facility_name')?>" placeholder="Facility Name" required>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="facility_price">Price</label>
                    <input type="text" name="facility_price" id="facility_price" class="form-control text-right" value="<?=set_value('facility_price',"00.00")?>" required>
                  </div>
                </div> 
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Submit</button>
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
<script type="text/javascript">
$(document).ready(function(){
    $(document).on('keyup','#facility_price',function(){
        if($(this).val()!=''){
            if(!$.isNumeric($(this).val())){
                toastr.error("Please Enter only numeric value");
                $(this).val('');
            }
        }
    });
    $(document).on('keyup','#facility_name',function(){
        if($(this).val()!=''){
            if($.isNumeric($(this).val())){
                toastr.error("Please Enter only Character value");
                $(this).val('');
            }
        }
    });
});
</script>