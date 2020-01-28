<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Hotel_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_hotel($data){
        // echo "<pre>";
        // print_r($data);
        // die();
        $this->db->insert('hotel_master',$data);
        return true;
    }
    public function update_hotel($data,$id){
        // echo "<pre>";
        // print_r($data);
        // die();
        $this->db->update('hotel_master',$data,array('id' => $id));
        return true;
    }
    public function select_hotel_by_id($id){
        return $this->db->get_where('hotel_master',array('id'=>$id))->row();
    }
    public function delete_hotel($id){
        // echo "<pre>";
        // print_r($id);
        // die();
        $this->db->delete('hotel_master',array('id'=>$id));
        return true;
    }
}
