<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Offer_Condition_Model extends CI_Model
{
	
	// public function __construct() {
    //     parent::__construct();
    // }

    public function insert_condition($data,$hotel_room_types){
    	$this->db->insert('client_offer_condition',$data);
        $condition_id = $this->db->insert_id();
        if($condition_id){
            $this->insert_condition_room_type($condition_id,$hotel_room_types);
            return true;
        }
        return false;
    }
    public function insert_condition_room_type($condition_id,$hotel_room_types){
        $hotel_roomType_data = array();

        foreach($hotel_room_types as $hotel=>$room_types)
        {
            if(count($room_types) > 0)
            {
                foreach($room_types as $room_type)
                {
                    $hotel_roomType_data[] = array(
                        'hotel_id'    => $hotel,
                        'offer_id'    => $condition_id,
                        'room_type'   => $room_type,
                        'client_id'   => $this->Client_id, 
                        'create_date' => date("Y-m-d H:i:s"),
                    );
                }
            }
            else{
                $hotel_roomType_data[] = array(
                    'hotel_id'    => $hotel,
                    'offer_id'    =>$condition_id,
                    'room_type'   => 0,
                    'client_id'   => $this->Client_id, 
                    'create_date' => date("Y-m-d H:i:s"),
                );
            }
        }
        // for ($i=0; $i <=$this->input->post('total_row_id') ; $i++) { 
        //     print_r($this->input->post('hotel_name_'.$i));
        //     foreach ($this->input->post('room_type_'.$i) as $key => $value) {

        //         $data[] = array(
        //             'hotel_id'    => $this->input->post('hotel_name_'.$i),
        //             'offer_id'    => $condition_id , 
        //             'room_type'   => $value,
        //             'client_id'   => $this->Client_id, 
        //             'create_date' => date("Y-m-d H:i:s"),
        //         );
        //     }
        // }
    	$this->db->insert_batch('client_offer_condition_room_type',$hotel_roomType_data);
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
    public function update_condition($data,$id,$hotel_room_types){
        $this->db->update('client_offer_condition',$data,array('id' => $this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id));
        if(($this->db->delete('client_offer_condition_room_type',array("offer_id"=>$this->helper->decrypt_sha1($id)))) == true)
        {
            $condition_id = $this->helper->decrypt_sha1($id);
            $this->insert_condition_room_type($condition_id,$hotel_room_types);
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

    public function getRoomsPriceWithOffer($hotelId,$roomId,$categoryId)
    {
//         SELECT rule.* FROM `mcs_client_offer_condition` rule
// join mcs_client_offer_condition_room_type ruleCategory on(ruleCategory.offer_id=rule.id)
// where ruleCategory.hotel_id = 39 and ruleCategory.room_type=20
// and CURRENT_TIMESTAMP() BETWEEN rule.discount_from and discount_to
// and rule.status="Active"
// ORDER by rule.update_date DESC
// LIMIT 1
        $where = array(
            'ruleCategory.hotel_id'=>$hotelId,
            'ruleCategory.room_type'=>$categoryId,
            'rule.status'=>'Active'
        );
        $this->db->select('rule.*')
        ->from('client_offer_condition rule')
        ->join('mcs_client_offer_condition_room_type ruleCategory','ruleCategory.offer_id=rule.id')
        ->where($where)
        ->where('CURRENT_TIMESTAMP() BETWEEN rule.discount_from and discount_to')
        ->order_by('rule.update_date','Desc')
        ->limit(1);
        $query = $this->db->get();
        echo $this->db->last_query();
        var_dump($query->result());die();
    }
}
?>