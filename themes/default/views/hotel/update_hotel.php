<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('hotel/update-hotel/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // echo "<pre>";
    // print_r($get_hotel);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Update Hotel</h2>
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
                    <input type="text" name="hotel_name" id="hotel_name" class="form-control" value="<?=set_value('facility_name')?set_value('hotel_name'):$get_hotel->hotel_name?>" placeholder="Enter Hotel Name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="addrs	">Address</label>
                    <input type="text" name="addrs" id="addrs" class="form-control" value="<?=set_value('addrs')?set_value('addrs'):$get_hotel->addrs?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="country">Country</label>
                    <input type="text" name="country" id="country" class="form-control" value="<?=set_value('country')?set_value('country'):$get_hotel->country?>" placeholder="Country name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="state">State</label>
                    <select name="state" class="form-control" id="state" >
                      <option>-- Select Status --</option>
                      <?php 
                        if (count($state) > 0) {
                          foreach ($state as $row) {
                            ?>
                            <option value="<?php echo $row->StCode; ?>" <?=$get_hotel->state==$row->StCode?'selected':''?>><?php echo $row->StateName; ?></option>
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
                    <input type="text" name="streat" id="streat" class="form-control" value="<?=set_value('streat')?set_value('streat'):$get_hotel->streat?>" placeholder="Address">
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="pin_code">Pin Code</label>
                    <input type="text" name="pin_code" id="pin_code" class="form-control" value="<?=set_value('pin_code')?set_value('pin_code'):$get_hotel->pin_code?>" placeholder="Pin Code">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control" value="<?=set_value('latitude')?set_value('latitude'):$get_hotel->latitude?>" placeholder="Latitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control" value="<?=set_value('longitude')?set_value('longitude'):$get_hotel->longitude?>" placeholder="Longitude">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control" value="<?=set_value('contact')?set_value('contact'):$get_hotel->contact?>" placeholder="Contact">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Status</label>
                    <select name="status" class="form-control" id="status" >
                      <!-- <option>-- Select Status --</option>
                      <option value="Active">Active</option>
                      <option value="Deactive">Deactive</option>
                      <option value="Coming_Soon">Hold</option>
                    </select>
                    <select> -->
                      <option>-- Select Status --</option>
                      <option value="Active" <?=($this->input->post('status')=='Active'?'selected':($get_hotel->status=='Active'?'selected':''))?>>Active</option>
                      <option value="Deactive" <?=($this->input->post('status')=='Deactive'?'selected':($get_hotel->status=='Deactive'?'selected':''))?>>Deactive</option>
                      <option value="Comming_Soon" <?=($this->input->post('status')=='Comming_Soon'?'selected':($get_hotel->status=='Comming_Soon'?'selected':''))?>>Comming Soon</option>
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
  var GetValue=<?=$get_hotel->state?>;
  var cityId = <?=$get_hotel->city?>;
  $('#state').change(function(){
    populateCity("");
  });
  
  populateCity(cityId);
});
function populateCity(cityId)
{
  var GetValue= $('#state').val();
    $("#city").html('');
    $("#city").select2('val','');
    //alert(GetValue);
    
    var cityVal=<?=$get_hotel->city?>;

		$.ajax({
			url : '<?=base_url('Ajax/ajaxcontrol_state')?>',
			type : 'post',
			data : {cityvalue : cityVal, newstatevalue : GetValue,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
			success : function(result) {
				// console.log(result);
        $("#city").html(result);
        if(cityId==undefined || cityId==""){
          $("#city").select2('val','');
        }
        else{
          $("#city").select2('val',cityId);
        }
			}
		});
}
</script>