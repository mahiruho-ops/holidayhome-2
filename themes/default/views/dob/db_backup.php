<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php
    // echo "<pre>";
    // print_r();
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-cloud"></i><?= lang('Databse Backup')?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="form-group text-center">
                    <p><a href="<?=base_url('db-backup');?>" class="btn btn-primary">Take a Backup</a></p>
                </div>
            </div>
        </div>
    </div>
</div>