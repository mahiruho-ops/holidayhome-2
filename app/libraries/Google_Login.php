<?php defined('BASEPATH') OR exit('No direct script access allowed');
/* 
 *  ============================================================================== 
 *  Author	: Gaurav SIngh
 *  Email	: gauravsingh.8026@gmail.com
 *  ============================================================================== 
 */
require_once APPPATH . "/third_party/google-api/vendor/autoload.php";
// use Razorpay\Api\Api;

class Google_Login extends Google_Client
{
    public function __construct()
    {
        parent::__construct();
    }
}


