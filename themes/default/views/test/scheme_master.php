<?php defined('BASEPATH') OR exit('No direct script access allowed');
   //var_dump($subjects);
   ?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('scheme_master'); ?></h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        <?php echo lang('enter_info'); ?>
                    </p>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Scheme Id:</label>
                            <input type="text" name="" class="form-control" id="">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Scheme Name:</label>
                            <input type="text" name="" class="form-control" id="">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Scheme Namber:</label>
                            <input type="text" name="" class="form-control" id="">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Utilization Approach:</label>
                            <select class="form-control" name="" id="s">
                                <option>FIFO</option>
                                <option>LIFO</option>
                                <option>Manual</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <button class="btn btn-primary" type="button">Submit</button>
                        <button class="btn btn-danger" type="button">Reset</button>
                    </div>
                    
                    <div class="col-sm-12">
                    	<h2>List of Schemes</h2>
                        <div class="table-responsive">
                            <table class="table table-bordered">
                                <thead>
                                    <th>Scheme Id:</th>
                                    <th>Scheme Name:</th>
                                    <th>Scheme Namber:</th>
                                    <th>Utilization Approach:</th>
                                </thead>
                                <tbody>
                                	<tr>
                                		<td>aaa</td>
                                		<td>aaa</td>
                                		<td>aaa</td>
                                		<td>aaa</td>
                                	</tr>
                                </tbody>
                            </table>
                        </div>    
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