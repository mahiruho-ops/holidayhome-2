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

        <div class="col-sm-5">
          <div class="form-group">
            <label>Allotment/Order</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Order Date</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-5">
          <div class="form-group">
            <label>ssss</label>
            <input type="text" name="" class="form-control" id="onkyu">
          </div>
        </div>
        <span id="span"></span>
        <div class="col-sm-12">
          <table class="table table-bordered">
            <thead>
              <th>Scheme</th>
              <th>Scheme No.</th>
              <th>Mark Primary</th>
              <th>Action</th>
            </thead>
            <tbody id="view_scheme">
              <tr>
                <td>
                  <select class="form-control" id="scheme" name="">
                    <option>salary</option>
                    <option>Pension</option>
                  </select>
                </td>
                <td>1234</td>
                <td>
                  
                    <input type="radio" name="radio_primary">
                  
                </td>
                <td>
                  <button type="button" class="btn btn-primary" id="add_scheme">Add More+</button>
                </td>
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-3">
          <label>Source</label>
          <div class="input-group">
            <input id="" type="text" class="form-control" name="" placeholder="">
            <span class="input-group-addon"><i class="glyphicon glyphicon-plus"></i></span>
          </div>
        </div>
        
        <div class="col-sm-3">
          <label>Bank Name</label>
          <div class="input-group">
            <input id="" type="text" class="form-control" name="" placeholder="">
            <span class="input-group-addon"><i class="glyphicon glyphicon-plus"></i></span>
          </div>
        </div>
        <div class="col-sm-3">
          <label>Payment Mode</label>
          <div class="form-group">
            <select class="form-control" name="" id="payment_mode">
            	<option>Online</option>
            	<option>Cheque Number</option>
            </select>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Payment Ref. No.</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        
        <div class="col-sm-3">
          <div class="form-group">
            <label>Credit Date</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Attachment</label>
            <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Amount</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Amount in Words</label>
          </div>
        </div>
        <div class="col-sm-12">
          <button type="button" class="btn btn-primary">Submit</button>
          <button type="button" class="btn btn-danger">Reset</button>

        </div>
        
      </div>
    </div>
	</div>
</div>
<script type="text/javascript">
  var count = 1;
  $('#add_scheme').click(function(){
      $("#view_scheme").append('<tr><td><select class="form-control" id="scheme" name=""><option>abc</option><option>Pension</option></select></td><td>1234</td><td><div class=""><input type="radio" name="radio_primary" id="bt'+count+'"></div></td><td><button type="button" class="btn btn-danger" id="remove_scheme">Remove-</button></td></tr>');

$('#bt'+count).iCheck({checkboxClass:'icheckbox_square-blue',radioClass:'iradio_square-blue',increaseArea:'20%'});
count++;
  });
  $(document).on('click', '#remove_scheme', function () {
    $(this).closest('tr').remove();
    return false;
});

  // $('#onkyu').on
  $("#onkyu").keyup(function(){
    $("#span").text(this.value);
  });
</script>