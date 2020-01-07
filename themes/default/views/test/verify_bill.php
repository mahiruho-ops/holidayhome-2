<?php defined('BASEPATH') OR exit('No direct script access allowed');
   // var_dump($sel_supplier);
   // print_r($sel_supplier);
// print_r($sel_deduction);
?>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('verify_bill'); ?></h2>
   </div>
   <div class="box-content">
      <div class="row">
         <div class="col-lg-12">
            <p class="introtext">
               <?php echo lang( 'enter_info'); ?>
            </p>
            <?php
               $attrib = array('data-toggle' => 'validator', 'role' => 'form');
               echo form_open_multipart("verify-bill/".$id, $attrib);
               echo form_hidden('id',$id);
               echo form_hidden('pay_count',$sel_supplier->pay_count);
            ?>
             <div class="col-sm-12">
               <div class="panel-group" id="accordion">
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
                                       <td><?=$sel_supplier->contact_no?></td>
                                       <td><?=$sel_supplier->email_id?></td>
                                       <td><?=$sel_supplier->address?></td>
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
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Supplier Bill</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->supplier_bill_no?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Supplier Bill Date</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->supplier_bill_date)?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Recv. No.</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->bill_received_no?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Recv. Dt.</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->bill_received_date)?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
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
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Work Order</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->work_order?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Work Order Date</label>
                                 <input type="text" name="" class="form-control " id="" readonly value="<?=$this->sma->hrsd($sel_supplier->work_order_date)?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Work Order Amount.</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->work_order_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Payment Type</label>
                                 <input type="text" name="" class="form-control" readonly id="" value="<?=$sel_supplier->amount_type?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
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
                           <a data-toggle="collapse" data-target="#collapse4">Amount Details</a>
                        </h4>
                     </div>
                     <div id="collapse4" class="panel-collapse in">
                        <div class="panel-body">
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Bill Amount</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->bill_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Amount in Words</label>
                                 <input type="text" name="" class="form-control" id="" readonly>
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Particulars</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->particulars?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Net Amout</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->net_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Tax Amount</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->tax_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Gross Amount</label>
                                 <input type="text" name="gross_amount" class="form-control" id="gross_amount" readonly value="<?=$sel_supplier->gross_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-4">
                              <div class="form-group">
                                 <label>Remarks</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->remarks?>">
                              </div>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
            <div class="col-sm-12  ">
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
            </div>
            <div class="col-sm-12">
               <div class="panel-group">
                  <div class="panel panel-default">
                     <div class="panel-heading">Deduction</div>
                     <div class="panel-body">
                        <h2>Apply Deduction</h2>
                        <div class="table-responsive">
                              <table class="table table-bordered" id="deduction_tab">
                                 <thead>
                                    <tr>
                                      <th>Type</th>
                                      <th>%</th>
                                      <th>Amount</th>
                                      <th>Deduct Amount</th>
                                      <th>In Words</th>
                                   </tr>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td class="col-sm-4">
                                          <input type="text" name="" class="form-control" id="" readonly>
                                       </td>
                                       <td>
                                          <input type="text" name="deduction_percentage[]" class="form-control" id="deduction_percentage_0" readonly>
                                       </td>
                                       <td>
                                          <input type="text" name="deduction_amount[]" class="form-control" id="deduction_amount_0" readonly>
                                       </td>
                                       <td>
                                          <input type="text" name="deduct_amount[]" id="deduct_amount_0" class="form-control" readonly>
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
                        <!-- <div class="col-sm-4">
                              <button type="button" id="add_deduction" class="btn btn-primary">Add Deduction Type</button>
                        </div> -->
                     </div>
                  </div>
                  <div class="panel panel-default">
                    <div class="panel-heading">Payment</div>
                    <div class="panel-body">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Gross Amount:</label>
                              <input type="text" name="gross_amount" class="form-control" id="" value="<?=$sel_supplier->gross_amount?>" readonly >
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Tax Amount:</label>
                              <input type="text" name="tax_amount" class="form-control" id="tax_amount" value="<?=$sel_supplier->tax_amount?>" readonly >
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Net Amount:</label>
                              <input type="text" name="net_amount" class="form-control" id="net_amount" value="<?=$sel_supplier->net_amount?>" readonly >
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Final Amount:</label>
                              <input type="text" name="fianl_amount" value="<?=$sel_supplier->net_amount-$sel_supplier->approved_amount?>" class="form-control" id="final_amount" readonly >
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Approved Amount:</label>
                              <input type="text" name="approved_amount" class="form-control" id="approved_amount">
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Due Amount:</label>
                              <input type="text" name="due_amount" class="form-control" id="due_amount" readonly>
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words:</label>
                        </div>
                        <div class="clearfix"></div>
                        <h2>Payment History</h2>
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
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Pay Now</label>
                              <input type="text" name="pay_now" id="pay_now" class="form-control" readonly>
                           </div>
                        </div>
                        <div class="col-sm-6">
                           <label>Amount in Words</label>
                        </div>
                    </div>
                  </div>
                  <div class="panel panel-default">
                     <div class="panel-heading col-sm-12">
                        Scheme
                     </div>
                     <div class="panel-body p-0" id="multiple_scheme">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Scheme Name</label>
                              <input type="text" name="" class="form-control" id="" readonly>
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
                                    <th>Used Amount</th>
                                    <th>Available Amount</th>
                                    <th>Purpose</th>
                                    <th class="col-sm-4">Drawing Amount</th>
                                 </thead>
                                 <tbody id="add_scheme_detail_0">
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
                  <div class="panel panel-default">
                     <div class="panel-heading">Remarks Log</div>
                     <div class="panel-body">
                        <div class="col-sm-4">
                           <label>Remarks</label>
                        </div>
                        <div class="col-sm-8">
                           <input type="text" name="" id="" class="form-control" readonly>
                        </div>
                        <div class="col-sm-12 mt-10">
                           <div class="table-responsive">
                              <table class="table table-bordered">
                                 <thead>
                                    <th>Date</th>
                                    <th>Remarks Log</th>
                                 </thead>
                                 <tbody>
                                    <tr>
                                       <td>test</td>
                                       <td>test</td>
                                    </tr>
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
               </div>
            </div>
           
            <div class="col-sm-12 mt-10">
               <button class="btn btn-primary" type="submit">Save</button>
               <button class="btn btn-danger">Reset</button>
            </div>
            <?php echo form_close(); ?>
         </div>
      </div>
   </div>
</div>
<div class="modal fade" id="imagemodal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true">
   <div class="modal-dialog">
      <div class="modal-content">
         <div class="modal-body">
            <button type="button" class="close" data-dismiss="modal"><span aria-hidden="true">&times;</span><span class="sr-only">Close</span>
            </button>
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
   .p-0{
      padding: 0 !important;
   }

</style>
