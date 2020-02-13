<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    // echo form_open(AUTHOR_URL.'offer-condition/add', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Hotel Details</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md-12">
                <div class="panel panel-primary">
                    <div class="panel-heading">
                        <h3 class="panel-title">Panel 1</h3>
                        <span class="pull-right clickable"><i class="fas fa-chevron-up"></i></span>
                    </div>
                    <div class="panel-body">Panel content</div>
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