<?php defined('BASEPATH') OR exit('No direct script access allowed');

echo form_open(AUTHOR_URL.'booking/search', 'id="search-form" data-toggle = "validator"');
?>
<!-- <style type="text/css">
    .input-group{
        display: flex;
    align-items: center;
    }
    .input-group-addon{
            width: auto;
    padding: 6px 8px;
    }
    .select2-selection.select2-selection--single{
        border-radius: 0;
    }
    .input-group-btn button{
        padding: 3px 8px;
        border-radius: 0px 3px 3px 0px !important;
    }
</style> -->
<div class="panel panel-success">
    <div class="panel-heading">
        <h4 class="panel-title">
            
            <a data-toggle="collapse" href="#searchPanel"><?=$_GET['searchString'] . " | {$this->sma->hrsd($checkInDate)} - {$this->sma->hrsd($checkOutDate)}"?></a>
        </h4>
        <!-- <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span> -->
    </div>
    <div class="panel-body panel-collapse collapse" id="searchPanel">
        <?php
            $this->load->view($this->theme . 'search');
        ?>
    </div>
</div>
<?=form_close()?>
<?php
	if(count($hotel['room_types']) > 0)
    {
	    //echo form_open('admin/booking/step1', 'id="hotel-form" data-toggle = "validator" method="GET"');
        echo form_open('admin/booking/hotel?'.$_SERVER['QUERY_STRING'], 'id="hotel-form"');
	    echo form_hidden('hotel_id',$hotel_id);
	    echo form_hidden('checkin',$checkInDate);
	    echo form_hidden('checkout',$checkOutDate);
	    echo form_hidden('searchString',$_GET['searchString']);
	    echo form_hidden('daterange',$_GET['daterange']);
	}
?>
    <div class="panel panel-default">
        <div class="panel-heading">    
            
                <label><input type="radio" name="customer_type" class="existing-customer" value="existing" <?=set_radio('customer_type','existing',true)?>> Existing Customer</label>
            
        </div>
        <div class="panel-body">
            <div class="form-group">
            
                <input type="text" name="user[user_id]" id="customer_id" value="" class="form-control" data-placeholder="Select customer" value="<?=set_value('user[user_id]')?>">
            </div>        
        </div>
    </div>
    <div class="panel panel-default">
        <div class="panel-heading">
            
                <label><input type="radio" name="customer_type" class="new-customer" value="new" <?=set_radio('customer_type','new')?>> New Customer</label>
            
        </div>
        <div class="panel-body" id="new-customer">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group">
                        <?php echo lang('first_name', 'first_name','class="conditional-required in"'); ?>
                        <div class="controls">
                            <?php echo form_input('user[first_name]', set_value('user[first_name]'), 'class="form-control" id="first_name" autocomplete="false"'); ?>
                            <?php //echo form_error('user[first_name]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <?php echo lang('last_name', 'last_name','class="conditional-required in"'); ?>
                        <div class="controls">
                            <?php echo form_input('user[last_name]', set_value('user[last_name]'), 'class="form-control" id="last_name"'); ?>
                            <?php //echo form_error('user[last_name]','class="text-danger"'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">    
                    <div class="form-group">
                        <?php echo lang('phone', 'phone','class="conditional-required in"'); ?>
                        <div class="controls">
                            <?php echo form_input('user[phone]', set_value('user[phone]'), 'class="form-control" id="phone"'); ?>
                            <?php //echo form_error('user[phone]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <?php echo lang('email', 'email'); ?>
                        <div class="controls">
                            <input type="email" value="<?=set_value('user[email]')?>" id="email" name="user[email]" class="form-control">
                            <?php //echo form_error('user[email]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <?= lang('gender', 'gender','class="conditional-required in"'); ?>
                        <?php
                        $ge = array(''=>'Select gender','male' => lang('male'), 'female' => lang('female'));
                        echo form_dropdown('user[gender]', $ge, set_value('user[gender]'), 'class="tip form-control" id="gender" data-placeholder="Select gender"');
                        ?>
                        <?php //echo form_error('user[gender]'); ?>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="select2State" class="conditional-required in">State</label>
                        <div class="controls">
                            <input type="text" class="form-control select2State" data-value="text" id="select2State" name="user[state]" autocomplete="false" value="<?=set_value('user[state]')?>"/>
                            <?php //echo form_error('user[state]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="select2City" class="conditional-required in">City</label>
                        <div class="controls">
                            <input type="text" class="form-control select2City" data-value="text" name="user[city]" id="select2City" value="<?=set_value('user[city]')?>" autocomplete="false"/>
                            <?php //echo form_error('user[city]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="pinCode" class="conditional-required in">Pin Code</label>
                        <div class="controls">
                            <input type="text" class="form-control" id="pinCode" name="user[pincode]" pattern="[0-9]{6}|[0-9]{3}\s[0-9]{3}" value="<?=set_value('user[pincode]')?>" data-bv-regexp-message="Please enter a valid pin code"/>
                            <?php //echo form_error('user[pincode]'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="is_employee">Is Employee?</label>
                        <div class="checkbox">
                            <input type="checkbox" name="user[is_employee]" id="is_employee" value="1" <?=set_checkbox("user[is_employee]",1)?>/>
                                Yes
                            
                        </div>
                    </div>
                </div>
                <div class="clearfix"></div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="pfno">PF Account No</label>
                        <div class="controls">
                            <input type="text" class="form-control" id="pfno" name="user[pfno]" value="<?=set_value('user[pfno]')?>"/>
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="share_account_no">Share Account No</label>
                        <div class="controls">
                            <input type="text" class="form-control" id="share_account_no" name="user[share_account_no]" value="<?=set_value('user[share_account_no]')?>"/>
                            
                        </div>
                    </div>
                </div>
                <div class="col-md-12">
                    <div class="form-group">
                    
                        <label for="address" class="conditional-required in">Address</label>
                        <div class="controls">
                            <?php echo form_input('user[address]', set_value('user[address]'), 'class="form-control" id="address"'); ?>
                            <?php //echo form_error('user[address]'); ?>
                        </div>
                    </div>
                </div>
               
            </div>
        </div>
    </div>

    



<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-hotel"></i><?=$hotel['hotel_detail']['hotel_name'];?> (TotaL Rooms : <?=$hotel['room_count']?>)</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md- col-lg-8">
                <address>
                    <?=$hotel['hotel_detail']['addrs']?><br>
                    <?=$hotel['hotel_detail']['cityName'] . ", " .  $hotel['hotel_detail']['stateName'] . ", Pin - " . $hotel['hotel_detail']['pin_code']?><br>
                    <abbr title="Phone">P:</abbr> <?=$hotel['hotel_detail']['contact']?>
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
                                    echo "<p class='col-md-6 col-lg-4'><i class='fa fa-check'></i> <strong>".$amenity['amenity_name']."</strong>".(empty($amenity['description'])?"":"(".$amenity['description'].")")."</p>";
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
                                <img src="<?=base_url('assets/uploads/hotel_image/').$value['image'];?>" class="img-thumbnail" alt="<?=$hotel['hotel_detail']['hotel_name'];?>" style="width:100%; height:200px;">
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
                                            <img src="<?=base_url('assets/uploads/hotel_image/').$value['image'];?>" style="width:100%">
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
//var_dump($hotel['room_types'][24][available_rooms]);die();
    if(count($hotel['room_types']) > 0)
    {
        foreach($hotel['room_types'] as $roomTypeKey=>$roomType){
            echo form_hidden('roomTypes[' . $roomTypeKey.'][price]',$roomType['price_rule']['new_price']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][category_id]',$roomType['category_detail']['id']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][hotel_category_id]',$roomType['category_detail']['hotel_category_id']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][adult_capacity]',$roomType['category_detail']['adult_capacity']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][child_capacity]',$roomType['category_detail']['child_capacity']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][base_price]',$roomType['category_detail']['price']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][shareholder_price]',$roomType['category_detail']['shareholder_price']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][staff_price]',$roomType['category_detail']['staff_price']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][price_rule_name]',$roomType['price_rule']['name']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][add_discount]',$roomType['price_rule']['add_discount']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][rate_in_amount]',$roomType['price_rule']['rate_in_amount']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][rate_in_percentage]',$roomType['price_rule']['rate_in_percentage']);
            echo form_hidden('roomTypes[' . $roomTypeKey.'][available_rooms]',base64_encode(serialize($roomType['available_rooms'])));
            echo form_hidden('roomTypes[' . $roomTypeKey.'][name]',$roomType['category_detail']['name']);
        ?>
        <div class="col-sm-6">
            <div class="box roomTypeBox">
                <div class="box-header">
                    <h2 class="blue"><i class="fa-fw fa fa-filter"></i> <span ><?=$roomType['category_detail']['name']?></span> </h2> 
                    <?php
                        if(isset($roomType['price_rule']['add_discount']) && $roomType['price_rule']['add_discount']=="discount")
                        {
                        ?>
                            <div class="pull-right priceWithOffer">
                                <strong>Rs. <?=$roomType['price_rule']['new_price']?>/Night</strong>
                                <small><del>Rs. <?=$roomType['price_rule']['price']?>/Night</del></small>
                            </div>
                        <?php
                        }
                        else{
                        ?>
                            <strong class="pull-right price">Rs. <?=$roomType['price_rule']['new_price']?>/Night</strong>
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
                                foreach($roomType['faclities'] as $key=>$facility)
                                {
                                    $facilityStr.= $facility['name'].", ";
                                
                                }
                                $facilityStr = empty($facilityStr)?"":substr($facilityStr,0,-1);
                                $facilityStr = rtrim($facilityStr,",");
                                echo $facilityStr;
                            ?>
                            </p>
                            <p><strong>Accommodates : </strong><?=$roomType['category_detail']['adult_capacity']?> Adult, <?=$roomType['category_detail']['child_capacity']?> Child</p>
                            <?php
                                $managementCount = 0;
                                foreach($roomType['available_rooms'] as $avlblRoom)
                                {
                                    //var_dump($avlblRoom);
                                    if($avlblRoom['status']=="Blocked")
                                    {
                                        $managementCount++;
                                    }
                                }
                            ?>
                            <p><strong>Available rooms : </strong><?=count($roomType['available_rooms'])?><?=$managementCount>0 ? " ($managementCount management room(s))":""?></p>
                            <div class="form-inline">
                                <div class="form-group">
                                    <label>No. of Room : </label>
                                    <input type="number" class="form-control input-sm" min="0" max="<?=count($roomType['available_rooms'])?>" name="roomTypes[<?=$roomTypeKey?>][roomCount]" value="<?=set_value("roomTypes[$roomTypeKey][roomCount]",0)?>">
                                </div>
                            </div>
                        </div>
                    </div>
                    
                </div>
            </div>
        </div>
        <?php
        }
?>
    <div class="col-sm-12">
        <input type="submit" class="btn btn-primary mb-5" value="Book Now"/>
    </div>
<?php
    }else{
?>
    <div class="col-sm-12">
        <p>Looks like your date is busy, Please try another date or another hotel.</p>
    </div>
<?php
    }
?>
</div>

<?php
	if(count($hotel['room_types']) > 0)
    {
		echo form_close();
	}
?>

            


<script type="text/javascript">
$(document).ready(function(){
    $(".date").datetimepicker({
        startDate: new Date(),
        format: 'dd/mm/yyyy',
        todayBtn: 1,
        autoclose: 1,
        minView: 2
    });
    $("#customer_id").change(function(){
        var id = parseInt($(this).val());
        if(id===0)
        {
            $("#external_user").addClass("in").find("input,select,textarea").prop('disabled',false).iCheck('update');
            $("#external_user").slideDown(function(){
            	$("#first_name").focus();
            });
        }        
        else{
            $("#external_user").slideUp().removeClass("in").find("input,select,textarea").prop('disabled',true).iCheck('update');
        }
       // $("#search-form").bootstrapValidator('revalidateField',$(this));
    });
    $("#show_new_user").click(function(){
    	if($('#external_user').hasClass('in'))
    	{
    		 $("#first_name").focus();
    	}
    	else
    	{
    		$("#external_user").addClass("in").find("input,select,textarea").prop('disabled',false).iCheck('update');
    		$("#external_user").slideDown(function(){
            	$("#first_name").focus();
    		});

    	}
    });
    $("[name=customer_type]").on('ifToggled',function(){
        if($("[name=customer_type].new-customer").is(':checked'))
        {
            $("#new-customer").collapse('show');
        }
        if($("[name=customer_type].existing-customer").is(':checked'))
        {
            $("#new-customer").collapse('hide');
        }
    });
    $("#new-customer").on('show.bs.collapse',function(){
        $(this).find('input,select').prop('disabled',false).iCheck('update');
    }).on('hide.bs.collapse',function(){
        $(this).find('input,select').prop('disabled',true).iCheck('update');
    }).collapse($("[name=customer_type].new-customer").is(':checked') ? 'show':'hide');
});
</script>