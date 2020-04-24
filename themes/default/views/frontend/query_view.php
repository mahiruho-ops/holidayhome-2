<section class="dynamic-inner">
    <div class="container">
        <div class="row">
            <div>
            <?php
                foreach ($sel_msgs as $sel_msgs_key => $sel_msgs_value) {
            ?>
                <div class="panel panel-default">
                    <div class="panel-heading"><?=$sel_msgs_value->first_name.' '.$sel_msgs_value->last_name.', '.$sel_msgs_value->create_date?></div>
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
            <?php
                }
            ?>
            </div>
        </div>
    </div>
</section>
</div>