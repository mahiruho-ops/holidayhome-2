<?php 
	defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fas fa-tags"></i>Taxes</h2>
	</div>
	<div class="box-content">
		<div class="table-responsive">
			<table class="table table-bordered" id="tax-table">
				<thead>
					<tr>
						<th>Name</th>
						<th class="text-right">Effective Date</th>
						<th class="text-right">Expiry Date</th>
						<th class="text-right">Min. Amount</th>
						<th class="text-right">Max. Amount</th>
						<th class="text-right">Tax Rate</th>
						<th class="text-center">Action</th>
					</tr>
				</thead>
				<tbody>
					<?php
					if($taxes != null && count($taxes) > 0)
					{
						foreach ($taxes as $tax) {
						?>
						<tr>
							<td><?=$tax->name?></td>
							<td class="text-right"><?=$this->sma->hrsd($tax->effective_date)?></td>
							<td class="text-right"><?=$this->sma->hrsd($tax->expiry_date)?></td>
							<td class="text-right"><?=$this->sma->formatMoney($tax->min_amount)?>
							<td class="text-right"><?=empty($tax->max_amount) ? '' : $this->sma->formatMoney($tax->max_amount)?></td>
							<td class="text-right"><?=$this->sma->formatDecimal($tax->tax_percentage,2)?></td>
							<td class="text-center"><a href='<?=base_url("taxes/update/{$tax->id}")?>'><i class="fa fa-edit"></i></a></td>
						</tr>
						<?php
						}
					}
					?>
				</tbody>
			</table>
		</div>
	</div>
</div>

<script type="text/javascript">
	$(document).ready(function(){
		$('#tax-table').DataTable();
	});
</script>