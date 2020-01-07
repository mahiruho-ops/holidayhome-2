<?php defined('BASEPATH') OR exit('No direct script access allowed'); 

?>

<div class="modal-dialog modal-lg">
  <div class="modal-content">
    <div class="modal-header">
      <button type="button" id="close_and_open_popup" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i> </button>
      <h4 class="modal-title" id="myModalLabel"><?php echo 'Vendor Users'; ?></h4>
    </div>
    <div class="modal-body">
      
      <div class="row"> 
        <!-- -->
        <?php
		if(count($shop_groups)>0){
		?>
        <table id="UsrTable" class="table table-bordered table-hover table-striped dataTable" aria-describedby="UsrTable_info" cellspacing="0" cellpadding="0" border="0">
          <thead>
            <tr role="row">
              
              <th class="col-xs-2" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 154px;" >First Name</th>
              <th class="col-xs-2" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 154px;" >Last Name</th>
              <th class="col-xs-2" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 154px;" >Email Address</th>
              <th class="col-xs-2" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 154px;" >Company</th>
              <th class="col-xs-1" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 69px;">Award Points</th>
              <th class="col-xs-1" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" style="width: 69px;">Group</th>
              <th style="width: 52px;" class="" role="columnheader" tabindex="0" aria-controls="UsrTable" rowspan="1" colspan="1" >Status</th>
              <th style="width: 55px;" class="sorting_disabled" role="columnheader" rowspan="1" colspan="1" aria-label="Actions">Actions</th>
            </tr>
          </thead>
          <tfoot class="dtFilter">
          </tfoot>
          <tbody role="alert" aria-live="polite" aria-relevant="all">
           <?php
		   foreach($shop_groups as $vendor){
		   ?>
            <tr class="odd">
              
              <td class=""><?php 
			  echo $vendor['first_name'];?></td>
              <td class=" sorting_1"><?php echo $vendor['last_name'];?></td>
              <td class=" sorting_2"><?php echo $vendor['email'];?></td>
              <td class=""><?php echo $vendor['company'];?></td>
              <td class=""><?php echo $vendor['award_points'];?></td>
              <td class=""><?php echo $vendor['name'];?></td>
              <td class="">
              <?php
			  
			  if($vendor['active']){
				  
			  ?>
        

               <a href="javascript:void(0);" onclick="close_pop_open_confirm(<?php echo $vendor['id'];?>)" ><span class="label label-success"><i class="fa fa-check"></i> Active</span></a>
              <?php
			  }else{ ?>
              <a href="<?php echo site_url('auth/activate/'.$vendor['id'])?>"><span class="label label-danger"><i class="fa fa-times"></i> Inactive</span></a>
              <?php }?>
              </td>
              <td class=""><div>
                  <div class="text-center">
                  <a href="<?php echo site_url('auth/profile/'.$vendor['id'])?>" class="tip" title="" data-original-title="Edit User"><i class="fa fa-edit"></i></a>
                  </div>
                </div></td>
            </tr>
            <?php
		   }
			?>
          </tbody>
        </table>
        <!-- html --> 
       <?php
		}else{
		?>
        <div style="text-align:center;">Did not found any Vendor Users.</div>
        <?php
		}
		?>
      </div>
    </div>
    <div class="modal-footer"> </div>
  </div>
</div>
<script type="text/javascript">
    $(document).ready(function (e) {
        $('#add-customer-form').bootstrapValidator({
            feedbackIcons: {
                valid: 'fa fa-check',
                invalid: 'fa fa-times',
                validating: 'fa fa-refresh'
            }, excluded: [':disabled']
        });
        $('select.select').select2({minimumResultsForSearch: 7});
        fields = $('.modal-content').find('.form-control');
        $.each(fields, function () {
            var id = $(this).attr('id');
            var iname = $(this).attr('name');
            var iid = '#' + id;
            if (!!$(this).attr('data-bv-notempty') || !!$(this).attr('required')) {
                $("label[for='" + id + "']").append(' *');
                $(document).on('change', iid, function () {
                    $('form[data-toggle="validator"]').bootstrapValidator('revalidateField', iname);
                });
            }
        });
    });
</script> 
