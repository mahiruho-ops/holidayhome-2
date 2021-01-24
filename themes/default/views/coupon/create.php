<?php defined('BASEPATH') OR exit('No direct script access allowed');
echo form_open(AUTHOR_URL.'coupon/create', 'id="action-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fas fa-tags"></i>Create New Coupon</h2>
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
                        <input id="coupon_id" class="form-control" type="text" name="coupon_id" pattern="^[a-zA-Z0-9]{10}$" value="<?=set_value('coupon_id')?>" required>
                        <div class="input-group-btn">
                            <button type="button" id="generate_button" class="btn btn-primary">Generate</button>
                        </div>
                    </div>
                    
                </div>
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
            <!-- <div class="col-sm-12">
                <h4>Users or Groups</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-9">
                <div class="form-group">
                    <label>Coupon for</label>
                    <?php
                        $userGroupValue = set_value('userOrGroup','');
                        $userChecked = "";
                        $groupChecked = "";
                        if($userGroupValue == 'group' || $userGroupValue == '')
                        {
                            $groupChecked = "checked";
                        }
                        else
                        {
                            $userChecked = "checked";
                        }
                        
                    ?>
                    <label class="radio-inline"><input type="radio" name="userOrGroup" value="group" <?=$groupChecked?>> Groups</label>
                    <label class="radio-inline"><input type="radio" name="userOrGroup" value="user" <?=$userChecked?>> Users</label>
                </div>
            </div> -->
            <!-- <div class="col-sm-3">
                <div class="form-group">
                    <label for="visible_to_user">Visible To User</label>
                        <input type="checkbox" name="visible_to_user" id="visible_to_user" value="1" <?php //echo set_checkbox('visible_to_user', '1'); ?>>
                    <div class="checkbox">
                    </div>
                </div>
            </div> -->
            <div class="col-sm-12">
                <div class="table-responsive">
                    <table class="table table-bordered" id="groupTable">
                        <thead>
                            <tr>
                                <th>Group</th>
                                
                            </tr>
                        </thead>
                        <tbody>
                            <?php
                                if($allGroups && count($allGroups) >0)
                                {
                                    foreach ($allGroups as $key => $group) {
                                        $checked = "";
                                        $disabled="disabled";
                                        if(isset($_POST['groups'][$group->id]))
                                        {
                                            $checked="checked";
                                            $disabled="";
                                        }
                                    ?>
                                    <tr>
                                        <td>
                                            <label>
                                                <input type="checkbox" value="<?=$group->name?>" name="groups[<?=$group->id?>][name]"  <?=$checked?>/>
                                                <?=$group->description;?>
                                            </label>
                                        </td>
                                        
                                    </tr>
                                    <?php
                                    }
                                }
                            ?>
                            <tr>
                                <td>
                                    <label>
                                        <input type="checkbox" value="Shareholder" name="groups[-1][name]"  <?=isset($_POST['groups'][-1]) ? 'checked':''?>/>
                                        Shareholder
                                    </label>
                                </td>
                                
                            </tr>
                            <tr>
                                <td>
                                    <label>
                                        <input type="checkbox" value="Employee" name="groups[-2][name]"  <?=isset($_POST['groups'][-2]) ? 'checked':''?>/>
                                        Employee
                                    </label>
                                </td>
                                
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
           <!--  <div class="col-sm-12">
                <div class="form-group">
                    <label for="users">Users</label>
                    <?= form_multiselect("users[]",$users,set_value('users',''),'id="customer_id" class="form-control" placeholder="Select Users" required');?>
                   
                </div>
            </div> -->

            <div class="col-sm-3">
                <div class="form-group">
                    <label for="for_new_user">For New user only</label>
                    <div class="checkbox">
                        <input type="checkbox" name="for_new_user" id="for_new_user" value="1" <?php echo set_checkbox('for_new_user', '1'); ?>>
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="allowed_per_user">Allowed Per User</label>
                    <div class="input-group">
                        <span class="input-group-addon">
                            <input type="checkbox" name="allowed_per_user" class="allowed_per_user_check_box" value="0" <?=set_checkbox('allowed_per_user',0)?>> Unlimited
                        </span>
                        <input type="number" name="allowed_per_user" value="<?=set_value('allowed_per_user',1)?>" class="form-control text-right allowed_per_user_input" id="allowed_per_user" required <?=set_value('allowed_per_user',1) == 0 ? "disabled":""?> min="0">
                        
                    </div>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="repetition_day">Repetition Day</label>
                    <input type="number" name="repetition_day" id="repetition_day"class="form-control" value="<?=set_value('allowed_per_user')?>" min="1" <?=set_value('allowed_per_user',1) ==0 ? "disabled":""?>>
                </div>
            </div>
            
            <div class="col-sm-12">
                <h4>Discount Condition &amp; Amount</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="minimumBillingAmount">Minimum Bill Amount</label>
                    <?= form_input(array("name"=>"minimumBillingAmount","value"=>set_value('minimumBillingAmount',0),"class"=>"form-control text-right", "id"=>"minimumBillingAmount", "required"=>"required","type"=>"number","min"=>0))?>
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
                    <?= form_input(array("name"=>"discountValue","value"=>set_value('discountValue',0),"class"=>"form-control text-right", "id"=>"discountValue", "required"=>"required","type"=>"number","min"=>0))?>
                </div>
            </div>
            <div class="col-sm-3">
                <div class="form-group">
                    <label for="maximumDiscount">Maximum Discount</label>
                    <?= form_input(array("name"=>"maximumDiscount","value"=>set_value('maximumDiscount',0),"class"=>"form-control text-right", "id"=>"maximumDiscount", "required"=>"required","min"=>0,"type"=>"number"))?>
                </div>
            </div>
            
            
            
            
            <div class="col-sm-12">
                <h4>Terms And Condition</h4>
                <hr class="seperator">
            </div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="description">Description</label>
                    <!-- <textarea name="description" id="description" ><?=set_value('description')?></textarea> -->
                    <input type="text" name="description" id="description" class="form-control" value="<?=set_value('description')?>" >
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
        // toggleUserGroup("<?=$userGroupValue?>");
        // $("input[type=radio][name=userOrGroup]").on('ifChecked',function(){
        //     var active = $("input[type=radio][name=userOrGroup]:checked").val();
        //     toggleUserGroup(active);
        // });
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

    // $(function(){
    //     toggleUserGroup("<?=$userGroupValue?>");
    //     $("input[type=radio][name=userOrGroup]").on('ifChecked',function(){
    //         var active = $("input[type=radio][name=userOrGroup]:checked").val();
    //         toggleUserGroup(active);
    //     });
    // });
    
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
            $('#customer_id').prop('disabled',true).select2("enable",false);
        }
        else if(active =='user')
        {
            $('#customer_id').prop('disabled',false).select2("enable",true).focus();
            $("#groupTable input[type=checkbox]").iCheck('disable');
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
    // $('#discountValue').keyup(function(){
    //     var val=parseFloat(this.value);
    //     if($('#discountType').val()=='percentage' && val>100){
    //         toastr.error('The Value Must Not Exceed more than 100');
    //         $(this).focus();
    //         $(this).val('0');
    //     }
    // });
    $("#discountType").change(function(){
        var ele = $(this);
        if(ele.val() == 'percentage')
        {
            $("#discountValue").attr("max",100);
        }
        else
        {
            $("#discountValue").removeAttr("max");
        }
    });
    $('#for_new_user').on('ifChecked', function(event){
        $('#allowed_per_user').val('1');
        $('#allowed_per_user').attr('readonly',true);
        $('#repetition_day').prop('readonly',true).val(0);
        $("input[type=checkbox][name=allowed_per_user]").iCheck("disable");
    });
    
    $('#for_new_user').on('ifUnchecked', function(event){
        $('#allowed_per_user').attr('readonly',false);
        $('#repetition_day').prop('readonly',false);
        $("input[type=checkbox][name=allowed_per_user]").iCheck("enable");
    });

    $("input[type=checkbox][name=allowed_per_user]").on("ifToggled",function(){
        var ele = $(this);
        var targetEle = $("#repetition_day,#allowed_per_user");
        targetEle.prop('disabled',ele.is(':checked'));
        //$(targetEle[0]).focus();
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
        $(".allowed_per_user_check_box").iCheck('disable');
    }else{
        $('.allowed_per_user_check_box').iCheck('check');
        $(".allowed_per_user_input").val(0)
        $(".allowed_per_user_check_box").iCheck('enable');
    }
});
</script>
