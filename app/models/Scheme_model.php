<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Scheme_model extends CI_Model
{
	public function __construct() {
        parent::__construct();
    }
    public function insert_scheme_master($data)
    {
    	$this->db->insert('scheme_master',$data);
    	return true;
    }
    public function get_scheme_info($id)
    {
    	$this->db->select('*')
    	->from('scheme_master')
    	->where('scheme_id',$id);
    	$q=$this->db->get();
    	return $q->row();
    }
    public function get_scheme_information($id)
    {
        $this->db->select('scheme_master.scheme_id,bank.bank_name,bank_branch.branch_name,bank_detail.account_no,scheme_number')
        ->from('scheme_master')
        ->join('bank_detail','bank_detail.bkd_id=scheme_master.bank_account_id','left')
        ->join('bank','bank_detail.bank_name=bank.bk_id','left')
        ->join('bank_branch','bank_detail.branch_name=bank_branch.bb_id','left')
        ->where('scheme_id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function update_scheme_master($data,$id)
    {
    	$this->db->update('scheme_master',$data,array('scheme_id' => $id));
    	return true;
    }
    public function delete_scheme($id)
    {
    	// echo $id;
    	// die();
    	$this->db->delete('scheme_master',array('scheme_id' => $id));
    	return true;
    }
    public function get_scheme_dtl()
    {
        $this->db->select('*')
        ->from('scheme_master');
        $q=$this->db->get();
        return $q->result();
    }
    public function get_scheme_dtl_allot()
    {
        $this->db->select('*')
        ->from('scheme_master')
        ->where('scheme_id > ','3');
        $q=$this->db->get();
        return $q->result();
    }
    public function get_allot_scheme_dtl($work_order_id,$work_order_no,$supplier_id)
    {
        $query_allot_scheme = $this->db->group_by('scheme_id')->get_where('verify_pay_scheme',array('work_order_id'=>$work_order_id,'work_order_no'=>$work_order_no,'supplier_id'=>$supplier_id))->result();
        return $query_allot_scheme;
    }
}
?>