<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Query List And Reply </h2>
    </div>
    <div class="box-content">
        <p class="introtext">
            <?= lang('enter_info'); ?>
        </p>
        <div class="row">
        <?php
            foreach ($sel_msgs as $sel_msgs_key => $sel_msgs_value) {
                // print_r("<pre>");
                // print_r($sel_msgs_value);
        ?>
        <div class="col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading mainbg"><?=$sel_msgs_value->first_name.' '.$sel_msgs_value->last_name.', '.$sel_msgs_value->create_date?></div>
              <div class="panel-body">
                <?=$sel_msgs_value->query?>
              </div>
            </div>
          </div>
        <?php
            }
        ?>
          <!-- <div class="col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading mainbg">Facility List</div>
              <div class="panel-body">
                <table id="myTable" class="table">
                  <tbody>
                    <tr>
                      <td class="col-sm-6">
                        <label for="facility_name">Facility Name</label>
                      </td>
                      <td class="col-sm-6">
                        <label for="facility_price">Facility Price</label>
                      </td>
                      <td>
                        <label>Action</label>
                      </td>
                    </tr>
                    <tr>
                      <td>
                        <select class="form-control check_facility_price" id="facility_name_0" name="facility_name[]">
                          <option value="0">Select Facility name</option>
                          <?php
                            foreach ($sel_facility as $facility_key => $facility_value) {
                              echo '<option value="'.$facility_value->id.'">'.$facility_value->name.'</option>';
                            }
                          ?>
                        </select>
                      </td>
                      <td>
                        <input type="text" name="facility_price[]" id="facility_price_0" class="form-control" readonly="readonly">
                      </td>
                      <td>
                        <button type="button" id="addrow" class="btn btn-default btn-add">+</button>
                      </td>
                    </tr>
                  </tbody>
                </table>
              </div>
            </div>
          </div> -->
        <?php
            echo form_open(AUTHOR_URL.'query/reply/'.$id.'/'.$token_id, 'id="action-form" data-toggle = "validator"');
            echo form_hidden('id',$id);
            echo form_hidden('token_id',$token_id);
        ?>
            <div class="col-sm-12">
                <textarea name="query" id="query" cols="30" rows="10" placeholder="Write Text"></textarea>
                <br>
                <button type="submit" class="btn btn-primary">Submit</button>
            </div>
        <?= form_close() ?>
        </div>
        
    </div>
</div>