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
    public function get_hotel_category($hotel_id){
        $this->db->select('*')
        ->from('hotel_category')
        ->where('hotel_id',$hotel_id);
        $q=$this->db->get()->result();
        return $q;
    }
/*
*
 * Undocumented function
 *
 * @param [int] $hotelId
 * @param [int] $roomId
 * @param [int] $categoryId
 * @return object
 * [id] => 17
 *   [name] => Basant Utsav Offer
    [discount_from] => 2020-02-01 00:00:00
    [discount_to] => 2020-03-31 23:55:00
    [description] => 
    [add_discount] => discount
    [rate_in_amount] => 0.00
    [rate_in_percentage] => 7.00
    [client_id] => 1
    [status] => Active
    [create_date] => 2020-02-07 14:01:40
    [create_by] => 1
    [update_date] => 2020-02-10 18:17:42
    [update_by] => 1
    [hotel_id] => 39
    [room_id] => 20
    [room_type] => 20
    [price] => 1130.00
    [new_price] => 1051 
 */
    public function getRoomsPriceWithOffer($hotelId,$categoryId)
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
        $this->db->select('rule.*,rule.create_date as offer_create_date, rule.create_by as offer_create_by, rule.update_date as offer_update_date, rule.update_by as offer_updated_by')
        ->from('client_offer_condition rule')
        ->join('mcs_client_offer_condition_room_type ruleCategory','ruleCategory.offer_id=rule.id')
        ->where($where)
        ->where('CURRENT_TIMESTAMP() BETWEEN rule.discount_from and discount_to')
        ->order_by('rule.update_date','Desc')
        ->limit(1);
        $query = $this->db->get()->row();
        // echo "<pre>";
        // // echo $this->db->last_query();
        //  print_r($query);
        //  die();

        $this->db->select('*')
        ->from('hotel_category')
        ->where('hotel_id',$hotelId)
        // ->where('room_id',$roomId)
        ->where('cat_id',$categoryId);
        $q=$this->db->get()->row();
        if($query->add_discount=='discount'){
            // $q->new_price=5;
            if($query->rate_in_percentage=='0.00'){
                $q->new_price = round($q->price - $query->rate_in_amount);
            }
            else{
                $q->new_price = round($q->price - ($q->price * $query->rate_in_percentage)/100);
            }
        }
        else{
            if($query->rate_in_percentage=='0.00'){
                $q->new_price = round($q->price + $query->rate_in_amount);
            }
            else{
                $q->new_price = round($q->price + ($q->price * (!$query->rate_in_percentage?0:$query->rate_in_percentage))/100);
            }
        }
        // echo "<pre>";
        //  print_r($q);
        // die();
        $res = (object) array_merge((array) $query, (array) $q);
        // print_r($res);
        // die();
        return $res;
    }
}
?>