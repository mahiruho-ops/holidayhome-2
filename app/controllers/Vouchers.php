<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Vouchers extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->load->library('form_validation');
        $this->load->model('Ledger_model');
        $this->load->model('Voucher_model');
        // $this->check_permission();
	}

	public function journal()
	{
		$this->form_validation->set_rules('credit_ledger', 'Credit ledger', 'required');
        $this->form_validation->set_rules('txn_date','Date', 'required');
        
        $this->form_validation->set_rules('item[]','Items', 'required',array('required'=>'Please add some items into list.'));
        $all_good = $this->form_validation->run();
        if($all_good)
        { 
            // var_dump($this->input->post());die();

            $data = array(
                'txn_date'     => $this->sma->toDbDate($this->input->post('txn_date')),
                'voucher_no'        => $this->site->getReference('journal'),
                'reference_no'      => $this->input->post('reference_no'),
                'ledger_id'         => $this->input->post('credit_ledger'),
                'total_amount'        => $this->input->post('total_amount'),
                'narration'         => $this->input->post('narration'),
                'voucher_type'		=> $this->input->post('voucher_type'),
                'client_id'         => $this->Client_id,
                'created_by'        => $this->session->userdata('user_id') ,
                'created_on'        => date('Y-m-d H:i:s'), 
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );
            $entries = array();
            foreach ($this->input->post('item') as $item) {
                $reference = $item['purpose'] == 'purchase' || $item['purpose'] == 'booking' ? $item['reference'] : $item['alter_reference'];
                if(count($entries) > 0)
                {
                    if(in_array($reference, array_column($entries,'reference')))
                    {
                        $this->session->set_flashdata('error','Same reference number occurs multiple times.');
                        $all_good = false;
                    }
                }
                $entries[] = array(
                    'debit_ledger' => $item['id'],
                    'credit_ledger'=> $this->input->post('credit_ledger'),
                    'amount'=>$item['amount'],
                    'client_id'=> $this->Client_id,
                    'txn_date'     => $this->sma->toDbDate($this->input->post('txn_date')),
                    'voucher_no'	=> $data['voucher_no'],
                    'narration'		=> $item['narration'],
                    'purpose'       => $item['purpose'],
                    'reference'     => $reference
                );

            }
            //var_dump($purchase_data,$purchase_items);die();
        }	
        if($all_good && $this->Voucher_model->addJournal($data,$entries))
        {
            $this->session->set_flashdata("message","Voucher added successfully");
            redirect('admin/vouchers/journal');
        }
        
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/vouchers'), 'page' => "Vouchers"),array('link'=>'#','page'=>"New Voucher"));
        $meta = array('page_title' => 'New Voucher', 'bc' => $bc);
        $this->page_construct('accounts/vouchers/journal', $meta, $this->data);
	}
	public function index()
	{
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Vouchers"));
        $meta = array('page_title' => 'Vouchers', 'bc' => $bc);
        $this->page_construct('accounts/vouchers/index', $meta, $this->data);
	}

	public function view()
	{
		$this->data['voucher'] = $this->Voucher_model->getVoucher($this->input->get('id'));
		$this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/vouchers'), 'page' => "Vouchers"),array('link'=>'','page'=>$this->data['voucher']->voucher_no));
        $meta = array('page_title' => 'Voucher #' . $this->data['voucher']->voucher_no, 'bc' => $bc);
        $this->page_construct('accounts/vouchers/view', $meta, $this->data);	
	}
}