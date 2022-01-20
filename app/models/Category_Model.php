<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Category_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_category($data){
        $this->db->insert('category',$data);
        $id = $this->db->insert_id();
        $this->insert_category_facility($id);
        return true;
    }
    public function insert_category_facility($id){
        $query_num = $this->db->get('category_facility',array('cat_id'=>$id))->num_rows();
        if($query_num>0){
            $this->db->delete('category_facility',array('cat_id'=>$id));
        }
        foreach ($this->input->post('facility_name') as $key => $value) {
            if($value > 0){
                $data[] = array(
                    'cat_id' => $id,
                    'facility_id' => $value,
                    'client_id' => $this->Client_id , 
                    'create_date' => date('Y-m-d H:i:s'),
                    'create_by' => $this->session->userdata('user_id')
                );
            }
        }
        if (isset($data)) {
            $this->db->insert_batch('category_facility',$data);
            return true;
        }
    }
    public function update_category($data,$id){
        $this->db->update('category',$data,array('id' => $this->helper->decrypt_sha1($id)));
        $this->insert_category_facility($this->helper->decrypt_sha1($id));
        return true;
    }
    public function select_category_by_id($id){
        $query = $this->db->get_where('category',array('id'=>$this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id))->row();
        $query->category_facility = $this->select_category_facility_by_cat_id($this->helper->decrypt_sha1($id));
        return $query;
    }
    public function delete_category($id){
        $this->db->delete('category',array('id'=>$id));
        $this->db->delete('category_facility',array('cat_id'=>$id));
        return true;
    }
    public function CategoryName($id)
    {
        $q = $this->db->get_where('category',array('id'=>$id));
        return $q->row()->name;
    }
    public function select_category_facility_by_cat_id($cat_id){
        $this->db->select('category_facility.id as id,cat_id,facility_id,category_facility.client_id as client_id,category_facility.create_date as create_date,category_facility.create_by as create_by,price')
        ->from('category_facility')
        ->join('facility','facility_id=facility.id')
        ->where('cat_id',$cat_id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function select_category(){
        return $this->db->get_where('category',array("client_id"=>$this->Client_id))->result();
    }
    public function select_hotel_category($id){
        $this->db->select('*')
        ->from('hotel_category')
        ->join('category','category.id=hotel_category.cat_id','left')
        ->where('hotel_id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->result();
    }
    public function select_room_category_by_id($id){
        $query = $this->db->get_where('category',array('client_id'=>$this->Client_id,'id'=>$id))->row();
        $query->facility = $this->get_category_facility($id,$query->client_id);
        return $query;
    }
    public function get_category_facility($id,$client_id){
        $this->db->select('name,price')
        ->from('category_facility')
        ->join('facility','category_facility.facility_id=facility.id','left')
        ->where(array('cat_id'=>$id,'category_facility.client_id'=>$client_id));
        $query = $this->db->get()->result();
        return $query;
    }
}
