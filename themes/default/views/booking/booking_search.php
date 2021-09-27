<div class="box">    
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Booking List</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
                    <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                        <li>
                            <input type="hidden" name="sel_val" id="sel_val" value="">
                            <a href="#" id="xls" data-action="export_excel"><i class="fa fa-file-excel-o"></i> <?= lang('export_to_excel') ?></a>
                        </li>
                        <li>
                            <a href="#" id="pdf" data-action="export_pdf"><i class="fa fa-file-pdf-o"></i> <?= lang('export_to_pdf') ?></a>
                        </li>
                    </ul>
                </li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('list_results'); ?></p>
        <div class="row">
            <?=form_open('')?>
            <div class="col-sm-4 col-lg-3">
                <div class="form-group">
                    <label for="">Date Range</label>
                    <input type="text" class="form-control dateRange" name="daterange" value="<?=set_value('daterange',date('D, 01 M, Y').' - '.date('D, t M, Y'))?>" id="daterange"/>
                    <?php
                        echo form_input(array("name"=>"checkin","class"=>"daterange-startdate","value"=>set_value("checkin",date('Y-m-01')),"type"=>"hidden"));
                        echo form_input(array("name"=>"checkout","class"=>"daterange-enddate","value"=>set_value("checkout",date('Y-m-t')),"type"=>"hidden"));
                    ?>
                </div>
            </div>
            <div class="col-sm-4 col-lg-3">
                <div class="form-group">
                    <label for="">Hotel</label>
                    <select name="hotel" id="hotel" class="form-control">
                        <option value="0">All Hotel</option>
                        <?php
                            foreach ($hotels as $key => $value) {
                        ?>
                            <option value="<?=$value->id?>" <?=$this->input->post('hotel')==$value->id?'selected':''?>><?=$value->hotel_name?></option>
                        <?php
                            }
                        ?>
                    </select>
                </div>
            </div>
            <div class="col-sm-4 col-lg-2">
                <button type="submit" class="btn btn-primary" style="margin-top:30px;">Submit</button>
            </div>
            <?=form_close()?>
        </div>

            <?php
                $data['first_date']=$this->input->post('checkin')?$this->input->post('checkin'):date('Y-m-01');
                $data['last_date']=$this->input->post('checkout')?$this->input->post('checkout'):date('Y-m-t');
                $data['hotel_id']=$this->input->post('hotel')?$this->input->post('hotel'):0;
                $this->load->view($this->theme.'booking/booking_list',$data);
            ?>
    </div>
</div>
<script>
$(document).ready(function(){
        var startDate = $(".daterange-startdate");
    var endDate = $(".daterange-enddate");
    if(startDate && startDate.length !=0)
    {
        if(startDate.val() == undefined || startDate.val() == "")
        {
            startDate.val(moment().format("YYYY-MM-DD"));
            endDate.val(moment().add('days', 1).format("YYYY-MM-DD"));
        }
    }
    $('.dateRange').daterangepicker({
        "autoApply": true,
        // "minDate":moment().format("ddd, DD MMM, YYYY"),
        "locale": {
            "format": "ddd, DD MMM, YYYY"
        },
        // "startDate": moment().format("ddd, DD MMM, YYYY"),
        // "endDate": moment().add('days', 1).format("ddd, DD MMM, YYYY")
    }, function(start, end, label) {
        if(startDate && startDate.length !=0)
        {
            startDate.val(start.format('YYYY-MM-DD'));
            endDate.val(end.format('YYYY-MM-DD'));
        }
    });
});
    
</script>