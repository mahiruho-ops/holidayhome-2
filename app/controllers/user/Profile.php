<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Profile extends MY_Controller
{
    public function __construct()
    {
        // Initialization of class
        parent::__construct();

        // load the model
        // $this->load->model('user/Home_Model');
        // $this->load->library('form_validation');
        // print_r($_SESSION);
        // die();
        if ( ! $this->loggedIn) {
            redirect('login');
        }
    }
    public function my_booking($user_id){
        $data['booking']=$this->Booking_Model->get_user_booking($this->helper->decrypt_sha1($user_id));
        echo "<pre>";
        print_r($data['booking']);
        die();
    }
}