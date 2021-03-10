$(document).ready(function(){
        $("#add_item").autocomplete({
            // source: 'https://mretailstore.com/purchases/suggestions',
            source: function (request, response) {
                $.ajax({
                    type: 'get',
                    url: 'ajax/itemSuggestion',
                    dataType: "json",
                    data: {
                        term: request.term,
                        
                    },
                    success: function (data) {
                        $(this).removeClass('ui-autocomplete-loading');
                        response(data);
                    }
                });
            },
            minLength: 1,
            autoFocus: false,
            delay: 250,
            response: function (event, ui) {
                if ($(this).val().length >= 16 && ui.content[0].id == 0) {
                    //audio_error.play();
                    // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                    //     $('#add_item').focus();
                    // });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
                else if (ui.content.length == 1 && ui.content[0].id != 0) {
                    ui.item = ui.content[0];
                    $(this).data('ui-autocomplete')._trigger('select', 'autocompleteselect', ui);
                    $(this).autocomplete('close');
                    $(this).removeClass('ui-autocomplete-loading');
                }
                else if (ui.content.length == 1 && ui.content[0].id == 0) {
                    //audio_error.play();
                    // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.', function () {
                    //     $('#add_item').focus();
                    // });
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
            },
            select: function (event, ui) {
                event.preventDefault();
                if (ui.item.id !== 0) {
                    var row = add_purchase_item(ui.item);
                    if (row)
                        $(this).val('');
                } else {
                    //audio_error.play();
                   // bootbox.alert('No matching result found! Product might be out of stock in the selected warehouse.');
                    $(this).removeClass('ui-autocomplete-loading');
                    $(this).val('');
                }
            }
        });

        $('#purchaseTable').on('change','.item_qty,.item_rate,.item_gst,input[name=shipping],input[name=discount]',function(){
            calculateTotal();
        });

        $('body').on('click','.remove_row',function(){
            var tr = $(this).closest('tr');
            $.each(tr.find('input[name], select[name]'),function(){
                $('#purchase-form').bootstrapValidator('removeField', $(this));
            });
            tr.remove();
            calculateTotal();
        });
    });

    function add_purchase_item(facility)
    {
        // console.log(facility.row);

        var facility = facility.row;

        var newTr = $("<tr></tr>");
        var row_no = (new Date).getTime();
        var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+facility.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+facility.name+'"/><strong>'+facility.name+'</strong></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][qty]" value="" class="form-control text-right item_qty" required min="1"></div></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][rate]" value="" class="form-control text-right item_rate" required min="0"></div></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][gst]" value="" class="form-control text-right item_gst" required min="0"></div></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][tax]" value="0" class="form-control text-right item_tax" required min="0"><span class="tax_value">0.00</span></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][subtotal]" value="0" class="form-control text-right item_subtotal" required min="0"><span class="subtotal_value">0.00</span></td><td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
        newTr.html(tr_html);
        $("#purchaseTable tbody").append(newTr);
        calculateTotal();
        $.each(newTr.find('input[name], select[name]'),function(){
            $('#purchase-form').bootstrapValidator('addField', $(this))
        });
        return true;
    }

    function  calculateTotal()
    {
        var total_qty=0,total_taxable=0, total_tax=0, total_subtotal=0, shipping = 0, discount = 0, grand_total=0;
        $.each($('#purchaseTable tbody tr'),function(){
            var tr = $(this);
            var qty = tr.find('.item_qty').val();
            qty = convertToNumber(qty);

            var rate = tr.find('.item_rate').val();
            rate = convertToNumber(rate);

            var gst = tr.find('.item_gst').val();
            gst = convertToNumber(gst);
            var taxable = parseFloat((qty * rate).toFixed(2));
            var tax = parseFloat(((taxable * gst)/100).toFixed(2));
            var subtotal = taxable + tax;
            tr.find('.item_tax').val(tax);
            tr.find('.tax_value').html(currencyFormat(tax));
            tr.find('.item_subtotal').val(subtotal);
            tr.find('.subtotal_value').html(currencyFormat(subtotal));

            total_qty += qty;
            total_taxable += taxable;
            total_tax += tax;
            total_subtotal += subtotal;
        });

        $("#total_taxable").val(total_taxable);
        $("#total_qty").val(total_qty);
        $("#total_qty_val").html(total_qty);
        $("#total_tax").val(total_tax);
        $("#total_tax_value").html(currencyFormat(total_tax));
        $("#total").val(total_subtotal);
        $("#total_subtotal").html(currencyFormat(total_subtotal));

        shipping = convertToNumber($('input[name=shipping]').val());
        discount = convertToNumber($('input[name=discount]').val());

        grand_total = total_subtotal + shipping - discount;
        $("#grand_total").val(grand_total);
        $("#grand_total_value").html(currencyFormat(grand_total));
    }

    function convertToNumber(x)
    {
        return isNaN(x) || x=="" ? 0  : parseFloat(x);
    }