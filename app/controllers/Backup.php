<?php
defined('BASEPATH') OR exit('No direct script access allowed');

class Backup extends MY_Controller 
{
	function __construct()
	{
		parent::__construct();
    if ( ! $this->loggedIn) {
            redirect('admin/login');
    }
    $this->lang->load('auth', $this->Settings->user_language);
    $this->load->library('form_validation');
    $this->load->model('Bkp_restor_model');
    $this->check_permission();
	}
	public function db_backup()
  {
	
		//$data['menu']=$this->Home_model->get_menu_dlt();
    //$data['sel_time'] = $this->Bkp_restor_model->get_database_uploaded_time();
		// $this->load->view('admin/header',$data);
		// $this->load->view('admin/db_backup');
		// $this->load->view('admin/footer');

    $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
    $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '', 'page' => "Database backup"));
    $meta = array('page_title' => 'Database backup', 'bc' => $bc);
    $this->page_construct('backup/db_backup', $meta, $this->data);
  }

   
  public function database_backup()
  {
     //echo "mysqldump -u root -p {$this->db->password} {$this->db->database} > sakila_20200424.sql";die();
    // header('Content-type: application/force-download');
    // header('Content-Disposition: attachment; filename="dbbackup.sql.gz"');
    //exec("mysqldump -u root -p{$this->db->password} {$this->db->database} > sakila_20200424.sql");
    // exec("mysqldump -u {$this->db->username} -h {$this->db->hostname} --all-databases");
      $dt = $this->Bkp_restor_model->Database_export_encrypt();


    // $DBUSER= $this->db->username;
    // $DBPASSWD=$this->db->password;
    // $DATABASE=$this->db->database;

    // $filename = "mHotel_backup-" . date("d-m-Y H-i-s") . ".sql";
    // $mime = "text/plain";

    // header( "Content-Type: " . $mime );
    // header( 'Content-Disposition: attachment; filename="' . $filename . '"' );

    // $cmd = "mysqldump -u $DBUSER --password=$DBPASSWD $DATABASE --ignore-table=$DATABASE.mcs_database_backup --ignore-table=$DATABASE.mcs_users > $filename";   
    // // echo $cmd;
    // passthru( $cmd );

    // exit(0);
  }
  public function db_restore(){

      $this->form_validation->set_rules('time', "Time", 'required');
      // $this->form_validation->set_rules('restore_file', "File", 'required');
      if($this->form_validation->run() === true)
      { 
          $data = array(
              'create_date'=>$this->input->post('time')
          );
      }
      if($this->form_validation->run() === true)
      {
          $return = $this->Bkp_restor_model->restore_database($data);
          if($return){
            $this->session->set_flashdata("message","Database Restored Successfully ");
            redirect(base_url('backup/db_restore'));
          }else{    
            $this->session->set_flashdata("error","Restore failed !");
            redirect(base_url('backup/db_restore'));
          }
          // print_r($return);
          // die();
      }
      else
      {
        $this->data['error']=validation_errors()?validation_errors():$this->session->flashdata('error');
        $this->data['message']=$this->session->flashdata('message');  
        //$data['menu']=$this->Home_model->get_menu_dlt();
        $this->data['sel_time'] = $this->Bkp_restor_model->get_database_uploaded_time();

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '', 'page' => "Database restore"));
        $meta = array('page_title' => 'Database backup', 'bc' => $bc);
        $this->page_construct('backup/db_restore', $meta, $this->data);
        
      }
  }

    

  public function file_backup(){
        if($this->input->post('submit')!=''){
  	      $file= $_FILES['file_zip']['name'];



            if(!empty($_FILES['file_zip']['name'])){ 
                  // Set preference 
                  $config['upload_path'] = './assets/'; 
                  $config['allowed_types'] = 'zip'; 
                  // $config['max_size'] = '5000000'; // max_size in kb (5 MB) 
                  $config['file_name'] = $_FILES['file_zip']['name'];

                  // Load upload library 
                  $this->load->library('upload',$config); 

                  // File upload
                    if($this->upload->do_upload('file_zip')){ 
                         // Get data about the file
                         $uploadData = $this->upload->data(); 
                         $filename = $uploadData['file_name'];

                         ## Extract the zip file ---- start
                         $zip = new ZipArchive;
                         $res = $zip->open("./assets/".$filename);
                         $vart="./assets/".$filename;
                            if ($res === TRUE) {
                               // Unzip path
                               $extractpath = "./assets/";
                               // Extract file
                               $ikp=$zip->extractTo($extractpath);
                               $zip->close();
                               $this->session->set_flashdata('msg','Upload & Extract successfully.');
                               unlink("./assets/".$filename);
                               redirect($_SERVER['HTTP_REFERER']);
                            } 
                            else {
                                $this->session->set_flashdata('error','Failed to extract.');
                                redirect($_SERVER['HTTP_REFERER']);
                                unlink("./assets/".$filename);
                            }

                    }
                    else{ 
                        $this->session->set_flashdata('error','Failed to upload');
                            redirect($_SERVER['HTTP_REFERER']);
                            unlink("./assets/".$filename);
                    }      
            }

            else{ 
                $this->session->set_flashdata('error','Failed to upload');
                    redirect($_SERVER['HTTP_REFERER']);
            }
        } 
        else{
            $data['menu']=$this->Home_model->get_menu_dlt();
            $data['error']=validation_errors()?validation_errors():$this->session->flashdata('error');
            $data['msg']=$this->session->flashdata('msg');
            $data['menu']=$this->Home_model->get_menu_dlt();
            $this->load->view('admin/header',$data);
            $this->load->view('admin/file-backup');
            $this->load->view('admin/footer');
        }
        
  }

}

?>
