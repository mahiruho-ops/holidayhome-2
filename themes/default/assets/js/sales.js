$(document).ready(function (e) {
	$('body a, body button').attr('tabindex', -1);
	check_add_item_val();
	if (site.settings.set_focus != 1) {
		$('#add_item').focus();
	}
	var $customer = $('#slcustomer');
    $customer.change(function (e) {
        localStorage.setItem('slcustomer', $(this).val());
        //$('#slcustomer_id').val($(this).val());
    });
    if (slcustomer = localStorage.getItem('slcustomer')) {
        $customer.val(slcustomer).select2({
            minimumInputLength: 1,
            data: [],
            initSelection: function (element, callback) {
                $.ajax({
                    type: "get", async: false,
                    url: site.base_url+"customers/getCustomer/" + $(element).val(),
                    dataType: "json",
                    success: function (data) {
                        callback(data[0]);
                    }
                });
            },
            ajax: {
                url: site.base_url + "customers/suggestions",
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
    } else {
        nsCustomer();
    }

// Order level shipping and discount localStorage
if (sldiscount = localStorage.getItem('sldiscount')) {
	$('#sldiscount').val(sldiscount);
}
$('#sltax2').change(function (e) {
	localStorage.setItem('sltax2', $(this).val());
    $('#sltax2').val($(this).val());
});
if (sltax2 = localStorage.getItem('sltax2')) {
	$('#sltax2').select2("val", sltax2);
}
$('#slsale_status').change(function (e) {
	localStorage.setItem('slsale_status', $(this).val());
});
if (slsale_status = localStorage.getItem('slsale_status')) {
	$('#slsale_status').select2("val", slsale_status);
}
$('#slpayment_status').change(function (e) {
	var ps = $(this).val();
	localStorage.setItem('slpayment_status', ps);
	if (ps == 'partial' || ps == 'paid') {
		if(ps == 'paid') {
			$('#amount_1').val(formatDecimal(parseFloat(((total + invoice_tax) - order_discount) + shipping)));
		}
		$('#payments').slideDown();
		$('#pcc_no_1').focus();
	} else {
		$('#payments').slideUp();
	}
});
// if (slpayment_status = localStorage.getItem('slpayment_status')) {
// 	$('#slpayment_status').select2("val", slpayment_status);
// 	var ps = slpayment_status;
// 	if (ps == 'partial' || ps == 'paid') {
// 		$('#payments').slideDown();
// 		$('#pcc_no_1').focus();
// 	} else {
// 		$('#payments').slideUp();
// 	}
// }

$(document).on('change', '.paid_by', function () {
	var p_val = $(this).val();
	localStorage.setItem('paid_by', p_val);
	$('#rpaidby').val(p_val);
	if (p_val == 'cash' ||  p_val == 'other') {
		$('.pcheque_1').hide();
		$('.pcc_1').hide();
		$('.pcash_1').show();
		$('#payment_note_1').focus();
	} else if (p_val == 'CC') {
		$('.pcheque_1').hide();
		$('.pcash_1').hide();
		$('.pcc_1').show();
		$('#pcc_no_1').focus();
	} else if (p_val == 'Cheque') {
		$('.pcc_1').hide();
		$('.pcash_1').hide();
		$('.pcheque_1').show();
		$('#cheque_no_1').focus();
	} else {
		$('.pcheque_1').hide();
		$('.pcc_1').hide();
		$('.pcash_1').hide();
	}
	if (p_val == 'gift_card') {
		$('.gc').show();
		$('.ngc').hide();
		$('#gift_card_no').focus();
	} else {
		$('.ngc').show();
		$('.gc').hide();
		$('#gc_details').html('');
	}
});

if (paid_by = localStorage.getItem('paid_by')) {
	var p_val = paid_by;
	$('.paid_by').select2("val", paid_by);
	$('#rpaidby').val(p_val);
	if (p_val == 'cash' ||  p_val == 'other') {
		$('.pcheque_1').hide();
		$('.pcc_1').hide();
		$('.pcash_1').show();
		$('#payment_note_1').focus();
	} else if (p_val == 'CC') {
		$('.pcheque_1').hide();
		$('.pcash_1').hide();
		$('.pcc_1').show();
		$('#pcc_no_1').focus();
	} else if (p_val == 'Cheque') {
		$('.pcc_1').hide();
		$('.pcash_1').hide();
		$('.pcheque_1').show();
		$('#cheque_no_1').focus();
	} else {
		$('.pcheque_1').hide();
		$('.pcc_1').hide();
		$('.pcash_1').hide();
	}
	if (p_val == 'gift_card') {
		$('.gc').show();
		$('.ngc').hide();
		$('#gift_card_no').focus();
	} else {
		$('.ngc').show();
		$('.gc').hide();
		$('#gc_details').html('');
	}
}

if (gift_card_no = localStorage.getItem('gift_card_no')) {
	$('#gift_card_no').val(gift_card_no);
}
$('#gift_card_no').change(function (e) {
	localStorage.setItem('gift_card_no', $(this).val());
});

if (amount_1 = localStorage.getItem('amount_1')) {
	$('#amount_1').val(amount_1);
}
$('#amount_1').change(function (e) {
	localStorage.setItem('amount_1', $(this).val());
});

if (paid_by_1 = localStorage.getItem('paid_by_1')) {
	$('#paid_by_1').val( paid_by_1);
}
$('#paid_by_1').change(function (e) {
	localStorage.setItem('paid_by_1', $(this).val());
});

if (pcc_holder_1 = localStorage.getItem('pcc_holder_1')) {
	$('#pcc_holder_1').val(pcc_holder_1);
}
$('#pcc_holder_1').change(function (e) {
	localStorage.setItem('pcc_holder_1', $(this).val());
});

if (pcc_type_1 = localStorage.getItem('pcc_type_1')) {
	$('#pcc_type_1').select2("val", pcc_type_1);
}
$('#pcc_type_1').change(function (e) {
	localStorage.setItem('pcc_type_1', $(this).val());
});

if (pcc_month_1 = localStorage.getItem('pcc_month_1')) {
	$('#pcc_month_1').val( pcc_month_1);
}
$('#pcc_month_1').change(function (e) {
	localStorage.setItem('pcc_month_1', $(this).val());
});

if (pcc_year_1 = localStorage.getItem('pcc_year_1')) {
	$('#pcc_year_1').val(pcc_year_1);
}
$('#pcc_year_1').change(function (e) {
	localStorage.setItem('pcc_year_1', $(this).val());
});

if (pcc_no_1 = localStorage.getItem('pcc_no_1')) {
	$('#pcc_no_1').val(pcc_no_1);
}
$('#pcc_no_1').change(function (e) {
	var pcc_no = $(this).val();
	localStorage.setItem('pcc_no_1', pcc_no);
	var CardType = null;
	var ccn1 = pcc_no.charAt(0);
	if(ccn1 == 4)
		CardType = 'Visa';
	else if(ccn1 == 5)
		CardType = 'MasterCard';
	else if(ccn1 == 3)
		CardType = 'Amex';
	else if(ccn1 == 6)
		CardType = 'Discover';
	else
		CardType = 'Visa';

	$('#pcc_type_1').select2("val", CardType);
});

if (cheque_no_1 = localStorage.getItem('cheque_no_1')) {
	$('#cheque_no_1').val(cheque_no_1);
}
$('#cheque_no_1').change(function (e) {
	localStorage.setItem('cheque_no_1', $(this).val());
});

if (payment_note_1 = localStorage.getItem('payment_note_1')) {
	$('#payment_note_1').redactor('set', payment_note_1);
}
$('#payment_note_1').redactor('destroy');
$('#payment_note_1').redactor({
	buttons: ['formatting', '|', 'alignleft', 'aligncenter', 'alignright', 'justify', '|', 'bold', 'italic', 'underline', '|', 'unorderedlist', 'orderedlist', '|', 'link', '|', 'html'],
	formattingTags: ['p', 'pre', 'h3', 'h4'],
	minHeight: 100,
	changeCallback: function (e) {
		var v = this.get();
		localStorage.setItem('payment_note_1', v);
	}
});

var old_payment_term;
$('#slpayment_term').focus(function () {
	old_payment_term = $(this).val();
}).change(function (e) {
	var new_payment_term = $(this).val() ? parseFloat($(this).val()) : 0;
	if (!is_numeric($(this).val())) {
		$(this).val(old_payment_term);
		bootbox.alert(lang.unexpected_value);
		return;
	} else {
		localStorage.setItem('slpayment_term', new_payment_term);
		$('#slpayment_term').val(new_payment_term);
	}
});
if (slpayment_term = localStorage.getItem('slpayment_term')) {
	$('#slpayment_term').val(slpayment_term);
}

var old_shipping;
$('#slshipping').focus(function () {
	old_shipping = $(this).val();
}).change(function () {
	if (!is_numeric($(this).val())) {
		$(this).val(old_shipping);
		bootbox.alert(lang.unexpected_value);
		return;
	} else {
		shipping = $(this).val() ? parseFloat($(this).val()) : '0';
	}
	localStorage.setItem('slshipping', shipping);
	var gtotal = ((total + invoice_tax) - order_discount) + shipping;
	$('#gtotal').text(formatMoney(gtotal));
	$('#tship').text(formatMoney(shipping));
});
if (slshipping = localStorage.getItem('slshipping')) {
	shipping = parseFloat(slshipping);
	$('#slshipping').val(shipping);
} else {
	shipping = 0;
}
$('#add_sale, #edit_sale').attr('disabled', true);
$(document).on('change', '.rserial', function () {
	var item_id = $(this).closest('tr').attr('data-item-id');
	slitems[item_id].row.serial = $(this).val();
	localStorage.setItem('slitems', JSON.stringify(slitems));
});

// If there is any item in localStorage
if (localStorage.getItem('slitems')) {
	loadItems();
}

	// clear localStorage and reload
	$('#reset').click(function (e) {
		bootbox.confirm(lang.r_u_sure, function (result) {
			if (result) {
				if (localStorage.getItem('slitems')) {
					localStorage.removeItem('slitems');
				}
				if (localStorage.getItem('sldiscount')) {
					localStorage.removeItem('sldiscount');
				}
				if (localStorage.getItem('sltax2')) {
					localStorage.removeItem('sltax2');
				}
				if (localStorage.getItem('slshipping')) {
					localStorage.removeItem('slshipping');
				}
				if (localStorage.getItem('slref')) {
					localStorage.removeItem('slref');
				}
				if (localStorage.getItem('slwarehouse')) {
					localStorage.removeItem('slwarehouse');
				}
				if (localStorage.getItem('slnote')) {
					localStorage.removeItem('slnote');
				}
				if (localStorage.getItem('slinnote')) {
					localStorage.removeItem('slinnote');
				}
				if (localStorage.getItem('slcustomer')) {
					localStorage.removeItem('slcustomer');
				}
				if (localStorage.getItem('slcurrency')) {
					localStorage.removeItem('slcurrency');
				}
				if (localStorage.getItem('sldate')) {
					localStorage.removeItem('sldate');
				}
				if (localStorage.getItem('slstatus')) {
					localStorage.removeItem('slstatus');
				}
				if (localStorage.getItem('slbiller')) {
					localStorage.removeItem('slbiller');
				}
				if (localStorage.getItem('gift_card_no')) {
					localStorage.removeItem('gift_card_no');
				}

				$('#modal-loading').show();
				location.reload();
			}
		});
});

// save and load the fields in and/or from localStorage

$('#slref').change(function (e) {
	localStorage.setItem('slref', $(this).val());
});
if (slref = localStorage.getItem('slref')) {
	$('#slref').val(slref);
}

$('#slwarehouse').change(function (e) {
	localStorage.setItem('slwarehouse', $(this).val());
});
if (slwarehouse = localStorage.getItem('slwarehouse')) {
	$('#slwarehouse').select2("val", slwarehouse);
}

	$('#slnote').redactor('destroy');
	$('#slnote').redactor({
		buttons: ['formatting', '|', 'alignleft', 'aligncenter', 'alignright', 'justify', '|', 'bold', 'italic', 'underline', '|', 'unorderedlist', 'orderedlist', '|', 'link', '|', 'html'],
		formattingTags: ['p', 'pre', 'h3', 'h4'],
		minHeight: 100,
		changeCallback: function (e) {
			var v = this.get();
			localStorage.setItem('slnote', v);
		}
	});
	if (slnote = localStorage.getItem('slnote')) {
		$('#slnote').redactor('set', slnote);
	}
	$('#slinnote').redactor('destroy');
	$('#slinnote').redactor({
		buttons: ['formatting', '|', 'alignleft', 'aligncenter', 'alignright', 'justify', '|', 'bold', 'italic', 'underline', '|', 'unorderedlist', 'orderedlist', '|', 'link', '|', 'html'],
		formattingTags: ['p', 'pre', 'h3', 'h4'],
		minHeight: 100,
		changeCallback: function (e) {
			var v = this.get();
			localStorage.setItem('slinnote', v);
		}
	});
	if (slinnote = localStorage.getItem('slinnote')) {
		$('#slinnote').redactor('set', slinnote);
	}

	// prevent default action usln enter
	$('body').bind('keypress', function (e) {
		if ($(e.target).hasClass('redactor_editor')) {
			return true;
		}
		if (e.keyCode == 13) {
			e.preventDefault();
			return false;
		}
	});

	// Order tax calculation
	if (site.settings.tax2 != 0) {
		$('#sltax2').change(function () {
			localStorage.setItem('sltax2', $(this).val());
			loadItems();
			return;
		});
	}

	// Order discount calculation
	var old_sldiscount;
	$('#sldiscount').focus(function () {
		old_sldiscount = $(this).val();
	}).change(function () {
		var new_discount = $(this).val() ? $(this).val() : '0';
		if (is_valid_discount(new_discount)) {
			localStorage.removeItem('sldiscount');
			localStorage.setItem('sldiscount', new_discount);
			loadItems();
			return;
		} else {
			$(this).val(old_sldiscount);
			bootbox.alert(lang.unexpected_value);
			return;
		}

	});


	/* ----------------------
	 * Delete Row Method
	 * ---------------------- */
	$(document).on('click', '.sldel', function () {
		var row = $(this).closest('tr');
		var item_id = row.attr('data-item-id');
		delete slitems[item_id];
		row.remove();
		if(slitems.hasOwnProperty(item_id)) { } else {
			localStorage.setItem('slitems', JSON.stringify(slitems));
			loadItems();
			return;
		}
	});


	/* -----------------------
	 * Edit Row Modal Hanlder
	 ----------------------- */
	 $(document).on('click', '.edit', function () {
		var row = $(this).closest('tr');
		var row_id = row.attr('id');
		item_id = row.attr('data-item-id');
		item = slitems[item_id];
		var qty = row.children().children('.rquantity').val(),
		product_option = row.children().children('.roption').val(),
		unit_price = formatDecimal(row.children().children('.ruprice').val()),
		discount = row.children().children('.rdiscount').val();
		if(item.options !== false) {
			$.each(item.options, function () {
				if(this.id == item.row.option && this.price != 0 && this.price != '' && this.price != null) {
					unit_price = parseFloat(item.row.real_unit_price)+parseFloat(this.price);
				}
			});
		}
		var real_unit_price = item.row.real_unit_price;
		var net_price = unit_price;
		$('#prModalLabel').text(item.row.name + ' (' + item.row.code + ')');
		if (site.settings.tax1) {
			$('#ptax').select2('val', item.row.tax_rate);
	 		$('#old_tax').val(item.row.tax_rate);
	 		var item_discount = 0, ds = discount ? discount : '0';
	 		if (ds.indexOf("%") !== -1) {
	 			var pds = ds.split("%");
	 			if (!isNaN(pds[0])) {
	 				item_discount = formatDecimal(parseFloat(((unit_price) * parseFloat(pds[0])) / 100), 4);
	 			} else {
	 				item_discount = parseFloat(ds);
	 			}
	 		} else {
	 			item_discount = parseFloat(ds);
	 		}
	 		net_price -= item_discount;
	 		var pr_tax = item.row.tax_rate, pr_tax_val = 0;
 		    if (pr_tax !== null && pr_tax != 0) {
 		        $.each(tax_rates, function () {
 		        	if(this.id == pr_tax){
 			        	if (this.type == 1) {

 			        		if (slitems[item_id].row.tax_method == 0) {
 			        			pr_tax_val = formatDecimal((((net_price) * parseFloat(this.rate)) / (100 + parseFloat(this.rate))), 4);
 			        			pr_tax_rate = formatDecimal(this.rate) + '%';
 			        			net_price -= pr_tax_val;
 			        		} else {
 			        			pr_tax_val = formatDecimal((((net_price) * parseFloat(this.rate)) / 100), 4);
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
		} else {
            product_variant = 0;
        }

		uopt = $("<select id=\"punit\" name=\"punit\" class=\"form-control select\" />");
		$.each(item.units, function () {
			if(this.id == item.row.unit) {
				$("<option />", {value: this.id, text: this.name, selected:true}).appendTo(uopt);
			} else {
				$("<option />", {value: this.id, text: this.name}).appendTo(uopt);
			}
		});

		$('#poptions-div').html(opt);
		$('#punits-div').html(uopt);
		$('select.select').select2({minimumResultsForSearch: 7});
		$('#pquantity').val(qty);
		$('#old_qty').val(qty);
		$('#pprice').val(unit_price);
		$('#punit_price').val(formatDecimal(parseFloat(unit_price)+parseFloat(pr_tax_val)));
		$('#poption').select2('val', item.row.option);
		$('#old_price').val(unit_price);
		$('#row_id').val(row_id);
		$('#item_id').val(item_id);
		$('#pserial').val(row.children().children('.rserial').val());
		$('#pdiscount').val(discount);
		$('#net_price').text(formatMoney(net_price));
	    $('#pro_tax').text(formatMoney(pr_tax_val));
		$('#prModal').appendTo("body").modal('show');

	});

	$('#prModal').on('shown.bs.modal', function (e) {
		if($('#poption').select2('val') != '') {
			$('#poption').select2('val', product_variant);
			product_variant = 0;
		}
	});

	$(document).on('change', '#pprice, #ptax, #pdiscount', function () {
	    var row = $('#' + $('#row_id').val());
	    var item_id = row.attr('data-item-id');
	    var unit_price = parseFloat($('#pprice').val());
	    var item = slitems[item_id];
	    var ds = $('#pdiscount').val() ? $('#pdiscount').val() : '0';
	    if (ds.indexOf("%") !== -1) {
	        var pds = ds.split("%");
	        if (!isNaN(pds[0])) {
	            item_discount = parseFloat(((unit_price) * parseFloat(pds[0])) / 100);
	        } else {
	            item_discount = parseFloat(ds);
	        }
	    } else {
	        item_discount = parseFloat(ds);
	    }
	    unit_price -= item_discount;
	    var pr_tax = $('#ptax').val(), item_tax_method = item.row.tax_method;
	    var pr_tax_val = 0, pr_tax_rate = 0;
	    if (pr_tax !== null && pr_tax != 0) {
	        $.each(tax_rates, function () {
	        	if(this.id == pr_tax){
		        	if (this.type == 1) {

		        		if (item_tax_method == 0) {
		        			pr_tax_val = formatDecimal(((unit_price) * parseFloat(this.rate)) / (100 + parseFloat(this.rate)), 4);
		        			pr_tax_rate = formatDecimal(this.rate) + '%';
		        			unit_price -= pr_tax_val;
		        		} else {
		        			pr_tax_val = formatDecimal((((unit_price) * parseFloat(this.rate)) / 100), 4);
		        			pr_tax_rate = formatDecimal(this.rate) + '%';
		        		}

		        	} else if (this.type == 2) {

		        		pr_tax_val = parseFloat(this.rate);
		        		pr_tax_rate = this.rate;

		        	}
		        }
		    });
	    }

	    $('#net_price').text(formatMoney(unit_price));
	    $('#pro_tax').text(formatMoney(pr_tax_val));
	});

	$(document).on('change', '#punit', function () {
	    var row = $('#' + $('#row_id').val());
	    var item_id = row.attr('data-item-id');
	    var item = slitems[item_id];
	    if (!is_numeric($('#pquantity').val()) || parseFloat($('#pquantity').val()) < 0) {
	        $(this).val(old_row_qty);
	        bootbox.alert(lang.unexpected_value);
	        return;
	    }
	    var opt = $('#poption').val(), unit = $('#punit').val(), base_quantity = $('#pquantity').val(), aprice = 0;
	    if(item.options !== false) {
	    	$.each(item.options, function () {
	    		if(this.id == opt && this.price != 0 && this.price != '' && this.price != null) {
	    			aprice = parseFloat(this.price);
	    		}
	    	});
	    }
	    if(unit != slitems[item_id].row.base_unit) {
	    	$.each(item.units, function(){
	    		if (this.id == unit) {
	    			base_quantity = unitToBaseQty($('#pquantity').val(), this);
	    			$('#pprice').val(formatDecimal(((parseFloat(item.row.base_unit_price+aprice))*unitToBaseQty(1, this)), 4)).change();
	    		}
	    	});
	    } else {
	    	$('#pprice').val(formatDecimal(item.row.base_unit_price+aprice)).change();
	    }
	});

	/* -----------------------
	 * Edit Row Method
	 ----------------------- */
	 $(document).on('click', '#editItem', function () {
		var row = $('#' + $('#row_id').val());
		var item_id = row.attr('data-item-id'), new_pr_tax = $('#ptax').val(), new_pr_tax_rate = false;
		if (new_pr_tax) {
			$.each(tax_rates, function () {
				if (this.id == new_pr_tax) {
					new_pr_tax_rate = this;
				}
			});
		}
		var price = parseFloat($('#pprice').val());
		if(item.options !== false) {
			var opt = $('#poption').val();
			$.each(item.options, function () {
				if(this.id == opt && this.price != 0 && this.price != '' && this.price != null) {
					price = price-parseFloat(this.price);
				}
			});
		}
		if (site.settings.product_discount == 1 && $('#pdiscount').val()) {
			if(!is_valid_discount($('#pdiscount').val()) || $('#pdiscount').val() > price) {
				bootbox.alert(lang.unexpected_value);
				return false;
			}
		}
		if (!is_numeric($('#pquantity').val()) || parseFloat($('#pquantity').val()) < 0) {
		    $(this).val(old_row_qty);
		    bootbox.alert(lang.unexpected_value);
		    return;
		}
		var unit = $('#punit').val();
		var base_quantity = parseFloat($('#pquantity').val());
		if(unit != slitems[item_id].row.base_unit) {
			$.each(slitems[item_id].units, function(){
				if (this.id == unit) {
					base_quantity = unitToBaseQty($('#pquantity').val(), this);
				}
			});
		}
		slitems[item_id].row.fup = 1,
		slitems[item_id].row.qty = parseFloat($('#pquantity').val()),
		slitems[item_id].row.base_quantity = parseFloat(base_quantity),
		slitems[item_id].row.real_unit_price = price,
		slitems[item_id].row.unit = unit,
		slitems[item_id].row.tax_rate = new_pr_tax,
	 	slitems[item_id].tax_rate = new_pr_tax_rate,
		slitems[item_id].row.discount = $('#pdiscount').val() ? $('#pdiscount').val() : '',
		slitems[item_id].row.option = $('#poption').val() ? $('#poption').val() : '',
		slitems[item_id].row.serial = $('#pserial').val();
		localStorage.setItem('slitems', JSON.stringify(slitems));
		$('#prModal').modal('hide');

		loadItems();
		return;
	});

	/* -----------------------
	 * Product option change
	 ----------------------- */
	$(document).on('change', '#poption', function () {
		var row = $('#' + $('#row_id').val()), opt = $(this).val();
		var item_id = row.attr('data-item-id');
		var item = slitems[item_id];
		var unit = $('#punit').val(), base_quantity = parseFloat($('#pquantity').val()), base_unit_price = item.row.base_unit_price;
		if(unit != slitems[item_id].row.base_unit) {
			$.each(slitems[item_id].units, function(){
				if (this.id == unit) {
					base_unit_price = formatDecimal((parseFloat(item.row.base_unit_price)*(unitToBaseQty(1, this))), 4)
					base_quantity = unitToBaseQty($('#pquantity').val(), this);
				}
			});
		}
		$('#pprice').val(parseFloat(base_unit_price)).trigger('change');
		if(item.options !== false) {
			$.each(item.options, function () {
				if(this.id == opt && this.price != 0 && this.price != '' && this.price != null) {
					$('#pprice').val(parseFloat(base_unit_price)+(parseFloat(this.price))).trigger('change');
				}
			});
		}
	});

	 /* ------------------------------
	 * Sell Gift Card modal
	 ------------------------------- */
	 $(document).on('click', '#sellGiftCard', function (e) {
		if (count == 1) {
			slitems = {};
			if ($('#slwarehouse').val() && $('#slcustomer').val()) {
				$('#slcustomer').select2("readonly", true);
				$('#slwarehouse').select2("readonly", true);
			} else {
				bootbox.alert(lang.select_above);
				item = null;
				return false;
			}
		}
		$('#gcModal').appendTo("body").modal('show');
		return false;
	});

	 $(document).on('click', '#addGiftCard', function (e) {
		var mid = (new Date).getTime(),
		gccode = $('#gccard_no').val(),
		gcname = $('#gcname').val(),
		gcvalue = $('#gcvalue').val(),
		gccustomer = $('#gccustomer').val(),
		gcexpiry = $('#gcexpiry').val() ? $('#gcexpiry').val() : '',
		gcprice = parseFloat($('#gcprice').val());
		if(gccode == '' || gcvalue == '' || gcprice == '' || gcvalue == 0 || gcprice == 0) {
			$('#gcerror').text('Please fill the required fields');
			$('.gcerror-con').show();
			return false;
		}

		var gc_data = new Array();
		gc_data[0] = gccode;
		gc_data[1] = gcvalue;
		gc_data[2] = gccustomer;
		gc_data[3] = gcexpiry;
		//if (typeof slitems === "undefined") {
		//    var slitems = {};
		//}

		$.ajax({
			type: 'get',
			url: site.base_url+'sales/sell_gift_card',
			dataType: "json",
			data: { gcdata: gc_data },
			success: function (data) {
				if(data.result === 'success') {
					slitems[mid] = {"id": mid, "item_id": mid, "label": gcname + ' (' + gccode + ')', "row": {"id": mid, "code": gccode, "name": gcname, "quantity": 1, "price": gcprice, "real_unit_price": gcprice, "tax_rate": 0, "qty": 1, "type": "manual", "discount": "0", "serial": "", "option":""}, "tax_rate": false, "options":false};
					localStorage.setItem('slitems', JSON.stringify(slitems));
					loadItems();
					$('#gcModal').modal('hide');
					$('#gccard_no').val('');
					$('#gcvalue').val('');
					$('#gcexpiry').val('');
					$('#gcprice').val('');
				} else {
					$('#gcerror').text(data.message);
					$('.gcerror-con').show();
				}
			}
		});
		return false;
	});

	/* ------------------------------
	 * Show manual item addition modal
	 ------------------------------- */
	 $(document).on('click', '#addManually', function (e) {
		if (count == 1) {
			slitems = {};
			if ($('#slwarehouse').val() && $('#slcustomer').val()) {
				$('#slcustomer').select2("readonly", true);
				$('#slwarehouse').select2("readonly", true);
			} else {
				bootbox.alert(lang.select_above);
				item = null;
				return false;
			}
		}
		$('#mnet_price').text('0.00');
		$('#mpro_tax').text('0.00');
		$('#mModal').appendTo("body").modal('show');
		return false;
	});

	 $(document).on('click', '#addItemManually', function (e) {
		var mid = (new Date).getTime(),
		mcode = $('#mcode').val(),
		mname = $('#mname').val(),
		mtax = parseInt($('#mtax').val()),
		mqty = parseFloat($('#mquantity').val()),
		mdiscount = $('#mdiscount').val() ? $('#mdiscount').val() : '0',
		unit_price = parseFloat($('#mprice').val()),
		mtax_rate = {};
        if (mcode && mname && mqty && unit_price) {
            $.each(tax_rates, function () {
                if (this.id == mtax) {
                    mtax_rate = this;
                }
            });

            slitems[mid] = {"id": mid, "item_id": mid, "label": mname + ' (' + mcode + ')', "row": {"id": mid, "code": mcode, "name": mname, "quantity": mqty, "price": unit_price, "unit_price": unit_price, "real_unit_price": unit_price, "tax_rate": mtax, "tax_method": 0, "qty": mqty, "type": "manual", "discount": mdiscount, "serial": "", "option":""}, "tax_rate": mtax_rate, 'units': false, "options":false};
            localStorage.setItem('slitems', JSON.stringify(slitems));
            loadItems();
        }
        $('#mModal').modal('hide');
        $('#mcode').val('');
        $('#mname').val('');
        $('#mtax').val('');
        $('#mquantity').val('');
        $('#mdiscount').val('');
        $('#mprice').val('');
		return false;
	});

	$(document).on('change', '#mprice, #mtax, #mdiscount', function () {
	    var unit_price = parseFloat($('#mprice').val());
	    var ds = $('#mdiscount').val() ? $('#mdiscount').val() : '0';
	    if (ds.indexOf("%") !== -1) {
	        var pds = ds.split("%");
	        if (!isNaN(pds[0])) {
	            item_discount = parseFloat(((unit_price) * parseFloat(pds[0])) / 100);
	        } else {
	            item_discount = parseFloat(ds);
	        }
	    } else {
	        item_discount = parseFloat(ds);
	    }
	    unit_price -= item_discount;
	    var pr_tax = $('#mtax').val(), item_tax_method = 0;
	    var pr_tax_val = 0, pr_tax_rate = 0;
	    if (pr_tax !== null && pr_tax != 0) {
	        $.each(tax_rates, function () {
	        	if(this.id == pr_tax){
		        	if (this.type == 1) {

		        		if (item_tax_method == 0) {
		        			pr_tax_val = formatDecimal((((unit_price) * parseFloat(this.rate)) / (100 + parseFloat(this.rate))), 4);
		        			pr_tax_rate = formatDecimal(this.rate) + '%';
		        			unit_price -= pr_tax_val;
		        		} else {
		        			pr_tax_val = formatDecimal((((unit_price) * parseFloat(this.rate)) / 100), 4);
		        			pr_tax_rate = formatDecimal(this.rate) + '%';
		        		}

		        	} else if (this.type == 2) {

		        		pr_tax_val = parseFloat(this.rate);
		        		pr_tax_rate = this.rate;

		        	}
		        }
		    });
	    }

	    $('#mnet_price').text(formatMoney(unit_price));
	    $('#mpro_tax').text(formatMoney(pr_tax_val));
	});

	var old_unit;
	$(document).on('focus','.r_unit',function(){
		old_unit = $(this).val();
	}).on('change','.r_unit',function(){
		var row = $(this).closest('tr');
		var new_unit = $(this).val();
		item_id = row.attr('data-item-id');
		slitems[item_id].row.product_unit_id = new_unit;
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});
	$(document).on('change','.r_batch',function(){
		var row = $(this).closest('tr');
		var new_batch = $(this).val();
		item_id = row.attr('data-item-id');
		$.each(slitems[item_id].stocks,function(){
			if(this.id == new_batch)
				this.selected = true;
			else
				this.selected = false;
		});
		// slitems[item_id].row.product_unit_id = new_unit;
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});
	/* --------------------------
	 * Edit Row Quantity Method
	--------------------------- */
	var old_rounding;
	$(document).on("focus","#rounding",function(){
		old_rounding = $(this).val();
	}).on("change","#rounding",function(){
		var row = $(this).closest("tr");
		if(!is_numeric($(this).val()))
		{
			$(this).val(old_rounding);
			bootbox.alert(lang.unexpected_value);
			return;
		}
		loadItems();
	});
	var old_row_qty;
	$(document).on("focus", '.r_quantity', function () {
		old_row_qty = $(this).val();
	}).on("change", '.r_quantity', function () {
		var row = $(this).closest('tr');
		if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0) {
			$(this).val(old_row_qty);
			bootbox.alert(lang.unexpected_value);
			return;
		}
		var new_qty = parseFloat($(this).val()),
		item_id = row.attr('data-item-id');
		slitems[item_id].row.quantity = new_qty;
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});
	var old_sales_rate;
	$(document).on("focus", '.r_sale_rate', function () {
		old_sales_rate = $(this).val();
	}).on("change", '.r_sale_rate', function () {
		var row = $(this).closest('tr');
		if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0) {
			$(this).val(old_sales_rate);
			bootbox.alert(lang.unexpected_value);
			return;
		}
		var new_sales_rate = parseFloat($(this).val()),
		item_id = row.attr('data-item-id');
		slitems[item_id].row.sales_rate = new_sales_rate;
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});
	var old_discount;
	$(document).on("focus", '.r_discount', function () {
		old_discount = $(this).val();
	}).on("change", '.r_discount', function () {
		var row = $(this).closest('tr');
		// if (!is_numeric($(this).val()) || parseFloat($(this).val()) < 0) {
		// 	$(this).val(old_discount);
		// 	bootbox.alert(lang.unexpected_value);
		// 	return;
		// }
		var new_discount = $(this).val(),
		item_id = row.attr('data-item-id');
		slitems[item_id].row.discount = new_discount;
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});
	/* --------------------------
	 * Edit Row Price Method
	 -------------------------- */
	 var old_price;
	 $(document).on("focus", '.rprice', function () {
		old_price = $(this).val();
	}).on("change", '.rprice', function () {
		var row = $(this).closest('tr');
		if (!is_numeric($(this).val())) {
			$(this).val(old_price);
			bootbox.alert(lang.unexpected_value);
			return;
		}
		var new_price = parseFloat($(this).val()),
		item_id = row.attr('data-item-id');
		//if(slitems[item_id].row.unit != slitems[item_id].row.base_unit) {
			$.each(slitems[item_id].units, function(){
				if (this.id == slitems[item_id].row.unit) {
				//	slitems[item_id].row.base_quantity = unitToBaseQty(new_qty, this);
					slitems[item_id].row.base_unit_price = formatDecimal(new_price / unitToBaseQty(1, this), 4);
					slitems[item_id].row.real_unit_price = formatDecimal(new_price / unitToBaseQty(1, this), 4);
				}
			});
		//}
		slitems[item_id].row.price = new_price;
		//slitems[item_id].row.base_unit_price = new_price;
		
		localStorage.setItem('slitems', JSON.stringify(slitems));
		loadItems();
	});



	$(document).on("click", '#removeReadonly', function () {
		$('#slcustomer').select2('readonly', false);
		//$('#slwarehouse').select2('readonly', false);
		return false;
	});


});
/* -----------------------
 * Misc Actions
 ----------------------- */

// hellper function for customer if no localStorage value
function nsCustomer() {
	$('#slcustomer').select2({
		minimumInputLength: 1,
		ajax: {
			url: site.base_url + "customers/suggestions",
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
//localStorage.clear();
function loadItems() {

	if (localStorage.getItem('slitems')) {
		total = 0;
		count = 1;
		an = 1;
		product_tax = 0;
		invoice_tax = 0;
		product_discount = 0;
		order_discount = 0;
		total_discount = 0;
		total_taxable = 0;
		var error = false;
		$("#slTable tbody").empty();
		slitems = JSON.parse(localStorage.getItem('slitems'));
		sortedItems = (site.settings.item_addition == 1) ? _.sortBy(slitems, function(o){return [parseInt(o.order)];}) :   slitems;
		$('#add_sale, #edit_sale').attr('disabled', false);
		$.each(sortedItems, function () {

			var item = this;
			console.log(item);
			var item_id = site.settings.item_addition == 1 ? item.item_id : item.id;
			item.order = item.order ? item.order : new Date().getTime();
			var units = "", mrp = 0,expiry = '',stock=0;
			var base_unit_name="";
			item.row.discount = (item.row.discount == 'undefined') ? '0' : item.row.discount;
			if(!general)
				item.row.tax_rate = 0;
			var batches = "<option value=''>Stock not available</option>";
			if(item.stocks.length != 0){
				//var batches = '<select name="batch_no[]" class="form-control" id="batch_no_'+row_no+'" data-item="'+item_id+'">';
				batches = "";
					var i = 0;
					$.each(item.stocks, function(){
						var selected = "";
						if(i == 0)
						{
							selected = "selected";
							mrp = parseFloat(this.mrp);
							item.row.batch_no = this.id;
							expiry = this.expiry;
							stock = this.quantity;
						}
						if(this.selected)
						{
							selected = "selected";
							mrp = parseFloat(this.mrp);
							item.row.batch_no = this.id;
							expiry = this.expiry;
							stock = this.quantity;
						}
						batches += '<option value="'+this.id+'" '+ selected +'>'+ this.batch_no + '(' + this.quantity + ' ' + base_unit_name +') | ' + this.expiry + ' | ' + formatMoney(this.cost_price) + ' | ' + formatMoney(this.mrp) +'</option>';
						i++;
					});
				//batches += '</select>';
			}
			
			$.each(item.units,function(){
				if(this.id == item.row.base_unit)
				{
					base_unit_name = this.name;

				}

				units += '<option value="'+this.id+'" '+ (this.id == item.row.product_unit_id ? 'selected' : '') +'>' + this.name + '</option>';
				if(this.id == item.row.product_unit_id){
					item.row.unit_quantity = unitToBaseQty(item.row.quantity, this);
					item.row.product_unit_code = this.code;
					if(this.id != item.row.base_unit)
					{
						mrp = unitToBaseQty(mrp,this);
					}
				}
			});
			item.row.sales_rate = parseFloat(distributor ? item.row.sales_rate : mrp);
			item.real_unit_price = mrp;

			var discount = item.row.discount;
			if(!distributor){
				item.row.sales_price = (((item.row.sales_rate * parseFloat(item.row.quantity))*100)/(parseFloat(item.row.tax_rate)+100));
				item.row.unit_price = formatDecimal(item.row.sales_price/item.row.unit_quantity);

				item.row.item_tax = (((item.row.sales_rate * parseFloat(item.row.quantity))*parseFloat(item.row.tax_rate))/(parseFloat(item.row.tax_rate)+100));
				
				if(discount.indexOf('%') !== -1)
				{
					var dis = discount.split('%');
					dis = dis[0];
					item.row.item_discount = (item.row.sales_price * dis)/100;
				}else
				{
					item.row.item_discount = parseFloat((discount == 'undefined' || !is_numeric(discount)) ? 0 : discount) * parseFloat(item.row.quantity);
				}	
				item.row.sales_price = formatDecimal(item.row.sales_price - item.row.item_discount,2);
			}else{
				item.row.sales_price = item.row.sales_rate * parseFloat(item.row.quantity);
				if(discount.indexOf('%') !== -1)
				{
					var dis = discount.split('%');
					dis = dis[0];
					item.row.item_discount = (item.row.sales_price * dis)/100;
				}else
				{
					item.row.item_discount = parseFloat((discount == 'undefined' || !is_numeric(discount)) ? 0 : discount) * parseFloat(item.row.quantity);
				}	
				item.row.sales_price = formatDecimal(item.row.sales_price - item.row.item_discount,2);
				item.row.unit_price = formatDecimal(item.row.sales_price/item.row.unit_quantity);
				item.row.item_tax = formatDecimal(item.row.sales_price * parseFloat(item.row.tax_rate)/100);
			}
			
			
			product_tax += item.row.item_tax;
			product_discount += item.row.item_discount;
			
			total_taxable += item.row.sales_price;
			item.row.subtotal = formatDecimal(item.row.sales_price + item.row.item_tax,2);
			item.row.net_unit_price = formatDecimal(item.row.subtotal/item.row.unit_quantity);
			var outOfStock = "";
			if(item.row.unit_quantity > stock)
			{
				error = true;
				outOfStock = " style='border: 2px ridge red;'"
			}

			var row_no = (new Date).getTime();
			var newTr = $('<tr id="row_' + row_no + '" class="row_' + item_id + '" data-item-id="' + item_id + '"></tr>');
			tr_html = '<td><input name="product_id[]" type="hidden" class="rid" value="' + item.row.product_id + '"><input name="product_code[]" type="hidden" class="rcode" value="' + item.row.product_code + '"><input name="product_name[]" type="hidden" class="rname" value="' + item.row.product_name + '"><input name="purchase_item_id[]" type="hidden" value="'+item.row.purchase_item_id+'"/><span class="sname" id="name_' + row_no + '">' + item.row.product_name +'</span></td>';
			
			// var batches = "Stock not available";
			// if(item.row.stock.length != 0){
			// 	var batches = '<select name="batch_no[]" class="form-control" id="batch_no_'+row_no+'" data-item="'+item_id+'">'
			// 		$.each(item.row.stock, function(){
			// 			batches += '<option value="'+this.id+'" data-cost="'+this.avg_cost+'" data-mrp="'+this.mrp+'">'+ this.batch_no +'</option>';
			// 		});
			// 	batches += '</select>';
			// }
			tr_html += '<td><select class="form-control r_unit" data-item="'+item_id+'">' + units + '</select><input type="hidden" name="product_unit_id[]" value="'+item.row.product_unit_id+'"/><input type="hidden" name="product_unit_code[]" value="'+item.row.product_unit_code+'"/></td>';
			tr_html += '<td><select class="form-control r_batch" id="batch_no_'+row_no+'" data-item="'+item_id+'">'+batches+'</select><input type="hidden" name="batch_no[]" value="'+item.row.batch_no+'"/><input type="hidden" name="purchase_item_id[]" value="'+item.row.purchase_item_id+'"/><input type="hidden" name="expiry[]" value="'+expiry+'"/></td>';

			tr_html += '<td class="text-right"><input type="hidden" name="sales_rate[]" value="'+item.row.sales_rate+'"/><input type="hidden" name="real_unit_price[]" value="'+item.row.real_unit_price+'"/><input name="unit_price" type="hidden" value="'+item.row.unit_price+'"/><input type="hidden" name="net_unit_price" value="'+item.row.net_unit_price+'"/>' + (distributor ? '<input type="text" class="text-right form-control r_sale_rate" value="'+formatDecimal(item.row.sales_rate,2)+'" onClick="this.select();"/>' : formatMoney(item.row.sales_rate)) + '</td>';
			
			tr_html += '<td><input type="text" name="quantity[]" class="form-control r_quantity text-right" onClick="this.select();" value="'+formatDecimal(item.row.quantity)+'"'+outOfStock+'/><input type="hidden" name="unit_quantity[]" value="'+formatDecimal(item.row.unit_quantity)+'"/></td>';
			tr_html += '<td><input type="text" class="form-control r_discount text-right" onClick="this.select();" value="'+item.row.discount + "(" + formatMoney(item.row.item_discount) + ")" +'"/><input type="hidden" name="item_discount[]"  value="'+formatDecimal(item.row.item_discount)+'"/><input type="hidden" name="discount[]" value="'+item.row.discount+'"/></td>';
			if(general){
				tr_html += '<td class="text-right">'+formatMoney(item.row.sales_price)+'</td>';
				tr_html += '<td class="text-right">'+item.row.tax_rate+'</td>';
				tr_html += '<td class="text-right">'+formatMoney(item.row.item_tax)+'</td>';
			}
			tr_html += '<td class="text-right"><span class="text-right ssubtotal" id="subtotal_' + row_no + '">' + formatMoney(item.row.subtotal) + '</span><input type="hidden" name="subtotal[]" value="'+formatDecimal(item.row.subtotal)+'"/><input type="hidden" name="sales_price[]" value="'+formatDecimal(item.row.sales_price)+'"/><input type="hidden" name="tax_rate_id[]" value="'+item.row.tax_rate_id+'"/><input type="hidden" name="tax[]" value="'+item.row.tax_rate+'"/><input type="hidden" name="item_tax[]" value="'+formatDecimal(item.row.item_tax)+'"/></td>';
			tr_html += '<td class="text-center"><i class="fa fa-times tip pointer sldel" id="' + row_no + '" title="Remove" style="cursor:pointer;"></i></td>';
			newTr.html(tr_html);
			newTr.prependTo("#slTable");
			total += item.row.subtotal;
			count += parseFloat(item.row.quantity);
			an++;

			
		});

		var col = 4;
        
		var tfoot = '<tr id="tfoot" class="tfoot active"><th colspan="'+col+'">Total</th><th class="text-center">' + formatNumber(parseFloat(count) - 1) + '</th>';
		
			tfoot += '<th class="text-right">'+formatMoney(product_discount)+'</th>';
			if(general){
				tfoot += '<th class="text-right">'+formatMoney(total_taxable)+'</th>';
				tfoot += '<th></th>';
			
				tfoot += '<th class="text-right">'+formatMoney(product_tax)+'</th>';
			}
			tfoot += '<th class="text-right">'+formatMoney(total)+'</th><th class="text-center"><i class="fa fa-trash-o" style="opacity:0.5; filter:alpha(opacity=50);"></i></th></tr>';
		$('#slTable tfoot').html(tfoot);

		

		
		$('#edit_sale').prop('disabled',error);
		$('#total').text(formatMoney(total_taxable));
		$('#taxTotal').text(formatMoney(product_tax));
		$('#gtotal').text(formatMoney(total));
		$('#titems').text((an - 1) + ' (' + formatNumber(parseFloat(count) - 1) + ')');
		$('#total_items').val((parseFloat(count) - 1));
		$('#grand_total').val(total);
		$('#totalWithoutTax').val(total_taxable);
		$('#product_discount').val(product_discount);
		$('#prodct_tax').val(product_tax);
		$('#net-payable').text(formatMoney(total - paidAmount));
		$('#amount_paid').val(formatDecimal(total + parseFloat($('#rounding').val()) - paidAmount));
		if (an > parseInt(site.settings.bc_fix) && parseInt(site.settings.bc_fix) > 0) {
			$("html, body").animate({scrollTop: $('#sticker').offset().top}, 500);
			$(window).scrollTop($(window).scrollTop() + 1);
		}
		if (count > 1) {
			$('#slcustomer').select2("readonly", true);
			$('#slwarehouse').select2("readonly", true);
		}
		set_page_focus();
	}
}

/* -----------------------------
 * Add Sale Order Item Function
 * @param {json} item
 * @returns {Boolean}
 ---------------------------- */
 function add_invoice_item(item) {

	if (count == 1) {
		slitems = {};
		if ($('#slcustomer').val()) {
			$('#slcustomer').select2("readonly", true);
			$('#slwarehouse').select2("readonly", true);
		} else {
			bootbox.alert(lang.select_above);
			item = null;
			return;
		}
	}
	if (item == null)
		return;

	var item_id = site.settings.item_addition == 1 ? item.item_id : item.id;
	if (slitems[item_id]) {
		slitems[item_id].row.qty = parseFloat(slitems[item_id].row.qty) + 1;
	} else {
		slitems[item_id] = item;
	}
	slitems[item_id].order = new Date().getTime();
	localStorage.setItem('slitems', JSON.stringify(slitems));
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
