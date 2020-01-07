<?php

defined('BASEPATH') or exit('No direct script access allowed');
class Tasks extends MY_Controller
{
	public function __construct()
    {
        parent::__construct();
        if (!$this->loggedIn) {
            $this->session->set_userdata('requested_page', $this->uri->uri_string());
            $this->sma->md('login');
        }
        
        $this->load->library('form_validation');
        $this->load->model('settings_model');
        $this->load->model('tasks_model');
        $this->load->library('ion_auth');
        $this->digital_upload_path = 'files/';
        $this->upload_path = 'assets/uploads/';
        $this->thumbs_path = 'assets/uploads/thumbs/';
        $this->image_types = 'gif|jpg|jpeg|png|tif';
        $this->digital_file_types = 'zip|psd|ai|rar|pdf|doc|docx|xls|xlsx|ppt|pptx|gif|jpg|jpeg|png|tif|txt|application/octet-stream';
        $this->allowed_file_size = '5120';
        $this->data['logo'] = true;
    }
    public function get_source($field='mobile',$term=null)
	{	
        if($this->input->get('field') != null)
            $field = $this->input->get('field');

		if(empty($term))
			$term = $this->input->get('term');
		if(!empty($term))
		{
			
			$pr = $this->tasks_model->get_source($field,$term);
				
			$this->sma->send_json($pr);
		}
		
	}
    public function client_suggestion($term=null, $limit=10)    
    {
        if ($this->input->get('term')) {
            $term = $this->input->get('term', TRUE);
        }
        if (strlen($term) < 1) {
            return FALSE;
        }
        $limit = $this->input->get('limit', TRUE);
        $rows['results'] = $this->tasks_model->getClientSuggestion($term, $limit);
        $this->sma->send_json($rows);
    }
    public function user_suggestion($term=null,$department=NULL,$limit=10)    
    {
        if ($this->input->get('term')) {
            $term = $this->input->get('term', TRUE);
        }
        if (strlen($term) < 1) {
            return FALSE;
        }
        $limit = $this->input->get('limit', TRUE);
        $department = $this->input->get('department',true);
        $rows['results'] = $this->tasks_model->getUserSuggestion($term,$department,$limit);
        $this->sma->send_json($rows);
    }
    public function getClient($id = NULL)
    {
            $row = $this->site->getVisitorById($id);
            $this->sma->send_json(array(array('id' => $row->id, 'text' => $row->name . '(' . $row->mobile . ')')));
    }
    public function getUserForReport($id = NULL)
    {
            $row = $this->site->getUser($id);
            $this->sma->send_json(array(array('id' => $row->id, 'text' => $row->first_name . ' ' . $row->last_name . '(' . $row->phone . ')')));
    }
    public function add()
    {
        // die(date('Y-m-d H:i:s'));
        // $this->sma->print_arrays($_REQUEST);

    	//$this->sma->checkPermissions();
    	if($this->session->userdata('create_right') == 0)
    	{
    		$this->session->set_flashdata('warning',"Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
    		redirect($_SERVER['HTTP_REFERER']);
    	}
        $this->form_validation->set_rules('s_name', "Name", 'trim|required|min_length[3]');
        $this->form_validation->set_rules('mobile', "Mobile Number", 'trim|numeric|exact_length[10]');
        $this->form_validation->set_rules('email',"Email Address",'trim|valid_email');
        if ($this->form_validation->run() == true) {
            //die("ok");
            $source_info = array(
                'mobile' => $this->input->post('mobile'),
                'name' => $this->input->post('s_name'),
                'email' => $this->input->post('email')
            );
            $date = empty($this->input->post('date')) ? date('Y-m-d H:i:s') : $this->sma->fld(trim($this->input->post('date')));
            $file_id = $this->input->post('letter_type') . $this->input->post('file_id');
            $task_info = array(
                'dt_id' => $this->input->post('letter_type'),
                'date' => $date,
                'file_id' => $file_id,
                'subject' => $this->input->post('subject'),
                'reference_no' => $this->input->post('reference'),
                'user_id' => $this->session->userdata('user_id')
            );
            $sub_task_info = array(
                'receive_date' => $date,
                'file_type' => $this->input->post('file_type'),
                'attachments' => empty($this->input->post('attachments')) ? 0 : $this->input->post('attachments'),
                'reference_no' =>$this->input->post('reference'),
                'user_id' => $this->session->userdata('user_id')
            );
            $from_user = $this->site->getUser();
            if(!empty($this->input->post('to_user'))){
                $to_user = $this->site->getUser($this->input->post('to_user'));
            }
            $forward_info ="";
            $forward_info = array(
                'from_user_id' => $this->session->userdata('user_id'),
                'from_user_name' => $from_user->first_name . ' ' . $from_user->last_name,
                'level' => '1',
                'entry_date' => $date,
                'user_id' => $this->session->userdata('user_id')
            );
            if($to_user){
                $forward_info['to_user_id'] = $to_user->id;
                $forward_info['to_user_name'] = $to_user->first_name . ' ' . $to_user->last_name;
                $forward_info['note'] = $this->input->post('comment');
                $forward_info['status'] = 'pending';
            }
            $file_info = array();
            // var_dump($_FILES['files']);die();
            $number_of_files_uploaded = count($_FILES['files']['name']);
            //var_dump($number_of_files_uploaded);die();
            if($number_of_files_uploaded > 0){
                $this->load->library('upload');
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                // $config['max_filename'] = 25;
                $this->upload->initialize($config);
                for ($i = 0; $i < $number_of_files_uploaded; $i++) {
                    if(empty($_FILES['files']['name'][$i]))
                        continue;
                    $_FILES['userfile']['name']     = $_FILES['files']['name'][$i];
                    $_FILES['userfile']['type']     = $_FILES['files']['type'][$i];
                    $_FILES['userfile']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
                    $_FILES['userfile']['error']    = $_FILES['files']['error'][$i];
                    $_FILES['userfile']['size']     = $_FILES['files']['size'][$i];
                    if( ! $this->upload->do_upload('userfile')){
                        $error = $this->upload->display_errors();
                        $this->session->set_flashdata('error', $error);
                        redirect($_SERVER["HTTP_REFERER"]);
                    }else{
                        $single_file = array(
                            'original_name' => $this->upload->client_name,
                            'size' => $this->upload->file_size,
                            'current_name' => $this->upload->file_name,
                            'extension' => $this->upload->file_ext,
                            'is_image' => $this->upload->data()['is_image']
                        );
                        $file_info[] = $single_file;
                    }
                }
            }
            
        }
        // $this->sma->var_dump_pre($source_info,$task_info,$sub_task_info,$file_info,$forward_info);
        if($this->form_validation->run() == true){
        	$data=$this->tasks_model->addTask($source_info,$task_info,$sub_task_info,$file_info,$forward_info);  // return task movement id;
            $this->session->set_flashdata('message', "Task added successfully with file id {$file_id}");
        	if($data!=NULL)
        	{
        		echo '<script type="text/javascript">window.open("print_bill/'.$data.'","_blank");</script>';
        	}
        	echo '<script type="text/javascript">window.location.href="add";</script>';
        }
        else{

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
        	$this->load->helper('string');
            $value = random_string('alnum', 20);
            $this->session->set_userdata('user_csrf', $value);
            $this->data['csrf'] = $this->session->userdata('user_csrf');
            $this->data['file_id'] = $this->site->getReference('task');
            $this->data['subjects'] = $this->tasks_model->getSubjects('a');
            $this->data['comment'] = array('name' => 'comment',
                    'id' => 'comment',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'required' => 'required',
                    'value' => $this->form_validation->set_value('comment'),
                );
            $this->data['departments'] = $this->site->getDepartments();
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('tasks'), 'page' => lang('Tasks')), array('link' => '#', 'page' => lang('Add_Task')));
            $meta = array('page_title' => lang('Add_Task'), 'bc' => $bc);
            $this->page_construct('tasks/add', $meta, $this->data);
        }
    }
    public function print_bill($id)
    {
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        if ($this->Owner || $this->Admin || $this->Operator) {
            
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }
            $this->data['token_dtl'] = $this->tasks_model->print_token($id);
            $this->load->view($this->theme . 'tasks/print_token', $this->data);
    }
    public function update()
    {
        $task_id = $this->input->post('task_id');
        if($this->tasks_model->created_by($task_id) == $this->session->userdata('user_id'))
        {

            $date = $this->sma->fld(trim($this->input->post('date')));
            $max_date = $this->tasks_model->task_date_editable($task_id);
            //var_dump($max_date,$date);die();
            if($max_date !== false && date_create($date) > date_create($max_date))
            {
                $this->session->set_flashdata('error','Creation date of task must be before <strong>' . date_format(date_create($max_date),'d/m/Y H:i') . '</strong>');
            }
            else{
                $data = array(
                    'date' =>$date,
                    'file_id' => $this->input->post('letter_type') . $this->input->post('file_id'),
                    'dt_id' => $this->input->post('letter_type'),
                    'subject' => $this->input->post('subject'),
                    'reference_no' => $this->input->post('reference'),
                );
                if($this->tasks_model->updateTask($data,$task_id))
                    $this->session->set_flashdata('message','Task information updated successfully.');
                else
                    $this->session->set_flashdata('error','Something went wrong!!! Please contact administrator.');
            }
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    public function visitor_update()
    {
        $task_id = $this->input->post('task_id');
        $tm_id  = $this->input->post('tm_id');
        if($this->tasks_model->created_by($task_id) == $this->session->userdata('user_id'))
        {
            $this->form_validation->set_rules('s_name', "Name", 'trim|required|min_length[3]');
            $this->form_validation->set_rules('mobile', "Mobile Number", 'trim|numeric|exact_length[10]');
            $this->form_validation->set_rules('email',"Email Address",'trim|valid_email');
            if($this->form_validation->run() == true) {
                //die("ok");
                $source_info = array(
                    'mobile' => $this->input->post('mobile'),
                    'name' => $this->input->post('s_name'),
                    'email' => $this->input->post('email')
                );
            }
            if($this->form_validation->run() == true && $this->tasks_model->uppdateTaskVisitor($source_info,$task_id)){
                $this->session->set_flashdata('message', "Source detail updated successfully.");
                
            }
            else
            {
                $this->session->set_flashdata('error', (validation_errors()) ? validation_errors() : "Something went wrong!!! Please Contact administrator.");
            }
        }else{
            $this->session->set_flashdata('error','Sorry, Task created by someone else can not be modified.');
        }
        redirect($_SERVER['HTTP_REFERER']);
    }

    public function forward($task_id=NULL,$tm_id=NULL)
    {
        //$this->sma->checkPermissions();
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($tm_id))
            $tm_id = $this->input->post('tm_id');

        $is_forwarded = false;
        $tm = false;
        if($this->tasks_model->owned_by($task_id) == $this->session->userdata('user_id'))
        	$tm = $this->tasks_model->get_task_movement($task_id,$tm_id);
        if($tm)
        {
        	if($tm->to_user_id == $this->session->userdata('user_id')){
        		$is_forwarded = false;
        		$tm->department_id = null;
                $tm->note = null;
        	}elseif ($tm->from_user_id == $this->session->userdata('user_id')) {
    			$is_forwarded = true;
        	}else
        	{
        		$tm = false;
        	}
        }

        // if($_SERVER["HTTP_REFERER"] == base_url('tasks/forwarded')){
        //     $tm = $this->tasks_model->task_permission($task_id,$tm_id);
        //     $is_forwarded = true;
        // }
        // elseif ($_SERVER["HTTP_REFERER"] == base_url('tasks')) {
        //     $tm = $this->tasks_model->task_permission_assignie($task_id,$tm_id,'accepted'); 
        //     $is_forwarded = false;
        //     if($tm)
        //     {
        //         $tm->department_id = null;
        //         $tm->note = null;
        //     }
        // }

        if(!$tm)
        {
            $this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            echo "<script type='text/javascript'> window.location.href='" . $_SERVER["HTTP_REFERER"] . "';</script>";die();
        }
        $this->form_validation->set_rules('to_user', 'Department Member', 'required');
        $this->form_validation->set_rules('comment', lang("comment"), 'required|min_length[3]');

        if($this->form_validation->run() == true)
        {
            $from_user = $this->site->getUser();
            $to_user = $this->site->getUser($this->input->post('to_user'));
            $forward_info = array(
                'task_id' => $task_id,
                'from_user_id' => $this->session->userdata('user_id'),
                'from_user_name' => $from_user->first_name . ' ' . $from_user->last_name,
                'to_user_id' => $to_user->id,
                'to_user_name' => $to_user->first_name . ' ' . $to_user->last_name,
                'note' => $this->input->post('comment'),
                'level' => $tm->level,
                'status' => 'pending',
                'entry_date' => date('Y-m-d H:i:s'),
                'user_id' => $this->session->userdata('user_id')
            );
            if(!$is_forwarded){
                $forward_info['level'] = (int)$tm->level + 1;
                $forward_info['status'] = 'pending';
            }
           
        }
        if($this->form_validation->run() == true)
        {
            if($is_forwarded)
                $success = $this->tasks_model->update_forward($forward_info,$tm);
            else
                $success = $this->tasks_model->forward($forward_info,$tm);
            if($success)
                $this->session->set_flashdata('message', "Task forwarded successfully.");
            else
                $this->session->set_flashdata('error', "Something went wrong!!! Please contact administrator.");
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->load->helper('string');
            $value = random_string('alnum', 20);
            $this->session->set_userdata('user_csrf', $value);
            $this->data['csrf'] = $this->session->userdata('user_csrf');
            $this->data['comment'] = array('name' => 'comment',
                    'id' => 'comment',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'required' => 'required',
                    'value' => empty($tm->note) ? $this->form_validation->set_value('comment') : $tm->note,
                );
            $this->data['departments'] = $this->site->getDepartments();
            $this->data['task_id'] = $task_id;
            $this->data['tm_id'] = $tm_id;
            $this->data['tm'] = $tm;
            if($tm->department_id){
                $users = $this->site->getUserByDepartment($tm->department_id,false);
                if(!$users)
                    $user_list = array(''=>'No result found!');
                else
                {
                    $user_list = array();
                    foreach ($users as $user) {
                        $user_list[$user->id] = $user->first_name . ' ' . $user->last_name;
                    }
                }
            }else{
                $user_list = array(''=>'Select Department First');
            }
            $this->data['user_list'] = $user_list;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'tasks/forward', $this->data);
        }
    }
    public function accept($task_id=null,$tm_id=null)
    {
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($tm_id))
            $tm_id = $this->input->post('tm_id');
        $tm = $this->tasks_model->task_permission_assignie($task_id,$tm_id,'pending');

        if(!$tm)
        {
            $this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            
        }else{
            if($this->tasks_model->change_status($tm_id,'accepted'))
                $this->session->set_flashdata('message', "Task accepted successfully.");
            else
                $this->session->set_flashdata('error', "Something went wrong!!! Please contact administrator.");
        }
        redirect($_SERVER["HTTP_REFERER"]);
        
    }
    public function getUser($department_id=NULL)
    {
        $this->sma->send_json($this->site->getUserByDepartment($department_id));
    }
    public function index()
    {
        //$this->sma->checkPermissions();
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        // if (!$this->Admin) {
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('tasks'), 'page' => lang('Tasks')), array('link' => '#', 'page' => 'Received Tasks'));
        $meta = array('page_title' => 'Received Tasks', 'bc' => $bc);
        $this->page_construct('tasks/received', $meta, $this->data);
    }
    
    public function reject($task_id=null,$tm_id=null)
    {
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($tm_id))
            $tm_id = $this->input->post('tm_id');
        $tm = $this->tasks_model->task_permission_assignie($task_id,$tm_id,'pending');
        
        if(!$tm)
        {
            $this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            echo "<script type='text/javascript'> window.location.href='" . $_SERVER["HTTP_REFERER"] . "';</script>";die();
        }
        $this->form_validation->set_rules('comment', lang("comment"), 'required|min_length[3]');
        if($this->input->post('reject')!== null)
        {
            if($this->form_validation->run() == true && $this->tasks_model->change_status($tm_id,'rejected',$this->input->post('comment')))
            {
                $this->session->set_flashdata('message', "Task rejected successfully.");
                
            }else{
                $this->session->set_flashdata('error', (validation_errors()) ? validation_errors() : 'Something went wrong, please contact administrator');
            }
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $this->data['task_id'] = $task_id;
            $this->data['tm_id'] = $tm_id;
            $this->data['tm'] = $tm;
            $this->data['comment'] = array('name' => 'comment',
                    'id' => 'comment',
                    'type' => 'textarea',
                    'class' => 'form-control',
                    'required' => 'required',
                    'value' => $this->form_validation->set_value('comment'),
                );
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'tasks/reject', $this->data);
        }
    }

    public function close($task_id=null,$tm_id=null)
    {
    	if($task_id==null)
    		$task_id = $this->input->post('task_id');
    	if($tm_id == null)
    		$tm_id	= $this->input->post('tm_id');
    	$tm = false;
    	if($this->tasks_model->owned_by($task_id) == $this->session->userdata('user_id'))
    		$tm = $this->tasks_model->get_task_movement($task_id,$tm_id);
    	if($tm)
    	{
    		$this->form_validation->set_rules('comment', lang("comment"), 'required|min_length[3]');
    		if($this->form_validation->run() == true)
    		{
    			$data = array(
    				'status' => 'closed',
    				'closed_by'=> $this->session->userdata('user_id'),
    				'closing_time' => date('Y-m-d H:i:s'),
    				'closing_remark' => $this->input->post('comment')
    			);
    		}
    		if($this->input->post('close')!== null)
	        {
	            if($this->form_validation->run() == true && $this->tasks_model->close($task_id,$tm,$data))
	            {
	                $this->session->set_flashdata('message', "Task Closed successfully.");
	                
	            }else{
	                $this->session->set_flashdata('error', (validation_errors()) ? validation_errors() : 'Something went wrong, please contact administrator');
	            }
	            redirect($_SERVER["HTTP_REFERER"]);
	        }else{
		        $this->data['comment'] = array('name' => 'comment',
		                'id' => 'comment',
		                'type' => 'textarea',
		                'class' => 'form-control',
		                'required' => 'required',
		                'value' => $this->form_validation->set_value('comment'),
		            );
		        $this->data['task_id'] = $task_id;
		        $this->data['tm_id'] = $tm_id;
		        $this->data['tm'] = $tm;
		        $this->data['modal_js'] = $this->site->modal_js();
		        $this->load->view($this->theme . 'tasks/close', $this->data);
	    	}
    	}else{
    		$this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            echo "<script type='text/javascript'> window.location.href='" . $_SERVER["HTTP_REFERER"] . "';</script>";die();
    	}
        
    }

    public function view($task_id,$tm_id=null)
    {
        //$this->data['departments'] = $this->site->getDepartments();
        $this->data['task'] = $this->tasks_model->task_detail($task_id);
        $this->data['is_mine'] = $this->tasks_model->owned_by($task_id) == $this->session->userdata('user_id') ? true : false;
        $this->data['is_created_by_you'] = $this->tasks_model->created_by($task_id) == $this->session->userdata('user_id') ? true : false;
        $this->data['max_date'] = $this->tasks_model->task_date_editable($task_id);
        $this->data['task_id'] = $task_id;
        if($tm_id){
        	$this->data['chats'] = $this->tasks_model->get_chats($tm_id);
        	$this->data['tm_id'] = $tm_id;
        	$this->data['tm'] = $this->tasks_model->get_task_movement($task_id,$tm_id);
    	}
        if($this->data['task']->status == 'closed')
        {
        	$this->data['user_data'] = $this->site->getUser($this->data['task']->closed_by);
        }
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('tasks'), 'page' => lang('Tasks')), array('link' => '#', 'page' => lang('view')));
        $meta = array('page_title' => lang('view'), 'bc' => $bc);
        $this->page_construct('tasks/view', $meta, $this->data);
    }

    public function forwarded()
    {
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        // // if (!$this->Admin) {
        // //     $this->session->set_flashdata('warning', lang('access_denied'));
        // //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['dtypes'] = $this->site->getDocumentTypes();
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('tasks'), 'page' => 'Tasks'), array('link'=>'#','page'=>'New &amp; Forwarded Tasks'));
        $meta = array('page_title' => 'New &amp; Forwarded Tasks', 'bc' => $bc);
        $this->page_construct('tasks/forwarded', $meta, $this->data);
    }
    public function closed()
    {
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        // if (!$this->Admin) {
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['dtypes'] = $this->site->getDocumentTypes();
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('tasks'), 'page' => 'Tasks'), array('link'=>'#','page'=>'Closed Tasks'));
        $meta = array('page_title' => 'Closed Tasks', 'bc' => $bc);
        $this->page_construct('tasks/closed', $meta, $this->data);
    }
    public function get_closed_task()
    {

    	$this->load->library('datatables');
    	if(!$this->Admin)
    		$this->datatables->where('closed_by',$this->session->userdata('user_id'));
    	$this->datatables->select("tasks.id as id,tasks.date,tasks.file_id,visitors.name as visitor_name,visitors.mobile,concat({$this->db->dbprefix('users')}.first_name,' ', {$this->db->dbprefix('users')}.last_name,' (',{$this->db->dbprefix('departments')}.name,')') as created_by, concat(u.first_name,' ', u.last_name,' (',d.name,')') as closed_by, tasks.closing_time")
    	->from('tasks')
    	->where('tasks.status','closed')
    	->join('visitors','visitors.id=tasks.visitor_id')
    	->join('users','users.id=tasks.user_id')
    	->join('departments','departments.id=users.department_id')
    	->join('users u','u.id=tasks.closed_by')
    	->join('departments d','d.id = u.department_id')
    	->order_by('tasks.closing_time','desc');
    	echo $this->datatables->generate();
    }
    public function get_forwarded_task()
    {
        // if (!$this->Admin) {
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     $this->sma->md();
        // }
        $this->load->library('datatables');
        $detail_link = anchor('tasks/view/$1/$2', '<i class="fa fa-file-text-o"></i> Task Detail');
        
        $forward_link = anchor('tasks/forward/$1/$2', '<i class="fa fa-arrow-circle-o-right"></i> Forward', 'data-toggle="modal" data-target="#myModal"');
        $edit_link = anchor('tasks/edit/$1/$2', '<i class="fa fa-edit"></i> Edit');
        $add_item_link = anchor('tasks/add-file/$1/$2', '<i class="fa fa-plus"></i> New File','data-toggle="modal" data-target="#myModal"');
        $delete_link = "<a href='#' class='po' title='<b>Delete Task</b>' data-content=\"<p>"
        . lang('r_u_sure') . "</p><a class='btn btn-danger po-delete' href='" . site_url('tasks/delete/$1/$2') . "'>"
        . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-trash-o\"></i>Delete Task</a>";
        $cancel_link =  "<a href='#' data-html='true' data-toggle='popover' data-placement='auto' data-trigger='focus' data-container='body' class='po' title='<b>Cancel Forward</b>' data-content=\"<p>"
                . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url("tasks/cancel/$1/$2") . "'>"
                . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-thumbs-down\"></i> Cancel Forward</a>";
        $close_link = anchor("tasks/close/$1/$2", '<i class="fa fa-check"></i> Close', 'data-toggle="modal" data-target="#myModal"');
        $subtask_link = anchor("tasks/add_sub_task/$1",'<i class="fa fa-plus-circle"></i> Add Sub Task(s)','data-toggle="modal" data-target="#myModal"');
        $print_link = anchor('tasks/print_bill/$2', '<i class="fa fa-print"></i> Print Token','target="_blank"');
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('actions') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $detail_link . '</li>
            
            <li class="sub-task">' . $subtask_link.'</li>
            <li class="add-item">' . $add_item_link . '</li>
            <li class="forward">' . $forward_link . '</li>
            <li class="cancel">' . $cancel_link . '</li>
            <li class="close_link">' . $close_link . '</li>
            <li class="delete">' . $delete_link . '</li>
            <li class="print">' . $print_link . '</li>

        </ul>
        </div></div>';
            // <li class="close_link">' . $close_link . '</li>

        $sql = "call forwarded_task('{$this->session->userdata('user_id')}')";
        $q = $this->db->query($sql);
       // mysqli_next_result( $this->db->conn_id );
        $this->datatables->select('id,tm_id,entry_date,file_id,name,mobile,from_name,to_name,currently,ucase(t_status)')
        ->from('fwd_task');
        $this->datatables->add_column("Actions", $action, "id,tm_id");
        echo $this->datatables->generate();
    }
    public function assigned_task()
    {
        // if (!$this->Admin) {
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     $this->sma->md();
        // }
        $this->load->library('datatables');
        $detail_link = anchor('tasks/view/$1/$2', '<i class="fa fa-file-text-o"></i> Task Detail');
        $add_item_link = anchor('tasks/add-file/$1/$2', '<i class="fa fa-plus"></i> New File','data-toggle="modal" data-target="#myModal"');
        $forward_link = anchor('tasks/forward/$1/$2', '<i class="fa fa-arrow-circle-o-right"></i> Forward', 'data-toggle="modal" data-target="#myModal"');
        //$accept_link = anchor('tasks/accept/$1/$2','<i class="fa fa-arrow-circle-o-down"></i> Accept', 'data-toggle="modal" data-target="#myModal"');
        $reject_link = anchor('tasks/reject/$1/$2','<i class="fa fa-ban"></i> Reject', 'data-toggle="modal" data-target="#myModal"');
        $accept_link = "<a href='#' class='po' title='<b>Accept Task</b>' data-content=\"<p>"
        . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('tasks/accept/$1/$2') . "'>"
        . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Accept Task</a>";
        $close_link = anchor("tasks/close/$1/$2", '<i class="fa fa-check"></i> Close', 'data-toggle="modal" data-target="#myModal"');
        $subtask_link = anchor("tasks/add_sub_task/$1",'<i class="fa fa-plus-circle"></i> Add Sub Task(s)','data-toggle="modal" data-target="#myModal"');
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('actions') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $detail_link . '</li>
            <li class="sub-task">' . $subtask_link.'</li>
            <li class="add-item">' . $add_item_link . '</li>
            <li class="forward">' . $forward_link . '</li>
            <li class="accept">' . $accept_link . '</li>
            <li class="reject">' . $reject_link . '</li>
            <li class="close_link">' . $close_link . '</li>
        </ul>
        </div></div>';
        //
        $this->datatables->select("tasks.id as id, task_movement.id as tm_id, task_movement.entry_date, 
             tasks.file_id,sma_visitors.name,sma_visitors.mobile, concat({$this->db->dbprefix('users')}.first_name, ' ', {$this->db->dbprefix('users')}.last_name) as created_by, task_movement.from_user_name,if({$this->db->dbprefix('task_movement')}.canceled=0 ,ucase({$this->db->dbprefix('task_movement')}.status),'CANCELED') as status")
        ->from('tasks')
        ->join('visitors','visitors.id=tasks.visitor_id')
        ->join('users','users.id=tasks.user_id')
        ->join('task_movement','task_movement.task_id=tasks.id')
        ->where('tasks.canceled',0)->where('task_movement.to_user_id',$this->session->userdata('user_id'))
        ->where('tasks.status','open')
        ->where("task_movement.status in ('accepted','rejected','pending')")
        ->where("(task_movement.canceled = 0 or 
            (task_movement.canceled = 1 and date({$this->db->dbprefix('task_movement')}.entry_date) = curdate()))");
        $this->datatables->add_column("Actions", $action, "id,tm_id");
        echo $this->datatables->generate();
        //log_message('debug',$this->db->last_query());
    }
    public function add_file($task_id=null,$tm_id=null)
    {
       // $this->sma->checkPermissions();
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($tm_id))
            $tm_id = $this->input->post('tm_id');
        // if($_SERVER["HTTP_REFERER"] == base_url('tasks/forwarded'))
        //     $tm = $this->tasks_model->task_permission($task_id,$tm_id);
        // elseif ($_SERVER["HTTP_REFERER"] == base_url('tasks')) {
        //     $tm = $this->tasks_model->task_permission_assignie($task_id,$tm_id,'accepted'); 
        // }
        $tm = false;
        if($this->tasks_model->owned_by($task_id) == $this->session->userdata('user_id'))
        	$tm = $this->tasks_model->get_task_movement($task_id,$tm_id);
        $this->data['tm'] = $tm;
        if(!$tm)
        {
            $this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            echo "<script type='text/javascript'> window.location.href='" . $_SERVER["HTTP_REFERER"] . "';</script>";die();
        }
        $this->form_validation->set_rules('file_type', 'File Type', 'required');
        $this->form_validation->set_rules('attachments','Attachments','numeric|required|greater_than[0]');
        //var_dump($this->form_validation->run());die();
        if($this->form_validation->run()==true){
            $date = empty($this->input->post('date')) ? date('Y-m-d H:i:s') : $this->sma->fld(trim($this->input->post('date')));
            $sub_task_info = array(
                'task_id' => $task_id,
                'receive_date' => $date,
                'file_type' => $this->input->post('file_type'),
                'attachments' => empty($this->input->post('attachments')) ? 0 : $this->input->post('attachments'),
                'reference_no' =>$this->input->post('reference'),
                'user_id' => $this->session->userdata('user_id')
            );

            $file_info = array();
            //var_dump($_FILES);die();
            $number_of_files_uploaded = count($_FILES['files']['name']);
            //var_dump($number_of_files_uploaded);die();
            $this->load->library('upload');
            $config['upload_path'] = $this->upload_path;
            $config['allowed_types'] = $this->digital_file_types;
            $config['max_size'] = $this->allowed_file_size;
            $config['overwrite'] = false;
            $config['encrypt_name'] = true;
            // $config['max_filename'] = 25;
            $this->upload->initialize($config);
            for ($i = 0; $i < $number_of_files_uploaded; $i++) {
                if(empty($_FILES['files']['name'][$i]))
                        continue;
                $_FILES['userfile']['name']     = $_FILES['files']['name'][$i];
                $_FILES['userfile']['type']     = $_FILES['files']['type'][$i];
                $_FILES['userfile']['tmp_name'] = $_FILES['files']['tmp_name'][$i];
                $_FILES['userfile']['error']    = $_FILES['files']['error'][$i];
                $_FILES['userfile']['size']     = $_FILES['files']['size'][$i];
                if( ! $this->upload->do_upload('userfile')){
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }else{
                	//echo "<pre>";var_dump($this->upload->data(),$this->upload->data()['is_image']); echo "</pre>";die();
                    $single_file = array(
                        'original_name' => $this->upload->client_name,
                        'size' => $this->upload->file_size,
                        'current_name' => $this->upload->file_name,
                        'extension' => $this->upload->file_ext,
                        'is_image' => $this->upload->data()['is_image']
                    );
                    $file_info[] = $single_file;
                }
            }
        }
        if($this->input->post('add')!== null)
        {

            if($this->form_validation->run() == true && $this->tasks_model->addSubTask($sub_task_info,$file_info))
            {
                $this->session->set_flashdata('message', "New File(s) added successfully.");
                
            }else{
                $this->session->set_flashdata('error', (validation_errors()) ? validation_errors() : 'Something went wrong, please contact administrator');
            }
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else{
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->load->helper('string');
            $value = random_string('alnum', 20);
            $this->session->set_userdata('user_csrf', $value);
            $this->data['csrf'] = $this->session->userdata('user_csrf');
            $this->data['task_id'] = $task_id;
            $this->data['tm_id'] = $tm_id;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'tasks/add_file', $this->data);
        }
    }
    public function delete($task_id=null,$tm_id=null)
    {
        //$this->sma->checkPermissions();
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($tm_id))
            $tm_id = $this->input->post('tm_id');

        $tm = $this->tasks_model->task_permission($task_id,$tm_id,true);
        if(!$tm)
        {
            if($this->input->is_ajax_request()){
                $arr = array();
                $arr[] = "This task can't be deleted.";
                $arr[] = false;
                $this->sma->send_json($arr);
            }
            $this->session->set_flashdata('error', "This task can't be deleted.");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else{
            $deleted = $this->tasks_model->deleteTask($task_id);
            if(!$deleted)
            {
                if($this->input->is_ajax_request()){
                    $arr = array();
                    $arr[] = "Something went wrong, please contact administrator.";
                    $arr[] = false;
                    $this->sma->send_json($arr);
                }
                $this->session->set_flashdata('error', "Something went wrong, please contact administrator.");
                redirect($_SERVER["HTTP_REFERER"]);       
            }else{
                if ($this->input->is_ajax_request()) {
                    echo "Task deleted successfully.";die();
                }
                $this->session->set_flashdata('message', "Task deleted successfully.");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        }
    }
    public function delete_item($task_id=null,$task_item=null)
    {
        //$this->sma->checkPermissions();
        if(empty($task_id))
            $task_id = $this->input->post('task_id');
        if(empty($task_item))
            $task_item = $this->input->post('task_item');
        $owned_by = $this->tasks_model->owned_by($task_id);
        $user_id = $this->session->userdata('user_id');

        if($owned_by == $user_id)
        {
	        $item = $this->tasks_model->get_task_items($task_id,$task_item);
	        if(count($item) > 0){
	        	$item = $item[0];
		        
		        if($item->user_id == $user_id)
		        {
		        	if($this->tasks_model->deleteTaskItem($item))
		        	{
		        		if ($this->input->is_ajax_request()) {
		                    echo "File deleted successfully.";die();
		                }
		                $this->session->set_flashdata('message', "File deleted successfully.");
		                redirect($_SERVER["HTTP_REFERER"]);
		        	}
		        }
	    	}	
        }
        
    	if($this->input->is_ajax_request())
    	{
    		$arr = array();
    		$arr[] = "Sorry, file of task owned by other users or file added by other users can't be deleted.";
    		$arr[] = false;
    		$this->sma->send_json($arr);
    	}
    	$this->session->set_flashdata('error', "Sorry, file of task owned by other users or file added by other users can't be deleted.");
        redirect($_SERVER["HTTP_REFERER"]);
    }
    public function cancel($task_id=null,$tm_id=null)
    {
    	if(empty($task_id))
    		$task_id = $this->input->post($task_id);
    	if(empty($tm_id))
    		$tm_id = $this->input->post($tm_id);
    	//$tm = false;
    	if($this->tasks_model->owned_by($task_id) == $this->session->userdata('user_id'))
    	{
    		$tm = $this->tasks_model->get_task_movement($task_id,$tm_id);
    		if($tm->from_user_id == $this->session->userdata('user_id') && !empty($tm->to_user_id) && $tm->canceled == 0)
    		{
    			if($this->tasks_model->cancel_forward_only($tm))
    				$this->session->set_flashdata('message','Task forward canceled successfully.');
    			else
    				$this->session->set_flashdata('error','Something went wrong!!! Please contact administrator.');
    		}else{
    			$this->session->set_flashdata('warning',"Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
    		}
    	}
    	redirect($_SERVER['HTTP_REFERER']);
    }	
    public function task_actions()
    {
    	//var_dump($_POST['val']);
    	//echo '<pre>';var_dump($this->tasks_model->get_task_details($_POST['val']));echo '</pre>';die();
        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');

        if ($this->form_validation->run() == true) {

            if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'export_excel' || $this->input->post('form_action') == 'export_pdf') {

                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle(lang('tasks'));
                    $this->excel->getActiveSheet()->SetCellValue('A1', 'Creation Date');
                    $this->excel->getActiveSheet()->SetCellValue('B1', 'Created By');
                    $this->excel->getActiveSheet()->SetCellValue('C1', 'Reference no');
                    $this->excel->getActiveSheet()->SetCellValue('D1', 'File Id');
                    $this->excel->getActiveSheet()->SetCellValue('E1', 'Source');
                    $this->excel->getActiveSheet()->SetCellValue('F1', 'Contact No');
                    $this->excel->getActiveSheet()->SetCellValue('G1', 'Subject');
                    $this->excel->getActiveSheet()->SetCellValue('H1', 'Owned By');
                    $this->excel->getActiveSheet()->SetCellValue('I1', 'Level');
                    $this->excel->getActiveSheet()->SetCellValue('J1', 'Status');
                    $this->excel->getActiveSheet()->SetCellValue('K1', 'Closed by');
                    $this->excel->getActiveSheet()->SetCellValue('L1', 'Closing Time');
                    $this->excel->getActiveSheet()->SetCellValue('M1', 'Closing Remark');

                    $row = 2;
                    $results = $this->tasks_model->get_task_details($_POST['val']);
                    foreach ($results as $result) {
                    	$owned_by = $this->site->getUserName($this->tasks_model->owned_by($result->id));
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->date);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->created_by);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->reference_no);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->file_id);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->visitor_name);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->mobile);
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->subject);
                        $this->excel->getActiveSheet()->SetCellValue('H' . $row, $owned_by);
                        $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->level);
                        $this->excel->getActiveSheet()->SetCellValue('J' . $row, $result->status);
                        $this->excel->getActiveSheet()->SetCellValue('K' . $row, $result->closed_by);
                        $this->excel->getActiveSheet()->SetCellValue('L' . $row, $result->closing_time);
                        $this->excel->getActiveSheet()->SetCellValue('M' . $row, strip_tags($result->closing_remark));
                        $row++;
                    }

                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'tasks_' . date('Y_m_d_H_i_s');
                    if ($this->input->post('form_action') == 'export_pdf') {
                        $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
                        $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                        $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                        require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
                        $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                        $rendererLibrary = 'MPDF';
                        $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                        if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                            die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                                PHP_EOL . ' as appropriate for your directory structure');
                        }

                        header('Content-Type: application/pdf');
                        header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                        header('Cache-Control: max-age=0');

                        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                        return $objWriter->save('php://output');
                    }
                    if ($this->input->post('form_action') == 'export_excel') {
                        header('Content-Type: application/vnd.ms-excel');
                        header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                        header('Cache-Control: max-age=0');
                        ob_clean();
                        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                        $objWriter->save('php://output');
                        exit();
                    }

                    redirect($_SERVER["HTTP_REFERER"]);
                }
            } else {
                $this->session->set_flashdata('error', "Please select task(s) from the list to export.");
                redirect($_SERVER["HTTP_REFERER"]);
            }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    public function get_subjects($dt_type=null,$term='')
    {
        //var_dump($dt_type);
        if($this->input->get('dt_type') != null)
            $dt_type = $this->input->get('dt_type');
        if($this->input->get('term') != null)
            $term = $this->input->get('term');

        $q = $this->db->select('subject')->distinct()->get_where('subjects',array('subject like'=>"%{$term}%",'document_types'=>$dt_type),10);
         // echo $this->db->last_query();
        if($q->num_rows() > 0){
            foreach (($q->result()) as $row) {
                $pr[] = $row->subject;
            }
        }else{
            $q = $this->db->select('subject')->distinct()->get_where('tasks',array('subject like'=>"%{$term}%"),10);
            if($q->num_rows() > 0){
                foreach (($q->result()) as $row) {
                    $pr[] = $row->subject;
                }   
            }else{
                $pr[] = array('label'=>'No result found','value'=>$term);
            }
        }
                
                
            $this->sma->send_json($pr);
    }

    public function add_sub_task($id=null)
    {

        if(!$id)
        {
            $id = $this->input->post('task_id');
        }
        if(!$id)
        {
            echo "<script type='text/javascript'> window.location.href='" . site_url('welcome') . "';</script>";die();
        }

        $owned_by = $this->tasks_model->owned_by($id);
        $user_id = $this->session->userdata('user_id');
        if($owned_by != $user_id)
        {
            $this->session->set_flashdata('warning', "Access Denied! You don't have right to access the requested page. If you think, it's by mistake, please contact administrator.");
            echo "<script type='text/javascript'> window.location.href='" . $_SERVER["HTTP_REFERER"] . "';</script>";die();
        }
        $task_detail = $this->tasks_model->task_detail($id);
        // $this->sma->print_arrays($task_detail);

        $this->form_validation->set_rules('subtask_count', "No. of Subtask", 'required|greater_than_equal_to[1]');
        if($this->form_validation->run() == true)
        {
            $cnt = $this->input->post('subtask_count');
            if($task_detail->canceled != 0)
            {
                $this->session->set_flashdata('error','This is a canceled task.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            if($task_detail->status == 'closed')
            {
                $this->session->set_flashdata('error','This is a closed task.');
                redirect($_SERVER['HTTP_REFERER']);
            }
            if($this->tasks_model->add_subtask($task_detail,$cnt))
            {
                $this->session->set_flashdata('message',"{$cnt} subtask(s) created successfully.");
                redirect('tasks/forwarded');
            }
            else{
                $this->session->set_flashdata('error',"Something went wrong.");
                redirect($_SERVER['HTTP_REFERER']);
            }
            
        }
        elseif (isset($_POST['subtask_count'])) {
            $this->session->set_flashdata('error',validation_errors());
            redirect($_SERVER['HTTP_REFERER']);   
        }else{
            $this->data['task'] = $task_detail;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->load->helper('string');
            $value = random_string('alnum', 20);
            $this->session->set_userdata('user_csrf', $value);
            $this->data['csrf'] = $this->session->userdata('user_csrf');
            $this->data['task_id'] = $id;
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'tasks/add_sub_task', $this->data);
        }
    }
}
?>