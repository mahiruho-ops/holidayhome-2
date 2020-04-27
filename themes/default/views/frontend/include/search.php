<div class="container boking-inner">
    <div class="row">
        <div class="col-sm-12">
            <div id="search-panel" class="panel">
                <div class="panel-heading">
                    <!-- <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab2default" data-toggle="tab"> <i class="flaticon-cabin"></i>Search Hotel</a></li>
                        
                    </ul> -->

                </div>
                <div class="panel-body">
                     <?php echo form_open('hotel', 'id="action-form" data-toggle = "validator" method="GET"'); 
                                $arr = array(
                                    "city"=>get_cookie("mcs_city"),
                                    "state"=>get_cookie("mcs_state"),
                                    "hotel_id"=>empty(get_cookie("mcs_hotel_id"))?"":get_cookie("mcs_hotel_id")
                                );
                                // var_dump($arr);die();
                                echo form_hidden($arr);
                                echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>get_cookie("mcs_checkin"),"type"=>"hidden"));
                                echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>get_cookie("mcs_checkout"),"type"=>"hidden"));
                            ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-9">
                                        <div class="row panel-margin">
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Search </label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control locationAutoComplete" autofocus onclick="$(this).select();" placeholder="Search by location, or hotel" name="searchString" value="<?=get_cookie("mcs_searchString")?>"/>
                                                    <label class="glyphicon fa fa-search"  title="email"></label>
                                                </div>
                                            </div>
                                            
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Arrival</label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control daterange" name="daterange" value="<?=get_cookie('mcs_daterange')?>" autocomplete="off" data-disable-touch-keyboard/>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="col-xs-12 col-sm-3">
                                        <button type="submit" value="submit" name="submit" role="button" class="thm-btn">Search &amp; book</button>
                                    </div>
                                </div>
                            <?= form_close() ?>
                    <!-- <div class="tab-content">
                    
                        <div class="tab-pane fade in active" id="tab2default">
                           
                        </div>
                    </div> -->
                </div>
            </div>
        </div>
    </div>
</div>