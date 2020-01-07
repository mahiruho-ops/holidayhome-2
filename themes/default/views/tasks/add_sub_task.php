<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog modal-sm">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Task #<?=$task->file_id?></h4>
        </div>
        <?php
        	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
        	echo form_open("tasks/add_sub_task", $attrib); 
            echo form_hidden('task_id',$task_id);
    	?>
        <div class="modal-body">
            

            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <?php echo lang('No. of Subtask', 'subtask_count'); ?>
                        <div class="controls">
                        	<?php
                                $data = array(
                                    'name' => 'subtask_count',
                                    'id'   => 'subtask_count',
                                    'class'=> 'form-control',
                                    'type' => 'number',
                                    'value'=> 1,
                                    'required'=>"required",
                                    'min'=>"1"
                                );             
                                echo form_input($data);
                        	?>
                        </div>
                    </div>
                </div>
                
            </div>

            

        </div>
        <div class="modal-footer">
            <?php echo form_submit('add', 'Add', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>