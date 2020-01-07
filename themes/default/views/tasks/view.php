<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('View_Task'); ?></h2>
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
        
        <div class="cl-md-12">
        	<h1 class="print-only text-center">Kamrhati Municipality</h1>
        	<h2 class="print-only text-center">File-Tracking</h2>
        	<h3 class="print-only text-center">Task #<?=$task->file_id?></h3>
          <div class="panel panel-default">
            <div class="panel-heading">Source Info</div>
            <div class="panel-body">
              <?php
              $disabled = ' disabled';
                if($is_created_by_you && $task->status == 'open'){
                  //$attrib = array('data-toggle' => 'validator', 'role' => 'form');
                  echo form_open("tasks/visitor_update");
                  echo form_hidden("task_id",$task_id);
                  echo form_hidden("tm_id",$tm_id);
                  $disabled = '';
                }
              ?>
              <div class="col-md-4 col-sm-4">
                <div class="form-group">
                  <?=lang("name","s_name")?>  
                  <?php echo form_input('s_name', (isset($_POST['s_name']) ? $_POST['s_name'] : $task->name), 'class="form-control input-tip" id="s_name" required="required" title="Please start typing (min 2 characters) for suggestions"' . $disabled); ?>
                </div>
              </div>
              
              <div class="col-md-4 col-sm-4">
                <div class="form-group">
                  <?=lang("Email Address","email")?>  
                  <?php echo form_input(array('type'=>'email','name'=>'email'),(isset($_POST['email']) ? $_POST['email'] : $task->email), 'class="form-control input-tip" id="email" autofocus ' . $disabled); ?>
                </div>
              </div>
              <div class="col-md-4 col-sm-4">
                <div class="form-group">
                  <?=lang("Mobile Number","mobile")?>  
                  <div class="input-group">
                    <span class="input-group-addon" id="basic-addon1">+91</span>
                    <?php echo form_input(array('type'=>'tel','name'=>'mobile'), (isset($_POST['mobile']) ? $_POST['mobile'] : $task->mobile), 'class="form-control input-tip" maxlength="10" id="mobile" title="Please start typing (min 2 characters) for suggestions"' . $disabled); ?>
                  </div>
                </div>
              </div>
              <?php
                if($is_created_by_you && $task->status == 'open'){
                ?>
                  <div class="col-md-12 no-print">
                    <?=form_submit('update','Update','class="btn btn-primary"')?>  
                  </div>
                  <?=form_close();?>  
                <?php
                }
              ?>
              
            </div>
          </div>

          <div class="panel panel-default">
            <div class="panel-heading">Task Info</div>
            <div class="panel-body">
              <?php
              $disabled=" disabled";
              if($is_created_by_you  && $task->status == 'open'){
                //$attrib = array('data-toggle' => 'validator', 'role' => 'form', 'id'=>'task-info');
                echo form_open("tasks/update");
                echo form_hidden("task_id",$task_id);
                // echo form_hidden("tm_id",$tm_id);
                $disabled = "";
              }
              ?>
              <div class="col-md-2 col-sm-4">
                <div class="form-group">
                  <?=lang("Type of letter","letter_type")?> 
                  <div class="input-group">
                    <?php
                    foreach ($dt_types as $dt_type) {
                      $doc_types[$dt_type->code] = $dt_type->type;
                    }
                    ?>
                    <?php echo form_dropdown('letter_type',$doc_types,(isset($_POST['letter_type']) ? $_POST['letter_type'] : $task->dt_id),'id="letter_type" class="form-control input-tip select" data-placeholder="Select type" required="required"' . $disabled)?> 
                    <?php echo form_hidden('file_id',substr($task->file_id,1))?>
                    <span class="input-group-addon" id="basic-addon1"><?=substr($task->file_id,1)?></span>
                  </div>
                </div>
              </div>
              <div class="col-md-2 col-sm-4">
                <div class="form-group">
                  <?=lang("Date","date")?>  
                    <?php echo form_input(array('type'=>'text','name'=>'date'), (isset($_POST['date']) ? $_POST['date'] : date_format(date_create($task->date),'d/m/Y H:i')), 'class="form-control input-tip datetime" id="date" required="required"' . $disabled . ($max_date !== false ? ' title="This date must not be after '.date_format(date_create($max_date),'d/m/Y H:i').'"' : '')); ?>
                  </div>
              </div>
              <div class="col-md-2 col-sm-4">
                <div class="form-group">
                  <?=lang("No. &amp; Date","reference")?>  
                  <?php echo form_input(array('type'=>'text','name'=>'reference'),(isset($_POST['reference']) ? $_POST['reference'] : $task->reference_no), 'class="form-control" id="reference"' . $disabled); ?>
                </div>
              </div>
              <div class="col-md-6 col-sm-12">
                <div class="form-group">
                  <?=lang("Subject","subject")?>
                  <?php echo form_input("subject",isset($_POST['subject'])?$_POST['subject']:$task->subject,'class="form-control" data-table="tasks" data-field="subject" id="subject"' . $disabled)?>
                </div>
              </div>
              <?php if($is_created_by_you && $task->status == 'open'){ ?>
              <div class="col-md-12 no-print">
                <?=form_submit('update','Update','class="btn btn-primary"')?>
              </div>
              <?=form_close();?>
              <?php } ?>
            </div>
          </div>
                    <!-- chat panel -->
          <?php
            if($chats)
            {
            ?>
              <div class="panel panel-default">
                <div class="panel-heading">
                  Messages
                </div>
                <div class="panel-body chat">
                  <?php

                    if(count($chats) > 0)
                    {
                      foreach ($chats as $chat) {
                        if($chat->sender != $this->session->userdata('user_id'))
                        {
                        ?>
                          <div class="container_chat">
                            <div><h3><?=$this->site->getUserName($chat->sender)?></h3></div>
                            <?=$chat->message?>
                            <span class="time-left"><?=date_format(date_create($chat->date_time),'d/m/Y H:i')?></span>
                          </div>
                        <?php
                        }else{
                        ?>
                        <div class="container_chat darker">
                          <div><h3 class="right"><?=$this->site->getUserName($chat->sender)?></h3></div>
                          <div><div class="pull-right"><?=$chat->message?></div></div>
                          <span class="time-right"><?=date_format(date_create($chat->date_time),'d/m/Y H:i')?></span>
                        </div>
                        <?php
                        }  
                      }
                    }
                  ?>
                  

                  
                  
                </div>
              </div>
            <?php
            }
          ?>
          <!-- end chat panel -->

          <!-- closing Remark of task -->
          <?php
            if($task->status=='closed')
            {
            ?>
            <div class="panel panel-default">
              <div class="panel-heading">
                Closing Remark 
              </div>
              <div class="panel-body">
                <?php echo $task->closing_remark?>  
              </div>
            </div>
            
            <?php
            }
          ?>
          <!-- end closing Remark of task -->
          <div class="panel panel-default">
            <div class="panel-heading">Files</div>
            <?php
            if($is_mine && $task->status == 'open'){
              $attrib = array('role' => 'form', 'id'=>'add-file');
              echo form_open_multipart("tasks/add_file", $attrib); 
              echo form_hidden('tm_id',$tm_id);
              echo form_hidden('task_id',$task_id);
              echo form_close();
            }
            ?>
            <div class="table-responsive">
              <table class="table table-bordered">
                <thead>
                  <tr>
                    <th class="col-sm-2">Date</th>
                    <th class="col-sm-1">No. &amp; Date</th>
                    <th class="col-sm-2">File Type</th>
                    <th class="col-sm-1">Attachments</th>
                    <th class="col-sm-2">Added By</th>
                    <th class="col-sm-3">Files</th>
                    <?php if($task->status=="open"){?>
                    <th class="col-sm-1">Action</th>
                    <?php } ?>
                  </tr>
                </thead>
                <tbody>
                  <?php
                    if($task->items){
                    foreach ($task->items as $item) {
                    ?>
                    <tr>
                      <td><?=date_format(date_create($item->receive_date),'d/m/Y H:i:s')?></td>
                      <td><?=$item->reference_no;?></td>
                      <td><?=$item->file_type?></td>
                      <td><?=$item->attachments?></td>
                      <td><?=$item->added_by?></td>
                      <td>
                        
                        <?php
                          $str = '';
                          foreach ($item->files as $file) {
                            if($file->is_image == 1)
                            {
                              echo anchor(site_url('assets/uploads/' . $file->current_name),$file->original_name,'data-toggle="lightbox" data-type="image"') . ' | ';
                            }else{
                              echo form_open('welcome/download','style="display:inline;"');
                              echo form_hidden('file_name',$file->current_name);
                              echo form_hidden('original_name',$file->original_name);
                              echo form_submit('download',$file->original_name,'class="btn-link"') . ' | ';
                              echo form_close();
                            }
                          }
                          // echo substr($str,2);
                        ?>
                        
                      </td>
                      <?php if($task->status=="open"){?>
                      <td><?php echo "<a href='#' data-html='true' data-placement='auto' class='po' title='<b>Delete Task Item</b>' data-content=\"<p>"
                        . lang('r_u_sure') . "</p><a class='btn btn-danger po-delete' href='" . site_url("tasks/delete_item/{$task->id}/{$item->id}") . "'>"
                        . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-trash-o\"></i> Delete</a>"?>
                      </td>
                      <?php } ?>
                    </tr>
                    <?php
                    }
                  }
                  ?>
                </tbody>
                <?php
                  if($is_mine && $task->status == 'open')
                  {
                  ?>
                  <tfoot>
                    <tr>
                      <td><?php echo form_input(array('type'=>'text','name'=>'date'), (isset($_POST['date']) ? $_POST['date'] : ''), 'class="form-control input-tip datetime" id="date" title=\'Please follow "DD/MM/YYYY HH:mm" pattern\' form="add-file"'); ?></td>
                      <td><?php echo form_input(array('type'=>'text','name'=>'reference'),(isset($_POST['reference']) ? $_POST['reference'] : ''), 'class="form-control input-tip" id="reference" form="add-file"'); ?>
                      </td>
                      <td>
                        <?php
                          // $file_type = array(
                          //   'letter' => 'Letter',
                          //   'application' => 'Application',
                          //   'promotional_magazine' => 'Promotional Magazine'
                          // );
                          echo form_dropdown('file_type',$file_type,(isset($_POST['file_type']) ? $_POST['file_type'] : ''),'id="file_type" class="form-control input-tip select" data-placeholder="Select type" required="required" form="add-file"');
                        ?>
                      </td>
                      <td>
                        <?php echo form_input(array('type'=>'number','name'=>'attachments'), (isset($_POST['attachments']) ? $_POST['attachments'] : ''), 'class="form-control input-tip" id="attachments" min="1" form="add-file" required'); ?>
                      </td>
                      <td>You</td>
                      <td><input id="files" type="file" multiple="multiple" data-browse-label="<?= lang('browse'); ?>" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file" form="add-file"></td>
                      <td><?php echo form_submit('add', 'Add', 'class="btn btn-primary" form="add-file"'); ?></td>
                    </tr>
                  </tfoot>
                  <?php
                  }
                ?>
              </table>
            </div>
          </div>


          
          <div class="panel panel-default" id="task-flow">
            <div class="panel-heading">Task-Flow</div>
            <div class="panel-body task-flow">
              <div class="timeline">
                <?php
                  $side = '';
                  if($task->status == 'closed')
                  {
                    $side = 'left';
                    ?>
                    <div class="container_view <?=$side?>">
                      <div class="content tip" title="Closed" data-placement="<?=$side?>">
                        <h2><?=date_format(date_create($task->closing_time),'d/m/Y H:i:s')?></h2>
                        <p><?=$user_data->first_name . ' ' . $user_data->last_name . ' (' . $user_data->department_name . ')'?></p>
                        <strong>Closed</strong>
                      </div>
                    </div>
                    <?php
                  }
                  if($task->movements){
                    $i = 0;
                    $canceled = '';
                    foreach ($task->movements as $movement) {
                      if(empty($movement->to_user_id))
                        continue;
                      if(isset($task->movements[$i+1]))
                        $canceled = $task->movements[$i+1]->canceled;
                      if($side == '')
                      {
                        $side = 'left';
                      }elseif ($side == 'left' && $canceled == 0) {
                        $side = 'right';
                      }elseif ($side == 'right' && $canceled == 0) {
                        $side = 'left';
                      }
                      //$canceled = $movement->canceled;
                    ?>
                    <div class="container_view <?=$side?> <?=$movement->canceled == 1 ? 'canceled' : '';?>">
                      <div class="content tip" title="<?=$movement->canceled == 1 ? 'Canceled' : $movement->level;?>" data-placement="<?=$side?>">
                        <h2><?=date_format(date_create($movement->entry_date),'d/m/Y H:i:s')?></h2>
                        <p>
                          <?php
                            echo $movement->from_user_name . ' (' . $movement->from_department_name . ')' . ' To ' . $movement->to_user_name . ' (' . $movement->to_department_name . ')';
                          ?>
                        </p>
                        <?=$movement->status!='forwarded' ?'<strong>' . strtoupper($movement->status).'</strong>' : ''?>
                        
                      </div>
                    </div>
                    <?php  
                    $i++;
                    }
                  }
                  $side = $side=='' || $side=='right' ? 'left' : 'right';
                ?>
                <div class="container_view <?=$side?>">
                  <div class="content tip" title="Created" data-placement="<?=$side?>">
                    <h2><?=date_format(date_create($task->date),'d/m/Y H:i:s')?></h2>
                    <p><?=$task->created_by?></p>
                  </div>
                </div>
              </div>
            </div>
          </div>
          
          <?php //echo "<pre>"; var_dump($tm); echo "</pre>";?>
          <?php if(($tm && ($tm->from_user_id==$this->session->userdata('user_id') || $tm->to_user_id == $this->session->userdata('user_id'))) || $task->status=='closed'){ ?>
          <div id="bottom-total" class="well well-sm no-print" style="margin-bottom: 0;">
            
          <?php
          // $this->sma->print_arrays($task);
          if($task->status == 'open'){

            if($is_mine){
              //if(empty($tm->status) || $tm->status == 'pending' || $tm->status == 'rejected' || $tm->status='accepted'){
                echo '<div class="btn-group btn-group-justified">';
                echo anchor("tasks/forward/{$task_id}/{$tm_id}", '<i class="fa fa-arrow-circle-o-right"></i> Forward', 'data-toggle="modal" data-target="#myModal" class="btn btn-primary"');
                echo anchor("tasks/close/{$task_id}/{$tm_id}", '<i class="fa fa-check"></i> Close', 'data-toggle="modal" data-target="#myModal" class="btn btn-success"');
                if($tm->from_user_id == $this->session->userdata('user_id') && !empty($tm->to_user_id))
                  echo "<a href='#' data-html='true' data-toggle='popover' data-placement='auto' data-trigger='focus' data-container='body' class='btn btn-default' title='<b>Cancel Forward</b>' data-content=\"<p>"
                . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url("tasks/cancel/{$task_id}/{$tm_id}") . "'>"
                . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-thumbs-down\"></i> Cancel Forward</a>";
                echo '</div>';
              //}
            }else{
              if($tm->to_user_id == $this->session->userdata('user_id') && $tm->status=="pending"){
                $reject_link = anchor("tasks/reject/{$task_id}/{$tm_id}",'<i class="fa fa-ban"></i> Reject', 'data-toggle="modal" data-target="#myModal" class="btn btn-danger"');
                $accept_link = "<a href='#' data-html='true' data-toggle='popover' data-placement='auto' data-trigger='focus' data-container='body' class='btn btn-warning' title='<b>Accept Task</b>' data-content=\"<p>"
                . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url("tasks/accept/{$task_id}/{$tm_id}") . "'>"
                . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i> Accept Task</a>";
              ?>
                <div class="btn-group btn-group-justified">
                  <?=$accept_link . $reject_link?>
                </div>
              <?php
              }else{
                if($tm->status == 'rejected')
                {
                  echo "Rejected on " .date_format(date_create($tm->entry_date),'d/m/Y H:i');
                }else{
                  echo "Forwarded to <strong>{$tm->to_user_name} ({$tm->to_department_name})</strong> on " .date_format(date_create($tm->entry_date),'d/m/Y H:i');
                }
              }
              // }elseif ($tm->status == 'accepted') {
              //   echo anchor("tasks/forward/{$task_id}/{$tm_id}", '<i class="fa fa-arrow-circle-o-right"></i> Forward', 'data-toggle="modal" data-target="#myModal" class="btn btn-success btn-block"');
              // }
            }
          ?>
          </div>
          <?php 
          }else
          {
            
            echo "Task closed by <strong>{$user_data->first_name} {$user_data->last_name} ({$user_data->department_name})</strong> on " . date_format(date_create($task->closing_time),'d/m/Y H:i');
          }
        }
         ?>
        </div>
      </div>
    </div>
	</div>
</div>
<script type="text/javascript">
  $(document).ready(function(){
    fix_buttons();
    $(window).bind("resize", fix_buttons);
  });
  function fix_buttons()
  {
    $(window).scroll(function(){
      var bt = $("#bottom-total");
      var windowpos = $(window).scrollTop();
      if (windowpos <= ($(document).height() - $(window).height() - 120)) {
          bt.css('position', 'fixed').css('bottom', 0).css('width', bt.parent('form').width()).css('zIndex', 2);
      } else {
          bt.css('position', 'static').css('width', bt.parent('div').width()).css('zIndex', 2);
      }  
    });  
  }
</script>
