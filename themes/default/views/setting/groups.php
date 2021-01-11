<?php defined('BASEPATH') OR exit('No direct script access allowed'); ?>
<div class="box">
    <div class="box-header">
        <h2 class="blue"><i class="fa-fw fa fa-users"></i>Groups</h2>
    </div>
    <div class="box-content">
        <div class="table-responsive">
            <table class="table table-bordered">
                <tbody>
                    <?php
                        foreach($groups as $group)
                        {
                            // if(strtoupper($group->name) != "ADMIN")
                            // {
                        ?>
                            <tr>
                                <td><?=strtoupper($group->name)?></td>
                           
                                <td class="text-center">
                                    <?php
                                        if($group->inbuilt)
                                        {
                                            echo "NA";
                                        }
                                        else
                                        {
                                        ?>
                                            <a href="<?=base_url("admin/groups/{$group->id}")?>"><i class="fa fa-edit"></i></a>
                                        <?php
                                        }
                                    ?>
                                </td>
                            </tr>
                        <?php
                            // }
                        }
                    ?>
                </tbody>
            </table>
        </div>
    </div>
</div>


