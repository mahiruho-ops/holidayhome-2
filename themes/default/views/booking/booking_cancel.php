<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog" style="padding-top: 1.92%;">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Booking Cancel</h4>
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open(AUTHOR_URL."booking/cancel/".$id); 
            echo form_hidden('id',$id);
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <h2>Are you sure! You want to cancel this booking.</h2>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('submit', 'Cancel', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>