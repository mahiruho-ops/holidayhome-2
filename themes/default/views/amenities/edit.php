<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel"><?=$amenity->amenity_name?></h4>
            
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open(AUTHOR_URL."amenities/edit/".$id, $attrib); 
            echo form_hidden("id",$id);
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="amenity_name">Name</label>
                        <?php ?>
                            <?php echo form_input("amenity_name",$amenity->amenity_name,"class='form-control' required autocomplete='off' id='amenity_name'");?>
                        
                    </div>
                    <div class="form-group">
                        <label for="description">Description</label>
                        <?=form_textarea('description',$amenity->description,"class='form-control' id='description'")?>
                    </div>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <?php echo form_submit('update', 'Update', 'class="btn btn-primary"'); ?>
        </div>
    </div>
    <?php echo form_close(); ?>
</div>

<?php 
echo $modal_js;
?>
