<?php defined('BASEPATH') OR exit('No direct script access allowed');
   // var_dump($sel_supplier);
   // print_r($sel_supplier);
// print_r($sel_deduction);
?>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Future Payment'); ?></h2>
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
            <div class="col-sm-7">
               <div class="panel-group">
                  
                  <div class="panel panel-default">
                    <div class="panel-heading">Payment</div>
                    <div class="panel-body">

                        <h2>Payment History</h2>
                        <div class="table-responsive">
                           <table class="table-bordered table">
                              <thead>
                                 <th>Amount Paid</th>
                                 <th>Previous Payment Date</th>
                                 <th>Cheque No.</th>
                                 <th>As per bill due amount</th>
                                 <th>As per work order due amount</th>
                                 <th>Payment Type</th>
                              </thead>
                              <tbody>
                                 <tr>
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
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Pay Now</label>
                              <input type="text" name="pay_now" id="pay_now" class="form-control amount_word" onkeyup="withDecimal(this.id)">
                           </div>
                        </div>
                        <div class="col-sm-6 show_amount_word_new">
                           <label>Amount in Words</label>
                           <div class="newword"></div>
                        </div>
                        <div class="clearfix"></div>
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>S.D Amount</label>
                              <input type="text" name="pay_now" id="sd_amount" class="form-control amount_word" onkeyup="withDecimal(this.id)">
                           </div>
                        </div>
                        <div class="col-sm-6 show_amount_word_new">
                           <label>Amount in Words</label>
                           <div class="newword"></div>
                        </div>
                        <div class="col-sm-12">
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
			                                    <th>Action</th>
			                                    
			                                 </tr>
			                               </thead>
			                               <tbody>
			                                  <tr>
			                                     <td class="col-sm-4">
			                                     <?php
			                               $deduction_data = array(
			                               ''  => "Select Deduction",
			                               );
			                               foreach ($sel_deduction as $key => $value) 
			                               {
			                               $deduction_data[$value->deduction_id] = $value->deduction_name;
			                               }                                       
			                               echo form_dropdown('deduction_name[]',$deduction_data,"",'class="form-control abc" id="deduction_name_0"');
			                                     ?>
			                                     </td>
			                                     <td>
			                                        <input type="text" name="deduction_percentage[]" class="form-control" id="deduction_percentage_0" readonly>
			                                     </td>
			                                     <td>
			                                        <input type="text" name="deduction_amount[]" class="form-control" id="deduction_amount_0" readonly>
			                                     </td>
			                                     <td>
			                                     	<button type="button" id="add_deduction" class="btn btn-primary">Add Deduction Type</button>
			                                     </td>
			                                    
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
                        <!-- <div class="current Actua pay "> -->
                    	<div class="col-sm-6">
                    		<div class="form-group">
                    			<label>Current Actual Amount</label>
                    			<input type="text" name="" class="form-control" id="">
                    		</div>
                    	</div>

                    </div>
                  </div>
                  <div class="panel panel-default">
                     <div class="panel-heading col-sm-12">
                        <div class="col-sm-8">Scheme</div>
                        
                     </div>
                     <div class="panel-body p-0" id="multiple_scheme">
                        <div class="col-sm-6">
                           <div class="form-group">
                              <label>Scheme Name</label>
                              <select name="scheme_0[]" class="form-control" id="scheme_0">
                                 <option value="">Select Scheme</option>
                                 <?php
                                    foreach ($sel_scheme as $key => $scheme_row) 
                                    {
                                 ?>
                                    <option value="<?=$scheme_row->scheme_id?>"><?=$scheme_row->scheme_name?></option>
                                 <?php
                                    }
                                 ?>
                              </select>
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
                                    <th>Current Paid Amount</th>
                                    
                                 </thead>
                                 <tbody id="add_scheme_detail_0">
                                 </tbody>
                              </table>
                           </div>
                        </div>
                     </div>
                  </div>
                  
               </div>
            </div>
            <div class="col-sm-5">
               <div class="panel-group" id="accordion">
                  <div class="panel panel-default">
                     <div class="panel-heading">
                        <h4 class="panel-title">
                           <a data-toggle="collapse" data-target="#collapse1" >Vendor Details</a>
                        </h4>
                     </div>
                     <div id="collapse1" class="panel-collapse in">
                        <div class="panel-body">
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Vendor Name</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->party_name?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Vendor ID</label>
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
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Bill No.</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->supplier_bill_no?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Bill Date</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$this->sma->hrsd($sel_supplier->supplier_bill_date)?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Receive Number</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->bill_received_no?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Receive Date</label>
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
                                 <label>Work Order Amount.</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->work_order_amount?>">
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
                           <a data-toggle="collapse" data-target="#collapse4">Amount Details</a>
                        </h4>
                     </div>
                     <div id="collapse4" class="panel-collapse in">
                        <div class="panel-body">
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Bill Amount</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->bill_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Amount in Words</label>
                                 <input type="text" name="" class="form-control" id="" readonly>
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Particulars</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->particulars?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Net Amout</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->net_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Tax Amount</label>
                                 <input type="text" name="" class="form-control" id="" readonly value="<?=$sel_supplier->tax_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
                              <div class="form-group">
                                 <label>Gross Amount</label>
                                 <input type="text" name="gross_amount" class="form-control" id="gross_amount" readonly value="<?=$sel_supplier->gross_amount?>">
                              </div>
                           </div>
                           <div class="col-sm-6">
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
            
            <div class="col-sm-12">
			    <div class="page-header">
			      <h1 id="timeline">Timeline</h1>
			    </div>
			    <ul class="timeline">
			      <li>
			        <div class="timeline-badge"><i class="glyphicon glyphicon-check"></i></div>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			            <p><small class="text-muted"><i class="glyphicon glyphicon-time"></i> 11 hours ago via Twitter</small></p>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			          </div>
			        </div>
			      </li>
			      <li class="timeline-inverted">
			        <div class="timeline-badge warning"><i class="glyphicon glyphicon-credit-card"></i></div>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			            <p>Suco de cevadiss, é um leite divinis, qui tem lupuliz, matis, aguis e fermentis. Interagi no mé, cursus quis, vehicula ac nisi. Aenean vel dui dui. Nullam leo erat, aliquet quis tempus a, posuere ut mi. Ut scelerisque neque et turpis posuere
			              pulvinar pellentesque nibh ullamcorper. Pharetra in mattis molestie, volutpat elementum justo. Aenean ut ante turpis. Pellentesque laoreet mé vel lectus scelerisque interdum cursus velit auctor. Lorem ipsum dolor sit amet, consectetur adipiscing
			              elit. Etiam ac mauris lectus, non scelerisque augue. Aenean justo massa.</p>
			          </div>
			        </div>
			      </li>
			      <li>
			        <div class="timeline-badge danger"><i class="glyphicon glyphicon-credit-card"></i></div>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			          </div>
			        </div>
			      </li>
			      <li class="timeline-inverted">
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			          </div>
			        </div>
			      </li>
			      <li>
			        <div class="timeline-badge info"><i class="glyphicon glyphicon-floppy-disk"></i></div>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			            <hr>
			            <div class="btn-group">
			              <button type="button" class="btn btn-primary btn-sm dropdown-toggle" data-toggle="dropdown">
			                <i class="glyphicon glyphicon-cog"></i> <span class="caret"></span>
			              </button>
			              <ul class="dropdown-menu" role="menu">
			                <li><a href="#">Action</a></li>
			                <li><a href="#">Another action</a></li>
			                <li><a href="#">Something else here</a></li>
			                <li class="divider"></li>
			                <li><a href="#">Separated link</a></li>
			              </ul>
			            </div>
			          </div>
			        </div>
			      </li>
			      <li>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			          </div>
			        </div>
			      </li>
			      <li class="timeline-inverted">
			        <div class="timeline-badge success"><i class="glyphicon glyphicon-thumbs-up"></i></div>
			        <div class="timeline-panel">
			          <div class="timeline-heading">
			            <h4 class="timeline-title">Mussum ipsum cacilds</h4>
			          </div>
			          <div class="timeline-body">
			            <p>Mussum ipsum cacilds, vidis litro abertis. Consetis adipiscings elitis. Pra lá , depois divoltis porris, paradis. Paisis, filhis, espiritis santis. Mé faiz elementum girarzis, nisi eros vermeio, in elementis mé pra quem é amistosis quis leo.
			              Manduma pindureta quium dia nois paga. Sapien in monti palavris qui num significa nadis i pareci latim. Interessantiss quisso pudia ce receita de bolis, mais bolis eu num gostis.</p>
			          </div>
			        </div>
			      </li>
			    </ul>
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
<script type="text/javascript">
      $(document).ready(function() {
   
         $(function() {
            $('.pop').on('click', function() {
               $('.imagepreview').attr('src', $(this).find('img').attr('src'));
               $('#imagemodal').modal('show');
            });
         });
      });
   
   // MULTIPLE IMAGE
      $('input[type="file"]').change(function() {
       $('#thumbs').html('');
       var len = $('input[type="file"]')[0].files.length;
       $('.img_primary').html("<input type='hidden' name='primary_image' class='primary_img_val'>");
       $.each(this.files, function() {
               console.log(this);
               readURL(this);
           })
      });
   
function readURL(file) {
   var reader = new FileReader();
   reader.onload = function(e) {
      $('#thumbs').append("<span class=\"pip\">" + "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" + "<br/>");
         $('.imageThumb').click(function() {
         $('.imageThumb').css('border', '2px solid');
         $('.primary_img_val').val($(this).attr('title'));
         $(this).css('border', '2px solid red');
         });
   }

reader.readAsDataURL(file);
}
// END MULTIPLE IMAGE
// var scheme_count=1;
// $(document).ready(function(){
//    $('#multiple_scheme_add').click(function(){

//       $('#multiple_scheme').append('<div class="panel_body_item"><div class="col-sm-12"><button class="btn btn-danger remove" id="remove_'+scheme_count+'" style="float: right;">Remove Scheme</button></div><div class="clearfix"></div><div class="col-sm-6"><div class="form-group"><label>Scheme Name</label><select name="scheme_'+scheme_count+'[]" class="form-control" id="scheme_'+scheme_count+'" onchange="find_scheme(this.id)"><option value="">Select Scheme</option><?php foreach ($sel_scheme as $key => $scheme_row) { ?><option value="<?=$scheme_row->scheme_id?>"><?=$scheme_row->scheme_name?></option><?php } ?></select></div></div><div class="col-sm-6"><label>Selection Model</label><div class="form-group"><button type="button" class="btn btn-primary" >FIFO</button><button type="button" class="btn btn-warning" disabled>LIFO</button><button type="button" class="btn btn-info" disabled>Manual</button></div></div><div class="col-sm-12 p-0"><div class="table-responsive"><table class="table table-bordered"><thead><th>Allotment No.</th><th>Allotment Date</th><th>Allotment Amount</th><th>Used Amount</th><th>Available Amount</th><th>Purpose</th><th>Drawing Amount</th></thead><tbody id="add_scheme_detail_'+scheme_count+'"></tbody></table></div></div></div>');
//       $("#scheme_"+scheme_count).select2();
//       scheme_count++;
//    });

//    $(document).on('click', '.remove', function () {
//       var split_id = this.id.split('_');
//       var remaining_amount = preview_amount;
//       var total_deduct_amount = $("#calc_total_amount_"+split_id[1]).val();
//       preview_amount = parseFloat(remaining_amount)+ parseFloat(total_deduct_amount);
//       // alert(this.id);
//       // alert("Remaining Amount = "+preview_amount);
//       // alert("Total Deduct amount = "+$("#calc_total_amount_"+split_id[1]).val());
//        $("#"+this.id).closest('.panel_body_item').remove();
//        // return false;
//    });
// });
var count = 1;
$("#add_deduction").click(function(){
   $("#deduction_tab").append('<tr id="'+count+'"><td><select name="deduction_name[]" class="form-control abc" id="deduction_name_'+count+'" onchange="myfun(this.id);"><option value="">Select Deduction</option><?php foreach($sel_deduction as $key => $value){?><option value="<?=$value->deduction_id?>"><?=$value->deduction_name?></option><?php } ?></select></td><td><input type="text" name="deduction_percentage[]" class="form-control" id="deduction_percentage_'+count+'" readonly></td><td><input type="text" name="deduction_amount[]" class="form-control" id="deduction_amount_'+count+'" readonly></td><td><button class="btn btn-danger" id="remove_deduction">-</button></td></tr>');
   $("#deduction_name_"+count).select2();
   count++;
});
$(document).on('click','#remove_deduction',function(){
   $(this).parent().parent().remove();
   getvalues();
});
$("#deduction_name_0").change(function(){
   myfun(this.id);
});
function myfun(id)
{
   var arr = id.split('_');
   var deduction_val = $("#"+id).val();
   // console.log(deduction_val);
   if(deduction_val!='')
   {
      $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/deduction_detail_id')?>',
            data : {deduction_val:deduction_val,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType:"JSON",
            success:function(res)
            {
               $("#deduction_percentage_"+arr[2]).val(res.deduction_percent);
               $("#deduction_amount_"+arr[2]).val(res.deduction_amount);
               if(res.deduction_percent!=0)
               {
                  if(parseFloat($("#final_amount").val())>parseFloat($('#net_amount').val()*($("#deduction_percentage_"+arr[2]).val()/100)))
                  {
                     $("#deduct_amount_"+arr[2]).val(parseFloat($('#net_amount').val()*($("#deduction_percentage_"+arr[2]).val()/100)));
                     getvalues();
                  }
                  else
                  {
                     alert("Deduction Amount is more than Final Amount ! ");
                     $("#deduction_name_"+arr[2]).select2("val","");
                     $("#deduction_percentage_"+arr[2]).val('');
                     $("#deduction_amount_"+arr[2]).val('');
                     $("#deduct_amount_"+arr[2]).val("");
                  }
               }
               if(res.deduction_amount!=0)
               {
                  if(parseFloat($("#final_amount").val())>parseFloat(res.deduction_amount))
                  {
                     $("#deduct_amount_"+arr[2]).val(res.deduction_amount);
                     getvalues();
                  }
                  else
                  {
                     alert("Deduction Amount is more than Final Amount ! ");
                     $("#deduction_name_"+arr[2]).select2("val","");
                     $("#deduction_percentage_"+arr[2]).val('');
                     $("#deduction_amount_"+arr[2]).val('');
                     $("#deduct_amount_"+arr[2]).val("");
                  }
               }
            }
        });
   }
   else
   {
        $("#deduction_percentage_"+arr[2]).val('');
        $("#deduction_amount_"+arr[2]).val('');
        $("#deduct_amount_"+arr[2]).val("");
        $("#total_deduction_amount").html('');
        getvalues();
   }
}
function getvalues(){
var inps = document.getElementsByName('deduct_amount[]');
var inp=0;
for (var i = 0; i <inps.length; i++) {
   inp+=parseFloat((inps[i].value==''?"0":inps[i].value));
}
$("#total_deduction_amount").html(inp);
$("#final_amount").val(parseFloat($("#net_amount").val()-inp));
withDecimal();
// $('#due_amount').val(parseFloat($('#final_amount').val()-$('#approved_amount').val()));
}
$("#approved_amount").keyup(function(){
   if(parseFloat($("#final_amount").val())>=parseFloat($("#approved_amount").val()))
   {
      // alert();
      // $('#due_amount').val(parseFloat($('#final_amount').val()-$('#approved_amount').val()));
   }
   else
   {
      $('#due_amount').val('');
      $("#approved_amount").val('');
   }
});
$("#pay_now").keyup(function(){
<?php
      if($sel_supplier->pay_count==0)
   {
?>
      if(parseFloat($("#approved_amount").val())>=parseFloat($("#pay_now").val()))
      {
         $("#due_amount").val(parseFloat($('#approved_amount').val()-$('#pay_now').val()));
      }
      else
      {
         $('#due_amount').val('');
         $("#pay_now").val('');
      }
<?php
   }
   else
   {
?>
      console.log("1");
<?php      
   }
?>
   
});
$("#scheme_0").change(function(){
   find_scheme(this.id);
});
var preview_amount = parseFloat('');
var calc_total_amount =0;
function find_scheme(id)
{
   if(isNaN(preview_amount)) {
      preview_amount="blank";
   }
   var arr = id.split('_');
   var name_index = arr[1];
   var scheme_val = $("#"+id).val();
   var amount = (preview_amount=="blank"?$("#pay_now").val():(preview_amount==0?0:preview_amount));
   if(scheme_val!='')
   {
      if($("#add_scheme_detail_"+name_index).children().length!=0)
      {
         preview_amount += calc_total_amount;
         amount = preview_amount;
      }
      $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/scheme_allotment_id')?>',
            data : {scheme_val:scheme_val,name_index:name_index,amount:amount,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            // dataType:"JSON",
            success:function(res)
            {
               console.log(res);
               $("#add_scheme_detail_"+name_index).html(res);
               preview_amount = parseFloat($("#calc_amount_"+name_index).val());
               calc_total_amount = parseFloat($("#calc_total_amount_"+name_index).val());
               // console.log(calc_total_amount);
            }
        });
   }
   else
   {
      alert("Warning !");
      $("#scheme_"+arr[1]).select2('val','');
   }
}
var temp_calc_total_amount = 0;
var sub_amt = 0;
function calc_drawing_amount(id)
{
   var total_calc =0;
   var split_id = id.split('_');

   // console.log(split_id);
   console.log(temp_calc_total_amount);
   total_calc = parseFloat(temp_calc_total_amount)+parseFloat($("#calc_total_amount_"+split_id[3]).val());
   $("#calc_total_amount_"+split_id[3]).val(total_calc);
   $("#calc_amount_"+split_id[3]).val(parseFloat($("#calc_amount_"+split_id[3]).val()-temp_calc_total_amount));
   preview_amount -=temp_calc_total_amount;
}
function check_input_val(id)
{
   var split_id = id.split('_');
   var avl_amount = parseFloat($("#availble_amount_"+split_id[3]+"_"+split_id[4]).val());
   if($("#"+id).val()!='')
   {
      if((parseFloat(preview_amount)>=parseFloat($("#"+id).val())) && (avl_amount>=parseFloat($("#"+id).val())))
      {
         temp_calc_total_amount=parseFloat($("#scheme_pay_amount_"+split_id[3]+"_"+split_id[4]).val());
      }
      else
      {
         $("#scheme_pay_amount_"+split_id[3]+"_"+split_id[4]).val('');
         temp_calc_total_amount=0;
      }
   }
}






function convertNumberToWords(amount) {
    var words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    var atemp = amount.split(".");
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
    var words_string = "";
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join(" ");
        // alert(words_string);

    }

    return words_string;
}

function withDecimal() {
   $( ".amount_word" ).each(function() {
      var amount=$(this).val();
     var nums = amount.toString().split('.')
    var whole = convertNumberToWords(nums[0])
    if (nums.length == 2) {
        var fraction = convertNumberToWords(nums[1])
        whole = whole + 'rupees and ' + fraction  +'paisa';
        $(this).closest('.col-sm-6').next('.show_amount_word').find('.word').html(whole);
    } else {
        whole = whole + 'rupees';
        console.log($(this).closest('.com-sm-6').next('.show_amount_word').find('.word'));
       $(this).closest('.col-sm-6').next('.show_amount_word').find('.word').html(whole);
    }

   });
    
}

window.onload=withDecimal();


// $(document).on('ifChecked','SELECTOR', function(event){
//   alert(event.type + ' callback');
// });







</script>