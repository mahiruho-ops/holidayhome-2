<?php defined('BASEPATH') OR exit('No direct script access allowed');?>


<?php
    // echo "<pre>";
    // print_r($dod_info);
    // die();

    $attrib = array('data-toggle' => 'validator', 'role' => 'form');
    echo form_open("", $attrib);
    echo form_hidden('id',$id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-bed"></i><?= lang('Death Details'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?php echo lang('enter_info'); ?>
                </p>
                <div class="col-sm-12">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Register No </label>
                            <input type="text" name="register_no" class="form-control" value="<?=set_value('register_no')?set_value('register_no'):$dod_info->register_no?>" placeholder="Enter register no">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Page No</label>
                            <input type="text" name="page_no" class="form-control" value="<?=set_value('page_no')?set_value('page_no'):$dod_info->page_no?>" placeholder="Enter page no">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Sl No </label>
                            <input type="text" name="sl_no" class="form-control" value="<?=set_value('sl_no')?set_value('sl_no'):$dod_info->sl_no?>" placeholder="Enter sl no">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Registration No </label>
                            <input type="text" name="registration_no" class="form-control" value="<?=set_value('registration_no')?set_value('registration_no'):$dod_info->registration_no?>" placeholder="Enter registration no">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Date Of Registration</label>
                            <input type="text" name="dt_of_register" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_register')?set_value('dt_of_register'):($dod_info->dt_of_register=="0000-00-00"?"":$this->sma->hrsd($dod_info->dt_of_register))?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Date Of Birth</label>
                            <input type="text" name="dt_of_birth" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_birth')?set_value('dt_of_birth'):($dod_info->dt_of_birth=="0000-00-00"?"":$this->sma->hrsd($dod_info->dt_of_birth))?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Full Name </label>
                            <input type="text" name="body_name" class="form-control" value="<?=set_value('body_name')?set_value('body_name'):$dod_info->body_name?>" placeholder="Enter Death Body Name">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Father/Husband</label>
                            <select name="father_or_hsbnd" class="form-control" id="father_or_hsbnd" >
                                <option>Select guardian</option>
                                <option value="father" <?=($this->input->post('father_or_hsbnd')=='father'?'selected':($dod_info->father_or_hsbnd=='father'?'selected':''))?>>Father</option>
                                <option value="husband" <?=($this->input->post('father_or_hsbnd')=='husband'?'selected':($dod_info->father_or_hsbnd=='husband'?'selected':''))?>>Husband</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Father/Husband Name</label>
                            <input type="text" name="father_name" class="form-control" value="<?=set_value('father_name')?set_value('father_name'):$dod_info->father_name?>" placeholder="Enter Father Name">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Place of Death</label>
                            <input type="text" name="place_of_death" placeholder="Enter Place of Death" class="form-control" value="<?=set_value('place_of_death')?set_value('place_of_death'):$dod_info->place_of_death?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Age</label>
                            <input type="text" name="age" placeholder="Enter Age" class="form-control" value="<?=set_value('age')?set_value('age'):$dod_info->age?>">
                        </div>
                    </div>


                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Gender</label>
                            <select name="gender" class="form-control" id="gender_0" onchange="gender_chng(this.id)">
                                <option>Select Gender</option>
                                <option value="male" <?=($this->input->post('gender')=='male'?'selected':($dod_info->gender=='male'?'selected':''))?>>Male</option>
                                <option value="female" <?=($this->input->post('gender')=='female'?'selected':($dod_info->gender=='female'?'selected':''))?>>Female</option>
                                <option value="others" <?=($this->input->post('gender')=='other'?'selected':($dod_info->gender=='other'?'selected':''))?>>Others</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Marital Status</label>
                            <select name="marital_status" class="form-control" id="marital_status_0" >
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Occupation</label>
                            <input type="text" name="occupation" placeholder="Enter occupation" class="form-control" value="<?=set_value('occupation')?set_value('occupation'):$dod_info->occupation?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Religion</label>
                            <input type="text" name="religion" placeholder="Enter Religion" class="form-control" value="<?=set_value('religion')?set_value('religion'):$dod_info->religion?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">                            
                            <label>Nationality</label>
                            <input type="text" name="nationality" placeholder="Enter Nationality" class="form-control" value="<?=set_value('nationality')?set_value('nationality'):$dod_info->nationality?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Permanent Resident Address</label>
                            <input type="text" name="prmnent_addrs" placeholder="Enter Place of Death" class="form-control" value="<?=set_value('prmnent_addrs')?set_value('prmnent_addrs'):$dod_info->prmnent_addrs?>">
                        </div>
                    </div>

                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Cause of death</label>
                            <input type="text" name="cause_of_death" placeholder="Enter cause of death" class="form-control" value="<?=set_value('cause_of_death')?set_value('cause_of_death'):$dod_info->cause_of_death?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Medical Certified</label>
                            <select name="medical_certified" class="form-control" id="mdcal_certify" >
                                <option value="yes">Yes</option>
                                <option value="no">No</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Medical attention received</label>
                            <input type="text" name="medical_atntion_rcvd" placeholder="Enter medical attention" class="form-control" value="<?=set_value('medical_atntion_rcvd')?set_value('medical_atntion_rcvd'):$dod_info->medical_atntion_rcvd?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Informant name</label>
                            <input type="text" name="informant_name" placeholder="Enter informant name" class="form-control" value="<?=set_value('informant_name')?set_value('informant_name'):$dod_info->informant_name?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Informant contact no</label>
                            <input type="text" name="informant_cont" placeholder="Enter informant contact" class="form-control" value="<?=set_value('informant_cont')?set_value('informant_cont'):$dod_info->informant_cont?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Informant address</label>
                            <input type="text" name="informant_addrs" placeholder="Enter informant address" class="form-control" value="<?=set_value('informant_addrs')?set_value('informant_addrs'):$dod_info->informant_addrs?>">
                        </div>
                    </div>


                    <div class="col-sm-12">
                        <button class="btn btn-primary" name="submit" type="submit" value="submit">Update</button>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>

<?php echo form_close(); ?>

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
   
function gender_chng(id){
    // alert(id);
    var value=$('#'+id).val();
    var r_id=id.split('_');
    var real_id=r_id[1];
    // alert(real_id);
    // $('#marital_status_'+real_id).html('<option>aalalala</option><option>dfdf</option><option>zrtfgsf</option>');
    $('#marital_status_'+real_id).select2('val','');
    if(value=='male'){
        $('#marital_status_'+real_id).html('<option value="" selected>Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widower">Widower</option>');
        // alert('male');
    }
    else if(value=='female'){
        $('#marital_status_'+real_id).html('<option value="" selected>Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widow">Widow</option>');
        // alert('female');
    }
    else{
        $('#marital_status_'+real_id).html('<option value="" selected>Select status</option><option value="married">Married</option><option value="unmarried">Unmarried</option><option value="divorced">Divorced</option><option value="widower">Widower</option><option value="widow">Widow</option>');
        // alert('other');
    }
}

$(document).ready(function(){
    var value=$('#gender_0').val(); 
    // var real_id=0;
    if(value=='male'){
        $('#marital_status_0').html('<option value="">Select status</option><option value="married" <?=$dod_info->marital_status=="married"?"selected":""?>>Married</option><option value="unmarried" <?=$dod_info->marital_status=="unmarried"?"selected":""?>>Unmarried</option><option value="divorced" <?=$dod_info->marital_status=="divorced"?"selected":""?>>Divorced</option><option value="widower" <?=$dod_info->marital_status=="widower"?"selected":""?>>Widower</option>');
        // alert('male');
    }
    else if(value=='female'){
        $('#marital_status_0').html('<option value="">Select status</option><option value="married" <?=$dod_info->marital_status=="married"?"selected":""?>>Married</option><option value="unmarried" <?=$dod_info->marital_status=="unmarried"?"selected":""?>>Unmarried</option><option value="divorced" <?=$dod_info->marital_status=="divorced"?"selected":""?>>Divorced</option><option value="widow" <?=$dod_info->marital_status=="widow"?"selected":""?>>Widow</option>');
        // alert('female');
    }
    else{
        $('#marital_status_0').html('<option value="">Select status</option><option value="married" <?=$dod_info->marital_status=="married"?"selected":""?>>Married</option><option value="unmarried" <?=$dod_info->marital_status=="unmarried"?"selected":""?>>Unmarried</option><option value="divorced" <?=$dod_info->marital_status=="divorced"?"selected":""?>>Divorced</option><option value="widower" <?=$dod_info->marital_status=="widower"?"selected":""?>>Widower</option><option value="widow" <?=$dod_info->marital_status=="widow"?"selected":""?>>Widow</option>');
        // alert('other');
    }
});

</script>
