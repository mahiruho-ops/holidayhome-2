<?php defined('BASEPATH') OR exit('No direct script access allowed');

    echo form_open_multipart('', 'id="purchase-form" data-toggle = "validator"');
    echo form_hidden('id',$purchase->id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Purchase #<?=$purchase->invoice_no?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        <div class="row">
            
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="ledger_id">Supplier</label>
                        <?=form_dropdown('ledger_id',$suppliers,set_value('ledger_id',$purchase->ledger_id),'class="form-control" required id="ledger_id"')?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="purchase_date">Date</label>
                        <?=form_input('purchase_date',set_value('purchase_date',$this->sma->hrsd($purchase->purchase_date)),'class="form-control date" required id="purchase_date"')?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="reference_no">Reference No</label>
                        <?=form_input('reference_no',set_value('reference_no',$purchase->reference_no),'class="form-control" id="reference_no"')?>
                    </div>
                </div>
        </div>
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <input type="text" class="form-control autocomplete" id="add_item" placeholder="Select item">
                </div>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-bordered" id="purchaseTable">
                <thead>
                    <tr>
                        <th class="col-sm-3">Item</th>
                        <th class="col-sm-1">Qty.</th>
                        <th class="col-sm-2">Rate</th>
                        <th class="col-sm-1">GST(%)</th>
                        <th class="col-sm-2">Tax</th>
                        <th class="col-sm-2">Subtotal</th>
                        <th class="col-xs-1" style="min-width:30px; width: -1px; text-align: center;"><i class="fa fa-times"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        $total_qty = 0;
                        if(isset($_POST['item']) && count($_POST['item']) > 0)
                        {
                            foreach ($_POST['item'] as $key => $value) {
                            ?>
                            <tr>
                            <td><input type="hidden" name="item[<?=$key?>][id]" value='<?=$value['id']?>'/>
                                <input type="hidden" name="item[<?=$key?>][name]" value='<?=$value['name']?>'/>
                                <strong><?=$value['name']?></strong></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][qty]" value="<?=$value['qty']?>" class="form-control text-right item_qty" required min="1"></div></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][rate]" value="<?=$value['rate']?>" class="form-control text-right item_rate" required min="0"></div></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][gst]" value="<?=$value['gst']?>" class="form-control text-right item_gst" required min="0"></div></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][tax]" value="<?=$value['tax']?>" class="form-control text-right item_tax" required min="0"><span class="tax_value"><?=$this->sma->formatMoney($value['tax'])?></span></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][subtotal]" value="<?=$value['subtotal']?>" class="form-control text-right item_subtotal" required min="0"><span class="subtotal_value"><?=$this->sma->formatMoney($value['subtotal'])?></span></td>
                            <td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>
                            </tr>
                            <?php
                            }
                        }
                        elseif (isset($purchase->items) && count($purchase->items) > 0) {
                            $tmstmp = time();
                            $i = 1;
                            foreach ($purchase->items as $key => $value) {
                                $key = $tmstmp + $i;
                                $i++;
                                $value = (array)$value;
                            ?>
                            <tr>
                            <td><input type="hidden" name="item[<?=$key?>][id]" value='<?=$value['item_id']?>'/>
                                <input type="hidden" name="item[<?=$key?>][name]" value='<?=$value['item_name']?>'/>
                                <strong><?=$value['item_name']?></strong></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][qty]" value="<?=$value['quantity']?>" class="form-control text-right item_qty" required min="1"></div></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][rate]" value="<?=$value['rate']?>" class="form-control text-right item_rate" required min="0"></div></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][gst]" value="<?=$value['gst']?>" class="form-control text-right item_gst" required min="0"></div></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][tax]" value="<?=$value['tax']?>" class="form-control text-right item_tax" required min="0"><span class="tax_value"><?=$this->sma->formatMoney($value['tax'])?></span></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][subtotal]" value="<?=$value['subtotal']?>" class="form-control text-right item_subtotal" required min="0"><span class="subtotal_value"><?=$this->sma->formatMoney($value['subtotal'])?></span></td>
                            <td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>
                            </tr>
                            <?php
                                $total_qty += $value['quantity'];
                            }   
                        }
                    ?>
                </tbody>
                <tfoot>
                    <tr>
                        <td class="text-right"><input type="hidden" name="total_taxable" id="total_taxable" value="<?=set_value('total_taxable',$purchase->total_cost)?>">Total</td>
                        <td class="text-right"><input type="hidden" name="total_qty" id="total_qty" value="<?=set_value('total_qty',$total_qty)?>"><strong id="total_qty_val"><?=set_value('total_qty',$total_qty)?></strong></td>
                        <td colspan="2"></td>
                        <td class="text-right"><input type="hidden" name="total_tax" id="total_tax" value="<?=set_value('total_tax',$purchase->total_tax)?>"><strong id="total_tax_value"><?=$this->sma->formatMoney(set_value('total_tax',$purchase->total_tax)==""?0:set_value('total_tax',$purchase->total_tax))?></strong></td>
                        <td class="text-right"><input type="hidden" name="total" id="total" value="<?=set_value('total',$purchase->total)?>"><strong id="total_subtotal"><?=$this->sma->formatMoney(set_value('total',$purchase->total)==""?0:set_value('total',$purchase->total))?></strong></td>
                        <td></td>
                    </tr>
                </tfoot>
            </table>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-info reset">Reset</button>        
    </div>

</div>
<?= form_close() ?>

<script type="text/javascript">
    $(document).ready(function(){
        $("#add_item").autocomplete({
            // source: 'https://mretailstore.com/purchases/suggestions',
            source: function (request, response) {
                $.ajax({
                    type: 'get',
                    url: 'ajax/itemSuggestion',
                    dataType: "json",
                    data: {
                        term: request.term,
                        
                    },
                    success: function (data) {
                        $(this).removeClass('ui-autocomplete-loading');
                        response(data);
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    //audio_error.play();
                    // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                    //     $('#add_item').focus();
                    // });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    //audio_error.play();
                    // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                    //     $('#add_item').focus();
                    // });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = add_purchase_item(ui.item);
                    if (row)
                        $(this).val('');
                } else {
                    //audio_error.play();
                   // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.');
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
            }
        });

        $('#purchaseTable').on('change','.item_qty,.item_rate,.item_gst',function(){
            calculateTotal();
        });


        $('body').on('click','.remove_row',function(){
            var tr = $(this).closest('tr');
            $.each(tr.find('input[name], select[name]'),function(){
                try{
                    $('#purchase-form').bootstrapValidator('removeField', $(this));
                }
                catch(err)
                {
                    console.log($(this),err);
                }
            });
            tr.remove();
            calculateTotal();
        });
    });

    function add_purchase_item(facility)
    {
        // console.log(facility.row);

        var facility = facility.row;

        var newTr = $("<tr></tr>");
        var row_no = (new Date).getTime();
        var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+facility.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+facility.name+'"/><strong>'+facility.name+'</strong></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][qty]" value="" class="form-control text-right item_qty" required min="1"></div></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][rate]" value="" class="form-control text-right item_rate" required min="0"></div></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][gst]" value="" class="form-control text-right item_gst" required min="0"></div></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][tax]" value="0" class="form-control text-right item_tax" required min="0"><span class="tax_value">0.00</span></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][subtotal]" value="0" class="form-control text-right item_subtotal" required min="0"><span class="subtotal_value">0.00</span></td><td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
        newTr.html(tr_html);
        $("#purchaseTable tbody").append(newTr);
        calculateTotal();
        $.each(newTr.find('input[name], select[name]'),function(){
            $('#purchase-form').bootstrapValidator('addField', $(this))
        });
        return true;
    }

    function  calculateTotal()
    {
        var total_qty=0,total_taxable=0, total_tax=0, total_subtotal=0;
        $.each($('#purchaseTable tbody tr'),function(){
            var tr = $(this);
            var qty = tr.find('.item_qty').val();
            qty = convertToNumber(qty);

            var rate = tr.find('.item_rate').val();
            rate = convertToNumber(rate);

            var gst = tr.find('.item_gst').val();
            gst = convertToNumber(gst);
            var taxable = parseFloat((qty * rate).toFixed(2));
            var tax = parseFloat(((taxable * gst)/100).toFixed(2));
            var subtotal = taxable + tax;
            tr.find('.item_tax').val(tax);
            tr.find('.tax_value').html(currencyFormat(tax));
            tr.find('.item_subtotal').val(subtotal);
            tr.find('.subtotal_value').html(currencyFormat(subtotal));

            total_qty += qty;
            total_taxable += taxable;
            total_tax += tax;
            total_subtotal += subtotal;
        });
        $("#total_taxable").val(total_taxable);
        $("#total_qty").val(total_qty);
        $("#total_qty_val").html(formatNumber(total_qty,2));
        $("#total_tax").val(total_tax);
        $("#total_tax_value").html(currencyFormat(total_tax));
        $("#total").val(total_subtotal);
        $("#total_subtotal").html(currencyFormat(total_subtotal));
    }

    function convertToNumber(x)
    {
        return isNaN(x) || x=="" ? 0  : parseFloat(x);
    }

</script>
