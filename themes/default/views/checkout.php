<?php
    echo form_open(AUTHOR_URL.'booking/checkout_date/'.$id.'/'.strtotime($checkout_date), 'id="search-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden("checkout_date",$checkout_date);
?>
<div class="form-horizontal">
    <div class="form-group">
        <div class="col-sm-4">
            <input type="text" class="form-control datetime" name="checkout_date" value="<?=$this->sma->hrld($checkout_date)?>" id="checkout_date " placeholder="Select Checkout Date" autocomplete="off" required/>
        </div>
        <div class="col-sm-2">
            <input type="submit" class="btn btn-primary" value="Go"/>
        </div>
    </div>
</div>
<?= form_close() ?> 