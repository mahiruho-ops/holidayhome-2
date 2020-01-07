<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Allotment_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function Insert_allotment($data)
    {
    	// print_r("<pre>");
        // print_r($_POST);
    	// print_r($data);
    	// die();
    	if($this->db->insert('allotment',$data))
        {
            $id = $this->db->insert_id();
            $primary_scheme = $this->input->post('radio_primary')[0];
            // print_r();
            if($this->input->post('scheme_type')=='other')
            {
                foreach ($this->input->post('scheme') as $key => $value) 
                {
                    // $purpose=$this->input->post('other_purpose')[$key]==''?
                    $dt[] = array(
                        'at_id'                  => $id , 
                        'scheme_name'            => $this->input->post('scheme')[$key] , 
                        'scheme_no'              => $this->input->post('other_scheme_no')[$key] , 
                        'primary_scheme'         => ($key==$primary_scheme?"Yes":"No") , 
                        'allotment_amount'       => $this->input->post('other_scheme_amount')[$key] ,
                        'purpose'                => $this->input->post('other_purpose')[$key] ,
                        'utilization_duration'   => $this->input->post('other_utilization_duration')[$key] ,
                        // 'sanction_id'            => $this->input->post('scheme_amount')[$key] ,
                        // 'sanction_date'          => $this->input->post('scheme_amount')[$key] ,
                        // 'sanction_amount'        => $this->input->post('scheme_amount')[$key] ,
                        'financial_year'         => $this->input->post('other_financial_year')[$key] ,
                        'uc_generate'            => 'no',
                        'transfer_status'        => 'no',
                    );
                }
            }
            else
            {
                $scheme_name=($this->input->post('scheme_type')=='MPRS'?'1':($this->input->post('scheme_type')=='MPLAD'?'2':'3'));
                foreach ($this->input->post('purpose') as $key => $value) 
                {
                    $dt[] = array(
                        'at_id'                  => $id , 
                        'scheme_name'            => $scheme_name , 
                        'scheme_no'              => $this->input->post('scheme_no')[$key] , 
                        'allotment_amount'       => $this->input->post('scheme_amount')[$key] ,
                        'purpose'                => $this->input->post('purpose')[$key] ,
                        'utilization_duration'   => $this->input->post('utilization_duration')[$key] ,
                        'sanction_id'            => $this->input->post('sanction_id')[$key] ,
                        'sanction_date'          => $this->sma->fsd($this->input->post('sanction_date')[$key]) ,
                        'sanction_amount'        => $this->input->post('sanction_amount')[$key] ,
                        'financial_year'         => $this->input->post('financial_year')[$key] ,
                        'uc_generate'            => 'no',
                        'transfer_status'        => 'no',
                    );
                }
            }
            $this->db->insert_batch('allotment_scheme',$dt);
            return true;
        }
    	return true;
    }
    public function get_scheme_allotment_detail($id)
    {
        $scheme = $this->db->get_where('scheme_master',array('scheme_id'=>$id))->row();
        // print_r("<pre>");
        // print_r($scheme->utilization_approach);
        $condition = $scheme->utilization_approach=='lifo' || $scheme->utilization_approach=='LIFO'?"DESC":"ASC";
        // print_r($condition);
        $this->db->select('ac_id as allotment_scheme_id,allotment.id as allotemt_id,allotment_scheme.scheme_name as scheme_id,utilization_approach,allot_order,allot_order_date,allotment_amount,use_amount,purpose')
        ->from('allotment_scheme')
        ->join('allotment','allotment_scheme.at_id=allotment.id')
        ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id')
        ->where('allotment_scheme.scheme_name',$id);
        // $condition = '()';
        $this->db->order_by('ac_id',$condition);
        $query = $this->db->get();

        // print_r($this->db->last_query());
        // die($query);
        // print_r($query);
        // die($query);
        return $query->result();
    }
    public function get_alloted_scheme($id)
    {
        $this->db->select('*')
        ->from('allotment_scheme')
        ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$id)
        ->where('uc_generate !=','yes');
        $q=$this->db->get();
        return $q->result();
    }
    public function get_alloted_scheme_info($id)
    {
        $this->db->select('*')
        ->from('allotment_scheme')
        ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$id);
        // ->where('uc_generate','no');
        $q=$this->db->get();
        $final=array();
        
        foreach ($q->result() as $key => $value) 
        {
            if($value->transfer_parent_id!='')
            {
            $this->db->select('*')
            ->from('allotment_scheme')
            ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
            ->join('allotment','allotment.id=allotment_scheme.at_id','left')
            ->where('ac_id',$value->transfer_parent_id);
            $q=$this->db->get();
            $value->transfer_scheme_dtl=$q->result();
            array_push($final,$value);
            }
            // return $final;
            else
            {
                array_push($final,$value);
            }   
        }
        // else
        // {
            // return $q->result();
        // }
        return $final;
        // echo "<pre>";
        // print_r($final);
        // die();
    }
    public function get_alloted_scheme_for_uc($id)
    {
        $this->db->select('*')
        ->from('allotment_scheme')
        ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$id)
        ->where('uc_generate','partly');
        $q=$this->db->get();
        return $q->result();
    }
    public function get_allotment_info($id)
    {
        $this->db->select('*')
        ->from('allotment')
        ->where('id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function generate_uc($allotment_id)
    {
        // $this->db->insert('uc_details',$data);
        // $uc_id=$this->db->insert_id();
        foreach ($this->input->post('alot_scheme_id') as $key => $value) 
        {
            $scheme_id=$this->input->post('alot_scheme_id')[$key];
            if($this->input->post('generate_uc')[$key]=='yes')
            {
                $this->db->update('allotment_scheme',array('uc_generate'=>'partly'),array('ac_id'=>$scheme_id));
            }
            else
            {
                $this->db->update('allotment_scheme',array('uc_generate'=>'no'),array('ac_id'=>$scheme_id,'uc_generate'=>'partly'));
            }
        }
        // $this->db->select('*')
        // ->from('allotment_scheme')
        // // ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        // ->where('at_id',$allotment_id)
        // ->where('uc_generate !=','yes');
        // $q=$this->db->get();
        // // echo $q->num_rows();
        // // die();
        // if($q->num_rows()>0)
        // {
        //     $this->db->update('allotment',array('uc_status' => 'Partly Generated'),array('id'=>$allotment_id));
        // }
        // else
        // {
        //     $this->db->update('allotment',array('uc_status' => 'Fully Generated'),array('id'=>$allotment_id));
        // }
        return true;
    }
    public function get_template($uc_id)
    {
        $this->db->select('template_name')
        ->from('uc_details')
        ->where('uc_id',$uc_id);
        $q=$this->db->get();
        return $q->row()->template_name;
    }
    public function insert_uc_info_sr330a($data,$allotment_id)
    {
        // print_r($uc_id);
        // print_r($data);
        $this->db->insert('uc_details',$data);
        $uc_id=$this->db->insert_id();
        // die();
        foreach ($this->input->post('perticular_scheme_name') as $key => $value) 
        {
            $info=array(
                'uc_id' => $uc_id,
                'perticular_scheme_name' => $this->input->post('perticular_scheme_name')[$key],
                'perticular_order_date' => $this->input->post('perticular_order_date')[$key],
                'token_no' => $this->input->post('token_no')[$key],
                'token_date' => $this->input->post('token_date')[$key],
                'perticular_scheme_amount' => $this->input->post('perticular_scheme_amount')[$key],
                'perticular_utilised_amount' => $this->input->post('perticular_utilised_amount')[$key],
            );
            $this->db->insert('uc_scheme',$info);
        }
        $this->db->update('allotment_scheme',array('uc_generate'=>'yes'),array('at_id'=>$allotment_id,'uc_generate'=>'partly'));

        $this->db->select('*')
        ->from('allotment_scheme')
        // ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$allotment_id)
        ->where('uc_generate !=','yes');
        $q=$this->db->get();
        // echo $q->num_rows();
        // die();
        if($q->num_rows()>0)
        {
            $this->db->update('allotment',array('uc_status' => 'Partly Generated'),array('id'=>$allotment_id));
        }
        else
        {
            $this->db->update('allotment',array('uc_status' => 'Fully Generated'),array('id'=>$allotment_id));
        }
        return true;
    }
    public function insert_uc_info_beup($data,$allotment_id)
    {
        // print_r($uc_id);
        // print_r($data);
        $this->db->insert('uc_details',$data);
        $uc_id=$this->db->insert_id();
        // die();
        foreach ($this->input->post('particular_sanction_id') as $key => $value) 
        {
            $info=array(
                'uc_id' => $uc_id,
                'particular_sanction_id' => $this->input->post('particular_sanction_id')[$key],
                'perticular_sanction_date' => $this->input->post('sanction_date')[$key],
                'perticular_purpose' => $this->input->post('purpose')[$key],
                // 'token_date' => $this->input->post('token_date')[$key],
                'perticular_scheme_amount' => $this->input->post('allotment_amount')[$key],
                // 'perticular_utilised_amount' => $this->input->post('perticular_utilised_amount')[$key],
            );
            $this->db->insert('uc_scheme',$info);
        }
        $this->db->update('allotment_scheme',array('uc_generate'=>'yes'),array('at_id'=>$allotment_id,'uc_generate'=>'partly'));

        $this->db->select('*')
        ->from('allotment_scheme')
        // ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$allotment_id)
        ->where('uc_generate !=','yes');
        $q=$this->db->get();
        // echo $q->num_rows();
        // die();
        if($q->num_rows()>0)
        {
            $this->db->update('allotment',array('uc_status' => 'Partly Generated'),array('id'=>$allotment_id));
        }
        else
        {
            $this->db->update('allotment',array('uc_status' => 'Fully Generated'),array('id'=>$allotment_id));
        }
        return true;
    }

    public function insert_uc_info_mp_lad_25($data,$allotment_id)
    {
        // print_r($uc_id);
        // print_r($data);
        $this->db->insert('uc_details',$data);
        $uc_id=$this->db->insert_id();
        // die();
        foreach ($this->input->post('particular_sanction_id') as $key => $value) 
        {
            $info=array(
                'uc_id' => $uc_id,
                'particular_sanction_id' => $this->input->post('particular_sanction_id')[$key],
                'perticular_sanction_date' => $this->input->post('perticular_sanction_date')[$key],
                'perticular_purpose' => $this->input->post('perticular_purpose')[$key],
                // 'token_date' => $this->input->post('token_date')[$key],
                'perticular_scheme_amount' => $this->input->post('perticular_scheme_amount')[$key],
                // 'perticular_utilised_amount' => $this->input->post('perticular_utilised_amount')[$key],
            );
            $this->db->insert('uc_scheme',$info);
        }
        $this->db->update('allotment_scheme',array('uc_generate'=>'yes'),array('at_id'=>$allotment_id,'uc_generate'=>'partly'));

        $this->db->select('*')
        ->from('allotment_scheme')
        // ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$allotment_id)
        ->where('uc_generate !=','yes');
        $q=$this->db->get();
        // echo $q->num_rows();
        // die();
        if($q->num_rows()>0)
        {
            $this->db->update('allotment',array('uc_status' => 'Partly Generated'),array('id'=>$allotment_id));
        }
        else
        {
            $this->db->update('allotment',array('uc_status' => 'Fully Generated'),array('id'=>$allotment_id));
        }
        return true;
    }
    public function insert_uc_info_mp_lad_75($data,$allotment_id)
    {
        // print_r($uc_id);
        // print_r($data);
        $this->db->insert('uc_details',$data);
        $uc_id=$this->db->insert_id();
        // die();
        foreach ($this->input->post('particular_sanction_id') as $key => $value) 
        {
            $info=array(
                'uc_id' => $uc_id,
                'particular_sanction_id' => $this->input->post('particular_sanction_id')[$key],
                'perticular_sanction_date' => $this->input->post('perticular_sanction_date')[$key],
                'perticular_purpose' => $this->input->post('perticular_purpose')[$key],
                'perticular_sanction_amount' => $this->input->post('perticular_sanction_amount')[$key],
                'perticular_scheme_amount' => $this->input->post('perticular_scheme_amount')[$key],
                'perticular_claim_amount' => $this->input->post('perticular_claim_amount')[$key],
                'perticular_remarks' => $this->input->post('perticular_remarks')[$key],
            );
            $this->db->insert('uc_scheme',$info);
        }
        $this->db->update('allotment_scheme',array('uc_generate'=>'yes'),array('at_id'=>$allotment_id,'uc_generate'=>'partly'));

        $this->db->select('*')
        ->from('allotment_scheme')
        // ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
        ->where('at_id',$allotment_id)
        ->where('uc_generate !=','yes');
        $q=$this->db->get();
        // echo $q->num_rows();
        // die();
        if($q->num_rows()>0)
        {
            $this->db->update('allotment',array('uc_status' => 'Partly Generated'),array('id'=>$allotment_id));
        }
        else
        {
            $this->db->update('allotment',array('uc_status' => 'Fully Generated'),array('id'=>$allotment_id));
        }
        return true;
    }
    public function get_uc_info($uc_id)
    {
        $this->db->select('*')
        ->from('uc_details')
        ->where('uc_id',$uc_id);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_uc_scheme($uc_id)
    {
        $this->db->select('*')
        ->from('uc_scheme')
        ->where('uc_id',$uc_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_all_purpose()
    {
        $this->db->distinct();
        $this->db->select('purpose')
        ->from('allotment_scheme');
        return $this->db->get()->result();
    }
    public function get_all_fy()
    {
        $this->db->distinct();
        $this->db->select('financial_year')
        ->from('allotment_scheme');
        return $this->db->get()->result();
    }
    public function transfer_allotment($data)
    {
        // print_r("<pre>");
        // print_r($_POST);
        // print_r($data);
        // die();
        if($this->db->insert('allotment',$data))
        {
            $id = $this->db->insert_id();
            $primary_scheme = $this->input->post('primary_hidden_value');
            // $count=0;
            // print_r();
            if($this->input->post('scheme_type')=='other')
            {
                foreach ($this->input->post('transfer_scheme_id') as $key => $value) 
                {
                    $transfer_id=$value;
                    $total_transfer_amount=0;
                    // foreach ($this->inpuit->post('scheme_'.$key) as $key2 => $value2) {
                        # code...
                    for($i=0;$i<=$this->input->post('tot_count');$i++)
                    {
                        if(!empty($this->input->post('scheme_'.$key.'_'.$i)))
                        {
                            $total_transfer_amount+=$this->input->post('other_scheme_amount_'.$key.'_'.$i)[0];
                            $dt[] = array(
                                'at_id'                  => $id , 
                                'scheme_name'            => $this->input->post('scheme_'.$key.'_'.$i)[0] , 
                                'scheme_no'              => $this->input->post('other_scheme_no_'.$key.'_'.$i)[0] , 
                                'primary_scheme'         => ($key.'_'.$i==$primary_scheme?"Yes":"No") , 
                                'allotment_amount'       => $this->input->post('other_scheme_amount_'.$key.'_'.$i)[0] ,
                                'purpose'                => $this->input->post('other_purpose_'.$key.'_'.$i)[0] ,
                                'utilization_duration'   => $this->input->post('other_utilization_duration_'.$key.'_'.$i)[0] ,
                                // 'sanction_id'            => $this->input->post('scheme_amount')[$key] ,
                                // 'sanction_date'          => $this->input->post('scheme_amount')[$key] ,
                                // 'sanction_amount'        => $this->input->post('scheme_amount')[$key] ,
                                'financial_year'         => $this->input->post('other_financial_year_'.$key.'_'.$i)[0] ,
                                'uc_generate'            => 'no',
                                'transfer_status'        => 'no',
                                'transfer_parent_id'     => $transfer_id,
                                'transfer_amount'        => $this->input->post('other_scheme_amount_'.$key.'_'.$i)[0] ,
                            );

                        }
                    }
                    $this->db->select('*')
                    ->from('allotment_scheme')
                    ->where('ac_id',$transfer_id);
                    $q=$this->db->get();
                    $use_amount=$q->row()->use_amount;
                    $new_allot_amount=$use_amount+$total_transfer_amount;
                    // print_r($new_allot_amount);
                    // die();
                    $this->db->update('allotment_scheme',array('use_amount'=>$new_allot_amount),array('ac_id'=>$transfer_id));
                }
                // echo "<pre>";
                // print_r($dt);
                // die();
            }
            else
            {
                $scheme_name=($this->input->post('scheme_type')=='MPRS'?'1':($this->input->post('scheme_type')=='MPLAD'?'2':'3'));

                foreach ($this->input->post('transfer_scheme_id') as $key => $value) 
                {
                    $transfer_id=$value;
                    $total_transfer_amount=0;
                    // foreach ($this->inpuit->post('scheme_'.$key) as $key2 => $value2) {
                        # code...
                    for($i=0;$i<=$this->input->post('tot_count');$i++)
                    {
                        if(!empty($this->input->post('purpose_'.$key.'_'.$i)))
                        {
                            $total_transfer_amount+=$this->input->post('scheme_amount_'.$key.'_'.$i)[0];
                            // foreach ($this->input->post('purpose') as $key => $value) 
                            // {
                                $dt[] = array(
                                    'at_id'                  => $id , 
                                    'scheme_name'            => $scheme_name , 
                                    'scheme_no'              => $this->input->post('scheme_no_'.$key.'_'.$i)[0] , 
                                    'allotment_amount'       => $this->input->post('scheme_amount_'.$key.'_'.$i)[0] ,
                                    'purpose'                => $this->input->post('purpose_'.$key.'_'.$i)[0] ,
                                    'utilization_duration'   => $this->input->post('utilization_duration_'.$key.'_'.$i)[0] ,
                                    'sanction_id'            => $this->input->post('sanction_id_'.$key.'_'.$i)[0] ,
                                    'sanction_date'          => $this->sma->fsd($this->input->post('sanction_date_'.$key.'_'.$i)[0]) ,
                                    'sanction_amount'        => $this->input->post('sanction_amount_'.$key.'_'.$i)[0] ,
                                    'financial_year'         => $this->input->post('financial_year_'.$key.'_'.$i)[0] ,
                                    'uc_generate'            => 'no',
                                    'transfer_status'        => 'no',
                                    'transfer_parent_id'     => $transfer_id,
                                    'transfer_amount'        => $this->input->post('scheme_amount_'.$key.'_'.$i)[0] ,
                                );
                            // }
                        }
                    }
                     $this->db->select('*')
                    ->from('allotment_scheme')
                    ->where('ac_id',$transfer_id);
                    $q=$this->db->get();
                    $use_amount=$q->row()->use_amount;
                    $new_allot_amount=$use_amount+$total_transfer_amount;
                    $this->db->update('allotment_scheme',array('use_amount'=>$new_allot_amount),array('ac_id',$transfer_id));
                }
            }
            $this->db->insert_batch('allotment_scheme',$dt);
            return true;
        }
        return true;
    }
}
