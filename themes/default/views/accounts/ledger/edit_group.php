<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog" >
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Update Ledger Group</h4>
            
        </div>
        <?php
            $attrib = array('data-toggle' => 'validator', 'role' => 'form');
            echo form_open("", $attrib); 
            echo form_hidden('id',$id);
        ?>
        <div class="modal-body">
            <div class="row">
                <div class="col-sm-12">
                    <div class="form-group">
                        <label for="ledger_group_name" class="control-label">Name</label>
                       
                            <?php echo form_input("ledger_group_name",$ledger->ledger_group_name,"class='form-control' id='ledger_group_name' autocomplete='off' required pattern ='^\d*[a-zA-Z\s][a-zA-Z0-9\s]*$'");?>
                    </div>

                    <div class="form-group">
                        <label for="parent_ledger_group_id">Parent Group</label>
                        <?php echo form_dropdown_multilevel("parent_ledger_group_id",$ledger_groups,$ledger->parent_ledger_group_id,'class="form-control" id="parent_ledger_group_id" required')?>
                    </div>
                    <div class="form-group">
                        <label for="classification">Classification</label>
                        <?php
                            $classification = array(
                                'assets'        =>  'Assets',
                                'liabilities'   =>  'Liabilities',
                                'income'        =>  'Income',
                                'expenditure'   =>  'Expenditure'
                            );
                            echo form_dropdown("classification",$classification,$ledger->classification,'class="form-control" id="classification" required');
                        ?>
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
<script type="text/javascript">
    $(document).ready(function(){
        $('#parent_ledger_group_id').change(function(e){
            $("#classification").prop('disabled',$(this).val() != 0);
            if(e.added)
            {
                $("#classification").val($(e.added.element[0]).data('classification')).select2();
            }
        }).change();
    });
</script>