
<section class="header login_form header-bg-10">
    <div class="container">
        <div class="row">
            
            <div class=" col-md-offset-4 col-md-4">
                <div class="row">
                    <div class="col-sm-12">
                    
                        <div class="contact-form">
                        <?php echo form_open("user/profile/forgot_password"); 
                        ?>
                            <?php
                                if($error){
                                    echo $error;
                                }
                                if($message){
                                    echo $message;
                                }
                            ?>
                                <h2>Email Verification</h2>
                                <div class="row">
                                    <div class="col-sm-12">
                                        <div class="form-group">
                                            <label for="forgot_email">Email</label>
                                            <input type="text" class="form-control" id="forgot_email" name="forgot_email" required>
                                        </div>
                                    </div>
                                </div>
                                <button type="submit" class="thm-btn btn-block">Submit</button>
                            </form>
                        </div>
                    </div>
                </div>
            </div>
            
        </div>
        
    </div>
</section>
</div>