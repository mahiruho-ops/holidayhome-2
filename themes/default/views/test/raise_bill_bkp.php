<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('create_allocation'); ?></h2>
		
 </div>
	<div class="box-content">
    <div class="row">
       <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>
        <div class="col-sm-6">
          <div class="form-group">
            <label>Supplier Name</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        <div class="col-sm-6">
          <div class="form-group">
            <label>Supplier ID</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        <div class="col-sm-12">
          <div class="panel panel-default">
            <div class="panel-heading">Supplier Details</div>
            <div class="panel-body">
              
              <h2>Contact Details </h2>
              <div class="table -responsive">
                <table class="table table-bordered">
                  <thead>
                    <th>Mobile</th>
                    <th>Phone</th>
                    <th>Email</th>
                    <th>Website</th>
                    <th>Address</th>
                    <th>Location</th>
                    <th>State</th>

                  </thead>
                  <tbody>
                    <tr>
                      <td>s</td>
                      <td>s</td>
                      <td>s</td>
                      <td>s</td>
                      <td>s</td><td>s</td>
                      <td>s</td>
                    </tr>
                  </tbody>
                </table>
              </div>
              <h2>Identification Card Details</h2>
              <div class="table -responsive">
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
                              <h4 class="media-heading">Right-aligned</h4>
                            </div>
                            <div class="media-right">
                              <img src="img_avatar1.png" class="media-object" style="width:60px">
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="media">
                            <div class="media-body">
                              <h4 class="media-heading">Right-aligned</h4>
                            </div>
                            <div class="media-right">
                              <img src="img_avatar1.png" class="media-object" style="width:60px">
                            </div>
                          </div>
                        </div>
                      </td>
                      <td>
                        <div class="media">
                            <div class="media-body">
                              <h4 class="media-heading">Right-aligned</h4>
                            </div>
                            <div class="media-right">
                              <img src="img_avatar1.png" class="media-object" style="width:60px">
                            </div>
                          </div>
                        </div>
                      </td>
                      
                    </tr>
                  </tbody>
                </table>
              </div>

              <div class="col-sm-12">
                <button class="btn btn-warning" type="button">Edit Supplier </button>
                <button class="btn btn-primary" type="button">Add New Supplier </button>
              </div>

              
            </div>
          </div>
        </div>
        <div class="col-sm-12">
          <div class="panel-group">
            <div class="panel panel-default">
              <div class="panel-heading">Bill Details</div>
              <div class="panel-body">

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Supplier Bill</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Supplier Bill Date</label>
                    <input type="text" name="" class="form-control date" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Recv. No.</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Recv. Dt.</label>
                    <input type="text" name="" class="form-control date" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Attachment</label>
                    <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                  </div>
                </div>
                 <div id="thumbs" class="col-sm-4"></div>

              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading">Work Order Details</div>
              <div class="panel-body">

                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Work Order</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Work Order Date</label>
                    <input type="text" name="" class="form-control date" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Work Order Amount.</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Amount Type</label>
                    <select class="form-control" id="amount_type" name="" >
                      <option value="one_time">One Time</option>
                      <option value="monthly">Monthly</option>
                      <option value="per_bill">Per Bill</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Attachment</label>
                    <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                  </div>
                </div>
                  
                  <div id="thumbs" class="col-sm-4"></div>

              </div>
            </div>
            <div class="panel panel-default">
              <div class="panel-heading">Amount Details</div>
              <div class="panel-body">
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Bill Amount</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Amount in Words</label>
                    <input type="text" name="" class="form-control" id="" readonly>
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Particulars</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Net Amout</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Tax Amount</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Gross Amount</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-3">
                  <div class="form-group">
                    <label>Remarks</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>

        <div class="col-sm-12">
          <button class="btn btn-primary">Save</button>
          <button class="btn btn-warning">Reset</button>
          <button class="btn ">View Bill History</button>
        </div>

        <div class="col-sm-12">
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
.small_select{
  width: 10% !important;
}

.pip {
display: inline-block;
margin: 10px 10px 0 0;
}


</style>
<script type="text/javascript">
   // MULTIPLE IMAGE
      $('input[type="file"]').change(function() {
          $('#thumbs').html('');
          var len=$('input[type="file"]')[0].files.length;
          // if(len!='' && len<='6')
          // {
              $('.img_primary').html("<input type='hidden' name='primary_image' class='primary_img_val'>");
              $.each(this.files, function() {
                  console.log(this);
                  readURL(this);
              })
          // }
          // else
          // {
          //     $('input[type="file"]').val('');
          //     $('#thumbs').html('');
          //     alert("Please select mxa 6 Image");
          // }
      });

                    function readURL(file) {
                        var reader = new FileReader();
                            reader.onload = function(e) {
                                $('#thumbs').append("<span class=\"pip\">" +"<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" +"<br/>");
                                // $(".remove").click(function(){
                //                         $(this).parent(".pip").remove();   <span class=\"remove\">Remove image</span>" +"</span>
                //                         j--;
                //                     });
                                // $('#quantity').text(i)
                                $('.imageThumb').click(function(){
                                    $('.imageThumb').css('border','2px solid');
                                    $('.primary_img_val').val($(this).attr('title'));
                                    $(this).css('border','2px solid red');
                                });
                            }

                        reader.readAsDataURL(file);
                    }
                    // END MULTIPLE IMAGE
</script>
