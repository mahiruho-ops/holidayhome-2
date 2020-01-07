<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php
    // echo "<pre>";
    // print_r();
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-cloud"></i><?= lang('Databse Restore')?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <?php echo form_open_multipart('db-restore'); ?>
                
                <div class="row">
                    <div class="col-sm-6 col-sm-offset-3">
                        <div class="form-group">
                            <div class="input-group">
                                <input type="file" name="restore_file" class="form-control file csv" data-browse-label="" data-show-upload="false">
                                <!-- <input type="text" name="fsafs"> -->
                                <div class="input-group-btn">
                                    <button type="submit" class="btn btn-primary" name="restore">Restore</button>
                                </div>
                            </div>
                        </div>  
                    </div>
                </div>
                <?php echo form_close();?>
            </div>
        </div>
    </div>
</div>