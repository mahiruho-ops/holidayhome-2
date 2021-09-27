<?php defined('BASEPATH') or exit('No direct script access allowed');

class MY_Controller extends CI_Controller
{
    public $controlle_default = '';
    public function __construct()
    {
        
        parent::__construct();

        $this->Settings = $this->site->get_setting();
        if ($sma_language = $this->input->cookie('sma_language', true)) {
            $this->config->set_item('language', $sma_language);
            $this->lang->load('sma', $sma_language);
            $this->Settings->user_language = $sma_language;
        } else {
            $this->config->set_item('language', $this->Settings->language);
            $this->lang->load('sma', $this->Settings->language);
            $this->Settings->user_language = $this->Settings->language;
        }
        if ($rtl_support = $this->input->cookie('sma_rtl_support', true)) {
            $this->Settings->user_rtl = $rtl_support;
        } else {
            $this->Settings->user_rtl = $this->Settings->rtl;
        }
        $this->theme = $this->Settings->theme . '/views/';
        if (is_dir(VIEWPATH . $this->Settings->theme . DIRECTORY_SEPARATOR . 'assets' . DIRECTORY_SEPARATOR)) {
            $this->data['assets'] = base_url() . 'themes/' . $this->Settings->theme . '/assets/';
        } else {
            $this->data['assets'] = base_url() . 'themes/default/assets/';
        }

        $this->load->library('ion_auth');

        $this->data['Settings'] = $this->Settings;
        $this->data['dt_types'] = $this->site->getDocumentTypes();
        
        $this->m = strtolower($this->router->fetch_class());
        $this->v = strtolower($this->router->fetch_method());
        $this->data['m'] = $this->m;
        $this->data['v'] = $this->v;
        $this->loggedIn = $this->sma->logged_in();
        if ($sd = $this->site->getDateFormat($this->Settings->dateformat)) {
            $dateFormats = array(
                'js_sdate' => $sd->js,
                'php_sdate' => $sd->php,
                'mysq_sdate' => $sd->sql,
                'js_ldate' => $sd->js . ' hh:ii',
                'php_ldate' => $sd->php . ' H:i',
                'mysql_ldate' => $sd->sql . ' %H:%i',
            );
        } else {
            $dateFormats = array(
                'js_sdate' => 'mm-dd-yyyy',
                // 'php_sdate' => 'm-d-Y',
                'php_sdate' => 'D, d M, Y',
                'mysq_sdate' => '%m-%d-%Y',
                'js_ldate' => 'mm-dd-yyyy hh:ii:ss',
                'php_ldate' => 'm-d-Y H:i:s',
                'mysql_ldate' => '%m-%d-%Y %T',
            );
        }
        $this->dateFormats = $dateFormats;
        $this->data['dateFormats'] = $dateFormats;
        if ($this->loggedIn) {
            if($this->Settings->locked)
            {
                // $locking_date = date_create($this->Settings->locking_date);
                $locking_date =  date('Y-m-d', strtotime($this->Settings->locking_date.' + 150 days'));
                if(date('Y-m-d') >=  $locking_date)
                {
                    if($this->loggedIn && !($this->v == "contact_vendor" || $this->v == "logout"))
                    {
                        redirect('contact-vendor');
                    }
                }
            }
            
            $this->Admin = $this->sma->in_group('superadmin') ? true : null;
            $this->GroupName = $this->sma->group_name();
            $this->data['Admin'] = $this->Admin;
            $this->Owner = $this->Admin;
            $this->Client_id = $this->helper->decrypt_sha1($this->session->userdata('client_id'));
            
            if($this->Admin || $this->m == 'welcome' || ($this->m=='auth' && ($this->v == 'logout' || $this->v == 'profile')))
            {

            }
            else
            {
                $gp = $this->check_permission();
            }

            // if (!$this->Admin && $this->m != 'welcome') {
            //     $gp = $this->check_permission();
            //     // $this->GP = $gp[0];
            //     // $this->data['GP'] = $gp[0];
            // }
            
            
            $this->load->language('calendar');
            
            $this->data['dt_lang'] = json_encode(lang('datatables_lang'));
            $this->data['dp_lang'] = json_encode(array('days' => array(lang('cal_sunday'), lang('cal_monday'), lang('cal_tuesday'), lang('cal_wednesday'), lang('cal_thursday'), lang('cal_friday'), lang('cal_saturday'), lang('cal_sunday')), 'daysShort' => array(lang('cal_sun'), lang('cal_mon'), lang('cal_tue'), lang('cal_wed'), lang('cal_thu'), lang('cal_fri'), lang('cal_sat'), lang('cal_sun')), 'daysMin' => array(lang('cal_su'), lang('cal_mo'), lang('cal_tu'), lang('cal_we'), lang('cal_th'), lang('cal_fr'), lang('cal_sa'), lang('cal_su')), 'months' => array(lang('cal_january'), lang('cal_february'), lang('cal_march'), lang('cal_april'), lang('cal_may'), lang('cal_june'), lang('cal_july'), lang('cal_august'), lang('cal_september'), lang('cal_october'), lang('cal_november'), lang('cal_december')), 'monthsShort' => array(lang('cal_jan'), lang('cal_feb'), lang('cal_mar'), lang('cal_apr'), lang('cal_may'), lang('cal_jun'), lang('cal_jul'), lang('cal_aug'), lang('cal_sep'), lang('cal_oct'), lang('cal_nov'), lang('cal_dec')), 'today' => lang('today'), 'suffix' => array(), 'meridiem' => array()));
            $this->data['file_type'] = array(
                'letter' => 'Letter',
                'application' => 'Application',
                'promotional_magazine' => 'Promotional Magazine',
                'others' => 'Others',
            );
            // var_dump($this->data['dp_lang']);die();
        }

    }

    public function page_construct($page, $meta = array(), $data = array())
    {
        if (isset($data['devMode']) && $data['devMode'] == true) {

            $data['title'] = "Work is in progress";
            $this->load->view($this->theme . 'errors/working', $data);
        } else {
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
            
            $meta['menu'] = $this->site->get_menu_dlt();
            // var_dump($this->theme . $page);die();
            $this->load->view($this->theme . 'header', $meta);
            $this->load->view($this->theme . $page, $data);
            $this->load->view($this->theme . 'footer');
        }
    }

    public function check_permission()
    {
        if ($this->session->userdata('user_id') != '') {
            $user_type = $this->session->userdata('group_id');
            //var_dump($this->ion_auth->in_group('member'));die();
            // if($this->ion_auth->in_group('member'))
            // {
            //     redirect(base_url('admin/logout'));
            // }
           
            if ($this->Owner || $this->Admin) {
            } else {
                $user_id = $this->session->userdata('user_id');
                $url = uri_string();
                if (!empty($url)) {
                    //var_dump($url);die();
                   // $this->load->model("Auth_model");
                    $row = $this->Auth_model->check_menu_url_id($url, $user_id);
                    if ($row > 0) {
                        return true;
                    } else {
                        $this->session->set_flashdata('warning', lang('access_denied'));
                        // return redirect($_SERVER['HTTP_REFERER']);
                        return redirect('welcome');
                    }
                } else {
                    return redirect('welcome');
                    // return redirect($_SERVER['HTTP_REFERER']);
                }
            }
        }
        //  else {
        //     redirect(base_url('admin/login'));
        // }
    }
    public function check_menu_url($url_val, $user_id)
    {
        $this->load->model("Auth_model");
        $row = $this->Auth_model->check_menu_url_id($url_val, $user_id);
        return $row;
    }
    public function page_userconstruct($page, $data = array())
    {

        if (isset($data['devMode']) && $data['devMode'] == true) {
            $data['title'] = "Work is in progress";
            $this->load->view($this->theme . 'errors/working', $data);
        } else {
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
            $meta['menu'] = $this->site->get_menu_dlt();
            $meta['contacts'] = $this->site->get_contact_details();
            $head = !isset($data['header']) ? true : $data['header'];
            $foot = !isset($data['footer']) ? true : $data['footer'];
            //var_dump($head,$foot,$data['footer']);die();
            if ($head === true) {
                $this->load->view(public_view . 'include/header', $meta);
            }
            else if($head !== false)
            {
                $this->load->view(public_view . 'include/' . $head, $meta);

            }

            $this->load->view(public_view . $page, $data);
            if ($foot === true) {
                $this->load->view(public_view . 'include/footer',$meta);
            }
            else if($foot !== false)
            {
                $this->load->view(public_view . 'include/'.$foot,$meta);

            }
        }
    }

    public function dob_check($dob)
    {
        if(!empty($dob))
        {
            $dob_dt = date_create_from_format($this->dateFormats['php_sdate'],$dob);
            $years = date_diff($dob_dt,date_create('now'))->y;
            //var_dump($this->dateFormats['php_sdate'],$dob,$dob_dt,date_create('now'),$years);die();
            //$timeInput = strtotime($dob);

            //$dob_date = getdate($timeInput);
            //$years = round((time()-$timeInput)/(3600*24*365.25));
            if($years >= 18)
            {
                return date_format($dob_dt,'Y-m-d');
            }
            else
            {
                $this->form_validation->set_message('dob_check', 'User must be atleast 18 year old.');
                return false;

            }
        }
        return true;
    }
}
