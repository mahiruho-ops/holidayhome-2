<?php defined('BASEPATH') OR exit('No direct script access allowed');

   
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?=ucfirst($doc->orig_name)?></h2>
        <!-- <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" onclick="window.print();return false;"><i class="icon fa fa-print tip" data-placement="left" title="Print"></i></a>
                </li>
                
            </ul>
        </div> -->
    </div>
    <div class="box-content">
        <object data="<?=base_url('assets/uploads/documents/'.$doc->file_name)?>" width="100%" style="height: calc(100vh - 25px);" name="<?=$doc->orig_name?>" type="<?=$doc->file_mime?>">File not supported.</object>
       
        
       
       
        
       

        
        
    </div>
</div>

