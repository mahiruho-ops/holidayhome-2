<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Documents extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->load->library('form_validation');
        $this->load->model('Voucher_model');
        
        $this->check_permission();
	}

	public function new_document()
	{
		
        if(!empty($_POST))
        { 

            
                $config['upload_path'] = "assets/uploads/documents/";
                $config['allowed_types'] = "gif|jpg|png|jpeg|pdf|doc|docx|xls|xlsx|csv";
                $config['overwrite'] = TRUE;
                $config['max_size'] = "2048000";
                $config['encrypt_name']=true;
            
            
            $this->load->library('upload', $config);
            $this->upload->initialize($config);
            if($this->upload->do_upload())
            {
                $data = $this->upload->data();
                $upload_data = array(
                    'file_name' => $data['file_name'],
                    'file_mime' => $data['file_type'],
                    'orig_name' => $data['orig_name'],
                    'file_ext' => $data['file_ext'],
                    'file_size' => $data['file_size'],
                    'is_image' => $data['is_image'],
                    'entry_date'=> $this->sma->toDbDate($this->input->post('entry_date')),
                    'file_type'=>$this->input->post('file_type'),
                    'note'=>$this->input->post('note')
                );
                if($this->Voucher_model->addDocument($upload_data))
                {
                    $this->session->set_flashdata("message","Document added successfully");
                    redirect('admin/documents');
                }
            }
            else
            {
               $this->session->set_flashdata('error','Upload failed!');
            }
            //var_dump($purchase_data,$purchase_items);die();
        }	
        
        
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/documents'), 'page' => "Documents"),array('link'=>'#','page'=>"New Document"));
        $meta = array('page_title' => 'New Document', 'bc' => $bc);
        $this->page_construct('documents/new', $meta, $this->data);
	}

    public function replace_document()
    {
        $doc = $this->Voucher_model->getDoc($this->input->get_post('id'));
        // var_dump($doc);
        //  var_dump($_POST,$_FILES);die();

        if(!empty($_POST))
        { 

            
            $config['upload_path'] = "assets/uploads/documents/";
            $config['allowed_types'] = "gif|jpg|png|jpeg|pdf|doc|docx|xls|xlsx|csv";
            $config['overwrite'] = TRUE;
            $config['max_size'] = "2048000";
            $config['encrypt_name']=true;

            $update_data = array(
                'entry_date'=> $this->sma->toDbDate($this->input->post('entry_date')),
                'file_type'=>$this->input->post('file_type'),
                'note'=>$this->input->post('note')
            );
            $upload_success = true;
            if(!empty($_FILES['userfile']['name']))
            {
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                if($this->upload->do_upload())
                {
                    $data = $this->upload->data();
                    $update_data = array(
                        'file_name' => $data['file_name'],
                        'file_mime' => $data['file_type'],
                        'orig_name' => $data['orig_name'],
                        'file_ext' => $data['file_ext'],
                        'file_size' => $data['file_size'],
                        'is_image' => $data['is_image'],
                        'entry_date'=> $this->sma->toDbDate($this->input->post('entry_date')),
                        'file_type'=>$this->input->post('file_type'),
                        'note'=>$this->input->post('note')
                    );
                    
                }
                else
                {
                    $upload_success = false;
                   $this->session->set_flashdata('error','Upload failed!');
                }
            }
            
            if($upload_success && $this->Voucher_model->updateDocument($update_data, $doc->id))
            {
                $this->session->set_flashdata("message","Document updated successfully");
                redirect('admin/documents');
            }
            
            //var_dump($purchase_data,$purchase_items);die();
        }   
        
        $this->data['doc'] = $doc;
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/documents'), 'page' => "Documents"),array('link'=>'#','page'=>"Replace Document"));
        $meta = array('page_title' => 'Replace Document', 'bc' => $bc);
        $this->page_construct('documents/replace', $meta, $this->data);
    }
	public function index()
	{
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Documents"));
        $meta = array('page_title' => 'Documents', 'bc' => $bc);
        $this->page_construct('documents/index', $meta, $this->data);
	}

    public function view()
    {
        $this->data['doc'] = $this->Voucher_model->getDoc($this->input->get('id'));
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/documents'), 'page' => "Documents"),array('link'=>'#','page'=>$this->data['doc']->orig_name));
        $meta = array('page_title' => $this->data['doc']->orig_name, 'bc' => $bc);
        $this->page_construct('documents/view', $meta, $this->data);    
    }
	
}