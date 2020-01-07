<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Add_Task'); ?></h2>
		<!-- <div class="box-icon">
			<ul class="btn-tasks">
				<li class="dropdown">
					<a href="<?= site_url('system_settings/backup_database') ?>">
						<i class="icon fa fa-database"></i>
						<span class="padding-right-10"><?= lang('backup_database'); ?></span>
					</a>
				</li>
			</ul>
		</div> -->
	</div>
	<div class="box-content">
    <div class="row">
      <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>
        <?php
          $attrib = array('data-toggle' => 'validator', 'role' => 'form');
          echo form_open_multipart("tasks/add", $attrib);
        ?>
        <div class="cl-md-12">
          <div class="panel panel-default">
            <div class="panel-heading">Source Info</div>
            <div class="panel-body">
              <div class="col-md-4">
                <div class="form-group">
                  <?=lang("name","s_name")?>
                  <?php echo form_input('s_name', (isset($_POST['s_name']) ? $_POST['s_name'] : ''), 'class="form-control input-tip" id="s_name" required="required" title="Please start typing (min 2 characters) for suggestions" autofocus'); ?>
                </div>
              </div>
              <div class="col-md-4">
                <div class="form-group">
                  <?=lang("Mobile Number","mobile")?>  
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1">+91</span>
                    <?php echo form_input(array('type'=>'tel','name'=>'mobile'), set_value('mobile', ''), 'class="form-control input-tip" maxlength="10" id="mobile" title="Please start typing (min 2 characters) for suggestions"'); ?>
                  </div>
                </div>
              </div>
              
              
              <div class="col-md-4">
                <div class="form-group">
                  <?=lang("Email Address","email")?>  
                  <?php echo form_input(array('type'=>'email','name'=>'email'),(isset($_POST['email']) ? $_POST['email'] : ''), 'class="form-control input-tip" id="email"'); ?>
                </div>
              </div>
            </div>
          </div>

          <div class="panel panel-default">
            <div class="panel-heading">Task Info</div>
            <div class="panel-body">
              <div class="col-md-4 col-lg-2">
                <div class="form-group">
                  <?=lang("Type of letter","letter_type")?> 
                  <div class="input-group">
                    <?php
                    foreach ($dt_types as $dt_type) {
                      $doc_types[$dt_type->code] = $dt_type->type;
                    }
                    ?>
                    <?php echo form_dropdown('letter_type',$doc_types,(isset($_POST['letter_type']) ? $_POST['letter_type'] : ''),'id="letter_type" class="form-control input-tip select" data-placeholder="Select type" required="required"')?> 
                    <?php echo form_hidden('file_id',$file_id)?>
                    <span class="input-group-addon" id="basic-addon1"><?=$file_id?></span>
                  </div>
                </div>
              </div>
              <div class="col-md-4 col-lg-2">
                <div class="form-group">
                  <?=lang("Date of Receipt","date")?>  
                    <?php echo form_input(array('type'=>'text','name'=>'date'), (isset($_POST['date']) ? $_POST['date'] : ''), 'class="form-control input-tip datetime" id="date" title=\'Please follow "DD/MM/YYYY HH:mm" pattern\''); ?>
                  </div>
              </div>
              <div class="col-md-4 col-lg-2">
                <div class="form-group">
                  <?=lang("No. &amp; Date","reference")?>  
                  <?php echo form_input(array('type'=>'text','name'=>'reference'),(isset($_POST['reference']) ? $_POST['reference'] : ''), 'class="form-control input-tip" id="reference"'); ?>
                </div>
              </div>
              <div class="col-md-6 col-lg-6">
                <div class="form-group">
                  <?=lang("Subject","subject")?>
                  <?php echo form_input("subject",isset($_POST['subject'])?$_POST['subject']:'','class="form-control" data-table="tasks" data-field="subject" id="subject"')?>
                </div>
              </div>
            </div>
          </div>

          <div class="panel panel-default">
            <div class="panel-heading">File Info</div>
            <div class="panel-body">
              <div class="col-md-3">
                <div class="form-group">
                  <?=lang("File Type","file_type")?> 
                    <?php echo form_dropdown('file_type',$file_type,(isset($_POST['file_type']) ? $_POST['file_type'] : ''),'id="file_type" class="form-control input-tip select" data-placeholder="Select type" required="required"')?> 
                </div>
              </div>
              <div class="col-md-2">
                <div class="form-group">
                  <?=lang("Attachments","attachments")?>  
                    <?php echo form_input(array('type'=>'number','name'=>'attachments'), (isset($_POST['attachments']) ? $_POST['attachments'] : ''), 'class="form-control input-tip" id="attachments"'); ?>
                </div>
              </div>
              <div class="col-md-7">
                <div class="form-group">
                  <?=lang("Files","files")?> 
                  <input id="files" type="file" multiple="multiple" data-browse-label="<?= lang('browse'); ?>" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                </div>
              </div>
            </div>
          </div>
        </div>
        <!-- Start Submit & Forward -->
        <div id="forward_model" class="modal fade" role="dialog">
            <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
                      </button>
                      <h4 class="modal-title" id="myModalLabel">Forward to another department</h4>
                  </div>
                  <div class="modal-body">
                      <p><?= lang('enter_info'); ?></p>
                      <div class="row">
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <?php echo lang('Department', 'to_department'); ?>
                                  <div class="controls">
                                    <?php
                                      $department_list = array(''=>'Select Department');
                                      if($departments){
                                        foreach ($departments as $department) {
                                          $department_list[$department->id] = $department->name;
                                        }
                                      }
                                      echo form_dropdown('to_department',$department_list,'','class="form-control select" id="to_department" required="required"');
                                    ?>
                                  </div>
                              </div>
                          </div>
                          <div class="col-sm-6">
                              <div class="form-group">
                                  <?php echo lang('Department Member', 'to_user'); ?>
                                  <div class="controls">
                                      <?php
                                      $user_list[''] = 'Select Department First';
                                       echo form_dropdown('to_user',$user_list, '', 'class="form-control select" id="to_user" required="required"'); ?>
                                  </div>
                              </div>
                          </div>
                      </div>
                      <div class="form-group">
                          <?php echo lang('Comment', 'comment'); ?>
                          <div class="controls">
                              <?php echo form_textarea($comment); ?>
                          </div>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <button id="confirm1_model" data-target="#confirm_model" data-toggle="modal" oncontextmenu="return false;" class="btn btn-primary" type="button">Forward</button>
                  </div>
              </div>
            </div>
        </div>
        <!-- End Submit & Forward -->


        <!-- Start Confirm -->
        <div id="confirm_model" class="modal fade" role="dialog">
            <div class="modal-dialog">
              <div class="modal-content">
                  <div class="modal-header">
                      <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
                      </button>
                      <h4 class="modal-title" id="myModalLabel1">Confirmation</h4>
                  </div>
                  <div class="modal-body">
                      <div class="form-group">
                        <h2>Are you sure You want to Submit</h2>
                      </div>
                  </div>
                  <div class="modal-footer">
                      <?php echo form_submit('add_task', $this->lang->line("Yes"), 'id="add_pruchase" class="btn btn-primary" style="padding: 6px 15px; margin:15px 0;"'); ?>
                      <?php echo form_reset('reset','No',' class="btn btn-danger" id="reset_confirm"'); ?>
                  </div>
              </div>
            </div>
        </div>
        <!-- End Confirm -->
        <div class="col-md-12">
          <div class="from-group">
            <button id="confirm_model" data-target="#confirm_model" data-toggle="modal" oncontextmenu="return false;" class="btn btn-primary" type="button">Submit</button>
            <button id="raise_model" data-target="#forward_model" data-toggle="modal" oncontextmenu="return false;" class="btn btn-primary" type="button">Submit &amp; Forward</button>
            <button type="button" class="btn btn-danger" id="reset"><?= lang('reset') ?></button>
          </div>
        </div>
      </div>
      <?php echo form_close(); ?>
    </div>
	</div>
</div>
<script type="text/javascript">
  $(document).ready(function(){
    $('#to_department').change(function(){
      var v = $(this).val();
      if(v)
      {
        $.ajax({
          type : 'get',
          async: false,
          url : "<?= site_url('tasks/getUser')?>/" + v,
          dataType: 'json',
          success : function(data){
            $('#to_user').select2("destroy").empty().select2({minimumResultsForSearch: 7});
                        $.each(data, function () {
                            $("<option />", {value: this.id, text: this.first_name+ ' ' +this.last_name}).appendTo($('#to_user'));                
                        });
                        $('#default_sale_unit').select2('val', v);
                        $('#default_purchase_unit').select2('val', v);
          },
          error: function () {
                        bootbox.alert('<?= lang('ajax_error') ?>');
                    }
        });
      } else {
                $('#to_user').select2("destroy").empty();
                $("<option />", {value: '', text: 'Select Department First'}).appendTo($('#to_user'));
                $('#to_user').select2({minimumResultsForSearch: 7}).select2('val', '');
            }
    });
    
  });
  $("#reset_confirm").click(function(){
    $("#confirm_model .close").click();
    location.reload();
  });
</script>