<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('category/update-category/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($sel_category);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Update Catgory</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="category_name">Catgory Name</label>
                    <input type="text" name="category_name" id="category_name" class="form-control" value="<?=set_value('category_name')?set_value('category_name'):$sel_category->name?>">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="category_price">Price</label>
                    <input type="text" name="category_price" id="category_price" class="form-control" value="<?=set_value('category_price')?set_value('category_price'):$sel_category->price?>">
                  </div>
                </div> 
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">sumbit</button>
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