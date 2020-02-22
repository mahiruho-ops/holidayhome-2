<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-search"></i>Search Hotel</h2>
    </div>
    <div class="box-content">
        <?php
            $this->load->view($this->theme . 'search');
        ?>
        
    </div>
</div>
