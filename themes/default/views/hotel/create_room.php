<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open_multipart(AUTHOR_URL.'hotel/add-room/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_hotelcategory);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Add Room ( Hotel Name : <?=$hotel_name?> )</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext"><?= lang('enter_info'); ?></p>
                <!-- <div class="col-sm-4">
                    <div class="form-group">
                        <label for="hotel_name">Hotel Name</label>
                        <select name="hotel_name" id="hotel_name" class="form-control" readonly>
                            <option value="0">Select Hotel Name</option>
                            <?php
                                foreach ($get_hotel as $key => $value) {
                                    echo'<option value="'.$value->id.'">'.$value->hotel_name.'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div> -->
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="room_no">Room No</label>
                        <input type="text" name="room_no" id="room_no" class="form-control" placeholder="Enter Room No">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="floor_no">Floor No</label>
                        <input type="text" name="floor_no" id="floor_no" class="form-control" placeholder="Enter Floor No">
                    </div>
                </div>
                <!-- <div class="col-sm-4">
                    <div class="form-group">
                        <label for="bed_capacity">Bed Capacity</label>
                        <input type="text" name="bed_capacity" id="bed_capacity" class="form-control" placeholder="Enter Bed Capacity">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="bed_type">Bed Type</label>
                        <select name="bed_type" id="bed_type" class="form-control">
                            <option value="0">Select Bed Type</option>
                            <?php
                                foreach ($get_bed as $key => $value) {
                                    echo'<option value="'.$value->id.'">'.$value->bed_name.'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div> -->
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control">
                            <option value="0">Select Status</option>
                            <option value="Available">Available</option>
                            <!-- <option value="Booking">Booking</option> -->
                            <option value="Hold">Hold</option>
                            <option value="Blocked">Blocked</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading mainbg">Category List</div>
                        <div class="panel-body">
                            <table id="myTable" class="table table-bordered">
                                <!-- <tbody>
                                    <tr>
                                        <td class="col-sm-6">
                                            <label for="room_type">Room Type</label>
                                        </td>
                                        <td class="col-sm-6">
                                            <label for="room_price">Room Price</label>
                                        </td>
                                        <td>
                                            <label>Action</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <select name="room_type[]" id="room_type_0" class="form-control room_type">
                                                <option value="0">Select Room Type</option>
                                                <?php
                                                    foreach ($get_category as $key => $value) {
                                                        echo'<option value="'.$value->id.'">'.$value->name.'</option>';
                                                    }
                                                ?>
                                            </select>
                                        </td>
                                        <td>
                                            <input type="text" name="room_price[]" id="room_price_0" class="form-control" placeholder="Enter Room Price">
                                        </td>
                                        <td>
                                        <button type="button" id="addrow" class="btn btn-default btn-add">+</button>
                                        </td>
                                    </tr>
                                </tbody> -->
                                <thead>
                                    <tr>
                                        <th>#</th>
                                        <th>Category Name</th>
                                        <th>Price</th>
                                        <th>Adult Capacity</th>
                                        <th>Child Capacity</th>
                                    </tr>
                                </thead>
                                <tbody>
                                <?php
                                    foreach ($get_hotelcategory as $key => $value) {
                                ?>
                                <tr>
                                    <td>
                                        <input type="checkbox" class="reset_val" name="category[]" value="<?=$value->cat_id?>"> 
                                    </td>
                                    <th>
                                        <?=$value->name?>
                                    </th>
                                    <td>
                                        <?=$value->price?>
                                    </td>
                                    <td>
                                        <?=$value->adult_capacity?>
                                    </td>
                                    <td>
                                        <?=$value->child_capacity?>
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
                    <button type="submit" class="btn btn-primary">Sumbit</button>
                    <button type="reset" class="btn btn-info reset">Reset</button>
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
$(document).ready(function(){
    $('#hotel_name').val(<?=$this->helper->decrypt_sha1($id)?>);
    $("#hotel_name").prop("readonly", true);

    var counter = 1;
    $("#addrow").click(function(){
      $("#myTable").append('<tr id="row_'+counter+'"><td><select name="room_type[]" id="room_type_'+counter+'" class="form-control room_type"><option value="0">Select Room Type</option><?php foreach ($get_category as $key => $value) { echo'<option value="'.$value->id.'">'.$value->name.'</option>'; } ?></select></td><td><input type="text" name="room_price[]" id="room_price_'+counter+'" class="form-control" placeholder="Enter Room Price"></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
      $("#room_type_"+counter).select2();
      counter++;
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