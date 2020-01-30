<?php defined('BASEPATH') OR exit('No direct script access allowed');
// echo "<pre>";
// print_r($state);
// die();
?>
    <?php
    echo form_open('hotel/add', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Add Hotel</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="hotel_name">Hotel Name</label>
                    <input type="text" name="hotel_name" id="hotel_name" class="form-control" value="<?=set_value('hotel_name')?>" placeholder="Enter Hotel Name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="addrs	">Address</label>
                    <input type="text" name="addrs" id="addrs" class="form-control" value="<?=set_value('addrs')?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country" class="form-control" value="India" placeholder="Country name" readonly>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="state">State</label>
                    <!-- <input type="text" name="state" id="state" class="form-control" value="<?=set_value('state')?>" placeholder="State name"> -->
                    <select name="state" class="form-control" id="state" >
                      <option>-- Select Status --</option>
                      <?php 
                        if (count($state) > 0) {
                          foreach ($state as $row) {
                            ?>
                            <option value="<?php echo $row->StCode; ?>"><?php echo $row->StateName; ?></option>
                            <?php
                          }
                        } else {
                          ?>
                          <option value="">No Data</option>
                          <?php
                        }
                      ?>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="city">City</label>
                    <select name="city" class="form-control" id="city" >
                        <option value="">-- Select City --</option>
                    </select>

                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="streat">Street</label>
                    <input type="text" name="streat" id="streat" class="form-control" value="<?=set_value('streat')?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="pin_code">Pin Code</label>
                    <input type="text" name="pin_code" id="pin_code" class="form-control" value="<?=set_value('pin_code')?>" placeholder="Pin Code">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control" value="<?=set_value('latitude')?>" placeholder="Latitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control" value="<?=set_value('longitude')?>" placeholder="Longitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control" value="<?=set_value('contact')?>" placeholder="Contact">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" id="status" >
                      <option>-- Select Status --</option>
                      <option value="Active">Active</option>
                      <option value="Deactive">Deactive</option>
                      <option value="Comming_Soon">Comming Soon</option>
                    </select>
                  </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>

<script>
$(document).ready(function(){
	$('#state').change(function(){
		var GetValue=this.value;
    $("#city").html('');
    $("#city").select2('val','');
    // alert(GetValue);
		$.ajax({
			url : '<?=base_url('Ajax/ajaxcontrol_state')?>',
			type : 'post',
			data : {newstatevalue : GetValue,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
			success : function(result) {
				// console.log(result);
        $("#city").html(result);
        $("#city").select2('val','');
			}
		});

	});
});
</script>
