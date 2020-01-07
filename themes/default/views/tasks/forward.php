<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Forward File #<?=$tm->file_id?> to another department</h4>
        </div>
        <?php
        	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
        	echo form_open("tasks/forward", $attrib); 
            echo form_hidden('tm_id',$tm_id);
            echo form_hidden('task_id',$task_id);
    	?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>

            <div class="row">
                <div class="col-sm-6">
                    <div class="form-group">
                        <?php echo lang('Department', 'to_department'); ?>
                        <div class="controls">
                        	<?php
                        		$department_list = array(''=>'Select Department');
	                        	if($departments){
	                        		foreach ($departments as $department) {
	                        			$department_list[$department->id] = $department->name;
	                        		}
	                        	}
                        		echo form_dropdown('to_department',$department_list,$tm->department_id ? $tm->department_id : '','class="form-control select" id="to_department" required="required"');
                        	?>

                            <?php //echo form_input('from_date', '', 'class="form-control datetime" id="from_date" required="required"'); ?>
                        </div>
                    </div>
                </div>
                <div class="col-sm-6">
                    <div class="form-group">
                        <?php echo lang('Department Member', 'to_user'); ?>
                        <div class="controls">
                            <?php
                            // $user_list[''] = 'Select Department First';

                             echo form_dropdown('to_user',$user_list, $tm->to_user_id ? $tm->to_user_id : '', 'class="form-control select" id="to_user" required="required"'); ?>
                        </div>
                    </div>
                </div>
            </div>

            <div class="form-group">
                <?php echo lang('Comment', 'comment'); ?>
                <div class="controls">
                    <?php echo form_textarea($comment); ?>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('forward', 'Forward', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript">
	$(document).ready(function(){
		$('#to_department').change(function(){
			var v = $(this).val();
			if(v)
			{
				$.ajax({
					type : 'get',
					async: false,
					url : "<?= site_url('tasks/getUser')?>/" + v,
					dataType: 'json',
					success : function(data){
						$('#to_user').select2("destroy").empty().select2({minimumResultsForSearch: 7});
                        $.each(data, function () {
                            $("<option />", {value: this.id, text: this.first_name+ ' ' +this.last_name}).appendTo($('#to_user'));
                            
                        });
                        $('#default_sale_unit').select2('val', v);
                        $('#default_purchase_unit').select2('val', v);
					},
					error: function () {
                        bootbox.alert('<?= lang('ajax_error') ?>');
                    }
				});
			} else {
                $('#to_user').select2("destroy").empty();
                $("<option />", {value: '', text: 'Select Department First'}).appendTo($('#to_user'));
                $('#to_user').select2({minimumResultsForSearch: 7}).select2('val', '');
            }
		});
	});
</script>

