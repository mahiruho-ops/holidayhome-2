<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php
    // echo "<pre>";
    // print_r($dob_info);
    // die();
    $attrib = array('data-toggle' => 'validator', 'role' => 'form');
    echo form_open("", $attrib);
    echo form_hidden('id',$id);
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-child"></i><?= lang('Date Of Birth Details'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?php echo lang('enter_info'); ?>
                </p>
            </div>
            <div class="col-sm-12">
                <div class="main_sourse">
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Register No</label>
                            <input type="text" name="register_no" class="form-control" placeholder="Enter register no" value="<?=set_value('register_no')?set_value('register_no'):$dob_info->register_no?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Page No</label>
                            <input type="text" name="page_no" class="form-control" placeholder="Enter page no" value="<?=set_value('page_no')?set_value('page_no'):$dob_info->page_no?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Thana Name</label>
                            <input type="text" name="thana" class="form-control" placeholder="Enter Thana name" value="<?=set_value('thana')?set_value('thana'):$dob_info->thana?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Year</label>
                            <input type="number" name="year" class="form-control" placeholder="YYYY" value="<?=set_value('year')?set_value('year'):$dob_info->year?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>District</label>
                            <input type="text" name="district" class="form-control" placeholder="Enter district name" value="<?=set_value('district')?set_value('district'):$dob_info->district?>">
                        </div>
                    </div>
                    <div class="col-sm-3">
                        <div class="form-group">
                            <label>Location Code</label>
                            <input type="text" name="location" class="form-control" placeholder="Enter location code" value="<?=set_value('location')?set_value('location'):$dob_info->location?>">
                        </div>
                    </div>
                </div>
            </div>
            <div class="col-sm-12">
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Reg. Sl. No</label>
                        <input type="text" name="reg_sl_no" class="form-control" placeholder="Enter register no" value="<?=set_value('reg_sl_no')?set_value('reg_sl_no'):$dob_info->reg_sl_no?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Date Of Registration:</label>
                        <input type="text" name="dt_of_register" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_register')?set_value('dt_of_register'):$this->sma->hrsd($dob_info->dt_of_register)?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Date Of Birth:</label>
                        <input type="text" name="dt_of_birth" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_birth')?set_value('dt_of_birth'):$this->sma->hrsd($dob_info->dt_of_birth) ?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Sex:</label>
                        <select name="sex" class="form-control" id="sex" >
                            <option>--Select Gender--</option>
                            <option value="male" <?=($this->input->post('sex')=='male'?'selected':($dob_info->sex=='male'?'selected':''))?>>Male</option>
                            <option value="female" <?=($this->input->post('sex')=='female'?'selected':($dob_info->sex=='female'?'selected':''))?>>Female</option>
                            <option value="other" <?=($this->input->post('sex')=='other'?'selected':($dob_info->sex=='other'?'selected':''))?>>Other</option>
                        </select>
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Name of Child </label>
                        <input type="text" name="child_name" class="form-control" value="<?=set_value('child_name')?set_value('child_name'):$dob_info->child_name?>" placeholder="Enter child name">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Place Of Birth:</label>
                        <input type="text" name="birth_place" class="form-control" value="<?=set_value('birth_place')?set_value('birth_place'):$dob_info->birth_place?>" placeholder="Enter birth place">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Permanent address of parents:</label>
                        <input type="text" name="addrs" placeholder="Enter parmanent address" class="form-control" value="<?=set_value('addrs')?set_value('addrs'):$dob_info->addrs?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Father's name:</label>
                        <input type="text" name="father_name" placeholder="Enter father name" class="form-control" value="<?=set_value('father_name')?set_value('father_name'):$dob_info->father_name?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Father's Literacy:</label>
                        <input type="text" name="father_literacy" placeholder="Enter father literacy" class="form-control" value="<?=set_value('father_literacy')?set_value('father_literacy'):$dob_info->father_literacy?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Father's Occupation:</label>
                        <input type="text" name="father_occupation" placeholder="enter father occupation" class="form-control" value="<?=set_value('father_occupation')?set_value('father_occupation'):$dob_info->father_occupation?>">
                    </div>
                </div>
                
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Father's Nationality:</label>
                        <input type="text" name="father_nationality" placeholder="Enter father cast" class="form-control" value="<?=set_value('father_nationality')?set_value('father_nationality'):$dob_info->father_nationality?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Father's Religion:</label>
                        <input type="text" name="father_religion" placeholder="Enter father cast" class="form-control" value="<?=set_value('father_religion')?set_value('father_religion'):$dob_info->father_religion?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mother's name:</label>
                        <input type="text" name="mother_name" placeholder=" Enter mother name" class="form-control" value="<?=set_value('mother_name')?set_value('mother_name'):$dob_info->mother_name?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mother's Literacy:</label>
                        <input type="text" name="mother_literacy" placeholder="Enter mother literacy" class="form-control" value="<?=set_value('mother_literacy')?set_value('mother_literacy'):$dob_info->mother_literacy?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mother's Occupation:</label>
                        <input type="text" name="mother_occupation" placeholder="Enter mother occupation" class="form-control" value="<?=set_value('mother_occupation')?set_value('mother_occupation'):$dob_info->mother_occupation?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mother's Nationality:</label>
                        <input type="text" name="mother_nationality" placeholder="Enter Mother Nationality" class="form-control" value="<?=set_value('mother_nationality')?set_value('mother_nationality'):$dob_info->mother_nationality?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Mother's Religion:</label>
                        <input type="text" name="mother_religion" placeholder="Enter Mother Nationality" class="form-control" value="<?=set_value('mother_religion')?set_value('mother_religion'):$dob_info->mother_religion?>">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Age of mother in completed year at confinement</label>
                        <input type="text" name="mother_complt_age" class="form-control"  placeholder="No of age" value="<?=set_value('mother_complt_age')?set_value('mother_complt_age'):$dob_info->mother_complt_age?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Order of Birth :</label>
                        <input type="number" name="ordr_of_birth" placeholder="No of Order" class="form-control" value="<?=set_value('ordr_of_birth')?set_value('ordr_of_birth'):$dob_info->ordr_of_birth?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Type of attention at delivery </label>
                        <input type="text" name="atten_of_delivery" placeholder="Enter type of attention" class="form-control" value="<?=set_value('atten_of_delivery')?set_value('atten_of_delivery'):$dob_info->atten_of_delivery?>">
                    </div>
                </div>
                <div class="col-sm-3">
                    <div class="form-group">
                        <label>Informant name & address</label>
                        <input type="text" name="informant_cont" placeholder="Enter info name" class="form-control" value="<?=set_value('informant_cont')?set_value('informant_cont'):$dob_info->informant_cont?>">
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <label>Remarks</label>
                        <input type="text" name="remarks" placeholder="Enter your reamarks" class="form-control" value="<?=set_value('remarks')?set_value('remarks'):$dob_info->remarks?>">
                    </div>
                </div>
                <div class="col-sm-12">
                    <button class="btn btn-primary" name="insert" type="submit">Submit</button>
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
<?php
// print_r($_POST);
?>
<script type="text/javascript">
    $('#bank_name').change(function(){
        var bank=$('#bank_name').val();
        $.ajax({
            type : 'POST',
            url : '<?=site_url('Ajax_controller/get_branch')?>',
            data : {bank:bank,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success:function(res)
            {
                // console.log(res);
                $('#branch_name').html(res);
            }
        });
    });
<?php
    if($this->input->post('bank_name'))
    {
?>
    var bank=$('#bank_name').val();
    var branch_name = "<?=$_POST['branch_name']?>";
    $.ajax({
        type : 'POST',
        url : '<?=site_url('Ajax_controller/get_branch')?>',
        data : {bank:bank,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
        success:function(res)
        {
            console.log(res);
            $('#branch_name').html(res);
            $("#branch_name").select2('val',branch_name);
        }
    });
<?php
    }
?>
// $(document).ready(function(){
//     $('#nationality').change(function(){
//         varGetValue=this.value;
//         $.ajax({
//             url : '<?=base_url('Info/ajaxcontrol')?>',
//             type : 'post',
//             data : {newstatevalue : varGetValue},
//             success : function(result) {
//                 console.log(result);
//                 $("#city").html(result);
//             }
//         });
//     });
// });
</script>
