<?php defined('BASEPATH') OR exit('No direct script access allowed');
class DOD_Model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }


    // ==================== date of Birth ============


    public function get_dod_info($id)
    {
        $this->db->select('*')
        ->from('dod')
        ->where('dod_id',$id);
        $q=$this->db->get();
        // print_r($q->row());
        // die();
        return $q->row();
    }

    public function insert_dod_details($data)
    {
        // echo "<pre>";
        // print_r($data);
        // die();
        $this->db->insert_batch('dod',$data);
        return true;
    }

    public function update_dod_details($data, $id)
    {
        // echo "<pre>";
        // print_r($data);
        // print_r($id);
        // die();
        $this->db->update('dod',$data,array('dod_id' => $id));
        return true;
    }

    public function delete_dod_details($id)
    {
        // echo $id;
        // die();
        $this->db->delete('dod',array('dod_id'=>$id));
        return true;
    }

    public function get_registratio_info()
    {
        $this->db->select('registration_no');
        $q = $this->db->get('dod');
        $response = $q->result_array();

        return $response;


        // $this->db->select('*')
        // ->from('genders')
        // ->where('gen_id',$id);
        // $q=$this->db->get();
        // return $q->row();
    }

    public function getMaritalStatus($postData){
        $response = array();
     
        // Select record
        $this->db->select('marital_id,marital_stus');
        $this->db->where('genders', $postData['genders']);
        $q = $this->db->get('marital_status');
        $response = $q->result_array();

        return $response;
    }


}
