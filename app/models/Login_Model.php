<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Login_Model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }
    public function check_user_exist($email){
        $this->db->select()
        ->from('users')
        ->where('email',$email);
        $q=$this->db->get();
        return $q->row();
    }
    public function get_user_by_user_id($id){
        $this->db->select()
        ->from('users')
        ->where('id',$id);
        $q=$this->db->get();
        return $q->row();
    }
}