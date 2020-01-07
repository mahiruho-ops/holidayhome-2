<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<?php

$v = "";
if ($this->input->post('client_name')) {
    $v .= "&client_name=" . $this->input->post('client_name');
}
if ($this->input->post('task_status')) {
    $v .= "&task_status=" . $this->input->post('task_status');
}
if ($this->input->post('department')) {
    $v .= "&department=" . $this->input->post('department');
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

<script>
  $(document).ready(function () {
        var oTable = $('#trData').dataTable({
            "aaSorting": [[2, "desc"]],
            "aLengthMenu": [[10, 25, 50, 100, -1], [10, 25, 50, 100, "<?= lang('all') ?>"]],
            "iDisplayLength": <?= $Settings->rows_per_page ?>,
            'bProcessing': true, 'bServerSide': true,
            'sAjaxSource': '<?= site_url('reports/getTasksReport/?v=1' . $v) ?>',
            'fnServerData': function (sSource, aoData, fnCallback) {
                aoData.push({
                    "name": "<?= $this->security->get_csrf_token_name() ?>",
                    "value": "<?= $this->security->get_csrf_hash() ?>"
                });
                //console.log(aoData);
                $.ajax({'dataType': 'json', 'type': 'POST', 'url': sSource, 'data': aoData, 'success': fnCallback});
            },
            'fnRowCallback': function (nRow, aData, iDisplayIndex) {
                nRow.className = 'task-row';
                $(nRow).attr('data-task_id',aData[0]).attr('data-tm_id',aData[8]);
                // nRow.className = 'task-row-closed';
                // $(nRow).attr('data-task_id',aData[0]);
                return nRow;
            },
            "aoColumns": [{"mRender":checkbox,"bSortable" : false},null,{"mRender": fld}, null, null,null,null,null],
            "fnFooterCallback": function (nRow, aaData, iStart, iEnd, aiDisplay) {
                var gtotal = 0, paid = 0, balance = 0, tax= 0;
                
            }
        }).fnSetFilteringDelay().dtFilter([
            {column_number: 1, filter_default_label: "[Reg No]", filter_type: "text", data: []},
            {column_number: 2, filter_default_label: "[<?=lang('date');?> (dd-mm-yyyy)]", filter_type: "text", data: []},
            {column_number: 3, filter_default_label: "[Client Name]", filter_type: "text", data: []},
            {column_number: 4, filter_default_label: "[No &amp; Date]", filter_type: "text", data: []},
            {column_number: 5, filter_default_label: "[Subject]", filter_type: "text", data: []},
            {column_number: 6, filter_default_label: "[Status]", filter_type: "text", data: []},
            {column_number: 7, filter_default_label: "[Department or User Name]", filter_type: "text", data: []},
           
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
        <?php if ($this->input->post('client_name')) { ?>
        $('#client').val(<?= $this->input->post('client_name') ?>).select2({
            minimumInputLength: 1,
            data: [],
            allowClear: true,
            initSelection: function (element, callback) {
                $.ajax({
                    type: "get", async: true,
                    url: site.base_url + "tasks/getClient/" + $(element).val(),
                    dataType: "json",
                    success: function (data) {
                        callback(data[0]);
                    }
                });
            },
            ajax: {
                url: site.base_url + "tasks/client_suggestion",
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

        $('#client').val(<?= $this->input->post('client_name') ?>);
        <?php
        }
        else{
        ?>
        $('#client').select2({
               minimumInputLength: 1,
               allowClear: true,
               ajax: {
                url: site.base_url+"tasks/client_suggestion",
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
        

        <?php if ($this->input->post('user')) { ?>
        $('#user').val(<?= $this->input->post('user') ?>).select2({
            minimumInputLength: 1,
            data: [],
            allowClear: true,
            initSelection: function (element, callback) {
                $.ajax({
                    type: "get", async: true,
                    url: site.base_url + "tasks/getUserForReport/" + $(element).val(),
                    dataType: "json",
                    success: function (data) {
                        callback(data[0]);
                    }
                });
            },
            ajax: {
                url: site.base_url + "tasks/user_suggestion",
                dataType: 'json',
                quietMillis: 15,
                
                data: function (term, page) {
                    return {
                        term: term,
                        limit: 10,
                        department : $('#department').val()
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

        $('#user').val(<?= $this->input->post('user') ?>);
        <?php
        }
        else{
        ?>
        $('#user').select2({
               minimumInputLength: 1,
               allowClear: true,
               ajax: {
                url: site.base_url+"tasks/user_suggestion",
                dataType: 'json',
                quietMillis: 15,

                data: function (term, page) {
                    return {
                        term: term,
                        limit: 10,
                        department : $('#department').val()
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
        $('#department').change(function(){
        	$('#user').select2("val", "");
        });
        $('#task_status').change(function(){
        	if($(this).val() == 'closed')
        	{
        		$('#user_type').removeClass('panel-info').addClass('panel-warning').find('.panel-title').text('Closed By');
        	}else{
        		$('#user_type').removeClass('panel-warning').addClass('panel-info').find('.panel-title').text('Owned By');
        	}
        });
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
        <h2 class="blue"><i class="fa-fw fa fa-heart"></i>Task Report <?php
            if ($this->input->post('start_date')) {
                echo "From " . $this->input->post('start_date') . " to " . $this->input->post('end_date');
            }
            ?>
        </h2>

        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" class="toggle_up tip" title="<?= lang('hide_form') ?>">
                        <i class="icon fa fa-toggle-up"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" class="toggle_down tip" title="<?= lang('show_form') ?>">
                        <i class="icon fa fa-toggle-down"></i>
                    </a>
                </li>
            </ul>
        </div>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" id="pdf" data-action="export_pdf" class="tip" title="<?= lang('download_pdf') ?>">
                        <i class="icon fa fa-file-pdf-o"></i>
                    </a>
                </li>
                <li class="dropdown">
                    <a href="#" id="xls" class="tip" title="<?= lang('download_xls') ?>">
                        <i class="icon fa fa-file-excel-o"></i>
                    </a>
                </li>
                <!-- <li class="dropdown">
                    <a href="#" id="image" class="tip" title="<?= lang('save_image') ?>">
                        <i class="icon fa fa-file-picture-o"></i>
                    </a>
                </li> -->
            </ul>
        </div>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-lg-12">

                <p class="introtext"><?= lang('customize_report'); ?></p>

                <div id="form">

                    <?php echo form_open("reports"); ?>
                    <div class="row">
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
                        <div class="col-sm-4">
                            <div class="form-group">
                                <label class="control-label" for="client">Client Name</label>
                                <?php echo form_input('client_name', (isset($_POST['client_name']) ? $_POST['client_name'] : ""), 'class="form-control" id="client" data-placeholder="' . $this->lang->line("select") . ' Client"'); ?>
                            </div>
                        </div>
                        <div class="col-sm-4">
                        	<div class="form-group">
                        		<label class="control-label" for="task_status">Task Status</label>
                        		<?php echo form_dropdown('task_status',array(''=>'All','open'=>'Open','closed'=>'Closed'),(isset($_POST['task_status']) ? $_POST['task_status'] : ''),'class="form-control" id="task_status"');?>
                        	</div>
                        </div>
                    </div>
                    <div class="panel panel-<?=isset($_POST['task_status']) && $_POST['task_status'] == 'closed' ? 'warning' : 'info'?>" id="user_type">
                    	<div class="panel-heading">
                    		<h4 class="panel-title" >
                    			<?php
                    				echo isset($_POST['task_status']) && $_POST['task_status'] == 'closed' ? 'Closed By' : 'Owned By';

                    			?>
                    		</h4>
                    	</div>
                    	<div class="panel-body">
                    		<div class="row">
                    			<div class="col-sm-4">
		                            <div class="form-group">
		                                <label class="control-label" for="department">Department</label>
		                                <?php
		                                	$arr = array(''=>'Select Department');
		                                	if($departments)
		                                	{
		                                		foreach ($departments as $department) {
		                                			$arr[$department->id] = $department->name;
		                                		}
		                                	}
		                                 echo form_dropdown('department',$arr, (isset($_POST['department']) ? $_POST['department'] : ""), 'class="form-control" id="department" data-placeholder="' . $this->lang->line("select") . ' Department"'); ?>
		                            </div>
		                        </div>
		                        <div class="col-sm-4">
		                            <div class="form-group">
		                                <label class="control-label" for="user">User</label>
		                                <?php echo form_input('user', (isset($_POST['user']) ? $_POST['user'] : ""), 'class="form-control" id="user" data-placeholder="' . $this->lang->line("select") . ' User"'); ?>
		                            </div>
		                        </div>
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
<?php
    echo form_open('tasks/task_actions', 'id="action-form"');
?>
                <div class="table-responsive">
                    <table id="trData"
                           class="table table-bordered table-hover table-striped table-condensed reports-table">
                        <thead>
                        <tr>
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkth" type="checkbox" name="check"/>
                            </th>
                            <th>Reg. No.</th>
                            <th>Date of Receipt</th>
                            <th>Client Name</th>
                            <th>No. &amp; Date</th>
                            <th class="col-sm-3">Subject</th>
                            <th class="col-sm-2">Status</th>
                            <th>Owned/Closed By</th>
                        </tr>
                        </thead>
                        <tbody>
                        <tr>
                            <td colspan="8" class="dataTables_empty"><?= lang('loading_data_from_server') ?></td>
                        </tr>
                        </tbody>
                        <tfoot class="dtFilter">
                        <tr class="active">
                            <th style="min-width:30px; width: 30px; text-align: center;">
                                <input class="checkbox checkft" type="checkbox" name="check"/>
                            </th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                            <th></th>
                        </tr>
                        </tfoot>
                    </table>
                </div>
                   <div style="display: none;">
        <input type="hidden" name="form_action" value="" id="form_action"/>
        <?= form_submit('performAction', 'performAction', 'id="action-form-submit"') ?>
    </div>
    <?= form_close() ?>

            </div>
        </div>
    </div>
</div>
<script type="text/javascript" src="<?= $assets ?>js/html2canvas.min.js"></script>
<script type="text/javascript">
    $(document).ready(function () {
        $('#pdf').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/getTasksReport/pdf/?v=1'.$v)?>";
            return false;
        });
        $('#xls').click(function (event) {
            event.preventDefault();
            window.location.href = "<?=site_url('reports/getTasksReport/0/xls/?v=1'.$v)?>";
            return false;
        });
        // $('#image').click(function (event) {
        //     event.preventDefault();
        //     html2canvas($('.box'), {
        //         onrendered: function (canvas) {
        //             var img = canvas.toDataURL()
        //             window.open(img);
        //         }
        //     });
        //     return false;
        // });
    });
</script>