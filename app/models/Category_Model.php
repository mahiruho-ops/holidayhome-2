<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Category_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }

    public function insert_category($data){
        $this->db->insert('category',$data);
        return true;
    }
    public function update_category($data,$id){
        $this->db->update('category',$data,array('id' => $id));
        return true;
    }
    public function select_category_by_id($id){
        return $this->db->get_where('category',array('id'=>$id))->row();
    }
    public function delete_category($id){
        $this->db->delete('category',array('id'=>$id));
        return true;
    }
}
