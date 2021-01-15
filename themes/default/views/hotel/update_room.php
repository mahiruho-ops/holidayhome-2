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
                        <input type="text" name="room_no" id="room_no" class="form-control text-right" placeholder="Enter Room No" value="<?=set_value('room_no',$get_room->room_no)?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="floor_no">Floor No</label>
                        <input type="text" name="floor_no" id="floor_no" class="form-control text-right" placeholder="Enter Floor No" value="<?=set_value('floor_no',$get_room->floor_no)?>" required>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="status">Status</label>
                        <select name="status" id="status" class="form-control" required>
                            <option value="">Select Status</option>
                            <option value="Available" <?=set_select('status','Available',$get_room->status=="Available")?>>Available</option>
                            <option value="Hold" <?=set_select('status','Hold',$get_room->status=="Hold")?>>Under maintainance</option>
                            <option value="Blocked" <?=set_select('status','Blocked',$get_room->status=="Blocked")?>>Managemnet</option>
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
                                        $default = false;
                                        foreach ($room_cat as $k => $val) {
                                            if($value->cat_id==$val->room_type)
                                            {
                                                $checked = "checked";
                                                $disabled="";
                                                $priority = $val->parity;
                                                $default = true;
                                                break;
                                            }
                                        }
                                ?>

                                <tr>
                                    <td>
                                        <input type="checkbox" name="category[<?=$value->cat_id?>][selected]" value="1" data-gcheck="#room_cat_<?=$value->cat_id?>" <?=set_checkbox("category[$value->cat_id][selected]",1,$default)?>> 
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
                                        <input type="text" name='category[<?=$value->cat_id?>][priority]' class="form-control text-right" id="room_cat_<?=$value->cat_id?>" value="<?=set_value("category[$value->cat_id][priority]",$priority)?>"/>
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
