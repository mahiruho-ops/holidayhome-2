<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
echo form_open();
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Deduction Master'); ?></h2>
		
 </div>
	<div class="box-content">
    <div class="row">
       <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>

        <div class="col-sm-3">
        	<div class="form-group">
        		<label>Name:</label>
        		<input type="text" name="deduction_name" id="deduction_name" class="form-control" value="<?=$deduction->deduction_name?>" required>
        	</div>
        </div>
        <div class="col-sm-3">
        	<div class="form-group">
        		<label>%</label>
        		<input type="text" name="deduction_percent" class="form-control per" value="<?=$deduction->deduction_percent==0?'':$deduction->deduction_percent?>" <?=$deduction->deduction_percent==0?'readonly':''?>>
        	</div>
        </div>

        <div class="hr col-sm-1 col-lg-1">
        	/
        </div>
        <div class="col-sm-3">
        	<div class="form-group">
        		<label>Amount</label>
        		<input type="text" name="deduction_amount" class="form-control deduction_amount" value="<?=$deduction->deduction_amount==0.0000?'':$deduction->deduction_amount?>" <?=$deduction->deduction_amount==0.0000?'readonly':''?>>
        	</div>
        </div>
        <div class="col-sm-2">
        	<div class="form-group">
        		<label>In Words	</label>
        	</div>
        </div>
        <div class="col-sm-12">
        	<button class="btn btn-primary" type="submit">Update</button>
        </div>
      </div>
    </div>
	</div>
</div>
<?php
echo form_close();
?>
<style type="text/css">
	.hr
    {
		position: relative;
		font-size: 25px;
	    color: #777;
	    padding-left: 40px;
	    padding-top: 25px;
	}
</style>
<script type="text/javascript">
    $(document).ready(function(){
        $('.per').change(function(){
            if (this.value=='') {
                $('.deduction_amount').attr('readonly', false);
            }
            else{
                $('.deduction_amount').attr('readonly', true);
            }
            

        });
        $('.deduction_amount').change(function(){
            if (this.value=='') {
                $('.per').attr('readonly', false);
            }
            else{
                $('.per').attr('readonly', true);
            }
            

        });

    });
</script>