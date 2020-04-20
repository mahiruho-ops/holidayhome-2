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
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/query'), 'page' => lang('User Query')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'User Query List', 'bc' => $bc);
        $this->page_construct('contact/list_ccontact', $meta, $this->data);
    }
}
