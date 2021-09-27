<?php
echo form_open_multipart('backup/db_restore');
?>


        <div class="row">
          <div class="col-sm-6 text-center">
            <div class="well center">
                  <h4>Select Database Restore Time</h4>
                  <hr>
                <div class="mt-3">
                  <select name="time" id="time" class="form-control">
                          <option value="">Select Time</option>
                          <?php
                              foreach ($sel_time as $key => $value) {
                                echo'<option value="'.$value->create_date.'">'.$value->create_date.'</option>';
                              }
                          ?>
                  </select>
                </div>
            </div>
          </div>

        <div class="col-sm-6 text-center">
            <div class="well center">
                        <h4>Restore your database file</h4>
                        <hr>
                        
              <div class="input-group mb-3">
                
        					<div class="custom-file">
        						<input type="file" class="custom-file-input" name="restore_file" id="inputGroupFile02" required>
        						<label class="custom-file-label" for="inputGroupFile02">Choose file</label>
        					</div>
        					
      				</div>
              <div class="input-group-append">
                <!-- <a href="<?=base_url('backup/database_restore');?>" class="btn btn-primary">Restore</a> -->
                <button type="submit" name="submit" value="afd" class="btn btn-primary">Restore</button>
              </div>
            </div>
        </div>
          <!-- <div class="col-sm-4">
            <div class="form-group">
              <div class="custom-control custom-checkbox">
                <input type="checkbox" class="custom-control-input" id="customCheck" name="show_home" value="yes">
                <label class="custom-control-label" for="customCheck">Show In Home Page</label>
              </div>
            </div>
          </div> -->
        </div>
        <?php echo form_close(); ?>
