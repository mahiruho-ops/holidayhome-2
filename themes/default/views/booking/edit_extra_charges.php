<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('', 'id="action-form"');
    // print_r($expances);
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Edit Extra Expances</h2>
    </div>
    <div class="box-content">
        <div class="row">
        <div class="col-sm-12">
            <div class="panel panel-default">
              <div class="panel-heading mainbg">Expances List</div>
              <div class="panel-body">
                <table id="myTable" class="table">
                  <tbody>
                    <tr>
                      <td class="col-sm-6">
                        <label for="facility_name">Description</label>
                      </td>
                      <td class="col-sm-6">
                        <label for="facility_price">Price</label>
                      </td>
                      <td>
                        <label>Action</label>
                      </td>
                    </tr>
                    <?php
                      $count=1;
                      foreach ($expances as $key => $value) {
                        if($key==0){
                    ?>
                    <tr>
                      <td>
                        <input type="text" name="description[]" value="<?=$value->description?>"class="form-control">
                      </td>
                      <td>
                        <input type="text" name="price[]" value="<?=$value->price?>"  class="form-control">
                      </td>
                      <td>
                        <button type="button" id="addrow"  class="btn btn-default btn-add">+</button>
                      </td>
                    </tr>
                    <?php
                        }
                        else{
                      ?>
                          <tr id="row_<?=$key?>">
                            <td class="col-sm-6">
                            <input type="text" name="description[]" value="<?=$value->description?>" class="form-control">
                            </td>
                            <td class="col-sm-6">
                            <input type="text" name="price[]" value="<?=$value->price?>" class="form-control">
                            </td>
                            <td><button type="button" class="ibtnDel btn btn-md btn-danger" id="<?=$key?>" onclick="remove_row(<?=$key?>)">-</button></td>
                            </tr>
                      <?php
                        }
                        $count++;
                      }
                    ?>
                  </tbody>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="col-sm-12">
            <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
        </div>
        </div>
    </div>
</div>
<?= form_close() ?>
<style type="text/css">
  .display{
    display: block;
  }
  .mar-top{
    margin-top: 30px;
  }
</style> 
<script type="text/javascript">
$(document).ready(function(){
    var counter = <?=$count?>;
    $("#addrow").click(function(){
      $("#myTable").append('<tr id="row_'+counter+'"><td class="col-sm-6"><input type="text" name="description[]"  class="form-control"></td><td class="col-sm-6"><input type="text" name="price[]" class="form-control"></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
      $("#facility_name_"+counter).select2();
      counter++;
    });
  });
  var remove_row = function(id){
    $("#row_"+id).remove();
  }
</script>