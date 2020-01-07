<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
  <div class="box-header">
    <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Pay Bill'); ?></h2>
    
 </div>
  <div class="box-content">
    <div class="row">
       <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>

        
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
                  <div class="radio">
                    <input type="radio" name="optradio" checked>
                  </div>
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
          </div>
        </div>
        
        <div class="col-sm-3">
          <label>Bank Name</label>
          <div class="input-group">
            <input id="" type="text" class="form-control" name="" placeholder="" readonly>
          </div>
        </div>
        <div class="col-sm-3">
          <label>Payment Mode</label>
          <div class="form-group">
            <select class="form-control" name="" id="payment_mode">
              <option value="">Online</option>
              <option value="">Cheque</option>
            </select>
          </div>
        </div>
        <div class="col-sm-3">
          <div class="form-group">
            <label>Payment Ref</label>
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
