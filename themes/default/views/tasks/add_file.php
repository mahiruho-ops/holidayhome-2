<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Add New File in File #<?=$tm->file_id?></h4>
        </div>
        <?php
        	$attrib = array('data-toggle' => 'validator', 'role' => 'form');
        	echo form_open_multipart("tasks/add_file", $attrib); 
            echo form_hidden('tm_id',$tm_id);
            echo form_hidden('task_id',$task_id);
    	?>
        <div class="modal-body">
            <p><?= lang('enter_info'); ?></p>
            <div class="form-group">
                <label for="date">Date of Receipt</label>
                <?php echo form_input(array('type'=>'text','name'=>'date'), (isset($_POST['date']) ? $_POST['date'] : ''), 'class="form-control input-tip datetime" id="date" title=\'Please follow "DD/MM/YYYY HH:mm" pattern\''); ?>
            </div>
            <div class="form-group">
                  <?=lang("No. &amp; Date","reference")?>  
                  <?php echo form_input(array('type'=>'text','name'=>'reference'),(isset($_POST['reference']) ? $_POST['reference'] : ''), 'class="form-control input-tip" id="reference"'); ?>
                </div>
            <div class="form-group">
                <?=lang("File Type","file_type")?> 
                <?php
                    // $file_type = array(
                    //   'letter' => 'Letter',
                    //   'application' => 'Application',
                    //   'promotional_magazine' => 'Promotional Magazine'
                    // );
                ?>
                <?php echo form_dropdown('file_type',$file_type,(isset($_POST['file_type']) ? $_POST['file_type'] : ''),'id="file_type" class="form-control input-tip select" data-placeholder="Select type" required="required"')?> 
            </div>
            <div class="form-group">
                <?=lang("Attachments","attachments")?>  
                <?php echo form_input(array('type'=>'number','name'=>'attachments'), (isset($_POST['attachments']) ? $_POST['attachments'] : ''), 'class="form-control input-tip" id="attachments" min="1" required'); ?>
            </div>
            <div class="form-group">
                <?=lang("Files","files")?> 
                <input id="files" type="file" multiple="multiple" data-browse-label="<?= lang('browse'); ?>" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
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


