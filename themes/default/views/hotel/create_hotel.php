<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open_multipart('', 'id="hotel-form" data-toggle = "validator"');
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
        <h2 class="blue"><i class="fa-fw fa fa-building"></i>New Hotel</h2>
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
                        value="<?=set_value('hotel_name')?>" placeholder="Hotel Name" required>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="hotel_desc">Short Description</label>
                    <!-- <textarea name="description" id="hotel_desc" class="form-control"
                        placeholder="Short Description" maxlength="400" required></textarea> -->
                    <input type="text" name="description" id="hotel_desc" class="form-control"
                        placeholder="Short Description" maxlength="400" required value="<?=set_value('description')?>">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="long_desc">Description</label>
                    <input type="text" name="long_description" id="long_desc" class="form-control" placeholder="Description" value="<?=set_value('long_description')?>">
                    <!-- <textarea name="long_description" id="long_desc" class="form-control"
                        placeholder="Description"><?=set_value('long_description')?></textarea> -->
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Address, Contact Detail &amp; Status</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="addrs">Address</label>
                    <input type="text" name="addrs" id="addrs" class="form-control" value="<?=set_value('addrs')?>"
                        placeholder="Address" required />
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="state">State</label>
                    <input type="text" class="form-control select2State" id="state" name="state"
                        value="<?=set_value('state')?>" required/>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="city">City</label>
                    <input type="text" id="city" class="form-control select2City" name="city" value="<?=set_value('city')?>" required/>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="pin_code">Pin Code</label>
                    <input type="text" name="pin_code" id="pin_code" class="form-control text-right"
                        value="<?=set_value('pin_code')?>" placeholder="Pin Code" pattern="^[0-9]{6}$" data-bv-regexp-message="Please enter a valid pin code" required>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="contact">Contact</label>
                    <input type="text" name="contact" id="contact" class="form-control text-right"
                        value="<?=set_value('contact')?>" placeholder="Contact" minlength="10" maxlength="10">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label>Status</label>
                    <div class="radio">
                        <label><input type="radio" name="status" value='Active'
                                <?= set_value('status') =="Active" || empty(set_value('status')) ? "checked":""?> />
                            Active</label>
                        <label><input type="radio" name="status" value='Inctive'
                                <?= set_value('status') =="Inactive" ? "checked":""?> /> Inactive</label>
                    </div>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="booking_before_day">Booking Before Day</label>
                    <input type="text" name="booking_before_day" id="booking_before_day" class="form-control text-right" placeholder="Please Enter Booking Before Day" value="<?=set_value('booking_before_day')?>">
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="checkin_time">CheckIn Time</label>
                    <input type="text" name="checkin_time" id="checkin_time" class="form-control text-right time" placeholder="Please Enter CheckIn Time" value="<?=set_value('checkin_time')?>">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="checkout_time">CheckOut Time</label>
                    <input type="text" name="checkout_time" id="checkout_time" class="form-control text-right time" placeholder="Please Enter CheckOut Time" value="<?=set_value('checkout_time')?>">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="caution_money">Caution money</label>
                    <input type="text" name="caution_money" id="caution_money" class="form-control text-right" placeholder="Please Enter Caution money" min="0" value="<?=set_value('caution_money')?>">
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
                        value="<?=set_value('latitude')?>" placeholder="Latitude">
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="longitude">Longitude</label>
                    <input type="text" name="longitude" id="longitude" class="form-control"
                        value="<?=set_value('longitude')?>" placeholder="Longitude">
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <fieldset class="form-group">
                        <a class="btn btn-primary" href="javascript:void(0)" onclick="$('#pro-image').click()"><i
                                class="fa fa-folder"></i>Upload Image</a>
                        <input type="file" id="pro-image" name="pro_image[]" style="display: none;" class="form-control"
                            multiple>
                    </fieldset>
                    <div class="preview-images-zone">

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
                          if(count($categories) > 0)
                          {
                            foreach($categories as $category)
                            {
                              $checked = "";
                              $disabled="disabled";
                              if(isset($_POST['hotel_category'][$category->id]))
                              {
                                $checked="checked";
                                $disabled="";
                              }
                        ?>
                  
                        <tr id="category_row<?=$category->id?>">
                            <td>
                                <label>
                                    <input type="checkbox" data-gcheck="#category_row<?=$category->id?> .roomType"  <?=$checked?>/><?=$category->name?>
                                </label>
                            </td>
                            <td>
                                <div class="form-group">
                                <input type="text" id="category_adult<?=$category->id?>"
                                    name="hotel_category[<?=$category->id?>][adult_capacity]"
                                    value="<?=set_value('hotel_category[' . $category->id . '][adult_capacity]')?>"
                                    class="form-control roomType text-right" required <?=$disabled?>>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <input type="text" id="category_child<?=$category->id?>"
                                    name="hotel_category[<?=$category->id?>][child_capacity]"
                                    value="<?=set_value('hotel_category[' . $category->id . '][child_capacity]')?>"
                                    class="form-control roomType text-right" required <?=$disabled?>>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <input type="text" id="category_price<?=$category->id?>"
                                    name="hotel_category[<?=$category->id?>][price]"
                                    value="<?=set_value('hotel_category[' . $category->id . '][price]')?>"
                                    class="form-control roomType text-right" required <?=$disabled?> placeholder="for public">
                                </div>
                                <div class="form-group">
                                    <input type="text" id="category_shareholder_price<?=$category->id?>"
                                    name="hotel_category[<?=$category->id?>][shareholder_price]"
                                    value="<?=set_value('hotel_category[' . $category->id . '][shareholder_price]')?>"
                                    class="form-control roomType text-right" required <?=$disabled?> placeholder="for shareholder">
                                </div>
                                <div class="form-group">
                                    <input type="text" id="category__staff_price<?=$category->id?>"
                                    name="hotel_category[<?=$category->id?>][staff_price]"
                                    value="<?=set_value('hotel_category[' . $category->id . '][staff_price]')?>"
                                    class="form-control roomType text-right" required <?=$disabled?> placeholder="for staff">
                                </div>
                            </td>
                            
                        </tr>
                        <?php
                    }
                }
                else{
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
                if(count($amenities) > 0)
                {
                  foreach($amenities as $amenity)
                  {
                    $checked = "";
                    $disabled="disabled";
                    if(isset($_POST['amenity_description'][$amenity->id]))
                    {
                      $checked="checked";
                      $disabled="";
                    }
                  ?>
                        <tr>
                            <td><label><input type="checkbox" data-gcheck="#amenity<?=$amenity->id?>" <?=$checked?>/>
                                    <?=$amenity->amenity_name?></label></td>
                            <td><input type="text" id="amenity<?=$amenity->id?>"
                                    name="amenity_description[<?=$amenity->id?>]"
                                    value="<?=set_value('amenity_description[' . $amenity->id . ']')?>"
                                    class="form-control" <?=$disabled?>/></td>
                        </tr>
                        <?php
                  }
                }
                else{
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
            <div class="col-sm-12">
                <h4>Additional Tax and Charges</h4>
                <hr class="seperator" />
            </div>
            <div class="col-sm-12">
                <div class="checkbox">
                    <label><input type="checkbox" name="other_charges_applicable" value="1" id="other_charges_checkbox" /> Addition Tax and Charges applicable</label>
                </div>
            </div>
            <div class="col-sm-12" style="max-height:258px;overflow:auto">
                <table class="table table-bordered  table-condensed" id="other_charges_table">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Type</th>
                            <th>Value</th>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                        <tr>
                            <td>
                                <div class="form-group">
                                    <input type="text" list="other_charges_list" name="other_charges[0][name]" id="other_charges_0_name" class="form-control" required disabled>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <select name="other_charges[0][type]" id="other_charges_0_type" class="form-control" required disabled>
                                        <option value="">Select type</option>
                                        <option value="flat">Flat</option>
                                        <option value="percent">Percent</option>
                                    </select>
                                </div>
                            </td>
                            <td>
                                <div class="form-group">
                                    <input type="text" name="other_charges[0][value]" id="other_charges_0_value" class="form-control" required min="0" disabled>
                                </div>
                            </td>
                            <td width="15px" class="text-center">
                                <button type="button" class="btn btn-default add-row" disabled><i class="fa fa-plus"></i></button>
                            </td>
                        </tr>
                    </tbody>
                </table>
            </div>
            <div class="col-lg-12">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-info reset">Reset</button>
            </div>

        </div>
    </div>
</div>
<?= form_close() ?>
<table id="dummy_other_charges_table" class="hide">
    <tr>
        <td>
            <div class="form-group">
                <input type="text" list="other_charges_list" name="other_charges[#i#][name]" id="other_charges_#i#_name" class="form-control" required>
            </div>
        </td>
        <td>
            <div class="form-group">
                <select name="other_charges[#i#][type]" id="other_charges_#i#_type" class="skip form-control" required>
                    <option value="">Select type</option>
                    <option value="flat">Flat</option>
                    <option value="percent">Percent</option>
                </select>
            </div>
        </td>
        <td>
            <div class="form-group">
                <input type="text" name="other_charges[#i#][value]" id="other_charges_#i#_value" class="form-control" required min="0">
            </div>
        </td>
        <td width="15px" class="text-center">
            <button type="button" class="btn btn-default remove-row"><i class="fa fa-minus"></i></button>
        </td>
    </tr>
</table>
<datalist id="other_charges_list">
  <option value="Convenience Fee">
  <option value="Service Charge">
</datalist>
<!-- <link rel="stylesheet" href="//code.jquery.com/ui/1.12.1/themes/base/jquery-ui.css">
<script src="https://code.jquery.com/ui/1.12.1/jquery-ui.js"></script> -->
<script>
    var other_charges_count = 0;
$(document).ready(function() {

    $(".add-row").click(function(){
        var tr = $("#dummy_other_charges_table tbody").html();
        tr = tr.replace(/#i#/g,other_charges_count + 1);
        tr = $(tr);
        tr.find('select').select2();
        $("#other_charges_table tbody").append(tr);
        other_charges_count ++;
        $.each(tr.find('input[name], select[name]'),function(){
            $('#hotel-form').bootstrapValidator('addField', $(this))
        });
    });
    $('#other_charges_table').on('click','.remove-row',function(){
        var tr = $(this).closest('tr');
        $.each(tr.find('input[name], select[name]'),function(){
            $('#hotel-form').bootstrapValidator('removeField', $(this))
        });
        tr.remove();
    });

    $("#other_charges_checkbox").on('ifToggled',function(){
        $.each($("#other_charges_table").find('input[name], select[name]'), function(){
            $('#hotel-form').bootstrapValidator('updateStatus',$(this),'NOT_VALIDATED');
        });
        $("#other_charges_table").find('input,select,button').prop('disabled',!$(this).is(':checked'));
    });


    $('.time').datetimepicker({
        format: 'hh:ii' ,
        fontAwesome: true, 
        language: 'sma', 
        weekStart: 1, 
        todayBtn: 1, 
        autoclose: 1, 
        todayHighlight: 1, 
        startView: 1, 
        forceParse: 0
    });
    document.getElementById('pro-image').addEventListener('change', readImage, false);
    $(".preview-images-zone").sortable();

    $(document).on('click', '.image-cancel', function() {
        let no = $(this).data('no');
        $(".preview-image.preview-show-" + no).remove();
    });
    $(".enableRoomType").on("ifToggled", function() {
        var ele = $(this);
        ele.closest('tr').find('.roomType').prop('disabled', !ele.is(':checked')).focus();
    });


    var num = 1;

    function readImage() {
        if (window.File && window.FileList && window.FileReader) {
            var files = event.target.files; //FileList object
            var output = $(".preview-images-zone");

            for (let i = 0; i < files.length; i++) {
                var file = files[i];
                if (!file.type.match('image')) continue;

                var picReader = new FileReader();

                picReader.addEventListener('load', function(event) {
                    var picFile = event.target;
                    var html = '<div class="preview-image preview-show-' + num + '">' +
                        '<div><input type="checkbox" name="show_img[]" id="show-image" value="'+i+'"></div>'+
                        '<div class="image-cancel" data-no="' + num + '">x</div>' +
                        '<div class="image-zone"><img id="pro-img-' + num + '" src="' + picFile.result +
                        '"></div>';

                    output.append(html);
                    num = num + 1;
                });

                picReader.readAsDataURL(file);
            }
            // $("#pro-image").val('');
        } else {
            console.log('Browser not support');
        }
    }
    $(document).on('keyup','#booking_before_day',function() {
        if($(this).val()!=''){
            if(!$.isNumeric($(this).val())){
                $(this).val('');
                toastr.error('Please Enter only Numeric value !');

            }
        }
    });
    $(document).on('keyup','#contact',function(){
        if($(this).val()!=''){
            if(!$.isNumeric($(this).val())){
                $(this).val('');
                toastr.error('Please Enter only Numeric value !');
            }
        }
    });
    $(document).on('keyup','#pin_code',function(){
        if($(this).val()!=''){
            if(!$.isNumeric($(this).val())){
                $(this).val('');
                toastr.error('Please Enter only Numeric value !');
            }
        }
    });
});
$('#contact').blur(function(){
    if($(this).val()!=''){
        if($(this).val().length<10){
            $(this).val('');
            toastr.error('Please Enter minimum 10 digit Numeric value !');
        }
    }
});
</script>