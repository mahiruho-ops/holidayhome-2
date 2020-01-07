<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller
{

    function __construct()
    {
        parent::__construct();

        //$this->sma->var_dump_pre($this->session->userdata);die();
        if (!$this->loggedIn) {
            $this->session->set_userdata('requested_page', $this->uri->uri_string());
            $this->sma->md('login');
        }
        $this->load->library('form_validation');
        $this->load->model('db_model');
        // $this->check_permission();
    }

    public function index()
    {
        // // $this->output->enable_profiler(TRUE);
        // //var_dump($this->allowed_users);
        // if ($this->Settings->version == '2.3') {
        //     $this->session->set_flashdata('warning', 'Please complete your update by synchronizing your database.');
        //     redirect('sync');
        // }

        // $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
        // // $this->data['chatData'] = $this->db_model->getChartData();
        // $this->data['cal_lang'] = 'en';
        // $chart = $this->db_model->getChartData2($this->session->userdata('user_id'));

        // foreach ($chart as $key => $value) {
        // 	$arr[$key] = array_column($value,$key,'days');
        // }
        // $days = array();
        // array_walk_recursive($arr, function($value,$key)use(&$days){
        // 	// $days[] = date('M-Y', strtotime($key));
        //     $days[] = $key;
        // });
        // $days = array_values(array_unique($days));
        // $chartData = array();
        // foreach ($arr as $key => $value) {
        // 	foreach ($days as $day) {
        // 		$chartData[$key][] = $value[$day] ? $value[$day] : 0.01;
        // 	}
        // }
        // $this->data['days'] = $days;
        // // $this->sma->print_arrays($days);
        // $this->data['chartData'] = $chartData;
        // if($this->Admin){
        //     $this->data['total_tasks'] = $this->db_model->getTaskCount();
        //     $this->data['closed_tasks'] = $this->db_model->getTaskCount('close');
        //     $this->data['open_tasks'] = $this->db_model->getTaskCount('open');
        //     $this->data['not_assigned_tasks'] = $this->db_model->getNotAssignedTask();
        //     $this->data['in_progress_tasks'] = $this->data['open_tasks'] - $this->data['not_assigned_tasks'];
        // }
        // // $this->sma->print_arrays($chartData,$days,$arr,$chart);
        // $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        // $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
        // $this->page_construct('dashboard', $meta, $this->data);
        // $this->output->enable_profiler(TRUE);
        //var_dump($this->allowed_users);
        if ($this->Settings->version == '2.3') {
            $this->session->set_flashdata('warning', 'Please complete your update by synchronizing your database.');
            redirect('sync');
        }
    //     $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
    //     // $this->data['chatData'] = $this->db_model->getChartData();
    //     $this->data['cal_lang'] = 'en';
    //     $chart = $this->db_model->getChartData2($this->session->userdata('user_id'));
    //     foreach ($chart as $key => $value) {
    //      $arr[$key] = array_column($value,$key,'days');
    //     }
    //     $days = array();
    //     array_walk_recursive($arr, function($value,$key)use(&$days){
    //      // $days[] = date('M-Y', strtotime($key));
    //         $days[] = $key;
    //     });
    //     $days = array_values(array_unique($days));
    //     $chartData = array();
    //     foreach ($arr as $key => $value) {
    //      foreach ($days as $day) {
    //          $chartData[$key][] = $value[$day] ? $value[$day] : 0.01;
    //      }
    //     }
    //     $this->data['days'] = $days;
    //     // $this->sma->print_arrays($days);
    //     $this->data['chartData'] = $chartData;
    //     if($this->Admin){
    //         $this->data['total_tasks'] = $this->db_model->getTaskCount();
    //         $this->data['closed_tasks'] = $this->db_model->getTaskCount('close');
    //         $this->data['open_tasks'] = $this->db_model->getTaskCount('open');
    //         $this->data['not_assigned_tasks'] = $this->db_model->getNotAssignedTask();
    //         $this->data['in_progress_tasks'] = $this->data['open_tasks'] - $this->data['not_assigned_tasks'];
    //     }
    //     // $this->sma->print_arrays($chartData,$days,$arr,$chart);
        $bc = array(array('link' => '#', 'page' => lang('dashboard')));
        $meta = array('page_title' => lang('dashboard'), 'bc' => $bc);
        $this->page_construct('dashboard', $meta, $this->data);

    }

    function getChartData()
    {
        $date = $this->input->get('date');
        $chart = $this->db_model->getChartDataDateWise($this->session->userdata('user_id'),$date);

        foreach ($chart as $key => $value) {
            $arr[$key] = array_column($value,$key,'days');
        }
        $days = array();
        array_walk_recursive($arr, function($value,$key)use(&$days){
            $days[] = $key;
        });
        $days = array_unique($days);

        $chartData = array();
        foreach ($arr as $key => $value) {
            foreach ($days as $day) {
                $chartData[$key][] = $value[$day] ? (int)$value[$day] : 0;
            }
        }
        // $this->sma->print_arrays($chartData);
        // $this->data['days'] = $days;
        // $this->data['chartData'] = $chartData;
        $this->sma->send_json(array('days'=>$days,'chartData'=>$chartData));
    }

    function promotions()
    {
        $this->load->view($this->theme . 'promotions', $this->data);
    }

    function image_upload()
    {
        if (DEMO) {
            $error = array('error' => $this->lang->line('disabled_in_demo'));
            $this->sma->send_json($error);
            exit;
        }
        $this->security->csrf_verify();
        if (isset($_FILES['file'])) {
            $this->load->library('upload');
            $config['upload_path'] = 'assets/uploads/';
            $config['allowed_types'] = 'gif|jpg|png|jpeg';
            $config['max_size'] = '500';
            $config['max_width'] = $this->Settings->iwidth;
            $config['max_height'] = $this->Settings->iheight;
            $config['encrypt_name'] = TRUE;
            $config['overwrite'] = FALSE;
            $config['max_filename'] = 25;
            $this->upload->initialize($config);
            if (!$this->upload->do_upload('file')) {
                $error = $this->upload->display_errors();
                $error = array('error' => $error);
                $this->sma->send_json($error);
                exit;
            }
            $photo = $this->upload->file_name;
            $array = array(
                'filelink' => base_url() . 'assets/uploads/images/' . $photo
            );
            echo stripslashes(json_encode($array));
            exit;

        } else {
            $error = array('error' => 'No file selected to upload!');
            $this->sma->send_json($error);
            exit;
        }
    }

    function set_data($ud, $value)
    {
        $this->session->set_userdata($ud, $value);
        echo true;
    }

    function hideNotification($id = NULL)
    {
        $this->session->set_userdata('hidden' . $id, 1);
        echo true;
    }

    function language($lang = false)
    {
        if ($this->input->get('lang')) {
            $lang = $this->input->get('lang');
        }
        //$this->load->helper('cookie');
        $folder = 'app/language/';
        $languagefiles = scandir($folder);
        if (in_array($lang, $languagefiles)) {
            $cookie = array(
                'name' => 'language',
                'value' => $lang,
                'expire' => '31536000',
                'prefix' => 'sma_',
                'secure' => false
            );
            $this->input->set_cookie($cookie);
        }
        redirect($_SERVER["HTTP_REFERER"]);
    }

    function toggle_rtl()
    {
        $cookie = array(
            'name' => 'rtl_support',
            'value' => $this->Settings->user_rtl == 1 ? 0 : 1,
            'expire' => '31536000',
            'prefix' => 'sma_',
            'secure' => false
        );
        $this->input->set_cookie($cookie);
        redirect($_SERVER["HTTP_REFERER"]);
    }

    // function download($file)
    // {
    //     if (file_exists('./files/'.$file)) {
    //         $this->load->helper('download');
    //         force_download('./files/'.$file, NULL);
    //         exit();
    //     }
    //     $this->session->set_flashdata('error', lang('file_x_exist'));
    //     redirect($_SERVER["HTTP_REFERER"]);
    // }
    public function download($filename=null,$original_name=null)
    {
        if(empty($filename))
            $filename = $this->input->post('file_name');
        if(empty($original_name))
            $original_name = $this->input->post('original_name');

        if (file_exists('./assets/uploads/'.$filename)) {
            $this->load->helper('download');
            $data = file_get_contents('./assets/uploads/'.$filename); 
            // force_download('./files/'.$filename, NULL);
            force_download($original_name, $data, false);
            exit();
        }
        $this->session->set_flashdata('error', lang('file_x_exist'));
        redirect($_SERVER["HTTP_REFERER"]);
    }
    public function autocomplete($table,$field,$term='')
    {
        $q = $this->db->select($field)->distinct()->get_where($table,array($field . ' like'=>"%{$term}%"));
        if($q->num_rows() > 0){
            foreach (($q->result()) as $row) {
                $pr[] = $row->{$field};
            }
        }else{
            $pr[] = array('label'=>'No result found','value'=>$term);
        }
                
                
            $this->sma->send_json($pr);
    }

}
