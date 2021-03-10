<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class Purchase extends MY_Controller
{
	function __construct()
	{
		parent :: __construct();
		if ( ! $this->loggedIn) {
            redirect('admin/login');
		}
        $this->load->library('form_validation');
        $this->load->model('Ledger_model');
        $this->load->model('Purchase_model');
        // $this->check_permission();
	}

	public function index(){
        
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => "Purchases"));
        $meta = array('page_title' => 'Purchases', 'bc' => $bc);
        $this->page_construct('purchase/index', $meta, $this->data);
    }

    public function add()
    {

        $this->form_validation->set_rules('ledger_id', 'Supplier', 'required');
        $this->form_validation->set_rules('purchase_date','Date', 'required');
        
        $this->form_validation->set_rules('item[]','Items', 'required',array('required'=>'Please add some items into list.'));
        if($this->form_validation->run() === true)
        { 
            // var_dump($this->input->post());die();

            $purchase_data = array(
                'purchase_date'     => $this->sma->toDbDate($this->input->post('purchase_date')),
                'invoice_no'        => $this->site->getReference('purchase'),
                'reference_no'      => $this->input->post('reference_no'),
                'ledger_id'         => $this->input->post('ledger_id'),
                'total_cost'        => $this->input->post('total_taxable'),
                'total_tax'         => $this->input->post('total_tax'),
                'total'             => $this->input->post('total'),
                'shipping'          => $this->input->post('shipping'),
                'discount'          => $this->input->post('discount'),
                'grand_total'       => $this->input->post('grand_total'),
                'client_id'         => $this->Client_id,
                'created_by'        => $this->session->userdata('user_id') ,
                'created_on'        => date('Y-m-d H:i:s'), 
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );
            $purchase_items = array();
            foreach ($this->input->post('item') as $item) {
                $purchase_items[] = array(
                    'item_id' => $item['id'],
                    'item_name'=> $item['name'],
                    'quantity'=>$item['qty'],
                    'rate'=>$item['rate'],
                    'gst'=>$item['gst'],
                    'tax'=>$item['tax'],
                    'subtotal'=>$item['subtotal']
                );
            }
            //var_dump($purchase_data,$purchase_items);die();
        }
        if($this->form_validation->run() === true && $this->Purchase_model->addPurchase($purchase_data,$purchase_items))
        {
            $this->session->set_flashdata("message","Purchase added successfully");
            redirect('admin/purchases');
        }
        else
        {
            $suppliers = $this->Ledger_model->getLedgers('Sundry Creditors');
            $this->data['suppliers'] = $this->sma->arrayForSelect($suppliers,'id','ledger_name');
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/purchase'), 'page' => 'Purchases'),array('link'=>'#','page'=>"New Purchase"));
            $meta = array('page_title' => 'New Purchase', 'bc' => $bc);
            $this->page_construct('purchase/add', $meta, $this->data);
        }
    }


    public function edit()
    {
        $id = $this->input->get_post('id');

        $purchase = $this->Purchase_model->getPurchase($id);

//        var_dump($purchase);die();

        $this->form_validation->set_rules('ledger_id', 'Supplier', 'required');
        $this->form_validation->set_rules('purchase_date','Date', 'required');
        
        $this->form_validation->set_rules('item[]','Items', 'required',array('required'=>'Please add some items into list.'));
        if($this->form_validation->run() === true)
        { 
            // var_dump($this->input->post());die();

            $purchase_data = array(
                'purchase_date'     => $this->sma->toDbDate($this->input->post('purchase_date')),
                'shipping'          => $this->input->post('shipping'),
                'discount'          => $this->input->post('discount'),
                'grand_total'       => $this->input->post('grand_total'),
                'reference_no'      => $this->input->post('reference_no'),
                'ledger_id'         => $this->input->post('ledger_id'),
                'total_cost'        => $this->input->post('total_taxable'),
                'total_tax'         => $this->input->post('total_tax'),
                'total'             => $this->input->post('total'),
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );
            $purchase_items = array();
            foreach ($this->input->post('item') as $item) {
                $purchase_items[] = array(
                    'item_id' => $item['id'],
                    'item_name'=> $item['name'],
                    'quantity'=>$item['qty'],
                    'rate'=>$item['rate'],
                    'gst'=>$item['gst'],
                    'tax'=>$item['tax'],
                    'subtotal'=>$item['subtotal']
                );
            }
            //var_dump($purchase_data,$purchase_items);die();
        }
        if($this->form_validation->run() === true && $this->Purchase_model->editPurchase($id,$purchase_data,$purchase_items))
        {
            $this->session->set_flashdata("message","Purchase updated successfully");
            redirect('admin/purchases');
        }
        else
        {
            $suppliers = $this->Ledger_model->getLedgers('Sundry Creditors');
            $this->data['suppliers'] = $this->sma->arrayForSelect($suppliers,'id','ledger_name');
            $this->data['purchase'] = $purchase;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/purchase'), 'page' => 'Purchases'),array('link'=>'#','page'=>$purchase->invoice_no));
            $meta = array('page_title' => 'Purchase #' . $purchase->invoice_no, 'bc' => $bc);
            $this->page_construct('purchase/edit', $meta, $this->data);
        }
    }

    
}