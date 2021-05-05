<?php defined('BASEPATH') OR exit('No direct script access allowed');
   // echo form_open_multipart('', 'id="document-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Log files</h2>
    </div>
    <div class="box-content">
        <table class="table table-borderd">
            <?php
                if($files && count($files) > 0)
                {
                    foreach ($files as $key => $file) {
                    ?>
                    <tr>
                        <td><?=$key+1?></td>
                        <td><a href="<?=base_url('assets/sync_user_log/'.$file)?>" download><?=$file?></a></td>
                    </tr>
                    <?php
                    }
                }
            ?>        
        </table>
    </div>
</div>

