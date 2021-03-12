$(document).ready(function(){
        $("#add_item").autocomplete({
            // source: 'https://mretailstore.com/purchases/suggestions',
            source: function (request, response) {
                $.ajax({
                    type: 'get',
                    url: 'ajax/itemSuggestionForAllocation',
                    dataType: "json",
                    data: {
                        term: request.term,
                        hotel_id:allocating_hotel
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
                    var row = add_allocation_item(ui.item);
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

        $('#allocationTable').on('change','.item_new_allocation,.item_new_discard',function(){
            calculateTotal();
        });

        $('body').on('click','.remove_row',function(){
            var tr = $(this).closest('tr');
            $.each(tr.find('input[name], select[name]'),function(){
                $('#allocation-form').bootstrapValidator('removeField', $(this));
            });
            tr.remove();
            calculateTotal();
        });
    });

    function add_allocation_item(facility)
    {
        // console.log(facility.row);

        var central_stock = facility.central_stock, hotel_stock=facility.hotel_stock, facility = facility.row;


        var newTr = $("<tr></tr>");
        var row_no = (new Date).getTime();
        var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+facility.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+facility.name+'"/><strong>'+facility.name+'</strong></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][central_stock]" value="'+central_stock+'" class="form-control text-right item_central_stock"><strong>'+central_stock+'</strong></td>';
        tr_html += '<td class="text-right"><input type="hidden" name="item['+row_no+'][hotel_stock]" value="'+hotel_stock+'" class="form-control text-right item_hotel_stock"><strong>'+hotel_stock+'</strong></td>';
        tr_html += '<td><div class="form-group"><input type="text" name="item['+row_no+'][new_allocation]" value="" class="form-control text-right item_new_allocation" min="0" max="'+central_stock+'"></div></td>';
        tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][new_discard]" value="" class="form-control text-right item_new_discard" min="0" max="'+hotel_stock+'"></div></td>';
        tr_html += '<td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
        newTr.html(tr_html);
        $("#allocationTable tbody").append(newTr);
        calculateTotal();
        $.each(newTr.find('input[name], select[name]'),function(){
            $('#allocation-form').bootstrapValidator('addField', $(this))
        });
        return true;
    }

    function  calculateTotal()
    {
        var total_item_new_allocation=0,total_item_new_discard=0;
        $.each($('#allocationTable tbody tr'),function(){
            var tr = $(this);
            var item_new_allocation = tr.find('.item_new_allocation').val();
            item_new_allocation = convertToNumber(item_new_allocation);

            var item_new_discard = tr.find('.item_new_discard').val();
            item_new_discard = convertToNumber(item_new_discard);

            
            total_item_new_allocation += item_new_allocation;
            total_item_new_discard += item_new_discard;
            
        });

        $("input[name=total_allocation]").val(total_item_new_allocation);
        
        $("#total_allocation").html(total_item_new_allocation);

        $("input[name=total_discard]").val(total_item_new_discard);
        
        $("#total_discard").html(total_item_new_discard);
        
       
    }

    function convertToNumber(x)
    {
        return isNaN(x) || x=="" ? 0  : parseFloat(x);
    }