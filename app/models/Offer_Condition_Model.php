<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Offer_Condition_Model extends CI_Model
{
	
	// public function __construct() {
    //     parent::__construct();
    // }

    public function insert_condition($data){
    	$this->db->insert('client_offer_condition',$data);
    	$condition_id = $this->db->insert_id();
        // var_dump($condition_id);
        // die();
    	$this->insert_condition_room_type($condition_id);
        return true;
    }
    public function insert_condition_room_type($condition_id){
        // var_dump($condition_id);
        // die();
    	foreach ($this->input->post('room_type') as $key => $value) {
    		$data[] = array(
    			'offer_id'	 	=> $condition_id , 
    			'room_type' 	=> $value,
    			'client_id' 	=> $this->Client_id, 
    			'create_date' 	=> date("Y-m-d H:i:s"),
    		);
    	}
    	$this->db->insert_batch('client_offer_condition_room_type',$data);
    	return true;
    }
    public function select_offer_condition_by_id($id){
        $query = $this->db->get_where('client_offer_condition',array('id'=>$this->helper->decrypt_sha1($id)))->row();
        return $query;
    }
    public function selecet_condtion_room_type_by_id($id){
        $query = $this->db->get_where('client_offer_condition_room_type',array('offer_id'=>$this->helper->decrypt_sha1($id),"client_id"=>$this->Client_id))->result();
        foreach ($query as $get_offer_room_type_key => $get_offer_room_type_value) {
            $room_type_value[]=$get_offer_room_type_value->room_type;
        }
        return $room_type_value;
    }
    public function update_condition($data,$id){
        $this->db->update('client_offer_condition',$data,array('id' => $this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id));
        if(($this->db->delete('client_offer_condition_room_type',array("offer_id"=>$this->helper->decrypt_sha1($id)))) == true)
        {
            $condition_id = $this->helper->decrypt_sha1($id);
            print_r($condition_id);
            // die();
            $this->insert_condition_room_type($condition_id);
        }else{
            return false;
        }
        return true;
    }
    public function select_condition_by_id($id){
        $query = $this->db->get_where('client_offer_condition', array('id' => $this->helper->decrypt_sha1($id)))->row();
        return $query;
    }
    public function delete_condition($id){
        if($this->db->delete('client_offer_condition',array('id'=>$this->helper->decrypt_sha1($id), 'client_id'    => $this->Client_id))){
            $this->db->delete('client_offer_condition_room_type',array("offer_id"=>$this->helper->decrypt_sha1($id)));
            return true;    
        }
        return false;
    }
}
?>