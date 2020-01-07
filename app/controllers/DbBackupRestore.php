<?php defined('BASEPATH') OR exit('No direct script access allowed');
class DbBackupRestore extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
    }
    
    // =============================
    
    public function data_backup()
    {
        // $this->data['message'] = $this->session->flashdata('message');
        // $this->data['user_list'] = $user_list;
        // $this->data['modal_js'] = $this->site->modal_js();
        $this->page_construct('backup_restore/db_backup', $meta, $this->data);
    }
    public function db_backup()
    {
        
        
        $this->load->dbutil();

        $prefs = array(     
            'format'      => 'csv',             
            'filename'    => 'my_db_backup.csv'
            );


        $backup =& $this->dbutil->backup($prefs); 

        $db_name = 'backup-on-'. date("Y-m-d-H-i-s") .'.csv';
        $save = 'assets/db_backup/'.$db_name;

        write_file($save, $backup); 

        force_download($db_name, $backup);

        $this->session->set_flashdata('message', "Data Backup Successfully ! ");
            redirect($_SERVER["HTTP_REFERER"]);
    }

    
    public function data_restore()
    {
        // $this->data['message'] = $this->session->flashdata('message');
        // $this->data['user_list'] = $user_list;
        // $this->data['modal_js'] = $this->site->modal_js();
        $this->page_construct('backup_restore/db_restore', $meta, $this->data);
    }
    public function db_restore()
    {
        
        $config['upload_path'] = './assets/db_restore/';

        $config['allowed_types'] = 'csv';

        $this->load->library('upload', $config);

        $this->upload->initialize($config);

        if (!$this->upload->do_upload('restore_file')) {

            $error = array('error' => $this->upload->display_errors());
            
            redirect($_SERVER['HTTP_REFERER']);
        }
        
        else 
        {

            ini_set('max_execution_time', '300');

            $uploadData = $this->upload->data(); 
            $filename = $uploadData['full_path'];

            // Set line to collect lines that wrap
            $templine = '';

            // Read in entire file
            $lines = file($filename);
            
            // Loop through each line
            if($this->DOB_Model->restore_data($lines)){
                // unlink('./assets/db_restore/'.$filename);

                if (!unlink($filename)) { 
                    echo ("$filename cannot be deleted due to an error"); 
                } 
                else { 
                    $this->session->set_flashdata('message', "Data Restored Successfully ! ");
                    redirect($_SERVER['HTTP_REFERER']);
                } 
            }
        }
        
        $this->session->set_flashdata('message', "Data Restored Successfully ! ");
        redirect($_SERVER['HTTP_REFERER']);
    }

}
