<?php defined('BASEPATH') OR exit('No direct script access allowed');

echo form_open(AUTHOR_URL.'booking/search', 'id="search-form" data-toggle = "validator"');

    // echo "<pre>";
    // print_r($roomCount);
    // die();
?>
<div class="panel panel-success">
    <div class="panel-heading">
        <h4 class="panel-title">
            
            <a data-toggle="collapse" href="#searchPanel"><?="$checkInDate to $checkOutDate"?></a>
        </h4>
        <!-- <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span> -->
    </div>
    <div class="panel-body panel-collapse collapse" id="searchPanel">
            <div class="row">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="">Check-In date</label>
                        <input type="text" class="form-control datetime" id="check_in" name="check_in" value="<?=$checkInDate?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label for="">Check-out date</label>
                        <input type="text" class="form-control datetime" id="check_out" name="check_out" value="<?=$checkOutDate?>">
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label for="">Room</label>
                        <input type="number" class="form-control" id="room_count" name="room_count" value="<?=$roomCount?>">
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label for="">Adult</label>
                        <input type="number" class="form-control" id="adult" name="adult" value="<?=$adult?>">
                    </div>
                </div>
                <div class="col-sm-2">
                    <div class="form-group">
                        <label for="">Child</label>
                        <input type="number" class="form-control" id="child" name="child" value="<?=$child?>">
                    </div>
                </div>
                
                <div class="col-sm-12">
                    <button class="btn btn-primary" id="submit" value="submit" type="submit">Search</button>
                </div>
                
            </div>
        </div>
</div>
<?=form_close()?>
<?php
    echo form_open('booking_controller/checkout', 'id="hotel-form" data-toggle = "validator" method="GET"');
    echo form_hidden('hotel_id',$hotelId);
    echo form_hidden('checkin_date',$checkInDate);
    echo form_hidden('checkout_date',$checkOutDate);
?>

<div class="form-group">
    <label for="user_id" class="sr-only">User</label>
    <div class="input-group">
        <div class="input-group-addon">User</div>
        <select name="user[user_id]" id="user_id" class="form-control" data-placeholder="Select User" autofocus required>
            <option value="">Select User or Create a new one</option>
            <option value="0">New</option>
            <?php
                foreach ($get_users as $key => $value) {
            ?>
                <option value="<?=$value->id?>"><?=$value->first_name?> <?=$value->last_name?></option>
            <?php
                }
            ?>
        </select>
    </div>
</div>
    

<div class="panel panel-success" id="external_user" style="display:none;">
    <div class="panel-heading">
        <h4 class="panel-title">
            New External User
        </h4>
    </div>
    <div class="panel-body">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('first_name', 'first_name'); ?>
                    <div class="controls">
                        <?php echo form_input('user[first_name]', '', 'class="form-control" id="first_name" required="required" disabled'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('last_name', 'last_name'); ?>
                    <div class="controls">
                        <?php echo form_input('user[last_name', '', 'class="form-control" id="last_name" required="required" disabled'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">    
                <div class="form-group">
                    <?php echo lang('phone', 'phone'); ?>
                    <div class="controls">
                        <?php echo form_input('user[phone]', '', 'class="form-control" id="phone" required disabled'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('email', 'email'); ?>
                    <div class="controls">
                        <input type="email" id="email" name="user[email]" class="form-control"  disabled>
                        <?php /* echo form_input('email', '', 'class="form-control" id="email"'); */ ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?= lang('gender', 'gender'); ?>
                    <?php
                    $ge[''] = array('male' => lang('male'), 'female' => lang('female'));
                    echo form_dropdown('user[gender]', $ge, (isset($_POST['gender']) ? $_POST['gender'] : ''), 'class="tip form-control" id="gender" disabled data-placeholder="' . lang("select") . ' ' . lang("gender") . '"');
                    ?>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label for="select2State">State</label>
                    <div class="controls">
                        <input type="text" class="form-control select2State" id="select2State" name="user[state]" value="<?=(isset($_POST['state'])?$_POST['state']:"")?>" disabled/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="select2City">City</label>
                    <div class="controls">
                        <input type="text" class="form-control select2City" name="user[city]" id="select2City" value="<?=(isset($_POST['city'])?$_POST['city']:"")?>" disabled/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pinCode">Pin Code</label>
                    <div class="controls">
                        <input type="text" class="form-control" id="pinCode" name="user[pincode]" pattern="[0-9]{6}|[0-9]{3}\s[0-9]{3}" disabled value="<?=(isset($_POST['pincode'])?$_POST['pincode']:"")?>" data-bv-regexp-message="Please enter a valid pin code"/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                
                    <label for="address">Address</label>
                    <div class="controls">
                        <?php echo form_textarea('user[address]', '', 'class="form-control" id="address" disabled'); ?>
                    </div>
                </div>
            </div>
           
        </div>
    </div>
</div>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-hotel"></i><?=$hotel['hotel_detail']->hotel_name;?> (TotaL Rooms : <?=$hotel['room_count']?>)</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md- col-lg-8">
                <address>
                    <?=$hotel['hotel_detail']->addrs?><br>
                    <?=$hotel['hotel_detail']->cityName . ", " .  $hotel['hotel_detail']->stateName . ", Pin - " . $hotel['hotel_detail']->pin_code?><br>
                    <abbr title="Phone">P:</abbr> <?=$hotel['hotel_detail']->contact?>
                </address>
                <?php
                    if(count($hotel['amenities']) > 0)
                    {
                    ?>
                        <p><strong>Amenities</strong></p>
                        <hr class="seperator">
                        <div class="row">
                            <?php
                                foreach($hotel['amenities'] as $amenity){
                                    echo "<p class='col-md-6 col-lg-4'><i class='fa fa-check'></i> <strong>$amenity->amenity_name</strong>".(empty($amenity->description)?"":"($amenity->description)")."</p>";
                                }
                            ?>
                        </div>
                    <?php
                    }
                ?>
                
            </div>
            <div class="col-md-6 col-lg-4">
                <?php
                    if (count($hotel['hotel_images']) <= 1) {
                        foreach($hotel['hotel_images'] as $key => $value){
                            ?>
                                <img src="<?=base_url('assets/uploads/hotel_image/').$value->image;?>" class="img-thumbnail" alt="<?=$hotel['hotel_detail']->hotel_name;?>" style="width:100%; height:200px;">
                            <?php
                        }
                    }else{
                        ?>
                        <div id="myCarousel" class="carousel slide hotel_slider" data-ride="carousel">
                            <!-- Indicators -->
                            

                            <!-- Wrapper for slides -->
                            <div class="carousel-inner">
                                <?php
                                    foreach($hotel['hotel_images'] as $key => $value){
                                        ?>
                                        <div class="item <?=($key==0?'active':'')?>">
                                            <img src="<?=base_url('assets/uploads/hotel_image/').$value->image;?>" style="width:100%">
                                        </div>
                                        <?php
                                    }
                                ?>
                            
                            </div>

                            <!-- Left and right controls -->
                            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="right carousel-control" href="#myCarousel" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right"></span>
                            <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <?php
                    }
                ?>
            </div>
            
            

            

        </div>
    </div>
</div>
<div class="row">
<?php
    if(count($hotel['room_types']) > 0)
    {
        foreach($hotel['room_types'] as $roomTypeKey=>$roomType){
            echo form_hidden('roomTypes[' . $roomTypeKey.'][price]',$roomType->price_rule_detail->price);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][category_id]',$roomType->category_detail->id);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][hotel_category_id]',$roomType->category_detail->hotel_category_id);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][adult_capacity]',$roomType->category_detail->adult_capacity);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][child_capacity]',$roomType->category_detail->child_capacity);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][base_price]',$roomType->category_detail->price);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][price_rule_name]',$roomType->price_rule_detail->name);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][add_discount]',$roomType->price_rule_detail->add_discount);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][rate_in_amount]',$roomType->price_rule_detail->rate_in_amount);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][rate_in_percentage]',$roomType->price_rule_detail->rate_in_percentage);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][available_rooms]',base64_encode(serialize($roomType->available_rooms)));
            echo form_hidden('roomTypes[' . $roomTypeKey.'][name]',$roomType->category_detail->name);
        ?>
        <div class="col-sm-6">
            <div class="box roomTypeBox">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-filter"></i> <span ><?=$roomType->category_detail->name?></span> </h2> 
                    <?php
                        if(isset($roomType->price_rule_detail->add_discount) && $roomType->price_rule_detail->add_discount=="discount")
                        {
                        ?>
                            <div class="pull-right priceWithOffer">
                                <strong>Rs. <?=$roomType->price_rule_detail->new_price?>/Night</strong>
                                <small><del>Rs. <?=$roomType->price_rule_detail->price?>/Night</del></small>
                            </div>
                        <?php
                        }
                        else{
                        ?>
                            <strong class="pull-right price">Rs. <?=$roomType->price_rule_detail->new_price?>/Night</strong>
                        <?php
                        }
                    ?>
                       
                </div>
                <div class="box-content">
                    <div class="row">
                        <div class="col-md-3">
                            <img class="img-thumbnail" src="https://dummyimage.com/100/ede4ed/fff.png"/>
                        </div>
                        <div class="col-md-9">
                            <p><strong>In Room Facilities</strong></p>
                            <hr class="seperator"> 
                            <p>
                            <?php
                                $facilityStr = "";
                                foreach($roomType->faclities as $key=>$facility)
                                {
                                    $facilityStr.= "$facility->name, ";
                                
                                }
                                $facilityStr = empty($facilityStr)?"":substr($facilityStr,0,-1);
                                $facilityStr = rtrim($facilityStr,",");
                                echo $facilityStr;
                            ?>
                            </p>
                            <p><strong>Accommodates : </strong><?=$roomType->category_detail->adult_capacity?> Adult, <?=$roomType->category_detail->child_capacity?> Child</p>
                            
                            
                            <div class="form-inline">
                                <div class="form-group">
                                    <label>No. of Room : </label>
                                    <input type="number" class="form-control input-sm" min="0" max="<?=count($roomType->available_rooms)?>" name="roomTypes[<?=$roomTypeKey?>][roomCount]" value="0">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <?php
        }
    }
?>
</div>
<input type="submit" class="btn btn-primary" value="Book Now"/>
<?=form_close()?>

            


<script type="text/javascript">
$(document).ready(function(){
    $(".date").datetimepicker({
        startDate: new Date(),
        format: 'dd/mm/yyyy',
        todayBtn: 1,
        autoclose: 1,
        minView: 2
    });
    $("#user_id").change(function(){
        var id = parseInt($(this).val());
        if(id===0)
        {
            $("#external_user").slideDown().find("input,select,textarea").prop('disabled',false);
            $("#first_name").focus();
        }        
        else{
            $("#external_user").slideUp().find("input,select,textarea").prop('disabled',true);
        }
    });
});
</script>