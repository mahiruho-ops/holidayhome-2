<?php
defined('BASEPATH') OR exit('No direct script access allowed');
// error_reporting(0);
class Query_Model extends CI_Model 
{
	public function __construct(){
       parent::__construct();
    }
    public function query_list(){
        $this->db->select('id,token_id,first_name,last_name,contact,create_date,update_date,status,user_id')
        ->from("users_query")
        ->where('user_id',$this->session->userdata('user_id'));
        $query = $this->db->get()->result();
        return $query;
	}
	public function insert_query($id,$token_id,$data){
		$this->db->insert("users_query_msg",$data);
		$insert_id = $this->db->insert_id();
		if(!empty($insert_id)){
            $this->update_query($id,$token_id);
            return true;
        }
	}
	public function update_query($id,$token_id){
        $this->db->update('users_query',array('update_date'=>date("Y-m-d H:i:s")),array('id'=>$id,'token_id'=>$token_id));
        return true;
	}
	public function sel_querys($id,$token_id){
        $this->db->select('*')
        ->from('users_query')
        ->join('users_query_msg','users_query.id=users_query_msg.query_id','left');
        $this->db->where(array('query_id'=>$id,'users_query_msg.token_id'=>$token_id));
        $query = $this->db->get()->result();
        foreach ($query as $key => $value) {
            $user = $this->db->get_where('users',array('id' =>$value->create_by))->row();
            if(count($user)>0){
                $query[$key]->first_name = $user->first_name;
                $query[$key]->last_name = $user->last_name;
                $query[$key]->email = $user->email;
                $query[$key]->contact = $user->phone;
            }
        }
        return $query;
    }

	// public function get_hotels(){
	// 	$this->db->select('*')
	// 	->select('concat(DistrictName,",",StateName,",",country) as adress, hotel_master.id as hotel_id') //MIN(price) as minPrice
	// 	// ->select_min('price')
	// 	->from('hotel_master')
	// 	->join('state', 'hotel_master.state=state.StCode')
	// 	->join('city', 'hotel_master.city=city.DistCode')
	// 	->join('client','hotel_master.client_id=client.id')
	// 	->join('room_type','hotel_master.id=room_type.hotel_id')
	// 	->join('hotel_image', 'hotel_master.id=hotel_image.hotel_id');
	// 	$get = $this->db->get();
	// 	// echo "<pre>";
	// 	// print_r($get->result());
	// 	// die();
	// 	return $get->result();
	// }
	// public function get_hotel_by_id($id){
	// 	// print_r($id);
	// 	// die();
	// 	$this->db->select('*')
	// 	->select('concat(DistrictName,",",StateName,",",country) as adress, hotel_master.id as hotel_id') //MIN(price) as minPrice
	// 	// ->select_min('price')
	// 	->from('hotel_master')
	// 	->join('state', 'hotel_master.state=state.StCode')
	// 	->join('city', 'hotel_master.city=city.DistCode')
	// 	->join('client','hotel_master.client_id=client.id')
	// 	->join('room_type','hotel_master.id=room_type.hotel_id')
	// 	->join('hotel_image', 'hotel_master.id=hotel_image.hotel_id');
	// 	// ->where('hotel_id='=> $id);
	// 	$get = $this->db->get();
	// 	// echo "<pre>";
	// 	// print_r($get->result());
	// 	// die();
	// 	return $get->row();
	// }
	// public function get_room(){
	// 	$this->db->select('*')
	// 	->from('room');
	// 	$get = $this->db->get();
	// 	return $get->result();
	// }
	// public function get_room_facility(){
	// 	$this->db->select('*')
	// 	->from('facility');
	// 	$get = $this->db->get();
	// 	return $get->result();
	// }
	// public function get_category(){
	// 	$this->db->select('*')
	// 	->from('category');
	// 	$get = $this->db->get();
	// 	return $get->result();
	// }
	// public function get_client_offer(){
	// 	$this->db->select('*')
	// 	->from('client_offer_condition');
	// 	$get = $this->db->get();
	// 	return $get->result();
	// }

	// // Start Autocomplete search bar //
	// public function search_location($location){
	// 	// print_r($location);
	// 	// $data = $arrayName = array('' => , );
	// 	$this->db->select('concat(hotel_name ,"," ,DistrictName,"," ,StateName,"," ,country) as address, hotel_name, DistrictName, StateName, hotel_master.id as hotel_id,state.StCode as stateID, city.DistCode as cityID');
    //     $this->db->from('hotel_master');
    //     $this->db->join('state', 'hotel_master.state=state.StCode');
    //     $this->db->join('city', 'hotel_master.city=city.DistCode');
    //     $this->db->like('hotel_name', $location , 'match');
    //     // $this->db->like('hotel_master.hotel_name', $location , 'match');
    //     $this->db->limit(10);
    //     return $this->db->get()->result();
	// }
	// public function search_state_city($location){
	// 	// $data = $arrayName = array('' => , );
	// 	// print_r($location);
	// 	// die();
	// 	$this->db->select('concat(DistrictName,"," ,StateName,"," ,"India") as address, DistrictName, StateName, state.StCode as stateID, city.DistCode as cityID');
    //     $this->db->from('state');
    //     // $this->db->join('state', 'hotel_master.state=state.StCode');
    //     $this->db->join('city', 'state.StCode=city.StCode');
    //     $this->db->like('concat(DistrictName,"," ,StateName,"," ,"India")', $location , 'match');
    //     // $this->db->like('hotel_master.hotel_name', $location , 'match');
    //     $this->db->limit(10);
    //     return $this->db->get()->result();
	// }
	// // End Autocomplete search bar //

	// // Start search hotel //
	// public function search_hotels($data){
	// 	echo "<pre>";
	// 	print_r($data);
	// 	die();
	// 	$loc=explode(',',$data->location);

	// 	$this->db->select('*')
	// 	->select('concat(DistrictName,",",StateName,",",country) as adress, hotel_master.id as hotel_id') //MIN(price) as minPrice
	// 	// ->select_min('price')
	// 	->from('hotel_master')
	// 	->join('state', 'hotel_master.state=state.StCode')
	// 	->join('city', 'hotel_master.city=city.DistCode')
	// 	->join('client','hotel_master.client_id=client.id')
	// 	->join('room_type','hotel_master.id=room_type.hotel_id')
	// 	->join('hotel_image', 'hotel_master.id=hotel_image.hotel_id')
	// 	->where('');
		
	// 	// ->where(array('child.is_active' => 1, 'child.is_delete' => 0));
	// 	$get = $this->db->get();
	// 	echo "<pre>";
	// 	print_r($get->result());
	// 	die();
	// 	return $get->result();
	// }
	// // End search hotel //
	
	// // Start Contact //
	// public function create_query($data,$user_query){
	// 	$user = $this->get_user($data['email']);
	// 	if(!empty($user) && !empty($user->id)){
	// 		$user_id = $user->id;
	// 	}else{
	// 		$user_id=0;
	// 	}
	// 	$data['user_id'] = $user_id;
	// 	$this->db->insert('users_query',$data);
	// 	$id = $this->db->insert_id();
	// 	if(!empty($id)){
	// 		$this->create_query_msg($id,$user_query);
	// 		return true;
	// 	}
	// }
	// public function create_query_msg($id,$user_query){
	// 	$user_query['query_id'] = $id;
	// 	$this->db->insert("users_query_msg",$user_query);
	// 	return true;
	// }
	// public function get_user($email){
	// 	$user = $this->db->get_where("users",array('email'=>$email))->row();
	// 	return $user;
	// }
	// End Contact //
}

?>