<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Bill_Model extends CI_Model
{
    public function get_chek_work_order_id($id,$work_order_date)
    {
        $query = $this->db->get_where('work_order',array("work_order_no"=>$id,'work_order_date'=>$this->sma->fsd($work_order_date)));
        return $query->row();
    }
    public function Get_last_bill_id()
    {
        $query = $this->db->order_by('ref_id','desc')->get('order_ref')->row();
        if($query>0)
        {
            if($query->ref_id==1)
            {
                $bill_number = $query->bill;
                $bill = ($query->bill)+1;
                $this->db->update('order_ref',array('bill'=>$bill),array('ref_id'=>$query->ref_id));
                return $bill_number;
            }
        }
        else
        {
            if($this->db->insert('order_ref',array('date'=>date('Y-m-d'),'bill'=>1)))
            {
                $query = $this->db->order_by('ref_id','desc')->get('order_ref')->row();
                if($query->ref_id==1)
                {
                    $bill_number = $query->bill;
                    $bill = ($query->bill)+1;
                    $this->db->update('order_ref',array('bill'=>$bill),array('ref_id'=>$query->ref_id));
                    return $bill_number;
                }
            }
        }
        
    }
    public function Insert_raisebill($work_order,$bill_data,$raise_bill_file)
    {
        $work_order_id = $this->Check_Work_Order($work_order);
        if($work_order_id!='')
        {
            $custom_bill_id = $this->Get_last_bill_id();
            $bill_data['bill_number'] = $custom_bill_id;
            $bill_data['work_order_id'] = $work_order_id;
            $bill_data['work_order_no'] = $work_order['work_order_no'];
            if($this->db->insert('raise_bill',$bill_data))
            {
                $bill_id = $this->db->insert_id();
                foreach ($raise_bill_file as $key => $raise_bill_file_row) 
                {
                    $raise_bill_file_row['raise_bill_id'] = $bill_id;
                    $this->db->insert('raise_bill_file',$raise_bill_file_row);
                }
                $bill_status = array(
                    'bill_id'       => $bill_id ,
                    'status'        => "Submitted" ,
                    'create_date'   => date("Y-m-d H:i:s"),
                    'create_user'   => $this->session->userdata('user_id'),     
                );
                $this->db->insert('raise_bill_status',$bill_status);
                return $bill_id;
            }
            return true;
        }
    }

    public function Check_Work_Order($work_order)
    {
        $query = $this->db->get_where('work_order',array('work_order_no'=>$work_order['work_order_no'],'work_order_date'=>$work_order['work_order_date']));
        if($query->num_rows()>0)
        {
            $row = $query->row();
             return $work_order_id = $row->wo_id;
        }
        else
        {
            $work_order['create_date'] = date('Y-m-d H:i:s');
            $this->db->insert('work_order',$work_order);
            $work_order_id = $this->db->insert_id();
            $this->Insert_work_roder_file($work_order_id,$work_order['work_order_no']);
            return $work_order_id;
        }
    }
    public function Insert_work_roder_file($work_order_id,$work_order_no)
    {
        $number_of_work_order_files_uploaded = count($_FILES['work_order_files']['name']);
        if($number_of_work_order_files_uploaded > 0)
        {
            for($i = 0; $i < $number_of_work_order_files_uploaded; $i++){
                $_FILES['file']['name']     = $_FILES['work_order_files']['name'][$i];
                $_FILES['file']['type']     = $_FILES['work_order_files']['type'][$i];
                $_FILES['file']['tmp_name'] = $_FILES['work_order_files']['tmp_name'][$i];
                $_FILES['file']['error']    = $_FILES['work_order_files']['error'][$i];
                $_FILES['file']['size']     = $_FILES['work_order_files']['size'][$i];
                
                // Load and initialize upload library
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                
                // Upload file to server
                if($this->upload->do_upload('file')){
                    // Uploaded file data
                    $fileData = $this->upload->data();
                    $work_order_file[$i]['work_order_file'] = $fileData['file_name'];
                    $work_order_file[$i]['create_date'] = date("Y-m-d H:i:s");
                }
            }
        }
        foreach ($work_order_file as $key => $work_order_file_row) 
        {
            $work_order_file_row['work_order_id'] = $work_order_id;
            $work_order_file_row['work_order_no'] = $work_order_no;
            $this->db->insert('work_order_file',$work_order_file_row);
        }
        return true;
    }
    public function Select_bill_status($id)
    {
        $query = $this->db->order_by('rbs_id','DESC')->get_where('raise_bill_status',array('bill_id'=>$id));
        return $query->row();
    }
    public function Insert_bill_status($bill_status,$id)
    {
        $query_check_status = $this->db->get_where('raise_bill',array('rb_id'=>$id,'bill_status'=>"Approved"))->row();
        if(empty($query_check_status))
        {
            if($this->db->insert('raise_bill_status',$bill_status))
            {
                $this->db->update('raise_bill',array('bill_status'=>$bill_status['status']),array('rb_id'=>$id));
                return true;
            }
        }
    }
    public function select_raise_bill_id($id)
    {
        // // Start Raise Bill Details and Work Order Details //
        // $this->db->select('rb_id,supplier_name,party_name,party_auto_id,contact_no,email_id,address,pan_no,pan_image,gstin,gstin_image,tl_no,tl_image,supplier_bill_no,supplier_bill_date,bill_received_no,bill_received_date,wo_id as work_order_id,work_order.work_order_no as work_order_no,work_order_date,tax_condition,g_o_no,m_b_no,ward_number,work_order_amount,amount_type,extra_amount_condition,extra_amount,work_order.pay_amount as work_order_pay_amount,tender_number,tender_date,work_completion_date,add_sd,sd_percentage,sd_amount,min_locking_month,frequency_instalment,dynamic_bill,add_pwd_bill,bill_amount,tax_amount,gross_amount,raise_bill.pay_amount as pay_amount,particulars,remarks,sd_pay_status')
        // ->from('raise_bill')
        // ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        // ->join('party','raise_bill.supplier_name=party.party_id')
        // ->where('rb_id',$id);
        // $query = $this->db->get()->row();
        // // End Raise Bill Details and Work Order Details //
        // // Start Raise Bill File Details //
        // $query->raise_bill_file = $this->db->get_where('raise_bill_file',array('raise_bill_id'=>$id))->result();
        // // End Raise Bill File Details //
        // // Start Work Order File Details //
        // $this->db->select('wrf_id,work_order_file')
        // ->from('raise_bill')
        // ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        // ->join('work_order_file','work_order.wo_id=work_order_file.work_order_id AND work_order.work_order_no=work_order_file.work_order_no AND raise_bill.work_order_id=work_order_file.work_order_id AND raise_bill.work_order_no=work_order_file.work_order_no','rigth')
        // ->where('rb_id',$id);
        // $query->work_order_file = $this->db->get()->result();
        // // End Work Order File Details //
        // return $query;
        // $this->db->select('rb_id,supplier_name,party_name,party_auto_id,contact_no,email_id,address,pan_no,pan_image,gstin,gstin_image,tl_no,tl_image,supplier_bill_no,supplier_bill_date,bill_received_no,bill_received_date,raise_bill_file,wo_id as work_order_id,work_order.work_order_no as work_order_no,work_order_date,tax_condition,work_order_amount,amount_type,extra_amount_condition,extra_amount,work_order.pay_amount as work_order_pay_amount,tender_number,tender_date,work_completion_date,add_sd,sd_percentage,sd_amount,min_locking_month,frequency_instalment,dynamic_bill,add_pwd_bill,work_order_file,bill_amount,tax_amount,gross_amount,raise_bill.pay_amount as pay_amount,particulars,remarks,sd_pay_status')
        // ->from('raise_bill')
        // ->join('raise_bill_file','raise_bill.rb_id=raise_bill_file.raise_bill_id','left')
        // ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        // ->join('work_order_file','work_order.wo_id=work_order_file.work_order_id AND work_order.work_order_no=work_order_file.work_order_no AND raise_bill.work_order_id=work_order_file.work_order_id AND raise_bill.work_order_no=work_order_file.work_order_no','left')
        // ->join('party','raise_bill.supplier_name=party.party_id')
        // ->where('rb_id',$id);
        // $query = $this->db->get()->row();
        // $query->bill_status = $this->db->get_where('raise_bill_status',array('bill_id'=>$id))->result();
        // $query->payment_history = $this->db->get_where('verify_pay_bill',array('raise_bill'=>$id))->result();

        $this->db->select('rb_id,supplier_name,party_name,party_auto_id,contact_no,email_id,address,pan_no,pan_image,gstin,gstin_image,tl_no,tl_image,supplier_bill_no,supplier_bill_date,bill_received_no,bill_received_date,wo_id as work_order_id,work_order.work_order_no as work_order_no,work_order_date,tax_condition,g_o_no,m_b_no,ward_number,work_order_amount,amount_type,extra_amount_condition,extra_amount,work_order.pay_amount as work_order_pay_amount,tender_number,tender_date,work_completion_date,add_sd,sd_percentage,sd_amount,min_locking_month,frequency_instalment,dynamic_bill,add_pwd_bill,bill_amount,tax_amount,gross_amount,raise_bill.pay_amount as pay_amount,particulars,remarks,sd_pay_status')
        ->from('raise_bill')
        ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        ->join('party','raise_bill.supplier_name=party.party_id')
        ->where('rb_id',$id);
        $query = $this->db->get()->row();
        $query->raise_bill_file = $this->db->get_where('raise_bill_file',array('raise_bill_id'=>$id))->result();
        $this->db->select('wrf_id,work_order_file')
        ->from('raise_bill')
        ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        ->join('work_order_file','work_order.wo_id=work_order_file.work_order_id AND work_order.work_order_no=work_order_file.work_order_no AND raise_bill.work_order_id=work_order_file.work_order_id AND raise_bill.work_order_no=work_order_file.work_order_no','rigth')
        ->where('rb_id',$id);
        $query->work_order_file = $this->db->get()->result();
        $query->bill_status = $this->db->get_where('raise_bill_status',array('bill_id'=>$id))->result();
        $query_payment = $this->db->get_where('verify_pay_bill',array('raise_bill'=>$id))->result();
        $payment = array();
        // $scheme = array();
        foreach ($query_payment as $query_payment_key => $query_payment_value) 
        {
            $this->db->select('vbd_id,raise_bill,verify_bill,deduction_name,deduction_percentage,verify_bill_deduction.deduction_amount as deduction_amount,deduct_amount,create_date')
            ->from('verify_bill_deduction')
            ->join('deduction','verify_bill_deduction.deduction_id=deduction.deduction_id','left')
            ->where('verify_bill',$query_payment_value->vb_id)
            ->where('raise_bill',$query_payment_value->raise_bill);
            $query_payment_value->deduction = $this->db->get()->result();
            $this->db->select('verify_pay_scheme.scheme_id as scheme_id,scheme_name,utilization_approach,scheme_pay_amount')
            ->from('verify_pay_scheme')
            ->join('scheme_master','verify_pay_scheme.scheme_id=scheme_master.scheme_id',left)
            ->where('verify_bill',$query_payment_value->vb_id)
            ->where('raise_bill',$query_payment_value->raise_bill)
            ->where('scheme_pay_amount!=','')
            ->group_by('verify_pay_scheme.scheme_id');
            $pay_scheme = $this->db->get()->result();
            foreach($pay_scheme as $pay_scheme_key => $pay_scheme_value)
            {
                $this->db->select('vps_id,raise_bill,verify_bill,allot_order,allot_order_date,allotment_amount,purpose,scheme_pay_amount')
                ->from('verify_pay_scheme')
                ->join('allotment','verify_pay_scheme.allotment_id=allotment.id','left')
                ->join('allotment_scheme','verify_pay_scheme.allotment_scheme_id=allotment_scheme.ac_id','left')
                ->where('verify_bill',$query_payment_value->vb_id)
                ->where("raise_bill",$query_payment_value->raise_bill)
                ->where('scheme_pay_amount!=','');
                $pay_scheme_value->allotment = $this->db->get()->result();
            }
            $query_payment_value->scheme = $pay_scheme;
            $payment[]=$query_payment_value;
        }
        $query->related_bill=$this->db->get_where('raise_bill',array('work_order_id'=>$query->work_order_id,'work_order_no'=>$query->work_order_no,'rb_id!='=>$id))->result();
        $query->payment_details = $payment;
        // print_r("<pre>");
        // print_r($query);
        // die();
        return $query;
    }
    public function Insert_verify_bill($pay_data,$id,$sd_deduction_amount)
    {
        $sel_work_order_no = $this->db->get_where('raise_bill',array('rb_id'=>$id))->row();
        $work_order_id = $sel_work_order_no->work_order_id;
        $work_order_no = $sel_work_order_no->work_order_no;
        $supplier_name = $sel_work_order_no->supplier_name;
        $total_pay_amount = $sel_work_order_no->pay_amount + $pay_data['pay_amount'];
        if($this->Update_bill($id,$pay_data['pay_amount'],$sd_deduction_amount))
        {
            if($this->db->insert('verify_pay_bill',$pay_data))
            {
                $pay_id = $this->db->insert_id();
                if($this->Insert_deduction($id,$pay_id))
                {
                    if($this->Insert_pay_scheme($id,$pay_id,$work_order_id,$work_order_no,$supplier_name))
                    {
                        $status = array(
                            'bill_id'       => $id ,
                            'status'        => "Approved" ,
                            'create_date'   => date("Y-m-d H:i:s"),
                            'create_user'   => $this->session->userdata('user_id'),
                        );
                        $this->Insert_bill_status($status,$id);
                        if($total_pay_amount==$sel_work_order_no->gross_amount)
                        {
                            $payment_status = "Fully Paid";
                        }
                        else
                        {
                            $payment_status = "partly Paid";
                        }
                        $this->db->update('raise_bill',array('pay_status'=>$payment_status),array('rb_id'=>$id));
                        return true;
                    }
                    return true;
                }
                return true;
            }
            return true;
        }
    }
    public function Update_bill($id,$amount,$sd_deduction_amount)
    {
        $query_row = $this->db->get_where('raise_bill',array('rb_id'=>$id))->row();
        if($query_row>0)
        {
            $pay_amount = $amount+$query_row->pay_amount;
            if($this->Update_work_order($amount,$query_row->work_order_id,$query_row->work_order_no,$sd_deduction_amount))
            {
                $this->db->update('raise_bill',array('pay_amount'=>$pay_amount),array('rb_id'=>$id));
                return true;
            }
        }
    }
    public function Update_work_order($amount,$work_order_id,$work_order_no,$sd_deduction_amount)
    {
        $query_work_order_row = $this->db->get_where('work_order',array('wo_id'=>$work_order_id,'work_order_no'=>$work_order_no))->row();
        if($query_work_order_row>0)
        {
            $new_pay_amount = $query_work_order_row->pay_amount+$amount;
            if($query_work_order_row->sd_pay_status=="No")
            {
                if($sd_deduction_amount!='')
                {
                    $sd_pay_status = $query_work_order_row->sd_amount==$sd_deduction_amount?"Yes":"No";
                }
                else
                {
                    $sd_pay_status = "No";
                }
            }
            else
            {
                $sd_pay_status = $query_work_order_row->sd_pay_status;
            }
            $this->db->update('work_order',array('pay_amount'=>$new_pay_amount,'sd_pay_status'=>$sd_pay_status),array('wo_id'=>$work_order_id,'work_order_no'=>$work_order_no));
            return true;
        }
    }
    public function Insert_deduction($id,$pay_id)
    {
        foreach ($this->input->post('deduction_name') as $key => $value) {
            $data[] = array(
                'raise_bill' => $id , 
                'verify_bill' => $pay_id , 
                'deduction_id' => $this->input->post('deduction_name')[$key] , 
                'deduction_percentage' => $this->input->post('deduction_percentage')[$key] , 
                'deduction_amount' => $this->input->post('deduction_amount')[$key] , 
                'deduct_amount' => $this->input->post('deduct_amount')[$key] ,
                'create_date' => date('Y-m-d H:i:s') , 
            );
        }
        $this->db->insert_batch('verify_bill_deduction',$data);
        return true;
    }
    public function Insert_pay_scheme($id,$pay_id,$work_order_id,$work_order_no,$supplier_id)
    {

    	foreach ($this->input->post('name_id') as $key1 => $index_value) 
    	{
    		foreach ($this->input->post('scheme_pay_amount_'.$index_value) as $key => $value) 
    		{
    			$data = array(
    				'raise_bill' => $id,
    				'verify_bill' => $pay_id,
    				'allotment_scheme_id' => $this->input->post('allotment_scheme_id_'.$index_value)[$key], 
    				'allotment_id' => $this->input->post('allotment_id_'.$index_value)[$key] , 
    				'scheme_id'	=> $this->input->post('scheme_'.$index_value)[0],
    				'scheme_pay_amount' => $this->input->post('scheme_pay_amount_'.$index_value)[$key],
                    'create_date'   => date("Y-m-d H:i:s"),
                    'work_order_id' => $work_order_id,
                    'work_order_no' => $work_order_no,
                    'supplier_id'   => $supplier_id,
    			);
    			if($this->db->insert('verify_pay_scheme',$data))
    			{
    				$ac_id = $this->input->post('allotment_scheme_id_'.$index_value)[$key];
	    			$at_id = $this->input->post('allotment_id_'.$index_value)[$key];
	    			$scheme_name = $this->input->post('scheme_'.$index_value)[0];
	    			$pay_amount = $this->input->post('scheme_pay_amount_'.$index_value)[$key];
	    			$this->Update_allotment_scheme_amount($ac_id,$at_id,$scheme_name,$pay_amount);
    			}
    		}
    	}
    	return true;
    }
    public function Update_allotment_scheme_amount($ac_id,$at_id,$scheme_name,$pay_amount)
    {
    	$query = $this->db->get_where('allotment_scheme',array('ac_id'=>$ac_id,'at_id'=>$at_id,'scheme_name'=>$scheme_name))->row();
    	if($query>0)
    	{
    		$use_amount = $query->use_amount+$pay_amount;
    		$q1 = $this->db->update('allotment_scheme',array('use_amount'=>$use_amount),array('ac_id'=>$ac_id,'at_id'=>$at_id,'scheme_name'=>$scheme_name));
    		return true;
    	}
    }
    public function Select_bill_pay_id($id)
    {
        $query = $this->db->get_where('verify_pay_bill',array('raise_bill'=>$id))->result();
        return $query;
    }
    public function Select_raise_bill_status($id)
    {
        $this->db->select('rbs_id,concat(first_name," ",last_name) as user_name,status,comment,create_date')
        ->from('raise_bill_status')
        ->join('users','raise_bill_status.create_user=users.id')
        ->where('bill_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function Select_payment($id)
    {
        $this->db->select('vb_id,bill_number,supplier_bill_no,party_name,scheme_name,account_no,mcs_verify_pay_bill.current_pay_amount AS pay_amount,mcs_verify_pay_bill.status as status')
        ->from('verify_pay_bill')
        ->join('raise_bill','verify_pay_bill.raise_bill = raise_bill.rb_id')
        ->join('party','raise_bill.supplier_name = party.party_id')
        ->join('verify_pay_scheme','verify_pay_scheme.verify_bill = verify_pay_bill.vb_id AND verify_pay_scheme.raise_bill = verify_pay_bill.raise_bill')
        ->join('scheme_master','verify_pay_scheme.scheme_id = scheme_master.scheme_id')
        ->join('bank_detail','scheme_master.bank_account_id = bank_detail.bkd_id')
        ->where('verify_pay_bill.raise_bill',$id)
        ->group_by('verify_pay_bill.vb_id');
        $query = $this->db->get()->result();
        return $query;
    }
    public function Select_Cheque($id)
    {
        $this->db->select('GROUP_CONCAT(vps_id SEPARATOR ",") AS verify_scheme_id,verify_pay_bill.raise_bill as raise_bill,verify_bill,GROUP_CONCAT(allotment_scheme_id SEPARATOR ",") AS allotment_scheme_id,GROUP_CONCAT(allotment_id SEPARATOR ",") AS allotment_id,bill_number,supplier_bill_no,party_name,GROUP_CONCAT(DISTINCT mcs_scheme_master.scheme_name SEPARATOR ",") AS scheme_name,account_no,current_pay_amount AS pay_amount,supplier_name as supplier_id')
        ->from('verify_pay_bill')
        ->join('verify_pay_scheme','verify_pay_bill.vb_id=verify_pay_scheme.verify_bill','left')
        ->join('raise_bill','verify_pay_bill.raise_bill=raise_bill.rb_id','left')
        ->join('party','raise_bill.supplier_name=party.party_id','left')
        ->join('scheme_master','verify_pay_scheme.scheme_id=scheme_master.scheme_id','left')
        ->join('bank_detail','scheme_master.bank_account_id = bank_detail.bkd_id','left')
        ->where('vb_id',$id);
        $query = $this->db->get();
        return $query->result();
    }
    public function Generate_Cheque_Details($data,$id)
    {
        if($this->db->insert_batch('cheque_generate',$data))
        {
            $this->db->update('verify_pay_bill',array('status'=>"Generated"),array("vb_id"=>$id));
            return true;
        }
    }
    public function select_multiple_cheque($id)
    {
        $this->db->select()
        ->from('cheque_generate')
        ->where_in('cg_id',$id);
        $query = $this->db->get();
        return $query->result();
    }
    public function Delivered_Cheque($data,$id)
    {
        foreach ($id as $key => $value) 
        {
            $data['cheque_id'] = $value;
            if($this->db->insert('delivered_cheque',$data))
            {
                $this->db->update('cheque_generate',array('status'=>"Delivered"),array('cg_id'=>$value));
            }
        };
        return true;
        
    }
    public function Bill_update_permission($id)
    {
        $query = $this->db->get_where('raise_bill',array('rb_id'=>$id))->row();
        if($query->gross_amount>$query->pay_amount)
        {
            return "Yes";
        }
        else
        {
            return "No";
        }
    }
    public function select_previous_bill_by_supplier_id($id)
    {
        $this->db->select('bill_number,supplier_bill_no,create_date,gross_amount,pay_amount,(gross_amount-pay_amount) as due_amount,bill_status,work_order_no')
        ->from('raise_bill')
        ->where('supplier_name',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function select_sd_detail($id)
    {
        $this->db->select('sd_percentage,sd_amount,(sd_amount - sd_pay_amount) as due_sd_amount,party_name,party_auto_id,contact_no,email_id,address,pan_no,pan_image,gstin,gstin_image,tl_no,tl_image,work_order.work_order_no as work_order_no,work_order_date,work_order_amount,amount_type,extra_amount,pay_amount,tender_number,tender_date,work_completion_date,min_locking_month,frequency_instalment,work_order_file')
        ->from('work_order')
        ->join('party','work_order.supplier_id=party.party_id')
        ->join('work_order_file','work_order.wo_id=work_order_file.work_order_id','left')
        ->where('wo_id',$id);
        $query = $this->db->get()->row();
        return $query;
    }
    public function Pay_Sd($data,$id)
    {
        if($this->db->insert('sd_cheque_generate',$data))
        {
            $query = $this->db->get_where('work_order',array('wo_id'=>$id))->row();
            if($query>0)
            {
                $pay_sd_amount = $data['amount'] + $query->sd_pay_amount;
                $this->db->update('work_order',array('sd_pay_amount'=>$pay_sd_amount),array('wo_id'=>$id));
                return true;
            }
        }
    }
    public function select_sd_pay($id)
    {
        $this->db->select('sdcg_id,work_order_id,amount,bank.bank_name as bank_name,bank_branch.branch_name as branch_name,bank_detail.account_no as account_no,cheque_no,status,create_date,iteration')
        ->from('sd_cheque_generate')
        ->join('bank','sd_cheque_generate.bank_name=bank.bk_id')
        ->join('bank_branch','sd_cheque_generate.branch_name=bank_branch.bb_id')
        ->join('bank_detail','sd_cheque_generate.account_no=bank_detail.bkd_id')
        ->where('work_order_id',$id)
        ->order_by('sdcg_id','asc');
        $query = $this->db->get()->result();
        return $query;
    }
    public function Select_SD_cheque_id($id)
    {
        $this->db->select('party_name,amount')
        ->from('sd_cheque_generate')
        ->join('work_order','sd_cheque_generate.work_order_id=work_order.wo_id')
        ->join('party','work_order.supplier_id=party.party_id')
        ->where('sdcg_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function check_vendor_detail($id)
    {
        $result ='';
        $id = explode(",", $id);
        $supplier_id = '';
        $bank_account = '';
        $this->db->select('vps_id,raise_bill,verify_bill,allotment_scheme_id,allotment_id,verify_pay_scheme.scheme_id as scheme_id,scheme_pay_amount,create_date,work_order_id,work_order_no,supplier_id,bank_account_id')
        ->from('verify_pay_scheme')
        ->join('scheme_master', 'verify_pay_scheme.scheme_id=scheme_master.scheme_id', 'left')
        ->where_in('raise_bill',$id);
        $query = $this->db->get()->result();
        foreach ($query as $key => $value) 
        {
            if($key==0)
            {
                $supplier_id = $value->supplier_id;
                $bank_account = $value->bank_account_id;
            }
            if($supplier_id == $value->supplier_id && $bank_account == $value->bank_account_id)
            {
                $result = 'true';
            }
            else
            {
                $result = 'false';
            }
        }
        return $result;
    }
    public function select_single_cheque($id)
    {
        $ide = $id;
        $id = explode(",", $ide);
        $this->db->select('GROUP_CONCAT(vps_id SEPARATOR ",") AS verify_scheme_id,GROUP_CONCAT(DISTINCT(mcs_verify_pay_bill.raise_bill) SEPARATOR ",") as raise_bill,GROUP_CONCAT(DISTINCT(mcs_verify_pay_scheme.verify_bill)  SEPARATOR ",") as verify_bill,GROUP_CONCAT(DISTINCT(allotment_scheme_id) SEPARATOR ",") AS allotment_scheme_id,GROUP_CONCAT(DISTINCT(allotment_id) SEPARATOR ",") AS allotment_id,GROUP_CONCAT(DISTINCT(bill_number) SEPARATOR ",") as bill_number,GROUP_CONCAT(DISTINCT(supplier_bill_no) SEPARATOR ",") AS supplier_bill_no,party_name,GROUP_CONCAT(DISTINCT mcs_scheme_master.scheme_name SEPARATOR ",") AS scheme_name,account_no,(select sum(current_pay_amount) from mcs_verify_pay_bill WHERE raise_bill IN('.$ide.') ) as pay_amount,supplier_name as supplier_id')
        ->from('verify_pay_bill')
        ->join('verify_pay_scheme','verify_pay_bill.vb_id=verify_pay_scheme.verify_bill','left')
        ->join('raise_bill','verify_pay_bill.raise_bill=raise_bill.rb_id','left')
        ->join('party','raise_bill.supplier_name=party.party_id','left')
        ->join('scheme_master','verify_pay_scheme.scheme_id=scheme_master.scheme_id','left')
        ->join('bank_detail','scheme_master.bank_account_id = bank_detail.bkd_id','left')
        ->where_in('verify_pay_bill.raise_bill',$id);
        $query = $this->db->get();
        return $query->result();
    }
    public function Generate_single_Cheque_Details($data)
    {
        $id = explode(",", $data['verify_bill']);
        if($this->db->insert('cheque_generate',$data))
        {
            $this->db->where_in("vb_id",$id);
            $this->db->update('verify_pay_bill',array('status'=>"Generated"));
            return true;
        }
    }
    public function select_update_raise_bill_id($id)
    {
        // Start Raise Bill Details and Work Order Details //
        $this->db->select('rb_id,supplier_name,party_name,party_auto_id,contact_no,email_id,address,pan_no,pan_image,gstin,gstin_image,tl_no,tl_image,supplier_bill_no,supplier_bill_date,bill_received_no,bill_received_date,wo_id as work_order_id,work_order.work_order_no as work_order_no,work_order_date,tax_condition,g_o_no,m_b_no,ward_number,work_order_amount,amount_type,extra_amount_condition,extra_amount,work_order.pay_amount as work_order_pay_amount,tender_number,tender_date,work_completion_date,add_sd,sd_percentage,sd_amount,min_locking_month,frequency_instalment,dynamic_bill,add_pwd_bill,bill_amount,tax_amount,gross_amount,raise_bill.pay_amount as pay_amount,particulars,remarks,sd_pay_status')
        ->from('raise_bill')
        ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        ->join('party','raise_bill.supplier_name=party.party_id')
        ->where('rb_id',$id);
        $query = $this->db->get()->row();
        // End Raise Bill Details and Work Order Details //

        // Start Raise Bill File Details //
        $query->raise_bill_file = $this->db->get_where('raise_bill_file',array('raise_bill_id'=>$id))->result();
        // End Raise Bill File Details //

        // Start Work Order File Details //
        $this->db->select('wrf_id,work_order_file')
        ->from('raise_bill')
        ->join('work_order','raise_bill.work_order_id=work_order.wo_id AND raise_bill.work_order_no=work_order.work_order_no','left')
        ->join('work_order_file','work_order.wo_id=work_order_file.work_order_id AND work_order.work_order_no=work_order_file.work_order_no AND raise_bill.work_order_id=work_order_file.work_order_id AND raise_bill.work_order_no=work_order_file.work_order_no','rigth')
        ->where('rb_id',$id);
        $query->work_order_file = $this->db->get()->result();
        // End Work Order File Details //
        return $query;
    }
    public function Edit_raise_bill($id,$bill_data,$uploaded_raise_bill_files,$raise_bill_file,$work_order,$work_order_id,$uploaded_Work_order_files)
    {
        if($this->db->update('raise_bill',$bill_data,array('rb_id'=>$id)))
        {
            if(!empty($raise_bill_file))
            {
                $fetch_uploaded_raise_bill_file = $this->db->get_where('raise_bill_file',array('raise_bill_id'=>$id))->result();
                foreach($fetch_uploaded_raise_bill_file as $key => $value)
                {
                    $flag=FALSE;
                    foreach($uploaded_raise_bill_files as $k => $v)
                    {
                        if($value->rbf_id==$v)
                        {
                           $flag=TRUE;
                        }
                    }
                    if($flag!=TRUE && $flag == FALSE)
                    {
                        unlink('./assets/uploads/raise_bill/'.$value->raise_bill_file);
                        $this->db->delete('raise_bill_file',array('rbf_id'=>$value->rbf_id));
                    }
                }
                foreach ($raise_bill_file as $key => $raise_bill_file_row) 
                {
                    print_r($raise_bill_file_row);
                    $raise_bill_file_row['raise_bill_id'] = $id;
                    $this->db->insert('raise_bill_file',$raise_bill_file_row);
                }
            }
            else 
            {
                $fetch_uploaded_raise_bill_file = $this->db->get_where('raise_bill_file',array('raise_bill_id'=>$id))->result();
                foreach($fetch_uploaded_raise_bill_file as $key => $value)
                {
                    $flag=FALSE;
                    foreach($uploaded_raise_bill_files as $k => $v)
                    {
                        if($value->rbf_id==$v)
                        {
                           $flag=TRUE;
                        }
                    }
                    if($flag!=TRUE && $flag == FALSE)
                    {
                        unlink('./assets/uploads/raise_bill/'.$value->raise_bill_file);
                        $this->db->delete('raise_bill_file',array('rbf_id'=>$value->rbf_id));
                    }
                }
            }
            $this->Edit_work_order($work_order,$work_order_id,$uploaded_Work_order_files);
            return $id;
        }
    }
    public function Edit_work_order($work_order,$work_order_id,$uploaded_Work_order_files)
    {
        if($this->db->update("work_order",$work_order,array('wo_id'=> $work_order_id)))
        {
            $this->Edit_work_order_file($work_order_id,$work_order['work_order_no'],$uploaded_Work_order_files);
            return true;
        }
    }
    public function Edit_work_order_file($work_order_id,$work_order_no,$uploaded_Work_order_files)
    {
        $number_of_work_order_files_uploaded = count($_FILES['work_order_files']['name']);
        for($i = 0; $i < $number_of_work_order_files_uploaded; $i++){
            $_FILES['file']['name']     = $_FILES['work_order_files']['name'][$i];
            $_FILES['file']['type']     = $_FILES['work_order_files']['type'][$i];
            $_FILES['file']['tmp_name'] = $_FILES['work_order_files']['tmp_name'][$i];
            $_FILES['file']['error']    = $_FILES['work_order_files']['error'][$i];
            $_FILES['file']['size']     = $_FILES['work_order_files']['size'][$i];
            if($_FILES['file']['name']!='')
            {
                // Load and initialize upload library
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->load->library('upload', $config);
                $this->upload->initialize($config);
                
                // Upload file to server
                if($this->upload->do_upload('file')){
                    // Uploaded file data
                    $fileData = $this->upload->data();
                    $work_order_file[$i]['work_order_file'] = $fileData['file_name'];
                    $work_order_file[$i]['create_date'] = date("Y-m-d H:i:s");
                }
            }
        }
        if(!empty($work_order_file))
        {
            $fetch_uploaded_work_order_file = $this->db->get_where('work_order_file',array('work_order_id'=>$work_order_id))->result();
            foreach($fetch_uploaded_work_order_file as $key => $value)
            {
                $flag=FALSE;
                foreach($uploaded_Work_order_files as $k => $v)
                {
                    if($value->wrf_id==$v)
                    {
                        $flag=TRUE;
                    }
                }
                if($flag!=TRUE && $flag == FALSE)
                {
                    unlink('./assets/uploads/raise_bill/'.$value->work_order_file);
                    $this->db->delete('work_order_file',array('wrf_id'=>$value->wrf_id));
                }
            }
            foreach ($work_order_file as $key => $work_order_file_row) 
            {
                $work_order_file_row['work_order_id'] = $work_order_id;
                $work_order_file_row['work_order_no'] = $work_order_no;
                $this->db->insert('work_order_file',$work_order_file_row);
            }
        }
        else 
        {
            $fetch_uploaded_work_order_file = $this->db->get_where('work_order_file',array('work_order_id'=>$work_order_id))->result();
            foreach($fetch_uploaded_work_order_file as $key => $value)
            {
                $flag=FALSE;
                foreach($uploaded_Work_order_files as $k => $v)
                {
                    if($value->wrf_id==$v)
                    {
                        $flag=TRUE;
                    }
                }
                if($flag!=TRUE && $flag == FALSE)
                {
                    unlink('./assets/uploads/raise_bill/'.$value->work_order_file);
                    $this->db->delete('work_order_file',array('wrf_id'=>$value->wrf_id));
                }
            }
        }
        return true;
    }
}
