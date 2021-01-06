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
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->model('auth_model');
        $this->load->library('ion_auth');
        //$this->sma->logoutEmployeeExternal();
        
    }
    function logout()
    {
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        // if($this->session->userdata('group_id')=='5' || $this->session->userdata('group_id')=='3'){
        //     $redirect=site_url();
        // }
        // else{
        //     $redirect='admin/login/';
        // }
        $logout = $this->ion_auth->logout();
        $this->session->set_flashdata('message', $this->ion_auth->messages());

        redirect($redirect);
    }
    public function my_booking(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $booking_id = $this->input->get('id');
        $user_id= $this->session->userdata('user_id');
        $this->data['booking']=$this->Booking_Model->get_user_booking($user_id);
        $this->data['booking_id']=$this->helper->decrypt_sha1($booking_id);
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['header'] = 'headerHome';
        $this->page_userconstruct('my_booking',$this->data);
    }
    public function my_profile(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $user_id= $this->session->userdata('user_id');
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['header'] = 'headerHome';
        $this->page_userconstruct('edit_profile',$this->data);
        // print_r($this->data['user']);
        // die();
    }
    public function change_password(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $user_id= $this->session->userdata('user_id');
        $this->data['user'] = $this->ion_auth->user($user_id)->row();
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['purpose'] = 'chng_pass';
        $this->data['header'] = 'headerHome';
        $this->page_userconstruct('edit_profile',$this->data);
    }
    public function forgot_pass(){
        $this->data['error'] = validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['msg'] = $this->session->flashdata('message');
        $this->data['header'] = 'headerHome';
        $this->page_userconstruct('forgot_pass',$this->data);
    }
    public function view_booking_details(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $id = $this->input->get('id');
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

    function forgot_password()
    {
        $this->form_validation->set_rules('forgot_email', lang('email_address'), 'required|valid_email');

        if ($this->form_validation->run() == false) {
            $error = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $this->session->set_flashdata('error', $error);
            redirect("login");
        } else {

            $identity = $this->ion_auth->where('email', strtolower($this->input->post('forgot_email')))->users()->row();
            if (empty($identity)) {
                $this->ion_auth->set_message('forgot_password_email_not_found');
                $this->session->set_flashdata('error', $this->ion_auth->messages());
                redirect("login");
            }

            $forgotten = $this->ion_auth->forgotten_user_password($identity->email);

            if ($forgotten) {
                $this->session->set_flashdata('message', 'Link to reset your password send successfully. Please check your Email !!');
                redirect("login");
            } else {
                $this->session->set_flashdata('error', $this->ion_auth->errors());
                redirect("login");
            }
        }
    }

    public function reset_password($code = NULL)
    {
        if (!$code) {
            show_404();
        }

        $user = $this->ion_auth->forgotten_password_check($code);

        if ($user) {

            $this->form_validation->set_rules('new', lang('password'), 'required|min_length[8]|max_length[25]|matches[new_confirm]');
            $this->form_validation->set_rules('new_confirm', lang('confirm_password'), 'required');

            if ($this->form_validation->run() == false) {

                $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
                $this->data['message'] = $this->session->flashdata('message');
                $this->data['title'] = lang('reset_password');
                $this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
                $this->data['new_password'] = array(
                    'name' => 'new',
                    'id' => 'new',
                    'type' => 'password',
                    'class' => 'form-control',
                    'pattern' => '(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}',
                    'data-bv-regexp-message' => lang('pasword_hint'),
                    'placeholder' => lang('new_password')
                );
                $this->data['new_password_confirm'] = array(
                    'name' => 'new_confirm',
                    'id' => 'new_confirm',
                    'type' => 'password',
                    'class' => 'form-control',
                    'data-bv-identical' => 'true',
                    'data-bv-identical-field' => 'new',
                    'data-bv-identical-message' => lang('pw_not_same'),
                    'placeholder' => lang('confirm_password')
                );
                $this->data['user_id'] = array(
                    'name' => 'user_id',
                    'id' => 'user_id',
                    'type' => 'hidden',
                    'value' => $user->id,
                );
                $this->data['csrf'] = $this->_get_csrf_nonce();
                $this->data['code'] = $code;
                $this->data['identity_label'] = $user->email;
                //render
                // $this->load->view($this->theme . 'frontend/reset_password', $this->data);
                $this->page_userconstruct('reset_password',$this->data);
            } else {
                // do we have a valid request?
                if ($this->_valid_csrf_nonce() === FALSE || $user->id != $this->input->post('user_id')) {

                    //something fishy might be up
                    $this->ion_auth->clear_forgotten_password_code($code);
                    show_error(lang('error_csrf'));

                } else {
                    // finally change the password
                    $identity = $user->email;

                    $change = $this->ion_auth->reset_password($identity, $this->input->post('new'));

                    if ($change) {
                        //if the password was successfully changed
                        $this->session->set_flashdata('message', $this->ion_auth->messages());
                        //$this->logout();
                        redirect('login');
                    } else {
                        $this->session->set_flashdata('error', $this->ion_auth->errors());
                        redirect('profile/reset_password/' . $code);
                    }
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('error', $this->ion_auth->errors());
            redirect("login#forgot_password");
        }
    }
    function _get_csrf_nonce()
    {
        $this->load->helper('string');
        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->set_flashdata('csrfkey', $key);
        $this->session->set_flashdata('csrfvalue', $value);

        return array($key => $value);
    }

    function _valid_csrf_nonce()
    {
        if ($this->input->post($this->session->flashdata('csrfkey')) !== FALSE &&
            $this->input->post($this->session->flashdata('csrfkey')) == $this->session->flashdata('csrfvalue')
        ) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function update_profile($id = NULL)
    {
        // var_dump($this->input->post(),$_POST);die();
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
        }
        $this->data['title'] = lang("edit_user");

        if (!$this->loggedIn && $id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        $user = $this->ion_auth->user($id)->row();
        if ($this->input->post('update') != 'password') {
            if ($user->username != $this->input->post('username')) {
                $this->form_validation->set_rules('username', lang("username"), 'trim|is_unique[users.username]');
            }
            if ($user->email != $this->input->post('email')) {
                $this->form_validation->set_rules('email', lang("email"), 'trim|is_unique[users.email]');
            }
            // var_dump($this->form_validation->run());die();
            
            
            if ($this->form_validation->run() === true) {
                if($this->input->post('update') == "profile")
                {

                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'phone' => $this->input->post('phone'),
                        'email'=>strtolower($this->input->post('email')),
                    );
                }
                else if($this->input->post('update') == "address"){
                    $data = array(
                        'city'=>$this->input->post('city'),
                        'state'=>$this->input->post('state'),
                        'pincode'=>$this->input->post('pincode'),
                        'address' => $this->input->post('address'), //Added By Sangita
                    );
                }
            }
        }
        else{
                
                // if ($this->Admin) {
            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', lang('Password'), 'required|min_length[8]|max_length[25]|matches[password_confirm]');
                $this->form_validation->set_rules('password_confirm', lang('Confirm Password'), 'required');
                $data['password'] = $this->input->post('password');
            }
            if($this->form_validation->run()=== true && $this->ion_auth->change_password($user->username,$this->input->post('old_password'),$this->input->post('password'))){
                $this->session->set_flashdata('message', lang('password_updated'));
            // redirect(base_url());
            redirect($_SERVER["HTTP_REFERER"]);
            }
            else {
                $this->session->set_flashdata('error', validation_errors());
                redirect($_SERVER["HTTP_REFERER"]);
            }
            // }
        }
        
        //var_dump($data);die();
        if ($this->form_validation->run() === TRUE && $this->ion_auth->update($user->id, $data)) {
            //$this->session->set_flashdata('message', lang('user_updated'));
            // redirect(base_url());
            redirect($_SERVER["HTTP_REFERER"]);
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }
}