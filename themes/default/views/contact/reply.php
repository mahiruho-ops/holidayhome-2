<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Query List And Reply </h2>
    </div>
    <div class="box-content">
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
        <?php
            echo form_open_multipart(AUTHOR_URL.'query/reply/?id='.urlencode($id).'&token_id='.urlencode($token_id), 'id="action-form" data-toggle = "validator"');
            echo form_hidden('id',$id);
            echo form_hidden('token_id',$token_id);
        ?>
            <div class="col-sm-12">
                <!-- <textarea name="query" id="query" cols="30" rows="10" placeholder="Write Text"></textarea> -->
                <input type="text" name="query" id="query" class="form-control" placeholder="Write Text">
                <br>
                    <input type ="file" name="userfile" />
                <br>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        <?= form_close() ?>
        </div>
        
    </div>
</div>