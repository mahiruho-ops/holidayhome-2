<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Welcome extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        // print_r($_SESSION);
        // die();

        //$this->sma->var_dump_pre($this->session->userdata);die();
        if (!$this->loggedIn) {
            $this->session->set_userdata('requested_page', $this->uri->uri_string());
            $this->sma->md('login');
        }
        $this->load->library('form_validation');
        $this->load->model('db_model');
        $this->load->model('calendar_model');
        $this->load->model('Hotel_Model');
        $this->sma->logoutEmployeeExternal();
    }

    public function index()
    {
        
        if ($this->Settings->version == '2.3') {
            $this->session->set_flashdata('warning', 'Please complete your update by synchronizing your database.');
            redirect('sync');
        }
        $this->data['hotels'] = $this->Hotel_Model->GetHotelByClient($this->Client_id);
        //var_dump($this->data['hotels']);die();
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

    public function booking_receipt()
    {
        $this->load->view($this->theme . 'booking_receipt');
    }

    public function import_csv()
    {
        try{
            //$this->db->trans_begin();
            $this->db->update('users',array('sync_status'=>0));
            $myfile = fopen("sampleupload.csv", "r") or die("Unable to open file!");
            // Output one line until end-of-file
            $data=array();
            $logfile = fopen("assets/sync_user_log/uploadlogfile_".date('Ymdhi').".txt", "w") or die("Unable to open file!");
            fwrite($logfile,"start time - ".date('Y-m-d H:i:s')."\n");
            while(!feof($myfile)) {

              $line = fgets($myfile);
              $line_array = explode(',', $line);
              $first_name = $line_array[0];
              $pf_no = $line_array[1];
              $share_account_no = $line_array[2];
              $is_shareholder = $line_array[3]=="YES"?1:0;
              $is_management=$line_array[4]=="YES"?1:0;
              $this->db->where('pf_no',$pf_no)
              ->or_where('share_account_no',$share_account_no);
              $user = $this->db->get('users')->row();
              if($user)
              {
                $update_data = array(
                    'share_account_no' => $share_account_no,
                    'first_name' => trim($first_name),
                    'pf_no' => $pf_no,
                    'is_management' => $is_management,
                    'is_shareholder' => $is_shareholder,
                    'sync_status' => 1
                );
                $this->db->update('users',$update_data,array('id'=>$user->id));
                fwrite($logfile, "{$first_name} with pf no : \"{$pf_no}\" and share account no : \"{$share_account_no}\" updated.\n");
              }else
              {

                  $data = array(
                    'share_account_no'=>$share_account_no,
                    'first_name'=>trim($first_name),
                    'pf_no'=>$pf_no,
                    'is_shareholder'=>$is_shareholder,
                    'is_management'=>$is_management,
                    'group_id'=>2,
                    'active'=>1,
                    'client_id'=>1,
                    'created_on'=>time(),
                    'sync_status'=>1
                  );
                  //var_dump($data);die();
                  $this->db->insert('users',$data);
                  fwrite($logfile, "{$first_name} with pf no : \"{$pf_no}\" and share account no : \"{$share_account_no}\" created.\n");
              }
            }
            fclose($myfile);

            $this->db->update('users',array('is_shareholder'=>0,'is_management'=>0,'is_employee'=>0),array('sync_status'=>0));
            $this->db->update('users',array('sync_status'=>0));

            // if ($this->db->trans_status() === FALSE)
            // {
            //     $this->db->trans_rollback();
            // }
            // else
            // {

            //     $this->db->trans_commit();
            // }
            //$this->db->insert_batch('users',$data);
            fwrite($logfile,"start time - ".date('Y-m-d H:i:s'));
            fclose($logfile);
            echo 'done';
        }
        catch(Exception $ex)
        {
            fclose($logfile);
            var_dump($ex);
        }
        
    }

}
