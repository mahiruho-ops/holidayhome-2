<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
	<div class="box-header">
		<h2 class="blue"><i class="fa-fw fa fa-plus"></i>View Room Type</h2>
	</div>
	<div class="box-content">
		<p class="introtext">
			<?= lang('enter_info'); ?>
		</p>
		<div class="row">
			<div class="col-sm-12">
				<div class="form-group">
					<label for="category_name">Name</label>
					<input type="text" class="form-control" value="<?=$sel_category->name?>" readonly>
				</div>
			</div>
			<div class="col-sm-12">
				<div class="panel panel-default">
					<div class="panel-heading mainbg">Facility List</div>
					<div class="panel-body">
						<table id="myTable" class="table table-bordered">
							<tbody>
								<tr>
									<td class="col-sm-6">
										<label for="facility_name">Facility Name</label>
									</td>
									<td class="col-sm-6">
										<label for="facility_price">Facility Price</label>
									</td>
								</tr>
								<?php
									foreach ($sel_category->facility as $facility_key => $facility_value) {
								?>
										<tr>
											<td><?=$facility_value->name?></td>
											<td class="text-right"><?=$facility_value->price?></td>
										</tr>
								<?php
									}
								?>
							</tbody>
						</table>
					</div>
				</div>
			</div>
		</div>
	</div>
</div>