<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
  <div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('view_allocation'); ?></h2>
    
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
        <div class="col-sm-12">
          <table class="table table-bordered">
            <thead>
              <th>Scheme</th>
              <th>Scheme No.</th>
              <th>Mark Primary</th>
            </thead>
            <tbody id="view_scheme">
              <tr>
                <td>
                 salary
                </td>
                <td>1234</td>
                <td>
                  
                    <input type="radio" name="radio_primary" checked="">
                  
                </td>
                
              </tr>
            </tbody>
          </table>
        </div>
        <div class="clearfix"></div>
        <div class="col-sm-12">
          <div class="table-responsive">
            <table class="table table-bordered">
              <thead>
                <th>Source:</th>
                <th>Bank Name:</th>
                <th>Payment Mode:</th>
                <th>Payment Ref. No.:</th>
                <th>Credit Date:</th>
                <th>Attachment File Name:</th>
                <th>Amount:</th>
                <th>Amount in Words:</th>
                <th>Action</th>
              </thead>
              <tbody>
                <tr>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                  <td>Test</td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
        
        <div class="col-sm-12">
          <button type="button" class="btn btn-warning">Print</button>
          <button type="button" class="btn btn-primary">Edit</button>
        </div>
        
      </div>
    </div>
  </div>
</div>
<script type="text/javascript">
  
  $('input').each(function() {    
    $(this).attr('readonly','readonly');
});
</script>

