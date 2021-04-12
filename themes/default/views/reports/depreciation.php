<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i>Depreciation</h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" onclick="window.print();return false;"><i class="icon fa fa-print tip" data-placement="left" title="Print"></i></a>
                </li>
                
            </ul>
        </div>
    </div>
    <div class="box-content">
      <!--   <h2 class="header text-center only-print">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</h2>
        <h4 class="header text-center only-print">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</h4>
        
        <hr class="seperator only-print"> -->
        
        <form method="GET" class="no-print">
        <?php
            
            echo form_input(array("name"=>"rf","class"=>"ledger-daterange-startdate","value"=>set_value_get("rf",$from_date),"type"=>"hidden"));
            echo form_input(array("name"=>"rt","class"=>"ledger-daterange-enddate","value"=>set_value_get("rt",$to_date),"type"=>"hidden"));
            
            //var_dump($this->dateFormats['php_sdate'],$default_daterange);
        ?>
        <div class="form-horizontal">
    <div class="form-group">
       
        <div class="col-sm-6 col-lg-4">
            <input type="text" class="form-control ledgerDaterange" name="daterange" value="<?=set_value_get('daterange',$daterange)?>" id="daterange" readonly/>
        </div>
        <div class="col-sm-2">
            <input type="submit" class="btn btn-primary" value="Go"/>
        </div>
        
    </div>
</div>
</form>
<!-- <p class="only-print"><strong>Date Range:</strong> <?=set_value_get('daterange',$default_daterange)?></p> -->
<?php
//var_dump($depreciations);
if(isset($depreciations))
{
    $total_income1 = 0;
    $total_income2 = 0;
    $total_expense1 = 0;
    $total_expense2 = 0;
?>
    <h3 class="header text-center">STAFF &amp; SHAREHOLDER'S WELFARE FUND OF EASTERN &amp; NORTH EAST FRONTIER RAILWAY CO-OPERATIVE BANK LIMITED</h3>
    <hr class="seperator">
    <h4 class="text-center">Schedules to Accounts as at <?=date_format(date_create($to_date),'jS F, Y')?></h4>
    <div class="table-responsive">
        <table class="table printable">
            <thead>
                <tr>
                    <th colspan="9" style="text-align: left !important;">Fixed Assets</th>
                </tr>
                <tr>
                    <th></th>
                    <th class="text-right">Cost as on <?=date_format(date_create($from_date),'d-m-Y')?></th>
                    <th class="text-right">Additions during the year</th>
                    <th class="text-right">Cost as on <?=date_format(date_create($to_date),'d-m-Y')?></th>
                    <th class="text-right">Depreciation as on <?=date_format(date_create($from_date),'d-m-Y')?></th>
                    <th class="text-right">Depreciation for the year</th>
                    <th class="text-right">Depreciation upto <?=date_format(date_create($to_date),'d-m-Y')?></th>
                    <th class="text-right">Net Block as on <?=date_format(date_create($to_date),'d-m-Y')?></th>
                    <th class="text-right">Net Block as on <?=date_format(date_create($to_date2),'d-m-Y')?></th>
                </tr>
            </thead>
            <tbody>
                <?php
                foreach ($depreciations as $depreciation) {
                ?>
                <tr>
                    <th><?=$depreciation["ledger_name"]?></th>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["cost_as_on_from_date"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["addition_during_the_year"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["cost_as_on_to_date"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["depriciation_as_on_from_date"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["depriciation_for_the_year"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["depriciation_upto_to_date"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["net_block_as_on_to_date"])?></td>
                    <td class="text-right"><?=$this->sma->formatMoney($depreciation["net_block_as_on_to_date2"])?></td>
                </tr>
                <?php
                }
                ?>
                <tr>
                    <td></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "cost_as_on_from_date")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "addition_during_the_year")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "cost_as_on_to_date")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "depriciation_as_on_from_date")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "depriciation_for_the_year")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "depriciation_upto_to_date")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "net_block_as_on_to_date")))?></td>
                    <td class="total text-right"><?=$this->sma->formatMoney(array_sum(array_column($depreciations, "net_block_as_on_to_date2")))?></td>
                </tr>
                
                
            </tbody>
        </table>
    </div>
<?php
}
?>
      
    </div>
</div>

