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
                <!-- <div class="col-sm-6">
                    <p class="amenitie_item">
                        <span><i class="fas fa-hotel"></i> Car Parking :</span>
                        (Please use the table below )
                    </p>
                </div>
                <div class="col-sm-6">
                    <p class="amenitie_item">
                        <span><i class="fas fa-hotel"></i> Table Tanis :</span>
                        (Please use the table below to )
                </div> -->
            </div>
        </div>
</div>
<?=form_close()?>
<?=form_open(AUTHOR_URL.'booking/checkout', 'id="search-form" data-toggle = "validator"');?>
<div class="row">
    <div class="col-sm-6">
        <div class="form-group">
            <label for="">User :</label>
            <select name="user_id" id="user_id" class="form-control">
                <option value="0">Select User</option>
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
    <div class="col-sm-6">
        <button class="btn btn-primary" type="button" id="new_user" style="margin-top:30px; ">Create New User</button>
    </div>
</div>
<div class="panel panel-success" id="external_user">
    <div class="panel-heading">
        <h4 class="panel-title">
            <a data-toggle="collapse" href="#userPanle">New External User</a>
        </h4>
        <!-- <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span> -->
    </div>
    <div class="panel-body panel-collapse " id="userPanle">
        <div class="row">
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('first_name', 'first_name'); ?>
                    <div class="controls">
                        <?php echo form_input('first_name', '', 'class="form-control" id="first_name" required="required" pattern=".{3,10}"'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('last_name', 'last_name'); ?>
                    <div class="controls">
                        <?php echo form_input('last_name', '', 'class="form-control" id="last_name" required="required"'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">    
                <div class="form-group">
                    <?php echo lang('phone', 'phone'); ?>
                    <div class="controls">
                        <?php echo form_input('phone', '', 'class="form-control" id="phone"'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?php echo lang('email', 'email'); ?>
                    <div class="controls">
                        <input type="email" id="email" name="email" class="form-control" >
                        <?php /* echo form_input('email', '', 'class="form-control" id="email"'); */ ?>
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <?= lang('gender', 'gender'); ?>
                    <?php
                    $ge[''] = array('male' => lang('male'), 'female' => lang('female'));
                    echo form_dropdown('gender', $ge, (isset($_POST['gender']) ? $_POST['gender'] : ''), 'class="tip form-control" id="gender" data-placeholder="' . lang("select") . ' ' . lang("gender") . '"');
                    ?>
                </div>
            </div>
            
            <div class="col-md-4">
                <div class="form-group">
                    <label for="select2State">State</label>
                    <div class="controls">
                        <input type="text" class="form-control select2State" id="select2State" name="state" value="<?=(isset($_POST['state'])?$_POST['state']:"")?>"/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="select2City">City</label>
                    <div class="controls">
                        <input type="text" class="form-control select2City" name="city" id="select2City" value="<?=(isset($_POST['city'])?$_POST['city']:"")?>"/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="form-group">
                    <label for="pinCode">Pin Code</label>
                    <div class="controls">
                        <input type="text" class="form-control" id="pinCode" name="pincode" pattern="[0-9]{6}|[0-9]{3}\s[0-9]{3}" value="<?=(isset($_POST['pincode'])?$_POST['pincode']:"")?>" data-bv-regexp-message="Please enter a valid pin code"/>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <div class="form-group">
                
                    <label for="address">Address</label>
                    <div class="controls">
                        <?php echo form_textarea('address', '', 'class="form-control" id="address"'); ?>
                    </div>
                </div>
            </div>
            <div class="col-md-12">
                <button class="btn btn-primary" type="submit">submit</button>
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
            <div class="col-sm-6">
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
                                    echo "<p class='col-sm-6'><i class='fa fa-check'></i> <strong>$amenity->amenity_name</strong>".(empty($amenity->description)?"":"($amenity->description)")."</p>";
                                }
                            ?>
                        </div>
                    <?php
                    }
                ?>
                
            </div>
            <div class="col-sm-6">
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
                            <ol class="carousel-indicators">
                            <li data-target="#myCarousel" data-slide-to="0" class="active"></li>
                            <li data-target="#myCarousel" data-slide-to="1"></li>
                            <li data-target="#myCarousel" data-slide-to="2"></li>
                            </ol>

                            <!-- Wrapper for slides -->
                            <div class="carousel-inner">
                                <?php
                                    foreach($hotel['hotel_images'] as $key => $value){
                                        ?>
                                        <div class="item active">
                                            <img src="<?=base_url('assets/uploads/hotel_image/').$value->image;?>" alt="Los Angeles" style="width:100%;">
                                        </div>
                                        <?php
                                    }
                                ?>
                            <!-- <div class="item active">
                                <img src="http://localhost/HolidayHome/assets/uploads/hotel_image/9903520200206140434.jpeg" alt="Los Angeles" style="width:100%;">
                            </div>

                            <div class="item">
                                <img src="http://localhost/HolidayHome/assets/uploads/hotel_image/3557120200207133029.jpeg" alt="Chicago" style="width:100%;">
                            </div>

                            <div class="item">
                                <img src="http://localhost/HolidayHome/assets/uploads/hotel_image/9301420200207132507.jpeg" alt="New york" style="width:100%;">
                            </div> -->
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
        foreach($hotel['room_types'] as $key=>$roomType){
        ?>
        <div class="col-sm-6">
            <div class="box">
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
                            <!-- <div class="row">
                                <?php
                                    foreach($roomType->faclities as $key=>$facility)
                                    {
                                    ?>
                                    <p class="col-xs-6"><i class="fa fa-check"></i> <strong><?=$facility->name?></strong></p>
                                    <?php
                                    }
                                ?>
                            </div> -->
                            <div class="form-inline">
                                <div class="form-group">
                                    <label>No. of Room</label>
                                    <input type="number" class="form-control" name="hotel[<?=$hotelId?>][<?=$roomType->hotel_category_id?>]['roomCount']" placeholder="No Of Room">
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
<?=form_close()?>

            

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

// $(document).on('click', '.panel-heading span.clickable', function(e){
//     var $this = $(this);
// 	if(!$this.hasClass('panel-collapsed')) {
// 		$this.parents('.panel').find('.panel-body').slideUp();
// 		$this.addClass('panel-collapsed');
// 		$this.find('i').removeClass('fas fa-chevron-up').addClass('fas fa-chevron-down');
// 	} else {
// 		$this.parents('.panel').find('.panel-body').slideDown();
// 		$this.removeClass('panel-collapsed');
// 		$this.find('i').removeClass('fas fa-chevron-down').addClass('fas fa-chevron-up');
// 	}
// });
$('#new_user').click(function(){
    $('#external_user').show();
    $('#user_id').select2('val','0');
});
$(document).ready(function(){
    $('#external_user').hide();

$(".date").datetimepicker({
    startDate: new Date(),
    format: 'dd/mm/yyyy',
    todayBtn: 1,
    autoclose: 1,
    minView: 2
});
$("#city").prop('readonly',true);
$('#state').change(function(){
    var from = $("#from").val();
    var to = $("#to").val(); 
    var GetValue=this.value;
    if(from!='' && to!=''){
        $.ajax({
            url : '<?=base_url('Ajax/get_state_by_city')?>',
            type : 'post',
            data : {newstatevalue : GetValue,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success : function(result) {
                $("#city").prop('readonly',false);
                $("#city").html(result);
                $("#city").select2();
            }
        });
    }else{
        alert("Please select CheckIn and CheckOut Date !");
        $("#state").select2('val','');
    }
});
});
$(document).on("change",'#city',function(){
    var state = $("#state").val();
    var city = $(this).val();
    var CheckIn = $("#from").val();
    var CheckOut = $("#to").val();
    if(state!='' && city!=''){
        // alert("state="+state+" City="+city+" CheckInDate="+CheckIn+" CheckOutDate="+CheckOut);
        $.ajax({
            url : '<?=base_url("Ajax/search_hotel")?>',
            type : 'POST',
            data : {state:state,city:city,CheckIn:CheckIn,CheckOut:CheckOut,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            // dataType:"json",
            success: function(res){
                // $("#row").html(res);
                console.log(res);
                // console.log(res);
            },
            error:function(dt){
                console.log(dt);
            }

        });
    }else{
        alert("else");
    }

});

</script>