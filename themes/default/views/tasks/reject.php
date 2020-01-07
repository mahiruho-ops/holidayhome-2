<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Reject File #<?=$tm->file_id?></h4>
        </div>
        <?php
        	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
        	echo form_open("tasks/reject", $attrib); 
            echo form_hidden('tm_id',$tm_id);
            echo form_hidden('task_id',$task_id);
    	?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>

           

            <div class="form-group">
                <?php echo lang('Comment', 'comment'); ?>
                <div class="controls">
                    <?php echo form_textarea($comment); ?>
                </div>
            </div>

        </div>
        <div class="modal-footer">
            <?php echo form_submit('reject', 'Reject', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close() ; ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>


