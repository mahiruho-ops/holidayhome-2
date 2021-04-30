<?php defined('BASEPATH') OR exit('No direct script access allowed'); 
//$this->sma->print_arrays($_SERVER);?>
<div class="clearfix"></div>
<?= '</div></div></div></td></tr></table></div></div>'; ?>
<div class="clearfix"></div>
<footer>
<a href="#" id="toTop" class="blue" style="position: fixed; bottom: 30px; right: 30px; font-size: 30px; z-index: 3; ">
    <i class="fa fa-chevron-circle-up"></i>
</a>

    <p style="text-align:center;"><div style="text-align: center;">&copy; <?= date('Y') . " " . $Settings->site_name; ?><?php if ($_SERVER["REMOTE_ADDR"] == '127.0.0.1' || $_SERVER["REMOTE_ADDR"] == '::1') {
            echo ' - Page rendered in <strong>{elapsed_time}</strong> seconds';
        } ?>
		
		&nbsp;&nbsp;Designed and Developed by <a href="http://mahiruho.com" target="_blank">MCS</a>.
	</div>	</p>
</footer>
<?= '</div>'; ?>
<div class="modal fade in" id="myModal" tabindex="-1" role="dialog" aria-labelledby="myModalLabel" aria-hidden="true"></div>
<div class="modal fade in" id="myModal2" tabindex="-1" role="dialog" aria-labelledby="myModalLabel2" aria-hidden="true"></div>
<div id="modal-loading" style="display: none;">
    <div class="blackbg"></div>
    <div class="loader"></div>
</div>
<!-- <div id="ajaxCall"><i class="fa fa-spinner fa-pulse"></i></div> -->
<?php unset($Settings->setting_id, $Settings->smtp_user, $Settings->smtp_pass, $Settings->smtp_port, $Settings->update, $Settings->reg_ver, $Settings->allow_reg, $Settings->default_email, $Settings->mmode, $Settings->timezone, $Settings->restrict_calendar, $Settings->restrict_user, $Settings->auto_reg, $Settings->reg_notification, $Settings->protocol, $Settings->mailpath, $Settings->smtp_crypto, $Settings->corn, $Settings->customer_group, $Settings->envato_username, $Settings->purchase_code); ?>
<script type="text/javascript">
var dt_lang = <?=$dt_lang?>, dp_lang = <?=$dp_lang?>, site = <?=json_encode(array('base_url' => base_url(), 'settings' => $Settings, 'dateFormats' => $dateFormats))?>;
var maxSpan;
var lang = {paid: '<?=lang('paid');?>', pending: '<?=lang('pending');?>', completed: '<?=lang('completed');?>', ordered: '<?=lang('ordered');?>', received: '<?=lang('received');?>', partial: '<?=lang('partial');?>', sent: '<?=lang('sent');?>', r_u_sure: '<?=lang('r_u_sure');?>', due: '<?=lang('due');?>', returned: '<?=lang('returned');?>', transferring: '<?=lang('transferring');?>', active: '<?=lang('active');?>', inactive: '<?=lang('inactive');?>', unexpected_value: '<?=lang('unexpected_value');?>', select_above: '<?=lang('select_above');?>', download: '<?=lang('download');?>'};
</script>
<?php
$s2_lang_file = read_file('./assets/config_dumps/s2_lang.js');
foreach (lang('select2_lang') as $s2_key => $s2_line) {
    $s2_data[$s2_key] = str_replace(array('{', '}'), array('"+', '+"'), $s2_line);
}
$s2_file_date = $this->parser->parse_string($s2_lang_file, $s2_data, true);
?>
<script type="text/javascript" src="<?= $assets ?>js/bootstrap.min.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/jquery.dataTables.min.js"></script>
<!-- <script type="text/javascript" src="https://cdn.datatables.net/1.10.16/js/jquery.dataTables.min.js
"></script> -->
<script type="text/javascript" src="<?= $assets ?>js/select2.min.js"></script>

<script type="text/javascript" src="<?= $assets ?>js/jquery.dataTables.dtFilter.min.js"></script>
<!-- <script src="https://cdn.jsdelivr.net/npm/select2@4.1.0-beta.1/dist/js/select2.min.js"></script> -->
<script type="text/javascript" src="<?= $assets ?>js/jquery-ui.min.js"></script>
<!-- <script type="text/javascript" src="<?= $assets ?>js/jquery-ui-autocomplete-with-clear-button.js"></script> -->
<!-- <script type="text/javascript" src="<?= $assets ?>js/jquery-ui.js"></script> -->
<script type="text/javascript" src="<?= $assets ?>js/bootstrapValidator.min.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/custom.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/jquery.calculator.min.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/jquery_cookie/src/jquery.cookie.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/core.js?v=1.2.2"></script>
<script type="text/javascript" src="<?= $assets ?>js/perfect-scrollbar.min.js"></script>
<script type="text/javascript" src="<?= $assets ?>js/bootstrap-tagsinput.min.js"></script>
<!-- <script type="text/javascript" src="<?= $assets ?>js/bootstrap-treeview.js"></script> -->
<?php
    if($m == 'purchase' && ($v == 'add' || $v == 'edit')){
    ?>
    <script type="text/javascript" src="<?= $assets ?>js/purchase.js"></script>
    <?php
    }
    if($m == 'hotel_controller' && $v == 'itemallocation'){
    ?>
    <script type="text/javascript" src="<?= $assets ?>js/allocation.js"></script>
    <?php
    }
    if($m == 'vouchers' && $v == 'journal'){
    ?>
    <script type="text/javascript" src="<?= $assets ?>js/journal-voucher.js?v=1.0.1"></script>
    <?php
    }
?>

<script type="text/javascript" charset="UTF-8">var r_u_sure = "<?=lang('r_u_sure')?>";
    <?=$s2_file_date?>
    $.extend(true, $.fn.dataTable.defaults, {"oLanguage":<?=$dt_lang?>});
    $.fn.datetimepicker.dates['sma'] = <?=$dp_lang?>;
    $(window).on('load',function () {
        $('.mm_<?=$m?>').addClass('active');
        $('.mm_<?=$m?>').find("ul").first().slideToggle();
        <?php
            if($v == 'group_product_prices')
            {
            ?>
            $('#<?=$m?>_price_groups').addClass('active');    
            <?php
            }elseif($v == 'permissions'){
            ?>
            $('#<?=$m?>_user_groups').addClass('active');    
            <?php
            }else{
            ?>
            $('#<?=$m?>_<?=$v?>').addClass('active');
            <?php
            }
        ?>
        
        $('.mm_<?=$m?> a .chevron').removeClass("closed").addClass("opened");
    });
</script>
 
</body>
</html>
