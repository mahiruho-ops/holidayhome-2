<section class="header header-bg-1 hidden-sm hidden-xs">
    <div class="container">
        <div class="row">
            <div class="col-md-8">
                <div class="header-content">
                    <div class="header-content-inner">
                        <h1>Holiday Homes</h1>
                        <p>Find hotels and home at best prices</p>
                        
                    </div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="header-content">
                    <div class="header-content-inner">
                        <img src="<?=base_url('themes/default/assets/frontend/images/Railways_logo.bmp')?>">
                    </div>
                </div>
            </div>

        </div>
    </div>

    </section>

   <div class="container boking-inner">
        <div class="row">
            <div class="col-sm-12">
                <div id="search-panel" class="panel">
                    
                    <div class="panel-body">
                        <?php echo form_open('hotel', 'id="action-form" data-toggle = "validator" method="GET"'); 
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
                                                <input type="text" class="form-control locationAutoComplete" autofocus onclick="$(this).select();" placeholder="Search by location, or hotel" name="searchString" value="<?=set_value_get("searchString",get_cookie("searchString"))?>"/>
                                                <label class="glyphicon fa fa-search"  title="email"></label>
                                            </div>
                                        </div>
                                        
                                        <div class=" col-sm-6 panel-padding">
                                            <label>Arrival</label>
                                            <div class="icon-addon">
                                                <input type="text" class="form-control daterange" name="daterange" value="<?=set_value_get("daterange",get_cookie('mcs_daterange'))?>" autocomplete="off" data-disable-touch-keyboard/>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-xs-12 col-sm-3">
                                    <button type="submit" value="submit" name="submit" role="button" class="thm-btn">Search</button>
                                </div>
                            </div>

                        <?= form_close() ?>
                        
                    </div>
                </div>
            </div>
        </div>
    </div>
