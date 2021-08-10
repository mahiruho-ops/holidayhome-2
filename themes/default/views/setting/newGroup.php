<?php defined('BASEPATH') OR exit('No direct script access allowed');
   ?>
<?php
    // foreach ($sel_permission as $key => $permission_menu_value)
    // {
    //     $parent_menu[$permission_menu_value->menu_id] = $permission_menu_value->menu_id;
    //     foreach ($permission_menu_value->child as $key => $permission_child_menu_value) 
    //     {
    //         $child_menu[$permission_child_menu_value->submenu_id] = $permission_child_menu_value->submenu_id;
    //     }
    // }
   echo form_open('', 'data-toggle = "validator"');
   
   ?>
<div class="box">
   <div class="box-header">
      <h2 class="blue"><i class="fa-fw fa fa-info-circle"></i>New Group</h2>
      
   </div>
   <div class="box-content">
      <div class="row">
        <div class="col-md-12">
            <div class="form-group">
                <lable for="groupName">Group name</label>
                <input type="text" class="form-control" value="<?=set_value('groupName')?>" required name="groupName"/>
            </div>
        </div>
         <?php
            // var_dump($menu);die();
            foreach ($menu as $menu_key => $menu_value) 
            {
                if($menu_value->active)
                {
        ?>
            <div class="col-md-6 col-lg-4 menu-group">
                <div class="checkbox">
                    <label><strong><?=$menu_value->menu_name?></strong> <input type="checkbox" class="form-checkbox main-menu"/></label>
                </div>
                <?php
                     foreach ($menu_value->child as $submenu_key => $submenu_value) 
                     {
                        if($submenu_value->active){
                    ?>
                        <div class="checkbox">
                        <label><input type="checkbox" class="active_check sub-menu" name="menu_<?=$menu_value->id?>_submenu_<?=$submenu_value->submenu_id?>" value="active" ><?=$submenu_value->submenu_name?></label>
                        </div>
                    <?php
                        }
                     }
                ?>
            </div>
        <?php
                }
            }
         ?>
           
            
            
            <div class="col-lg-12">
               <button type="submit" class="btn btn-primary">Sumbit</button>
            </div>
         
      </div>
   </div>
</div>
<?= form_close() ?>

<script type="text/javascript">

$(".main-menu").on("ifToggled",function(e){
    $(this).closest('.menu-group').find('.sub-menu').iCheck($(this).is(':checked') ? 'check':'uncheck');
});

// $(".sub-menu").on("ifToggled",function(e){
//     var ele = $(this);
//     var mainCheck = ele.closest('.menu-group').find('input.main-menu');
//     var subMenus = ele.closest('.menu-group').find('input.sub-menu');
//     var checkedSubMenus = ele.closest('.menu-group').find('input.sub-menu:checked');
//     if(checkedSubMenus.length == 0)
//         mainCheck.iCheck("uncheck");
//     else if(checkedSubMenus.length < subMenus.length)
//         mainCheck.iCheck("indeterminate");
//     else
//         mainCheck.iCheck("check");
// });


</script>