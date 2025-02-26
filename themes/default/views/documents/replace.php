<?php defined('BASEPATH') OR exit('No direct script access allowed');

    echo form_open_multipart('', 'id="document-form" data-toggle = "validator"');
    echo form_hidden('id',$doc->id);
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Replace Document</h2>
    </div>
    <div class="box-content">
        <p class="introtext"><?= lang('enter_info'); ?></p>
        
        <div class="row">

            <div class="col-sm-4">
                <div class="form-group">
                    <label for="entry_date">Date</label>
                    <?=form_input('entry_date',set_value('entry_date',$this->sma->hrsd($doc->entry_date)),'class="form-control date-no-future" required id="entry_date" readonly')?>
                </div>
            </div>
            <div class="col-sm-4">
                <div class="form-group">
                    <label for="file_type">File Type</label>
                    <?=form_input('file_type',set_value('file_type',$doc->file_type),'class="form-control" id="file_type"')?>
                </div>
            </div>
            <div class="clearfix"></div>
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="document">Document</label>
                    <input type="file" name="userfile" id="document" class="form-control custom-file-upload">
                </div>
                
            </div>
            
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="note">Note</label>
                    <textarea class="form-control skip" rows="4" name="note" id="note"><?=set_value('note',$doc->note)?></textarea>
                </div>
            </div>
            
            
        </div>
        
       
        <button type="submit" class="btn btn-primary">Submit</button>
        <button type="reset" class="btn btn-info reset">Reset</button>        
    </div>

</div>
<?= form_close() ?>

