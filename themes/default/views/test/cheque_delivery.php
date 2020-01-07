<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('cheque_delivery'); ?></h2>
		
 </div>
	<div class="box-content">
    <div class="row">
       <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Bill ID</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Supplier Bill No</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Status</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Supplier Name</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Collecting person name</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Collecting person Mobile Number</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Collecting person ID</label>
            <input type="text" name="" class="form-control date" id="">
          </div>
        </div>
        <div class="col-sm-4">
          <div class="form-group">
            <label>Dlvry date & time</label>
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
        
        <div class="clearfix"></div>
        
        
        
        <div class="col-sm-12">
          <button type="button" class="btn btn-primary">Delivery</button>
          <button type="button" class="btn btn-danger">Reset</button>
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
           $('#thumbs').append("<span class=\"pip\">" + "<img class=\"imageThumb\" src=\"" + e.target.result + "\" title=\"" + file.name + "\"/>" + "<br/>");
           // $(".remove").click(function(){
           //                         $(this).parent(".pip").remove();   <span class=\"remove\">Remove image</span>" +"</span>
           //                         j--;
           //                     });
           // $('#quantity').text(i)
           $('.imageThumb').click(function() {
               $('.imageThumb').css('border', '2px solid');
               $('.primary_img_val').val($(this).attr('title'));
               $(this).css('border', '2px solid red');
           });
       }
   
       reader.readAsDataURL(file);
   }
   // END MULTIPLE IMAGE
</script>