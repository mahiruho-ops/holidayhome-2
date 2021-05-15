<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="modal-dialog">
    <div class="modal-content">
        <div class="modal-header">
            <button type="button" class="close" data-dismiss="modal" aria-hidden="true"><i class="fa fa-2x">&times;</i>
            </button>
            <h4 class="modal-title" id="myModalLabel">Items in Allocation</h4>
            
        </div>
        
        <div class="modal-body">
            <div class="container">
                <div class="table-responsive">
                    <table class="table table-bordered">
                        <thead>
                            <tr>
                                <th>#</th>
                                <th>Item</th>
                                <th>Allotted</th>
                                <th>Discarded</th>
                            </tr>
                        </thead>
                        <tbody>
                        <?php
                            if(count($allocations) > 0)
                            {
                                $i = 1;
                                foreach ($allocations as $allocation) {
                            ?>
                                <tr>
                                    <td><?=$i?></td>
                                    <td><?=$allocation->item_name?></td>
                                    <td><?=$allocation->alloted_quantity?></td>
                                    <td><?=$allocation->discarded_quantity?></td>
                                </tr>
                            <?php
                                $i++;
                                }
                            }
                        ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        <div class="modal-footer">
            <button type="button" class="btn btn-primary" data-dismiss="modal" aria-hidden="true">Close
            </button>
        </div>
    </div>
    
</div>