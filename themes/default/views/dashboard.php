<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>

<?php

    // $this->session->userdata('create_right') &&
    // if ($chatData) {
    //     foreach ($chatData as $daily_data) {
    //         $days[] = date('d-M-Y', strtotime($daily_data->days));
    //         $mCreations[] = $daily_data->created;
    //         $mForwards[] = $daily_data->forwarded;
    //         // $mtax2[] = $month_sale->tax2;
    //         // $mpurchases[] = $month_sale->purchases;
    //         // $mtax3[] = $month_sale->ptax;
    //     }
    // }
   
?>
<!-- <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/fullcalendar@5.5.1/main.min.css"> -->
<link href='<?= $assets ?>fullcalendar/css/fullcalendar.min.css' rel='stylesheet' />
<link href='<?= $assets ?>fullcalendar/css/fullcalendar.print.css' rel='stylesheet' media='print' />
<link href="<?= $assets ?>fullcalendar/css/bootstrap-colorpicker.min.css" rel="stylesheet" />

<style>
    .fc th {
        padding: 10px 0px;
        vertical-align: middle;
        background:#F2F2F2;
        width: 14.285%;
    }
    .fc-content {
        cursor: pointer;
    }
    .fc-day-grid-event>.fc-content {
        padding: 4px;
    }

    .fc .fc-center {
        margin-top: 5px;
    }
    .error {
        color: #ac2925;
        margin-bottom: 15px;
    }
    .event-tooltip {
        width:150px;
        background: rgba(0, 0, 0, 0.85);
        color:#FFF;
        padding:10px;
        position:absolute;
        z-index:10001;
        -webkit-border-radius: 4px;
        -moz-border-radius: 4px;
        border-radius: 4px;
        cursor: pointer;
        font-size: 11px;
    }
</style>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-search"></i><span class="break"></span>Search Hotel</h2>
    </div>
    <div class="box-content">
    <?php
        $this->load->view($this->theme . 'search');
    ?>
    </div>
</div>
<!-- <div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-th"></i><span class="break"></span>Today's Booking</h2>
    </div>
    <div class="box-content">
        <?php
            $data['first_date']=$this->input->post('checkin')?$this->input->post('checkin'):date('Y-m-d 00:00:00');
            $data['last_date']=$this->input->post('checkout')?$this->input->post('checkout'):date('Y-m-d 23:59:59');
            $data['hotel_id']=$this->input->post('hotel')?$this->input->post('hotel'):0;
            $this->load->view($this->theme.'booking/booking_list',$data);
        ?>
    </div>
</div>  -->
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-th"></i><span class="break"></span>Booking Calender</h2>
    </div>
    <div class="box-content">
        <div id='calendar'></div>
    </div>
</div> 

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa fa-th"></i><span class="break"></span>Availibility Calender</h2>
    </div>
    <div class="box-content">
        <p>Availbility against booking of <input type="number" style="width:50px" class="text-right" id="booking-days" value="1" min="1" /> night(s)</p>

                <div class="row">
                    <div class="col-md-6">

                    <div class="form-group">
                        <label for="availibility-hotel">Hotel</label>
                        <select class="form-control" id="availibility-hotel">
                            <?php
                                foreach($hotels as $hotel)
                                {
                                ?>
                                <option value="<?=$hotel->id?>"><?=$hotel->hotel_name?></option>
                                <?php
                                }
                            ?>
                        </select>
                    </div>
                    <button type="button" id="availibility_search_button" class="btn btn-sm">Go</button>
                    </div>
                </div>

            

        <div id='availbility-calendar'></div>
    </div>
</div> 
<script src="<?= $assets; ?>js/hc/highcharts.js"></script>
<script type="text/javascript">
    
    $(function(){
        Highcharts.getOptions().colors = Highcharts.map(Highcharts.getOptions().colors, function (color) {
            return {
                radialGradient: {cx: 0.5, cy: 0.3, r: 0.7},
                stops: [[0, color], [1, Highcharts.Color(color).brighten(-0.3).get('rgb')]]
            };
        });
    });
</script>
<?php
if($chartData)
{
?>

<script type="text/javascript">
    $(function () {
        
        $('#cm-chart').highcharts({
            chart: {},
            credits: {enabled: false},
            title: {text: ''},
            xAxis: {categories: <?= json_encode($days); ?>},
            yAxis: {min: 0, title: "Number",gridLineWidth: 1,tickInterval: 1,tickmarkPlacement:'between',},
            tooltip: {
                shared: true,
                followPointer: true,
                formatter: function () {
                    if (this.key) {
                        return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + currencyFormat(this.y) + '</strong> (' + formatNumber(this.percentage) + '%)';
                    } else {
                        var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h2 style="margin-top:0;">' + this.x + '</h2><table class="table table-striped"  style="margin-bottom:0;">';
                        $.each(this.points, function () {
                            s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
                            Math.floor(this.y) + '</b></td></tr>';
                        });
                        s += '</table></div>';
                        return s;
                    }
                },
                useHTML: true, borderWidth: 0, shadow: false, valueDecimals: site.settings.decimals,
                style: {fontSize: '14px', padding: '0', color: '#000000'}
            },
            series: [
                        {
                            type:'column',
                            name:'Created',
                            borderWidth: 0,
                            shadow: true,
                            width:'40',
                            color:'#87ceeb',
                            data:[<?php echo implode(', ',$chartData['created'])?>]
                        },
                        // {
                        //     type:'column',
                        //     name:'Total Received',
                        //     data:[<?php echo implode(', ',$chartData['received'])?>]
                        // },
                        {
                            type:'column',
                            name:'Pending',
                            borderWidth: 0,
                            shadow: true,
                            color:'#5b0101',
                            data:[<?php echo implode(', ',$chartData['received_pending'])?>]
                        },
                        {
                            type:'column',
                            name:'Accepted',
                            borderWidth: 0,
                            shadow: true,
                            color:'#800080',
                            data:[<?php echo implode(', ',$chartData['received_accepted'])?>]
                        },
                        // {
                        //     type:'spline',
                        //     name:'Received & Rejected',
                        //     data:[<?php echo implode(', ',$chartData['received_rejected'])?>]
                        // },
                        // {
                        //     type:'spline',
                        //     name:'Received & Forwarded',
                        //     data:[<?php echo implode(', ',$chartData['received_forwarded'])?>]
                        // },
                        // {
                        //     type:'column',
                        //     name:'Total Forwarded',
                        //     data:[<?php echo implode(', ',$chartData['forwarded'])?>]
                        // },
                        {
                            type:'column',
                            name:'Forwarded',
                            borderWidth: 0,
                            shadow: true,
                            width:40,
                            color:'#c9c908',
                            data:[<?php echo implode(', ',$chartData['forwarded_accepted'])?>]
                        },
                        {
                            type:'column',
                            name:'Closed',
                            borderWidth: 0,
                            shadow: true,
                            color:'#0c510c',
                            data:[<?php echo implode(', ',$chartData['closed'])?>]
                        },
                        // {
                        //     type:'spline',
                        //     name:'Forwarded & Pending',
                        //     data:[<?php echo implode(', ',$chartData['forwarded_pending'])?>]
                        // },
                        
                        // {
                        //     type:'spline',
                        //     name:'Forwarded & Rejected',
                        //     data:[<?php echo implode(', ',$chartData['forwarded_rejected'])?>]
                        // },
                        // {
                        //     type:'spline',
                        //     name:'Forwarded & Forwarded',
                        //     data:[<?php echo implode(', ',$chartData['forwarded_forwarded'])?>]
                        // },
                        
                        
                    ]
        });
    });
</script>
<?php   
}
if($Admin)
{
?>

<script type="text/javascript">
    $(function () {
        
        $('#ov-chart').highcharts({
            chart: {},
            credits: {enabled: false},
            title: {text: ''},
            xAxis: {categories: ['Tasks']},
            yAxis: {min: 0, title: "Number",gridLineWidth: 1,tickInterval: 1},
            // tooltip: {
            //     shared: true,
            //     followPointer: true,
            //     formatter: function () {
            //         if (this.key) {
            //             return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + currencyFormat(this.y) + '</strong> (' + formatNumber(this.percentage) + '%)';
            //         } else {
            //             var s = '<div class="well well-sm hc-tip" style="margin-bottom:0;"><h2 style="margin-top:0;">' + this.x + '</h2><table class="table table-striped"  style="margin-bottom:0;">';
            //             $.each(this.points, function () {
            //                 s += '<tr><td style="color:{series.color};padding:0">' + this.series.name + ': </td><td style="color:{series.color};padding:0;text-align:right;"> <b>' +
            //                 Math.floor(this.y) + '</b></td></tr>';
            //             });
            //             s += '</table></div>';
            //             return s;
            //         }
            //     },
            //     useHTML: true, borderWidth: 0, shadow: false, valueDecimals: site.settings.decimals,
            //     style: {fontSize: '14px', padding: '0', color: '#000000'}
            // },
            series: [
                        {
                            type:'column',
                            name:'Total Tasks',
                            color:'#191970',
                            borderWidth: 1,
                            shadow: true,
                            data:[<?php echo $total_tasks?>]
                        },
                        {
                            type:'column',
                            name:'Not Assigned',
                            color:'#5b0101',
                            borderWidth: 1,
                            shadow: true,
                            data:[<?php echo $not_assigned_tasks?>]
                        },
                        {
                            type:'column',
                            name:'Active Tasks',
                            color:'#c9c908',
                            borderWidth: 1,
                            shadow: true,
                            data:[<?php echo $in_progress_tasks?>]
                        },
                        {
                            type:'column',
                            name:'Close Tasks',
                            color:'#0c510c',
                            borderWidth: 1,
                            shadow: true,
                            data:[<?php echo $closed_tasks?>]
                        },
                        
                    ]
        });
    });
</script>
<?php
}
?>

<script type="text/javascript">
    var currentLangCode = '<?= $cal_lang; ?>', moment_df = '<?= strtoupper($dateFormats['js_sdate']); ?> HH:mm', cal_lang = {},
    tkname = "<?=$this->security->get_csrf_token_name()?>", tkvalue = "<?=$this->security->get_csrf_hash()?>";
    cal_lang['add_event'] = '<?= lang('add_event'); ?>';
    cal_lang['edit_event'] = '<?= lang('edit_event'); ?>';
    cal_lang['delete'] = '<?= lang('delete'); ?>';
    cal_lang['event_error'] = '<?= lang('event_error'); ?>';
</script>
<script src='<?= $assets ?>fullcalendar/js/moment.min.js'></script>
<script src="<?= $assets ?>fullcalendar/js/fullcalendar.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/fullcalendar@5.5.1/main.min.js"></script> -->
<!-- <script src="https://cdn.jsdelivr.net/combine/npm/fullcalendar@5.5.1,npm/fullcalendar@5.5.1/locales-all.min.js"></script> -->
<script src="<?= $assets ?>fullcalendar/js/lang-all.js"></script>
<script src='<?= $assets ?>fullcalendar/js/bootstrap-colorpicker.min.js'></script>
<script src='<?= $assets ?>fullcalendar/js/main.js?v=1.2.2'></script>
