<?php
    echo form_open(AUTHOR_URL.'booking/checkout_date', 'id="search-form" data-toggle = "validator"');
    echo form_hidden('id',$id);
    echo form_hidden("checkout_date",$checkout_date);
?>
<div class="form-horizontal">
    <div class="form-group">
        <div class="col-sm-4">
            <input type="text" class="form-control datetime checkout_dates" name="checkout_date" value="<?=$this->sma->hrld($checkout_date)?>" id="checkout_date " placeholder="Select Checkout Date" autocomplete="off" required/>
        </div>
        <div class="col-sm-2">
            <input type="submit" id="submit_button" class="btn btn-primary" value="Go"/>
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
$(document).on('change',".checkout_dates",function(){
    var let_hotle_check_out = $(this).val();
    var hotel_check_out =dt($(this).val());
    var exp_hotel_check_out = hotel_check_out.split(" ");
    var hotel_check_out_date = exp_hotel_check_out[0];
    var hotel_check_out_time = exp_hotel_check_out[1];


    var check_in_time = "<?=$booking->from_date?>";
    var exp_check_in_time = check_in_time.split(" ");
    var check_in_time_date = exp_check_in_time[0];
    var check_in_time_time = exp_check_in_time[1];
    if(hotel_check_out_date>=check_in_time_date){
        if(hotel_check_out_date==check_in_time_date){
            if(hotel_check_out_time>=check_in_time_time){
                $("#submit_button").attr('disabled',false);
            }else{
                $(".checkout_dates").val("");
                $("#submit_button").attr('disabled',true);
                toastr.error("You can't enter Check_Out Date before Booking DateTime !");
            }           
        }
    }else{
        $(".checkout_dates").val("");
        $("#submit_button").attr('disabled',true);
        toastr.error("You can't enter Check_Out Date before Booking DateTime !");
    }
});
</script>