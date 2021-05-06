<?php defined('BASEPATH') OR exit('No direct script access allowed');
   // echo form_open_multipart('', 'id="document-form" data-toggle = "validator"');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Sync User</h2>
    </div>
    <div class="box-content">
        <div class="row">
            <div class="col-sm-12">
                <div class="form-group">
                    <label for="csv_file">File</label>
                    <!-- <input type="file" name="userfile" id="csv_file" class="form-control custom-file-upload"> -->
                    <input type="file" data-browse-label="<?= lang('browse'); ?>" name="userfile" class="form-control file" data-show-upload="false" data-show-preview="false" id="csv_file" required="required" />
                </div>
                
            </div>
        </div>
        <button type="button" class="btn btn-primary" id="start_sync" onclick="loadFile()">Start</button>
        
        

        <div class="progress" id="progress">
          <div class="progress-bar progress-bar-success" style="width: 0%" id="success-progress">
            
          </div>

          <div class="progress-bar progress-bar-warning progress-bar-striped" style="width: 0%" id="warning-progress">
            
          </div>
          
          <div class="progress-bar progress-bar-danger" style="width: 0%" id="danger-progress">
            
          </div>
        </div>
        <div class="form-group">
            <textarea class="form-control skip" rows="5" readonly="" style="resize: vertical;" id="log-area"></textarea>
            <small id="download_log"></small>
        </div>
        
        
    </div>
</div>
<?php //form_close() ?>

<script>
  async function loadFile() {
    $("#start_sync").prop('disabled',true);
    let file = $("#csv_file")[0].files[0]
    if(file)
    {
        $("#log-area").val("");
        $("#download_log").html("");

        let text = await file.text();
        var arr = text.split("\r\n");
        // console.log(arr);
        // return false;
        if(arr.length > 0)
        {
            var total_task = arr.length + 20;
            $("#success-progress").css("width",'2%').text('Preparing...');
            $.ajax({
                url:'ajax/startSync',
                async:true,
                dataType:'Json',
                success:function(data){
                    // console.log(data);
                    if(data.result)
                    {
                        $("#success-progress").css("width",'10%').text('0/'+arr.length);
                        append_log(data.log);
                        var file_name = data.file_name;
                        var i = 0, j = 0, percentage = 10;
                        var increment = 90/arr.length;
                        var last = false;
                        var row_count = 0;
                        while(i <= arr.length - 1)
                        {

                            j = i+10;
                            if(j > arr.length - 1)
                            {
                                j = arr.length;
                                last = true;
                            }

                            var post_data = arr.slice(i,j);
                            
                            $.ajax({
                                url:'ajax/syncUser',
                                data:{data:post_data,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>",file_name:file_name,last:last},
                                type:'POST',
                                dataType:'Json',
                                async:true,
                                success:function(response)
                                {
                                    $.each(response,function(){
                                        percentage = percentage + increment;
                                        if(this.type != 'end')
                                            $("#success-progress").css('width',percentage + '%').text(++row_count + '/' + arr.length);
                                        append_log(this.log);
                                        if(row_count >= arr.length)
                                        {
                                            $("#start_sync").prop('disabled',false);
                                            $("#download_log").html("<a download href='<?=base_url('assets/sync_user_log/')?>"+file_name+"'>Click here to download log file</a>");
                                        }
                                        // if(this.type =='create')
                                        // {
                                        // }
                                        // else
                                        // {
                                        //     $("#success-progress").css('width',percentage + '%');   
                                        // }
                                    })
                                    // console.log(response);
                                }
                            });

                            //break;

                            i+=10;
                        }
                        //percentage = percentage + 10;
                        // $.ajax({
                        //     url:'ajax/endSync',
                        //     data:{file_name:file_name},
                        //     async:false,
                        //     dataType:'Json',
                        //     success:function(data){
                        //         if(data.result)
                        //         {
                        //             $("#success-progress").css('width',percentage + '%');       
                        //         }else{
                        //             $("#danger-progress").css('width',percentage + '%');       
                        //         }
                        //         console.log(data?"closing Complete":"closing failed");
                        //     }
                        // });
                        
                    }
                    else{

                    }
                }
            });
        }
        
    }
    else
    {
        bootbox.alert("Please select a valid csv file.");
        $("#start_sync").prop('disabled',false);
    }
  }
  function append_log(log)
  {
    $("#log-area").val($("#log-area").val() + log);
  }
</script>