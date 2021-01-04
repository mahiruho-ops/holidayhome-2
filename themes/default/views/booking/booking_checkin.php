<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open("", 'id="action-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden("hotel_id",$sel_person->hotel_id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><?=date("D, d M Y, h:i A",strtotime($sel_person->from_date))." To ".date("D, d M Y, h:i A",strtotime($sel_person->to_date))?></h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-md-6">
                <div class="row">
                    <div class="col-md-2">
                        <img class="img-thumbnail" src = "<?=base_url('assets/uploads/hotel_image/').$sel_person->image['image']?>"/>
                    </div>
                    <div class="col-md-10">
                        <h3 class="header"><?=$sel_person->hotel_name?></h3>
                        <address>
                            <?=$sel_person->addrs?><br>
                            <?=$sel_person->city . ", " .  $sel_person->state . ", Pin - " . $sel_person->pin_code?><br>
                            <abbr title="Phone">P:</abbr> <?=$sel_person->contact?>
                        </address>
                       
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
                        <h4 class="panel-title">Check in Detail</h4>
                    
                    </div>
                    <div class="panel-body">
                        <div class="form-row">
                            <div class="col-sm-4">
                                <div class="form-group">
                                    <input type="text" name="checkin_date" class="form-control" id="checkin_date" placeholder="Check-in Date" autocomplete="off" value="<?=set_value('checkin_date')?>" required>
                                </div>
                            </div>    
                        </div>
                    </div>
                    <table class="table table-responsive">
                        <tr>
                            <thead>
                                <th></th>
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
                                    <td width="45px"><input type="checkbox" data-gcheck=".checkin-details<?=$i?>"></td>
                                    <td><div class="form-group"><input type="text" name="checkin[<?=$i?>][name]" id="checkin-name<?=$i?>" class="checkin-details<?=$i?> form-control" disabled placeholder="Enter Person Name" autocomplete="off" required></div></td>
                                    <td><div class="form-group"><input type="text" name="checkin[<?=$i?>][age]" id="checkin-age<?=$i?>" class="checkin-details<?=$i?> form-control text-right" disabled placeholder="Enter Person Age" autocomplete="off" required></div></td>
                                    <td><div class="form-group"><input type="text" name="checkin[<?=$i?>][contact]" id="checkin-contact<?=$i?>" class="checkin-details<?=$i?> form-control text-right" disabled placeholder="Enter Person Contact" autocomplete="off" required></div></td>
                                    <td><div class="form-group"><input type="text" name="checkin[<?=$i?>][id_type]" id="checkin-idtype<?=$i?>" class="checkin-details<?=$i?> form-control" disabled placeholder="Enter Person ID Type" autocomplete="off" required></div></td>
                                    <td><div class="form-group"><input type="text" name="checkin[<?=$i?>][id_no]" id="checkin-id<?=$i?>" class="checkin-details<?=$i?> form-control" disabled placeholder="Enter Person ID Number" autocomplete="off" required></div></td>
                                </tr>
                            <?php
                                }
                            ?>
                        </tr>
                    </table>
                </div>
            </div>
            <div class="col-lg-12 clearfix">
                <button type="submit" class="btn btn-primary ">Check in</button>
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

    $('#checkin_date').datetimepicker({format: site.dateFormats.js_ldate, fontAwesome: true, language: 'sma', weekStart: 1, todayBtn: 1, autoclose: 1, todayHighlight: 1, startView: 2, forceParse: 0,startDate:new Date("<?=$sel_person->from_date?>"),endDate:new Date("<?=$sel_person->to_date?>")});
    // $("#checkin_date").change(function(){

    //     var hotel_check_in =dt($(this).val());
    //     var check_in_time = "<?=$sel_person->from_date?>";
    //     var check_out_time = "<?=$sel_person->to_date?>";
    //     $.ajax({
    //         url : '<?=base_url('Ajax/get_date_time_compare')?>',
    //         type : 'post',
    //         data : {hotel_check_in : hotel_check_in, check_in_time : check_in_time,check_out_time:check_out_time,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
    //         success : function(result) {
    //             if(result.trim()=='0'){
    //                 $("#checkin_date").val("");
    //                 toastr.error("Invalid check in time!");
    //             }
    //         }
    //     });
    // });
});
</script>