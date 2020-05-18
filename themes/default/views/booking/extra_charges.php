<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<?php
echo form_open(AUTHOR_URL.'booking/extraCharge?id='.urlencode($id), 'id="action-form"');
echo form_hidden('id',$id);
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
                                        <td class="col-sm-2">
                                            <label for="facility_rate">Rate</label>
                                        </td>
                                        <td class="col-sm-2">
                                            <label for="quantity">Quantity</label>
                                        </td>
                                        <td class="col-sm-2">
                                            <label for="gst">GST</label>
                                        </td>
                                        <td class="col-sm-3">
                                            <label for="amount">Amount</label>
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
                                            <input type="text" name="rate[]" id="rate_0"  class="form-control rate text-right">
                                        </td>
                                        <td>
                                            <input type="text" name="quantity[]" id="quantity_0"  class="form-control quantity text-right">
                                        </td>
                                        <td>
                                            <select name="gst[]" id="gst_0" class="form-control gst text-right">
                                                <option value="">Select GST</option>
                                                <option value="0">0%</option>
                                                <option value="5">5%</option>
                                                <option value="12">12%</option>
                                                <option value="18">18%</option>
                                                <option value="28">28%</option>
                                            </select>
                                            <input type="hidden" name="gst_amount[]" id="gst_amount_0" value=''>
                                        </td>
                                        <td>
                                            <input type="text" name="amount[]" id="amount_0"  class="form-control text-right" readonly>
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
        $("#myTable").append('<tr id="row_'+counter+'"><td class="col-sm-3"><input type="text" name="description[]"  class="form-control serach_expe" id="serach_expe_'+counter+'" autocomplete="off"></td><td class="col-sm-2"><input type="text" name="rate[]" id="rate_'+counter+'" class="form-control rate text-right"></td><td class="col-sm-2"><input type="text" name="quantity[]" id="quantity_'+counter+'" class="form-control quantity text-right"></td><td class="col-sm-2"><select name="gst[]" id="gst_'+counter+'" class="form-control gst text-right"><option value="">Select GST</option><option value="0">0%</option><option value="5">5%</option><option value="12">12%</option><option value="18">18%</option><option value="28">28%</option></select><input type="hidden" name="gst_amount[]" id="gst_amount_'+counter+'"></td><td class="col-sm-3"><input type="text" name="amount[]" id="amount_'+counter+'"  class="form-control text-right" readonly></td><td><button type="button" class="ibtnDel btn btn-md btn-danger" id="'+counter+'" onclick="remove_row(this.id)">-</button></td></tr>');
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
        select: function (event, ui) {            
            var form = $(this).closest('form');
            form.find('input[name=description]').val(ui.item.detail);
        },
        change: function( event, ui ) {
            var form = $(this).closest('form');
            if(ui.item !=null)
            {
                // console.log(ui.item.detail.description);
                
                // alert(ui.item.detail.description);
                form.find('input[name=description]').val(ui.item.detail);
            }
            else{
                form.find('input[name=description]').val("");
            }
        }
    });
});
$(document).on('keyup',".rate",function(){
    var id = $(this).attr('id');
    var exp_id = id.split("_");
    var rate = $("#rate_"+exp_id[1]).val();
    var quantity =$("#quantity_"+exp_id[1]).val();
    var gst = $("#gst_"+exp_id[1]).val();
    if(rate!=''){
        if($.isNumeric(rate)){
            calculate_amount(exp_id[1],rate,quantity,gst);
        }else{
            $("#rate_"+exp_id[1]).val("");
            toastr.error("Please enter rate only Numeric value !");
        }
    }else{
        calculate_amount(exp_id[1],rate,quantity,gst);
    }
});
$(document).on('keyup',".quantity",function(){
    var id = $(this).attr('id');
    var exp_id = id.split("_");
    var quantity = $("#quantity_"+exp_id[1]).val();
    var rate =$("#rate_"+exp_id[1]).val();
    var gst = $("#gst_"+exp_id[1]).val();
    if(quantity!=''){
        if($.isNumeric(quantity)){
            calculate_amount(exp_id[1],rate,quantity,gst);
        }else{
            $("#quantity_"+exp_id[1]).val("");
            toastr.error("Please enter quantity only Numeric value !");
        }
    }else{
        calculate_amount(exp_id[1],rate,quantity,gst);
    }
});
$(document).on('change',".gst",function(){
    var id = $(this).attr('id');
    var exp_id = id.split("_");
    var quantity = $("#quantity_"+exp_id[1]).val();
    var rate = $("#rate_"+exp_id[1]).val();
    var gst = $("#gst_"+exp_id[1]).val();
    if(gst!=''){
        calculate_amount(exp_id[1],rate,quantity,gst);
    }else{
        calculate_amount(exp_id[1],rate,quantity,gst);
    }
});
var calculate_amount = function(id,rate,quantity,gst){
    var rate = rate!=''?rate:'0';
    var quantity = quantity!=''?quantity:'0';
    var gst = gst!=''?gst:'0';
    if(rate!='' && quantity!='' && gst!=''){
        if(parseInt(gst)>0){
            var gst_val = parseInt(gst)/100;
            var gst_amount = parseFloat(rate) * parseFloat(quantity) *parseFloat(gst_val).toFixed(2);
            var amount = ((parseFloat(rate) * parseFloat(quantity)) + gst_amount);
            $("#amount_"+id).val(amount.toFixed(2));
            $("#gst_amount_"+id).val(gst_amount.toFixed(2));
        }else{
            var amount = parseFloat(rate) * parseFloat(quantity);
            $("#amount_"+id).val(amount);
            $("#gst_amount_"+id).val('0.00');
        }
    }
}
</script>