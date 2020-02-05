<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog" style="padding-top: 1.92%;">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Create Bed</h4>
            <h4 class="modal-title" id="myModalLabel"></h4>
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open(AUTHOR_URL."hotel/update-bed/".$id, $attrib); 
            echo form_hidden("id",$id);
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <?php echo lang('Bed Name', 'bed_name'); ?>
                        <div class="controls">
                            <?php echo form_input("bed_name",$sel_bed->bed_name,"class='form-control' required autocomplete='off'");?>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('forward', 'Update', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>