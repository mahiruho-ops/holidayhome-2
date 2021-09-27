<?php
echo form_open_multipart('backup/database_restore');
?>


        <div class="row">
          <div class="col-sm-12 text-center">
            <div class="well center">
                  <h4>Backup your database file and download</h4>
                  <hr>
                <div class="mt-3">
                  <a href="<?=base_url('backup/database_backup');?>" class="btn btn-primary">Downlaod</a>
                </div>
            </div>
          </div>
        </div>
        <?php echo form_close(); ?>
