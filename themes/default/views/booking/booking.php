<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
    <?php
        echo form_open(AUTHOR_URL.'booking/search', 'id="search-form" data-toggle = "validator"');
        $arr = array(
            "city"=>set_value("city"),
            "state"=>set_value("state"),
            "hotel_id"=>set_value("hotel_id")
        );
        echo form_hidden($arr);
        
        echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>set_value("checkin"),"type"=>"hidden"));
        echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>set_value("checkout"),"type"=>"hidden"));
    ?>
        <div class="form-horizontal">
            <div class="form-group">
                <div class="col-sm-6">
                    <input type="text" class="form-control locationAutoComplete" placeholder="Search by location, or hotel" name="searchString" value="<?=set_value("searchString")?>"/>
                </div>
                <div class="col-sm-4">
                    <input type="text" class="form-control daterange" id="daterange"/>
                </div>
                <div class="col-sm-2">
                    <input type="submit" class="btn btn-primary" value="Go"/>
                </div>
            </div>
            
        </div>
    <?= form_close() ?>     
    </div>
</div>
