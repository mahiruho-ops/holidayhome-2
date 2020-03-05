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
    function logout()
    {
        if($this->session->userdata('group_id')=='5' || $this->session->userdata('group_id')=='3'){
            $redirect=site_url();
        }
        else{
            $redirect='admin/login/';
        }
        $logout = $this->ion_auth->logout();
        $this->session->set_flashdata('message', $this->ion_auth->messages());

        redirect($redirect);
    }
    public function my_booking($user_id){
        $data['booking']=$this->Booking_Model->get_user_booking($this->helper->decrypt_sha1($user_id));
        echo "<pre>";
        print_r($data['booking']);
        die();
    }
    public function my_profile($user_id){
        $user_id=$this->helper->decrypt_sha1($user_id);
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->page_userconstruct('edit_profile',$this->data);
        // print_r($this->data['user']);
        // die();
    }
    public function change_password($user_id){
        $user_id=$this->helper->decrypt_sha1($user_id);
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['purpose'] = 'chng_pass';
        $this->page_userconstruct('edit_profile',$this->data);
    }
}