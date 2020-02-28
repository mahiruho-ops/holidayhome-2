<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Login extends MY_Controller{
    public function google_api(){
        require_once APPPATH . "/third_party/google-api/vendor/autoload.php";

        $google =new Google_Client();
        // die('hi');
        $google->setClientId("330137697266-kea6ipsd1amla0lfn92tmclsqma9bpa3.apps.googleusercontent.com");
        // die('hi');
        $google->setClientSecret("gCyzfrD9Ab2toiPSfkZEcYwA");
        $google->setApplicationName("Holiday Home");
        $google->setRedirectUri("http://localhost/HolidayHome/Login/google_api");
        $google->addScope("email");
        // // print_r($_GET);
        // die();
        if(isset($_GET['code'])){
            $token=$google->fetchAccessTokenWithAuthCode($_GET['code']);
        }
        $oAuth= new Google_Service_Oauth2($google);
        $userdata=$oAuth->userinfo_v2_me->get();
        echo "<pre>";
        print_r($userdata);
        print_r($token);
        die();
    }
}