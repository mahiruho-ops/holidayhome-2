<h3 class="header">
                    Booking For : <?="$user_dtl->first_name $user_dtl->last_name"?><?php
                    if($user_dtl->is_management){
                    ?>
                        (Management)
                    <?php
                    }
                    ?>
                </h3>
                <p><strong>Shareholder:</strong> <?=$this->site->isShareholderUser($user_dtl)?'Yes':'No';?></p>
                <p><strong>Employee:</strong> <?=$user_dtl->is_employee?'Yes':'No';?></p>
                <address>
                    <?=$user_dtl->address?><br>
                    <?=$user_dtl->cityName . ", " .  $user_dtl->stateName . ", Pin - " . $user_dtl->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$user_dtl->phone?>
                </address>