<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Transfer Fund'); ?></h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-lg-12">
                    <p class="introtext">
                        <?php echo lang('enter_info'); ?>
                    </p>
                    <?php
                    // $attrib = array('data-toggle' => 'validator',array('onsubmit' => 'return checkDifferance()'), 'role' => 'form');
                    // // echo form_open_multipart("add-allotment", $attrib);
                    // echo form_open_multipart('','onsubmit="return checkDifferance();" method="post"');

                    ?>
                        <div class="col-sm-5">
                            <div class="form-group">
                                <label>Allotment/Order No.</label>
                                <input type="text" name="allotment_order" class="form-control" id="allotment_order" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Order Date</label>
                                <input type="text" name="order_date" class="form-control" id="order_date" autocomplete="off" readonly>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label>Type</label>
                                <input type="text" name="" class="form-control" readonly value="MPLAD">
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <div class="panel-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading col-sm-12">
                                        <span class="panel_header">Panel Header</span>
                                    </div>
                                    <div class="panel-body">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label class="">Scheme Name</label>
                                                <input type="text" value="" readonly class="scheme_name form-control">

                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Scheme No.</label>
                                                <input type="text" name="scheme_no[]" value="" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Purpose</label>
                                                <input type="text" name="purpose[]" class="form-control purpose" id="purpose" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Utilization Duration</label>
                                                <input type="text" name="utilization_duration[]" class="form-control" id="utilization_duration" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Sanction Id</label>
                                                <input type="text" class="form-control" id="sanction_id" name="sanction_id[]" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Sanction Date</label>
                                                <input type="text" class="form-control date" id="sanction_date" name="sanction_date[]" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Sanction Amount</label>
                                                <input type="text" class="form-control" id="sanction_amount" name="sanction_amount[]" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Financial Year</label>
                                                <input type="text" name="financial_year[]" class="form-control" id="financial_year" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Allotment Amount</label>
                                                <input type="text" name="scheme_amount[]" class="form-control" id="scheme_amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Available Amount</label>
                                                <input type="text" name="scheme_amount[]" class="form-control" id="scheme_amount" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-4">
                                            <button type="button" class="btn btn-primary mt-30" id="add_scheme" onclick="add_transfer_fund(this.id)">Transfer Fund &nbsp+</button>
                                        </div>
                                        <div class="show_sub_panel">
                                        </div>

                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="col-sm-12" id="other_panel">
                            <div class="panel-group">
                                <div class="panel panel-default">
                                    <div class="panel-heading col-sm-12">
                                            <span>Scheme Details</span>
                                    </div>
                                    <div class="panel-body">
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Scheme</label>
                                                <input type="text" name="" value="" id="" class="form-control" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Scheme No.</label>
                                                <input type="text" name="other_scheme_no[]" value="" class="form-control" readonly>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Purpose</label>
                                                <input type="text" name="other_purpose[]" class="form-control" id="other_purpose_0" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Utilization Duration</label>
                                                <input type="text" name="other_utilization_duration[]" class="form-control" id="utilization_duration" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Financial Year</label>
                                                <input type="text" name="other_financial_year[]" class="form-control" id="financial_year" readonly>
                                            </div>
                                        </div>

                                        <div class="col-sm-3">
                                            <div class="form-group">
                                                <label>Allotment Amount</label>
                                                <input type="text" name="other_scheme_amount[]" class="form-control" id="scheme_amount_0" readonly>
                                            </div>
                                        </div>
                                        <div class="col-sm-3">
                                            <label>Mark Primary</label>
                                            <div class="form-group">
                                                <input type="radio" name="radio_primary[]" value="0" id="bt0">
                                            </div>
                                        </div>
                                        <div class="col-sm-12">
                                            <button type="button" class="btn btn-primary" id="add_scheme_others" onclick="add_transfer_fund_others_scheme(this.id)">Others Scheme Transfer Fund &nbsp+</button>
                                        </div>
                                        <div class="show_sub_panel_others">
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        

                        <div class="clearfix"></div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Source</label>
                                <input id="source" type="text" class="form-control" name="source" placeholder="">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Bank Name</label>
                                <input type="text" name="bank_name" class="form-control" id="bank_name" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Branch Name:</label>
                                <input type="text" name="branch_name" class="form-control" id="branch_name" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">

                            <div class="form-group">
                                <label>Account No:</label>
                                <input type="text" name="account_no" class="form-control" id="account_no" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <label>Payment Mode</label>
                            <div class="form-group">
                                <select class="form-control" name="payment_mode" id="payment_mode">
                                    <option value="online">Online</option>
                                    <option value="cheque">Cheque </option>
                                </select>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Payment Ref. No.</label>
                                <input type="text" name="payemt_ref_no" class="form-control" id="payemt_ref_no">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Credit Date</label>
                                <input type="text" name="credit_date" class="form-control date" id="credit_date">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Attachment</label>
                                <input id="files" type="file" data-browse-label="" name="files" data-show-upload="false" data-show-preview="false" class="form-control file">
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Amount</label>
                                <input type="text" name="amount" class="form-control" id="amount" readonly>
                            </div>
                        </div>
                        <div class="col-sm-3">
                            <div class="form-group">
                                <label>Amount in Words</label>
                            </div>
                        </div>
                        <div class="col-sm-12">
                            <button type="submit" name="submit" class="btn btn-primary">Submit</button>
                            <button type="button" class="btn btn-danger">Reset</button>
                        </div>
                        <!-- <?php echo form_close(); ?> -->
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
        .mt-30{
            margin-top: 30px;
        }
    </style>

    <script type="text/javascript">

function add_transfer_fund(id){

    $('.show_sub_panel').append('<div class="panel-group col-sm-12"><div class="panel panel-default"><div class="panel-heading">Panel Header</div><div class="panel-body"> <div class="col-sm-3"> <div class="form-group"> <label class="">Scheme Name</label> <input type="text" value="" class="scheme_name form-control"> </div></div><div class="col-sm-3"> <div class="form-group"> <label>Scheme No.</label> <input type="text" name="scheme_no[]" value="" class="form-control" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Purpose</label> <input type="text" name="purpose[]" class="form-control purpose" id="purpose" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Utilization Duration</label> <input type="text" name="utilization_duration[]" class="form-control" id="utilization_duration" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Sanction Id</label> <input type="text" class="form-control" id="sanction_id" name="sanction_id[]" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Sanction Date</label> <input type="text" class="form-control date" id="sanction_date" name="sanction_date[]" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Sanction Amount</label> <input type="text" class="form-control" id="sanction_amount" name="sanction_amount[]" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Financial Year</label> <input type="text" name="financial_year[]" class="form-control" id="financial_year" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Allotment Amount</label> <input type="text" name="scheme_amount[]" class="form-control" id="scheme_amount" > </div></div><div class="col-sm-4"> <button type="button" class="btn btn-danger mt-30" id="remove_scheme_tranfer_panel" >Remove Transfer Fund &nbsp-</button> </div></div></div></div>')

    // console.log($("#"+id).closest('.panel-group').find('.show_transfer_panel').append('hhhhhiii'));

}
count=1;
function add_transfer_fund_others_scheme(id){
    $('.show_sub_panel_others').append('<div class="panel-group col-sm-12 mt-30"><div class="panel panel-default"><div class="panel-heading">Panel Header</div><div class="panel-body"> <div class="col-sm-3"> <div class="form-group"> <label>Scheme</label> <input type="text" name="" value="" id="" class="form-control" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Scheme No.</label> <input type="text" name="other_scheme_no[]" value="" class="form-control" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Purpose</label> <input type="text" name="other_purpose[]" class="form-control" id="other_purpose_0" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Utilization Duration</label> <input type="text" name="other_utilization_duration[]" class="form-control" id="utilization_duration" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Financial Year</label> <input type="text" name="other_financial_year[]" class="form-control" id="financial_year" > </div></div><div class="col-sm-3"> <div class="form-group"> <label>Allotment Amount</label> <input type="text" name="other_scheme_amount[]" class="form-control" id="scheme_amount_0" > </div></div><div class="col-sm-3"> <label>Mark Primary</label> <div class="form-group"> <input type="radio" name="radio_primary[]" value="0" id="bt'+count+'"> </div></div><div class="col-sm-12"> <button type="button" class="btn btn-danger" id="remove_scheme_others">Remove Others Scheme Transfer Fund &nbsp-</button> </div></div></div></div>')
    $('#bt'+count).iCheck({
        checkboxClass: 'icheckbox_square-blue',
        radioClass: 'iradio_square-blue',
        increaseArea: '20%'
    });
    count++;
}


$(document).on('click','#remove_scheme_tranfer_panel',function(){


$(this).closest('.panel-group').remove();

});
$(document).on('click','#remove_scheme_others',function(){


$(this).closest('.panel-group').remove();

});



</script>

