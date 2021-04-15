$(document).ready(function(){
    $("#credit_ledger").change(function(e){
        $("#add_debit_ledger").prop('disabled',$(this).val()=="");
    }).change();
    $('form').data('bootstrapValidator').resetForm();

    $("#add_debit_ledger").autocomplete({
        // source: 'https://mretailstore.com/purchases/suggestions',
        source: function (request, response) {
            $.ajax({
                type: 'get',
                url: 'ajax/ledger_suggestion',
                dataType: "json",
                data: {
                    term: request.term,
                    exclude: $("#credit_ledger").val()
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
            if (ui.content.length == 0) {
                //audio_error.play();
                bootbox.alert('No matching ledger found!', function () {
                    $('#add_debit_ledger').focus();
                });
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
            console.log(ui);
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

    $('#debitLedgerTable').on('change','.item_new_debit',function(){
        var newAmount = $(this).val();
        var ele = $(this);
        if(isNaN(newAmount) || newAmount == 0)
        {
            $(this).val("");
           bootbox.alert('Invalid amount!');
        }
        else if(newAmount < 0)
        {
            bootbox.confirm("You have entered Negative Amount. Are you sure to continue with this?",function(data){
                if(data){
                    calculateTotal();
                    console.log(this);
                    ele.closest('tr').find('.item_new_narration').focus();
                }else
                {
                    ele.val("").focus();
                }
            });
            
            
        }else
        {

            calculateTotal();
        }
    });

    $('body').on('click','.remove_row',function(){
        var tr = $(this).closest('tr');
        $.each(tr.find('input[name], select[name]'),function(){
            $('#journal-form').bootstrapValidator('removeField', $(this));
        });
        tr.remove();
        calculateTotal();
    });

    // $("#journal-form").submit(function(e){
        
    // });
});

function add_allocation_item(ledger)
{
    //console.log(facility);
    var newTr = $("<tr></tr>");
    var row_no = (new Date).getTime();
    var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+ledger.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+ledger.text+'"/><strong>'+ledger.text+'</strong></td>';
    
    tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][amount]" value="" class="form-control text-right item_new_debit"></div></td>';
    tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][narration]" value="" class="form-control item_new_narration"></div></td>';
    tr_html += '<td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
    newTr.html(tr_html);
    $("#debitLedgerTable tbody").append(newTr);
    calculateTotal();
    $.each(newTr.find('input[name], select[name]'),function(){
        $('#journal-form').bootstrapValidator('addField', $(this))
    });
    return true;
}

function  calculateTotal()
{
    var total_debit=0;
    $.each($('#debitLedgerTable tbody tr'),function(){
        var tr = $(this);
        var debit = tr.find('.item_new_debit').val();
        debit = convertToNumber(debit);
        total_debit += debit;
    });
    $("input[name=total_amount]").val(total_debit);
    
    $("#total_amount").html(formatMoney(total_debit));

    $("#credit_ledger").select2('readonly', $("#debitLedgerTable tbody tr").length > 0);
}

