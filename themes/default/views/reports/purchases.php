<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('product')) {
    $v .= "&product=" . $this->input->post('product');
}
if ($this->input->post('reference_no')) {
    $v .= "&reference_no=" . $this->input->post('reference_no');
}
if ($this->input->post('supplier')) {
    $v .= "&supplier=" . $this->input->post('supplier');
}
if ($this->input->post('warehouse')) {
    $v .= "&warehouse=" . $this->input->post('warehouse');
}
if ($this->input->post('user')) {
    $v .= "&user=" . $this->input->post('user');
}
if ($this->input->post('start_date')) {
    $v .= "&start_date=" . $this->input->post('start_date');
}
if ($this->input->post('end_date')) {
    $v .= "&end_date=" . $this->input->post('end_date');
}

?>
<script type="text/javascript">
    var taxColumn = <?=count($taxes)?>;
    $(document).ready(function () {
        var oTable = $('#PoRData').dataTable({
            "aaSorting": [[0, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= site_url('reports/getPurchasesReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.id = aData[13 + taxColumn];
                nRow.className = (aData[9 + taxColumn] > 0) ? "purchase_link2" : "purchase_link2 warning";
                return nRow;
            },
            "aoColumns": [{"mRender": fld}, null, null,null, {
                "bSearchable": false,
                "mRender": pqFormat
            },{"bSearchable" : false, "mRender" : tax_calc}, {"bSearchable" : false, "mRender" : tax},
            <?php
            if($taxes)
            {
                foreach ($taxes as $row) {
                    echo '{"mRender": currencyFormat},';
                }
            }
            ?>
            {"mRender": currencyFormat},{
                "mRender": function(x){
                     if (x != null) {
                        return  x == 'y' ?'<span class="row_status label label-danger">Yes</span>' : '<span class="row_status label label-success">No</span>';
                     }
                }
            }, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender": currencyFormat}, {"mRender":row_status}],
            "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var gtotal = 0, paid = 0, balance = 0, tax = 0;
                <?php 
                    if($taxes)
                        echo "var taxTotal = new Array(".count($taxes).");";
                ?>
                //alert(aaData[aiDisplay[0]][4]);
                for (var i = 0; i < aaData.length; i++) {
                     tax += parseFloat(aaData[aiDisplay[i]][7 + taxColumn]);
                     <?php
                        if($taxes)
                        {

                            $i = 0;
                            foreach ($taxes as $row) {
                                echo "taxTotal[".$i."] = taxTotal[".$i."] ? taxTotal[".$i."] + parseFloat(aaData[aiDisplay[i]][7 + ".$i."]) : parseFloat(aaData[aiDisplay[i]][7 + ".$i."]);";
                                $i++;
                            }
                        }
                    ?>
                    gtotal += parseFloat(aaData[aiDisplay[i]][9 + taxColumn]);
                    paid += parseFloat(aaData[aiDisplay[i]][10 + taxColumn]);
                    balance += parseFloat(aaData[aiDisplay[i]][11 + taxColumn]);
                }
                var nCells = nRow.getElementsByTagName('th');
                <?php
                if($taxes)
                {
                    $i = 0;
                    foreach ($taxes as $row) {
                    ?>
                    nCells[7+<?=$i?>].innerHTML = currencyFormat(parseFloat(taxTotal[<?=$i?>]));
                    <?php
                    $i++;
                    }
                }
                ?>
               nCells[7 + taxColumn].innerHTML = currencyFormat(parseFloat(tax));
                nCells[9 + taxColumn].innerHTML = currencyFormat(parseFloat(gtotal));
                nCells[10 + taxColumn].innerHTML = currencyFormat(parseFloat(paid));
                nCells[11 + taxColumn].innerHTML = currencyFormat(parseFloat(balance));
            }
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 0, filter_default_label: "[<?=lang('date');?> (yyyy-mm-dd)]", filter_type: "text", data: []},
            {column_number: 1, filter_default_label: "[<?=lang('ref_no');?>]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('supplier');?>]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[<?=lang('GST_No');?>]", filter_type: "text", data: []},
            //{column_number: 8 + taxColumn, filter_default_label: "[<?=lang("Reverse_Tax");?> (0/1)]", filter_type: "text", data: []},
            {
                        column_number: 8 +taxColumn, select_type: 'select2',
                        select_type_options: {
                            placeholder: '<?=lang('Reverse_Tax');?>',
                            width: '100%',
                            style: 'width:100%;',
                            minimumResultsForSearch: -1,
                            allowClear: true
                        },
                        data: [{value: 'y', label: '<?=lang('Yes');?>'}, {value: 'n', label: '<?=lang('No');?>'}]
                    }, 
            {column_number: 12 + taxColumn, filter_default_label: "[<?=lang('status');?>]", filter_type: "text", data: []},
        ], "footer");
    });
</script>
<script type="text/javascript">
    $(document).ready(function () {
        <?php
            if(empty($v))
            {
            ?>
            $('#form').hide();
            <?php
            }
        ?>
        
        <?php if ($this->input->post('supplier')) { ?>
        $('#supplier_r').val(<?= $this->input->post('supplier') ?>).select2({
            minimumInputLength: 1,
            data: [],
            allowClear: true,
            initSelection: function (element, callback) {
                $.ajax({
                    type: "get", async: false,
                    url: site.base_url + "suppliers/getSupplier1/" + $(element).val(),
                    dataType: "json",
                    success: function (data) {
                        callback(data[0]);
                    }
                });
            },
            ajax: {
                url: site.base_url + "suppliers/suggestions",
                dataType: 'json',
                quietMillis: 15,
                data: function (term, page) {
                    return {
                        term: term,
                        limit: 10
                    };
                },
                results: function (data, page) {
                    if (data.results != null) {
                        return {results: data.results};
                    } else {
                        return {results: [{id: '', text: 'No Match Found'}]};
                    }
                }
            }
        });

        $('#supplier_r').val(<?= $this->input->post('supplier') ?>);
        <?php }
        else{
        ?>
        $('#supplier_r').select2({
               minimumInputLength: 1,
               allowClear: true,
               ajax: {
                url: site.base_url+"suppliers/suggestions",
                dataType: 'json',
                quietMillis: 15,
                data: function (term, page) {
                    return {
                        term: term,
                        limit: 10
                    };
                },
                results: function (data, page) {
                    if(data.results != null) {
                        return { results: data.results };
                    } else {
                        return { results: [{id: '', text: 'No Match Found'}]};
                    }
                }
            }
        });
        <?php
        }
         ?>
        $('.toggle_down').click(function () {
            $("#form").slideDown();
            return false;
        });
        $('.toggle_up').click(function () {
            $("#form").slideUp();
            return false;
        });
    });
</script>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-star"></i><?= lang('purchases_report'); ?> <?php
            if ($this->input->post('start_date')) {
                echo "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
            }
            ?></h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>"><i
                            class="icon fa fa-toggle-up"></i></a></li>
                <li class="dropdown"><a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>"><i
                            class="icon fa fa-toggle-down"></i></a></li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown"><a href="#" id="pdf" class="tip" title="<?= lang('download_pdf') ?>"><i
                            class="icon fa fa-file-pdf-o"></i></a></li>
                <li class="dropdown"><a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>"><i
                            class="icon fa fa-file-excel-o"></i></a></li>
                <li class="dropdown"><a href="#" id="image" class="tip" title="<?= lang('save_image') ?>"><i
                            class="icon fa fa-file-picture-o"></i></a></li>
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?= lang('customize_report'); ?></p>

                <div id="form">

                    <?php echo form_open("reports/purchases"); ?>
                    <div class="row">
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("product", "suggest_product"); ?>
                                <?php echo form_input('sproduct', (isset($_POST['sproduct']) ? $_POST['sproduct'] : ""), 'class="form-control" id="suggest_product"'); ?>
                                <input type="hidden" name="product" value="<?= isset($_POST['product']) ? $_POST['product'] : "" ?>" id="report_product_id"/>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="reference_no"><?= lang("reference_no"); ?></label>
                                <?php echo form_input('reference_no', (isset($_POST['reference_no']) ? $_POST['reference_no'] : ""), 'class="form-control tip" id="reference_no"'); ?>

                            </div>
                        </div>

                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="user"><?= lang("created_by"); ?></label>
                                <?php
                                $us[""] = lang('select').' '.lang('user');
                                foreach ($users as $user) {
                                    $us[$user->id] = $user->first_name . " " . $user->last_name;
                                }
                                echo form_dropdown('user', $us, (isset($_POST['user']) ? $_POST['user'] : ""), 'class="form-control" id="user" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("user") . '"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("supplier", "supplier_r"); ?>
                                <?php echo form_input('supplier', (isset($_POST['supplier']) ? $_POST['supplier'] : ""), 'class="form-control" id="supplier_r" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("supplier") . '"'); ?> </div>
                        </div>
                        <div class="col-sm-4" style="display:none">
                            <div class="form-group">
                                <label class="control-label" for="warehouse"><?= lang("warehouse"); ?></label>
                                <?php
                                $wh[""] = lang('select').' '.lang('warehouse');
                                foreach ($warehouses as $warehouse) {
                                    $wh[$warehouse->id] = $warehouse->name;
                                }
                                echo form_dropdown('warehouse', $wh, (isset($_POST['warehouse']) ? $_POST['warehouse'] : ""), 'class="form-control" id="warehouse" data-placeholder="' . $this->lang->line("select") . " " . $this->lang->line("warehouse") . '"');
                                ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("start_date", "start_date"); ?>
                                <?php echo form_input('start_date', (isset($_POST['start_date']) ? $_POST['start_date'] : ""), 'class="form-control datetime" id="start_date"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                            <div class="form-group">
                                <?= lang("end_date", "end_date"); ?>
                                <?php echo form_input('end_date', (isset($_POST['end_date']) ? $_POST['end_date'] : ""), 'class="form-control datetime" id="end_date"'); ?>
                            </div>
                        </div>
                    </div>
                    <div class="form-group">
                        <div
                            class="controls"> <?php echo form_submit('submit_report', $this->lang->line("submit"), 'class="btn btn-primary"'); ?> </div>
                    </div>
                    <?php echo form_close(); ?>

                </div>
                <div class="clearfix"></div>

                <div class="table-responsive">
                    <table id="PoRData"
                           class="table table-bordered table-hover table-striped table-condensed reports-table">
                        <thead>
                        <tr>
                            <th width="7%"><?= lang("date"); ?></th>
                            <th width="7%"><?= lang("reference_no"); ?></th>
                            
                            <th width="7%"><?= lang("supplier"); ?></th>
                            <th width="7%"><?= lang("GST_No"); ?></th>
                            <th width="11%"><?= lang("Product [HSN] (Qty)"); ?></th>
                            <th width="11%"><?= lang("Tax_Calc")?></th>
                            <th width="7%"><?= lang("tax"); ?></th>
                            <?php
                                if($taxes){
                                    foreach ($taxes as $row) {
                                        echo "<th>GST @ " . $this->sma->formatDecimal($row->tax) . "%</th>";
                                    }
                                }
                            ?>
                            <th width="7%"><?= lang("Total_Tax"); ?></th>
                            <th width="7%"><?= lang("Reverse_Tax"); ?></th>
                            <th width="7%"><?= lang("Payable"); ?></th>
                            <th width="7%"><?= lang("paid"); ?></th>
                            <th width="7%"><?= lang("balance"); ?></th>
                            <th width="8%"><?= lang("status"); ?></th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="<?= 13 + count($taxes)?>;" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                        </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                        <tr class="active">
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th><?= lang("Product [HSN] (Qty)"); ?></th>
                            <th><?= lang("Tax_Calc")?></th>
                            <th><?= lang("tax"); ?></th>
                            <?php
                                if($taxes){
                                    foreach ($taxes as $row) {
                                        echo "<th>GST @ " . $this->sma->formatDecimal($row->tax) . "%</th>";
                                    }
                                }
                            ?>
                            <th><?= lang("Total_Tax"); ?></th>
                            <th></th>
                            <th><?= lang("Payable"); ?></th>
                            <th><?= lang("paid"); ?></th>
                            <th><?= lang("balance"); ?></th>
                            <th></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>

            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#pdf').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/getPurchasesReport/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/getPurchasesReport/0/xls/?v=1'.$v)?>";
            return false;
        });
        $('#image').click(function (event) {
            event.preventDefault();
            html2canvas($('.box'), {
                onrendered: function (canvas) {
                    var img = canvas.toDataURL()
                    window.open(img);
                }
            });
            return false;
        });
    });
</script>