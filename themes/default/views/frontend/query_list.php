<section class="dynamic-inner">
    <div class="container">
        <?php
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
        <table class="table">
            <thead>
                <th>Token Id</th>
                <th>First Name</th>
                <th>Last Name</th>
                <th>Contact</th>
                <th>Create Date</th>
                <th>Update Date</th>
                <th>Status</th>
                <th>Actions</th>
            </thead>
            <tbody>
                <?php
                    foreach ($list_query as $list_query_key => $list_query_value) {
                ?>
                    <tr>
                        <td><?=$list_query_value->token_id?></td>
                        <td><?=$list_query_value->first_name?></td>
                        <td><?=$list_query_value->last_name?></td>
                        <td><?=$list_query_value->contact?></td>
                        <td><?=$list_query_value->create_date?></td>
                        <td><?=$list_query_value->update_date?></td>
                        <td><?=$list_query_value->status?></td>
                        <td>
                            <div class="dropdown">
                                <button type="button" class="btn btn-primary dropdown-toggle" data-toggle="dropdown">
                                    Actions
                                </button>
                                <ul class="dropdown-menu">
                                    <?php
                                        if($list_query_value->status=="Open"){
                                    ?>
                                        <li class="dropdown-item" style="padding:5px;">
                                            <a href=<?=base_url('query/reply/?id='.$this->helper->encrypt_sha1($list_query_value->id,true).'&token_id='.$this->helper->encrypt_sha1($list_query_value->token_id,true))?>>Reply</a>
                                        </li>
                                    <?php
                                        }
                                    ?>
                                    <li class="dropdown-item" style="padding:5px;">
                                        <a href=<?=base_url('query/view/?id='.$this->helper->encrypt_sha1($list_query_value->id,true).'&token_id='.$this->helper->encrypt_sha1($list_query_value->token_id,true))?>>View</a>
                                    </li>
                                </ul>
                            </div>
                        </td>
                    </tr>
                <?php
                    }
                ?>
            </tbody>
        </table>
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