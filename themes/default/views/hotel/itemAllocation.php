<?php defined('BASEPATH') OR exit('No direct script access allowed');

    echo form_open_multipart('', 'id="allocation-form" data-toggle = "validator"');
    echo form_hidden('id',$hotel['id']);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Item allocation in <?=$hotel['hotel_name']?></h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        <div class="row">
            <div class="col-md-6">
                
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$hotel[0]['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$hotel['hotel_name']?></h3>
                        <address>
                            <?=$hotel['addrs']?><br>
                            <?=$hotel['cityName'] . ", " .  $hotel['stateName'] . ", Pin - " . $hotel['pin_code']?><br>
                            <abbr title="Phone">P:</abbr> <?=$hotel['contact']?>
                        </address>
                    </div>
                </div>
            </div>
        </div>
        <div class="row">
            
                
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="allotment_date">Date</label>
                        <?=form_input('allotment_date',set_value('allotment_date'),'class="form-control date-no-future" required id="allotment_date" readonly')?>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="reference_no">Reference No</label>
                        <?=form_input('reference_no',set_value('reference_no'),'class="form-control" id="reference_no"')?>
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
            <table class="table table-bordered" id="allocationTable">
                <thead>
                    <tr>
                        <th class="col-sm-4">Item</th>
                        <th class="col-sm-1">Central Stock</th>
                        <th class="col-sm-1">Hotel Stock</th>
                        <th class="col-sm-1">New Allocation</th>
                        <th class="col-sm-1">New Discard</th>
                        <th class="col-xs-1" style="min-width:30px; width: -1px; text-align: center;"><i class="fa fa-times"></i></th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        if(isset($_POST['item']) && count($_POST['item']) > 0)
                        {
                            foreach ($_POST['item'] as $key => $value) {
                            ?>
                            <tr>
                            <td><input type="hidden" name="item[<?=$key?>][id]" value='<?=$value['id']?>'/>
                                <input type="hidden" name="item[<?=$key?>][name]" value='<?=$value['name']?>'/>
                                <strong><?=$value['name']?></strong></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][central_stock]" value="<?=$value['central_stock']?>" class="form-control text-right item_central_stock"><strong><?=$value['central_stock']?></strong></td>
                            <td class="text-right"><input type="hidden" name="item[<?=$key?>][hotel_stock]" value="<?=$value['hotel_stock']?>" class="form-control text-right item_hotel_stock"><strong><?=$value['hotel_stock']?></strong></td>
                            <td><div class="form-group"><input type="text" name="item[<?=$key?>][new_allocation]" value="<?=$value['new_allocation']?>" class="form-control text-right item_new_allocation" min="0"></div></td>
                            <td class="text-right"><div class="form-group"><input type="text" name="item[<?=$key?>][new_discard]" value="<?=$value['new_discard']?>" class="form-control text-right item_new_discard" min="0"></div></td>
                            
                            <td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>
                            </tr>
                            <?php
                            }
                        }
                    ?>
                </tbody>
                <tfoot>
                   
                    <tr>
                        <td colspan="3" class="text-right">Total</td>
                        <td colspan="1"><input type="hidden" name="total_allocation" value="<?=set_value('total_allocation','0')?>" class="form-control text-right"><strong id="total_allocation"><?=set_value('total_allocation',0)?></strong></td>
                        <td colspan="1"><input type="hidden" name="total_discard" value="<?=set_value('total_discard','0')?>" class="form-control text-right"><strong id="total_discard"><?=set_value('total_discard',0)?></strong></td>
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
    var allocating_hotel = <?=$hotel['id']?>
</script>
