var fcDelay = 200, fcClicks = 0, fcTimer = null, interval =1, hotel_id=0;
$(document).ready(function(){
    var startDate, endDate;
    var currentEvent;
    hotel_id = $("#availibility-hotel").val();
    $("#booking-days").change(function(){
        $('#availbility-calendar').fullCalendar('removeEventSource', site.base_url+'calendar/get_available_rooms?hotel='+hotel_id+'&interval=' + interval);
        interval = $(this).val();
        $('#availbility-calendar').fullCalendar('addEventSource', site.base_url+'calendar/get_available_rooms?hotel='+hotel_id+'&interval=' + interval);  
    });
    $("#availibility_search_button").click(function(){
        $('#availbility-calendar').fullCalendar('removeEventSource', site.base_url+'calendar/get_available_rooms?hotel='+hotel_id+'&interval=' + interval);
        hotel_id = $("#availibility-hotel").val();
        $('#availbility-calendar').fullCalendar('addEventSource', site.base_url+'calendar/get_available_rooms?hotel='+hotel_id+'&interval=' + interval);  
    });
    $('#color').colorpicker();
    // Fullcalendar
    $('#calendar').fullCalendar({
        lang: currentLangCode,
        isRTL: (site.settings.user_rtl == 1 ? true : false),
        eventLimit: true,
        timeFormat: 'H:mm',
        height: 550,
        // timezone: site.settings.timezone, // 'local', 'UTC' or timezone
        ignoreTimezone: false,
        selectable: true,
        selectHelper: true,
        select: function(start, end) {
            startDate = start.format();
            endDate = end.format();
            modal({
                buttons: {
                    add: {
                        id: 'add-event',
                        css: 'btn-primary submit',
                        label: cal_lang.add_event
                    }
                },
                title: start.format("DD-MMM, YYYY"),
                date:startDate
            });
            // $('#current_date').val(startDate);
        },
        header: {
            left: 'prev, next, today',
            center: 'title',
            right: 'today, prevYear, nextYear'
        },
        // Get all events stored in database
        events: site.base_url+'calendar/get_events',
        // Handle Day Click
        // dayClick: function(date, event, view) {
        //     startDate = date.format();
        //     modal({
        //         buttons: {
        //             add: {
        //                 id: 'add-event',
        //                 css: 'btn-primary submit',
        //                 label: cal_lang.add_event
        //             }
        //         },
        //         title: cal_lang.add_event+' (' + date.format() + ')'
        //     });
        // },
        // Event Mouseover
        eventMouseover: function(calEvent, jsEvent, view){
            if (calEvent.description) {
            var tooltip = '<div class="event-tooltip">' + calEvent.description + '</div>';
            $("body").append(tooltip);
            $(this).mouseover(function(e) {
                $(this).css('z-index', 10000);
                $('.event-tooltip').fadeIn('500');
                $('.event-tooltip').fadeTo('10', 1.9);
            }).mousemove(function(e) {
                    $('.event-tooltip').css('top', e.pageY + 10);
                    $('.event-tooltip').css('left', e.pageX + 20);
                });
        }
        },
        eventMouseout: function(calEvent, jsEvent) {
            $(this).css('z-index', 8);
            $('.event-tooltip').remove();
        },
        // Handle Existing Event Click
        eventClick: function(calEvent, jsEvent, view) {
            currentEvent = calEvent;

            if( ! currentEvent.url) {
                modal({
                    buttons: {
                        delete: {
                            id: 'delete-event',
                            css: 'btn-danger pull-left',
                            label: cal_lang.delete
                        },
                        update: {
                            id: 'update-event',
                            css: 'btn-primary submit',
                            label: cal_lang.edit_event
                        }
                    },
                    title: cal_lang.edit_event+' "' + calEvent.title + '"',
                    event: calEvent
                });
            }
        }
    });

     $('#availbility-calendar').fullCalendar({
        lang: currentLangCode,
        isRTL: (site.settings.user_rtl == 1 ? true : false),
        eventLimit: true,
        timeFormat: '',
        height: 550,
        // timezone: site.settings.timezone, // 'local', 'UTC' or timezone
        ignoreTimezone: false,
        selectable: true,
        selectHelper: true,
  //       views: {
  //   basicSevenDay: {
  //     type: 'basic',
  //     duration: { days: (8) },
  //     buttonText: '7 day'
  //   }
  // },
 //defaultView: 'basicWeek',
        select: function(start, end) {
            startDate = start.format();
            endDate = end.format();
            modal({
                buttons: {
                    add: {
                        id: 'add-event',
                        css: 'btn-primary submit',
                        label: cal_lang.add_event
                    }
                },
                title: start.format("DD-MMM, YYYY"),
                date:startDate
            });
            // $('#current_date').val(startDate);
        },
        header: {
            // left: 'prev, next, today',
            //center: 'title',
            right: 'today, prevYear,prev,next,nextYear'
        },
  //        header: {
  //   center: 'agendaFourDay' // buttons for switching between views
  // },
        // Get all events stored in database
        events: site.base_url+'calendar/get_available_rooms?hotel='+hotel_id+'&interval=' + interval,
        // Handle Day Click
        // dayClick: function(date, event, view) {
        //     startDate = date.format();
        //     modal({
        //         buttons: {
        //             add: {
        //                 id: 'add-event',
        //                 css: 'btn-primary submit',
        //                 label: cal_lang.add_event
        //             }
        //         },
        //         title: cal_lang.add_event+' (' + date.format() + ')'
        //     });
        // },
        // Event Mouseover
        eventMouseover: function(calEvent, jsEvent, view){
            if (calEvent.description) {
            var tooltip = '<div class="event-tooltip">' + calEvent.description + '</div>';
            $("body").append(tooltip);
            $(this).mouseover(function(e) {
                $(this).css('z-index', 10000);
                $('.event-tooltip').fadeIn('500');
                $('.event-tooltip').fadeTo('10', 1.9);
            }).mousemove(function(e) {
                    $('.event-tooltip').css('top', e.pageY + 10);
                    $('.event-tooltip').css('left', e.pageX + 20);
                });
        }
        },
        eventMouseout: function(calEvent, jsEvent) {
            $(this).css('z-index', 8);
            $('.event-tooltip').remove();
        },
        // Handle Existing Event Click
        eventClick: function(calEvent, jsEvent, view) {
            currentEvent = calEvent;

            if( ! currentEvent.url) {
                modal({
                    buttons: {
                        delete: {
                            id: 'delete-event',
                            css: 'btn-danger pull-left',
                            label: cal_lang.delete
                        },
                        update: {
                            id: 'update-event',
                            css: 'btn-primary submit',
                            label: cal_lang.edit_event
                        }
                    },
                    title: cal_lang.edit_event+' "' + calEvent.title + '"',
                    event: calEvent
                });
            }
        }
    });

    function modal(data) {

        $('.modal-title').html(data.title);
        $("#current_date").val(data.date);
        $.ajax({
            type: 'get',
            url: site.base_url + 'welcome/getChartData',
            dataType: "json",
            data: {
                date: data.date,
                
            },
            success: function (cdata) {
                console.log(cdata);
                //if(cdata.days.length > 0)
                $('#day-chart').highcharts({
                    chart: {},
                    credits: {enabled: false},
                    title: {text: ''},
                    xAxis: {categories: cdata.days},
                    yAxis: {min: 0, title: "Number",gridLineWidth: 1,tickInterval: 1},
                    tooltip: {
                        shared: true,
                        followPointer: true,
                        formatter: function () {
                            if (this.key) {
                                return '<div class="tooltip-inner hc-tip" style="margin-bottom:0;">' + this.key + '<br><strong>' + Math.floor(this.y) + '</strong> (' + formatNumber(this.percentage) + '%)';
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
                                    borderWidth: 1,
                                    shadow: true,
                                    color:'#87ceeb',
                                    data:cdata.chartData.created
                                },
                                {
                                    type:'column',
                                    name:'Total Received',
                                    borderWidth: 1,
                                    shadow: true,
                                    color:'#FF8C00',
                                    data:cdata.chartData.received
                                },
                                // {
                                //     type:'spline',
                                //     name:'Received & Pending',
                                //     data:[<?php echo implode(', ',$chartData['received_pending'])?>]
                                // },
                                // {
                                //     type:'spline',
                                //     name:'Received & Accepted',
                                //     data:[<?php echo implode(', ',$chartData['received_accepted'])?>]
                                // },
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
                                {
                                    type:'column',
                                    name:'Total Forwarded',
                                    borderWidth: 1,
                                    shadow: true,
                                    color:'#c9c908',
                                    data:cdata.chartData.forwarded
                                },
                                // {
                                //     type:'spline',
                                //     name:'Forwarded & Accepted',
                                //     data:[<?php echo implode(', ',$chartData['forwarded_accepted'])?>]
                                // },
                                {
                                    type:'column',
                                    name:'Closed',
                                    borderWidth: 1,
                                    shadow: true,
                                    color:'#0c510c',
                                    data:cdata.chartData.closed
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
                                {
                                    type: 'pie',
                                    name: 'Received',
                                    data: [
                                        
                                        ['Pending', cdata.chartData.received_pending ? cdata.chartData.received_pending[0] : 0],
                                        ['Accepted', cdata.chartData.received_accepted ? cdata.chartData.received_accepted[0] : 0],
                                        ['Rejected', cdata.chartData.received_rejected ? cdata.chartData.received_rejected[0] : 0],
                                        ['Forwarded', cdata.chartData.received_forwarded ? cdata.chartData.received_forwarded[0] : 0],
                                    ],
                                    colors:['#5b0101','#800080','#006a4e','#c9c908'],
                                    center: [40, 35],
                                    size: 80,
                                    showInLegend: false,
                                    dataLabels: {
                                        enabled: false
                                    }
                                },
                                {
                                    type: 'pie',
                                    name: 'Forwarded',
                                    data: [
                                        
                                        ['Pending', cdata.chartData.forwarded_pending ? cdata.chartData.forwarded_pending[0] : 0],
                                        ['Accepted', cdata.chartData.forwarded_accepted ? cdata.chartData.forwarded_accepted[0]: 0],
                                        ['Rejected', cdata.chartData.forwarded_rejected ? cdata.chartData.forwarded_rejected[0] : 0],
                                        ['Forwarded', cdata.chartData.forwarded_forwarded ? cdata.chartData.forwarded_forwarded[0] : 0],
                                    ],
                                    colors:['#5b0101','#800080','#006a4e','#c9c908'],
                                    center: [450, 35],
                                    size: 80,
                                    showInLegend: false,
                                    dataLabels: {
                                        enabled: false
                                    }
                                }
                                
                            ]
                });
            }
        });
        
        $('.cal_modal').modal('show');
        
    }
    // Handle Click on Add Button
    $('.cal_modal').on('click', '#add-event',  function(e){
        if(validator(['title', 'start'])) {
            var edata = {
                title: $('#title').val(),
                description: $('#description').val(),
                color: $('#color').val(),
                start: $('#start').val(),
                end: $('#end').val(),
            };
            edata[tkname] = tkvalue;
            $.post(site.base_url+'calendar/add_event', edata, function(result){
                $('.cal_modal').modal('hide');
                addAlert(result.msg, (result.error == 1 ? 'danger' : 'success'));
                $('#calendar').fullCalendar("refetchEvents");
            });
        }
    });
    // Handle click on Update Button
    $('.cal_modal').on('click', '#update-event',  function(e){
        if(validator(['title', 'start'])) {
            var edata = {
                id: $('#eid').val(),
                title: $('#title').val(),
                description: $('#description').val(),
                color: $('#color').val(),
                start: $('#start').val(),
                end: $('#end').val(),
            };
            edata[tkname] = tkvalue;
            $.post(site.base_url+'calendar/update_event', edata, function(result){
                $('.cal_modal').modal('hide');
                addAlert(result.msg, (result.error == 1 ? 'danger' : 'success'));
                $('#calendar').fullCalendar("refetchEvents");
            });
        }
    });
    // Handle Click on Delete Button
    $('.cal_modal').on('click', '#delete-event',  function(e){
        $.get(site.base_url+'calendar/delete_event/' + currentEvent._id, function(result){
            $('.cal_modal').modal('hide');
            addAlert(result.msg, (result.error == 1 ? 'danger' : 'success'));
            $('#calendar').fullCalendar("refetchEvents");
        });
    });
    $('#color').on('changeColor', function () {
        $('#event-color-addon').css('background', $(this).val()).css('borderColor', $(this).val());
    });
    $('.cal_modal').on('show.bs.modal', function () {
        $('#event-color-addon').css('background', $('#color').val()).css('borderColor', $('#color').val());
    });
    $('.cal_modal').on('shown.bs.modal', function () {
        $(this).keypress(function(e) {
            if (! $(e.target).hasClass('skip')) {
                if (e.which == '13') {
                    $('.submit').trigger('click');
                }
            }
        });
    });
    $('.cal_modal').on('hidden.bs.modal', function () {
        $('.error').html('');
    });
    // Basic Validation For Inputs
    function validator(elements) {
        var errors = 0;
        $.each(elements, function(index, element){
            if($.trim($('#' + element).val()) == '') errors++;
        });
        if(errors) {
            $('.error').html(cal_lang.event_error);
            return false;
        }
        return true;
    }
    
});
$(".download_report").click(function(){
    var date = $('#current_date').val();
    var split_date=date.split("-");
    var start_date =split_date[2]+"/"+split_date[1]+"/"+split_date[0];
    window.location.href=site.base_url+"reports/get_pdf/pdf/?v=1&start_date="+start_date;
});
