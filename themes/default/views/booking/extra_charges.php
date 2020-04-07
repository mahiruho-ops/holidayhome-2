<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
echo form_open(AUTHOR_URL.'booking/extraCharge/'.$id, 'id="action-form"');
echo form_hidden('id',$id);
// print_r($this->Client_id);
?>
    <div class="box">
        <div class="box-header">
            <h2 class="blue"><i class="fa-fw fa fa-plus"></i>Extra Expances</h2>
        </div>
        <div class="box-content">
            <div class="row">
                <div class="col-sm-12">
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="room_no">Room Number</label>
                            <select name="room_no" id="" class="form-control">
                                <option value="">Select Room</option>
                                <?php
                                    foreach ($sel_room as $sel_room_key => $sel_room_value) {
                                ?>
                                    <option value="<?=$sel_room_value->id?>"><?=$sel_room_value->room_no?></option>
                                <?php
                                    }
                                ?>
                            </select>
                        </div>
                    </div>
                    <div class="col-sm-6">
                        <div class="form-group">
                            <label for="order_date">Order Date</label>
                            <input type="text" name="order_date" id="order_date" class="form-control datetime">
                        </div>
                    </div>
                </div>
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
                                            <label for="facility_rate">Rate</label>
                                        </td>
                                        <td class="col-sm-3">
                                            <label for="quantity">Quantity</label>
                                        </td>
                                        <td class="col-sm-3">
                                            <label for="gst">GST</label>
                                        </td>
                                        <td>
                                            <label>Action</label>
                                        </td>
                                    </tr>
                                    <tr>
                                        <td>
                                            <input type="text" name="description[]" class="form-control serach_expe" id="serach_expe_0" autocomplete="off">
                                        </td>
                                        <td>
                                            <input type="text" name="rate[]"  class="form-control">
                                        </td>
                                        <td>
                                            <input type="text" name="quantity[]"  class="form-control">
                                        </td>
                                        <td>
                                            <select name="gst[]" id="gst_0" class="form-control">
                                                <option value="">Select GST</option>
                                                <option value="0">0%</option>
                                                <option value="5">5%</option>
                                                <option value="12">12%</option>
                                                <option value="18">18%</option>
                                                <option value="28">28%</option>
                                            </select>
                                        </td>
                                        <td>
                                            <button type="button" id="addrow"  class="btn btn-default btn-add">+</button>
                                        </td>
                                    </tr>
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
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
$(document).ready(function(){
    var counter = 1;
    $("#addrow").click(function(){
        $("#myTable").append('<tr id="row_'+counter+'"><td class="col-sm-3"><input type="text" name="description[]"  class="form-control serach_expe" id="serach_expe_'+counter+'" autocomplete="off"></td><td class="col-sm-3"><input type="text" name="rate[]" class="form-control"></td><td class="col-sm-3"><input type="text" name="quantity[]"  class="form-control"></td><td class="col-sm-3"><select name="gst[]" id="gst_'+counter+'" class="form-control"><option value="">Select GST</option><option value="0">0%</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
        $("#facility_name_"+counter).select2();
        $("#gst_"+counter).select2();
        counter++;
    });
});
var remove_row = function(id){
    $("#row_"+id).remove();
}
$(document).on('keyup',".serach_expe",function(){
    var ide = $(this).attr("id");
    $('#'+ide).autocomplete({
        method : 'POST',
        source: "ajax/searcExtraExpenses",
        //clearButton: true,
        select: function (event, ui) {            
            var form = $(this).closest('form');
            form.find('input[name=description]').val(ui.item.detail.description);
        },
        change: function( event, ui ) {
            var form = $(this).closest('form');
            if(ui.item !=null)
            {
                form.find('input[name=description]').val(ui.item.detail.description);
            }
            else{
                form.find('input[name=description]').val("");
            }
        }
    });
});
</script>