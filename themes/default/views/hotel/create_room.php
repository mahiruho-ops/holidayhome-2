<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open_multipart('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Add Room in <?=$hotel->hotel_name?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        <div class="row">
            
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="room_no">Room No</label>
                        <div class="">
                        <select class="form-control skip" name="room_no[]" id="room_no" placeholder="Enter Room No" multiple data-role="tagsinput"></select>
                    </div>
                        <!-- <div class="form-control" style="height: auto;">
                            <input type="text" name="room_no" id="room_no" class="form-control text-right" placeholder="Enter Room No" value="<?=set_value("room_no")?>" data-role="tagsinput" required>
                        </div> -->
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="floor_no">Floor No</label>
                        <input type="text" name="floor_no" id="floor_no" class="form-control text-right" placeholder="Enter Floor No" value="<?=set_value("floor_no")?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">Select Status</option>
                            <option value="Available" <?=set_select("status","Available")?>>Available</option>
                            <option value="Hold" <?=set_select("status","Hold")?>>Under maintainance</option>
                            <option value="Blocked" <?=set_select("status","Blocked")?>>Management</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading mainbg">Category List</div>
                        <div class="panel-body">
                            <table id="myTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Price</th>
                                        <th>Adult Capacity</th>
                                        <th>Child Capacity</th>
                                        <th>Priority</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    foreach ($get_hotelcategory as $key => $value) {
                                ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" class="reset_val" name="category[<?=$value->cat_id?>][selected]" value="1" <?=set_checkbox("category[$value->cat_id][selected]",1)?> data-gcheck="#category_<?=$value->cat_id?>_priority"> 
                                    </td>
                                    <th>
                                        <?=$value->name?>
                                    </th>
                                    <td class="text-right">
                                        <?=$value->price?>
                                    </td>
                                    <td class="text-right">
                                        <?=$value->adult_capacity?>
                                    </td>
                                    <td class="text-right">
                                        <?=$value->child_capacity?>
                                    </td>
                                    <td>

                                        <div class="form-group"><input type="number" name='category[<?=$value->cat_id?>][priority]' class="form-control text-right" required id="category_<?=$value->cat_id?>_priority" min="1" step="1" value='<?=set_value("category[$value->cat_id][priority]")?>'></div>
                                    </td>
                                </tr>
                                <?php
                                    }
                                ?>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <button type="submit" class="btn btn-primary">Submit</button>
                    <button type="reset" class="btn btn-info reset">Reset</button>
                </div>
            
        </div>
    </div>
</div>
<?= form_close() ?>

<script type="text/javascript">
$(document).ready(function(){
    $('#hotel_name').val(<?=$this->helper->decrypt_sha1($id)?>);
    $("#hotel_name").prop("readonly", true);

    var counter = 1;
    $("#addrow").click(function(){
      $("#myTable").append('<tr id="row_'+counter+'"><td><select name="room_type[]" id="room_type_'+counter+'" class="form-control room_type"><option value="0">Select Room Type</option><?php foreach ($get_category as $key => $value) { echo'<option value="'.$value->id.'">'.$value->name.'</option>'; } ?></select></td><td><input type="text" name="room_price[]" id="room_price_'+counter+'" class="form-control" placeholder="Enter Room Price"></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
      $("#room_type_"+counter).select2();
      counter++;
    });
    $("#room_no").tagsinput({
      confirmKeys: [13, 44, 32]
    });
});
var remove_row = function(id){
    $("#row_"+id).remove();
}
$(document).on('change','.room_type',function(){
    var id = $(this).attr('id');
    var val = $(this).val();
    id = id.split("_");
    $.ajax({
        method:"POST",
        url:"<?=base_url('Ajax/get_price_by_room_type')?>",
        data:{val:val,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        success:function(res){
            $("#room_price_"+id[2]).val(res);
        }
    });
});
</script>