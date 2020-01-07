<?php defined('BASEPATH') OR exit('No direct script access allowed');?>
<?php
    // echo "<pre>";
    // print_r($dob_info);
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-child"></i><?= lang('Birth Details of ').$dob_info->child_name?></h2>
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
                                        <td width="100%" colspan="2"><b><u>Register Details - </u></b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Register No : </b></td>
                                        <td width="49.99%"><?=$dob_info->register_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Page No : </b></td>
                                        <td width="49.99%"><?=$dob_info->page_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Thana Name : </b></td>
                                        <td width="49.99%"><?=$dob_info->thana?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b>&nbsp;</b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>District : </b></td>
                                        <td width="49.99%"><?=$dob_info->district?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Location Code : </b></td>
                                        <td width="49.99%"><?=$dob_info->location?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Year : </b></td>
                                        <td width="49.99%"><?=$dob_info->year?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b><u>Children's Details - </u></b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Child Full Name : </b></td>
                                        <td width="49.99%"><?=$dob_info->child_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Reg. Sl. No : </b></td>
                                        <td width="49.99%"><?=$dob_info->reg_sl_no?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Date Of Registration : </b></td>
                                        <td width="49.99%"><?=$dob_info->dt_of_register?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Permanent address: </b></td>
                                        <td width="49.99%"><?=$dob_info->addrs?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b>&nbsp; </b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Sex : </b></td>
                                        <td width="49.99%"><?=$dob_info->sex?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Place Of Birth : </b></td>
                                        <td width="49.99%"><?=$dob_info->birth_place?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Date Of Birth : </b></td>
                                        <td width="49.99%"><?=$dob_info->dt_of_birth?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b><u>Father's Details - </u></b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Father's name : </b></td>
                                        <td width="49.99%"><?=$dob_info->father_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Father Literacy : </b></td>
                                        <td width="49.99%"><?=$dob_info->father_literacy?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Father Occupation : </b></td>
                                        <td width="49.99%"><?=$dob_info->father_occupation?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b>&nbsp;</b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Father Nationality : </b></td>
                                        <td width="49.99%"><?=$dob_info->father_nationality?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Father Religion: </b></td>
                                        <td width="49.99%"><?=$dob_info->father_religion?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b><u>Mother's Details - </u></b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Mother's name : </b></td>
                                        <td width="49.99%"><?=$dob_info->mother_name?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Mother's Literacy : </b></td>
                                        <td width="49.99%"><?=$dob_info->mother_literacy?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Mother's Occupation : </b></td>
                                        <td width="49.99%"><?=$dob_info->child_name?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b>&nbsp;</b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Mother's Nationality : </b></td>
                                        <td width="49.99%"><?=$dob_info->mother_nationality?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Mother's Religion: </b></td>
                                        <td width="49.99%"><?=$dob_info->mother_religion?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Age of mother in completed year at confinement: </b></td>
                                        <td width="49.99%"><?=$dob_info->mother_complt_age?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
                <div class="col-sm-12">
                    <div class="row">
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b><u>Other Information - </u></b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Order of Birth : </b></td>
                                        <td width="49.99%"><?=$dob_info->ordr_of_birth?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Type of attention at delivery : </b></td>
                                        <td width="49.99%"><?=$dob_info->atten_of_delivery?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                        <div class="col-sm-6">
                            <div class="table-responsive">
                                <table class="table table-borderless">
                                    <tr>
                                        <td width="100%" colspan="2"><b>&nbsp; </b></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Informant name & address : </b></td>
                                        <td width="49.99%"><?=$dob_info->informant_cont?></td>
                                    </tr>
                                    <tr>
                                        <td width="49.99%"><b>Remarks : </b></td>
                                        <td width="49.99%"><?=$dob_info->remarks?></td>
                                    </tr>
                                </table>
                            </div>
                        </div>
                    <div class="col-sm-12">
                        <a href="<?=site_url('edit-dob/').$dob_info->bday_id ?>" class="btn btn-primary" name="update" type="submit">Edit All Details</a>
                    </div>
                    </div>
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
