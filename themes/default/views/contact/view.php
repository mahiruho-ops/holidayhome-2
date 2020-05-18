<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Query View</h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
        <?php
            foreach ($sel_msgs as $sel_msgs_key => $sel_msgs_value) {
        ?>
        <div class="col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading mainbg"><?=$sel_msgs_value->first_name.' '.$sel_msgs_value->last_name.', '.date('D, d M, Y h:i A',strtotime($sel_msgs_value->create_date))?></div>
              <div class="panel-body">
                <?=$sel_msgs_value->query?><br>
                <?php
                    if(!empty($sel_msgs_value->upd_file)){
                ?>
                    <a href="<?=base_url('assets/uploads/user_query_image/'.$sel_msgs_value->upd_file)?>" download>Download Attachment</a>
                <?php
                    }
                ?>
              </div>
            </div>
          </div>
        <?php
            }
        ?>
        </div>
        
    </div>
</div>