<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Setting extends MY_Controller
{
	
	function __construct()
	{
		parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
    }
    
    function index()
    {
        if ($this->Admin) {
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
        $this->form_validation->set_rules('password_update_days', 'Password update', 'required|numeric');
        $this->form_validation->set_rules('advance_booking_days', 'Advance booking days', 'required|numeric');
        $this->form_validation->set_rules('management_preference', 'Management preference', 'required|numeric');
        $this->form_validation->set_rules('management_booking_in_a_month', 'Management booking per month', 'required|numeric');
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        if($this->form_validation->run() === true)
        { 
            $data = $this->input->post();
        }
        if($this->form_validation->run() === true && $this->Settings_model->updateSetting($data))
        {
            $this->session->set_flashdata("message","Setting updated successfully ");
            redirect(AUTHOR_URL."setting");
        }
        else
        {
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/setting'), 'page' => 'Setting'));
            $this->data['setting'] = $this->site->get_setting();
            $meta = array('page_title' => 'Setting', 'bc' => $bc);
            $this->load->model('Settings_model');
            $this->page_construct('setting/index', $meta, $this->data);
        }
    }
	public function create_user_permission($id)
    {
        if ($this->Admin) {
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
        $this->form_validation->set_rules('id', lang("User id"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = $this->input->post();
        }
        if($this->form_validation->run() === true && $this->Settings_model->create_user_permission($data,$id))
        {
            $this->session->set_flashdata("message","User Permission Inserted Successfully ");
            redirect(AUTHOR_URL."users");
        }
        else
        {
          $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
          $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/users'), 'page' => lang('Users')), array('link' => '#', 'page' => lang('User Permission')));
          $meta = array('page_title' => 'User Permission', 'bc' => $bc);
          $this->load->model('Settings_model');
          $this->data['menu'] = $this->Settings_model->menu_tree();
          $this->data['id'] = $id;
          $this->data['sel_permission'] = $this->Settings_model->select_permission_menu($id);
          $this->data['sel_user'] = $this->Settings_model->select_user_by_id($id);
          $this->page_construct('setting/create_user_permission', $meta, $this->data);
        }
    }   
    function groups()
    {
        if ($this->Admin) {
            
        }else{
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        $this->data['groups'] = $this->site->getGroups(1);
        $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => "Groups"));
        $meta = array('page_title' => "Groups", 'bc' => $bc);
        $this->page_construct('setting/groups', $meta, $this->data);
    }
    public function group($id)
    {
        if ($this->Admin) {
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
        $this->form_validation->set_rules('id', lang("Group id"), 'required');
        $this->form_validation->set_rules('groupName', "Group name", 'required');
        if($this->form_validation->run() === true)
        { 
            $data = $this->input->post();
        }
        if($this->form_validation->run() === true && $this->Settings_model->update_group_permission($data,$id))
        {
            $this->session->set_flashdata("message","Group permissions updated successfully");
            redirect(AUTHOR_URL."groups");
        }
        else
        {
          $this->data['group'] = $this->Auth_model->group($id)->row();
          $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
          $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/groups'), 'page' => 'Groups'), array('link' => '#', 'page' => $this->data['group']->name));
          $meta = array('page_title' => 'Group Permission', 'bc' => $bc);
          $this->load->model('Settings_model');
          $this->data['menu'] = $this->Settings_model->menu_tree();
          $this->data['id'] = $id;
          $this->data['sel_permission'] = $this->Settings_model->activeGroupPermissions($id);
          //var_dump($this->data['group']);die();
          $this->page_construct('setting/group_permission', $meta, $this->data);
        }

    }
    public function newgroup()
    {
        if ($this->Admin) {
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
        $this->form_validation->set_rules('groupName', lang("Group Name"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = $this->input->post();
        }
        if($this->form_validation->run() === true && $this->Settings_model->newGroup($data))
        {
            $this->session->set_flashdata("message","Group created successfully");
            redirect(AUTHOR_URL."groups");
        }
        else
        {
          $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
          $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/groups'), 'page' => 'Groups'), array('link' => '#', 'page' => 'New Group'));
          $meta = array('page_title' => 'New Group', 'bc' => $bc);
          $this->load->model('Settings_model');
          $this->data['menu'] = $this->Settings_model->menu_tree();
          
          //$this->data['sel_permission'] = $this->Settings_model->activeGroupPermissions($id);
          //$this->data['group'] = $this->Auth_model->group($id)->row();
          //var_dump($this->data['group']);die();
          $this->page_construct('setting/newGroup', $meta, $this->data);
        }

    }
	public function backup()
	{
		if ( ! $this->loggedIn) {
            redirect('login');
        }
        if ($this->Admin) {
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('setting/backup'), 'page' => lang('Backup')));
        $meta = array('page_title' => 'Backup', 'bc' => $bc);
        $this->page_construct('settings/backup', $meta, $this->data);
	}
    public function get_db_backup()
    {
       $this->load->dbutil();
       $this->load->helper('url'); 
       $this->load->library('zip');
       $this->load->helper('file');
       $this->load->helper('download'); 
        $prefs = array(     
            'format'      => 'zip',             
            'filename'    => 'my_db_backup.sql'
            );
        $backup =& $this->dbutil->backup($prefs); 
        $db_name = 'backup-on-'. date("Y-m-d-H-i-s") .'.zip';
        // $save = 'assets/db_backup/'.$db_name;
        $save = 'C:/Users/MI_SERVICE/Downloads/'.$db_name;
        write_file($save, $backup); 
        force_download($db_name, $backup);
    }
}