<?php defined('BASEPATH') OR exit('No direct script access allowed');
   //var_dump($subjects);
   ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('View Raise Bill'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?php echo lang('enter_info'); ?>
                </p>
                <?php
                    // $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                    // echo form_open_multipart("add-bill", $attrib);
                ?>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Supplier Name</label>
                        <input type="text" name="" class="form-control" id="" readonly>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Supplier ID</label>
                        <input type="text" name="supplier_code" class="form-control" id="supplier_code" readonly>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel-group" id="accordion">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                           <a data-toggle="collapse" data-target="#accordion">Supplier Details</a>
                        </h4>
                            </div>
                            <div id="collapse1" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <h2>Contact Details </h2>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                                <th>Location</th>
                                                <th>State</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td id="sup_contact"></td>
                                                    <td id="sup_email"></td>
                                                    <td id="sup_address"></td>
                                                    <td></td>
                                                    <td></td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <h2>Identification Card Details</h2>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <th class="col-sm-1">Sl. No.</th>
                                                <th>PAN</th>
                                                <th>Trade Licence</th>
                                                <th>GSTIN</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>1.</td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading" id="sup_pan_no"></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img id="sup_pan_image" src="" style="width: 60px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading" id="sup_trade_no"></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img id="sup_trade_image" src="" style="width: 60px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading" id="sup_gst_no"></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img id="sup_gst_image" src="" style="width: 60px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                           <a data-toggle="collapse" data-target="#collapse2" >Bill Details</a>
                        </h4>
                            </div>
                            <div id="collapse2" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Supplier Bill No</label>
                                            <input type="text" name="supplier_bill" class="form-control" id="supplier_bill" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Supplier Bill Date</label>
                                            <input type="text" name="supplier_bill_date" class="form-control date" id="supplier_bill_date" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Recv. No.</label>
                                            <input type="text" name="received_no" class="form-control" id="received_no" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Recv. Dt.</label>
                                            <input type="text" name="received_date" class="form-control date" id="received_date" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Attachment</label>
                                            <!-- <input id="bill_files" onclick="file_fun(this.id);" type="file" data-browse-label="" name="bill_files[]" data-show-upload="false" data-show-preview="false" class="form-control file">  -->
                                        </div>
                                    </div>
                                    <div id="bill_files_thumbs" class="col-sm-4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                           <a data-toggle="collapse" data-target="#collapse3">Work Order Details</a>
                        </h4>
                            </div>
                            <div id="collapse3" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Work Order Number</label>
                                            <input type="text" name="work_order" class="form-control" id="work_order" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Work Order Date</label>
                                            <input type="text" name="work_order_date" class="form-control date" id="work_order_date" autocomplete="off" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Tax</label>
                                            <input type="text" name="" class="form-control" id="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Work Order Amount.</label>
                                            <input type="text" name="work_order_amount" class="form-control" id="work_order_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Amount Type</label>
                                            <input type="text" name="" class="form-control" id="" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label>Attachment</label>
                                            <!-- <input id="work_order_files" onclick="file_fun(this.id);" type="file" data-browse-label="" name="work_order_files[]" data-show-upload="false" data-show-preview="false" class="form-control file">  -->
                                        </div>
                                    </div>
                                    <div id="work_order_files_thumbs" class="col-sm-4"></div>
                                    <div class="col-sm-12">
                                        <div class="form-group"><p><input type="checkbox" name="add_amount" id="add_more_work_amount"><span style="padding: 0 10px;">Click here If include some additional expenses in this work order.</span></p></div>
                                    </div>
                                    <div id="extra_amount" class="col-sm-4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                           <a data-toggle="collapse" data-target="#collapse4">Amount Details</a>
                        </h4>
                            </div>
                            <div id="collapse4" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Bill Amount</label>
                                            <input type="text" name="bill_amount" class="form-control" id="bill_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Tax Amount</label>
                                            <input type="text" name="tax_amount" class="form-control" id="tax_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Gross Amount</label>
                                            <input type="text" name="gross_amount" class="form-control" id="gross_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Net Amout</label>
                                            <input type="text" name="net_amount" class="form-control" id="net_amount" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Amount in Words</label>
                                            <input type="text" name="amount_in_word" class="form-control" id="amount_in_word" readonly>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Particulars</label>
                                            <input type="text" name="particulars" class="form-control" id="particulars" readonly>
                                        </div>
                                    </div>                                    
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Remarks</label>
                                            <input type="text" name="remarks" class="form-control" id="remarks" readonly>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <button class="btn btn-primary" type="submit">Print</button>
                    <!-- <button class="btn ">View Bill History</button> -->
                </div>
                <!-- <div class="col-sm-12 mt-10">
                    <div class="panel-group">
                        <div class="panel panel-default">
                            <div class="panel-heading">Supplier's Bill Histoy</div>
                            <div class="panel-body">
                                <div class="table-responsive">
                                    <table class="table table-bordered">
                                        <thead>
                                            <th>KM Bill ID</th>
                                            <th>Supplier Bill No.</th>
                                            <th>Bill Dt</th>
                                            <th>Bill Amount</th>
                                            <th>Approved Amount</th>
                                            <th>Paid Amount</th>
                                            <th>Due Amount</th>
                                            <th>Status</th>
                                            <th>W.O.</th>
                                            <th>Status Dt.</th>
                                        </thead>
                                        <tbody>
                                            <tr>
                                                <td>Test</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                                <td>text</td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div> -->
                <!-- <?php echo form_close(); ?> -->
            </div>
        </div>
    </div>
</div>
<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-body">
                <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span></button>
                <img src="" class="imagepreview" style="width: 100%;">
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
   .pop {
   cursor: crosshair;
   }
   .panel-collapse {
       margin-top: 0;
      background: transparent;
      padding-top: 0;
   }
   .mt-30{
      margin-top: 30px;
   }
   .mt-10{
      margin-top: 10px;
   }
   .panel-collapse.collapse .panel-body{
       padding: 0px;
   }
   .panel-body h2{
      margin-top: 10px;
      margin-bottom: 10px;
      margin-left: 5px;
   }
</style>
