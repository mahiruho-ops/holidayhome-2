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
    	$this->insert_condition_room_type($condition_id);
        return true;
    }
    public function insert_condition_room_type($condition_id){
        for ($i=0; $i <=$this->input->post('total_row_id') ; $i++) { 
            print_r($this->input->post('hotel_name_'.$i));
            foreach ($this->input->post('room_type_'.$i) as $key => $value) {

                $data[] = array(
                    'hotel_id'    => $this->input->post('hotel_name_'.$i),
                    'offer_id'    => $condition_id , 
                    'room_type'   => $value,
                    'client_id'   => $this->Client_id, 
                    'create_date' => date("Y-m-d H:i:s"),
                );
            }
        }
    	$this->db->insert_batch('client_offer_condition_room_type',$data);
    	return true;
    }
    public function select_offer_condition_by_id($id){
        $query = $this->db->get_where('client_offer_condition',array('id'=>$this->helper->decrypt_sha1($id)))->row();
        return $query;
    }
    public function selecet_condtion_room_type_by_id($id){
        $this->db->select('id,offer_id,hotel_id')
        ->from('client_offer_condition_room_type')
        ->where(array('offer_id'=>$this->helper->decrypt_sha1($id),"client_id"=>$this->Client_id))
        ->group_by('hotel_id');
        $query = $this->db->get()->result();
        foreach ($query as $key => $value) {
            $room = $this->db->get_where('client_offer_condition_room_type',array('offer_id'=>$this->helper->decrypt_sha1($id),'hotel_id'=>$value->hotel_id))->result();
            foreach ($room as $get_offer_room_type_key => $get_offer_room_type_value) {
                $value->room[]=$get_offer_room_type_value->room_type;
            }
        }
        return $query;
    }
    public function update_condition($data,$id){
        $this->db->update('client_offer_condition',$data,array('id' => $this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id));
        if(($this->db->delete('client_offer_condition_room_type',array("offer_id"=>$this->helper->decrypt_sha1($id)))) == true)
        {
            $condition_id = $this->helper->decrypt_sha1($id);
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