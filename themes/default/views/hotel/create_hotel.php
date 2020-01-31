<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open_multipart(PUBLIC_URL.'hotel/add', 'id="action-form" data-toggle = "validator"');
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
                    <input type="text" name="country" id="country" class="form-control" placeholder="Country name">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="state">State</label>
                    <select name="state" class="form-control" id="state" >
                      <option value="0">Select Status</option>
                      <?php 
                        if (count($state) > 0) {
                          foreach ($state as $row) {
                            ?>
                            <option value="<?php echo $row->StCode; ?>"><?php echo $row->StateName; ?></option>
                            <?php
                          }
                        } else {
                          ?>
                          <option value="0">No Data</option>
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
                        <option value="0">Select City</option>
                    </select>
                  </div>
                </div> 
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="street">Street</label>
                    <input type="text" name="street" id="street" class="form-control" value="<?=set_value('street')?>" placeholder="Address">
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
                      <option value="0">Select Status</option>
                      <option value="Active">Active</option>
                      <option value="Deactive">Deactive</option>
                      <option value="Comming_Soon">Comming Soon</option>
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

<!-- <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->
<script>
$(document).ready(function(){
	$('#state').change(function(){
		var GetValue=this.value;
		$.ajax({
			url : '<?=base_url('Ajax/get_state_by_city')?>',
			type : 'post',
			data : {newstatevalue : GetValue,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
			success : function(result) {
        $("#city").html(result);
        $("#city").select2();
			}
		});

	});
});


$(document).ready(function() {
  document.getElementById('pro-image').addEventListener('change', readImage, false);
  $( ".preview-images-zone" ).sortable();
  
  $(document).on('click', '.image-cancel', function() {
      let no = $(this).data('no');
      $(".preview-image.preview-show-"+no).remove();
  });



  var num = 1;
  function readImage() {
      if (window.File && window.FileList && window.FileReader) {
          var files = event.target.files; //FileList object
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
          // $("#pro-image").val('');
      } else {
          console.log('Browser not support');
      }
  }
});





</script>
