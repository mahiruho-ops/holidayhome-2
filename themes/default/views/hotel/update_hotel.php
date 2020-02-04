<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open_multipart(PUBLIC_URL.'hotel/update-hotel/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden("img");
    echo form_hidden('img_id');
    // echo "<pre>";
    // print_r($get_hotel);
    // print_r($get_hotel_image);
?>
<style type="text/css">
  .preview-images-zone {
    width: 100%;
    border: 1px solid #ddd;
    min-height: 180px;
    display: flex;
    flex-wrap: wrap;
    padding: 5px 5px 0px 5px;
    position: relative;
    overflow:auto;
}
.preview-images-zone > .preview-image:first-child {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
}
.preview-images-zone > .preview-image {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
    float: left;
    margin-bottom: 5px;
}
.preview-images-zone > .preview-image > .image-zone {
    width: 100%;
    height: 100%;
}
.preview-images-zone > .preview-image > .image-zone > img {
    width: 100%;
    height: 100%;
}
.preview-images-zone > .preview-image > .tools-edit-image {
    position: absolute;
    z-index: 100;
    color: #fff;
    bottom: 0;
    width: 100%;
    text-align: center;
    margin-bottom: 10px;
    display: none;
}
.preview-images-zone > .preview-image > .image-cancel {
    font-size: 18px;
    border: 1px solid #fff;
    position: absolute;
    top: 8px;
    right: 0;
    font-weight: bold;
    margin-right: 10px;
    cursor: pointer;
    display: none;
    z-index: 100;
    padding: 1px 5px 5px 5px;
    line-height: 15px;
    border-radius: 50px;
    background: #fff;
}
.preview-image:hover > .image-zone {
    cursor: move;
    opacity: .5;
}
.preview-image:hover > .tools-edit-image,
.preview-image:hover > .image-cancel {
    display: block;
}
.ui-sortable-helper {
    width: 20% !important;
    height: 20% !important;
}

.container {
    padding-top: 50px;
}
</style>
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
                      <option value="0">Select State</option>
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
                    <label for="street">Street</label>
                    <input type="text" name="street" id="street" class="form-control" value="<?=set_value('street')?set_value('street'):$get_hotel->street?>" placeholder="Address">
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
                      <option>Select Status</option>
                      <option value="Active" <?=($this->input->post('status')=='Active'?'selected':($get_hotel->status=='Active'?'selected':''))?>>Active</option>
                      <option value="Deactive" <?=($this->input->post('status')=='Deactive'?'selected':($get_hotel->status=='Deactive'?'selected':''))?>>Deactive</option>
                      <option value="Comming_Soon" <?=($this->input->post('status')=='Comming_Soon'?'selected':($get_hotel->status=='Comming_Soon'?'selected':''))?>>Comming Soon</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="form-group">
                      <fieldset class="form-group">
                        <a class="btn btn-primary" href="javascript:void(0)" onclick="$('#pro-image').click()"><i class="fa fa-folder"></i>Upload Image</a>
                        <input type="file" id="pro-image" name="pro_image[]" style="display: none;" class="form-control" multiple>
                      </fieldset>
                      <div class="preview-images-zone">
                        <?php
                            foreach ($get_hotel_image as $get_hotel_image_key => $get_hotel_image_value) {
                              // print_r($get_hotel_image_value);
                              echo '<div class="preview-image preview-show-'.($get_hotel_image_key + 1).'">
                                    <div class="image-cancel loop_class" data-no="'.($get_hotel_image_key + 1).'">x</div>
                                    <div class="image-zone"><img id="pro-img-'.($get_hotel_image_key + 1).'" src="assets/uploads/hotel_image/'.$get_hotel_image_value->image.'">
                                    <input type="hidden" id="image_id_'.($get_hotel_image_key + 1).'" value="'.$get_hotel_image_value->id.'">
                                    <input type="hidden" id="image_'.($get_hotel_image_key + 1).'" value="'.$get_hotel_image_value->image.'">
                                    </div>
                              </div>';
                            }
                        ?>
                      </div>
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

function populateCity(cityId)
{
  var GetValue= $('#state').val();
    var cityVal=<?=$get_hotel->city?>;
		$.ajax({
			url : '<?=base_url('Ajax/get_state_by_city')?>',
			type : 'post',
			data : {cityvalue : cityVal, newstatevalue : GetValue,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
			success : function(result) {
        $("#city").html(result);
        $("#city").select2();
        if(cityId==undefined || cityId==""){
          $("#city").select2();
        }
        else{
          $("#city").select2('val',cityId);
        }
			}
		});
}
});
var myArray = new Array();
var myArray2 = new Array();
$(document).ready(function() {
  document.getElementById('pro-image').addEventListener('change', readImage, false);
  $( ".preview-images-zone" ).sortable();
  $(document).on('click', '.image-cancel', function() {
      let no = $(this).data('no');
      var cls = $(this).hasClass("loop_class");
      if(cls===true){
        myArray.push($('#image_'+no).val());
        myArray2.push($('#image_id_'+no).val());

        // alert($('#image_'+no).val());
        $("input[name$='img']").val(myArray);
        $("input[name$='img_id']").val(myArray2);
      }
      $(".preview-image.preview-show-"+no).remove();
  });
  var num = <?=$get_hotel_image_key+2?>;
  function readImage() {
      if (window.File && window.FileList && window.FileReader) {
          var files = event.target.files; //FileList object
          console.log(files);
          var output = $(".preview-images-zone");
          for (let i = 0; i < files.length; i++) {
              var file = files[i];
              if (!file.type.match('image')) continue;
              var picReader = new FileReader();
              picReader.addEventListener('load', function (event) {
                  var picFile = event.target;
                  var html =  '<div class="preview-image preview-show-' + num + '">' +
                              '<div class="image-cancel" data-no="' + num + '">x</div>' +
                              '<div class="image-zone"><img id="pro-img-' + num + '" src="' + picFile.result + '"></div>';
                  output.append(html);
                  num = num + 1;
              });
              picReader.readAsDataURL(file);
          }
      } else {
          console.log('Browser not support');
      }
  }
});
</script>