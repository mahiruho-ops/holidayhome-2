<?php defined('BASEPATH') OR exit('No direct script access allowed');
   //var_dump($subjects);
   ?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('source_name'); ?></h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        <?php echo lang('enter_info'); ?>
                    </p>

                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Source Name:</label>
                            <input type="text" name="" class="form-control" id="">
                        </div>
                    </div>
                    
                    <div class="col-sm-12">
                        <button class="btn btn-primary" type="button">Submit</button>
                        <button class="btn btn-danger" type="button">Reset</button>
                    </div>
                    
                    

                </div>
            </div>
        </div>
    </div>
    <style type="text/css">
        .imageThumb {
            max-height: 90px;
            min-height: 90px;
            border: 2px solid;
            padding: 1px;
            width: 100px;
            cursor: pointer;
        }
        
        .small_select {
            width: 10% !important;
        }
        
        .pip {
            display: inline-block;
            margin: 10px 10px 0 0;
        }
    </style>