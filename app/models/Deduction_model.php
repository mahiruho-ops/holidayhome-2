<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Deduction_model extends CI_Model
{
	public function __construct() {
        parent::__construct();
    }
    public function insert_deduction($data)
    {
    	$this->db->insert('deduction',$data);
    	return true;
    }
    public function get_deduction_info($id)
    {
        $this->db->select('*')
        ->from('deduction')
        ->where('deduction_id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function update_deduction($data,$id)
    {
        $this->db->update('deduction',$data,array('deduction_id' => $id));
        return true;
    }
    public function delete_deduction($id)
    {
        $this->db->delete('deduction',array('deduction_id' => $id));
        return true;
    }
    public function select_deduction()
    {
        return $this->db->get('deduction')->result();
    }
}
?>