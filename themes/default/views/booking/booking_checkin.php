<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open(AUTHOR_URL."booking/getcheckin/".$id, 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden("hotel_id",$sel_person->hotel_id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-hotel"></i>CheckIn</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$sel_person->image['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header">Booking Id = <?=$sel_person->order_id?></h3>
                        <h3 class="header"><?=$sel_person->hotel_name?></h3>
                        <address>
                            <?=$sel_person->addrs?><br>
                            <?=$sel_person->cityName . ", " .  $sel_person->stateName . ", Pin - " . $sel_person->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$sel_person->contact?>
                        </address>
                        <h5 class="header">Due Amount = <?=$sel_person->gross_amount-$sel_person->total_pay_amount?></h5>
                        <h5 class="header">Booking Date = <?=$sel_person->from_date." To ".$sel_person->to_date?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="header">
                    Booking For : <?="$sel_person->first_name $sel_person->last_name"?>
                </h3>
                <address>
                    <?=$sel_person->address?><br>
                    <?=$sel_person->cityName . ", " .  $sel_person->stateName . ", Pin - " . $sel_person->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$sel_person->phone?>
                </address>
            </div>
            <div class="col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">CheckIn Detail</h4>
                        <div class="col-sm-4" style="float: right;">
                            <input type="text" name="checkin_date" class="datetime form-control" id="" placeholder="CheckIn Date" autocomplete="off" require>
                        </div>
                    </div>
                    <table class="table table-responsive">
                        <tr>
                            <thead>
                                <th>Name</th>                
                                <th>Age</th>
                                <th>Contact</th>
                                <th>ID Type</th>
                                <th>ID No</th>
                            </thead>
                            <?php
                                for ($i=0;$i<$sel_person->total_person; $i++) {
                            ?>
                                <tr>
                                    <td><input type="text" name="name[]" id="" class="form-control" placeholder="Enter Person Name" autocomplete="off"></td>
                                    <td><input type="text" name="age[]" id="" class="form-control" placeholder="Enter Person Age" autocomplete="off"></td>
                                    <td><input type="text" name="contact[]" id="" class="form-control" placeholder="Enter Person Contact" autocomplete="off"></td>
                                    <td><input type="text" name="id_type[]" id="" class="form-control" placeholder="Enter Person ID Type" autocomplete="off"></td>
                                    <td><input type="text" name="id_no[]" id="" class="form-control" placeholder="Enter Person ID Number" autocomplete="off"></td>
                                </tr>
                            <?php
                                }
                            ?>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-lg-12 clearfix">
                <button type="submit" class="btn btn-primary pull-right">CheclIn</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>