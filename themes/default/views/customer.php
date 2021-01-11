<h3 class="header">
                    Booking For : <?="$user_dtl->first_name $user_dtl->last_name"?><?php
                    if($user_dtl->is_management){
                    ?>
                        (Management)
                    <?php
                    }
                    ?>
                </h3>
                <p><strong>Shareholder:</strong> <?=$user_dtl->is_shareholder?'Yes':'No';?></p>
                <address>
                    <?=$user_dtl->address?><br>
                    <?=$user_dtl->cityName . ", " .  $user_dtl->stateName . ", Pin - " . $user_dtl->pincode?><br>
                    <abbr title="Phone">P:</abbr> <?=$user_dtl->phone?>
                </address>