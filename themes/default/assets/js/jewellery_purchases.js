var vatTax = false;
//real_unit_cost
$(document).ready(function () {
$('body a, body button').attr('tabindex', -1);
check_add_item_val();
if (site.settings.set_focus != 1) {
    $('#add_item').focus();
}
// Order level shipping and discoutn localStorage
if (podiscount = localStorage.getItem('podiscount')) {
    $('#podiscount').val(podiscount);
}
$('#potax2').change(function (e) {
    localStorage.setItem('potax2', $(this).val());
});
if (potax2 = localStorage.getItem('potax2')) {
    $('#potax2').select2("val", potax2);
}
$('#postatus').change(function (e) {
    localStorage.setItem('postatus', $(this).val());
});
if (postatus = localStorage.getItem('postatus')) {
    $('#postatus').select2("val", postatus);
}
var old_shipping;
$('#poshipping').focus(function () {
    old_shipping = $(this).val();
}).change(function () {
    if (!is_numeric($(this).val())) {
        $(this).val(old_shipping);
        bootbox.alert(lang.unexpected_value);
        return;
    } else {
        shipping = $(this).val() ? parseFloat($(this).val()) : '0';
    }
    localStorage.setItem('poshipping', shipping);
    var gtotal = ((total + invoice_tax) - order_discount) + shipping;
    $('#gtotal').text(formatMoney(gtotal));
    $('#tship').text(formatMoney(shipping));
});
if (poshipping = localStorage.getItem('poshipping')) {
    shipping = parseFloat(poshipping);
    $('#poshipping').val(shipping);
}

$('#popayment_term').change(function (e) {
    localStorage.setItem('popayment_term', $(this).val());
});
$('#podate').change(function(){
    loadItems();
});
if (popayment_term = localStorage.getItem('popayment_term')) {
    $('#popayment_term').val(popayment_term);
}



    // clear localStorage and reload
    $('#reset').click(function (e) {
        bootbox.confirm(lang.r_u_sure, function (result) {
            if (result) {
                if (localStorage.getItem('poitems')) {
                    localStorage.removeItem('poitems');
                }
                if (localStorage.getItem('podiscount')) {
                    localStorage.removeItem('podiscount');
                }
                if (localStorage.getItem('potax2')) {
                    localStorage.removeItem('potax2');
                }
                if (localStorage.getItem('poshipping')) {
                    localStorage.removeItem('poshipping');
                }
                if (localStorage.getItem('poref')) {
                    localStorage.removeItem('poref');
                }
                if (localStorage.getItem('powarehouse')) {
                    localStorage.removeItem('powarehouse');
                }
                if (localStorage.getItem('ponote')) {
                    localStorage.removeItem('ponote');
                }
                if (localStorage.getItem('posupplier')) {
                    localStorage.removeItem('posupplier');
                }
                if (localStorage.getItem('pocurrency')) {
                    localStorage.removeItem('pocurrency');
                }
                if (localStorage.getItem('poextras')) {
                    localStorage.removeItem('poextras');
                }
                if (localStorage.getItem('podate')) {
                    localStorage.removeItem('podate');
                }
                if (localStorage.getItem('postatus')) {
                    localStorage.removeItem('postatus');
                }
                if (localStorage.getItem('popayment_term')) {
                    localStorage.removeItem('popayment_term');
                }

                $('#modal-loading').show();
                location.reload();
            }
        });
    });

// save and load the fields in and/or from localStorage
var $supplier = $('#posupplier'), $currency = $('#pocurrency');

$('#poref').change(function (e) {
    localStorage.setItem('poref', $(this).val());
});
if (poref = localStorage.getItem('poref')) {
    $('#poref').val(poref);
}
$('#powarehouse').change(function (e) {
    localStorage.setItem('powarehouse', $(this).val());
});
var old_roundOff;
    $('#round_off').focus(function(){
        old_roundOff = $(this).val();
    }).change(function(){
        
        if(!is_numeric($(this).val()))
        {
            $(this).val(old_roundOff);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        round_off = $(this).val();
        setPayable();
    });
if (powarehouse = localStorage.getItem('powarehouse')) {
    $('#powarehouse').select2("val", powarehouse);
}

        $('#ponote').redactor('destroy');
        $('#ponote').redactor({
            buttons: ['formatting', '|', 'alignleft', 'aligncenter', 'alignright', 'justify', '|', 'bold', 'italic', 'underline', '|', 'unorderedlist', 'orderedlist', '|', 'link', '|', 'html'],
            formattingTags: ['p', 'pre', 'h3', 'h4'],
            minHeight: 100,
            changeCallback: function (e) {
                var v = this.get();
                localStorage.setItem('ponote', v);
            }
        });
        if (ponote = localStorage.getItem('ponote')) {
            $('#ponote').redactor('set', ponote);
        }
        $supplier.change(function (e) {
            localStorage.setItem('posupplier', $(this).val());
            $('#supplier_id').val($(this).val());
           $.ajax({
                        type: "get", async: false,
                        url: site.base_url+"suppliers/getSupplier/" + $(this).val(),
                        dataType: "json",
                        success: function (data) {
                            //console.log(data);
                            gst_no = data[0].gst_no;
                            //callback(data[0]);
                            $("#gst_no").val(gst_no);
                            setPayable();
                        }
                    });
        });
        if (posupplier = localStorage.getItem('posupplier')) {
            $supplier.val(posupplier).select2({
                minimumInputLength: 1,
                data: [],
                initSelection: function (element, callback) {
                    $.ajax({
                        type: "get", async: false,
                        url: site.base_url+"suppliers/getSupplier/" + $(element).val(),
                        dataType: "json",
                        success: function (data) {
                           // console.log(data);
                            gst_no = data[0].gst_no;
                            $("#gst_no").val(gst_no);
                            setPayable();
                            callback(data[0]);
                        }
                    });
                },
                ajax: {
                    url: site.base_url + "suppliers/suggestions",
                    dataType: 'json',
                    quietMillis: 15,
                    data: function (term, page) {
                        return {
                            term: term,
                            limit: 10
                        };
                    },
                    results: function (data, page) {
                        //console.log(data);
                        if (data.results != null) {
                            return {results: data.results};
                        } else {
                            return {results: [{id: '', text: 'No Match Found'}]};
                        }
                    }
                }
               // console.log($(this).val())
            });

        } else {
            nsSupplier();
        }

    /*$('.rexpiry').change(function (e) {
        var item_id = $(this).closest('tr').attr('data-item-id');
        poitems[item_id].row.expiry = $(this).val();
        localStorage.setItem('poitems', JSON.stringify(poitems));
    });*/
    // If there is any item in localStorage
if (localStorage.getItem('poitems')) {
    loadItems();
    if(round_off_db !== false){
        $('#round_off').val(round_off_db);
    
        $('#round_off').change();
    }
}
    
if (localStorage.getItem('poextras')) {
    $('#extras').iCheck('check');
    $('#extras-con').show();
}
$('#extras').on('ifChecked', function () {
    localStorage.setItem('poextras', 1);
    $('#extras-con').slideDown();
});
$('#extras').on('ifUnchecked', function () {
    localStorage.removeItem("poextras");
    $('#extras-con').slideUp();
});
$(document).on('change', '.rexpiry', function () {
    var item_id = $(this).closest('tr').attr('data-item-id');
    poitems[item_id].row.expiry = '01/'+$(this).val();
    poitems[item_id].row.expiry_show = $(this).val();
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    $('tr[data-item-id='+item_id+']').find('.rMrp').focus().select();
});
$(document).on('change', '.batch_no_change', function () {
    var item_id = $(this).closest('tr').attr('data-item-id');
    poitems[item_id].row.batch_no = $(this).val();
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    $('tr[data-item-id='+item_id+']').find('.rexpiry').focus().select();
});
$(document).on('change', '.rhsn_code', function () {
    var item_id = $(this).closest('tr').attr('data-item-id');
    poitems[item_id].row.hsn = $(this).val();
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    $('tr[data-item-id='+item_id+']').find('.batch_no_change').focus().select();
});

$(document).on('change', '.rproduct_unit', function () {
    var item_id = $(this).closest('tr').attr('data-item-id');
    poitems[item_id].row.unit = $(this).val();
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    $('tr[data-item-id='+item_id+']').find('.rproduct_unit').focus().select();
});

var old_tax;
$(document).on('focus','select_tax',function(){
    old_tax = $(this).val();
}).on('change', '.select_tax', function () {
    if($(this).val() != old_tax)
    {
    var row = $(this).closest('tr');
    var item_id = row.attr('data-item-id');
    var new_tax = $(this).val();
    poitems[item_id].row.tax_rate = new_tax;
    $.each(tax_rates, function () {
        if (this.id == new_tax) {
            poitems[item_id].tax_rate = this;
        }
    });
    rate_calculator(item_id);
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    //row.find('.rMrp').trigger('change');
    //$('#add_item').focus();
    }
    // $('.select_tax').bind('keypress', function (e) {
    //     if (e.keyCode == 13 || e.keyCode == 9) {
    //         $('#add_item').focus();
    //     }
    // });
    //$('tr[data-item-id='+item_id+']').find('.select_tax').focus().select();
    
});

var old_mrp;
        $(document).on('focus','.rMrp',function(){
            old_mrp = $(this).val();
        }).on('change','.rMrp',function(){
            var row = $(this).closest('tr');
            if(!is_numeric($(this).val()))
            {
                $(this).val(old_mrp);
                bootbox.alert(lang.unexpected_value);
                return;
            }
            var new_mrp = $(this).val();
            var item_id = row.data('item-id');
            poitems[item_id].row.mrp_price = new_mrp;
            rate_calculator(item_id);
            
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems(); 
            $('tr[data-item-id='+item_id+']').find('.rproduct_unit').focus().select();
        });


var old_disc;
$(document).on('focus','.rdiscount',function(){
    old_disc = $(this).val();
}).on('change','.rdiscount',function(){
    var row = $(this).closest('tr');
    if(is_numeric($(this).val()) || $(this).val().trim().indexOf('%') == $(this).val().trim().length-1)
    {
        var new_disc = $(this).val();
        var item_id = row.data('item-id');
        poitems[item_id].row.discount = new_disc;
        localStorage.setItem('poitems', JSON.stringify(poitems));
        loadItems(); 
        $('tr[data-item-id='+item_id+']').find('.select_tax').focus().select();
        
    }else
    {
        $(this).val(old_disc);
        bootbox.alert(lang.unexpected_value);
        return;
    }
    
});

var old_ucost;
$(document).on('focus','.rucost',function(){
    old_ucost = $(this).val();
}).on('change','.rucost',function(){
    var row = $(this).closest('tr');
    if(!is_numeric($(this).val()))
    {
        $(this).val(old_ucost);
        bootbox.alert(lang.unexpected_value);
        return;
    }
    var new_ucost = $(this).val();
    var item_id = row.data('item-id');
    $.each(poitems[item_id].units, function(){
        if(poitems[item_id].row.unit == this.id)
        {
            if(this.base_unit)
            {
                new_ucost = baseToUnitQty(new_ucost, this);
            }
            return false;
        }
    });
    poitems[item_id].row.real_unit_cost = new_ucost;
    poitems[item_id].row.base_unit_cost = new_ucost;
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    $('tr[data-item-id='+item_id+']').find('.rquantity').focus().select();
});

// prevent default action upon enter
$('body').bind('keypress', function (e) {
    if ($(e.target).hasClass('redactor_editor')) {
        return true;
    }
    if (e.keyCode == 13) {
        e.preventDefault();
        return false;
    }
});

// Order tax calcuation
if (site.settings.tax2 != 0) {
    $('#potax2').change(function () {
        localStorage.setItem('potax2', $(this).val());
        loadItems();
        return;
    });
}

// Order discount calcuation
var old_podiscount;
$('#podiscount').focus(function () {
    old_podiscount = $(this).val();
}).change(function () {
    if (is_valid_discount($(this).val())) {
        localStorage.removeItem('podiscount');
        localStorage.setItem('podiscount', $(this).val());
        loadItems();
        return;
    } else {
        $(this).val(old_podiscount);
        bootbox.alert(lang.unexpected_value);
        return;
    }

});


    /* ----------------------
     * Delete Row Method
     * ---------------------- */

     $(document).on('click', '.podel', function () {
        var row = $(this).closest('tr');
        var item_id = row.attr('data-item-id');
        delete poitems[item_id];
        row.remove();
        if(poitems.hasOwnProperty(item_id)) { } else {
            localStorage.setItem('poitems', JSON.stringify(poitems));
            loadItems();
            return;
        }
    });

    /* -----------------------
     * Edit Row Modal Hanlder
     ----------------------- */
     $(document).on('click', '.edit', function () {
        var row = $(this).closest('tr');//
        var row_id = row.attr('id');
        item_id = row.attr('data-item-id');
        item = poitems[item_id];
        console.log(item);
        var qty = row.children().children('.rquantity').val(),
        mrp_price=item.row.mrp,
        product_option = row.children().children('.roption').val(),
        unit_cost_show = formatDecimal(row.children().children('.rucost').val()),
        unit_cost = formatDecimal(row.children().children('.realucost').val()),
        
        discount = row.children().children('.rdiscount').val();
        $('#prModalLabel').text(item.row.name + ' (' + item.row.code + ')');
        var real_unit_cost = item.row.real_unit_cost;
        var net_cost = real_unit_cost;
        if (site.settings.tax1) {
            $('#ptax').select2('val', item.row.tax_rate);
            $('#old_tax').val(item.row.tax_rate);
            var item_discount = 0, ds = discount ? discount : '0';
            if (ds.indexOf("%") !== -1) {
                var pds = ds.split("%");
                if (!isNaN(pds[0])) {
                    item_discount = parseFloat(((real_unit_cost) * parseFloat(pds[0])) / 100);
                } else {
                    item_discount = parseFloat(ds);
                }
            } else {
                item_discount = parseFloat(ds);
            }
            net_cost -= item_discount;
            //alert(net_cost);
            var pr_tax = item.row.tax_rate, pr_tax_val = 0;
            if (pr_tax !== null && pr_tax != 0) {
                $.each(tax_rates, function () {
                    if(this.id == pr_tax){
                        if (this.type == 1) {

                            if (poitems[item_id].row.tax_method == 0) {
                                //alert('('+real_unit_cost+'-'+item_discount+')'+' *'+ this.rate+ '/'+ '('+100+' +'+ parseFloat(this.rate)+')');
                                pr_tax_val = formatDecimal((((real_unit_cost-item_discount) * parseFloat(this.rate)) / (100 + parseFloat(this.rate))), 4);
                                //pr_tax_val = formatDecimal((((real_unit_cost-item_discount) * parseFloat(this.rate)) / 100), 4);
                                pr_tax_rate = formatDecimal(this.rate) + '%';
                                //net_cost -= pr_tax_val;
                                net_cost += pr_tax_val;
                            } else {
                                pr_tax_val = formatDecimal((((real_unit_cost-item_discount) * parseFloat(this.rate)) / 100), 4);
                                pr_tax_rate = formatDecimal(this.rate) + '%';
                            }

                        } else if (this.type == 2) {

                            pr_tax_val = parseFloat(this.rate);
                            pr_tax_rate = this.rate;

                        }
                    }
                });
            }
        }
       // alert(net_cost);
        if (site.settings.product_serial !== 0) {
            $('#pserial').val(row.children().children('.rserial').val());
        }
        var opt = '<p style="margin: 12px 0 0 0;">n/a</p>';
        if(item.options !== false) {
            var o = 1;
            opt = $("<select id=\"poption\" name=\"poption\" class=\"form-control select\" />");
            $.each(item.options, function () {
                if(o == 1) {
                    if(product_option == '') { product_variant = this.id; } else { product_variant = product_option; }
                }
                $("<option />", {value: this.id, text: this.name}).appendTo(opt);
                o++;
            });
        }
        

        uopt = $("<select id=\"punit\" name=\"punit\" class=\"form-control select product_unit\" />");
        $.each(item.units, function () {
           // alert(this.id +'=='+ item.row.unit);
            if(this.id == item.row.unit) {
                $("<option />", {value: this.id, text: this.name, selected:true}).appendTo(uopt);
            } else {
                $("<option />", {value: this.id, text: this.name}).appendTo(uopt);
            }
        });
        var dropdown_type = '[{"id":"F","name":"Flat"},{"id":"P","name":"Persent"}]';
        
        dropdown_type_obj = JSON.parse(dropdown_type);
        
        discount_type = $('<select class="form-control" name="pdiscount_type" id="pdiscount_type">');
        $.each(dropdown_type_obj, function () {
            if(this.id == item.row.pdiscount_type) {
                $("<option />", {value: this.id, text: this.name, selected:true}).appendTo(discount_type);
            } else {
                $("<option />", {value: this.id, text: this.name}).appendTo(discount_type);
            }
        });
        $('#poptions-div').html(opt);
        $('#punits-div').html(uopt);
        $('#pdiscount_type_div').html(discount_type);
        $('select.select').select2({minimumResultsForSearch: 7});
        $('#pquantity').val(qty);
        $('#old_qty').val(qty);
        $('#pcost').val(unit_cost);
        $('#pcost_show').html(' INR '+unit_cost_show);
        
        $('#pmrp').val(formatDecimal(parseFloat(mrp_price)));
        
        $('#batch_no').val(item.row.batch_no);
        $('#punit_cost').val(formatDecimal(parseFloat(unit_cost)+parseFloat(pr_tax_val)));
        $('#poption').select2('val', item.row.option);
        $('#old_cost').val(unit_cost);
        $('#row_id').val(row_id);
        $('#item_id').val(item_id);
        $('#pexpiry').val(row.children().children('.rexpiry').val());
        $('#pdiscount').val(discount);
        $('#net_cost').text(formatMoney(net_cost));
        $('#pro_tax').text(formatMoney(pr_tax_val));
        $('#psubtotal').val('');
        $('#prModal').appendTo("body").modal('show');

    });

    $('#prModal').on('shown.bs.modal', function (e) {
        if($('#poption').select2('val') != '') {
            $('#poption').select2('val', product_variant);
            product_variant = 0;
        }
    });

    $(document).on('change', '#pcost, #ptax, #pdiscount', function () {
        var row = $('#' + $('#row_id').val());
        var item_id = row.attr('data-item-id');
        var unit_cost = parseFloat($('#pcost').val());
        var item = poitems[item_id];
        var ds = $('#pdiscount').val() ? $('#pdiscount').val() : '0';
        if (ds.indexOf("%") !== -1) {
            var pds = ds.split("%");
            if (!isNaN(pds[0])) {
                item_discount = parseFloat(((unit_cost) * parseFloat(pds[0])) / 100);
            } else {
                item_discount = parseFloat(ds);
            }
        } else {
            item_discount = parseFloat(ds);
        }

        //unit_cost -= item_discount;
        unit_cost -= item_discount;

        var pr_tax = $('#ptax').val(), item_tax_method = item.row.tax_method;
        var pr_tax_val = 0, pr_tax_rate = 0;
        if (pr_tax !== null && pr_tax != 0) {
            $.each(tax_rates, function () {
                if(this.id == pr_tax){
                    if (this.type == 1) {

                        if (item_tax_method == 0) {
                            pr_tax_val = formatDecimal((((unit_cost) * parseFloat(this.rate)) / (100 + parseFloat(this.rate))), 4);
                            pr_tax_rate = formatDecimal(this.rate) + '%';
                            unit_cost += pr_tax_val;
                            //unit_cost -= pr_tax_val;
                        } else {
                            pr_tax_val = formatDecimal((((unit_cost) * parseFloat(this.rate)) / 100), 4);
                            pr_tax_rate = formatDecimal(this.rate) + '%';
                        }

                    } else if (this.type == 2) {

                        pr_tax_val = parseFloat(this.rate);
                        pr_tax_rate = this.rate;

                    }
                }
            });
        }

        $('#net_cost').text(formatMoney(unit_cost));
        $('#pro_tax').text(formatMoney(pr_tax_val));
    });
    

    $(document).on('change', '#punit', function () {
        //alert('start');
        // return false;
        var row = $('#' + $('#row_id').val());

        var item_id = row.attr('data-item-id');
        var item = poitems[item_id];

        if (!is_numeric($('#pquantity').val()) || parseFloat($('#pquantity').val()) < 0) {
            $(this).val(old_row_qty);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        var unit = $('#punit').val();

        //alert(unit +'!='+ poitems[item_id].row.base_unit);
        if(unit != poitems[item_id].row.base_unit) {
            $.each(item.units, function() {
                if (this.id == unit) {
                    
                    $('#pcost').val(formatDecimal((parseFloat(item.row.real_unit_cost)), 4)).change();
                    $('#pcost_show').html(formatDecimal((parseFloat(item.row.base_unit_cost)*(unitToBaseQty(1, this))), 4)).change();
                }
            });
        } else {
            $('#pcost').val(formatDecimal(item.row.real_unit_cost)).change();
            $('#pcost_show').val(formatDecimal(item.row.base_unit_cost)).change();
        }
       // alert('end');
    });

    $(document).on('click', '#calculate_unit_price', function () {
        var row = $('#' + $('#row_id').val());
        var item_id = row.attr('data-item-id');
        var item = poitems[item_id];
        if (!is_numeric($('#pquantity').val()) || parseFloat($('#pquantity').val()) < 0) {
            $(this).val(old_row_qty);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        var subtotal = parseFloat($('#psubtotal').val()),
        qty = parseFloat($('#pquantity').val());
        $('#pcost').val(formatDecimal((subtotal/qty), 4)).change();
        return false;
    });

    /* -----------------------
     * Edit Row Method
     ----------------------- */
     $(document).on('click', '#editItem', function () {
        var row = $('#' + $('#row_id').val());
        var item_id = row.attr('data-item-id'), new_pr_tax = $('#ptax').val(), new_pr_tax_rate = {};
        if (new_pr_tax) {
            $.each(tax_rates, function () {
                if (this.id == new_pr_tax) {
                    new_pr_tax_rate = this;
                }
            });
        }

        if (!is_numeric($('#pquantity').val()) || parseFloat($('#pquantity').val()) < 0) {
            $(this).val(old_row_qty);
            bootbox.alert(lang.unexpected_value);
            return;
        }

        var unit = $('#punit').val();
        
        var unit_text = $("#punit option[value='"+unit+"']").text()
        var base_quantity = parseFloat($('#pquantity').val());
        if(unit != poitems[item_id].row.base_unit) {
            $.each(poitems[item_id].units, function(){
                if (this.id == unit) {
                    base_quantity = unitToBaseQty($('#pquantity').val(), this);
                }
            });
        }
        
        poitems[item_id].row.base_unit_cost = parseFloat($('#pcost').val()),
        poitems[item_id].row.fup = 0,
        poitems[item_id].row.qty = parseFloat($('#pquantity').val()),
        poitems[item_id].row.base_quantity = parseFloat(base_quantity),
        poitems[item_id].row.unit = unit,
        poitems[item_id].row.unit_text = unit_text,
        
        poitems[item_id].row.real_unit_cost = parseFloat($('#pcost').val()),

        poitems[item_id].row.mrp_price = parseFloat($('#pmrp').val()),
        poitems[item_id].row.pdiscount_type = $('#pdiscount_type').val(),
        poitems[item_id].row.tax_rate = new_pr_tax,
        poitems[item_id].tax_rate = new_pr_tax_rate,
        poitems[item_id].row.discount = $('#pdiscount').val() ? $('#pdiscount').val() : '0',
        poitems[item_id].row.option = $('#poption').val(),
       // poitems[item_id].row.hsn_code = $('#poption').val(),
        poitems[item_id].row.batch_no = $('#batch_no').val() ? $('#batch_no').val() : '';
        poitems[item_id].row.expiry = $('#pexpiry').val() ? '01/'+$('#pexpiry').val() : '';
        poitems[item_id].row.expiry_show = $('#pexpiry').val() ? $('#pexpiry').val() : '';
        
        
        localStorage.setItem('poitems', JSON.stringify(poitems));
        $('#prModal').modal('hide');
        loadItems();
        return;
    });

    /* ------------------------------
     * Show manual item addition modal
     ------------------------------- */
     $(document).on('click', '#addManually', function (e) {

        $('#mModal').appendTo("body").modal('show');
        return false;
    });
     $('.date_month_year').change(function(e){
        e.preventDefault();
        var row = $(this).closest('tr');
        row.children().children('.date_month_year_date').val('01/'+$(this).val());
       console.log($(this).val());
      });
     $('#lot_discount').change(function(e){
        e.preventDefault();
        var row = $(this).closest('tr');
        
        
        var total_val = $('#totalPayable').attr('data');
        total_val = parseFloat(total_val);
        var ds = $(this).val() ? $(this).val() : '0';
        if(total_val!='' && $(this).val()!=''){
            if (ds.indexOf("%") !== -1) {
                var pds = ds.split("%");
                if (!isNaN(pds[0])) {
                    item_discount = parseFloat(((total_val) * parseFloat(pds[0])) / 100);
                } else {
                    item_discount = parseFloat(ds);
                }
            } else {
                item_discount = parseFloat(ds);
            }
        }
       var total = parseFloat(total_val) - parseFloat(item_discount);
       $('#totalPayable').text(formatMoney(total));
        //alert(item_discount+'--'+$(this).val()+'--'+total_val);
        //row.children().children('.date_month_year_date').val('01/'+$(this).val());
      // console.log($(this).val());
      });
     
    /* --------------------------
     * Edit Row Quantity Method
     -------------------------- */
     var old_row_qty;
     $(document).on("focus", '.rquantity', function () {
        old_row_qty = $(this).val();
    }).on("change", '.rquantity', function () {
        var row = $(this).closest('tr');
        if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0) {
            $(this).val(old_row_qty);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        var new_qty = parseFloat($(this).val()),
        item_id = row.attr('data-item-id');
        poitems[item_id].row.base_quantity = new_qty;
        if(poitems[item_id].row.unit != poitems[item_id].row.base_unit) {
            $.each(poitems[item_id].units, function(){
                if (this.id == poitems[item_id].row.unit) {
                    poitems[item_id].row.base_quantity = unitToBaseQty(new_qty, this);
                }
            });
        }
        poitems[item_id].row.qty = new_qty;
        poitems[item_id].row.received = new_qty;
        localStorage.setItem('poitems', JSON.stringify(poitems));
        loadItems();
        $('tr[data-item-id='+item_id+']').find('.rdiscount').focus().select();
    });

    var old_received;
     $(document).on("focus", '.received', function () {
        old_received = $(this).val();
    }).on("change", '.received', function () {
        var row = $(this).closest('tr');
        new_received = $(this).val() ? $(this).val() : 0;
        if (!is_numeric(new_received)) {
            $(this).val(old_received);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        var new_received = parseFloat($(this).val()),
        item_id = row.attr('data-item-id');
        if (new_received > poitems[item_id].row.qty) {
            $(this).val(old_received);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        unit = formatDecimal(row.children().children('.runit').val()),
        $.each(poitems[item_id].units, function(){
            if (this.id == unit) {
                qty_received = formatDecimal(unitToBaseQty(new_received, this), 4);
            }
        });
        poitems[item_id].row.unit_received = new_received;
        poitems[item_id].row.received = qty_received;
        localStorage.setItem('poitems', JSON.stringify(poitems));
        loadItems();
    });

    /* --------------------------
     * Edit Row Cost Method
     -------------------------- */
     var old_cost;
     $(document).on("focus", '.rcost', function () {
        old_cost = $(this).val();
    }).on("change", '.rcost', function () {
        var row = $(this).closest('tr');
        if (!is_numeric($(this).val())) {
            $(this).val(old_cost);
            bootbox.alert(lang.unexpected_value);
            return;
        }
        var new_cost = parseFloat($(this).val()),
        item_id = row.attr('data-item-id');
        poitems[item_id].row.cost = new_cost;
        localStorage.setItem('poitems', JSON.stringify(poitems));
        loadItems();
    });

    

    $(document).on("click", '#removeReadonly', function () {
     $('#posupplier').select2('readonly', false);
     return false;
 });

    if (po_edit) {
        $('#posupplier').select2("readonly", true);
    }

});

/* -----------------------
 * Misc Actions
 ----------------------- */

function setPayable()
{
    var cDate = new Date();
       if($('#podate').val() != '')
        cDate = new Date($('#podate').val().replace(/(\d\d)\/(\d\d)\/(\d{4})/, "$3-$2-$1"));
        var xDate = new Date('2017/10/07 00:00:00');
        var nDate = new Date('2018/03/31 23:59:59');
        var dtCheck = true;
        if(cDate >= xDate && cDate <= nDate)
            dtCheck = false;
    if(gst_no.trim() == '' && vatTax == false && dtCheck)
        {
            $('#totalPayable').text(formatMoney(parseFloat(payableWithoutGst) + parseFloat(round_off)));
        }else{
            $('#totalPayable').text(formatMoney(parseFloat(payableWithGst) + parseFloat(round_off)));
        }
}

// hellper function for supplier if no localStorage value
function nsSupplier() {
    $('#posupplier').select2({
        minimumInputLength: 1,
        ajax: {
            url: site.base_url + "suppliers/suggestions",
            dataType: 'json',
            quietMillis: 15,
            data: function (term, page) {
                return {
                    term: term,
                    limit: 10
                };
            },
            results: function (data, page) {
                if (data.results != null) {
                    return {results: data.results};
                } else {
                    return {results: [{id: '', text: 'No Match Found'}]};
                }
            }
        }
    });
}

function loadItems() {

    if (localStorage.getItem('poitems')) {
        total = 0;
        count = 1;
        mrp_count = 0;
        taxable_price_count = 0;
        item_cost_count = 0;
        cgst_count = 0;
        sgst_count = 0;
        vat_count = 0;
        an = 1;
        product_tax = 0;
        total_product_tax = 0;
        invoice_tax = 0;
        product_discount = 0;
        order_discount = 0;
        total_discount = 0;
        $("#poTable tbody").empty();
        poitems = JSON.parse(localStorage.getItem('poitems'));
        sortedItems = (site.settings.item_addition == 1) ? _.sortBy(poitems, function(o){return [parseInt(o.order)];}) : poitems;
        var submit_check = true;
        var order_no = new Date().getTime();
        var total_gst_tax = 0;
        
        $.each(sortedItems, function () {
            var item = this;
            if(item.tax_rate)
            {
                if(item.tax_rate.gst_check == 0){
                    vatTax = true;
                    $('#vatTax').val(1);
                }
            }
            //console.log(item);
            var item_id = site.settings.item_addition == 1 ? item.item_id : item.id;
            item.order = item.order ? item.order : order_no++;
            var product_id = item.row.id, item_type = item.row.type, combo_items = item.combo_items;
            var item_cost = item.row.cost; // rate before discount
            var item_oqty = item.row.oqty; // ordered qunatity in base unit
            var item_qty = item.row.qty; //ordered quantity in purchase unit
            var item_bqty = item.row.quantity_balance, item_expiry = item.row.expiry,item_expiry_show = item.row.expiry_show, batch_no_value = item.row.batch_no, item_tax_method = item.row.tax_method;
            var item_ds = item.row.discount; //discount rate
            var item_discount = 0, item_option = item.row.option, item_code = item.row.code, item_name = item.row.name.replace(/"/g, "&#034;").replace(/'/g, "&#039;");
            var hsn_code = item.row.hsn, unit_name='';
            var qty_received = (item.row.received >= 0) ? item.row.received : item.row.qty;
            var item_supplier_part_no = item.row.supplier_part_no ? item.row.supplier_part_no : '';
            if (item.row.new_entry == 1) { item_bqty = item_qty; item_oqty = item_qty; }
            //---------------real_unit_cost------------
            var unit_cost = item.row.real_unit_cost; //rate in base unit
            var price_mrp = item.row.mrp_price;
            var product_unit = item.row.unit, base_quantity = item.row.base_quantity;
            
            var product_unit_text = item.row.unit_text;
            
            var supplier = localStorage.getItem('posupplier'), belong = false;
            
                if (supplier == item.row.supplier1) {
                    belong = true;
                } else
                if (supplier == item.row.supplier2) {
                    belong = true;
                } else
                if (supplier == item.row.supplier3) {
                    belong = true;
                } else
                if (supplier == item.row.supplier4) {
                    belong = true;
                } else
                if (supplier == item.row.supplier5) {
                    belong = true;
                }
                var unit_qty_received = qty_received;
                // if bae unit of product has been changed after purchase
                var unit_change = true;
                if(item.units)
                {
                    $.each(item.units, function(){
                        if(this.id == product_unit)
                            unit_change = false;
                    });
                }
                if(unit_change)
                    product_unit = item.row.base_unit;
                //End - Gaurav

                $select = $("<select name='product_unit[]' class='select form-control rproduct_unit'></select>");
                        //$('<option />',{value:0,text:'Select unit'}).appendTo($select);
                if(item.units)
                {
                    $.each(item.units, function(){
                        
                        
                        if(this.id == item.row.base_unit)
                        unit_name = this.name;
                           
                        if(this.id == product_unit){
                            //unit_change = false;
                            $('<option />',{value:this.id, text:this.name, selected:'selected'}).appendTo($select);
                        }
                        else{
                            $('<option />',{value:this.id, text:this.name}).appendTo($select);
                        }
                        
                        

                    });
                }

                // tabindex='"+((site.settings.set_focus == 1) ? an : (an+1))+"'
                $taxSelect = $("<select name='product_tax[]' class='select form-control select_tax' ></select>");
                $('<option />',{value:0,text:'Select Tax'}).appendTo($taxSelect);
                if(tax_rates)
                {
                    $.each(tax_rates, function(){
                        
                        
                        
                           
                        if(this.id == item.row.tax_rate)
                            $('<option />',{value:this.id, text:this.name, selected:'selected'}).appendTo($taxSelect);
                        else
                            $('<option />',{value:this.id, text:this.name}).appendTo($taxSelect);
                        
                        

                    });
                }


                
                
                if(item.row.fup != 1 && product_unit != item.row.base_unit) {
                    $.each(item.units, function(){
                        if (this.id == product_unit) {
                            base_quantity = formatDecimal(unitToBaseQty(item.row.qty, this), 4);
                            unit_qty_received = item.row.unit_received ? item.row.unit_received : formatDecimal(baseToUnitQty(qty_received, this), 4);
                            unit_cost = formatDecimal((parseFloat(item.row.real_unit_cost)*(unitToBaseQty(1, this))), 4);
                        }
                    });
                }else if(product_unit == item.row.base_unit && unit_change){
                    base_quantity = formatDecimal(item.row.qty,4);
                    item.row.base_unit_cost = item.row.cost;
                    item.row.real_unit_cost = item.row.cost;
                    unit_cost = formatDecimal(item.row.real_unit_cost,4);
                }
                var ds = item_ds ? item_ds : '0';
                if (ds.indexOf("%") !== -1) {
                    var pds = ds.split("%");
                    if (!isNaN(pds[0])) {
                        item_discount = formatDecimal((parseFloat(((unit_cost) * parseFloat(pds[0])) / 100)), 4);
                    } else {
                        item_discount = formatDecimal(ds,4);
                       
                    }
                } else {
                     item_discount = formatDecimal(ds,4);
                     
                }
                product_discount += parseFloat(item_discount * item_qty);
                unit_cost = unit_cost-item_discount;
                var pr_tax = item.tax_rate;
                var gst_check = item.tax_rate.gst_check;
                var pr_tax_val = 0, pr_tax_rate = 0;
                if (site.settings.tax1 == 1) {
                    if (pr_tax !== false) {
                        if (pr_tax.type == 1) {
                            if (item_tax_method == '0') {
                                pr_tax_val = formatDecimal(((unit_cost) * parseFloat(pr_tax.rate)) / (100 + parseFloat(pr_tax.rate)), 4);
                                pr_tax_rate = formatDecimal(pr_tax.rate,4) + '%';
                            } else {
                                pr_tax_val = formatDecimal(((unit_cost) * parseFloat(pr_tax.rate)) / 100, 4);
                                pr_tax_rate = formatDecimal(pr_tax.rate,4) + '%';
                            }

                        } else if (pr_tax.type == 2) {

                            pr_tax_val = parseFloat(pr_tax.rate);
                            pr_tax_rate = pr_tax.rate;

                        }
                        product_tax += pr_tax_val * item_qty;
                    }
                }
                item_cost = item_tax_method == 0 ? formatDecimal(unit_cost+pr_tax_val, 4) : formatDecimal(unit_cost,4); //rate after discount
                old_unit_cost = formatDecimal(item_cost + item_discount,4);
                unit_cost = formatDecimal(unit_cost+item_discount, 4);
                var sel_opt = '';
                $.each(item.options, function () {
                    if(this.id == item_option) {
                        sel_opt = this.name;
                    }
                });

            var row_no = (new Date).getTime();
            var newTr = $('<tr id="row_' + row_no + '" class="row_' + item_id + '" data-item-id="' + item_id + '"></tr>');
            tr_html = '<td><input name="product_id[]" type="hidden" class="rid" value="' + product_id + '"><input name="product[]" type="hidden" class="rcode" value="' + item_code + '"><input name="product_name[]" type="hidden" class="rname" value="' + item_name + '"><input name="product_option[]" type="hidden" class="roption" value="' + item_option + '"><input name="part_no[]" type="hidden" class="rpart_no" value="' + item_supplier_part_no + '"><span class="sname" id="name_' + row_no + '">'+ item_name +(sel_opt != '' ? ' ('+sel_opt+')' : '')+' <span class="label label-default">'+item_supplier_part_no+'</span></span><a href="'+site.base_url + "products/edit_in_modal/" + product_id+'" class="tip" data-toggle="modal" data-target="#myModal" data-original-title="Edit Product"><i class="fa fa-edit"></i></a></td>';
            //tr_html += '<td>' + item_code +'</td>';
            // <i class="pull-right fa fa-edit tip edit" id="' + row_no + '" data-item="' + item_id + '" title="Edit" style="cursor:pointer;"></i>
            tr_html += '<td><input type="text" name="hsn_code[]" onClick="this.select();" class="form-control rhsn_code" value="'+hsn_code+'"></td>';
            //---------------------product unit
            
            //product_unit+
            //' + item_code +' - '
            //--------------------------add batch no
            var require_batch = '';
                if(batch_no_value==''){ 
                    //submit_check = false;
                   // require_batch = 'required_signal';
				   submit_check = true;
                    require_batch = '';
				   }
                tr_html += '<td><input class="form-control batch_no_change '+require_batch+'" onClick="this.select();" name="batch_no[]" type="text" value="' + batch_no_value + '" data-id="' + row_no + '" data-item="' + item_id + '" id="batch_' + row_no + '"></td>';
            //--------------------------add batch no 

            if (site.settings.product_expiry == 1) {
                //date
                var require_exp = '';
                if(item_expiry_show=='' || item_expiry_show==undefined){ 
                   // submit_check = false;
                  //  require_exp = 'required_signal';
				   submit_check = true;
                    require_exp = '';
				  }
                tr_html += '<td><input class="form-control date_month_year_date" name="expiry[]" type="hidden" value="' + item_expiry + '" data-id="' + row_no + '" data-item="' + item_id + '" id="expiry_' + row_no + '"><input class="form-control date_month_year rexpiry '+require_exp+'" name="expiry_show[]" type="text" value="' + (item_expiry_show== undefined?'':item_expiry_show) + '" data-id="' + row_no + '" data-item="' + item_id + '" id="expiry_show_' + row_no + '"></td>';
            }
            tr_html += '<td class="text-right"><div class="input-group"><input class="form-control text-right rMrp" name="mrp[]" onClick="this.select();" type="text" id="price_mrp_' + row_no + '" value="' + formatDecimal(price_mrp) + '"><span class="input-group-addon">'+unit_name+'</span></div></td>';

            tr_html += '<td>'+$select.get(0).outerHTML+'</td>';

            tr_html += '<td class="text-right"><input class="form-control input-sm text-right rcost" name="net_cost[]" type="hidden" id="cost_' + row_no + '" value="' + item_cost + '"><input type="hidden" name="unit_cost[]" value="'+unit_cost+'"><input class="form-control rucost text-right" name="unit_cost_dis[]" type="text" onClick="this.select();" value="' + formatDecimal(unit_cost) + '"><input class="realucost" name="real_unit_cost[]" type="hidden" value="' + item.row.real_unit_cost + '"></td>';//formatMoney(item_cost)

            //<input name="product_unit[]" type="hidden" class="runit" value="' + product_unit + '">
            tr_html += '<td><input name="quantity_balance[]" type="hidden" class="rbqty" value="' + item_bqty + '"><input class="form-control text-center rquantity" name="quantity[]" type="text" value="' + formatDecimal(item_qty) + '" data-id="' + row_no + '" data-item="' + item_id + '" id="quantity_' + row_no + '" onClick="this.select();"><input name="product_base_quantity[]" type="hidden" class="rbase_quantity" value="' + base_quantity + '"></td>';
            if (po_edit) {
                //tr_html += '<td class="rec_con"><input name="ordered_quantity[]" type="hidden" class="oqty" value="' + item_oqty + '"><input class="form-control text-center received" name="received[]" type="text" value="' + formatDecimal(unit_qty_received) + '" data-id="' + row_no + '" data-item="' + item_id + '" id="received_' + row_no + '" onClick="this.select();"><input name="received_base_quantity[]" type="hidden" class="rrbase_quantity" value="' + qty_received + '"></td>';
            }
            if (site.settings.product_discount == 1) {
                //tr_html += '<td class="text-right"><input class="form-control input-sm rdiscount" name="product_discount[]" type="hidden" id="discount_' + row_no + '" value="' + item_ds + '"><span class="text-right sdiscount text-danger" id="sdiscount_' + row_no + '"><input type="text" name="item_discount[]" id="item_discount_' + row_no + '" value="' + (0 - (item_discount * item_qty)) + '">'+ formatMoney(0 - (item_discount * item_qty)) +'</span></td>';
                tr_html += '<td class="text-right"><input class="form-control rdiscount smallControl" onClick="this.select();" name="product_discount[]" type="text" id="discount_' + row_no + '" value="' + item_ds + '"><span class="text-right sdiscount text-danger" id="sdiscount_' + row_no + '">'+ formatMoney(0 - (item_discount * item_qty)) +'</span></td>';

            }
            
            tr_html += '<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' + row_no + '">' ;
            //---------------------------------------------subtotal
           // if(gst_no.trim() != '')
                tr_html +=  formatMoney(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(item_qty))); 
          //  else
             //   tr_html += formatMoney((parseFloat(item_cost) * parseFloat(item_qty))) ;
            
            //tr_html +=  formatMoney(unit_cost);
            tr_html += '</span></td>';
            if (site.settings.tax1 == 1) {
             //---------------------------------------------taxable price   
                //' + formatMoney(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(item_qty))) + '
                // <input class="form-control input-sm text-right rproduct_tax" name="product_tax[]" type="hidden" id="product_tax_' + row_no + '" value="' + pr_tax.id + '">
                tr_html += '<td class="text-right"><span class="text-right sproduct_tax" id="sproduct_tax_' + row_no + '">' ;
                tr_html += formatMoney((parseFloat(item_cost) * parseFloat(item_qty))) ;
                tr_html += '</span></td>';
                //' + (pr_tax_rate ? '(' + pr_tax_rate + ')' : '') + ' ' + formatMoney(pr_tax_val * item_qty) + '
                //taxable_price = ((parseFloat(old_unit_cost) + parseFloat(pr_tax_val)) * parseFloat(item_qty));
                taxable_price =(parseFloat(item_cost) * parseFloat(item_qty));
            }
            tr_html += '<td>'+$taxSelect.get(0).outerHTML+'</td>';
            var total_tax_for_single_item = 0;
            if(item.tax_rate)
            {
                vat_persent = item.tax_rate.rate;
                new_value_persent = parseFloat(item.tax_rate.rate)/2
                cgst_persent = formatDecimal(new_value_persent);
                sgst_persent = formatDecimal(new_value_persent);
            }else{
                vat_persent = 0;
                sgst_persent = 0;
                cgst_persent = 0;
            }
            if(pr_tax_val != ''){
                tax_rate_persent = item.tax_rate.rate;
                vat_value = pr_tax_val;
                new_value = pr_tax_val / 2;
                //-------------------------------------------
                //taxable_price
                 total_tax_for_single_item = parseFloat(taxable_price) * (parseFloat(tax_rate_persent) /100);
                //-------------------------------------------
                cgst = new_value;
                sgst = new_value;
                //vat_persent = tax_rate_persent;
                //new_value_persent = tax_rate_persent / 2;
                //cgst_persent = new_value_persent;
                //sgst_persent = new_value_persent;
            }else{
                vat_value = 0;
                cgst = 0;
                sgst = 0;
                // vat_persent = 0;
                // sgst_persent = 0;
                // cgst_persent = 0;
            }

            tr_html += '<td data="'+total_tax_for_single_item+'">'+(gst_check!=0?cgst_persent:0)+'%</td>';
            tr_html += '<td>'+(gst_check!=0?sgst_persent:0)+'%</td>';
            //--------------------------------------------------gst_check
            tr_html += '<td>'+(gst_check!=1?vat_persent:0)+'%</td>';
            //--------------------------------------------------gst_check
            tr_html += '<td class="text-center"><i class="fa fa-times tip podel" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i></td>';
            newTr.html(tr_html);
            newTr.prependTo("#poTable");
          //  if(gst_no.trim() != '')
                total += formatDecimal(((parseFloat(item_cost) + parseFloat(pr_tax_val)) * parseFloat(item_qty)), 4);
           // else
           //     total += formatDecimal((parseFloat(item_cost) * parseFloat(item_qty)), 4);
            total_gst_tax += parseFloat(total_tax_for_single_item);
            count += parseFloat(item_qty);
            mrp_count += parseFloat(price_mrp);
            item_cost_count += parseFloat(item.row.real_unit_cost);
            //parseFloat(item_cost);
            taxable_price_count += parseFloat(taxable_price);
            cgst_count += (gst_check==1?cgst:0);
            sgst_count += (gst_check==1?sgst:0);
            vat_count += (gst_check!=1?vat_value:0);
            total_tax_for_single_item;
            //vat_count 
            an++;
            if(!belong)
                $('#row_' + row_no).addClass('warning');
        });
        //alert(submit_check);
        
        var col = 6;
        if (site.settings.product_expiry == 1) { col++; }
        var tfoot = '<tr id="tfoot" class="tfoot active"><th colspan="'+col+'">Total</th>';
        if (po_edit) {
           // tfoot += '<th class="rec_con"></th>';
        }
        
       // tfoot += '<th class="text-right">'+formatNumber(mrp_count)+'</th>';
       // tfoot += '<th class="text-right">'+formatNumber(item_cost_count)+'</th>';
        
        tfoot += '<th class="text-center">' + formatNumber(parseFloat(count) - 1) + '</th>';
        if (site.settings.product_discount == 1) {
            tfoot += '<th class="text-right">'+formatMoney(product_discount)+'</th>';
        }
        
        tfoot += '<th class="text-right">'+formatMoney(total)+'</th>';
        if (site.settings.tax1 == 1) {
            tfoot += '<th class="text-right">'+formatMoney(taxable_price_count)+'</th>';
            //'+formatMoney(product_tax)+'
        }
        tfoot += '<th></th>';
        //tfoot += '<th class="text-right">'+formatMoney(cgst_count)+'</th>';
        //tfoot += '<th class="text-right">'+formatMoney(sgst_count)+'</th>';
        tfoot += '<th class="text-right">'+formatMoney(total_gst_tax/2)+'</th>';
        tfoot += '<th class="text-right">'+formatMoney(total_gst_tax/2)+'</th>';
        
        //--------------------------------------------------gst_check
        tfoot += '<th class="text-right">'+formatMoney(vat_count)+'</th>';
        //--------------------------------------------------gst_check
        tfoot += '<th class="text-center"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th></tr>';
        $('#poTable tfoot').html(tfoot);

        // Order level discount calculations
        if (podiscount = localStorage.getItem('podiscount')) {
            var ds = podiscount;
            if (ds.indexOf("%") !== -1) {
                var pds = ds.split("%");
                if (!isNaN(pds[0])) {
                    order_discount = formatDecimal(((total * parseFloat(pds[0])) / 100), 4);
                } else {
                    order_discount = formatDecimal(ds,4);
                }
            } else {
                order_discount = formatDecimal(ds,4);
            }
        }

        // Order level tax calculations
        if (site.settings.tax2 != 0) {
            if (potax2 = localStorage.getItem('potax2')) {
                $.each(tax_rates, function () {
                    if (this.id == potax2) {
                        if (this.type == 2) {
                            invoice_tax = formatDecimal(this.rate,4);
                        }
                        if (this.type == 1) {
                            invoice_tax = formatDecimal((((total - order_discount) * this.rate) / 100), 4);
                        }
                    }
                });
            }
        }
        total_discount = parseFloat(order_discount + product_discount);
        // Totals calculations after item addition
        gtotal = ((total + invoice_tax) - order_discount) + shipping;
        $('#total').text(formatMoney(total));
        $('#titems').text((an-1)+' ('+(parseFloat(count)-1)+')');
        $('#tds').text(formatMoney(order_discount));
        if (site.settings.tax1) {
            $('#ttax1').text(formatMoney(product_tax));
        }
        if (site.settings.tax2 != 0) {
            $('#ttax2').text(formatMoney(invoice_tax));
        }
        
        $('#gtotal').text(formatMoney(gtotal));
        
        
       // round_off = Math.round(gtotal)-gtotal;
        
        payableWithGst = gtotal;
        payableWithoutGst = gtotal - product_tax;


        // payableWithGst = formatMoney(gtotal + round_off);
        // payableWithoutGst = formatMoney(gtotal - product_tax +round_off);
       var cDate = new Date();
       if($('#podate').val() != '')
        cDate = new Date($('#podate').val().replace(/(\d\d)\/(\d\d)\/(\d{4})/, "$3-$2-$1"));
        var xDate = new Date('2017/10/07 00:00:00');
        var nDate = new Date('2018/03/31 23:59:59');
        var dtCheck = true;
        if(cDate >= xDate && cDate <= nDate)
            dtCheck = false;
        if(gst_no.trim() == '' && vatTax == false && dtCheck)
        {
            //$('#PayableTd').show();
            // $('#totalPayable').attr('data',payableWithoutGst_wf);
            // if($('#lot_discount').val()!=''){
            //     payableWithoutGst = payableWithoutGst_wf - parseFloat($('#lot_discount').val());
            //     xx('payableWithoutGst'+payableWithoutGst);
            //     payableWithoutGst = formatMoney(payableWithoutGst);
            // }
            round_off = Math.round(payableWithoutGst) - payableWithoutGst;
            $('#round_off').val(formatDecimal(round_off));
            $('#totalPayable').text(formatMoney(parseFloat(payableWithoutGst) + parseFloat(round_off)));
        }else{
            //$('#PayableTd').hide();
            // $('#totalPayable').attr('data',payableWithGst_wf);
            // if($('#lot_discount').val()!=''){
            //     payableWithGst_wf = parseFloat(payableWithGst_wf) - parseFloat($('#lot_discount').val());
            //     xx('payableWithGst_wf'+payableWithGst_wf);
            //     payableWithGst = formatMoney(payableWithGst_wf);
            //     xx('payableWithoutGst'+payableWithoutGst);
            // }
            round_off = Math.round(payableWithGst) - payableWithGst;
            $('#round_off').val(formatDecimal(round_off));
            $('#totalPayable').text(formatMoney(parseFloat(payableWithGst)+parseFloat(round_off)));
        }
        if (an > parseInt(site.settings.bc_fix) && parseInt(site.settings.bc_fix) > 0) {
            $("html, body").animate({scrollTop: $('#sticker').offset().top}, 500);
            $(window).scrollTop($(window).scrollTop() + 1);
        }
        
        
        // code here
        //alert(submit_check);
        if(submit_check==false){
            
            $("#add_pruchase").attr('disabled','disabled');
        }else{
            $("#add_pruchase").removeAttr('disabled');
        }
   
        //$('select.select').select2({'minimumResultsForSearch':7});
        set_page_focus();

    }
}

/* -----------------------------
 * Add Purchase Iten Function
 * @param {json} item
 * @returns {Boolean}
 ---------------------------- */
 function add_purchase_item(item) {
    if (count == 1) {
        poitems = {};
        if ($('#posupplier').val()) {
            $('#posupplier').select2("readonly", true);
        } else {
            bootbox.alert(lang.select_above);
            item = null;
            return;
        }
    }
    if (item == null)
        return;

    var item_id = site.settings.item_addition == 1 ? item.item_id : item.id;
    if (poitems[item_id]) {

        var new_qty = parseFloat(poitems[item_id].row.qty) + 1;
        poitems[item_id].row.base_quantity = new_qty;
        if(poitems[item_id].row.unit != poitems[item_id].row.base_unit) {
            $.each(poitems[item_id].units, function(){
                if (this.id == poitems[item_id].row.unit) {
                    poitems[item_id].row.base_quantity = unitToBaseQty(new_qty, this);
                }
            });
        }
        poitems[item_id].row.qty = new_qty;

    } else {
        poitems[item_id] = item;
    }
    poitems[item_id].order = new Date().getTime();
    //console.log(poitems);
    localStorage.setItem('poitems', JSON.stringify(poitems));
    loadItems();
    return true;

}

if (typeof (Storage) === "undefined") {
    $(window).bind('beforeunload', function (e) {
        if (count > 1) {
            var message = "You will loss data!";
            return message;
        }
    });
}
function xx(separator) {
  //var args = Array.prototype.slice.call(arguments, 1);
  //console.log(args.join(separator));
  //console.log(separator);
  //return args.join(separator);
}

