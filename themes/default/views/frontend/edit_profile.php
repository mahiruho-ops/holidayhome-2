<section class="dynamic-inner">
    <div class="container">
        <?php
            if($error){
                echo $error;
            }
            if($msg){
                echo $msg;
            }
        ?>

        <div class="row" id="profile-edit">
            <div class="col-sm-5 profile-edit">
                <?=form_open('user/profile/update_profile/'.$user->id,'class="readonly"')?>
                    <h3 class="fw-bold pb-15 mt-0">Edit Profile <span class="toggle-input"><i class="fa fa-pencil"></i></span></h3>

                    <!-- <div class="form-group">
                        <label for="username">Unique User Id </label>
                        <input type="text" name="username" id="username" class="form-control" value="<?=$user->username?>">
                    
                    </div> -->
                    <div class="form-group">
                        <label for="first_name">First Name </label>
                        <input type="text" name="first_name" id="first_name" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->first_name?>">
                    
                    </div>
                    <div class="form-group">
                        <label for="last_name">Last Name </label>
                            <input type="text" name="last_name" id="last_name" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->last_name?>">
                        
                    </div>
                    <div class="form-group">
                        <label for="email">Email </label>
                            <input type="text" name="email" id="email" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->email?>">
                        
                    </div>
                    <div class="form-group">
                        <label for="phone">Phone Number </label>
                            <input type="text" name="phone" id="phone" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->phone?>">
                        
                    </div>
                    <button class="btn btn-success big-button visibile-hidden" name="update" value="profile" >Update</button>

                <?=form_close()?>
            </div>
            <div class="col-sm-5 col-sm-offset-2 profile-edit">
                <?=form_open('user/profile/update_profile/'.$user->id,'class="readonly"')?>
                    <input type="hidden" name="email" value="<?=$user->email?>">
                    <h3 class="fw-bold pb-20 mt-0">Edit Address <span class="toggle-input"><i class="fa fa-pencil"></i></span></h3>
                    
                    <div class="form-group">
                        <label for="address">Street </label>
                            <input type="text" name="address" id="address" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->address?>">
                        
                    </div>
                    <div class="form-group">
                        <label for="city">City </label>
                            <input type="text" name="city" id="city" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->city?>">
                        
                    </div>
                    <div class="form-group">
                        <label for="state">State </label>
                            <input type="text" name="state" id="state" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->state?>">
                        
                    </div>
                    <div class="form-group">
                        <label for="pincode">Pin Code </label>
                            <input type="text" name="pincode" id="pincode" class="form-control non-editable" placeholder="Not available" readonly value="<?=$user->pincode?>">
                        
                    </div>
                    <button class="btn btn-success big-button visibile-hidden" name="update" value="address">Update</button>
                <?=form_close()?>
            </div>
        </div>


        
        <div class="row mt-70" id="change-password">
            <div class="col-sm-5 profile-edit">
                <?=form_open('user/profile/update_profile/'.$user->id,'class="readonly"')?>
                <h3 class="fw-bold pb-20 mt-0">Change Password</h3>
                <div class="form-group">
                    <label for="old_password">Old Password</label>
                    <input type="password" name="old_password" id="old_password" class="form-control" placeholder="******">
                </div>
                <div class="form-group">
                    <label for="password">Password</label>
                    <input type="password" name="password" id="password" class="form-control ">
                </div>
                <div class="form-group">
                    <label for="password_confirm">Re-enter Password</label>
                    <input type="password" name="password_confirm" id="password_confirm" class="form-control">
                </div>
                <button class="btn btn-success big-button" value="password" name="update">Update</button>
                <?=form_close()?>
            </div>
        </div>
    </div>
</section>
</div>
