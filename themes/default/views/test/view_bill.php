<?php defined('BASEPATH') OR exit('No direct script access allowed');
   //var_dump($subjects);
   ?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('View Bill'); ?></h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        <?php echo lang('enter_info'); ?>
                    </p>
                    <div class="panel-group ">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                  <a data-toggle="collapse" data-target="#collapse1" >Supplier Details</a>
                                </h4>
                            </div>
                            <div id="collapse1" class="panel-collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Supplier Name</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->party_name?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Supplier ID</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->party_auto_id?>">
                                        </div>
                                    </div>
                                    <h2>Contact Details </h2>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <th>Mobile</th>
                                                <th>Email</th>
                                                <th>Address</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>
                                                        <?=$sel_supplier->contact_no?>
                                                    </td>
                                                    <td>
                                                        <?=$sel_supplier->email_id?>
                                                    </td>
                                                    <td>
                                                        <?=$sel_supplier->address?>
                                                    </td>
                                                </tr>
                                            </tbody>
                                        </table>
                                    </div>
                                    <h2>Identification Card Details</h2>
                                    <div class="table-responsive">
                                        <table class="table table-bordered">
                                            <thead>
                                                <th>Sl. No.</th>
                                                <th>PAN</th>
                                                <th>Trade Licence</th>
                                                <th>GSTIN</th>
                                            </thead>
                                            <tbody>
                                                <tr>
                                                    <td>s</td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading"><?=$sel_supplier->pan_no?></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img src="<?=base_url('assets/uploads/party_master_files/'.$sel_supplier->pan_image)?>" style="width: 60px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading"><?=$sel_supplier->tl_no?></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img src="<?=base_url('assets/uploads/party_master_files/'.$sel_supplier->tl_image)?>" style="width: 60px;">
                                                                </div>
                                                            </div>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div class="media">
                                                            <div class="media-body">
                                                                <h4 class="media-heading"><?=$sel_supplier->gstin?></h4>
                                                            </div>
                                                            <div class="media-right">
                                                                <div class="pop">
                                                                    <img src="<?=base_url('assets/uploads/party_master_files/'.$sel_supplier->gstin_image)?>" style="width: 60px;">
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
                                  <a data-toggle="collapse" data-target="#collapse2">Bill Details</a>
                                </h4>
                            </div>
                            <div id="collapse2" class="panel-collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Supplier Bill</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->supplier_bill_no?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Supplier Bill Date</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->supplier_bill_date)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Recv. No.</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->bill_received_no?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Recv. Dt.</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->bill_received_date)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>S.D. Amount</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->bill_received_date)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Attachment</label>
                                        </div>
                                    </div>
                                    <div id="thumbs" class="col-sm-4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                  <a data-toggle="collapse" data-target="#collapse3" >Work Order Details</a>
                                </h4>
                            </div>
                            <div id="collapse3" class="panel-collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Work Order No.</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->work_order_no?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Work Order Date</label>
                                            <input type="text" name="" class="form-control " id="" readonly value="<?=$this->sma->hrsd($sel_supplier->work_order_date)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Work Order Amount</label>
                                            <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->work_order_amount?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Payment Type</label>
                                            <input type="text" name="" class="form-control" readonly id="" value="<?=$sel_supplier->amount_type?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-6">
                                        <div class="form-group">
                                            <label>Attachment</label>
                                            <img src="<?=base_url('assets/uploads/raise_bill/'.$sel_supplier->work_order_file)?>" style="width: 60px;">
                                        </div>
                                    </div>
                                    <div id="thumbs" class="col-sm-4"></div>
                                </div>
                            </div>
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                  <a data-toggle="collapse" data-target="#collapse4" >Bill Status Log</a>
                                </h4>
                            </div>
                            <div id="collapse4" class="panel-collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table table-bordered">
                                                <thead>
                                                    <th>Status No.</th>
                                                    <th>Status Date</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>Text</td>
                                                        <td>Text</td>
                                                    </tr>
                                                </tbody>
                                            </table>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>

                                                            <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner1">Payment History</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner1" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table class="table-bordered table">
                                                            <thead>
                                                                <th>Amount</th>
                                                                <th>In Words</th>
                                                                <th>%</th>
                                                                <th>Paid Date</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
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
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner2">Deduction Details</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner2" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table class="table table-bordered" id="deduction_tab">
                                                           <thead>
                                                              <tr>
                                                                <th>Type</th>
                                                                <th>%</th>
                                                                <th>Deduct Amount</th>
                                                                <th>In Words</th>
                                                             </tr>
                                                           </thead>
                                                           <tbody>
                                                              <tr>
                                                                 <td>Text</td>
                                                                 
                                                                 <td>
                                                                    <input type="text" name="" class="form-control" id="" readonly>
                                                                 </td>
                                                                 <td>
                                                                    <input type="text" name="" id="" class="form-control" readonly>
                                                                 </td>
                                                                 <td></td>
                                                              </tr>
                                                           </tbody>
                                                        </table>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label>Total Deduction:  <span id="total_deduction_amount"></span></label>
                                                    </div>
                                                    <div class="col-sm-4">
                                                        <label>Amount in Words</label>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner3">Scheme History</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner3" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-sm-6">
                                                   <div class="form-group">
                                                      <label>Scheme Name</label>
                                                      <input type="text" name="" class="form-control" readonly>
                                                   </div>
                                                </div>
                                                <div class="col-sm-6">
                                                   <label>Selection Model</label>
                                                   <div class="form-group">
                                                      <button type="button" class="btn btn-primary">FIFO</button>
                                                      <button type="button" class="btn btn-warning" disabled>LIFO</button>
                                                      <button type="button" class="btn btn-info" disabled>Manual</button>
                                                   </div>
                                                </div>
                                                <div class="col-sm-12 p-0">
                                                   <div class="table-responsive">
                                                      <table class="table table-bordered">
                                                         <thead>
                                                            <th>Allotment No.</th>
                                                            <th>Allotment Date</th>
                                                            <th>Allotment Amount</th>
                                                            <th class="col-sm-4">Purpose</th>
                                                            <th >Drawing Amount</th>
                                                         </thead>
                                                         <tbody>
                                                         </tbody>
                                                      </table>
                                                   </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner4">Cheque Details</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner4" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                
                                                <div class="table-responsive">
                                                    <table class="table-bordered table">
                                                        <thead>
                                                            <th>Cheque No.</th>
                                                            <th>Cheque Status</th>
                                                            <th>Account No.</th>
                                                            <th>Bank Name</th>
                                                            <th>Amount</th>
                                                            <th>Collecting Person</th>
                                                            <th>Collecting Date & Time</th>
                                                            <th>Collecting Person Contact No.</th>
                                                        </thead>
                                                        <tbody>
                                                            <tr>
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
                                    <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner5">S.D</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner5" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table class="table-bordered table">
                                                            <thead>
                                                                <th>SD Charge</th>
                                                                <th>Amount</th>
                                                                <th>Date</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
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
                                    </div>
                                    <!-- <div class="panel panel-default">
                                        <div class="panel-heading">
                                            <h4 class="panel-title">
                                                <a data-toggle="collapse" href="#recurring_inner6">SD Refund</a>
                                            </h4>
                                        </div>
                                        <div id="recurring_inner6" class="panel-collapse collapse in">
                                            <div class="panel-body">
                                                <div class="col-sm-12">
                                                    <div class="table-responsive">
                                                        <table class="table-bordered table">
                                                            <thead>
                                                                <th>Refund Date</th>
                                                                <th>Amount</th>
                                                                <th>%<th>
                                                                <th>Paid Date</th>
                                                            </thead>
                                                            <tbody>
                                                                <tr>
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

                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" href="#sd_refund">SD Refund</a>
                                </h4>
                            </div>
                            <div id="sd_refund" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table-bordered table">
                                                <thead>
                                                    <th>Refund Date</th>
                                                    <th>Amount</th>
                                                    <th>Cheque No.</th>
                                                    <th>Cheque Status</th>
                                                    <th>Cheque Date</th>
                                                    <th>Account No. </th>
                                                    <th>Bank Name</th>
                                                    <th>Collecting Person</th>
                                                    <th>Collecting Date & Time  </th>
                                                    <th>Collecting Person Contact No.</th>
                                                </thead>
                                                <tbody>
                                                    <tr>
                                                        <td>text</td>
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
                        </div>
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <h4 class="panel-title">
                                    <a data-toggle="collapse" href="#related_bill">Related Bills</a>
                                </h4>
                            </div>
                            <div id="related_bill" class="panel-collapse collapse in">
                                <div class="panel-body">
                                    <div class="col-sm-12">
                                        <div class="table-responsive">
                                            <table class="table-bordered table">
                                                <thead>
                                                	<th>Sl. No.</th>
                                                    <th>Bill Id</th>
                                                    <th>Bill Date</th>
                                                    <th>Amount</th>
                                                    
                                                </thead>
                                                <tbody>
                                                    <tr>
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
            
            .pop {
                cursor: crosshair;
            }
            
            .panel-collapse {
                margin-top: 0;
                background: transparent;
                padding-top: 0;
            }
            
            .mt-30 {
                margin-top: 30px;
            }
            
            .mt-10 {
                margin-top: 10px;
            }
            
            .p-0 {
                padding: 0 !important;
            }
            
            .panel.panel-default {
                border-radius: 0;
            }
        </style>
        <script type="text/javascript">
            $('input').each(function() {
                $(this).attr('readonly', 'readonly');
            });
        </script>