<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open('', 'id="action-form" data-toggle = "validator"');
echo form_hidden('old_coupon_code', $coupon_dtl->couponCode);
echo form_hidden('id', $id);

?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Update Coupon</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
            <div class="col-sm-12">
                <h4>Coupon Validity</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-6">
                <div class="form-group">
                    <label for="coupon_id">Coupopn Code</label>
                    <div class="input-group">
                        <input id="coupon_id" class="form-control" type="text" name="coupon_id" pattern="^[a-zA-Z0-9]{10}$" value="<?=set_value('coupon_id')?set_value('coupon_id'):$coupon_dtl->couponCode?>" required readonly>
                    </div>
                    
                </div>
            </div>
            
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="effectiveDate">Effective Date</label>
                    <input type="text" name="effectiveDate" id="effectiveDate" class="form-control datetime required" value="<?=set_value('effectiveDate')?set_value('effectiveDate'):$this->sma->hrld($coupon_dtl->effectiveDate)?>" required autocomplete="off">
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="expiryDate">Expiry Date</label>
                    <input type="text" name="expiryDate" id="expiryDate" class="form-control datetime" value="<?=set_value('expiryDate')?set_value('expiryDate'):$this->sma->hrld($coupon_dtl->expiryDate)?>" required autocomplete="off">
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Users or Groups</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-9">
                <div class="form-group">
                    <label>Coupon for</label>
                    <?php
                        $userGroupValue = $coupon_group;
                        $userChecked = "";
                        $groupChecked = "";
                        if(count($coupon_user)>0){
                            $userChecked = "checked";
                        }
                        if(count($coupon_group)>0){
                            $groupChecked = "checked";
                        }
                        
                    ?>
                    <label class="radio-inline"><input type="radio" name="userOrGroup" value="group" <?=$groupChecked?>> Groups</label>
                    <label class="radio-inline"><input type="radio" name="userOrGroup" value="user" <?=$userChecked?>> Users</label>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="visible_to_user">Visible To User</label>
                        <input type="checkbox" name="visible_to_user" id="visible_to_user" value="1" <?php echo $this->input->post('visible_to_user')==1?'checked':($coupon_dtl->visibleToUser=='1'?'checked':''); ?>>
                    <div class="checkbox">
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="groupTable">
                        <thead>
                            <tr>
                                <th>Group</th>
                                <th>Department</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($allGroups && count($allGroups) >0)
                                {
                                    $dp = '';
                                    foreach ($allGroups as $key => $group) {
                                        $checked = "";
                                        $disabled="disabled";
                                        foreach ($coupon_group_dept as $coupon_group_dept_key => $coupon_group_dept_value) {
                                            if($coupon_group_dept_value->group_id==$group->id){
                                                $gp_id = $coupon_group_dept_value->group_id;
                                                $checked="checked";
                                                $disabled="";
                                                $group_dept = array_column($coupon_group_dept_value->dept, 'dept_id');
                                                $dp = $group_dept;
                                            }
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <label>
                                                <input type="checkbox" data-gcheck="#department_<?=$group->id?>" value="<?=$group->name?>" name="groups[<?=$group->id?>][name]" class="group_department_check_box" <?=$checked?>/>
                                                <?=$group->description;?>
                                            </label>
                                        </td>
                                        <td>
                                            <?php
                                                if($group->department)
                                                {
                                                    echo form_multiselect('groups['.$group->id.'][departments][]',$departments,set_value('groups['.$group->id.'][departments]',($gp_id==$group->id?$dp:'')),'id="department_'.$group->id.'" class="form-control group_department" placeholder="Select Departments" ' . $disabled);
                                                }
                                                else
                                                {
                                                ?>
                                                    <input type="hidden" name="groups[<?=$group->id?>][departments][]" value="0" id="department_<?=$group->id?>"  <?=$disabled?> />
                                                    NA
                                                <?php
                                                }
                                            ?>
                                        </td>
                                    </tr>
                                    <?php
                                    }
                                }
                            ?>
                        </tbody>
                    </table>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="users">Users</label>
                    <?php
                        $c_user=array();
                        foreach($coupon_user as $value){
                            array_push($c_user,$value->user_id);
                        }
                    ?>
                    <?= form_multiselect("users[]",$users,set_value('users',$c_user),'id="users" class="form-control" placeholder="Select Users" required');?>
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
                    <label for="for_new_user">For New user</label>
                    <div class="checkbox">
                        <input type="checkbox" name="for_new_user" id="for_new_user" value="1" <?=$this->input->post('for_new_user')==1?'checked':($coupon_dtl->forNewUser=='1'?'checked':'')?>>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="allowed_per_user">Allowed Per User</label>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <input type="checkbox" name="allowed_per_user" class="allowed_per_user_check_box" value="0" <?=set_checkbox('allowed_per_user',0)?> <?=$coupon_dtl->allowedPerUser==0?"checked":""?>> Unlimited
                        </span>
                        <input type="number" name="allowed_per_user" value="<?=set_value('allowed_per_user',($coupon_dtl->allowedPerUser==0?'1':$coupon_dtl->allowedPerUser))?>" class="form-control text-right allowed_per_user_input" id="allowed_per_user" required <?=set_value('allowed_per_user',1) == 0 ? "disabled":""?> min="0">
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="repetition_day">Repetition Day</label>
                    <input type="text" name="repetition_day" id="repetition_day"class="form-control" placeholder="Please Enter Repetition Day" value="<?=set_value('repetition_day')?set_value('repetition_day'):$coupon_dtl->repetition_day?>" >
                </div>
            </div>
            <div class="col-sm-12">
                <h4>Terms And Condition</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="description">Description</label>
                    <!-- <textarea name="description" id="description" ><?//=set_value('description')?set_value('description'):$coupon_dtl->description?></textarea> -->
                    <input type="text" name="description" id="description" value="<?=set_value('description')?set_value('description'):$coupon_dtl->description?>" >
                </div>
            </div>
            <div class="col-lg-12">
              <button type="submit" class="btn btn-primary">Submit</button>
              <button type="reset" class="btn btn-info reset">Reset</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script>
$(window).load(function() {
    if($('input[type=checkbox][name=allowed_per_user]').is(':checked')){
        $(".allowed_per_user_input").attr('disabled',true);
        $("#repetition_day").attr('disabled',true);
    }
});
    $(document).ready(function(){
        var active = $("input[type=radio][name=userOrGroup]:checked").val();
        toggleUserGroup(active);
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

    $(function(){
        toggleUserGroup("<?=$userGroupValue?>");
        $("input[type=radio][name=userOrGroup]").on('ifChecked',function(){
            var active = $("input[type=radio][name=userOrGroup]:checked").val();
            toggleUserGroup(active);
        });
    });
    
    function toggleUserGroup(active)
    {
        if(active=='group' || active == '')
        {
            $("#groupTable input[type=checkbox]").iCheck('enable');
            $("#groupTable input[type=checkbox]").each(function(){
                var ele = $(this);
                var targetEle = $(ele.data('gcheck'));
                targetEle.prop('disabled',!ele.is(':checked'));
                $(targetEle[0]).focus();
            });
            $('#users').prop('disabled',true);
            $("#users").select2('val','');
        }
        else if(active =='user')
        {
            $('#users').prop('disabled',false).focus();
            $("#groupTable input[type=checkbox]").iCheck('disable');
            $(".group_department").select2("val",'');
            $(".group_department_check_box").iCheck('uncheck');
            $("#groupTable input[type=hidden], #groupTable select").prop('disabled',true);
        }
    }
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
        $('#repetition_day').prop('readonly',true).val(0);
    });
    $('#for_new_user').on('ifUnchecked', function(event){
        $('#allowed_per_user').attr('readonly',false);
        $('#repetition_day').prop('readonly',false);
    });
    $("input[type=checkbox][name=allowed_per_user]").on("ifToggled",function(){
        var ele = $(this);
        var targetEle = $("#repetition_day,.allowed_per_user_input");
        targetEle.prop('disabled',ele.is(':checked'));
        $(".allowed_per_user_input").val('');
        $("#repetition_day").val('');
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
$(".allowed_per_user_input").change(function(){
    if($(".allowed_per_user_input").val()>0){
        $('.allowed_per_user_check_box').iCheck('val',0);
        $(".allowed_per_user_check_box").iCheck('disable');
    }else{
        $('.allowed_per_user_check_box').iCheck('check');
        $(".allowed_per_user_input").val(0)
        $(".allowed_per_user_check_box").iCheck('enable');
    }
});
</script>
