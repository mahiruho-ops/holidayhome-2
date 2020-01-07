<?php defined('BASEPATH') OR exit('No direct script access allowed');?>


<?php
    // echo "<pre>";
    // print_r($dod_info);
    // die();

?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-bed"></i><?= lang('Death Details of Body')?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="49.99%"><b>Date Of Registration : </b></td>
                                        <td width="49.99%"><?=$dod_info->dt_of_register?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Date Of Birth : </b></td>
                                        <td width="49.99%"><?=$dod_info->dt_of_birth?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Full Name : </b></td>
                                        <td width="49.99%"><?=$dod_info->body_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Guardian : </b></td>
                                        <td width="49.99%"><?=$dod_info->father_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Guardian Name : </b></td>
                                        <td width="49.99%"><?=$dod_info->father_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Place of Death : </b></td>
                                        <td width="49.99%"><?=$dod_info->place_of_death?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Permanent Resident Address : </b></td>
                                        <td width="49.99%"><?=$dod_info->prmnent_addrs?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="49.99%"><b>Age : </b></td>
                                        <td width="49.99%"><?=$dod_info->age?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Gender : </b></td>
                                        <td width="49.99%"><?=$dod_info->gender?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Marital Status : </b></td>
                                        <td width="49.99%"><?=$dod_info->marital_status?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Occupation : </b></td>
                                        <td width="49.99%"><?=$dod_info->occupation?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Religion : </b></td>
                                        <td width="49.99%"><?=$dod_info->religion?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Nationality : </b></td>
                                        <td width="49.99%"><?=$dod_info->nationality?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>


<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-info"></i><?= lang('Other Information'); ?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="49.99%"><b>Cause of death : </b></td>
                                        <td width="49.99%"><?=$dod_info->cause_of_death?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Medical Certified : </b></td>
                                        <td width="49.99%"><?=$dod_info->medical_certified?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Medical attention received : </b></td>
                                        <td width="49.99%"><?=$dod_info->medical_atntion_rcvd?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Informant name : </b></td>
                                        <td width="49.99%"><?=$dod_info->informant_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Informant address : </b></td>
                                        <td width="49.99%"><?=$dod_info->informant_addrs?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="49.99%"><b>Register No : </b></td>
                                        <td width="49.99%"><?=$dod_info->register_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Page No : </b></td>
                                        <td width="49.99%"><?=$dod_info->page_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Sl No : </b></td>
                                        <td width="49.99%"><?=$dod_info->sl_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Registration No : </b></td>
                                        <td width="49.99%"><?=$dod_info->registration_no?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <a href="<?=site_url('edit-dod/').$dod_info->dod_id ?>" class="btn btn-primary" name="update" type="submit">Edit All Details</a>
                </div>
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
    .col-sm-12 table tbody td {
    text-align: initial !important;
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
