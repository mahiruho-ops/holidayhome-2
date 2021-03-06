<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Facility_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_facility($data){
        $this->db->insert('facility',$data);
        return true;
    }
    public function update_facility($data,$id){
        $this->db->update('facility',$data,array('id' => $this->helper->decrypt_sha1($id)));
        return true;
    }
    public function select_facility_by_id($id){
        return $this->db->get_where('facility',array('id'=>$this->helper->decrypt_sha1($id)))->row();
    }
    public function delete_facility($id){
        $this->db->delete('facility',array('id'=>$this->helper->decrypt_sha1($id)));
        return true;
    }
    public function select_facility(){
        return $this->db->get_where('facility',array('client_id'=>$this->Client_id))->result();
    }

    public function searchFacility($term,$limit=10)
    {
        $this->db->like('name',$term)
        ->from('facility')
        ->limit($limit)
        ->where('client_id',$this->Client_id);
        $q = $this->db->get()->result();
        // echo $this->db->last_query();die();
        return $q;
    }
}
