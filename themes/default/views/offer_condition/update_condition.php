<?php defined('BASEPATH') OR exit('No direct script access allowed');

// echo "<pre>";
// print_r($get_offer_room_type);
// die();
?>
    <?php
    echo form_open(AUTHOR_URL.'offer-condition/update-condition/'.$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    // print_r($get_offer_room_type);
    
    // print_r($room_type_value);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-download"></i>Add Offer Condition</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">
                <p class="introtext">
                    <?= lang('enter_info'); ?>
                </p>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_name">Offer Name</label>
                        <input type="text" name="offer_name" id="offer_name" class="form-control" value="<?=set_value('offer_name')?set_value('offer_name'):$get_offer_condition->name?>" placeholder="Enter Offer Name">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_from">Offer From</label>
                        <input type="text" name="offer_from" placeholder="Enter Start Offer Date " id="offer_from" class="form-control datetime" value="<?=set_value('offer_from')?set_value('offer_from'):$this->sma->hrld($get_offer_condition->discount_from)?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_to">Offer To</label>
                        <input type="text" name="offer_to" placeholder="Enter End Offer Date" id="offer_to" class="form-control datetime" value="<?=set_value('offer_to')?set_value('offer_to'):$this->sma->hrld($get_offer_condition->discount_to)?>" autocomplete="off">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="room_type">Room Type</label>
                        <select name="room_type[]" id="room_type" class="form-control" multiple>
                            <?php
                                foreach ($sel_room_type as $sel_room_type_key => $sel_room_type_value) {
                                  echo '<option value="'.$sel_room_type_value->id.'" '.(in_array($sel_room_type_value->id, $get_offer_room_type)?"selected":"").'>'.$sel_room_type_value->name.'</option>';
                                }
                            ?>
                        </select>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_condition">Condition</label>
                        <input type="text" name="offer_condition" id="offer_condition" class="form-control" value="<?=set_value('offer_condition')?set_value('offer_condition'):$get_offer_condition->condition?>" autocomplete="off" placeholder="Enter Offer Condition">
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_amount">Amount</label>
                        <input type="text" name="offer_rate_amount" id="offer_rate_amount" class="form-control" value="<?=set_value('offer_rate_amount')?set_value('offer_rate_amount'):$get_offer_condition->rate_in_amount?>" autocomplete="off" placeholder="Enter Discount Rate in Amount" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_rate_percentage">Percentage</label>
                        <input type="text" name="offer_rate_percentage" id="offer_rate_percentage" class="form-control" value="<?=set_value('offer_rate_percentage')?set_value('offer_rate_percentage'):$get_offer_condition->rate_in_percentage?>" autocomplete="off" placeholder="Enter Discoutn Rate in Percentage" onkeyup="chek_number(this.id)";>
                    </div>
                </div>
                <div class="col-sm-4">
                    <div class="form-group">
                        <label for="offer_status">Offer Status</label>
                        <select name="offer_status" id="offer_status" class="form-control">
                            <option value="0">Select Status</option>
                            <option value="Active" <?=($this->input->post('offer_status') ==  'Active'?'selected':($get_offer_condition->status=='Active'?'selected':''))?>>Active</option>
                            <option value="Deactive"  <?=($this->input->post('offer_status') ==  'Deactive'?'selected':($get_offer_condition->status=='Deactive'?'selected':''))?>>Deactive</option>
                            <option value="coming_soon" <?=($this->input->post('offer_status') ==  'coming_soon'?'selected':($get_offer_condition->status=='coming_soon'?'selected':''))?>>Coming Soon</option>
                        </select>
                    </div>
                </div>
                <div class="col-lg-12">
                  <button type="submit" class="btn btn-primary">sumbit</button>
                </div>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<style type="text/css">
    .display{
      display: block;
    }
    .mar-top{
      margin-top: 30px;
    }
    .col-sm-12 table tbody td{
      text-align: left !important;
    }
</style> 
