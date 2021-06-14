var total_debit=0, credit_balance = 0;
var dates = {};
$(document).ready(function(){
    $("#credit_ledger").change(function(e){
        var ele = $(this);
        console.log(e);
        if(e.added)
        {
            credit_balance = e.added.closing_balance;
            if(e.added.closing_balance <= 0)
            {
                bootbox.confirm("Selected ledger has insufficient balance. Are you sure to continue with this?",function(data){
                    if(!data){
                        if(e.removed !== null)
                        {
                            credit_balance = e.removed.closing_balance;
                            ele.val(e.removed.id).trigger('change');
                        }else
                        {
                            credit_balance = 0;
                            ele.select2("val", "").trigger('change');
                        }
                    }
                });
            }
        }
        $("#add_debit_ledger").prop('disabled',$(this).val()=="");
    }).change();
    var credit_ledger=$("#credit_ledger").val(), voucher_type=$('#voucher_type').val();
    if($("#debitLedgerTable tbody tr").length > 0)
    {
        $("#debitLedgerTable tbody tr").each(function(){
            var tr = $(this);
            var debit_ledger = tr.find('.ledger_id').val();
            var debit_ledger_group="";
            $.ajax({
                type: 'get',
                url: 'ajax/voucher_reference',
                dataType: "json",
                async:false,
                data: {
                    debit_ledger: debit_ledger,
                    debit_ledger_group:debit_ledger_group,
                    credit_ledger: credit_ledger,
                    voucher_type:voucher_type
                },
                success: function (data) {
                    var purposeTd='', referenceTd='',alterReference='';
                    var row_no = tr.find('.row_id').val();
                    var purpose_value = tr.find('td.purpose_td').html().trim();
                    var refernce_value = tr.find('td.reference_td').html().trim();
                    var amount_value = tr.find('td.amount_td').html().trim();

                    var purposeInput = $('<select name=item['+row_no+'][purpose]" class="form-control purpose_select"></select>');
                    var referencInput = $('<select name=item['+row_no+'][reference]" class="form-control reference_select"></select>');
                    var amountText = $('<input type="text" name="item['+row_no+'][amount]" class="form-control text-right item_new_debit" value="'+amount_value+'" required/>');

                    alterReference = '<input type="text" name="item['+row_no+'][alter_reference]" class="form-control reference_text hide"/>';
                    if(data.data_type == 'purchase')
                    {
                        //purchase
                        purposeInput.append(new Option('Purchase','purchase',purpose_value=='purchase')).append(new Option('Other','other',purpose_value=='other'));
                        referencInput.append(new Option('Select...'),'');
                        $.each(data.result,function(){
                            var opt = new Option(this.invoice_no,this.id,this.id==refernce_value);
                            opt.setAttribute('data-total',this.grand_total);
                            opt.setAttribute('data-paid',this.paid);
                            opt.setAttribute('data-balance',(this.grand_total - this.paid));
                            opt.setAttribute('data-date',this.purchase_date);
                            referencInput.append(opt);
                        });


                    }
                    else if(data.data_type == 'bookings')
                    {
                        //bookings
                        purposeInput.append(new Option('Booking','booking',purpose_value=='booking')).append(new Option('Other','other',purpose_value=='other'));
                        referencInput.append(new Option('Select...'),'');
                        $.each(data.result,function(){
                            var opt = new Option(this.order_id,this.id,this.id==refernce_value);
                            opt.setAttribute('data-balance',this.gross_amount);
                            opt.setAttribute('data-date',this.create_date);
                            referencInput.append(opt);
                        });
                        amountText.prop('readonly',true);
                    }
                    else
                    {
                        //textbox
                        purposeInput = $('<input type="text" class="form-control purpose_text" name="item['+row_no+'][purpose]" value="'+purpose_value+'"/>');
                        referencInput = $('<input type="text" class="form-control reference_text" name="item['+row_no+'][alter_reference]" value="'+refernce_value+'"/>');
                        alterReference = '';
                    }

                    purposeTd = '<div class="form-group">' + purposeInput.prop('outerHTML') + '</div>';
                    referenceTd = '<div class="form-group">' + referencInput.prop('outerHTML') + alterReference + '</div>';
                    var amountTd = '<div class="form-group">' + amountText.prop('outerHTML') + '</div>';

                    tr.find('td.purpose_td').html(purposeTd);
                    tr.find('td.reference_td').html(referenceTd);
                    tr.find('td.amount_td').html(amountTd);
                }
            });
        });
    }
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
        if(isNaN(newAmount) || newAmount === 0)
        {
            $(this).val("");
           bootbox.alert('Invalid amount!');
        }
        else if(newAmount < 0)
        {
            bootbox.confirm("You have entered Negative Amount. Are you sure to continue with this?",function(data){
                if(data){
                    calculateTotal();
                    //console.log(this);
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
        delete dates[tr.attr("id")];
        tr.remove();
        validate_date();
        calculateTotal();
    });

    $('body').on('change','.purpose_select',function(){
        var tr = $(this).closest('tr');
        tr.find('.reference_select,.reference_text').toggleClass('hide');
        if($(this).val() == 'booking')
        {
            tr.find('.item_new_debit').prop('readonly',true);
        }
        else
        {
            tr.find('.item_new_debit').prop('readonly',false);
        }
        $('form').data('bootstrapValidator').resetForm();
        // if($(this).val() == 'other')
        // {
        //     tr.find('.reference_select').hide();
        //     tr.find('.reference_text').show();
        // }
        // else
        // {
        //     tr.find('.reference_text').hide();
        //     tr.find('.reference_select').show();
        // }
    });

    $('body').on('change','.reference_select',function(){
        var tr = $(this).closest('tr');
        var selected=$(this).find(':selected');
        tr.find('.item_new_debit').val(selected.data('balance')).attr('max',selected.data('balance'));
        $('#journal-form').bootstrapValidator('removeField', tr.find('.item_new_debit'));
        $('#journal-form').bootstrapValidator('addField', tr.find('.item_new_debit'));
        if(selected.data('date') != undefined)
        {
            dates[tr.attr("id")] = selected.data('date');
            
        }
        else
        {
            delete dates[tr.attr("id")];
        }
        validate_date();
        calculateTotal();
    });
    var invalidCheckDone = false;
    

    $('form').bootstrapValidator().on('submit', function (e) {
      if (!e.isDefaultPrevented() && !invalidCheckDone) {
        if(total_debit != 0 && $("#credit_ledger").val() != "" && total_debit > credit_balance)
        {
           
            bootbox.confirm("This transaction will cause Negative Balance in your Credit Ledger. Are you sure to continue with it?",function(data){
               if(!data)
               {
                   $('form').data('bootstrapValidator').resetForm();
                    invalidCheckDone = false;
               }
               else{
                    invalidCheckDone = true;
                    
                    $('form').bootstrapValidator().trigger('submit');       
               }
               
            });
            return false;
        }
        else{
                
            return true;
        }
      }
    });

    // $("#journal-form").submit(function(e){
        
    // });
});

function validate_date() {
    var c = 0;
    for(var ele in dates)
    {
        c++;
    }
    if(c > 0)
    {
        var only_dates = [];
        $.each(dates,function(i,v){
            if(v != ""){
                only_dates.push(new Date(v));
            }
        });
        var valid_date = _.max(only_dates);
        // console.log(only_dates, valid_date);
        $("#txn_date").data('datetimepicker').setStartDate(valid_date);
        var selectedDate = new moment($("#txn_date").data('datetimepicker').date);
        if(selectedDate.isBefore(valid_date))
        {
            $('#journal-form').bootstrapValidator('updateStatus', $("#txn_date"),'INVALID');
        }else
        {
            $('#journal-form').bootstrapValidator('revalidateField', $("#txn_date"));
        }
    }
}

function add_allocation_item(ledger)
{
    $.ajax({
        type: 'get',
        url: 'ajax/voucher_reference',
        dataType: "json",
        data: {
            debit_ledger: ledger.id,
            debit_ledger_group:ledger.ledger_group_id,
            credit_ledger: $("#credit_ledger").val(),
            voucher_type:$('#voucher_type').val()
        },
        success: function (data) {
            console.log(data);
            var row_no = (new Date).getTime();
            var purposeTd='', referenceTd='',alterReference='';
            var purposeInput = $('<select name=item['+row_no+'][purpose]" class="form-control purpose_select"></select>');
            var referencInput = $('<select name=item['+row_no+'][reference]" class="form-control reference_select"></select>');
            var amountText = $('<input type="text" name="item['+row_no+'][amount]" class="form-control text-right item_new_debit" required/>');
            alterReference = '<input type="text" name="item['+row_no+'][alter_reference]" class="form-control reference_text hide"/>';
            if(data.data_type == 'purchase')
            {
                //purchase
                purposeInput.append(new Option('Purchase','purchase')).append(new Option('Other','other'));
                referencInput.append(new Option('Select...'),'');
                $.each(data.result,function(){
                    var opt = new Option(this.invoice_no,this.id);
                    opt.setAttribute('data-total',this.grand_total);
                    opt.setAttribute('data-paid',this.paid);
                    opt.setAttribute('data-balance',(this.grand_total - this.paid));
                    opt.setAttribute('data-date',this.purchase_date);
                    referencInput.append(opt);
                });


            }
            else if(data.data_type == 'bookings')
            {
                //bookings
                purposeInput.append(new Option('Booking','booking')).append(new Option('Other','other'));
                referencInput.append(new Option('Select...'),'');
                $.each(data.result,function(){
                    var opt = new Option(this.order_id,this.id);
                    opt.setAttribute('data-balance',this.gross_amount);
                    opt.setAttribute('data-date',this.create_date);
                    referencInput.append(opt);
                });
                amountText.prop('readonly',true);
            }
            else
            {
                //textbox
                purposeInput = $('<input type="text" class="form-control purpose_text" name="item['+row_no+'][purpose]"/>');
                referencInput = $('<input type="text" class="form-control reference_text" name="item['+row_no+'][alter_reference]"/>');
                alterReference = '';
            }

            purposeTd = '<td><div class="form-group">' + purposeInput.prop('outerHTML') + '</div></td>';
            referenceTd = '<td><div class="form-group">' + referencInput.prop('outerHTML') + alterReference + '</div></td>';
            //console.log(facility);
            var newTr = $("<tr id='"+row_no+"'></tr>");
            var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+ledger.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+ledger.text+'"/><strong>'+ledger.text+'</strong></td>';
            tr_html += purposeTd + referenceTd;
            tr_html += '<td class="text-right"><div class="form-group">'+amountText.prop('outerHTML')+'</div></td>';
            tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][narration]" value="" class="form-control item_new_narration"></div></td>';
            tr_html += '<td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
            newTr.html(tr_html);
            $("#debitLedgerTable tbody").append(newTr);
            calculateTotal();
            $.each(newTr.find('input[name], select[name]'),function(){
                $('#journal-form').bootstrapValidator('addField', $(this))
            });
        }
    });
    // //console.log(facility);
    // var newTr = $("<tr></tr>");
    // var row_no = (new Date).getTime();
    // var tr_html = '<td><input type="hidden" name="item['+row_no+'][id]" value="'+ledger.id+'"/><input type="hidden" name="item['+row_no+'][name]" value="'+ledger.text+'"/><strong>'+ledger.text+'</strong></td>';
    
    // tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][amount]" value="" class="form-control text-right item_new_debit"></div></td>';
    // tr_html += '<td class="text-right"><div class="form-group"><input type="text" name="item['+row_no+'][narration]" value="" class="form-control item_new_narration"></div></td>';
    // tr_html += '<td class="text-center"><button type="button" class="btn btn-sm remove_row"><i class="fa fa-times"></i></button></td>';
    // newTr.html(tr_html);
    // $("#debitLedgerTable tbody").append(newTr);
    // calculateTotal();
    // $.each(newTr.find('input[name], select[name]'),function(){
    //     $('#journal-form').bootstrapValidator('addField', $(this))
    // });
    // return true;
}

function  calculateTotal()
{
    total_debit = 0;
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

