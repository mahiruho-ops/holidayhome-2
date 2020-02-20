<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
    <?php
    echo form_open('', 'id="action-form"');
    // print_r($expances);
    // die();
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Extra Expenses</h2>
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
                      <td class="col-sm-3">
                        <label for="facility_name">Description</label>
                      </td>
                      <td class="col-sm-3">
                        <label for="facility_name">Rate</label>
                      </td>
                      <td class="col-sm-3">
                        <label for="facility_name">Quantity</label>
                      </td>
                      <td class="col-sm-3">
                        <label for="facility_price">Price</label>
                      </td>
                      <td>
                        <label>Action</label>
                      </td>
                    </tr>
                    <?php
                      $count=0;
                      $total=0;
                      if(count($expances)>0){
                      foreach ($expances as $key => $value) {
                        $total+=$value->price;
                        if($key==0){
                    ?>
                    <tr>
                      <td>
                        <input type="text" name="description[]" id="description_<?=$key?>" value="<?=$value->description?>" class="form-control" required>
                      </td>
                      <td>
                        <input type="text" name="rate[]" id="rate_<?=$key?>" value="<?=$value->rate?>" class="form-control" required onchange="calculatation(this.id)">
                      </td>
                      <td>
                        <input type="text" name="quantity[]" id="quantity_<?=$key?>" value="<?=$value->quantity?>" class="form-control" required onchange="calculatation(this.id)">
                      </td>
                      <td>
                        <input type="text" name="price[]" id="price_<?=$key?>" value="<?=$value->price?>"  class="form-control" required readonly>
                      </td>
                      <td>
                        <button type="button" id="addrow"  class="btn btn-default btn-add">+</button>
                        <?=form_hidden('expances_id[]',$value->id)?>
                      </td>
                    </tr>
                    <?php
                        }
                        else{
                      ?>
                          <tr id="row_<?=$key?>">
                            <td >
                            <input type="text" name="description[]" id="description_<?=$key?>" value="<?=$value->description?>" class="form-control" required>
                            </td>
                            <td>
                              <input type="text" name="rate[]" id="rate_<?=$key?>" value="<?=$value->rate?>" class="form-control" required onchange="calculatation(this.id)">
                            </td>
                            <td>
                              <input type="text" name="quantity[]" id="quantity_<?=$key?>" value="<?=$value->quantity?>" class="form-control" required onchange="calculatation(this.id)">
                            </td>
                            <td >
                            <input type="text" name="price[]" id="price_<?=$key?>" value="<?=$value->price?>" class="form-control" required readonly>
                            </td>
                            <td><?=form_hidden('expances_id[]',$value->id)?></td>
                            </tr>
                      <?php
                        }
                        $count++;
                      }
                    }
                    else{
                      ?>

                      <tr>
                        <td>
                          <input type="text" name="description[]" id="description_0" class="form-control" required>
                        </td>
                        <td>
                          <input type="text" name="rate[]" id="rate_0" value="" class="form-control" required onchange="calculatation(this.id)">
                        </td>
                        <td>
                          <input type="text" name="quantity[]" id="quantity_0" value="" class="form-control" required onchange="calculatation(this.id)">
                        </td>
                        <td>
                          <input type="text" name="price[]" id="price_0" class="form-control" required readonly>
                        </td>
                        <td>
                          <button type="button" id="addrow"  class="btn btn-default btn-add">+</button>
                          <?=form_hidden('expances_id[]','0')?>
                        </td>
                      </tr>
                      <?php
                      $count=1;
                    }
                    ?>
                  </tbody>
                  <tfoot>
                    <tr>
                      <td colspan="3">Total</td>
                      <td colspan="2" id="total_price"><?=$total?></td>
                    </tr>
                  </tfoot>
                </table>
              </div>
            </div>
          </div>
        </div>
        <div class="row">
          <div class="col-sm-12">
              <button type="submit" name="submit" value="submit" class="btn btn-primary">Submit</button>
          </div>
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
var counter = <?=$count?>;
$(document).ready(function(){
  // alert($('#rate_10').val());
    
    $("#addrow").click(function(){
      $("#myTable").append('<tr id="row_'+counter+'"><td ><input type="text" name="description[]" id="description_'+counter+'" class="form-control" required></td><td><input type="text" name="rate[]" id="rate_'+counter+'" value="" required class="form-control" onchange="calculatation(this.id)"></td><td><input type="text" id="quantity_'+counter+'" name="quantity[]" required onchange="calculatation(this.id)" value="" class="form-control"></td><td ><input type="text" id="price_'+counter+'" readonly name="price[]" class="form-control" required></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button><input type="hidden" name="expances_id[]" value="0"></td></tr>');
      // $("#facility_name_"+counter).select2();
      counter++;
    });

    $('input[name="description[]"]').autocomplete({
        
        source: "<?php echo site_url('Booking_Controller/get_autocomplete');?>"
    });
  });
  var remove_row = function(id){
    $("#row_"+id).remove();
  }
  function calculatation(id){
    // alert(id);
    var get_id=id.split('_');
    var idd=get_id[1];
    var rate=parseFloat($('#rate_'+idd).val());
    var quan=parseInt($('#quantity_'+idd).val());
    var price=isNaN(parseFloat(rate* quan))?0:parseFloat(rate* quan);
    $('#price_'+idd).val(price);
    var total=0;
    for(var i=0;i<counter;i++){
      if($('#price_'+i).val()!=undefined)
      total+=parseFloat($('#price_'+i).val());
    }
    $('#total_price').html(total);
  }
</script>