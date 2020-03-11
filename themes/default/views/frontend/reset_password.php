            <!-- page header -->
            <section class="header login_form header-bg-10">
                <div class="container">
                    <div class="row">

                        <div class=" col-md-offset-4 col-md-4">
                            <div class="row">
                                <div class="col-sm-12">

                                    <div class="contact-form">
                                        <?php echo form_open('user/profile/reset_password/' . $code, 'class="login" data-toggle="validator"'); ?>
                                        <?php if ($Settings->mmode) { ?>
                                        <div class="alert alert-warning">
                                            <button data-dismiss="alert" class="close" type="button">×</button>
                                            <?= lang('site_is_offline') ?>
                                        </div>
                                        <?php }
                                    if ($error) { ?>
                                        <div class="alert alert-danger">
                                            <button data-dismiss="alert" class="close" type="button">×</button>
                                            <ul class="list-group"><?= $error; ?></ul>
                                        </div>
                                        <?php }
                                    if ($message) { ?>
                                        <div class="alert alert-success">
                                            <button data-dismiss="alert" class="close" type="button">×</button>
                                            <ul class="list-group"><?= $message; ?></ul>
                                        </div>
                                        <?php } ?>
                                        <div class="div-title">
                                            <h4 class="text-primary">
                                                <?php echo sprintf(lang('reset_password_email'), $identity_label); ?>
                                            </h4>
                                        </div>
                                        <div class="row">
                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="user_name">New Password</label>
                                                    <?php echo form_input($new_password); ?>
                                                </div>
                                                <span class="help-block"><?= lang('pasword_hint') ?></span>
                                            </div>

                                            <div class="col-sm-12">
                                                <div class="form-group">
                                                    <label for="user_password">Confirm Password</label>
                                                    <?php echo form_input($new_password_confirm); ?>
                                                </div>
                                            </div>
                                        </div>
                                        <?php echo form_input($user_id); ?>
                                        <?php echo form_hidden($csrf); ?>
                                        <button type="submit" class="thm-btn btn-block">Reset</button>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        </div>

                    </div>
                    <p>Or</p>
                </div>
            </section>
            </div>
            <!-- Footer Section -->
            <script>
  function statusChangeCallback(response) {  // Called with the results from FB.getLoginStatus().
    console.log('statusChangeCallback');
    console.log(response);                   // The current login status of the person.
    if (response.status === 'connected') {   // Logged into your webpage and Facebook.
      testAPI();  
    } else {                                 // Not logged into your webpage or we are unable to tell.
      document.getElementById('status').innerHTML = 'Please log ' +
        'into this webpage.';
    }
  }


  function checkLoginState() {               // Called when a person is finished with the Login Button.
    FB.getLoginStatus(function(response) {   // See the onlogin handler
      statusChangeCallback(response);
    });
  }


  window.fbAsyncInit = function() {
    FB.init({
      appId      : '555921871686830',
      cookie     : true,                     // Enable cookies to allow the server to access the session.
      xfbml      : true,                     // Parse social plugins on this webpage.
      version    : 'v6.0'           // Use this Graph API version for this call.
    });


    // FB.getLoginStatus(function(response) {   // Called after the JS SDK has been initialized.
    //   statusChangeCallback(response);        // Returns the login status.
    // });
  };

  
  (function(d, s, id) {                      // Load the SDK asynchronously
    var js, fjs = d.getElementsByTagName(s)[0];
    if (d.getElementById(id)) return;
    js = d.createElement(s); js.id = id;
    js.src = "https://connect.facebook.net/en_US/sdk.js";
    fjs.parentNode.insertBefore(js, fjs);
  }(document, 'script', 'facebook-jssdk'));
 
  function testAPI() {                      // Testing Graph API after login.  See statusChangeCallback() for when this call is made.
    FB.api('/me',{ locale: 'en_US', fields: 'name, email, birthday,first_name,gender,last_name,picture,location' }, function(response) {
        console.log(response);
        $.ajax({
          method:"POST",
            url:"<?=base_url('Ajax/fb_login')?>",
            data:{response:response,<?= $this->security->get_csrf_token_name() ?>:"<?= $this->security->get_csrf_hash() ?>"},
            success:function(res){
              console.log("res ajax",res);
              if(res!='')
              window.location.href=""+res;
              else
              window.location.href="<?=base_url()?>";
            }
        });
    });
  }

</script>