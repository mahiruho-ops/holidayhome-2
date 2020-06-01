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
            <div>
                <?php 
                    echo form_open_multipart('query/reply/?id='.urlencode($id).'&token_id='.urlencode($token_id), 'class="login" data-toggle="validator"');
                    echo form_hidden('id',$id);
                    echo form_hidden('token_id',$token_id); 
                
                    if ($message || $this->session->flashdata('message')) { 
                ?>
                    <div class="alert alert-success">
                        <button data-dismiss="alert" class="close" type="button">×</button>
                        <?= $message ? $message : $this->session->flashdata('message'); ?>
                    </div>
                <?php 
                    } 
                    if ($error || $this->session->flashdata('error')) { 
                ?>
                    <div class="alert alert-danger">
                        <button data-dismiss="alert" class="close" type="button">×</button>
                        <?= $error ? $error : $this->session->flashdata('error'); ?>
                    </div>
                <?php } ?>
                    <div class="form-group">
                        <label></label>
                        <textarea class="form-control" id="query" name="query" placeholder="Your Comment" rows="5"><?=set_value('message')?></textarea>
                    </div>
                    <div class="form-group">
                        <input type ="file" name="userfile" />
                    </div>
                    <button type="submit" class="thm-btn">Submit</button>
                </form>
            </div>
        </div>
    </div>
</section>
</div>
<style>

</style>
<script>
    var b_id="<?=$booking_id?>";
    $(document).ready(function(){
        $('#button_'+b_id).click();
        if(b_id!=''){
            $('html, body').animate({
                scrollTop: $("#panel_"+b_id).offset().top
            }, 2000);
        }
    });
    
</script>