<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    // echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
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
                        <div class="form-group">
                            <label for="from">CheckIn Date</label>
                            <input type="text" name="from" id="from" class="form-control date" autocomplete="off"  placeholder="Please select room check in date">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="to">CheckOut Date</label>
                            <input type="text" name="to" id="to" class="form-control date" autocomplete="off" placeholder="Please select room check out date">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="state">State</label>
                            <select name="state" id="state" class="form-control">
                                <option value="">Select State</option>
                                <?php
                                    foreach ($state as $key => $value) {
                                        echo '<option value="'.$value->StCode.'">'.$value->StateName.'</option>';
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <div class="form-group">
                            <label for="city">City</label>
                            <select name="city" id="city" class="form-control">
                                <option value="">Select City</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="room">Room</label>
                            <input type="text" name="room" id="room" class="form-control" placeholder="Enter No of Room You need !">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="adult">Adult</label>
                            <input type="text" name="adult" id="adult" class="form-control" placeholder="Enter No of Adult !">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="child">Child</label>
                            <input type="text" name="child" id="child" class="form-control" placeholder="Enter No of Child !">
                        </div>
                    </div>
                </div>
                <div class="row">
                    <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading text-center">
                                <p>Hotel List</p>
                            </div>
                            <div class="panel-body" id="row">
                            </div>
                        </div>
                    </div>
                    <!-- <div class="col-sm-12">
                        <div class="panel panel-default">
                            <div class="panel-heading">
                                <p>this is rahul</p>
                            </div>
                            <div class="panel-body">
                                <div class="row">
                                    <div class="col-sm-3">
                                        <img width="100%" src="http://localhost/HolidayHome/assets/uploads/hotel_image/9903520200206140434.jpeg">
                                    </div>
                                    <div class="col-sm-7">
                                        <div class="hotel_details">
                                            <h3 class="hotel_name">Hotel name</h3>
                                            <p class="hotel_desc"><b>Hotel Description : </b> Please fill in the information below. The field labels marked with are required input fields.</p>
                                            <ul class="facilities">
                                                <li>Swiming</li>
                                                <li>Car Parking</li>
                                                <li>Table Tanis</li>
                                            </ul>
                                            <h3 class="hotel_price"><b>₹ 1200 &nbsp;</b> <strike>₹ 12000</strike></h3>
                                        </div>
                                    </div>
                                    <div class="col-sm-2 text-center">
                                        <button class="btn btn-primary">Booked</button>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div> -->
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
<script type="text/javascript">
$(document).ready(function(){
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
    var room = $("#room").val();
    var adult = $("#adult").val();
    var child = $("#child").val();
    if(state!='' && city!=''){
        $.ajax({
            url : '<?=base_url("Ajax/search_hotel")?>',
            type : 'POST',
            data : {state:state,city:city,CheckIn:CheckIn,CheckOut:CheckOut,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success: function(res){
                $("#row").html(res);
            },
            error:function(dt){
                console.log(dt);
            }

        });
    }else{
        alert("Please Selce State and City");
    }

});
</script>