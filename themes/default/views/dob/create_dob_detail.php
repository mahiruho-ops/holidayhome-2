<?php defined('BASEPATH') OR exit('No direct script access allowed');
// echo "<pre>";
// print_r($getregistration);
// die();
?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-bed"></i><?= lang('Register Of Births'); ?></h2>
                
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        <?php echo lang('enter_info'); ?>
                    </p>
                    <?php
                    $attrib = array('data-toggle' => 'validator', 'role' => 'form');
                    echo form_open("add-dob", $attrib);
                    ?>
                        <div class="row">
                            <div class="col-sm-12">
                                <div class="main_sourse">
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Register No</label>
                                            <input type="text" name="register_no" id="register_no_0" class="form-control" placeholder="Enter Register No" value="<?=set_value('register_no')?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Page No</label>
                                            <input type="text" name="page_no" id="page_no_0" class="form-control" placeholder="Enter page no" value="<?=set_value('page_no')?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Thana Name</label>
                                            <input type="text" name="thana" id="thana_0" class="form-control" placeholder="Enter page no" value="<?=set_value('thana')?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Year</label>
                                            <input type="number" name="year" id="year_0" class="form-control" placeholder="YYYY" value="<?=set_value('year')?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>District</label>
                                            <input type="text" name="district" id="district_0" class="form-control" placeholder="Enter district name" value="<?=set_value('district')?>" required>
                                        </div>
                                    </div>
                                    <div class="col-sm-3">
                                        <div class="form-group">
                                            <label>Location Code</label>
                                            <input type="text" name="location" id="location_0" class="form-control" placeholder="Enter location code" value="<?=set_value('location')?>" required>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            <div class="col-sm-12">
                                <div class="panel-group">
                                    <div class="panel panel-default">
                                        <div class="panel-heading col-sm-12">
                                                <h2 class="panel_header">Date of Birth Insert </h2>
                                        </div>
                                        
                                        <div class="panel-body"><!-- id="demo" class="collapse"  -->
                                            <div class="row">
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Reg. Sl. No</label>
                                                        <input type="text" name="reg_sl_no[]" id="reg_sl_no_0" class="form-control" placeholder="Enter register no" value="<?=set_value('reg_sl_no')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Date Of Registration</label>
                                                        <input type="text" name="dt_of_register[]" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_register')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Date Of Birth</label>
                                                        <input type="text" name="dt_of_birth[]" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_birth')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Sex </label>
                                                        <select name="sex[]" class="form-control" id="sex" >
                                                            <option>--Select Gender--</option>
                                                            <option value="male">Male</option>
                                                            <option value="female">Female</option>
                                                            <option value="other">Other</option>
                                                        </select>
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Name of Child </label>
                                                        <input type="text" name="child_name[]" class="form-control" value="<?=set_value('child_name')?>" placeholder="Enter child name">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Place Of Birth</label>
                                                        <input type="text" name="birth_place[]" class="form-control" value="<?=set_value('birth_place')?>" placeholder="Enter birth place">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Permanent address of parents</label>
                                                        <input type="text" name="addrs[]" placeholder="Enter parmanent address" class="form-control" value="<?=set_value('addrs')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Father's name</label>
                                                        <input type="text" name="father_name[]" placeholder="Enter father name" class="form-control" value="<?=set_value('father_name')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Father's Literacy</label>
                                                        <input type="text" name="father_literacy[]" placeholder="Enter father literacy" class="form-control" value="<?=set_value('father_literacy')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Father's Occupation</label>
                                                        <input type="text" name="father_occupation[]" placeholder="enter father occupation" class="form-control" value="<?=set_value('father_occupation')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Father's Nationality</label>
                                                        <input type="text" name="father_nationality[]" placeholder="Enter father cast" class="form-control" value="<?=set_value('father_nationality')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Father's Religion</label>
                                                        <input type="text" name="father_religion[]" placeholder="Enter father cast" class="form-control" value="<?=set_value('father_religion')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Mother's name</label>
                                                        <input type="text" name="mother_name[]" placeholder=" Enter mother name" class="form-control" value="<?=set_value('mother_name')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Mother's Literacy</label>
                                                        <input type="text" name="mother_literacy[]" placeholder="Enter mother literacy" class="form-control" value="<?=set_value('mother_literacy')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Mother's Occupation</label>
                                                        <input type="text" name="mother_occupation[]" placeholder="Enter mother occupation" class="form-control" value="<?=set_value('mother_occupation')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Mother's Nationality</label>
                                                        <input type="text" name="mother_nationality[]" placeholder="Enter Mother Nationality" class="form-control" value="<?=set_value('mother_nationality')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Mother's Religion</label>
                                                        <input type="text" name="mother_religion[]" placeholder="Enter Mother Religion" class="form-control" value="<?=set_value('mother_religion')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Age of mother in completed year at confinement</label>
                                                        <input type="text" name="mother_complt_age[]" class="form-control"  placeholder="No of age" value="<?=set_value('mother_complt_age')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Order of Birth </label>
                                                        <input type="number" name="ordr_of_birth[]" placeholder="No of Order" class="form-control" value="<?=set_value('ordr_of_birth')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Type of attention at delivery </label>
                                                        <input type="text" name="atten_of_delivery[]" placeholder="Enter attention of delivery" class="form-control" value="<?=set_value('atten_of_delivery')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-3">
                                                    <div class="form-group">
                                                        <label>Informant's name & address</label>
                                                        <input type="text" name="informant_cont[]" placeholder="Enter Informant name & access" class="form-control" value="<?=set_value('informant_cont')?>">
                                                    </div>
                                                </div>
                                                <div class="col-sm-6">
                                                    <div class="form-group">
                                                        <label>Remarks</label>
                                                        <input type="text" name="remarks[]" class="form-control"  placeholder="Enter your reamarks" value="<?=set_value('remarks')?>">
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                        <div class="append_panel">
                        </div>
                        <div class="clearfix"></div>
                        <div class="row">
                            <div class="col-sm-7 col-xs-7">
                                <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
                                <!-- <button type="button" class="btn btn-danger">Reset</button> -->
                            </div>
                            <div class="col-sm-5 col-xs-5 text-right">
                                <button type="button" class="btn btn-primary" id="add_scheme" onclick="addmore(this.id)">Add More <i class="fa fa-plus-square-o"></i></button>
                            </div>
                        </div>
                        <?php echo form_close(); ?>
                </div>
            </div>
        </div>
    </div>
<style type="text/css">
    .imageThumb {
        max-height: 90px;
        min-height: 90px;
        border: 2px solid;
        padding: 1px;
        width: 100px;
        cursor: pointer;
    }
    
    .small_select {
        width: 10% !important;
    }
    
    .pip {
        display: inline-block;
        margin: 10px 10px 0 0;
    }
</style>
    <script type="text/javascript">
        var ref = 0;
var count = 1;
var prev_value = '';
$('#other_panel').hide();
$('#other_panel2').hide();
$('#select_type').change(function() {
    if (ref <= 1 && count <= 1) {
        prev_value = $(this).val();
    }
    ref++;
    if (ref > 1 && count > 1) 
    {
        var r = confirm("Are you change this option? If you change this option then data will be lost !");
        if (r == true) 
        {
            location.reload(true);
        } 
        else 
        {
            $('#select_type').select2('val', prev_value);
        }
    }
    var select_value = $(this).val();
    var panel_header = $('.panel_header').html(select_value + " " + "Scheme");
    var main_name = $('.scheme_name').val(select_value);
    $('.purpose').val(select_value);
    if (this.value === "other") 
    {
        $('#other_panel').hide();
        $('#other_panel2').show();
        $('#bank_name').val('');
        $('#branch_name').val('');
        $('#account_no').val('');
        $('#name_parliament_main').hide();
    } 
    else 
    {
        $('#other_panel').show();
        $('#other_panel2').hide();
        $('#name_parliament_main').show();
        // if (Type == 2 && (PageCount == 0 || PageCount == '')){
        // };
        if (this.value=='MPRS' || this.value=='MPLAD') {
            $('.name_parliament').text('Parliament');
        }
        // if (this.value=='MPLAD') {
        //     $('.name_parliament').text('hi');
        // }
        if (this.value=='BEUP') {
            $('.name_parliament').text('Assembly');
        }
        // else{
        //     $('.name_parliament').hide();
        // }
        
        // if (this.value=='MPRS') {
        //     $('.name_parliament').text('hi');
        // }
        
        var scheme_id=(this.value=='MPRS'?'1':(this.value=='MPLAD'?'2':'3'));
        $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_scheme_dtl')?>',
            data : {scheme_id:scheme_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType : 'json',
            success:function(res)
            {
                $('#bank_name').val(res.bank_name);
                $('#branch_name').val(res.branch_name);
                $('#account_no').val(res.account_no);
                $('.sche_no').val(res.scheme_number);
            }
        });
    }
    if (this.value === "") {
        $('#other_panel').hide();
        $('#other_panel2').hide();
    }
});
function date_valid(id)
{
    var order_date=$('#order_date').val();
    var credit_date=$("#credit_date").val();
    if(credit_date!='' && order_date!='')
    {
        var check=1;
        var c_date=credit_date.split('/');
        var o_date=order_date.split('/');
        console.log(parseFloat(c_date[0])-parseFloat(o_date[0]));
        if((parseInt(c_date[0])-parseInt(o_date[0])) < 0)
        {
            check=0;
        }
        if((parseInt(c_date[1])-parseInt(o_date[1])) < 0)
        {
            check=0;
        }
        if((parseInt(c_date[2])-parseInt(o_date[2])) < 0)
        {
            check=0;
        }
        if(check==0)
        {
            alert("Order Date Can't be after Credit Date");
            $('#'+id).val('');
        }
    }
}
function addmore(id) {
    var select_value = $('#select_type option:selected').val();
    var main_name = $('.scheme_name').html(select_value);
    $('.append_panel').append('<div class="row"><div class="col-sm-12 shemesubpanel" id="shemesubpanel' + count + '"><div class="panel-group"><div class="panel panel-default"><div class="panel-heading col-sm-12"><div class="col-sm-8"><h2 class="panel_header">Date of Birth Details</h2></div><div class="col-sm-4 text-right"> <button type="button" class="btn btn-danger" id="remove_scheme' + count + '" onclick="removemore(this.id)">Remove &nbsp&nbsp <i class="fa fa-trash-o"></i></button> <button type="button" class="btn btn-info" data-toggle="collapse" data-target="#demo' + count + '"><i class="fa fa-angle-down"></i></button></div></div><div id="demo' + count + '" class="panel-body"><div class="row"><div class="col-sm-3"><div class="form-group"> <label>Reg. Sl. No</label> <input type="text" name="reg_sl_no[]" id="reg_sl_no_0" class="form-control" placeholder="Enter register no" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Date Of Registration</label> <input type="text" name="dt_of_register[]" class="form-control date" placeholder="dd/mm/yyyy" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Date Of Birth</label> <input type="text" name="dt_of_birth[]" class="form-control date" placeholder="dd/mm/yyyy" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Sex </label> <select name="sex[]" class="form-control" id="sex"><option>--Select Gender--</option><option value="male">Male</option><option value="female">Female</option><option value="other">Other</option> </select></div></div><div class="col-sm-3"><div class="form-group"> <label>Name of Child </label> <input type="text" name="child_name[]" class="form-control" value="" placeholder="Enter child name"></div></div><div class="col-sm-3"><div class="form-group"> <label>Place Of Birth</label> <input type="text" name="birth_place[]" class="form-control" value="" placeholder="Enter birth place"></div></div><div class="col-sm-3"><div class="form-group"> <label>Permanent address of parents</label> <input type="text" name="addrs[]" placeholder="Enter parmanent address" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Father'+"'s"+' name</label> <input type="text" name="father_name[]" placeholder="Enter father name" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Father'+"'s"+' Literacy</label> <input type="text" name="father_literacy[]" placeholder="Enter father literacy" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Father'+"'s"+' Occupation</label> <input type="text" name="father_occupation[]" placeholder="enter father occupation" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Father'+"'s"+' Nationality</label> <input type="text" name="father_nationality[]" placeholder="Enter father cast" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Father'+"'s"+' Religion</label> <input type="text" name="father_religion[]" placeholder="Enter father cast" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Mother'+"'s"+' name</label> <input type="text" name="mother_name[]" placeholder=" Enter mother name" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Mother'+"'s"+' Literacy</label> <input type="text" name="mother_literacy[]" placeholder="Enter mother literacy" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Mother'+"'s"+' Occupation</label> <input type="text" name="mother_occupation[]" placeholder="Enter mother occupation" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Mother'+"'s"+' Nationality</label> <input type="text" name="mother_nationality[]" placeholder="Enter Mother Nationality " class="form-control " value=" "></div></div><div class="col-sm-3 "><div class="form-group "> <label>Mother'+" 's"+' Religion</label> <input type="text" name="mother_religion[]" placeholder="Enter Mother Religion" class="form-control" value=""></div></div><div class="col-sm-6"><div class="form-group"> <label>Age of mother in completed year at confinement</label> <input type="text" name="mother_complt_age[]" class="form-control" placeholder="No of age" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Order of Birth </label> <input type="number" name="ordr_of_birth[]" placeholder="No of Order" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Type of attention at delivery </label> <input type="text" name="atten_of_delivery[]" placeholder="Enter attention of delivery" class="form-control" value=""></div></div><div class="col-sm-3"><div class="form-group"> <label>Informant'+"'s"+' name & address</label> <input type="text" name="informant_cont[]" placeholder="Enter Informant name & access" class="form-control" value=""></div></div><div class="col-sm-6"><div class="form-group"> <label>Remarks</label> <input type="text" name="remarks[]" class="form-control" placeholder="Enter your reamarks" value=""></div></div></div></div></div></div></div></div>');
    $('#purpose_'+count).val(select_value);
    var scheme_id=($('#select_type').val()=='MPRS'?'1':($('#select_type').val()=='MPLAD'?'2':'3'));
    $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_scheme_dtl')?>',
            data : {scheme_id:scheme_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType : 'json',
            success:function(res)
            {
                $('#bank_name').val(res.bank_name);
                $('#branch_name').val(res.branch_name);
                $('#account_no').val(res.account_no);
                $('.sche_no').val(res.scheme_number);
            }
        });
    count++;
};
function removemore(id) 
{
    $("#" + id).closest('.shemesubpanel').remove();
    count--;
}
function schemeFunction(id)
{
    var selected_option= $('#'+id+' option:selected').text();
    var get_id=id.split('_');
    var real_id=get_id[1];
    $('#other_purpose_'+real_id).val(selected_option);
     if (this.value!="") 
     {
        $('#'+id).closest('.panel-group').find('input[type=radio]').iCheck('enable');
     }
     var check=$('#'+id).closest('.panel-group').find('input[type=radio]').is(':checked');
     if(check)
     {
        var scheme_id = $('#'+id).val();
        $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_scheme_dtl')?>',
            data : {scheme_id:scheme_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType : 'json',
            success:function(res)
            {
                $('#bank_name').val(res.bank_name);
                $('#branch_name').val(res.branch_name);
                $('#account_no').val(res.account_no);
            }
        });
     }
     var s_id=$('#'+id).val();
     $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_scheme_dtl')?>',
            data : {scheme_id:s_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            dataType : 'json',
            success:function(res)
            {
                $('#other_scheme_no_'+real_id).val(res.scheme_number);
                // $('#branch_name').val(res.branch_name);
                // $('#account_no').val(res.account_no);
                console.log(res);
            }
        });
}
    $('#bank_name').change(function(){
        var bank=$('#bank_name').val();
        $('#branch_name').select2('val','');
        $('#account_no').select2('val','');
        $('#account_no').html('');
        $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_branch')?>',
            data : {bank:bank,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success:function(res)
            {
                $('#branch_name').html(res);
            }
        });
    });
    $('#branch_name').change(function(){
        var bank=$('#bank_name').val();
        var branch=$('#branch_name').val();
        $('#account_no').select2('val','');
        $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_account_no')?>',
            data : {bank:bank,branch:branch,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success:function(res)
            {
                $('#account_no').html(res);
            }
        });
    });
$(document).on('ifChecked', 'input[type=radio]', function() {
    var id=this.id;
    var get_id=id.split('t');
    var real_id=get_id[1];
    var scheme_id = $('#scheme_'+real_id).val();
    $.ajax({
        type : 'POST',
        url : '<?=site_url('Ajax_controller/get_scheme_dtl')?>',
        data : {scheme_id:scheme_id,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        dataType : 'json',
        success:function(res)
        {
            console.log(res);
            $('#bank_name').val(res.bank_name);
            $('#branch_name').val(res.branch_name);
            $('#account_no').val(res.account_no);
        }
    });
});
function checkDifferance()
{
    if($("#select_type").val()=="other")
    {
        if ($('input[type=radio]').is(':checked')) {
            return true;
        }
        else{
            alert('Please Select Any One Scheme as Primary');
            return false;
        }
    }
    else
    {
        return true;
    }
}
$(document).ready(function(){
$('input[type=radio]').iCheck('disable');
});
var tot_amount=0;
function cal_total_amount(id)
{
    // var amount=parseFloat($('#'+id).val());
    // alert(amount);
    // tot_amount+=amount;
    // $('#amount').val(tot_amount);
    var amount=0;
    $('.allot_amount').each(function(){
        if($(this).val()!='')
        {
            amount+=parseFloat($(this).val());
        }
    });
    $('#amount').val(amount);
    withDecimal2(amount);
}
function convertNumberToWords2(amount) {
    var words = new Array();
    words[0] = '';
    words[1] = 'One';
    words[2] = 'Two';
    words[3] = 'Three';
    words[4] = 'Four';
    words[5] = 'Five';
    words[6] = 'Six';
    words[7] = 'Seven';
    words[8] = 'Eight';
    words[9] = 'Nine';
    words[10] = 'Ten';
    words[11] = 'Eleven';
    words[12] = 'Twelve';
    words[13] = 'Thirteen';
    words[14] = 'Fourteen';
    words[15] = 'Fifteen';
    words[16] = 'Sixteen';
    words[17] = 'Seventeen';
    words[18] = 'Eighteen';
    words[19] = 'Nineteen';
    words[20] = 'Twenty';
    words[30] = 'Thirty';
    words[40] = 'Forty';
    words[50] = 'Fifty';
    words[60] = 'Sixty';
    words[70] = 'Seventy';
    words[80] = 'Eighty';
    words[90] = 'Ninety';
    amount = amount.toString();
    var atemp = amount.split(".");
    var number = atemp[0].split(",").join("");
    var n_length = number.length;
    var words_string = "";
    if (n_length <= 9) {
        var n_array = new Array(0, 0, 0, 0, 0, 0, 0, 0, 0);
        var received_n_array = new Array();
        for (var i = 0; i < n_length; i++) {
            received_n_array[i] = number.substr(i, 1);
        }
        for (var i = 9 - n_length, j = 0; i < 9; i++, j++) {
            n_array[i] = received_n_array[j];
        }
        for (var i = 0, j = 1; i < 9; i++, j++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                if (n_array[i] == 1) {
                    n_array[j] = 10 + parseInt(n_array[j]);
                    n_array[i] = 0;
                }
            }
        }
        value = "";
        for (var i = 0; i < 9; i++) {
            if (i == 0 || i == 2 || i == 4 || i == 7) {
                value = n_array[i] * 10;
            } else {
                value = n_array[i];
            }
            if (value != 0) {
                words_string += words[value] + " ";
            }
            if ((i == 1 && value != 0) || (i == 0 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Crores ";
            }
            if ((i == 3 && value != 0) || (i == 2 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Lakhs ";
            }
            if ((i == 5 && value != 0) || (i == 4 && value != 0 && n_array[i + 1] == 0)) {
                words_string += "Thousand ";
            }
            if (i == 6 && value != 0 && (n_array[i + 1] != 0 && n_array[i + 2] != 0)) {
                words_string += "Hundred and ";
            } else if (i == 6 && value != 0) {
                words_string += "Hundred ";
            }
        }
        words_string = words_string.split("  ").join(" ");
    }
    return words_string;
}
function withDecimal2(p) {
    // alert(p);
    var new_val=p;
    // alert(new_val);
    // console.log(new_val);
    
    var nums = new_val.toString().split('.')
    var whole = convertNumberToWords2(nums[0])
    if (nums.length == 2) {
        var fraction = convertNumberToWords2(nums[1])
        whole = whole + 'rupees and ' + fraction  +'paisa';
        // alert(whole);
        // console.log($('#'+n));
        // $('#'+n).closest('.col-sm-6').next('.show_amount_word_new').find('.newword').html(whole);
        $('.word').html(whole);
    } else {
        
        whole = whole + 'rupees';
        $('.word').html(whole);
        // $('#newword').html(whole);
        // alert(whole);
        // console.log($('#'+n));
       // $('#'+n).closest('.col-sm-6').next('.show_amount_word_new').find('.newword').html(whole);
       // $('#'+n).closest('.form-group').find('.newword').html(whole);
    }
}
$(document).on("change",'.sanction_date',function(){
    var date1 = $("#order_date").val();
    var date2 = $(this).val();
    if (date1!='') {
        if(process(date2) > process(date1)) {
            $(this).val("");
            alert("Sanction date can't be after Order Date !");
        }
    }else{
        $(this).val("");
        alert("Order date can't blank");
    }
});
function process(date){
   var parts = date.split("/");
   return new Date(parts[2], parts[1] - 1, parts[0]);
}
function chk_num(id){
    var val = $("#"+id).val();
    if(isNaN(val)){
        $("#"+id).val("");
        alert("Please Enter Only Number !");
    }
}
function check_amt(id){
    var parts = id.split("_");
    var sanction_amount = $("#sanction_amount_"+parts[2]).val();
    var scheme_amount = $("#scheme_amount_"+parts[2]).val();
    if(sanction_amount!=''){
        if(parseFloat(scheme_amount) > parseFloat(sanction_amount)){
            $("#scheme_amount_"+parts[2]).val("");
            alert("ALLOTMENT AMOUNT should not exceed the SANCTION AMOUNT");
        }
    }else{
        $("#scheme_amount_"+parts[2]).val("");
        alert("Please Enter Sanction Amount");
    }
}
function gender(id){
    // alert(id);
    var value=$('#'+id).val();
    var r_id=id.split('_');
    var real_id=r_id[1];
    // alert(real_id);
    // $('#marital_status_'+real_id).html('<option>aalalala</option><option>dfdf</option><option>zrtfgsf</option>');
    if(value=='male'){
        $('#marital_status_'+real_id).html('<option value="">Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widower">Widower</option>');
        // alert('male');
    }
    else if(value=='female'){
        $('#marital_status_'+real_id).html('<option value="">Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widow">Widow</option>');
        // alert('female');
    }
    else{
        $('#marital_status_'+real_id).html('<option value="">Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widower">Widower</option><option value="widow">Widow</option>');
        // alert('other');
    }
}
</script>
