<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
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
        		<input type="text" name="" id="" class="form-control">
        	</div>
        </div>
        <div class="col-sm-3">
        	<div class="form-group">
        		<label>%</label>
        		<input type="text" name="" class="form-control" >
        	</div>
        </div>

        <div class="hr col-sm-1 col-lg-1">
        	/
        </div>
        <div class="col-sm-3">
        	<div class="form-group">
        		<label>Amount</label>
        		<input type="text" name="" class="form-control">
        	</div>
        </div>
        <div class="col-sm-2">
        	<div class="form-group">
        		<label>In Words	</label>
        	</div>
        </div>
        <div class="col-sm-12">
        	<button class="btn btn-primary" type="submit">Submit</button>
        </div>
        
      </div>
    </div>
	</div>
</div>

<style type="text/css">

	.hr{
		
		position: relative;
		font-size: 25px;
	    color: #777;
	    padding-left: 40px;
	    padding-top: 25px;
	}
	
</style>
