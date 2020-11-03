<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open_multipart('', 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden('hotel_id',$hotel_id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-edit"></i>Update Room ( Hotel Name : <?=$hotel_name?>)</h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        <div class="row">
            
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="room_no">Room No</label>
                        <input type="text" name="room_no" id="room_no" class="form-control text-right" placeholder="Enter Room No" value="<?=$get_room->room_no?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="floor_no">Floor No</label>
                        <input type="text" name="floor_no" id="floor_no" class="form-control text-right" placeholder="Enter Floor No" value="<?=$get_room->floor_no?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="0">Select Status</option>
                            <option value="Available" <?=$get_room->status=="Available"?"selected":""?>>Available</option>
                            <!-- <option value="Booking" <?=$get_room->status=="Booking"?"selected":""?>>Booking</option> -->
                            <option value="Hold" <?=$get_room->status=="Hold"?"selected":""?>>Under maintainance</option>
                            <option value="Blocked" <?=$get_room->status=="Blocked"?"selected":""?>>Managemnet</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="panel panel-default">
                        <div class="panel-heading mainbg">Categories</div>
                        <div class="panel-body">
                            <table id="myTable" class="table table-bordered">
                                <thead>
                                    <tr>
                                        <th></th>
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
                                        $checked = "";
                                        $disabled = "disabled";
                                        $priority="";
                                        foreach ($room_cat as $k => $val) {
                                            if($value->cat_id==$val->room_type)
                                            {
                                                $checked = "checked";
                                                $disabled="";
                                                $priority = $val->parity;
                                                break;
                                            }
                                        }
                                ?>

                                <tr>
                                    <td>
                                        <input type="checkbox" name="category[]" value="<?=$value->cat_id?>" data-gcheck="#room_cat_<?=$value->cat_id?>" <?=$checked?>> 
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
                                        <input type="text" name='parity[]' class="form-control text-right" id="room_cat_<?=$value->cat_id?>" value="<?=$priority?>" <?=$disabled?>>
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
                </div>
            
        </div>
    </div>
</div>
<?= form_close() ?>
