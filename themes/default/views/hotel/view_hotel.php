<?php defined('BASEPATH') OR exit('No direct script access allowed');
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
    overflow: auto;
}

.preview-images-zone>.preview-image:first-child {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
}

.preview-images-zone>.preview-image {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
    float: left;
    margin-bottom: 5px;
}

.preview-images-zone>.preview-image>.image-zone {
    width: 100%;
    height: 100%;
}

.preview-images-zone>.preview-image>.image-zone>img {
    width: 100%;
    height: 100%;
}

.preview-images-zone>.preview-image>.tools-edit-image {
    position: absolute;
    z-index: 100;
    color: #fff;
    bottom: 0;
    width: 100%;
    text-align: center;
    margin-bottom: 10px;
    display: none;
}

.preview-images-zone>.preview-image>.image-cancel {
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

.preview-image:hover>.image-zone {
    cursor: move;
    opacity: .5;
}

.preview-image:hover>.tools-edit-image,
.preview-image:hover>.image-cancel {
    display: block;
}

.ui-sortable-helper {
    width: 20% !important;
    height: 20% !important;
}
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-building"></i>View Hotel</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="hotel_name">Name</label>
                    <input type="text" name="hotel_name" id="hotel_name" class="form-control"
                        value="<?=$sel_hotel->hotel_name?>" placeholder="Hotel Name" readonly>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="hotel_desc">Description</label>
                    <textarea name="description" id="hotel_desc" class="form-control"
                        placeholder="Short Description"><?=$sel_hotel->description?></textarea>
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Address, Contact Detail &amp; Status</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="addrs	">Address</label>
                    <input type="text" name="addrs" id="addrs" class="form-control" value="<?=$sel_hotel->addrs?>"
                        placeholder="Address" readonly>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" class="form-control" id="state" name="state"
                        value="<?=$sel_hotel->state?>" readonly>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" class="form-control" name="city" value="<?=$sel_hotel->city?>" readonly/>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="pin_code">Pin Code</label>
                    <input type="text" name="pin_code" id="pin_code" class="form-control"
                        value="<?=$sel_hotel->pin_code?>" placeholder="Pin Code" readonly>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control"
                        value="<?=$sel_hotel->contact?>" placeholder="Contact" readonly>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label>Status</label>
                        <input type="text" name="status" class="form-control" id="status" value='<?=$sel_hotel->status?>' readonly />
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="booking_before_day">Booking Before Day</label>
                    <input type="text" name="booking_before_day" id="booking_before_day" class="form-control" placeholder="Please Enter Booking Before Day" value="<?=$sel_hotel->booking_before_day?>" readonly >
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Position on Google Map</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="latitude">Latitude</label>
                    <input type="text" name="latitude" id="latitude" class="form-control"
                        value="<?=$sel_hotel->latitude?>" placeholder="Latitude" readonly>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control"
                        value="<?=$sel_hotel->longitude?>" placeholder="Longitude" readonly>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <fieldset class="form-group">
                    </fieldset>
                    <div class="preview-images-zone ui-sortable">
                        <?php
                            foreach ($sel_hotel->hotel_image as $hotle_image_key => $hotel_image_value) {
                        ?>
                            <div class="preview-image">
                                <div class="image-zone">
                                    <img src="<?=base_url('assets/uploads/hotel_image/'.$hotel_image_value->image)?>" alt="">
                                </div>
                            </div>
                        <?php
                            }
                        ?>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Room Types &amp; Amenities</h4>
                <hr class="seperator" />
            </div>
            <div class="col-md-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Room Type</th>
                            <th>Adult Capacity</th>
                            <th>Child Capacity</th>
                            <th>Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(count($sel_hotel->hotel_room_type) > 0)
                            {
                                foreach($sel_hotel->hotel_room_type as $hotel_room_type_key=>$hotel_room_type_value)
                                {
                        ?>
                        <tr>
                            <td>
                                <label><?=$hotel_room_type_value->cat_name?></label>
                            </td>
                            <td>
                                <input type="text" value="<?=$hotel_room_type_value->adult_capacity?>" class="form-control" readonly>
                            </td>
                            <td>
                                <input type="text" value="<?=$hotel_room_type_value->child_capacity?>" class="form-control" readonly>
                            </td>
                            <td>
                                <input type="text" value="<?=$hotel_room_type_value->price?>" class="form-control" readonly>
                            </td>
                        </tr>
                        <?php
                                }
                            }else{
                        ?>
                        <tr>
                            <td colspan="4">Please create some room type first.</td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12" style="max-height:258px;overflow:auto">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Amenities</th>
                            <th>Description</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(count($sel_hotel->hotel_amenities) > 0)
                            {
                                foreach($sel_hotel->hotel_amenities as $hotel_amenities_key=>$hotel_amenities_value)
                                {
                        ?>
                        <tr>
                            <td><label><?=$hotel_amenities_value->amenity_name?></label></td>
                            <td><input type="text" class="form-control" value="<?=$hotel_amenities_value->description?>" readonly/></td>
                        </tr>
                        <?php
                                }
                            }else{
                        ?>
                        <tr>
                            <td colspan="2">Please create some Amenities first.</td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-12" style="max-height:258px;overflow:auto">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Booking By</th>
                            <th>Booking Date</th>
                            <th>CheckIn Date</th>
                            <th>CheckOut Date</th>
                            <th>Room Type</th>
                            <th>Room No</th>
                            <th>Rate</th>
                        </tr>
                        <?php
                            foreach ($sel_booking as $sel_booking_key => $sel_booking_value) {
                        ?>
                            <tr>
                                <td><?=$sel_booking_value->user_name?></td>
                                <td><?=$sel_booking_value->create_date?></td>
                                <td><?=$sel_booking_value->from_date?></td>
                                <td><?=$sel_booking_value->to_date?></td>
                                <td><?=$sel_booking_value->category_name?></td>
                                <td><?=$sel_booking_value->room_no?></td>
                                <td><?=$sel_booking_value->rate?></td>
                            </tr>
                        <?php
                            }
                        ?>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>