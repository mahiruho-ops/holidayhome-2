<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump($subjects);
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-download"></i><?= lang('Party Master'); ?></h2>
		
 </div>
	<div class="box-content">
    <div class="row">
       <div class="col-lg-12">
        <p class="introtext"><?php echo lang('enter_info'); ?></p>

        <div class="col-sm-4">
          <div class="form-group">
            <label>Party Type</label>
            <select class="form-control" id="party_type">
              <option value="" >Select Party</option>
              <option value="internal">Internal</option>
              <option value="external">External</option>
            </select>
          </div>
        </div>
        <div class="col-sm-4" id="internal_group">
          <div class="form-group">
            <label>Internal Group</label>
            <select class="form-control" id="internal_group_item">
              <option value="" >Select Internal Group</option>
              <option value="group">Group</option>
              <option value="individual">Individual</option>
            </select>

          </div>
        </div>

        <div class="col-sm-4" id="group_name">
          <div class="form-group">
            <label>Group Name</label>
            <input type="text" name="" class="form-control" id="">
          </div>
        </div>

        <div class="col-sm-12" id="individual_panel">
          <div class="panel-group">
            <div class="panel panel-default">
              <div class="panel-heading">Individual Item</div>
              <div class="panel-body">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Group Name</label>
                    <select class="form-control" id="group_name" name="">
                      <option>group name1</option>
                      <option>group name2</option>
                      <option>group name3</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Emp Status</label>
                    <select class="form-control" id="emp_status" name="">
                      <option>Current</option>
                      <option>Ex-emp</option>
                    </select>
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Emp Status Date</label>
                    <input type="text" name="" class="form-control date" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Location</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Phone</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Email</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Address</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-12">
                  <div class="panel panel-default">
                    <div class="panel-heading">Attachment</div>
                    <div class="panel-body">
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>Pan</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>Aadhaar No.</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>Voter Card No.</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                    </div>
                  </div>
                </div>

              </div>
            </div>
            
          </div>
        </div>
        <div class="col-sm-4" id="external_group">
          <div class="form-group">
            <label>External Group</label>
            <select class="form-control" id="external_group_item">
              <option value="" >Select External Group Item</option>
              <option value="supplier">Supplier</option>
              <option value="other_agency">Other Agency</option>
            </select>
          </div>
        </div>

        <div class="col-sm-12" id="external_details">
          <div class="panel-group">
            <div class="panel panel-default">
              <div class="panel-heading main_heading">Select External Group Item</div>
              <div class="panel-body">
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Name:</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Contract Person Name:</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Contract Number:</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Email Id:</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-4">
                  <div class="form-group">
                    <label>Address:</label>
                    <input type="text" name="" class="form-control" id="">
                  </div>
                </div>
                <div class="col-sm-12" id="register_info">

                  <div class="panel panel-default">
                    <div class="panel-heading">Attachment</div>
                    <div class="panel-body">
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>PAN</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>GSTIN</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                      <div class="col-sm-4">
                        <div class="form-group">
                          <label>Trade License</label>
                          <input id="files" type="file" multiple="multiple" data-browse-label="" name="files[]" data-show-upload="false" data-show-preview="false" class="form-control file"> 
                        </div>
                      </div>
                    </div>
                  </div>

                </div>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12">
          <button class="btn btn-primary" type="submit">Submit</button>
          <button class="btn btn-danger" type="reset">Reset</button>
        </div>
        
      </div>
    </div>
	</div>
</div>

<script type="text/javascript">

  $(document).ready(function(){

    // hidelist

    $('#internal_group').hide();
    $('#group_name').hide();
    $('#individual_panel').hide();
    $('#external_group').hide();
    $('#external_details').hide();
    $('#register_info').hide();


    // party type

     $('#party_type').on('change', function(){
      if (this.value==""){
        // $("#internal_group_item").select2("val",'');
        // $("#external_group_item").select2("val",'');
          $('#internal_group').hide();
          $('#group_name').hide();
          $('#external_group').hide();
          $('#individual_panel').hide();
          $('#external_details').hide();
          // $("#internal_group_item").select2("val",'select_internal_group');

        }

        if (this.value=="internal"){
          $("#internal_group_item").select2("val",'');
          $('#internal_group').show();
          $('#external_group').hide();
          $('#external_details').hide();

        }
        if (this.value=="external"){
          // alert('external');
          $("#external_group_item").select2("val",'');
          $('#internal_group').hide();
          $('#group_name').hide();
          $('#individual_panel').hide();
          $('#external_group').show();
          $('#external_details').show();
          $('#external_group_item').trigger('change');


        }  

        
      }); 




     // internal party

     $('#internal_group_item').on('change', function(){
      if (this.value==""){
        $('#group_name').hide();
        $('#individual_panel').hide();

        }

        if (this.value=="group"){
          $('#group_name').show();
          $('#individual_panel').hide();

        }
        if (this.value=="individual"){
          // alert('external');
         $('#group_name').hide();
         $('#individual_panel').show();
        }  

        
      }); 



     $('#external_group_item').on('change', function(){

        if (this.value==""){

          $('#register_info').hide();
          $('#external_details').hide();
          var text= $("#external_group_item option:selected").text();
          $( "#external_details .main_heading" ).html( text );
          
        }

        if (this.value=="supplier"){

          $('#register_info').show();
          $('#external_details').show();
          var text= $("#external_group_item option:selected").text();
          $( "#external_details .main_heading" ).html( text );
        }


        if (this.value=="other_agency"){
          $('#external_details').show();
          $('#register_info').hide();
          var text= $("#external_group_item option:selected").text();
          $( "#external_details .main_heading" ).html( text );
        }

      }); 

         

   });

  

  



</script>
