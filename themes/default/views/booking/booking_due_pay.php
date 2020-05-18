<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog" style="padding-top: 1.92%;">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Clear Dues</h4>
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open(AUTHOR_URL."booking/get-paid/?id=".urlencode($id)); 
            echo form_hidden('id',urlencode($id));
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <table class="table table-responsive">
                        <tr>
                            <td>Gross Amount</td>
                            <td class="text-right"><?=number_format($gross_amount,2)?></td>
                        </tr>
                        <tr>
                            <td>Paid Amount</td>
                            <td class="text-right"><?=number_format($paid_amount,2)?></td>
                        </tr>
                        <tr>
                            <td>Due Amount</td>
                            <td><input type="text" name="pay_amount" class="form-control text-right" value="<?=number_format(($gross_amount - $paid_amount),2)?>" required></td>
                        </tr>
                        <tr>
                            <td>Payment Mode</td>
                            <td>
                                <select name="payment_mode" id="payment_mode" class="form-control" required>
                                    <option value="">Select Payment Mode</option>
                                    <option value="cash">Cash</option>
                                    <option value="razorpay">RazorPay</option>
                                    <option value="paytm">PayTm</option>
                                </select>
                            </td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', 'Pay', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>