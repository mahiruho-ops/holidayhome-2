<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Bank_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_bank($data)
    {
        $this->db->insert('bank',$data);
        return true;
    }

    public function insert_branch($data)
    {
        $this->db->insert('bank_branch',$data);
        return true;
    }

    public function select_bank()
    {
        $query = $this->db->get('bank')->result();
        return $query;
    }
    
    public function insert_bank_detail($data)
    {
    	$this->db->insert('bank_detail',$data);
    	return true;
    }
    public function get_branch($bank)
    {
        $this->db->select('*')
        ->from('bank_branch')
        ->where('bank_name',$bank);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_account_no($bank,$branch)
    {
        $this->db->select('*')
        ->from('bank_detail')
        ->where('bank_name',$bank)
        ->where('branch_name',$branch);
        $q=$this->db->get();
        return $q->result();
    }
    public function get_bank_info($id)
    {
        $this->db->select("bkd_id,bank_detail.bank_name,bank_detail.branch_name,account_no,account_holder_name,address,contact")
        ->from('bank_detail')
        ->join('bank','bank_detail.bank_name=bank.bk_id')
        ->join('bank_branch','bank_branch.bb_id=bank_detail.branch_name')
        ->where('bkd_id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function edit_bank_detail($data,$id)
    {
        $this->db->update('bank_detail',$data,array('bkd_id' => $id));
        return true;
    }
    public function delete_bank($id)
    {
        $this->db->delete('bank_detail',array('bkd_id'=>$id));
        return true;
    }

    // ====================

    public function insert_dob_details($data)
    {
        $this->db->insert('date_of_birth',$data);
        return true;
    }
}
