<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open(AUTHOR_URL."booking/getcheckin/", 'id="action-form" data-toggle = "validator"');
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
                            <?=$sel_person->city . ", " .  $sel_person->state . ", Pin - " . $sel_person->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$sel_person->contact?>
                        </address>
                        <h5 class="header">Due Amount = <?=$sel_person->gross_amount-$sel_person->total_pay_amount?></h5>
                        <h5 class="header">Booking Date = <?=date("D, d M Y, h:i A",strtotime($sel_person->from_date))." To ".date("D, d M Y, h:i A",strtotime($sel_person->to_date))?></h5>
                    </div>
                </div>
            </div>
            <div class="col-md-6">
                <h3 class="header">
                    Booking For : <?="$sel_person->first_name $sel_person->last_name"?>
                </h3>
                <address>
                    <?=$sel_person->address?><br>
                    <?=$sel_person->DistrictName . ", " .  $sel_person->StateName . ", Pin - " . $sel_person->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$sel_person->phone?>
                </address>
            </div>
            <div class="col-sm-12">
                <div class="panel panel-default">
                    <div class="panel-heading">
                        <h4 class="panel-title">Check-in Detail</h4>
                    
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <input type="text" name="checkin_date" class="datetime form-control" id="checkin_date" placeholder="Check-in Date" autocomplete="off" required>
                                </div>
                            </div>    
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
                                    <td><input type="text" name="age[]" id="" class="form-control text-right" placeholder="Enter Person Age" autocomplete="off"></td>
                                    <td><input type="text" name="contact[]" id="" class="form-control text-right" placeholder="Enter Person Contact" autocomplete="off"></td>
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
                <button type="submit" class="btn btn-primary ">Check In</button>
            </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<script>
function dt(date){
    var myArray = {"Jan": '01', "Feb": '02' ,"Mar": '03', "Apr": '04', "May": '05', "Jun": '06', "Jul": '07', "Aug": '08', "Sep": '09', "Oct": '10', "Nov": '11', "Dec": '12' };
    var split_date = date.split(" ");
    var day = split_date[1];
    if(parseInt(day)<10){
        day = "0"+day;
    }
    var split_month = split_date[2].split(",");
    var month = myArray[split_month[0]];
    var year = split_date[3];
    var time = split_date[4];
    var format_date = year+"-"+month+"-"+day+" "+time+":00";
    return format_date;
}
$(document).ready(function(){

    $("#checkin_date").change(function(){

        var hotel_check_in =dt($(this).val());
        var check_in_time = "<?=$sel_person->from_date?>";
        var check_out_time = "<?=$sel_person->to_date?>";
        $.ajax({
            url : '<?=base_url('Ajax/get_date_time_compare')?>',
            type : 'post',
            data : {hotel_check_in : hotel_check_in, check_in_time : check_in_time,check_out_time:check_out_time,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success : function(result) {
                if(result.trim()=='0'){
                    $("#checkin_date").val("");
                    toastr.error("You can't enter Check_In Date before Booking DateTime and after Booking DateTime !");
                }
            }
        });
    });
});
</script>