<?php defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {
   public $controlle_default = '';
    function __construct()
    {
        parent::__construct();

       // $this->controlle_default = $this->controller_permission();
        //self::$controlle_default = $this->controller_permission();
        $this->Settings = $this->site->get_setting();
        //$this->user_group = json_decode($this->controller_permission());
        if($sma_language = $this->input->cookie('sma_language', TRUE)) {
            $this->config->set_item('language', $sma_language);
            $this->lang->load('sma', $sma_language);
            $this->Settings->user_language = $sma_language;
        } else {
            $this->config->set_item('language', $this->Settings->language);
            $this->lang->load('sma', $this->Settings->language);
            $this->Settings->user_language = $this->Settings->language;
        }
        if($rtl_support = $this->input->cookie('sma_rtl_support', TRUE)) {
            $this->Settings->user_rtl = $rtl_support;
        } else {
            $this->Settings->user_rtl = $this->Settings->rtl;
        }
        $this->theme = $this->Settings->theme.'/views/';
        if(is_dir(VIEWPATH.$this->Settings->theme.DIRECTORY_SEPARATOR.'assets'.DIRECTORY_SEPARATOR)) {
            $this->data['assets'] = base_url() . 'themes/' . $this->Settings->theme . '/assets/';
        } else {
            $this->data['assets'] = base_url() . 'themes/default/assets/';
        }

        $this->load->library('ion_auth');

        $this->data['Settings'] = $this->Settings;
        $this->data['dt_types'] = $this->site->getDocumentTypes();
        $this->data['departments'] = $this->site->getDepartments();
        
        $this->loggedIn = $this->sma->logged_in();
 //
        if($this->loggedIn) {

            $this->Admin = $this->sma->in_group('admin') ? TRUE : NULL;
            $this->data['Admin'] = $this->Admin;
            $this->Owner = $this->Admin;
            $this->Client_id = $this->helper->decrypt_sha1($this->session->userdata('client_id'));
            $this->Operator = $this->sma->in_group('operator') ? TRUE : NULL;
            $this->data['Operator'] = $this->operator;
            if($sd = $this->site->getDateFormat($this->Settings->dateformat)) {
                $dateFormats = array(
                    'js_sdate' => $sd->js,
                    'php_sdate' => $sd->php,
                    'mysq_sdate' => $sd->sql,
                    'js_ldate' => $sd->js . ' hh:ii',
                    'php_ldate' => $sd->php . ' H:i',
                    'mysql_ldate' => $sd->sql . ' %H:%i'
                    );
            } else {
                $dateFormats = array(
                    'js_sdate' => 'mm-dd-yyyy',
                    'php_sdate' => 'm-d-Y',
                    'mysq_sdate' => '%m-%d-%Y',
                    'js_ldate' => 'mm-dd-yyyy hh:ii:ss',
                    'php_ldate' => 'm-d-Y H:i:s',
                    'mysql_ldate' => '%m-%d-%Y %T'
                    );
            }
            
            if(!$this->Admin) {
                $gp = $this->site->checkPermissions();
                $this->GP = $gp[0];
                $this->data['GP'] = $gp[0];
            } else {
                $this->data['GP'] = NULL;
            }
            $this->dateFormats = $dateFormats;
            $this->data['dateFormats'] = $dateFormats;
            //$this->data['user_permission_id'] = $this->controller_permission();
            $this->load->language('calendar');
            //$this->default_currency = $this->Settings->currency_code;
            //$this->data['default_currency'] = $this->default_currency;
            $this->m = strtolower($this->router->fetch_class());
            $this->v = strtolower($this->router->fetch_method());
            $this->data['m']= $this->m;
            $this->data['v'] = $this->v;
            $this->data['dt_lang'] = json_encode(lang('datatables_lang'));
            $this->data['dp_lang'] = json_encode(array('days' => array(lang('cal_sunday'), lang('cal_monday'), lang('cal_tuesday'), lang('cal_wednesday'), lang('cal_thursday'), lang('cal_friday'), lang('cal_saturday'), lang('cal_sunday')), 'daysShort' => array(lang('cal_sun'), lang('cal_mon'), lang('cal_tue'), lang('cal_wed'), lang('cal_thu'), lang('cal_fri'), lang('cal_sat'), lang('cal_sun')), 'daysMin' => array(lang('cal_su'), lang('cal_mo'), lang('cal_tu'), lang('cal_we'), lang('cal_th'), lang('cal_fr'), lang('cal_sa'), lang('cal_su')), 'months' => array(lang('cal_january'), lang('cal_february'), lang('cal_march'), lang('cal_april'), lang('cal_may'), lang('cal_june'), lang('cal_july'), lang('cal_august'), lang('cal_september'), lang('cal_october'), lang('cal_november'), lang('cal_december')), 'monthsShort' => array(lang('cal_jan'), lang('cal_feb'), lang('cal_mar'), lang('cal_apr'), lang('cal_may'), lang('cal_jun'), lang('cal_jul'), lang('cal_aug'), lang('cal_sep'), lang('cal_oct'), lang('cal_nov'), lang('cal_dec')), 'today' => lang('today'), 'suffix' => array(), 'meridiem' => array()));
            $this->data['file_type'] = array(
                            'letter' => 'Letter',
                            'application' => 'Application',
                            'promotional_magazine' => 'Promotional Magazine',
                            'others' => 'Others'
                          );
        }
      
    }
    
    
    function page_construct($page, $meta = array(), $data = array()) {
        
        if(isset($data['devMode']) && $data['devMode'] == true)
        {
            
            $data['title'] = "Work is in progress";
            $this->load->view($this->theme . 'errors/working', $data);
        }else
        {
            $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
            $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
            $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
            $meta['info'] = $this->site->getNotifications();
            $meta['events'] = $this->site->getUpcomingEvents();
            $meta['ip_address'] = $this->input->ip_address();
            $meta['Admin'] = $data['Admin'];
            $meta['Settings'] = $data['Settings'];
            $meta['dateFormats'] = $data['dateFormats'];
            $meta['assets'] = $data['assets'];
            $meta['GP'] = $data['GP'];
            $meta['m'] = $data['m'];
            $meta['v'] = $data['v'];
            $meta['department'] = $this->site->getDepartments($this->session->userdata('department_id'));
            $meta['menu']=$this->site->get_menu_dlt();
            $this->load->view($this->theme . 'header', $meta);
            $this->load->view($this->theme . $page, $data);
            $this->load->view($this->theme . 'footer');
        }
    }

    function check_permission()
    {
        if($this->session->userdata('user_id')!='')
        {
            $user_type = $this->session->userdata('group_id');
            if($this->Owner || $this->Admin)
            {
            }
            else
            {
                $user_id = $this->session->userdata('user_id');
                $url = uri_string();
                if(!empty($url))
                {
                    $row = $this->check_menu_url($url,$user_id);
                    if($row>0)
                    {
                        return true;
                    }
                    else
                    {
                        $this->session->set_flashdata('warning', lang('access_denied'));
                        return redirect($_SERVER['HTTP_REFERER']);
                    }
                }
                else
                {
                    return redirect($_SERVER['HTTP_REFERER']);
                }
            }
        }
        else
        {
            redirect(base_url());
        }
    }
    function check_menu_url($url_val,$user_id)
    {
        // print_r("hello");
        // die();
        $this->load->model("Auth_model");
        $row = $this->Auth_model->check_menu_url_id($url_val,$user_id);
        // print_r($row);
        // die();
        return $row;
    }

    function page_userconstruct($page, $data = array()) {
        
        if(isset($data['devMode']) && $data['devMode'] == true)
        {
            $data['title'] = "Work is in progress";
            $this->load->view($this->theme . 'errors/working', $data);
        }else
        {
            $meta['message'] = isset($data['message']) ? $data['message'] : $this->session->flashdata('message');
            $meta['error'] = isset($data['error']) ? $data['error'] : $this->session->flashdata('error');
            $meta['warning'] = isset($data['warning']) ? $data['warning'] : $this->session->flashdata('warning');
            $meta['info'] = $this->site->getNotifications();
            $meta['events'] = $this->site->getUpcomingEvents();
            $meta['ip_address'] = $this->input->ip_address();
            $meta['Admin'] = $data['Admin'];
            $meta['Settings'] = $data['Settings'];
            $meta['dateFormats'] = $data['dateFormats'];
            $meta['assets'] = $data['assets'];
            $meta['GP'] = $data['GP'];
            $meta['m'] = $data['m'];
            $meta['v'] = $data['v'];
            $meta['menu']=$this->site->get_menu_dlt();
            $head=empty($data['header'])?'true':$data['header'];
            $foot=empty($data['footer'])?'true':$data['footer'];
            // echo $foot;
            // if(!empty($data['footer'])){
            //     echo "string";
            // }else{
            //     echo "hfhfhfhf";
            // }
            // print_r($data);
            // die();
            if($head=='true'){
                $this->load->view(public_view . 'include/header', $meta);
            }
            
            $this->load->view(public_view . $page, $data);
            if($foot=='true'){
                $this->load->view(public_view . 'include/footer');
            }
        }
    }


    
/*
 *parameter = hotel_id, checkin_date, checkout_date 

 return => 
 
 Array
(
    [hotel_detail] => stdClass Object
        (
            [id] => 39
            [hotel_name] => Night Vila
            [addrs] => kolkata
            [street] => EB Block Salt lake sec-5
            [city] => 641
            [state] => 36
            [country] => India
            [pin_code] => 700071
            [latitude] => 9790799.34545645
            [longitude] => 345435.345456456
            [contact] => 1234567890
            [create_date] => 2020-02-03 17:05:46
            [create_by] => 1
            [update_date] => 2020-02-06 14:04:34
            [update_by] => 1
            [client_id] => 1
            [status] => Active
        )

    [hotel_images] => Array
        (
            [0] => stdClass Object
                (
                    [id] => 103
                    [hotel_id] => 39
                    [image] => 9903520200206140434.jpeg
                    [create_date] => 2020-02-06 14:04:34
                )

            [1] => stdClass Object
                (
                    [id] => 104
                    [hotel_id] => 39
                    [image] => 7630920200206140434.jpeg
                    [create_date] => 2020-02-06 14:04:34
                )

        )

    [amenities] => Array
        (
        )

    [room_count] => 3
    [available_detail] => Array
        (
            [0] => stdClass Object
                (
                    [price_rule_detail] => stdClass Object
                        (
                            [id] => 1
                            [hotel_id] => 39
                            [cat_id] => 18
                            [price] => 500
                            [create_date] => 0000-00-00 00:00:00
                            [created_by] => 1
                            [update_date] => 0000-00-00 00:00:00
                            [updated_by] => 1
                            [client_id] => 1
                            [new_price] => 500
                        )

                    [category_detail] => stdClass Object
                        (
                            [id] => 18
                            [name] => category 1
                            [price] => 5000.00
                            [client_id] => 1
                            [create_date] => 2020-01-27 15:37:13
                            [create_by] => 1
                            [update_date] => 0000-00-00 00:00:00
                            [update_by] => 0
                        )

                    [available_room] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 10
                                    [hotel_id] => 39
                                    [room_id] => 17
                                    [room_type] => 18
                                    [price] => 100.00
                                    [create_by] => 1
                                    [create_date] => 2020-02-05 15:42:34
                                    [client_id] => 1
                                )

                            [1] => stdClass Object
                                (
                                    [id] => 24
                                    [hotel_id] => 39
                                    [room_id] => 26
                                    [room_type] => 18
                                    [price] => 300.00
                                    [create_by] => 1
                                    [create_date] => 0000-00-00 00:00:00
                                    [client_id] => 1
                                )

                        )

                    [faclity] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 5
                                    [cat_id] => 18
                                    [facility_id] => 5
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:32
                                    [create_by] => 1
                                    [name] => A.C
                                    [price] => 500.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [1] => stdClass Object
                                (
                                    [id] => 6
                                    [cat_id] => 18
                                    [facility_id] => 6
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:40
                                    [create_by] => 1
                                    [name] => T.V
                                    [price] => 200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [2] => stdClass Object
                                (
                                    [id] => 7
                                    [cat_id] => 18
                                    [facility_id] => 7
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:46
                                    [create_by] => 1
                                    [name] => Fan
                                    [price] => 1200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                        )

                )

            [1] => stdClass Object
                (
                    [price_rule_detail] => stdClass Object
                        (
                            [id] => 2
                            [hotel_id] => 39
                            [cat_id] => 19
                            [price] => 100
                            [create_date] => 0000-00-00 00:00:00
                            [created_by] => 1
                            [update_date] => 0000-00-00 00:00:00
                            [updated_by] => 1
                            [client_id] => 1
                            [new_price] => 100
                        )

                    [category_detail] => stdClass Object
                        (
                            [id] => 19
                            [name] => category 2
                            [price] => 50000.00
                            [client_id] => 1
                            [create_date] => 2020-01-27 16:27:45
                            [create_by] => 1
                            [update_date] => 0000-00-00 00:00:00
                            [update_by] => 0
                        )

                    [available_room] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 11
                                    [hotel_id] => 39
                                    [room_id] => 17
                                    [room_type] => 19
                                    [price] => 50000.00
                                    [create_by] => 1
                                    [create_date] => 2020-02-05 15:42:34
                                    [client_id] => 1
                                )

                            [1] => stdClass Object
                                (
                                    [id] => 16
                                    [hotel_id] => 39
                                    [room_id] => 20
                                    [room_type] => 19
                                    [price] => 2000.00
                                    [create_by] => 1
                                    [create_date] => 2020-02-07 14:01:40
                                    [client_id] => 1
                                )

                        )

                    [faclity] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 5
                                    [cat_id] => 19
                                    [facility_id] => 5
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:32
                                    [create_by] => 1
                                    [name] => A.C
                                    [price] => 500.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [1] => stdClass Object
                                (
                                    [id] => 6
                                    [cat_id] => 19
                                    [facility_id] => 6
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:40
                                    [create_by] => 1
                                    [name] => T.V
                                    [price] => 200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [2] => stdClass Object
                                (
                                    [id] => 7
                                    [cat_id] => 19
                                    [facility_id] => 7
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:46
                                    [create_by] => 1
                                    [name] => Fan
                                    [price] => 1200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                        )

                )

            [2] => stdClass Object
                (
                    [price_rule_detail] => stdClass Object
                        (
                            [id] => 3
                            [name] => Basant Utsav Offer
                            [discount_from] => 2020-02-01 00:00:00
                            [discount_to] => 2020-03-31 23:55:00
                            [description] => 
                            [add_discount] => discount
                            [rate_in_amount] => 0.00
                            [rate_in_percentage] => 7.00
                            [client_id] => 1
                            [status] => Active
                            [create_date] => 0000-00-00 00:00:00
                            [create_by] => 1
                            [update_date] => 0000-00-00 00:00:00
                            [update_by] => 1
                            [offer_create_date] => 2020-02-11 17:22:38
                            [offer_create_by] => 1
                            [offer_update_date] => 2020-02-11 17:22:38
                            [offer_updated_by] => 1
                            [hotel_id] => 39
                            [cat_id] => 20
                            [price] => 150
                            [created_by] => 1
                            [updated_by] => 1
                            [new_price] => 140
                        )

                    [category_detail] => stdClass Object
                        (
                            [id] => 20
                            [name] => category 3
                            [price] => 67879.00
                            [client_id] => 1
                            [create_date] => 2020-01-27 18:41:36
                            [create_by] => 1
                            [update_date] => 2020-01-27 18:44:24
                            [update_by] => 1
                        )

                    [available_room] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 17
                                    [hotel_id] => 39
                                    [room_id] => 20
                                    [room_type] => 20
                                    [price] => 1130.00
                                    [create_by] => 1
                                    [create_date] => 2020-02-07 14:01:40
                                    [client_id] => 1
                                )

                        )

                    [faclity] => Array
                        (
                            [0] => stdClass Object
                                (
                                    [id] => 5
                                    [cat_id] => 20
                                    [facility_id] => 5
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:32
                                    [create_by] => 1
                                    [name] => A.C
                                    [price] => 500.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [1] => stdClass Object
                                (
                                    [id] => 6
                                    [cat_id] => 20
                                    [facility_id] => 6
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:40
                                    [create_by] => 1
                                    [name] => T.V
                                    [price] => 200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                            [2] => stdClass Object
                                (
                                    [id] => 7
                                    [cat_id] => 20
                                    [facility_id] => 7
                                    [client_id] => 1
                                    [create_date] => 2020-01-27 15:36:46
                                    [create_by] => 1
                                    [name] => Fan
                                    [price] => 1200.00
                                    [update_by] => 0
                                    [update_date] => 0000-00-00 00:00:00
                                )

                        )

                )

        )

)

 */

    public function Hotel_details($hotel_id=39, $checkin_date='2020-02-19', $checkOut_date='2020-02-29'){
		$hotel_dtl= $this->Booking_Model->get_hotel_details($hotel_id);
		$result=array();
		if(!empty($hotel_dtl)){
			$amenities=$this->Booking_Model->get_hotel_amenities($hotel_id);
			$hotel_cat = $this->Offer_Condition_Model->get_hotel_category($hotel_id);
			$hotel_img = $this->Booking_Model->hotel_images($hotel_id);
			// print_r($amenities);
			// die();
			$room_count= $this->Booking_Model->get_total_room_count($hotel_id);
			$res=array();
			foreach ($hotel_cat as $key => $value) {
				$avail_room=$this->Booking_Model->search_room_by_hotle_and_room_type($hotel_id,$value->cat_id,$checkin_date,$checkOut_date);
				if(!empty($avail_room)){
					$price_offer=$this->Offer_Condition_Model->getRoomsPriceWithOffer($hotel_id,$value->cat_id);
					$facility=$this->Booking_Model->get_facility_byCat($value->cat_id);
					$room_cat_dtl=$this->Booking_Model->get_cat_dtl($value->cat_id);
					$res[$key]->price_rule_detail=$price_offer;
					$res[$key]->category_detail=$room_cat_dtl;
					$res[$key]->available_room=$avail_room;
					$res[$key]->faclity=$facility;
				}
			}
			$result['hotel_detail']=$hotel_dtl;
			$result['hotel_images']=$hotel_img;
			$result['amenities']=$amenities;
			$result['room_count']=$room_count;
			$result['available_detail']=$res;
			// echo "<pre>";
			// print_r($result);
			// die();
			return $result;
		}
		else{
			return array('msg' => 'oops ! This Hotel Is Not Active');
		}
	}
}
