<?php
/**
 * 
 */
class Userquery_Controller extends MY_Controller
{
    function __construct()
	{
        parent::__construct();
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
    }
    public function index(){
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => 'Queries'));
        $meta = array('page_title' => 'User Query List', 'bc' => $bc);
        $this->page_construct('contact/list_contact', $meta, $this->data);
    }
    public function query_reply(){
        $id = $this->input->get_post('id');
        $token_id = $this->input->get_post('token_id');
        $this->form_validation->set_rules('query',"Message",'required');
		if($this->form_validation->run()===true){
            $id = $this->helper->decrypt_sha1($id);
            $token_id = $this->helper->decrypt_sha1($token_id);
            $data = array(
                'query_id'          => $id , 
                'token_id'          => $token_id , 
                'query'             => $this->input->post('query') , 
                'create_date'       => date("Y-m-d H:i:s") , 
                'create_by'         => $this->session->userdata('user_id') , 
            );
            $config['upload_path']   = 'assets/uploads/user_query_image/'; 
			$config['allowed_types'] = 'jpg|jpeg|png|gif|xlsx|xls|pdf'; 
			$config['overwrite'] = FALSE;
			$config['remove_spaces'] = TRUE;
			$type_name = explode(".",$_FILES['userfile']['name']);
			$image_name = rand(0,99999).date('YmdHis').".".$type_name[1];
			$config['file_name'] = $image_name;
			$this->load->library('upload', $config);
			$this->upload->initialize($config);
			if ( ! $this->upload->do_upload()) {
				$error = array('error' => $this->upload->display_errors());
			}
			else { 
				$data['upd_file'] = $image_name;
            }
		}
		if($this->form_validation->run()===true){
            $result = $this->Userquery_Model->insert_query($id,$token_id,$data);
            if($result['status']=='1'){
                $first_name = $result['result']->first_name;
                $last_name = $result['result']->last_name;
                $email = $result['result']->email;
                $msg = $this->input->post('query');
                $email_result = $this->send_mail_query($first_name,$last_name,$email,$msg);
                if($email_result=='1'){
                    $this->session->set_flashdata('message','Reply Successfully against Token ID ('.$token_id.') !');
                    redirect(AUTHOR_URL."query");
                }
            }
		}
		else{
        $this->data['id'] = $id;
        $this->data['token_id'] = $token_id;
        $this->data['sel_msgs'] = $this->Userquery_Model->sel_querys($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($token_id));
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/query'), 'page' => 'Queries'), array('link' => site_url('admin/query/view?id='.urlencode($id).'&token_id='.urlencode($token_id)), 'page' => $this->helper->decrypt_sha1($token_id)), array('link' => '#', 'page' => 'Reply'));
        $meta = array('page_title' => 'User Query List', 'bc' => $bc);
		$this->page_construct('contact/reply', $meta, $this->data);
		}
    }
    public function send_mail_query($first_name,$last_name,$email,$msg){
		$config = Array(
			'protocol' => 'smtp',
			'smtp_host' => 'mahiruho.com',
			'smtp_port' => 587,
			'smtp_user' => 'holidayhome@mahiruho.com',
			'smtp_pass' => 'HolidayHome@1234',
			'mailtype' => 'html',
			'charset' => 'iso-8859-1',
			'wordwrap' => TRUE
		);
		$message = "Dear ".$first_name." ".$last_name.",
		<br>".$msg;
		$this->load->library('email', $config);
		$this->email->set_newline("\r\n");
		$this->email->from('holidayhome@mahiruho.com');
		$this->email->to($email);
		$this->email->subject('Your'."'".'s Query');
		$this->email->message($message);
		if($this->email->send())
		{
			return true;
		}
		else
		{
			show_error($this->email->print_debugger());
		}
    }
    public function query_view(){
        $id = $this->input->get_post('id');
        $token_id = $this->input->get_post('token_id');
        $this->data['sel_msgs'] = $this->Userquery_Model->sel_querys($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($token_id));
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/query'), 'page' => lang('Queries')), array('link' => '#', 'page' => $token_id));
        $meta = array('page_title' => 'User Query View', 'bc' => $bc);
		$this->page_construct('contact/view', $meta, $this->data);
    }
    public function query_close(){
        $id = $this->input->get_post('id');
        $token_id = $this->input->get_post('token_id');
        if(!empty($id) && !empty($token_id)){
            $this->Userquery_Model->close_query($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($token_id));
            $this->session->set_flashdata('message','Query Closed Successfully against Token ID ('.$this->helper->decrypt_sha1($token_id).') !');
            redirect(AUTHOR_URL."query");
        }
    }
}
