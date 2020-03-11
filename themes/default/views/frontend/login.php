            <!-- page header -->
            <section class="header login_form header-bg-10">
                <div class="container">
                    <div class="row">
                        
                        <div class=" col-md-offset-4 col-md-4">
                            <div class="row">
                                <div class="col-sm-12">
                                
                                    <div class="contact-form">
                                    <?php echo form_open("auth/login", 'class="login" data-toggle="validator"'); 
                                      // $this->session->set_userdata('requested_page',$_SERVER['HTTP_REFERER']);
                                    ?>
                                        <?php
                                            if($error){
                                                echo $error;
                                            }
                                            if($message){
                                                echo $message;
                                            }
                                        ?>
                                            <h2>Sign in</h2>
                                            <div class="row">
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="user_name">Email or User Id</label>
                                                        <input type="text" class="form-control" id="identity" name="identity" required>
                                                    </div>
                                                </div>
                                                <div class="col-sm-12">
                                                    <div class="form-group">
                                                        <label for="user_password">Password</label>
                                                        <input type="password" class="form-control" id="password" name="password" required>
                                                    </div>
                                                </div>
                                            </div>
                                            <button type="submit" class="thm-btn btn-block">Sign in</button>
                                            <div class="clearfix">
                                                <a href="<?=site_url('forgotPassword')?>" class="pull-right" id="forgot_password">Forgot Password?</a>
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