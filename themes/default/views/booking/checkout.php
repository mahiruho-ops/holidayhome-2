<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    // echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
    // print_r($user_dtl);
    // print_r($room_dtl);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <p>Booking For User</p>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="first_name">First Name</label>
                                            <input type="text" name="first_name" id="first_name" class="form-control" value="<?=$user_dtl->first_name?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="last_name">Last Name</label>
                                            <input type="text" name="last_name" id="last_name" class="form-control" value="<?=$user_dtl->last_name?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="gender">Gender</label>
                                            <input type="text" name="gender" id="gender" class="form-control" value="<?=ucwords($user_dtl->gender)?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="address">Address</label>
                                            <input type="text" name="address" id="address" class="form-control" value="<?=$user_dtl->address?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="form-group">
                                            <label for="city">City</label>
                                            <input type="text" name="city" id="city" class="form-control" value="<?=$user_dtl->city?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <div class="from-group">
                                            <label for="state">State</label>
                                            <input type="text" name="state" id="state" class="form-control" value="<?=$user_dtl->state?>">
                                        </div>
                                    </div>
                                    <div class="col-sm-4">
                                        <dov class="form-group">
                                            <label for="contact">Contact</label>
                                            <input type="text" name="contact" id="contact" class="form-control" value="<?=$user_dtl->phone?>">
                                        </dov>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <p>Booking Room</p>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <table class="table table-responsive">
                                        <tr>
                                            <td>Room Category</td>
                                            <td>Room Count</td>
                                            <td>Allocate Room</td>
                                            <td>Room Price</td>
                                            <td>Total Room Price</td>
                                        </tr>
                                        <?php
                                            foreach ($room_dtl as $room_dtl_key => $room_dtl_value) {
                                                print_r($room_dtl_key);
                                        ?>
                                            <tr>
                                                <td><?=$room_dtl_value->categoryname?></td>
                                                <td><?=$room_dtl_value->roomCount?></td>
                                                <td>
                                                    <select class="form-control" name="" id="room_<?=$room_dtl_key?>" multiple>
                                                        <?php
                                                            foreach ($room_dtl_value->room as $room_key => $room_value) {
                                                        ?>
                                                            <option value="<?=$room_value->room_id?>"><?=$room_value->room_no?></option>
                                                        <?php
                                                            }
                                                        ?>
                                                    </select>
                                                </td>
                                                <td><?=$room_dtl_value->price?></td>
                                                <td><?=$room_dtl_value->total_room_price?></td>
                                            </tr>
                                        <?php
                                            }
                                        ?>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                    <!-- <input type="hidden" name="total_row_id" id="total_row_id" value="0"> -->
                  <!-- <button type="submit" class="btn btn-primary">sumbit</button> -->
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