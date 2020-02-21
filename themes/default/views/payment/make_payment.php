<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
    echo form_open_multipart(AUTHOR_URL.'hotel/add', 'id="action-form" data-toggle = "validator"');
?>

<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-building"></i>New Hotel</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        
    </div>
    <div class="row">
        
    </div>
</div>
<?= form_close() ?>

