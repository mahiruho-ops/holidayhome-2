<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>

<style type="text/css">
.preview-images-zone {
    width: 100%;
    border: 1px solid #ddd;
    min-height: 180px;
    display: flex;
    flex-wrap: wrap;
    padding: 5px 5px 0px 5px;
    position: relative;
    overflow: auto;
}

.preview-images-zone>.preview-image:first-child {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
}

.preview-images-zone>.preview-image {
    height: 185px;
    width: 16.2%;
    position: relative;
    margin-right: 5px;
    float: left;
    margin-bottom: 5px;
}

.preview-images-zone>.preview-image>.image-zone {
    width: 100%;
    height: 100%;
}

.preview-images-zone>.preview-image>.image-zone>img {
    width: 100%;
    height: 100%;
}

.preview-images-zone>.preview-image>.tools-edit-image {
    position: absolute;
    z-index: 100;
    color: #fff;
    bottom: 0;
    width: 100%;
    text-align: center;
    margin-bottom: 10px;
    display: none;
}

.preview-images-zone>.preview-image>.image-cancel {
    font-size: 18px;
    border: 1px solid #fff;
    position: absolute;
    top: 8px;
    right: 0;
    font-weight: bold;
    margin-right: 10px;
    cursor: pointer;
    display: none;
    z-index: 100;
    padding: 1px 5px 5px 5px;
    line-height: 15px;
    border-radius: 50px;
    background: #fff;
}

.preview-image:hover>.image-zone {
    cursor: move;
    opacity: .5;
}

.preview-image:hover>.tools-edit-image,
.preview-image:hover>.image-cancel {
    display: block;
}

.ui-sortable-helper {
    width: 20% !important;
    height: 20% !important;
}
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-building"></i><?=$sel_hotel->hotel_name?></h2>
    </div>
    <div class="box-content">
       
        <div class="row">
            <div class="col-md-4">
                <h3 class="header"><?=$sel_hotel->hotel_name?></h3>
                <address>
                    <?=$sel_hotel->addrs?><br>
                    <?=$sel_hotel->city . ", " .  $sel_hotel->state . ", Pin - " . $sel_hotel->pin_code?><br>
                    <abbr title="Phone">P:</abbr> <?=$sel_hotel->contact?>
                </address>
                <P><strong>Status:</strong> <?=$sel_hotel->status;?></P>
                <P><strong>Check-in:</strong> <?=date('h:i A',strtotime($sel_hotel->checkin_time));?></P>
                <P><strong>Check-out:</strong> <?=date('h:i A',strtotime($sel_hotel->checkout_time));?></P>

            </div>
            <div class="col-md-4">
                <h3 class="header">Description</h3>
                <?=$sel_hotel->description?>
            </div>
            <div class="col-md-4">
                <?php
                    if (count($sel_hotel->hotel_image) <= 1) {
                        foreach($sel_hotel->hotel_image as $key => $value){
                            $value = (array)$value;
                            ?>
                                <img src="<?=base_url('assets/uploads/hotel_image/').$value['image'];?>" class="img-thumbnail" alt="<?=$hotel['hotel_detail']['hotel_name'];?>" style="width:100%; height:200px;">
                            <?php
                        }
                    }else{
                        ?>
                        <div id="myCarousel" class="carousel slide hotel_slider" data-ride="carousel">
                            <!-- Indicators -->
                            

                            <!-- Wrapper for slides -->
                            <div class="carousel-inner">
                                <?php
                                    foreach($sel_hotel->hotel_image as $key => $value){
                                        $value = (array)$value;
                                        ?>
                                        <div class="item <?=($key==0?'active':'')?>">
                                            <img src="<?=base_url('assets/uploads/hotel_image/').$value['image'];?>" style="width:100%">
                                        </div>
                                        <?php
                                    }
                                ?>
                            
                            </div>

                            <!-- Left and right controls -->
                            <a class="left carousel-control" href="#myCarousel" data-slide="prev">
                            <span class="glyphicon glyphicon-chevron-left"></span>
                            <span class="sr-only">Previous</span>
                            </a>
                            <a class="right carousel-control" href="#myCarousel" data-slide="next">
                            <span class="glyphicon glyphicon-chevron-right"></span>
                            <span class="sr-only">Next</span>
                            </a>
                        </div>
                        <?php
                    }
                ?>
            </div>
            
            <div class="col-sm-12">
                <h4>Other Charges &amp; Amenities</h4>
                <hr class="seperator" />
            </div>
            <div class="col-md-6">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Name</th>
                            <th>Charges</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                        if(count($sel_hotel->other_charges) > 0)
                        {
                            foreach ($sel_hotel->other_charges as $other_charge) {
                            ?>
                            <tr>
                                <td><?=$other_charge['name']?></td>
                                <td class="text-right"><?=($other_charge['type']=='flat' ? $this->sma->formatMoney($other_charge['value']) : $other_charge['value'] . '%')?></td>
                            </tr>
                            <?php
                            }
                        }
                        else
                        {
                        ?>
                        <tr>
                            <td colspan="2">No other charges defined for this hotel.</td>
                        </tr>
                        <?php
                        }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-md-6" style="max-height:258px;overflow:auto">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Amenities</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(count($sel_hotel->hotel_amenities) > 0)
                            {
                                foreach($sel_hotel->hotel_amenities as $hotel_amenities_key=>$hotel_amenities_value)
                                {
                        ?>
                        <tr>
                            <td><?=$hotel_amenities_value->amenity_name?> - <?=$hotel_amenities_value->description?></td>
                            
                        </tr>
                        <?php
                                }
                            }else{
                        ?>
                        <tr>
                            <td colspan="2">No amenties created for this hotel.</td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
            </div>
            <div class="col-sm-12">
                <h4>Room Types</h4>
                <hr class="seperator" />
            </div>
            <div class="col-sm-12">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Room Type</th>
                            
                        </tr>
                    </thead>
                    <tbody>
                        <?php
                            if(count($sel_hotel->hotel_room_type) > 0)
                            {
                                foreach($sel_hotel->hotel_room_type as $hotel_room_type_key=>$hotel_room_type_value)
                                {
                        ?>
                        <tr>
                            <td>
                                <?="<strong>$hotel_room_type_value->cat_name</strong> for <strong>$hotel_room_type_value->adult_capacity</strong> adult and <strong>$hotel_room_type_value->child_capacity</strong> children @ Rs. <strong>$hotel_room_type_value->price / Night</strong>";?> 

                            </td>
                            
                        </tr>
                        <?php
                                }
                            }else{
                        ?>
                        <tr>
                            <td>No rooms created for this hotel.</td>
                        </tr>
                        <?php
                            }
                        ?>
                    </tbody>
                </table>
                
            </div>
            <div class="col-md-12" style="max-height:258px;overflow:auto">
                <table class="table table-bordered table-condensed">
                    <thead>
                        <tr>
                            <th>Booking By</th>
                            <th>Booking Date</th>
                            <th>CheckIn Date</th>
                            <th>CheckOut Date</th>
                            <th>Room Type</th>
                            <th>Room No</th>
                            <th>Rate</th>
                            <th>Status</th>
                        </tr>
                        <?php
                        if(count($sel_booking) > 0){
                            foreach ($sel_booking as $sel_booking_key => $sel_booking_value) {
                        
                        ?>
                            <tr>
                                <td><?=$sel_booking_value->user_name?></td>
                                <td><?=date('d-m-Y h:i A',strtotime($sel_booking_value->create_date))?></td>
                                <td><?=date('d-m-Y h:i A',strtotime($sel_booking_value->from_date))?></td>
                                <td><?=date('d-m-Y h:i A',strtotime($sel_booking_value->to_date))?></td>
                                <td><?=$sel_booking_value->category_name?></td>
                                <td class="text-right"><?=$sel_booking_value->room_no?></td>
                                <td class="text-right"><?=$sel_booking_value->rate?></td>
                                <td><?=$sel_booking_value->booking_status?></td>
                            </tr>
                        <?php
                            }
                        }
                        else
                        {
                        ?>
                        <tr>
                            <td colspan="8">No booking made for this hotel.</td>
                        </tr>
                        <?php
                        }
                        ?>
                    </thead>
                    <tbody>
                        
                    </tbody>
                </table>
            </div>
            <div class="col-sm-12">
                <div id="bottom-total" class="well well-sm no-print" style="margin-bottom: 0; margin-top:10px;">
                    
                    <div class="btn-group btn-group-justified">
                        <a href="<?=base_url('admin/hotel/update-hotel?id='. $id)?>" class="btn btn-primary"><i class="fa fa-edit"></i> Update</a>
                        
                        <a href="<?=base_url('admin/hotel/add-room?id='. $id)?>" class="btn btn-success"><i class="fa fa-plus"></i> New Room</a>
                        <a href="<?=base_url('admin/hotel/list-room?id='. $id)?>" class="btn btn-primary"><i class="fa fa-list"></i> Rooms</a>
                    </div>          
                </div>
            </div>
        </div>
        
    </div>
</div>