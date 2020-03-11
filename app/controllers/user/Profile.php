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
    public function my_booking(){
        $user_id= $this->session->userdata('user_id');
        $this->data['booking']=$this->Booking_Model->get_user_booking($user_id);
        // echo "<pre>";
        // print_r($this->data['booking']);
        // die();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->page_userconstruct('my_booking',$this->data);
    }
    public function my_profile($user_id){
        $user_id= $this->session->userdata('user_id');
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->page_userconstruct('edit_profile',$this->data);
        // print_r($this->data['user']);
        // die();
    }
    public function change_password($user_id){
        $user_id= $this->session->userdata('user_id');
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['purpose'] = 'chng_pass';
        $this->page_userconstruct('edit_profile',$this->data);
    }
    public function view_booking_details($id){
        $this->data['booking']=$this->Booking_Model->get_booking_detail($this->helper->decrypt_sha1($id));
		$booking_detail = $this->data['booking'];
		$this->data['success_room_detail']=$this->Booking_Model->getBookedRoomByBookingId($this->helper->decrypt_sha1($id));
		$this->data['canceled_room_detail']=$this->Booking_Model->getCanceledRoomByBookingId($this->helper->decrypt_sha1($id));
		$this->data['success_payment_detail']=$this->Payment_Model->getSuccessfullPaymentDetail($this->helper->decrypt_sha1($id));
		$this->data['failed_payment_detail']=$this->Payment_Model->getFailedPaymentDetail($this->helper->decrypt_sha1($id));
		$this->data['booked_for']=$this->site->getUser($booking_detail->user_id);
		$this->data['hotel']=$this->Booking_Model->get_hotel_details($booking_detail->hotel_id,1);
		$this->data['hotel_images']=$this->Booking_Model->hotel_images($booking_detail->hotel_id);
        $this->data['id'] = $id;
        print_r("<pre>");
        print_r($this->data);
        die();
    }
}