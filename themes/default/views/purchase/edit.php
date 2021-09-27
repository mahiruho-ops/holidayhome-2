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
                        <?=form_input('purchase_date',set_value('purchase_date',$this->sma->hrsd($purchase->purchase_date)),'class="form-control date-no-future" required id="purchase_date" readonly')?>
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
                    <tr>
                        <td colspan="4" class="text-right">Shipping & other charges</td>
                        <td colspan="2"><div class="form-group"><input type="text" name="shipping" value="<?=set_value('shipping',$purchase->shipping)?>" class="form-control text-right" min="0"></div></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="4" class="text-right">Discount</td>
                        <td colspan="2"><div class="form-group"><input type="text" name="discount" value="<?=set_value('discount',$purchase->discount)?>" class="form-control text-right"></div></td>
                        <td></td>
                    </tr>
                    <tr>
                        <td colspan="5" class="text-right">Grand Total</td>
                        <td class="text-right"><input type="hidden" name="grand_total" value="<?=set_value('grand_total',$purchase->grand_total)?>" id="grand_total"/><strong id="grand_total_value"><?=$this->sma->formatMoney(set_value('grand_total',$purchase->grand_total)==""?0:set_value('grand_total',$purchase->grand_total))?></strong>
                    </tr>
                </tfoot>
            </table>
        </div>
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-info reset">Reset</button>        
    </div>

</div>
<?= form_close() ?>


