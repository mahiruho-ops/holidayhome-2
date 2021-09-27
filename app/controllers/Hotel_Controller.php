<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Hotel_Controller extends MY_Controller
{
	
	function __construct()
	{
		parent::__construct();
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();

	}
    public function create_bed(){
        
        $this->form_validation->set_rules('bed_name', lang("Bed Name"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'bed_name'        => $this->input->post('bed_name') ,
                'create_date'       => date('Y-m-d H:i:s'), 
                'create_by'         => $this->session->userdata('user_id') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
                'client_id'         => $this->Client_id,
            );       
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->insert_bed($data))
        {
            $this->session->set_flashdata("message","Bed Inserted Successfully ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->load->view($this->theme . 'hotel/create_bed', $this->data);
        }
    }
    public function list_bed(){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'hotel', 'page' => lang('Hotel Master')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
        $this->page_construct('hotel/list_bed', $meta, $this->data);
    }
    public function modify_bed($id){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        $this->form_validation->set_rules('bed_name', lang("Bed Name"), 'required');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'bed_name'        => $this->input->post('bed_name') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
            );  
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->update_bed($data,$id))
        {
            $this->session->set_flashdata("message","Bed Update Successfully ");
            redirect($_SERVER["HTTP_REFERER"]);
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['sel_bed'] = $this->Hotel_Model->select_bed_by_id($id);
            $this->data['id'] = $id;
            $this->load->view($this->theme . 'hotel/update_bed', $this->data);
        }
    }
    public function remove_bed($id){
        if ( ! $this->loggedIn) {
            redirect('login');
        }
        if($id!=''&& !empty($id))
        {
            $this->Hotel_Model->delete_bed($id);
            $this->session->set_flashdata("message","Bed Deleted Successfully");
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }
    public function index(){
        
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Hotels'));
        $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
        $this->page_construct('hotel/list_hotel', $meta, $this->data);
    }
    public function create_hotel(){
        //var_dump($this->input->post());die();
        $categories = $this->input->post('hotel_category');
        $this->form_validation->set_rules('hotel_name', lang("Hotel Name"), 'required');
        $this->form_validation->set_rules('description', "Short description", 'required|max_length[400]');
        $this->form_validation->set_rules('addrs', lang("Address"), 'required');
        $this->form_validation->set_rules('contact', lang('Contact'),'numeric|max_length[10]');
        $this->form_validation->set_rules('booking_before_day',lang("Booking Before Day"),'required|numeric');
        $this->form_validation->set_rules('hotel_category[]', "Hotel category", 'required',array('required' => 'You must select atleast one category.'));
        //var_dump($this->form_validation->run(),validation_errors(), $this->input->post('hotel_category'));die();
        if($this->form_validation->run() === true)
        { 
            // if(empty($this->input->post('hotel_category')))
            // {

            // }
            $data = array(
                'hotel_name'        => $this->input->post('hotel_name') , 
                'addrs'             => $this->input->post('addrs') ,
                'description'       => $this->input->post("description"),
                'long_description'  => $this->input->post("long_description"),
                'city'              => $this->input->post('city') ,
                'state'             => $this->input->post('state') ,
                'country'           => 'India' ,
                'pin_code'          => $this->input->post('pin_code') ,
                'latitude'          => $this->input->post('latitude') ,
                'longitude'         => $this->input->post('longitude') ,
                'contact'           => $this->input->post('contact') ,
                'create_date'       => date('Y-m-d H:i:s'), 
                'create_by'         => $this->session->userdata('user_id') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
                'client_id'         => $this->Client_id,
                'status'            => $this->input->post('status') ,
                'booking_before_day'=> $this->input->post('booking_before_day') ,
                'checkin_time'      => $this->input->post('checkin_time') ,
                'checkout_time'     => $this->input->post('checkout_time'),
                'caution_money'     => $this->input->post('caution_money')
            );
            $data_image = array();
            $i=0;
            //  Start Multiple Image Upload  //
            foreach ($_FILES['pro_image']['name'] as $key => $value) {
                if(!empty($value)){
                    $_FILES['file']['name']       = $_FILES['pro_image']['name'][$key];
                    $_FILES['file']['type']       = $_FILES['pro_image']['type'][$key];
                    $_FILES['file']['tmp_name']   = $_FILES['pro_image']['tmp_name'][$key];
                    $_FILES['file']['error']      = $_FILES['pro_image']['error'][$key];
                    $_FILES['file']['size']       = $_FILES['pro_image']['size'][$key];

                    // File upload configuration
                    $config['upload_path'] = 'assets/uploads/hotel_image/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['overwrite'] = FALSE;
                    $config['remove_spaces'] = TRUE;
                    $type_name = explode("/",$_FILES['pro_image']['type'][$key]);
                    $image_name = rand(0,99999).date('YmdHis').".".$type_name[1];
                    $config['file_name'] = $image_name;

                    // Load and initialize upload library
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    // Upload file to server
                    if (!$this->upload->do_upload('file')) {
                        $error = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata("error","Something went wrong ! File Type error in Image !!");
                    } else {
                        unset($config);
                        //  Start Upload Multiple Thumb Image  //
                        $config['upload_path'] = 'assets/uploads/hotel_image/thumb/';
                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
                        $config['overwrite'] = FALSE;
                        $config['remove_spaces'] = TRUE;
                        $thumb = "thumb_".$image_name;
                        $config['file_name'] = $thumb;
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
                        if($this->upload->do_upload('file')){
                            //  start Resize Multiple Image  //
                            $image_data =   $config['upload_path'].$thumb;
                            $configer['image_library'] = 'gd2';
                            $configer['source_image'] = $image_data;
                            $configer['create_thumb']     = FALSE;
                            $configer['maintain_ratio']   = FALSE;
                            $configer['quality'] = '100%';
                            $configer['width'] = 100;
                            $configer['height'] = 100;
                            $this->load->library('image_lib');
                            $this->image_lib->initialize($configer);
                            $this->image_lib->resize();
                            //  End Resize Multiple Image  //
                        }
                        //  End Upload Multiple Thumb Image  //
                        $data_image[$i]['image'] = $image_name;
                        $data_image[$i]['show_img'] = (in_array($i,$this->input->post('show_img'))?"Yes":"No");
                        $data_image[$i]['create_date'] = date("Y-m-d H:i:s");
                        $i++;
                    }
                }
            }
            $categories = $this->input->post('hotel_category');
            $amenities = $this->input->post('amenity_description');
            $other_charges = array();
            if($this->input->post('other_charges_applicable') == 1)
            {
                $other_charges = $this->input->post('other_charges');
            }
        }
        if($this->form_validation->run() === true && !empty($categories) && $this->Hotel_Model->insert_hotel($data,$data_image,$categories,$amenities,$other_charges))
        {
            $this->session->set_flashdata("message","Hotel added successfully ");
            redirect(AUTHOR_URL."hotel");
        }
        else
        {
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')),array('link'=>base_url('admin/hotel'),'page'=>'Hotels'), array('link' => '#', 'page' => 'New Hotel'));
            $meta = array('page_title' => lang('Add Hotel'), 'bc' => $bc);
            $this->data['categories'] = $this->Hotel_Model->allRoomTypesForHotel();
            $this->data['amenities'] = $this->Hotel_Model->allAminitiesForHotel();
            $this->page_construct('hotel/create_hotel', $meta, $this->data);
        }
    }
    public function modify_hotel(){
        // var_dump($this->input->post());die();
        $id = $this->input->get_post('id');
        $this->form_validation->set_rules('hotel_name', lang("Hotel Name"), 'required');
        $this->form_validation->set_rules('description', "Short description", 'required|max_length[400]');
        $this->form_validation->set_rules('addrs', lang("Address"), 'required');
        $this->form_validation->set_rules('booking_before_day',lang("Booking Before Day"),'required|numeric');
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'hotel_name'        => $this->input->post('hotel_name') , 
                'addrs'             => $this->input->post('addrs') ,
                'description'       => $this->input->post("description"),
                'long_description'  => $this->input->post("long_description"),
                'city'              => $this->input->post('city') ,
                'state'             => $this->input->post('state') ,
                'country'           => 'India',
                'pin_code'          => $this->input->post('pin_code') ,
                'latitude'          => $this->input->post('latitude') ,
                'longitude'         => $this->input->post('longitude') ,
                'contact'           => $this->input->post('contact') ,
                'update_date'       => date('Y-m-d H:i:s'), 
                'update_by'         => $this->session->userdata('user_id') ,
                'status'            => $this->input->post('status') ,
                'booking_before_day'=> $this->input->post('booking_before_day') ,
                'checkin_time'      => $this->input->post('checkin_time') ,
                'checkout_time'     => $this->input->post('checkout_time'),
                'caution_money'     => $this->input->post('caution_money')
            );
            $data_image = array();
            $i=0;
            //  Start Multiple Image Upload  //
            foreach ($_FILES['pro_image']['name'] as $key => $value) {
                if(!empty($value)){
                    $_FILES['file']['name']       = $_FILES['pro_image']['name'][$key];
                    $_FILES['file']['type']       = $_FILES['pro_image']['type'][$key];
                    $_FILES['file']['tmp_name']   = $_FILES['pro_image']['tmp_name'][$key];
                    $_FILES['file']['error']      = $_FILES['pro_image']['error'][$key];
                    $_FILES['file']['size']       = $_FILES['pro_image']['size'][$key];

                    // File upload configuration
                    $config['upload_path'] = 'assets/uploads/hotel_image/';
                    $config['allowed_types'] = 'jpg|jpeg|png|gif';
                    $config['overwrite'] = FALSE;
                    $config['remove_spaces'] = TRUE;
                    $type_name = explode("/",$_FILES['pro_image']['type'][$key]);
                    $image_name = rand(0,99999).date('YmdHis').".".$type_name[1];
                    $config['file_name'] = $image_name;

                    // Load and initialize upload library
                    $this->load->library('upload', $config);
                    $this->upload->initialize($config);

                    // Upload file to server
                    if (!$this->upload->do_upload('file')) {
                        $error = array('error' => $this->upload->display_errors());
                        $this->session->set_flashdata("error","Something went wrong ! File Type error in Image !!");
                    } else {
                        unset($config);
                        //  Start Upload Multiple Thumb Image  //
                        $config['upload_path'] = 'assets/uploads/hotel_image/thumb/';
                        $config['allowed_types'] = 'jpg|jpeg|png|gif';
                        $config['overwrite'] = FALSE;
                        $config['remove_spaces'] = TRUE;
                        $thumb = "thumb_".$image_name;
                        $config['file_name'] = $thumb;
                        $this->load->library('upload', $config);
                        $this->upload->initialize($config);
                        if($this->upload->do_upload('file')){
                            //  start Resize Multiple Image  //
                            $image_data =   $config['upload_path'].$thumb;
                            $configer['image_library'] = 'gd2';
                            $configer['source_image'] = $image_data;
                            $configer['create_thumb']     = FALSE;
                            $configer['maintain_ratio']   = FALSE;
                            $configer['quality'] = '100%';
                            $configer['width'] = 100;
                            $configer['height'] = 100;
                            $this->load->library('image_lib');
                            $this->image_lib->initialize($configer);
                            $this->image_lib->resize();
                            //  End Resize Multiple Image  //
                        }
                        //  End Upload Multiple Thumb Image  //
                        $data_image[$i]['image'] = $image_name;
                        $data_image[$i]['show_img'] = (in_array($i,$this->input->post('show_img'))?"Yes":"No");
                        $data_image[$i]['create_date'] = date("Y-m-d H:i:s");
                        $i++;
                    }
                }
            }
            $remove_image = $this->input->post('img');
            $remove_image_id = $this->input->post('img_id');
            $categories = $this->input->post('hotel_category');
            $amenities = $this->input->post('amenity_description');
            $other_charges = array();
            if($this->input->post('other_charges_applicable') == 1)
            {
                $other_charges = $this->input->post('other_charges');
            }
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->update_hotel($data,$data_image,$remove_image,$remove_image_id,$id,$categories,$amenities,$other_charges))
        {
            $this->session->set_flashdata("message","Hotel Updated Successfully ");
            redirect(AUTHOR_URL."hotel");
        }
        else
        {
            $this->data['id'] = urlencode($id);
            //var_dump($id);die();
            $this->data['get_hotel'] = $this->Hotel_Model->select_hotel_by_id($id);
            $this->data['get_hotel']->other_charges = $this->Hotel_Model->get_other_charges($this->helper->decrypt_sha1($id));
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => base_url('admin/hotel'), 'page' => 'Hotels'),array('link'=>'#','page'=>$this->data['get_hotel']->hotel_name));
            $meta = array('page_title' => lang('Update Hotel'), 'bc' => $bc);
            $this->data['get_hotel_image'] = $this->Hotel_Model->select_hotel_image_by_hotel_id($id);
            $this->data['state']=$this->Hotel_Model->getStatedata();
            $this->data['categories'] = $this->Hotel_Model->allRoomTypesForHotel($this->helper->decrypt_sha1($id));
            $this->data['amenities'] = $this->Hotel_Model->allAminitiesForHotel($this->helper->decrypt_sha1($id));
            $this->page_construct('hotel/update_hotel', $meta, $this->data);
        }
    }
    public function remove_hotel(){
        $id = $this->input->get('id');
        if($id!=''&& !empty($id))
        {
            $result = $this->Hotel_Model->delete_hotel($id);
            if($result===false){
                $this->session->set_flashdata("error","This hotel has some booking, can not be deleted!");
                redirect(AUTHOR_URL."hotel");
            }else{
                $this->session->set_flashdata("message","Hotel Deleted Successfully");
                redirect(AUTHOR_URL."hotel");
            }
        }
    }
    public function create_room(){
        $id = $this->input->get_post('id');
        $decrypted_id = $this->helper->decrypt_sha1($id);
        //var_dump($this->input->post());die();
        $this->form_validation->set_rules('room_no[]', lang("Room No"), 'required');
        $this->form_validation->set_rules('floor_no', lang("Floor No"), 'required');
        $this->form_validation->set_rules('status', lang("Status"), 'required');
        $this->form_validation->set_rules('category[]', lang('Category Name'), 'required',array('required'=>"A room must belong to at least one category."));
        if($this->form_validation->run() === true)
        { 

            $room_no = $this->input->post('room_no');
           // var_dump($room_no);die();
            $data = array();
            if(!empty($room_no) && count($room_no) > 0)
            {
                foreach ($room_no as $roomno) {
                    $data[] = array(
                        'hotel_id'        => $decrypted_id , 
                        'room_no'         => $roomno ,
                        'floor_no'        => $this->input->post('floor_no') ,
                        'client_id'       => $this->Client_id ,
                        'create_by'       => $this->session->userdata('user_id') ,
                        'create_date'     => date('Y-m-d H:i:s'), 
                        'update_date'     => date('Y-m-d H:i:s'), 
                        'update_by'       => $this->session->userdata('user_id') ,
                        'status'          => $this->input->post('status') ,
                    );
                }
            }
            $category = $this->input->post('category');
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->insert_room($decrypted_id,$data,$category))
        {
            $this->session->set_flashdata("message","Room added Successfully ");
            redirect(AUTHOR_URL."hotel/list-room/?id=".urlencode($id));
        }
        else
        {
            $hotel = $this->Booking_Model->get_hotel_details($decrypted_id,1);
            $this->data['hotel'] = $hotel;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/hotel'), 'page' => 'Hotels'),array('link'=>base_url('admin/hotel/view-hotel?id='. $id),'page'=>$hotel->hotel_name),array('link'=>base_url('admin/hotel/list-room?id=' . $id),'page'=>'Rooms'),array('link'=>'#','page'=>"New Room"));
            $meta = array('page_title' => 'New Room', 'bc' => $bc);
            $this->data['id'] = $id;
            $this->data['get_category'] = $this->Category_Model->select_category();
            $this->data['get_hotelcategory'] = $this->Category_Model->select_hotel_category($id);
            $this->data['get_bed'] = $this->Hotel_Model->selecty_bed();
            $this->page_construct('hotel/create_room', $meta, $this->data);
        }
    }
    public function list_room(){
        $hotel_id = $this->input->get('id');
        $hotel = $this->Booking_Model->get_hotel_details($this->helper->decrypt_sha1($hotel_id),1);
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['hotel_id']=urlencode($hotel_id);
        $this->data['hotel_name'] = $hotel->hotel_name;
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')),array('link'=>base_url('admin/hotel'),'page'=>'Hotels'),array('link'=>base_url('admin/hotel/view-hotel?id='.urlencode($hotel_id)),'page'=>$hotel->hotel_name), array('link' => '#', 'page' => 'Rooms'));
        $meta = array('page_title' => 'Rooms in ' . $this->data['hotel_name'], 'bc' => $bc);
        $this->page_construct('hotel/list_room', $meta, $this->data);
    }
    public function modify_room(){
        $id = $this->input->get_post('id');
        $hotel_id = $this->input->get_post('hotel_id');
        $decrypted_id = $this->helper->decrypt_sha1($id);
        $decrypted_hotel_id = $this->helper->decrypt_sha1($hotel_id);
        $this->form_validation->set_rules('room_no', lang("Room No"), 'required');
        $this->form_validation->set_rules('floor_no', lang("Floor No"), 'required');
        $this->form_validation->set_rules('status', lang("Status"), 'required');
        $this->form_validation->set_rules('category[]', lang('Category Name'), 'required',array('required'=>"A room must belong to at least one category."));
        if($this->form_validation->run() === true)
        { 
            $data = array(
                'hotel_id'        => $decrypted_hotel_id , 
                'room_no'         => $this->input->post('room_no') ,
                'floor_no'        => $this->input->post('floor_no') ,
                'client_id'       => $this->Client_id ,
                'update_date'     => date('Y-m-d H:i:s'), 
                'update_by'       => $this->session->userdata('user_id') ,
                'status'          => $this->input->post('status') ,
            );
            $category = $this->input->post('category');
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->edit_room($decrypted_id,$decrypted_hotel_id,$data,$category))
        {
            $this->session->set_flashdata("message","Room Updated Successfully ");
            redirect(AUTHOR_URL."hotel/list-room?id=".urlencode($hotel_id));
        }
        else
        {
            $hotel = $this->Booking_Model->get_hotel_details($decrypted_hotel_id,1);
            $this->data['get_room'] = $this->Hotel_Model->select_room_by_id($id);
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            
            $bc = array(array('link' => base_url('admin'), 'page' => lang('home')),array('link'=>base_url('admin/hotel'),'page'=>'Hotels'),array('link'=>base_url('admin/hotel/view-hotel?id='.$hotel_id),'page'=>$hotel->hotel_name), array('link' => base_url('admin/hotel/list-room?id=' . $hotel_id), 'page' => 'Rooms'),array('link'=>'#','page'=>$this->data['get_room']->room_no));
            $meta = array('page_title' => 'Room #' . $this->data['get_room']->room_no . ' of ' . $hotel->hotel_name,'bc'=>$bc);
            $this->data['id'] = $id;
            $this->data['hotel_id']=$hotel_id;
            $this->data['hotel_name'] = $hotel->hotel_name;
            $this->data['get_category'] = $this->Category_Model->select_category();
            $this->data['get_hotelcategory'] = $this->Category_Model->select_hotel_category($hotel_id);
            $this->data['room_cat'] = $this->Hotel_Model->get_room_cat($id);
            $this->page_construct('hotel/update_room', $meta, $this->data);
        }
    }
    public function success_pay(){
        echo "hii";
        print_r($_POST);
        die();
    }
    public function delete_room(){
        $id = $this->input->get('id');
        $hotel_id = $this->input->get('hotel_id');
        $result = $this->Hotel_Model->delete_room($this->helper->decrypt_sha1($id),$this->helper->decrypt_sha1($hotel_id));
        if($result==true){
            $this->session->set_flashdata("message","Room Deleted Successfully ");
            redirect(AUTHOR_URL."hotel/list-room/?id=".urlencode($hotel_id));
        }else{
            $this->session->set_flashdata("error","This room has some booking, can not be deleted.");
            redirect(AUTHOR_URL."hotel/list-room/?id=".urlencode($hotel_id));
        }
    }
    public function view_hotel(){
        $id = $this->input->get('id');
        $this->data['sel_hotel'] = $this->Hotel_Model->select_hotel_details_by_id($this->helper->decrypt_sha1($id));
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/hotel'), 'page' => lang('Hotels')),array('link'=>'#','page'=>$this->data['sel_hotel']->hotel_name));
        $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
        $this->data['sel_booking'] = $this->Hotel_Model->select_hotel_booking_by_id($this->helper->decrypt_sha1($id));
        $this->data['id'] =urlencode($id);
        $this->page_construct('hotel/view_hotel', $meta, $this->data);
    }

    public function itemAllocation()
    {
        $hotel_id = $this->input->get_post('id');
        $hotel = $this->Booking_Model->get_hotel_details($hotel_id);
        
        $this->form_validation->set_rules('allotment_date','Date', 'required');
        
        $this->form_validation->set_rules('item[]','Items', 'required',array('required'=>'Please add some items into list.'));
        if($this->form_validation->run() === true)
        { 
            // var_dump($this->input->post());die();

            $allocation_data = array(
                'allotment_date'   => $this->sma->toDbDate($this->input->post('allotment_date')),
                'hotel_id'          => $hotel_id,
                'reference_no'      => $this->input->post('reference_no'),
                'total_allocation'  => $this->input->post('total_allocation'),
                'total_discard'  => $this->input->post('total_discard'),
                'client_id'         => $this->Client_id,
                'created_by'        => $this->session->userdata('user_id') ,
                'created_on'        => date('Y-m-d H:i:s'), 
                'updated_on'        => date('Y-m-d H:i:s'), 
                'updated_by'         => $this->session->userdata('user_id') ,
            );

            
            $allocation_items = array();
            foreach ($this->input->post('item') as $item) {
                $allocation_items[] = array(
                    'allotment_date'   => $this->sma->toDbDate($this->input->post('allotment_date')),
                    'hotel_id' => $hotel_id,
                    'item_id' => $item['id'],
                    'item_name'=> $item['name'],
                    'alloted_quantity'=>$item['new_allocation'],
                    'discarded_quantity'=>$item['new_discard'],
                    'client_id'         => $this->Client_id
                );
            }
            //var_dump($purchase_data,$purchase_items);die();
        }
        if($this->form_validation->run() === true && $this->Hotel_Model->addAllocation($allocation_data,$allocation_items))
        {
            $this->session->set_flashdata("message","Items alloted successfully");
            redirect('admin/hotel/allocation-list?id='.$hotel_id);
        }
        else
        {
            $this->data['hotel'] = $hotel;
            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/hotel'), 'page' => 'Hotels'),array('link'=>base_url('admin/hotel/view-hotel?id=' . $hotel_id),'page'=>$hotel['hotel_name']),array('link'=>'#','page'=>"Item Allocation"));
            $meta = array('page_title' => 'Item allocation in ' . $hotel['hotel_name'], 'bc' => $bc);
            $this->page_construct('hotel/itemAllocation', $meta, $this->data);
        }
    }

    public function allocationList()
    {
        $hotel_id = $this->input->get('id');
        $hotel = $this->Booking_Model->get_hotel_details($this->helper->decrypt_sha1($hotel_id));
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['hotel_id'] = $hotel_id;
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => base_url('admin/hotel'), 'page' => 'Hotels'),array('link'=>base_url('admin/hotel/view-hotel?id=' . $hotel_id),'page'=>$hotel['hotel_name']),array('link'=>'#','page'=>"Allocation List"));
            $meta = array('page_title' => 'Allocation list in ' . $hotel['hotel_name'], 'bc' => $bc);
        $this->page_construct('hotel/allocationList', $meta, $this->data);
    }

    public function allocation()
    {
        $id = $this->input->get_post('id');
        $allocation = $this->Hotel_Model->getAllocations($id);
        $this->data['allocations'] = $allocation;
        $this->load->view($this->theme . 'hotel/allocation', $this->data);
    }
}