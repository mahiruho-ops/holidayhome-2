<?php defined('BASEPATH') OR exit('No direct script access allowed');
?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-home"></i><?=$group->ledger_group_name?></h2>
        <div class="box-icon">
            <ul class="btn-tasks">
                <li class="dropdown">
                    <a href="#" onclick="window.print();return false;"><i class="icon fa fa-print tip" data-placement="left" title="Print"></i></a>
                </li>
                
            </ul>
        </div>
    </div>
    <div class="box-content">
        <h2 class="header text-center only-print">Eastern &amp; North East Frontier Railway Co-operative Bank Limited</h2>
        <h4 class="header text-center only-print">34 A &amp; B, Sashi Bhusan Dey Street, Kolkata &ndash; 700 012</h4>
        
        <hr class="seperator only-print">
        <div class="row">
            <div class="col-sm-6">
                
                <p>
                    <strong>Group name: </strong><?=$group->ledger_group_name?><br>
                    
                    <strong>Classification: </strong><?=$group->classification?><br>
                    <strong>Closing balance: </strong><?=$this->sma->formatMoney(array_sum(array_column($ledgers, 'balance')))?> (<?=numberTowords(array_sum(array_column($ledgers, 'balance')))?>)
                    <!-- <strong>Opening Balance: </strong> <?=$this->sma->formatMoney($ledger->opening_balance)?><br> -->
                    <!-- <strong>Current Balance: </strong> <?=$this->sma->formatMoney($ledger->closing_balance)?><br> -->
                </p>
            </div>
            
        </div>
       


        <?php
        //var_dump($records);
        if(count($ledgers) > 0)
        {
            $total_debit=0;
            $total_credit=0;
        ?>
        <div class="table-responsive">
            <table class="table table-bordered table-hover printable">
                <thead>
                    <tr>
                        <th>Ledger</th>
                        
                        
                        <th class="text-right">Closing</th>
                    </tr>
                </thead>
                <tbody>
                    <?php
                        foreach ($ledgers as $key => $ledger) {     
                           
                            ?>
                            <tr>
                                
                                <td><a href="admin/ledger/view?id=<?=$ledger['id']?>" target="_blank"><?=$ledger['ledger_name']?></a></td>
                                 
                                <td class="text-right"><?=$this->sma->formatMoney($ledger['balance'])?></td>  
                            </tr>
                            <?php
                        }
                    ?>
                </tbody>
                <tfoot class="printable">
                    <tr>
                        
                        <td  class="text-right">Total</td>
                        <td class="text-right"><?=$this->sma->formatMoney(array_sum(array_column($ledgers, 'balance')))?></td>
                        
                    </tr>
                    
                </tfoot>
            </table>
        </div>
        <?php
        }
        else
        {
        ?>
        <p>No ledgers found under this group</p>
        <?php
        }
        ?>
    </div>
</div>

