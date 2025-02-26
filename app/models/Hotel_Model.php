<?php defined('BASEPATH') OR exit('No direct script access allowed');
class Hotel_Model extends CI_Model
{

    // public function __construct() {
    //     parent::__construct();
    // }
    public function insert_bed($data){
        $this->db->insert('bed',$data);
        return true;
    }
    public function insert_amenity($data){
        $this->db->insert('amenities',$data);
        return true;
    }
    public function select_bed_by_id($id){
        return $this->db->get_where('bed',array('id'=>$this->helper->decrypt_sha1($id),"client_id"=>$this->Client_id))->row();
    }
    public function amenity($id){
        return $this->db->get_where('amenities',array('id'=>$id,"client_id"=>$this->Client_id))->row();
    }
    public function update_bed($data,$id){
        $this->db->update("bed",$data,array("id"=>$this->helper->decrypt_sha1($id)));
        return true;
    }
    public function update_aminity($data,$id){
        $this->db->update("amenities",$data,array("id"=>$id));
        return true;
    }
    public function delete_bed($id){
        $this->db->delete("bed",array("id"=>$this->helper->decrypt_sha1($id),"client_id"=>$this->Client_id));
        return true;
    }
    public function selecty_bed(){
        return $this->db->get_where("bed",array("client_id"=>$this->Client_id))->result();
    }
    public function insert_hotel($data,$data_image,$categories,$amenities,$other_charges=array()){
        $this->db->insert('hotel_master',$data);
        $id = $this->db->insert_id();
        if(isset($id)){
            if(!empty($data_image)){
                $this->insert_hotel_image($id,$data_image);    
            }
            $this->insert_hotel_category($id,$categories);
            $this->insert_hotel_ammenities($id,$amenities);
            $this->insert_hotel_other_charges($id,$other_charges);
            return true;
        }
        return true;
    }
    public function insert_hotel_other_charges($hotel_id,$other_charges)
    {
        if(count($other_charges) > 0)
        {
            foreach ($other_charges as $other_charge) {
                $data[] = array(
                    'hotel_id' => $hotel_id,
                    'name'      => $other_charge['name'],
                    'type'      => $other_charge['type'],
                    'value'     => $other_charge['value'],
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id') ,
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id') ,
                    'client_id'         => $this->Client_id,
                );
            }
            $this->db->insert_batch('other_charges', $data);
        }
    }
    public function insert_hotel_category($hotel_id,$categories)
    {
        if(count($categories) > 0)
        {
            foreach($categories as $cat_id=>$category)
            {
                $data[] = array(
                    'hotel_id'=>$hotel_id,
                    'cat_id'=> $cat_id,
                    'price'=>$category['price'],
                    'adult_capacity'=>$category['adult_capacity'],
                    'child_capacity'=>$category['child_capacity'],
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id'),
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id'),
                    'client_id'         => $this->Client_id,
                    'shareholder_price'=>!empty($category['shareholder_price']) ? $category['shareholder_price'] : $category['price'],
                    'staff_price'=>!empty($category['staff_price']) ? $category['staff_price'] : $category['price']
                );
            }
            $this->db->insert_batch('hotel_category', $data);
        }
    }
    public function insert_hotel_ammenities($hotel_id,$amenities)
    {
        if(count($amenities) > 0)
        {
            foreach($amenities as $amenity_id=>$description)
            {
                $data[] = array(
                    'hotel_id'=>$hotel_id,
                    'amenity_id'=> $amenity_id,
                    'description'=>$description,
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id') ,
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id') ,
                    'client_id'         => $this->Client_id,
                );
            }
            $this->db->insert_batch('hotel_amenities', $data);
        }
    }
    public function insert_hotel_image($id,$data_image){
        foreach ($data_image as $key => $value) {
            $data[$key]['hotel_id'] = $id;
            $data[$key]['image'] = $value['image'];
            $data[$key]['show_img'] = $value['show_img'];
            $data[$key]['create_date'] = $value['create_date'];
        }
        $this->db->insert_batch('hotel_image', $data);
        return true;
    }
    public function update_hotel($data,$data_image,$remove_image,$remove_image_id,$id,$categories,$amenities,$other_charges=array()){
        // var_dump($categories);die();
        $this->db->update('hotel_master',$data,array('id'=>$this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id));
        $affected_rows = $this->db->affected_rows();
        //var_dump($affected_rows);die();
        if($affected_rows>=1 && $affected_rows!=''){
            if(!empty($data_image)){
                $this->insert_hotel_image($this->helper->decrypt_sha1($id),$data_image);
            }
            if(!empty($remove_image) && !empty($remove_image_id)){
                $this->remove_image($id,$remove_image,$remove_image_id);
            }
            $this->update_hotel_category($id,$categories);
            $this->update_hotel_ammenities($id,$amenities);
            $this->update_hotel_other_charges($this->helper->decrypt_sha1($id),$other_charges);
            return true;
        }
    }

    public function update_hotel_other_charges($hotel_id,$other_charges)
    {
        $this->db->delete('other_charges',array('hotel_id'=>$hotel_id));
        if(count($other_charges) > 0)
        {
            foreach ($other_charges as $other_charge) {
                $data[] = array(
                    'hotel_id' => $hotel_id,
                    'name'      => $other_charge['name'],
                    'type'      => $other_charge['type'],
                    'value'     => $other_charge['value'],
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id') ,
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id') ,
                    'client_id'         => $this->Client_id,
                );
            }
            $this->db->insert_batch('other_charges', $data);
        }
    }

    public function update_hotel_category($hotel_id,$categories)
    {
        //var_dump($hotel_id,$categories);die();
        if(count($categories) > 0)
        {
            foreach($categories as $cat_id=>$category)
            {
                $this->db->delete('hotel_category',array('hotel_id'=>$this->helper->decrypt_sha1($hotel_id)));
                $data[] = array(
                    'hotel_id'=>$this->helper->decrypt_sha1($hotel_id),
                    'cat_id'=> $cat_id,
                    'price'=>$category['price'],
                    'adult_capacity'=>$category['adult_capacity'],
                    'child_capacity'=>$category['child_capacity'],
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id') ,
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id') ,
                    'client_id'         => $this->Client_id,
                    'shareholder_price'=>!empty($category['shareholder_price']) ? $category['shareholder_price'] : $category['price'],
                    'staff_price'=>!empty($category['staff_price']) ? $category['staff_price'] : $category['price']
                );
            }
            $this->db->insert_batch('hotel_category', $data);
            //echo $this->db->last_query();die();
        }
        return true;
    }
    public function update_hotel_ammenities($hotel_id,$amenities)
    {  
        if(count($amenities) > 0)
        {
            foreach($amenities as $amenity_id=>$description)
            {
                $this->db->delete("hotel_amenities",array("hotel_id"=>$this->helper->decrypt_sha1($hotel_id)));
                $data[] = array(
                    'hotel_id'=>$this->helper->decrypt_sha1($hotel_id),
                    'amenity_id'=> $amenity_id,
                    'description'=>$description,
                    'create_date'=>date('Y-m-d H:i:s'),
                    'create_by'         => $this->session->userdata('user_id') ,
                    'update_date'       => date('Y-m-d H:i:s'), 
                    'update_by'         => $this->session->userdata('user_id') ,
                    'client_id'         => $this->Client_id,
                );
            }
            $this->db->insert_batch('hotel_amenities', $data);
            return true;
        }
    }
    public function remove_image($id,$remove_image,$remove_image_id){
        //  Start Remove Image from Folder  //
        $remove_image = explode(",", $remove_image);
        foreach ($remove_image as $key => $value) {
            unlink("assets/uploads/hotel_image/".$value);  // Remove main image
            unlink("assets/uploads/hotel_image/thumb/thumb_".$value);  // Remove Thumb image 
        }
        //  End Remove Image from Folder  //
        $remove_id = explode(',',$remove_image_id);
        foreach ($remove_id as $key => $value) {
            $this->db->delete('hotel_image',array('id'=>$value,'hotel_id'=>$this->helper->decrypt_sha1($id)));
        }
        return true;
    }
    public function select_hotel_by_id($id){
        //var_dump($id); die();
        return $this->db->get_where('hotel_master',array('id'=>$this->helper->decrypt_sha1($id)))->row();
    }
    public function get_other_charges($hotel_id)
    {
        return $this->db->get_where('other_charges',array('hotel_id'=>$hotel_id))->result_array();
    }
    public function delete_hotel($id){
        $row = $this->check_hotel_booked($id);
        if($row){
            return false;
        }else{
            $this->db->delete('hotel_master',array('id'=>$this->helper->decrypt_sha1($id),'client_id'=>$this->Client_id));
            $this->delete_image($id);
            return true;
        }
    }
    public function check_hotel_booked($id){
        $query = $this->db->get_where('booking',array('hotel_id'=>$this->helper->decrypt_sha1($id)))->num_rows();
        // print_r($query);
        // print_r($id);
        // die();
        return $query;
    }
    public function delete_image($id){
        $get_image = $this->get_image($id);
        if(!empty($get_image)){
            foreach ($get_image as $key => $value) {
                unlink("assets/uploads/hotel_image/".$value->image);
                unlink("assets/uploads/hotel_image/thumb/thumb_".$value->image);
            }
            $this->db->delete('hotel_image',array('hotel_id'=>$this->helper->decrypt_sha1($id)));
        }
        return true;
    }
    public function get_image($id){
        return $this->db->get_where('hotel_image',array('hotel_id'=>$this->helper->decrypt_sha1($id)))->result();
    }
    public function getStatedata(){    
        $query = $this->db->get('state');
        return $query->result();
    }
    public function get_city_by_state($data)
    {
       $this->db->where('StCode',$data);
       $query = $this->db->get('city');
       return $query->result();
    }
    public function select_hotel_image_by_hotel_id($id){
        return $this->db->get_where('hotel_image',array('hotel_id'=>$this->helper->decrypt_sha1($id)))->result();
    }
    public function select_hotel(){
        $this->db->where('client_id',$this->Client_id);
        $query = $this->db->get('hotel_master');
        return $query->result();
    }
    public function hotelsLocationWise(){
        $this->db->select('hotel_master.*,city.DistrictName,state.StateName,concat(DistrictName,", ",StateName) as location')->where('client_id',$this->Client_id)
        ->join('city','city.DistCode=hotel_master.city')
        ->join('state','state.StCode=hotel_master.state');
        $query = $this->db->get('hotel_master');
        $hotels= $query->result_array();
        $locationWiseHotels = array();
        $locationWiseHotels['India'][0]="All Hotels";
        $locations = array_unique(array_column($hotels, 'location'));
        foreach($locations as $location)
        {
            $locationWiseHotels[$location] = array();
            foreach($hotels as $hotel)
            {
                if($hotel['location']==$location)
                {
                    $locationWiseHotels[$location][$hotel['id']] =$hotel['hotel_name'];
                }
            }
           
        }
        //var_dump($locationWiseHotels);die();

        return $locationWiseHotels;
    }
    public function get_price_by_room_type($id){
        $this->db->select('price')
        ->from('category')
        ->where('id',$id)
        ->where('client_id',$this->Client_id);
        $query = $this->db->get()->row();
        return $query;
    }
    public function insert_room($id,$data,$category = array())
    {
        foreach ($data as $room_data) {
            $this->db->insert("room",$room_data);
            $room_id = $this->db->insert_id();
            if($room_id && !empty($category)){
                foreach ($category as $key => $value) {
                    $data_value[$key]=array(
                        'hotel_id'      => $id ,
                        'room_id'       => $room_id ,
                        'room_type'     => $key ,
                        'parity'        => $value['priority'],
                        'create_by'     => $this->session->userdata('user_id') ,
                        'create_date'   => date('Y-m-d H:i:s') ,
                        'client_id'     => $this->Client_id ,
                    );
                }
                $this->db->insert_batch("room_type",$data_value);
            }
        }
        return true;
    }
    public function update_room($data,$id){
        $this->db->update('room',$data,array("id"=>$this->helper->decrypt_sha1($id)));
        $this->db->delete('room_type',array('room_id'=>$this->helper->decrypt_sha1($id),'hotel_id'=>$data['hotel_id'],'client_id'=>$this->Client_id));
        $this->insert_room_type($data['hotel_id'],$this->helper->decrypt_sha1($id));
        return true;
    }
    public function insert_room_type($id,$room_id){
        foreach ($this->input->post('room_type') as $key => $value) {
            $data_value[$key]=array(
                'hotel_id'      => $id ,
                'room_id'       => $room_id ,
                'room_type'     => $this->input->post('room_type')[$key] ,
                'price'         => $this->input->post('room_price')[$key] ,
                'create_by'     => $this->session->userdata('user_id') ,
                'create_date'   => date('Y-m-d H:i:s') ,
                'client_id'     => $this->Client_id ,
            );
        }
        $this->db->insert_batch("room_type",$data_value);
        return true;
    }
    public function select_room_by_id($id){
        $query = $this->db->get_where('room',array("id"=>$this->helper->decrypt_sha1($id),"client_id"=>$this->Client_id))->row();
        $query->room_type = $this->select_room_type_by_id($id,$query->hotel_id);
        return $query;
    }
    public function select_room_type_by_id($id,$hotel_id){
        return $this->db->get_where('room_type',array('room_id'=>$this->helper->decrypt_sha1($id),"hotel_id"=>$hotel_id,"client_id"=>$this->Client_id))->result();
    }

    public function allRoomTypesForHotel($hotelId=0)
    {
        // SELECT mcs_category.*,mcs_hotel_category.price FROM `mcs_category` 
        // left join mcs_hotel_category on(mcs_hotel_category.cat_id=mcs_category.id and mcs_hotel_category.hotel_id = 39)
        // where  mcs_category.client_id=1
        $this->db->select('category.*,hotel_category.price as categoryPrice,hotel_category.adult_capacity as adult_capacity, hotel_category.child_capacity as child_capacity,hotel_category.shareholder_price,hotel_category.staff_price,hotel_category.id as hotel_category_id')
        ->from('category')
        ->join('hotel_category',"hotel_category.cat_id=category.id and hotel_category.hotel_id=$hotelId",'left')
        ->where('category.client_id',$this->Client_id);
        $query = $this->db->get();
        return $query->result();
    }

    public function allAminitiesForHotel($hotelId=0)
    {
        $this->db->select('amenities.*,hotel_amenities.description as amenityDescription,hotel_amenities.id as hotel_amenities_id')
        ->from('amenities')
        ->join('hotel_amenities',"hotel_amenities.amenity_id=amenities.id and hotel_amenities.hotel_id=$hotelId",'left')
        ->where('amenities.client_id',$this->Client_id);
        $query = $this->db->get();
        return $query->result();
    }
    public function get_room_cat($id){
        $this->db->select('*')
        ->from('room_type')
        ->where('room_id',$this->helper->decrypt_sha1($id))
        ->where('client_id',$this->Client_id);
        $q=$this->db->get();
        return $q->result();
    }
    public function edit_room($id,$hotel_id,$data,$category=array()){
        if($this->db->update('room',$data,array('id'=> $id,'hotel_id'=>$hotel_id))){
            if(!empty($category)){
                $this->db->delete('room_type',array('room_id'=>$id,'hotel_id'=>$hotel_id));
                foreach ($category as $key => $value) {
                    $data_value[$key]=array(
                        'hotel_id'      => $hotel_id ,
                        'room_id'       => $id ,
                        'room_type'     => $key ,
                        'parity'        => $value['priority'],
                        // 'price'         => $this->input->post('room_price')[$key] ,
                        'create_by'     => $this->session->userdata('user_id') ,
                        'create_date'   => date('Y-m-d H:i:s') ,
                        'client_id'     => $this->Client_id ,
                    );
                }
                $this->db->insert_batch("room_type",$data_value);
                return true;
            }
            return true;
        }
    }
    public function get_hotel_name($id){
        $this->db->select('*')
        ->from('hotel_master')
        ->where('id',$this->helper->decrypt_sha1($id));
        $q=$this->db->get();
        return $q->row()->hotel_name;
    }
    public function delete_room($id,$hotel_id){
        $row = $this->check_room_booking($id,$hotel_id);
        if($row>0){
            return false;
        }else{
            $this->db->delete('room',array('hotel_id'=>$hotel_id,"id"=>$id));
            return true;
        }
    }
    public function check_room_booking($id,$hotel_id){
        $query = $this->db->get_where('booking_room',array('hotel_id'=>$hotel_id,"room_id"=>$id))->num_rows();
        return $query;
    }
    public function select_hotel_details_by_id($id){
        $this->db->select('hotel_name,description,addrs,StateName as state,DistrictName as city,pin_code,contact,status,booking_before_day,latitude,longitude,checkin_time,checkout_time')
        ->from('hotel_master')
        ->join('state','hotel_master.state=state.StCode','left')
        ->join('city','hotel_master.city=city.DistCode','left')
        ->where('id',$id);
        $query = $this->db->get()->row();
        $query->hotel_image=$this->select_hotel_image_by_id($id);
        $query->hotel_room_type = $this->select_hotel_room_type_by_id($id);
        $query->hotel_amenities = $this->select_hotel_amenities_by_id($id);
        $query->other_charges = $this->get_other_charges($id);
        return $query;
    }
    public function select_hotel_image_by_id($id){
        return $this->db->get_where('hotel_image',array('hotel_id'=>$id))->result();
    }
    public function select_hotel_room_type_by_id($id){
        $this->db->select('hotel_category.id as id,hotel_id,name as cat_name,adult_capacity,child_capacity,price')
        ->from('hotel_category')
        ->join('category','hotel_category.cat_id=category.id','left')
        ->where('hotel_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function select_hotel_amenities_by_id($id){
        $this->db->select('hotel_amenities.id as id,amenity_name,hotel_amenities.description as description')
        ->from('hotel_amenities')
        ->join('amenities','hotel_amenities.amenity_id=amenities.id','left')
        ->where('hotel_id',$id);
        $query = $this->db->get()->result();
        return $query;
    }
    public function select_hotel_booking_by_id($id){
        $this->db->select('booking_room.id as id,booking_room.create_date,booking_room.from_date,booking_room.to_date,booking_room.rate,`room_no`,name as category_name,CONCAT(first_name," ",last_name) as user_name,booking.status as booking_status')
        ->from('booking_room')
        ->join('room','room.id=booking_room.room_id','left')
        ->join('category','booking_room.room_type=category.id','left')
        ->join('booking','booking_room.booking_id=booking.id','left')
        ->join('users','booking.user_id=users.id')
        ->where('booking_room.hotel_id',$id);
        $query = $this->db->get();
        return $query->result();
    }

    public function itemStock($item_id,$hotel_id)
    {
        $q = $this->db->select("ifnull(sum({$this->db->dbprefix('allocation')}.alloted_quantity),0) as alloted_quantity,ifnull(sum({$this->db->dbprefix('allocation')}.discarded_quantity),0) as discarded_quantity")
        ->from('allocation')
        ->where('hotel_id',$hotel_id)
        ->where('item_id',$item_id)->get();

       // echo $this->db->last_query(); die();
        if($q->num_rows() > 0)
        {
            $row = $q->row();
            return $row->alloted_quantity - $row->discarded_quantity;
        }
        return 0;
    }

    public function addAllocation($allocation_data,$allocation_items)
    {
        $this->db->trans_begin();
        if($this->db->insert('allocation_master',$allocation_data))
        {
            $allocation_id = $this->db->insert_id();
            //$this->site->updateReference('purchase');
            foreach ($allocation_items as $item) {
                $item['allocation_id'] = $allocation_id;
                $this->db->insert('allocation',$item);
                if(!empty($item['alloted_quantity']))
                {
                    $this->db->set('quantity',"quantity - " . $item['alloted_quantity'],false)
                    ->where('id',$item['item_id']);
                    $this->db->update('facility');
                }
            }
        }
        if ($this->db->trans_status() === FALSE)
        {
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
                return true;
        }
        $this->session->set_flashdata('error','Something went wrong!!!');
        return false;
    }

    public function getAllocations($allocation_id)
    {
        return $this->db->get_where('allocation',array('allocation_id'=>$allocation_id))->result();
    }

    public function GetHotelByClient($client_id)
    {
        $q = $this->db->get_where('hotel_master',array('client_id'=>$client_id));
        return $q->result();
    }
}