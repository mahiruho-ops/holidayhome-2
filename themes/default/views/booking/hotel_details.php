<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    // echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');

    // echo "<pre>";
    // print_r($hotel_content['hotel_detail']->id);
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Hotel Details</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-sm-12">
                <div class="gray_box">
                    <div class="row">
                        <div class="col-sm-6">
                            <h3 class="hotel_name"><?=$hotel_content['hotel_detail']->hotel_name;?></h3>
                            <p class="addrs">Please use the table below to navigate or filter the results. You can download the table as excel and pdf.</p>
                            <h4 class="total_room">Total Room : 6</h4>
                        </div>
                        <div class="col-sm-6">
                            <?php
                                if (count($hotel_content['hotel_images']) <= 1) {
                                    foreach($hotel_content['hotel_images'] as $key => $value){
                                        ?>
                                            <img src="<?=base_url('assets/uploads/hotel_image/').$value->image;?>" alt="Los Angeles" style="width:100%; height:200px;">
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
                                                foreach($hotel_content['hotel_images'] as $key => $value){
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
            <div class="col-md-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Amenities</h3>
                        <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span>
                    </div>
                    <div class="panel-body amenities">
                        <div class="row">
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span><i class="fas fa-hotel"></i> Swiming :</span>
                                    (Please use the table below )
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span><i class="fas fa-hotel"></i> Car Parking :</span>
                                    (Please use the table below )
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span><i class="fas fa-hotel"></i> Table Tanis :</span>
                                    (Please use the table below to )
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Room type</h3>
                        <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span>
                    </div>
                    <div class="panel-body amenities">
                        <div class="row">
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span class="pull-left">AC Room :</span>
                                    <span class="pull-right">₹ 1242/-</span>
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span class="pull-left">Non-AC Room :</span>
                                    <span class="pull-right">₹ 1752/-</span>
                                </p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Facilityes</h3>
                        <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span>
                    </div>
                    <div class="panel-body amenities">
                        <div class="row">
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span class="pull-left">AC Room :</span>
                                </p>
                            </div>
                            <div class="col-sm-6">
                                <p class="amenitie_item">
                                    <span class="pull-left">Non-AC Room :</span>
                                </p>
                            </div>
                        </div>
                    </div>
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

$(document).on('click', '.panel-heading span.clickable', function(e){
    var $this = $(this);
	if(!$this.hasClass('panel-collapsed')) {
		$this.parents('.panel').find('.panel-body').slideUp();
		$this.addClass('panel-collapsed');
		$this.find('i').removeClass('fas fa-chevron-up').addClass('fas fa-chevron-down');
	} else {
		$this.parents('.panel').find('.panel-body').slideDown();
		$this.removeClass('panel-collapsed');
		$this.find('i').removeClass('fas fa-chevron-down').addClass('fas fa-chevron-up');
	}
});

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