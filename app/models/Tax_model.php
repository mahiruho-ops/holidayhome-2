<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Tax_model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }

    public function createTax($data,$client_id)
    {
    	$data['client_id'] = $client_id;
    	if($this->db->insert('tax',$data))
    	{
    		return $this->db->insert_id();
    	}
    	return false;
    }

    public function getAllTaxes()
    {
    	$q = $this->db->get('tax');
    	return $q->result();
    }

    public function getTax($id)
    {
    	$this->db->where('id',$id);
    	$q = $this->db->get('tax');
    	return $q->row();
    }

    public function updateTax($data,$id)
    {
    	$this->db->where('id',$id);
    	if($this->db->update('tax',$data))
    	{
    		return true;
    	}
    	return false;
    }
}
?>