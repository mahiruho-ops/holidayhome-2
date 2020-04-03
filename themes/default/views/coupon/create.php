<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'coupon/create', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Create New Coupon</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                
                <div class="row">
                    <div class="col-sm-12">
                        <h4>Coupon Validity</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-5">
                        <div class="form-group">
                            <label for="coupon_id">Coupopn Code</label>
                            <input id="coupon_id" class="form-control" type="text" name="coupon_id" pattern="^[a-zA-Z0-9]{10}$" value="<?=set_value('coupon_id')?>" required>
                            
                        </div>
                    </div>
                    <div class="col-sm-1">
                    <button type="button" id="generate_button" class="btn btn-primary" style="margin-top:30px;">Generate</button>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="effectiveDate">Effective Date</label>
                            <input type="text" name="effectiveDate" id="effectiveDate" class="form-control datetime required" value="<?=set_value('effectiveDate')?>" required autocomplete="off">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" name="expiryDate" id="expiryDate" class="form-control datetime" value="<?=set_value('expiryDate')?>" required autocomplete="off">
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>User Group</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="groups">Groups</label>
                            <?= form_dropdown("groups[]",$groups,"",'id="groups" class="form-control" placeholder="Select Groups" multiple ');?>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="departments">Departments</label>
                            <?= form_dropdown("departments[]",$departments,"",'id="departments" class="form-control" placeholder="Select Departments" multiple disabled');?>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="users">Users</label>
                            <?= form_dropdown("users[]",$users,"",'id="users" class="form-control" placeholder="Select Users" multiple');?>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Discount Condition &amp; Amount</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="minimumBillingAmount">Minimum Bill Amount</label>
                            <?= form_input("minimumBillingAmount",set_value('minimumBillingAmount'),'class="form-control text-right" id="minimumBillingAmount" required')?>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountType">Discount Type</label>
                            <?= form_dropdown("discountType",array("percentage"=>"Percentage","flat"=>"Flat Amount"),"percentage",'class="form-control" id="discountType" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountValue">Percentage or Amount</label>
                            <?= form_input("discountValue",set_value('discountValue')?set_value('discountValue'):'0','class="form-control text-right" id="discountValue" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="maximumDiscount">Maximum Discount</label>
                            <?= form_input("maximumDiscount",set_value('maximumDiscount')?set_value('maximumDiscount'):'0','class="form-control text-right" id="maximumDiscount" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="allowed_per_user">Allowed Per User</label>
                            <?= form_input("allowed_per_user",set_value('allowed_per_user'),'class="form-control text-right" id="allowed_per_user"')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="visible_to_user">Visible To User</label>
                            <input type="checkbox" name="visible_to_user" id="visible_to_user" value="1" <?=$this->input->post('visible_to_user')==1?'checked':''?>>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="for_new_user">For New user</label>
                            <input type="checkbox" name="for_new_user" id="for_new_user" value="1" <?=$this->input->post('for_new_user')==1?'checked':''?>>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="repetition_day">Repetition Day</label>
                            <input type="text" name="repetition_day" id="repetition_day"class="form-control" placeholder="please Enter Repetition Day" >
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Terms And Condition</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" ><?=set_value('description')?></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Sumbit</button>
                  <button type="reset" class="btn btn-info reset">Reset</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script>
    $(document).ready(function(){
        $('.datetime').datetimepicker({
            startDate: new Date(),
            format: site.dateFormats.js_ldate, 
            fontAwesome: true, 
            language: 'sma', 
            weekStart: 1, 
            todayBtn: 1, 
            autoclose: 1, 
            todayHighlight: 1, 
            startView: 2, 
            forceParse: 0
        });
    });
    function makeid(length) {
        var result           = '';
        var characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
        var charactersLength = characters.length;
        for ( var i = 0; i < length; i++ ) {
            result += characters.charAt(Math.floor(Math.random() * charactersLength));
        }
        return result;
    }
    $('#generate_button').click(function(){
        var generate_id = makeid(10);
        $('#coupon_id').val(generate_id);
        $('form[data-toggle="validator"]').bootstrapValidator('revalidateField', "coupon_id");
    });

    $('#groups').change(function(){
        var val=$(this).val();
        if(val==null){
            $('#departments').select2('val','');
            $('#departments').attr('disabled',true);
            $("#users").select2("val",'');
            $("#users").attr('disabled',false);
        }
        if(val.indexOf('3')!= -1){
            $('#departments').removeAttr('disabled');
            $("#users").select2("val",'');
            $("#users").attr('disabled',true);
        }else{
            $('#departments').select2('val','');
            $('#departments').attr('disabled',true);
            $("#users").select2("val",'');
            $("#users").attr('disabled',true);
        }
    });
    $("#users").change(function(){
        var val = $(this).val();
        if(val==null){
            $("#groups").select2('val','');
            $("#groups").attr('disabled',false);
        }else{
            $("#groups").select2('val','');
            $("#groups").attr('disabled',true);
        }
    });
    $('#discountType').change(function(){
        if($(this).val()=='flat'){
            $('#maximumDiscount').val('0');
            $('#maximumDiscount').attr('readonly',true);
        }else{
            $('#maximumDiscount').removeAttr('readonly');
            $('#discountValue').keyup();
        }
    });
    $('#discountValue').keyup(function(){
        var val=parseFloat(this.value);
        if($('#discountType').val()=='percentage' && val>100){
            toastr.error('The Value Must Not Exceed more than 100');
            $(this).focus();
            $(this).val('0');
        }
    });
    $('#for_new_user').on('ifChecked', function(event){
        $('#allowed_per_user').val('1');
        $('#allowed_per_user').attr('readonly',true);
    });
    $('#for_new_user').on('ifUnchecked', function(event){
        $('#allowed_per_user').attr('readonly',false);
    });
    $("#minimumBillingAmount").keyup(function(){
        if(!$.isNumeric($(this).val())){
            $(this).val("");
            alert("Please Enter Numeric Value !");
        }
    });
function process(date){
    var month_array = ["Jan","Feb","Mar","Apr","May","Jun","Jul","Aug","Sep","Oct","Nov","Dec"]
    var date = date;
    var dateTime = date.split(" ");
    var day = dateTime[1];
    var month = jQuery.inArray( dateTime[2].replace(/,/g , ''), month_array )+1;
    var year = dateTime[3];
    var time = dateTime[4].split(":");
    //(year, month, day, hours, minutes, seconds, milliseconds)
    //subtract 1 from month because Jan is 0 and Dec is 11
    return new Date(year, (month-1), day, time[0], time[1], 0, 0);
}
$("#expiryDate").change(function(){
    var from_date = $("#effectiveDate").val();
    var to_date =  $(this).val();
    if(from_date!=''){
        if(process(from_date)>process(to_date)){
            toastr.error("Expiry Date can't before Effective Date !");
            $(this).val('');
        }
    }else{
        toastr.error("Please Select Offer Start Date !");
        $(this).val('');
        $("#effectiveDate").focus();
    }
});  
$(document).on('keyup',"#repetition_day",function() {
    var val = $(this).val();
    if(!$.isNumeric(val)){
        $(this).val('');
        toastr.error('Please enter only number value');
    }
});
</script>
