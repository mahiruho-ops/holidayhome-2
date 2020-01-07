<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Party_model extends CI_Model
{
	function __construct()
	{
		parent:: __construct();
	}
	public function insert_party($data)
	{
		$this->db->insert('party',$data);
		$id = $this->db->insert_id();
		$this->Insert_party_category($id);
		return true;
	}
	public function Insert_party_category($id)
	{
		$this->db->delete('party_allot_category',array('party_id'=>$id));
		foreach ($this->input->post('supplier_category') as $key => $value)
		{
			$category[] = array(
				'party_id'		=> $id,
				'category_id' => $this->input->post('supplier_category')[$key] , 
			);
		}
		return $this->db->insert_batch('party_allot_category',$category);
	}
	public function select_all_party()
	{
		return $this->db->get('party')->result();
	}
	public function get_party_info($id)
	{
		$this->db->select('*')
		->from('party')
		->where('party_id',$id);
		$q=$this->db->get();
		return $q->row();
	}
	public function update_party($data,$id)
	{
		$this->db->update('party',$data,array('party_id' => $id));
		$this->Insert_party_category($id);
		return true;
	}
	public function delete_party($id)
	{
		$this->db->delete('party',array('party_id' => $id));
		return true;
	}
	public function insert_category($data)
	{
		$this->db->insert('party_category',$data);
		return true;
	}
	public function select_category()
	{
		return $this->db->get('party_category')->result();
	}
	public function select_allot_category($id){
		 return $this->db->get_where('party_allot_category',array('party_id'=>$id))->result();
		// print_r($id);
		// die();
	}
}
?>