<section class="search-section hidden-md hidden-lg">
<div class="container boking-inner">
    <div class="row">
        <div class="col-sm-12">
            <div id="search-panel" class="panel">
                <div class="panel-heading">
                    <!-- <ul class="nav nav-tabs">
                        <li class="active"><a href="#tab2default" data-toggle="tab"> <i class="flaticon-cabin"></i>Search Hotel</a></li>
                        
                    </ul> -->
                    <!-- <input type="text" class="form-control" readonly data-target="#collapse-search-form" data-toggle="collapse"> -->
                    <div class="btn-group btn-group-justified">
                        <div class="btn-group">
                            <button type="button" class="btn thm-btn" id="searchString-opener"><?=set_value_get("searchString",get_cookie("searchString"))?></button>
                        </div>
                        <div class="btn-group">
                            <button type="button" class="btn thm-btn" id="daterange-opener" ><?=set_value_get("daterange",get_cookie('mcs_daterange'))?></button>
                        </div>
                    </div>

                </div>
                <div class="panel-body collapse" id="collapse-search-form">
                    <button type="button" class="close" data-target="#collapse-search-form" data-toggle="collapse">&times;</button>
                    <div class="clearfix"></div>
                     <?php echo form_open('hotel', 'data-toggle = "validator" method="GET"'); 
                                $arr = array(
                                    "city"=>set_value_get("city",get_cookie("city")),
                                    "state"=>set_value_get("state",get_cookie("state")),
                                    "hotel_id"=>set_value_get("hotel_id",empty(get_cookie("hotel_id"))?"":get_cookie("hotel_id"))
                                );
                                // var_dump($arr);die();
                                echo form_hidden($arr);
                                echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>set_value_get("checkin",get_cookie("checkin")),"type"=>"hidden"));
                                echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>set_value_get("checkout",get_cookie("checkout")),"type"=>"hidden"));
                            ?>
                                <div class="row">
                                    <div class="col-xs-12 col-sm-9">
                                        <div class="row panel-margin">
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Search </label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control locationAutoComplete" autofocus onclick="$(this).select();" placeholder="Search by location, or hotel" id="searchString-sm" name="searchString" value="<?=set_value_get("searchString",get_cookie("searchString"))?>"/>
                                                    <label class="glyphicon fa fa-search"  title="email"></label>
                                                </div>
                                            </div>
                                            
                                            <div class=" col-sm-6 panel-padding">
                                                <label>Arrival</label>
                                                <div class="icon-addon">
                                                    <input type="text" class="form-control daterange" name="daterange" id="daterange-sm" value="<?=set_value_get("daterange",get_cookie('mcs_daterange'))?>" autocomplete="off" data-disable-touch-keyboard/>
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
</section>