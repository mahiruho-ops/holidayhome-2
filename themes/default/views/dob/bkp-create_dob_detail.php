<?php defined('BASEPATH') OR exit('No direct script access allowed');?>


<?php
    $attrib = array('data-toggle' => 'validator', 'role' => 'form');
    echo form_open("add-dob", $attrib);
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
                <div class="col-sm-12">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Registration No :</label>
                            <input type="text" name="register_no[]" value="2B5HUJ0R" class="form-control reg_no" readonly="">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Date Of Registration:</label>
                            <input type="text" name="dt_of_register[]" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_register')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Date Of Birth:</label>
                            <input type="text" name="dt_of_birth[]" class="form-control date" placeholder="dd/mm/yyyy" value="<?=set_value('dt_of_birth')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Gender:</label>
                            <select name="sex[]" class="form-control" id="nationality" >
                                <option>--Select Gender--</option>
                                <option value="male">Male</option>
                                <option value="female">Female</option>
                                <option value="other">Other</option>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Child Name:</label>
                            <input type="text" name="child_name[]" class="form-control" value="<?=set_value('child_name')?>" placeholder="Enter child name">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Place Of Birth:</label>
                            <input type="text" name="birth_place[]" class="form-control" value="<?=set_value('birth_place')?>" placeholder="Enter birth place">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Permanent address of parents:</label>
                            <input type="text" name="addrs[]" placeholder="Enter parmanent address" class="form-control" value="<?=set_value('addrs')?>">
                        </div>
                    </div>

                </div>
            </div>
        </div>
    </div>
</div>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-user-circle-o"></i><?= lang('Father Details of Child'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-sm-12">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father's name:</label>
                            <input type="text" name="father_name[]" placeholder="Enter father name" class="form-control" value="<?=set_value('father_name')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father Literacy:</label>
                            <input type="text" name="father_literacy[]" placeholder="Enter father literacy" class="form-control" value="<?=set_value('father_literacy')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father Occupation:</label>
                            <input type="text" name="father_occupation[]" placeholder="enter father occupation" class="form-control" value="<?=set_value('father_occupation')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father Nationality:</label>
                            <input type="text" name="father_nationality[]" placeholder="Enter mother cast" class="form-control" value="<?=set_value('father_nationality')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father Religion:</label>
                            <input type="text" name="father_religion[]" placeholder="Enter mother cast" class="form-control" value="<?=set_value('father_religion')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Father cast:</label>
                            <input type="text" name="father_cast[]" placeholder="Enter father cast" class="form-control" value="<?=set_value('father_cast')?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-user"></i><?= lang('Mother Details of Child'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-sm-12">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother's name:</label>
                            <input type="text" name="mother_name[]" placeholder=" Enter mother name" class="form-control" value="<?=set_value('mother_name')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother Literacy:</label>
                            <input type="text" name="mother_literacy[]" placeholder="Enter mother literacy" class="form-control" value="<?=set_value('mother_literacy')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother Occupation:</label>
                            <input type="text" name="mother_occupation[]" placeholder="Enter mother occupation" class="form-control" value="<?=set_value('mother_occupation')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother Nationality:</label>
                            <input type="text" name="mother_nationality[]" placeholder="Enter Mother Nationality" class="form-control" value="<?=set_value('mother_nationality')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother Religion:</label>
                            <input type="text" name="mother_religion[]" placeholder="Enter Mother Nationality" class="form-control" value="<?=set_value('mother_religion')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Mother cast:</label>
                            <input type="text" name="mother_cast[]" placeholder="Enter mother cast" class="form-control" value="<?=set_value('mother_cast')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Age of mother in completed year at confinement:</label>
                            <input type="text" name="mother_complt_age[]" class="form-control date"  placeholder="dd/mm/yyyy" value="<?=set_value('mother_complt_age')?>">
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-info"></i><?= lang('Other Details of Child'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-sm-12">
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Order of Birth :</label>
                            <input type="text" name="ordr_of_birth[]" placeholder="dd/mm/yyyy" class="form-control date" value="<?=set_value('ordr_of_birth')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Type of attention of livery </label>
                            <input type="text" name="type_of_attention[]" placeholder="Enter type of attention" class="form-control" value="<?=set_value('type_of_attention')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Information name</label>
                            <input type="text" name="info_name[]" placeholder="Enter info name" class="form-control" value="<?=set_value('info_name')?>">
                        </div>
                    </div>
                    <div class="col-sm-4">
                        <div class="form-group">
                            <label>Information access</label>
                            <input type="text" name="info_accsee[]" placeholder="Enter info accsee" class="form-control" value="<?=set_value('info_accsee')?>">
                        </div>
                    </div>

                    <div class="col-sm-12">
                        <button class="btn btn-primary" name="submit" value="submit" type="submit">Submit</button>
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
