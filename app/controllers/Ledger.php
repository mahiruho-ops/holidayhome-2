<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Ledger extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->load->library('form_validation');
        $this->load->model('Ledger_model');
        // $this->check_permission();
	}

	public function new_group()
	{
		$this->form_validation->set_rules('ledger_group_name', "Name", 'required|trim|is_unique[acnt_ledger_group.ledger_group_name]');
        if($this->form_validation->run() === true)
        { 
            $classification = $this->input->post('classification');
            if(empty($classification))
            {
                $classification = $this->Ledger_model->getLedgerGroup($this->input->post('parent_ledger_group_id'))->classification;
            }
            $data = array(
                'ledger_group_name'         => $this->input->post('ledger_group_name') ,
                'parent_ledger_group_id'    => $this->input->post('parent_ledger_group_id'),
                'classification'            => $classification,
                'created_on'                => date('Y-m-d H:i:s'), 
                'created_by'                => $this->session->userdata('user_id') ,
                'updated_on'                => date('Y-m-d H:i:s'), 
                'updated_by'                => $this->session->userdata('user_id') ,
                'client_id'                 => $this->Client_id,
            );       
        }
        if($this->form_validation->run() === true && $this->Ledger_model->add_group($data))
        {
            $this->session->set_flashdata("message","New ledger group created successfully ");
            redirect('admin/ledger/groups');
        }
        else
        {
            $this->data['ledger_groups'] = $this->Ledger_model->getAllLedgerGroups();
            array_unshift($this->data['ledger_groups'], array('id'=>0,'text'=>'Root group'));
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'accounts/ledger/new_group', $this->data);
        }
	}

    public function groups()
    {
        //var_dump($this->Ledger_model->getAllLedgerGroups());die();
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Ledger Groups"));
        $meta = array('page_title' => 'Ledger groups', 'bc' => $bc);
        $this->page_construct('accounts/ledger/groups', $meta, $this->data);
    }

	
    public function edit_group(){
        $id = $this->input->get_post('id');
        $ledger = $this->Ledger_model->getLedgerGroup($id);
        if($ledger->ledger_group_name != $this->input->post('ledger_group_name'))
        {
            $this->form_validation->set_rules('ledger_group_name', "Name", 'required|trim|is_unique[acnt_ledger_group.ledger_group_name]');
        }
        //var_dump($this->input->post(),$ledger,$this->form_validation->run(),validation_errors());die();
        if($this->form_validation->run() === true)
        { 
            $classification = $this->input->post('classification');
            if(empty($classification))
            {
                $classification = $this->Ledger_model->getLedgerGroup($this->input->post('parent_ledger_group_id'))->classification;
            }
            $data = array(
                'ledger_group_name'         => $this->input->post('ledger_group_name') ,
                'parent_ledger_group_id'    => $this->input->post('parent_ledger_group_id'),
                'classification'            => $classification,
                'updated_on'                => date('Y-m-d H:i:s'), 
                'updated_by'                => $this->session->userdata('user_id') ,
            );  
        }
        if($this->form_validation->run() === true && $this->Ledger_model->updateLedgerGroup($data,$id))
        {
            $this->session->set_flashdata("message","Ledger group update successfully ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['ledger_groups'] = $this->Ledger_model->getAllLedgerGroups();
            array_unshift($this->data['ledger_groups'], array('id'=>0,'text'=>'Root group'));
            $this->data['ledger'] = $ledger;
            $this->data['id'] = $id;
            $this->load->view($this->theme . 'accounts/ledger/edit_group', $this->data);
        }
    }

    public function view_group(){
        $id = $this->input->get_post('id');
        $group = $this->Ledger_model->getLedgerGroup($id);
        $this->data['ledgers'] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup($group->ledger_group_name,date('Y-m-d'),1);
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['message'] = $this->session->flashdata('message');
        
        
        $this->data['group'] = $group;
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => 'admin/ledger/groups', 'page' => "Ledger Groups"),array('link'=>'#','page'=>$group->ledger_group_name));
        $meta = array('page_title' => $group->ledger_group_name, 'bc' => $bc);
        $this->page_construct('accounts/ledger/view_group', $meta, $this->data);
       
    }

    public function delete_group()
    {
        $id = $this->input->get_post('id');
        $ledger = $this->Ledger_model->getLedgerGroup($id);
        $ledgersInGroup = $this->Ledger_model->getLedgerByGroup($id);
        $deletable = false;
        if(count($ledgersInGroup) == 0)
        {
            if(count($this->Ledger_model->getSubLedgerGroups($id)) == 0)
            {
                $deletable = true;
            }
            else
            {
                $this->session->set_flashdata("message","This group has some child group, can't be deleted.");  
            }
        }
        else{
            $this->session->set_flashdata("message","This group has some ledgers, can't be deleted.");  
        }
        if($deletable)
        {
            if($this->db->delete('acnt_ledger_group',array('id'=>$id)))
            {
                $this->session->set_flashdata("message","Ledger group deleted successfully.");
             
            }
            else
            {
                $this->session->set_flashdata("message","Something went wrong.");
            }
        }
        else{

        }
       redirect('admin/ledger/groups');
    }
    public function index(){
        
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Ledgers"));
        $meta = array('page_title' => 'Ledgers', 'bc' => $bc);
        $this->page_construct('accounts/ledger/index', $meta, $this->data);
    }
    public function add()
    {

        $this->form_validation->set_rules('ledger_name', 'Ledger name', 'required|trim|is_unique[acnt_ledger.ledger_name]');
        $this->form_validation->set_rules('ledger_group_id','Ledger group', 'required');
        $this->form_validation->set_rules('opening_balance','Opening balance', 'required|numeric');
        if($this->form_validation->run() === true)
        { 

            $data = array(
                'ledger_name'       => $this->input->post('ledger_name'),
                'ledger_group_id'   => $this->input->post('ledger_group_id'),
                'opening_balance'   => $this->input->post('opening_balance'),
                'opening_balance_date' => $this->sma->toDbDate($this->input->post('opening_balance_date')),
                'closing_balance'   => $this->input->post('opening_balance'),
                'description'   => $this->input->post('description'),
                'client_id'         => $this->Client_id,
                'created_by'        => $this->session->userdata('user_id') ,
                'created_on'        => date('Y-m-d H:i:s'), 
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );
        }
        if($this->form_validation->run() === true && $this->Ledger_model->addLedger($data))
        {
            $this->session->set_flashdata("message","Ledger added successfully");
            redirect('admin/ledger');
        }
        else
        {
            $this->data['ledger_groups'] = $this->Ledger_model->getAllLedgerGroups();
            array_unshift($this->data['ledger_groups'], array('id'=>'','text'=>'Select ledger group'));
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/ledger'), 'page' => 'Ledgers'),array('link'=>'#','page'=>"New Ledger"));
            $meta = array('page_title' => 'New Ledger', 'bc' => $bc);
            $this->page_construct('accounts/ledger/add', $meta, $this->data);
        }
    }

    public function edit()
    {
        $id = $this->input->get_post('id');
        $ledger = $this->Ledger_model->getLedger($id);
        if(!$ledger)
        {
            $this->session->set_flashdata("error","Ledger not found!");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        if($ledger->ledger_name != $this->input->post('ledger_name'))
        {
            $this->form_validation->set_rules('ledger_name', 'Ledger name', 'required|trim|is_unique[acnt_ledger.ledger_name]');
        }
        $this->form_validation->set_rules('ledger_group_id','Ledger group', 'required');
        $this->form_validation->set_rules('opening_balance','Opening balance', 'required|numeric');

        if($this->form_validation->run() === true)
        {
            $data = array(
                'ledger_name'       => $this->input->post('ledger_name'),
                'ledger_group_id'   => $this->input->post('ledger_group_id'),
                'opening_balance'   => $this->input->post('opening_balance'),
                'opening_balance_date' => $this->sma->toDbDate($this->input->post('opening_balance_date')),
                'description'   => $this->input->post('description'),
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'        => $this->session->userdata('user_id') ,
            );
        }

        if($this->form_validation->run() === true && $this->Ledger_model->updateLedger($data,$id))
        {
            $this->session->set_flashdata("message","Ledger updated successfully");
            redirect('admin/ledger');
        }
        else
        {
            $this->data['ledger'] = $ledger;
            $this->data['ledger_groups'] = $this->Ledger_model->getAllLedgerGroups();
            array_unshift($this->data['ledger_groups'], array('id'=>'','text'=>'Select ledger group'));
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/ledger'), 'page' => 'Ledgers'),array('link'=>'#','page'=>$ledger->ledger_name));
            $meta = array('page_title' => $ledger->ledger_name, 'bc' => $bc);
            $this->page_construct('accounts/ledger/edit', $meta, $this->data);
        }


    }

    public function view()
    {
        //var_dump($this->input->get());
        $id = $this->input->get_post('id');
        $ledger = $this->Ledger_model->getLedger($id);
        if(!$ledger)
        {
            $this->session->set_flashdata("error","Ledger not found!");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        $fromDate = $this->input->get('rf');
        $toDate = $this->input->get('rt');
        if(empty($fromDate))
        {
            $fromDate = date('Y-m-d',strtotime("-1 months"));
            $toDate = date('Y-m-d');

        }
        $this->data['fromDate'] = $this->sma->hrsd($fromDate);
        $this->data['toDate'] = $this->sma->hrsd($toDate);
       // var_dump($fromDate,$toDate);die();
        $this->data['opening_balance'] = $this->Ledger_model->getOpeningBalance($id,$fromDate);
        $toDatePlusOne = date_format(date_add(date_create($toDate),date_interval_create_from_date_string("1 days")),'Y-m-d');
        // var_dump($toDatePlusOne);
        $this->data['closing_balance'] = $this->Ledger_model->getOpeningBalance($id,$toDatePlusOne);
        $this->data['records'] = $this->Ledger_model->getLedgerTransaction($id,$fromDate,$toDate);
        $this->data['ledger'] = $ledger;
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/ledger'), 'page' => 'Ledgers'),array('link'=>'#','page'=>$ledger->ledger_name));
        $meta = array('page_title' => $ledger->ledger_name, 'bc' => $bc);
        $this->page_construct('accounts/ledger/view', $meta, $this->data);
    }

    
}