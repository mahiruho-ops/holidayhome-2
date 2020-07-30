<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?php echo lang('edit_expense'); ?></h4>
        </div>
        <?php $attrib = array('data-toggle' => 'validator', 'role' => 'form');
        echo form_open_multipart("purchases/edit_expense/" . $expense->id, $attrib); ?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>

            <?php if ($Owner || $Admin) { ?>

                <div class="form-group">
                    <?= lang("date", "date"); ?>
                    <?= form_input('date', (isset($_POST['date']) ? $_POST['date'] : $this->sma->hrld($expense->date)), 'class="form-control datetime" id="date" required="required"'); ?>
                </div>
            <?php } ?>

            <div class="form-group">
                <?= lang("reference", "reference"); ?>
                <?= form_input('reference', (isset($_POST['reference']) ? $_POST['reference'] : $expense->reference), 'class="form-control tip" id="reference" required="required"'); ?>
            </div>

            <div class="form-group">
                <?= lang('category', 'category'); ?>
                <?php
                $ct[''] = lang('select').' '.lang('category');
                foreach ($categories as $category) {
                    $ct[$category->id] = $category->name;
                }
                ?>
                <?= form_dropdown('category', $ct, set_value('category', $expense->category_id), 'class="form-control tip" id="category"'); ?>
            </div>

            <div class="form-group" style="display:none">
                <?= lang("warehouse", "warehouse"); ?>
                <?php
                $wh[''] = lang("select") . ' ' . lang("warehouse");
                foreach ($warehouses as $warehouse) {
                    $wh[$warehouse->id] = $warehouse->name;
                }
                echo form_dropdown('warehouse', $wh, set_value('warehouse', $expense->warehouse_id), 'id="warehouse" class="form-control input-tip select" style="width:100%;" ');
                ?>
            </div>

            <div class="form-group">
                <?= lang("amount", "amount"); ?>
                <input name="amount" type="text" id="amount" value="<?= $this->sma->formatDecimal($expense->amount); ?>"
                       class="pa form-control kb-pad amount" required="required"/>
            </div>
            <div class="form-group">
                <label for="taxRate">GST</label>
                <div class="input-group input-group-select">
                        <?php
                            echo form_dropdown('tax_type',array('inclusive'=>'Inclusive','exclusive'=>'Exclusive'),$expense->tax_type,'id="tax_type" class="form-control select"')
                        ?>
                    <input type="text" name="taxRate" id="taxRate" class="form-control text-right" value="<?= $this->sma->formatDecimal($expense->tax_rate);?>">
                     <span class="input-group-addon">%</span>
                </div>
            </div>
            <table class="table table-bordered text-right">
                <tr>
                   <td>Expense Cost</td> 
                   <td><input type="hidden" name="expenseCost" id="expenseCost" value="<?= $this->sma->formatDecimal($expense->expense_cost);?>"><span id="expenseShow"><?= $this->sma->formatMoney($expense->expense_cost);?></span></td>
                </tr>
                <tr>
                   <td>GST</td> 
                   <td><input type="hidden" name="tax" id="tax" value="<?= $this->sma->formatDecimal($expense->tax_value);?>"><span id="taxShow"><?= $this->sma->formatMoney($expense->tax_value);?></span></td>
                </tr>
                <tr>
                   <td>Total</td> 
                   <td><input type="hidden" name="total" id="total" value="<?= $this->sma->formatDecimal($expense->total);?>"><span id="totalShow"><?= $this->sma->formatMoney($expense->total);?></span></td>
                </tr>
            </table>
            <div class="form-group">
                <?= lang("attachment", "attachment") ?>
                <input id="attachment" type="file" data-browse-label="<?= lang('browse'); ?>" name="userfile" data-show-upload="false" data-show-preview="false"
                       class="form-control file">
            </div>

            <div class="form-group">
                <?= lang("note", "note"); ?>
                <?php echo form_textarea('note', (isset($_POST['note']) ? $_POST['note'] : $expense->note), 'class="form-control" id="note"'); ?>
            </div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('edit_expense', lang('edit_expense'), 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript" charset="UTF-8">
    $.fn.datetimepicker.dates['sma'] = <?=$dp_lang?>;
</script>
<?= $modal_js ?>
<script type="text/javascript" charset="UTF-8">
    $(document).ready(function () {
        $.fn.datetimepicker.dates['sma'] = <?=$dp_lang?>;
        $('#tax_type').on('change',calculateTax);
        $('#amount').change(calculateTax);
        $('#taxRate').change(calculateTax);
    });
    function calculateTax()
    {
        var amount = parseFloat($("#amount").val());
        var tax_type = $('#tax_type').val() == 'inclusive' ? true : false; //if inclusive then true else false
        var tax_rate = parseFloat($('#taxRate').val());
        var expenseCost = 0, tax = 0, totalAmount = 0;
        if(tax_type){
            tax = formatDecimal((amount*tax_rate)/(100+tax_rate),2);
            expenseCost = formatDecimal(amount - tax,2);
            totalAmount = formatDecimal(amount);
        }else
        {
            tax = formatDecimal((amount*tax_rate)/100,2);
            expenseCost = formatDecimal(amount);
            totalAmount = formatDecimal(expenseCost + tax);
        }
        $('#expenseCost').val(expenseCost);
        $('#expenseShow').html(formatMoney(expenseCost));
        $('#tax').val(tax);
        $('#taxShow').html(formatMoney(tax));
        $('#total').val(totalAmount);
        $('#totalShow').html(formatMoney(totalAmount));
    }
</script>
