<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open('', 'id="action-form" data-toggle = "validator"');
$c_group=array();
$c_dept=array();
$c_user=array();
foreach($coupon_group as $value){
    array_push($c_group,$value->group_id);
}
foreach($coupon_dept as $value){
    array_push($c_dept,$value->dept_id);
}
foreach($coupon_user as $value){
    array_push($c_user,$value->user_id);
}

echo form_hidden('old_coupon_code', $coupon_dtl->couponCode);

?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Update Coupon</h2>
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
                            <input id="coupon_id" class="form-control" type="text" name="coupon_id" pattern="^[a-zA-Z0-9]{10}$" value="<?=set_value('coupon_id')?set_value('coupon_id'):$coupon_dtl->couponCode?>" required>
                            
                        </div>
                    </div>
                    <div class="col-sm-1">
                    <button type="button" id="generate_button" class="btn btn-primary" style="margin-top:30px;">Generate</button>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="effectiveDate">Effective Date</label>
                            <input type="text" name="effectiveDate" id="effectiveDate" class="form-control datetime required" value="<?=set_value('effectiveDate')?set_value('effectiveDate'):$this->sma->hrld($coupon_dtl->effectiveDate)?>" required>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="expiryDate">Expiry Date</label>
                            <input type="text" name="expiryDate" id="expiryDate" class="form-control datetime" value="<?=set_value('expiryDate')?set_value('expiryDate'):$this->sma->hrld($coupon_dtl->expiryDate)?>" required>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>User Group</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="groups">Groups</label>
                            <?= form_dropdown("groups[]",$groups,$c_group,'id="groups" class="form-control" placeholder="Select Groups" multiple ');?>

                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="departments">Departments</label>
                            <?= form_dropdown("departments[]",$departments,$c_dept,'id="departments" class="form-control" placeholder="Select Departments" multiple disabled');?>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label for="users">Users</label>
                            <?= form_dropdown("users[]",$users,$c_user,'id="users" class="form-control" placeholder="Select Users" multiple');?>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Discount Condition &amp; Amount</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="minimumBillingAmount">Minimum Bill Amount</label>
                            <?= form_input("minimumBillingAmount",set_value('minimumBillingAmount')?set_value('minimumBillingAmount'):$coupon_dtl->minimumBillingAmount,'class="form-control text-right" id="minimumBillingAmount" required')?>
                        </div>
                    </div>
                    
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountType">Discount Type</label>
                            <?= form_dropdown("discountType",array("percentage"=>"Percentage","flat"=>"Flat Amount"),$coupon_dtl->discountType,'class="form-control" id="discountType" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="discountValue">Percentage or Amount</label>
                            <?= form_input("discountValue",set_value('discountValue')?set_value('discountValue'):$coupon_dtl->discountValue,'class="form-control text-right" id="discountValue" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="maximumDiscount">Maximum Discount</label>
                            <?= form_input("maximumDiscount",set_value('maximumDiscount')?set_value('maximumDiscount'):$coupon_dtl->maximumDiscount,'class="form-control text-right" id="maximumDiscount" required')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="allowed_per_user">Allowed Per User</label>
                            <?= form_input("allowed_per_user",set_value('allowed_per_user')?set_value('allowed_per_user'):$coupon_dtl->allowedPerUser,'class="form-control text-right" id="allowed_per_user"')?>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="visible_to_user">Visible To User</label>
                            <input type="checkbox" name="visible_to_user" id="visible_to_user" value="1" <?=$this->input->post('visible_to_user')==1?'checked':($coupon_dtl->visibleToUser=='1'?'checked':'')?>>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="for_new_user">For New user</label>
                            <input type="checkbox" name="for_new_user" id="for_new_user" value="1" <?=$this->input->post('for_new_user')==1?'checked':($coupon_dtl->forNewUser=='1'?'checked':'')?>>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label for="repetition_day">Repetition Day</label>
                            <!-- <input type="text" name="repetition_day" id="repetition_day"class="form-control" placeholder="please Enter Repetition Day" > -->
                            <?= form_input("repetition_day",set_value('repetition_day')?set_value('repetition_day'):$coupon_dtl->repetition_day,'class="form-control text-right" id="repetition_day"')?>
                        </div>
                    </div>
                    <div class="col-sm-12">
                        <h4>Terms And Condition</h4>
                        <hr class="seperator">
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="description">Description</label>
                            <textarea name="description" id="description" ><?=set_value('description')?set_value('description'):$coupon_dtl->description?></textarea>
                        </div>
                    </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">Sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script>
    // alert();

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
        // alert(generate_id);
        $('#coupon_id').val(generate_id);
        $('form[data-toggle="validator"]').bootstrapValidator('revalidateField', "coupon_id");
    });

    $('#groups').change(function(){
        // alert($(this).val());
        var val=$(this).val();
        if(val==null){
            $('#departments').select2('val','');
            $('#departments').attr('disabled',true);
            $("#users").select2("val",'');
            $("#users").attr('disabled',false);
        }
        if(val.indexOf('3')!= -1){
            // alert('hi');
            $('#departments').removeAttr('disabled');
            $("#users").select2("val",'');
            $("#users").attr('disabled',true);
        }
        else{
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
        }
        else{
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
    $(document).ready(function(){
        var val=$('#groups').val();
        if(val==null){
            $('#departments').select2('val','');
            $('#departments').attr('disabled',true);
            $("#users").select2("val",'');
            $("#users").attr('disabled',false);
        }else{
            if(val.indexOf('3')!= -1){
                $('#departments').removeAttr('disabled');
                $("#users").select2("val",'');
            $("#users").attr('disabled',true);
            }
            else{
                $('#departments').select2('val','');
                $('#departments').attr('disabled',true);
                $("#users").select2("val",'');
                $("#users").attr('disabled',true);
            }
        }
        $('#discountType').change();
        if($('#for_new_user').val()=='1'){
            $('#allowed_per_user').attr('readonly',true);
        }
        var val = $("#users").val();
        if(val==null){
            $("#groups").select2('val','');
            $("#groups").attr('disabled',false);
        }else{
            $("#groups").select2('val','');
            $("#groups").attr('disabled',true);
        }
    });
    $('#for_new_user').on('ifChecked', function(event){
        // $(".hide").toggle();
        // alert('ck');
        $('#allowed_per_user').val('1');
        $('#allowed_per_user').attr('readonly',true);
    });
    $('#for_new_user').on('ifUnchecked', function(event){
        // $(".hide").toggle();
        // alert();
        $('#allowed_per_user').attr('readonly',false);

    });
$(document).on('keyup',"#repetition_day",function() {
    var val = $(this).val();
    if(!$.isNumeric(val)){
        $(this).val('');
        toastr.error('Please enter only number value');
    }
});
</script>
