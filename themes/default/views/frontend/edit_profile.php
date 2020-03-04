<!-- ffdsdsd -->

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
        <!-- <form class="form-horizontal" method="post" action="<?=base_url('auth/edit_frontend_user/'.$user->id)?>"> -->
        <?=form_open('auth/edit_frontend_user/'.$user->id,'class="form-horizontal"')?>
        <?php
            if (empty($purpose)) {
                ?>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">First Name : </label>
                <div class="col-sm-4">
                    <input type="text" name="first_name" id="first_name" class="form-control" value="<?=$user->first_name?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Last Name : </label>
                <div class="col-sm-4">
                    <input type="text" name="last_name" id="last_name" class="form-control" value="<?=$user->last_name?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Email : </label>
                <div class="col-sm-4">
                    <input type="text" name="email" id="email" class="form-control" value="<?=$user->email?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Phone Number : </label>
                <div class="col-sm-4">
                    <input type="text" name="phone" id="phone" class="form-control" value="<?=$user->phone?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Address : </label>
                <div class="col-sm-4">
                    <input type="text" name="address" id="address" class="form-control" value="<?=$user->address?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">City : </label>
                <div class="col-sm-4">
                    <input type="text" name="city" id="city" class="form-control" value="<?=$user->city?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">State : </label>
                <div class="col-sm-4">
                    <input type="text" name="state" id="state" class="form-control" value="<?=$user->state?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Pin Code : </label>
                <div class="col-sm-4">
                    <input type="text" name="pincode" id="pincode" class="form-control" value="<?=$user->pincode?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Gender : </label>
                <div class="col-sm-4">
                    <input type="text" name="gender" id="gender" class="form-control" value="<?=$user->gender?>">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Date Of Birth : </label>
                <div class="col-sm-4">
                    <input type="date" name="d_o_b" id="d_o_b" class="form-control " value="<?=$user->d_o_b?>">
                </div>
            </div>
            <?php
            }else{
                ?>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Old Password : </label>
                <div class="col-sm-4">
                    <input type="password" name="old_password" id="old_password" class="form-control ">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Password : </label>
                <div class="col-sm-4">
                    <input type="password" name="password" id="password" class="form-control ">
                </div>
            </div>
            <div class="form-group">
                <label class="control-label col-sm-3" for="">Re-enter Password : </label>
                <div class="col-sm-4">
                    <input type="password" name="password_confirm" id="password_confirm" class="form-control ">
                </div>
            </div>
            <?php
            }
            ?>
            <div class="form-group">
                <label class="control-label col-sm-3" for=""></label>
                <div class="col-sm-4">
                    <input type="submit" name="submit" value="Update" class="btn btn-primary">
                </div>
            </div>
        </form>
        
    </div>
</section>
</div>
<!-- <section class="header login_form header-bg-10">
                <div class="container">
                    <div class="row">
                        
                        <div class=" col-md-offset-4 col-md-4">
                            <div class="row">
                                <div class="col-sm-12">
                                    <div class="contact-form">
                                        <form>
                                            <h2>Sign in</h2>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="user_name">Email or User Id</label>
                                                        <input type="text" class="form-control" id="user_name" name="user_name">
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="user_password">Password</label>
                                                        <input type="password" class="form-control" id="user_password" name="user_password">
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="thm-btn btn-block">Sign in</button>
                                            <div class="clearfix">
                                                <a href="#" class="pull-right">Forgot Password?</a>
                                            </div>
                                        </form>
                                        <p class="text-center"><strong>Or</strong></p>
                                        <div class="fb-login-button text-center" data-width="" data-size="large" scope="public_profile,email,user_gender,user_birthday,user_location" onlogin="checkLoginState();" data-button-type="continue_with" data-auto-logout-link="false" data-use-continue-as="true"></div>
                                    </div>
                                </div>
                            </div>
                        </div>
                        
                    </div>
                    <p>Or</p>
                </div>
            </section> -->