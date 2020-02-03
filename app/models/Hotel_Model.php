<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Hotel_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_hotel($data,$data_image){
        $this->db->insert('hotel_master',$data);
        $id = $this->db->insert_id();
        if(isset($id)){
            if(!empty($data_image)){
                $this->insert_hotel_image($id,$data_image);    
            }
            return true;
        }
        return true;
    }
    public function insert_hotel_image($id,$data_image){
        foreach ($data_image as $key => $value) {
            $data[$key]['hotel_id'] = $id;
            $data[$key]['image'] = $value['image'];
            $data[$key]['create_date'] = $value['create_date'];
        }
        $this->db->insert_batch('hotel_image', $data);
        return true;
    }
    public function update_hotel($data,$id){
        $this->db->update('hotel_master',$data,array('id' => $id));
        return true;
    }
    public function select_hotel_by_id($id){
        return $this->db->get_where('hotel_master',array('id'=>$this->helper->decrypt_sha1($id)))->row();
    }
    public function delete_hotel($id){
        $this->db->delete('hotel_master',array('id'=>$id));
        return true;
    }
    
    public function getStatedata(){    
        $query = $this->db->get('state');
        return $query->result();
    }
    public function get_stateAjax($data)
    {
       $this->db->where('StCode',$data);
       $query = $this->db->get('district');
       return $query->result();
    }
    public function select_hotel_image_by_hotel_id($id){
        return $this->db->get_where('hotel_image',array('hotel_id'=>$this->helper->decrypt_sha1($id)))->result();
    }
}
