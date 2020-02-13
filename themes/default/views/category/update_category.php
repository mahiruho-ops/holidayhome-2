<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open(AUTHOR_URL.'category/update-category/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Update Catgory</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="category_name">Catgory Name</label>
                    <input type="text" name="category_name" id="category_name" class="form-control" value="<?=set_value('category_name')?set_value('category_name'):$sel_category->name?>">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label for="category_price">Price</label>
                    <input type="text" name="category_price" id="category_price" class="form-control" value="<?=set_value('category_price')?set_value('category_price'):$sel_category->price?>">
                  </div>
                </div> 
                <div class="col-sm-12">
                  <div class="panel panel-default">
                    <div class="panel-heading mainbg">Facility List</div>
                    <div class="panel-body">
                      <table id="myTable" class="table">
                        <tbody>
                          <tr>
                            <td class="col-sm-6">
                              <label for="facility_name">Facility Name</label>
                            </td>
                            <td class="col-sm-6">
                              <label for="facility_price">Facility Price</label>
                            </td>
                            <td>
                              <label>Action</label>
                            </td>
                          </tr>  
                          <?php
                          $i=0;
                            foreach ($sel_category->category_facility as $key => $value) {
                          ?>
                            <tr id='<?=$key>0?"row_".$key."":""?>'>
                              <td>
                                <select class="form-control check_facility_price" id="facility_name_<?=$key?>" name="facility_name[]">
                                  <option value="0">Select Facility name</option>
                                  <?php
                                    foreach ($sel_facility as $facility_key => $facility_value) {
                                      echo '<option value="'.$facility_value->id.'">'.$facility_value->name.'</option>';
                                    }
                                  ?>
                                </select>
                                <script type="text/javascript">
                                  $(document).ready(function(){
                                    $("#facility_name_"+"<?=$key?>").val("<?=$value->facility_id?>");
                                  });
                                </script>
                              </td>
                              <td>
                                <input type="text" name="facility_price[]" id="facility_price_<?=$key?>" class="form-control" readonly="readonly" value="<?=$value->price?>">
                              </td>
                              <td>
                                <?php
                                  if($key>0){
                                ?>
                                  <button type="button" class="ibtnDel btn btn-md btn-danger" id="<?=$key?>" onclick="remove_row(this.id)">-</button>
                                <?php
                                  }else{
                                ?>
                                  <button type="button" id="addrow" class="btn btn-default btn-add">+</button>
                                <?php
                                  }
                                ?>
                              </td>
                            </tr>
                          <?php
                              $i++;
                            }
                          ?>  
                        </tbody>
                      </table>
                    </div>
                  </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<style type="text/css">
  .display{
    display: block;
  }
  .mar-top{
    margin-top: 30px;
  }
  .col-sm-12 table tbody td{
    text-align: left !important;
  }
</style>
<script type="text/javascript">
var counter = "<?=$i?>";
$("#addrow").click(function(){
  $("#myTable").append('<tr id="row_'+counter+'"><td class="col-sm-6"><select class="form-control check_facility_price" id="facility_name_'+counter+'" name="facility_name[]"><option value="0">Select Facility name</option><?php foreach ($sel_facility as $facility_key => $facility_value) { echo '<option value="'.$facility_value->id.'">'.$facility_value->name.'</option>'; } ?></select></td><td class="col-sm-6"><input type="text" name="facility_price[]" id="facility_price_'+counter+'" class="form-control" readonly="readonly"></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
  $("#facility_name_"+counter).select2();
  counter++;
});
var remove_row = function(id){
  $("#row_"+id).remove();
}
$(document).on('change','.check_facility_price',function(){
  var id = $(this).attr('id');
  var val = $(this).val();
  id = id.split("_");
  $.ajax({
    method:"POST",
    url:"<?=base_url('Ajax/get_facility_price_by_id')?>",
    data:{val:val,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
    success:function(res){
      $("#facility_price_"+id[2]).val(res);
    }
  });
});
$(document).on('keyup','#category_price',function(){
  if($(this).val()!=''){
    if(!$.isNumeric($(this).val())){
      toastr.error("Please Enter only numeric value");
      $(this).val('');
    }
  }
});
</script>