<?php defined('BASEPATH') OR exit('No direct script access allowed');
   ?>
<?php
   echo form_open(AUTHOR_URL.'user-permission/'.$id, 'id="action-form" data-toggle = "validator"');
   echo form_hidden('id',$id);
   ?>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>Add User Permission</h2>
      <div class="box-icon">
         <ul class="btn-tasks">
            <li class="dropdown">
               <a data-toggle="dropdown" class="dropdown-toggle" href="#"><i class="icon fa fa-tasks tip" data-placement="left" title="<?= lang("actions") ?>"></i></a>
               <ul class="dropdown-menu pull-right tasks-menus" role="menu" aria-labelledby="dLabel">
                  <li> <a href="#" id="pdf" data-action="export_pdf"><i class="fa fa-file-pdf-o"></i>
                     <?= lang('export_to_pdf') ?>
                     </a> 
                  </li>
               </ul>
            </li>
         </ul>
      </div>
   </div>
   <div class="box-content">
      <div class="row">
         <div class="col-lg-12">
            <p class="introtext">
               <?= lang('list_results'); ?>
            </p>
            <div class="col-sm-12">
               <div class="form-group">
                  <label for="">Name</label>
                  <input type="text" class="form-control" value="<?=$sel_user->first_name.' '.$sel_user->last_name?>" readonly>
               </div>
            </div>
            <div class="col-md-12 trer">
               <ul class="nav nav-list-main main_border ">
               <?php
                  foreach ($sel_permission as $key => $permission_menu_value)
                  {
                     $parent_menu[$permission_menu_value->menu_id] = $permission_menu_value->menu_id;
                     foreach ($permission_menu_value->child as $key => $permission_child_menu_value) 
                     {
                        $child_menu[$permission_child_menu_value->submenu_id] = $permission_child_menu_value->submenu_id;
                     }
                  }
                  foreach ($menu as $menu_key => $menu_value) 
                  {
               ?>
                  <li id="<?=$menu_value->menu_name?>">
                     <label class="nav-toggle nav-header block container" >
                        <span class="nav-toggle-icon glyphicon glyphicon-chevron-right col-sm-8">
                           <h4 class="inline-block blue"><strong ><?=$menu_value->menu_name?></strong></h4>
                        </span>
                        <div class="col-sm-2">
                           <label><input type="radio" class="active_check" name="menu_<?=$menu_value->id?>" value="active" <?=(in_array($menu_value->id, $parent_menu)?"checked":"")?>>Active</label>
                        </div>
                        <div class="col-sm-2">
                           <label ><input type="radio" class="deactive_check" name="menu_<?=$menu_value->id?>" value="deactive" <?=(!in_array($menu_value->id, $parent_menu)?"checked":"")?>>Deactive</label>
                        </div>
                     </label>
                     <ul class="nav nav-list nav-left-ml custom_ul ">
               <?php
                     foreach ($menu_value->child as $submenu_key => $submenu_value) 
                     {
               ?>
                        <li>
                           <div class="row">
                              <div class="col-md-8">
                                 <strong class="checking"><?=$submenu_value->submenu_name?></strong>
                              </div>
                              <div class="col-sm-2">
                                 <label><input type="radio" name="menu_<?=$menu_value->id?>_submenu_<?=$submenu_value->submenu_id?>" value="active" <?=(in_array($submenu_value->submenu_id, $child_menu)?"checked":"")?> class="sub_menu active" >Active</label>
                              </div>
                              <div class="col-sm-2">
                                 <label><input type="radio" name="menu_<?=$menu_value->id?>_submenu_<?=$submenu_value->submenu_id?>" value="deactive" <?=(!in_array($submenu_value->submenu_id, $child_menu)?"checked":"")?> class="sub_menu deactive" >Deactive</label>
                              </div>
                           </div>
                        </li>
               <?php
                     }
               ?>
                     </ul>
                  </li>
               <?php
                  }
               ?>
               </ul>
            </div>
            <div class="col-lg-12">
               <button type="submit" class="btn btn-primary">sumbit</button>
            </div>
         </div>
      </div>
   </div>
</div>
<?= form_close() ?>
<style type="text/css">
   .display {
   display: block;
   }
   .mar-top {
   margin-top: 30px;
   }
</style>
<script type="text/javascript">

$( "li .deactive_check" ).each(function( index ) {
   if($(this).prop('checked')== true)
   {
      $(this).closest('li').find('.sub_menu').attr('disabled',true);
   }
});
$('.active_check').on('ifChecked',function(event){
   $(this).closest('li').find('.sub_menu').attr('disabled',false);
   $(this).closest('li').find('.sub_menu').parent('.iradio_square-blue').removeClass('disabled');
   $(this).closest('li').find('.active').iCheck('check');
});
$('.deactive_check').on('ifChecked',function(event){
   $(this).closest('li').find('.sub_menu').attr('disabled',true);
   $(this).closest('li').find('.sub_menu').parent('.iradio_square-blue').addClass('disabled');
   if ($(this).val()=="deactive") 
   {
      $(this).closest('li').find('.deactive').iCheck('check');
   }
});
</script>