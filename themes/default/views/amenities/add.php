<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog" >
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Add New Amenity</h4>
            
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open(AUTHOR_URL."amenities/add", $attrib); 
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="amenity_name" class="control-label">Name</label>
                       
                            <?php echo form_input("amenity_name","","class='form-control' id='amenity_name' autocomplete='off' required");?>

                        
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <input type="text" name="description" id="description" class="form-control">
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('forward', 'Add', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
