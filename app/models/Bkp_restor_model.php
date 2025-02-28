<?php
defined('BASEPATH') or exit('No direct script access allowed');

class Bkp_restor_model extends CI_Model
{
	public function __construct()
	{
		parent::__construct();
	}
	    function restore_data($lines){
        $count=count($lines);
        $templine = '';
        
                foreach ($lines as $key => $line)
                {
                // Skip it if it's a comment
                    
                    
                    if (substr($line, 0, 2) == '--' || $line == '')
                    {
                    continue;
                    }
                    // Add this line to the current templine we are creating
                    $templine .= $line;

                    // If it has a semicolon at the end, it's the end of the query so can process this templine
                    if (substr(trim($line), -1, 1) == ';')
                    {
                    // Perform the query
                    	// print_r($templine);
                     //    echo("<br><br>");
                        $this->db->query($templine);
                        
                        // $check=true;

                    // Reset temp variable to empty
                        $templine = '';
                    // echo $count;
                        

                    }
                    // if(empty($this->session->userdata())){
                    //     redirect(base_url(''));
                    //     print_r($this->session->userdata());
                    // }
                    // if($key==($count-1)){
                    //         redirect(base_url(''));
                    //         // echo "<script>location.reload();</script>";
                    //     }
                }
                return true;
                // die();
    }
    // public function Database_export_encrypt(){
    //     $ALGORITHM = 'AES-128-CBC';
    //     $IV    = '12dasdq3g5b2434b';
    //     $password =  rand(1,999999);
    //     $this->load->dbutil();
    //     $prefs = array(     
    //         'ignore'      => array('mcs_database_backup','mcs_user_logins'), 
    //         'format'      => 'txt',             
    //         'filename'    => 'my_db_backup.sql'
    //     );
    //     $backup = $this->dbutil->backup($prefs);
    //     $db_name = 'mHotel_backup-on-'. date("Y-m-d-H-i-s") .'.sql';
    //     $save = 'assets/db_backup/'.$db_name;
    //     if($this->db->insert('database_backup',array('file_name'=>$db_name,'pass'=>$password,'create_date'=>date('Y-m-d H:i:s')))){
    //         $contenuto = openssl_encrypt($backup, $ALGORITHM, $password, 0, $IV);
    //         force_download($db_name,$contenuto);
    //         return $data;
    //     }
        
    // }
    public function Database_export_encrypt(){
        //var_dump(PHP_OS,$_SERVER);die();
        $ALGORITHM = 'AES-128-CBC';
        $IV    = '12dasdq3g5b2434b';
        $password =  'X536j0MGHmc9KmsEm';
        // $this->load->dbutil();
        // $prefs = array(     
        //     'ignore'      => array('mcs_database_backup','mcs_user_logins'), 
        //     'format'      => 'txt',             
        //     'filename'    => 'my_db_backup.sql'
        // );

        $DBUSER= $this->db->username;
        $DBPASSWD=$this->db->password;
        $DATABASE=$this->db->database;
        $HOST = $this->db->hostname;
        $filename = "mHotel_backup-" . date("d-m-Y-H-i-s") . ".sql";
        $file_path = 'assets/db_backup/'.$filename;
        // var_dump(PHP_OS,$DBUSER,$DBPASSWD,$DATABASE);die();
        //--ignore-table=$DATABASE.mcs_database_backup
         $cmd = (PHP_OS == 'WINNT' ? "C:\\xampp\mysql\bin\\" : ""). "mysqldump -h $HOST -u $DBUSER --password=$DBPASSWD $DATABASE > $file_path";   
    //  echo $cmd; die();
        passthru( $cmd );
        
       
        if($this->db->insert('database_backup',array('file_name'=>$filename,'pass'=>$password,'create_date'=>date('Y-m-d H:i:s')))){
            $contenuto = openssl_encrypt(file_get_contents($file_path), $ALGORITHM, $password, 0, $IV);
            force_download($filename,$contenuto);
            unlink($file_path);
            return $data;
        }
        
    }
    public function get_database_uploaded_time(){
        $query = $this->db->get('database_backup')->result();
        //var_dump($query);die();
        return $query;
    }
    public function restore_database($data){
    //    print_r($data);
        $row = $this->db->get_where('database_backup',$data)->row();
        // print_r($this->db->last_query());
        // print_r($row);
        // die();
        $file_data = $this->decrypt_database($row);
        $path = 'assets/db_backup/test.sql';

        write_file($path, $file_data);
        $DBUSER= $this->db->username;
        $DBPASSWD=$this->db->password;
        $DATABASE=$this->db->database;
        $cmd = (PHP_OS == 'WINNT' ? "C:\\xampp\mysql\bin\\" : ""). "mysql -u $DBUSER --password=$DBPASSWD $DATABASE < $path";   
    // var_dump($cmd);die();
        passthru($cmd);
        unlink($path);
        return true;
        $lines = file($path);
        $count=count($lines);
        
        
        // print_r($count);
        //  die();
        $this->db->trans_begin();
        if($count>0){
            // print_r("if");
            $templine = '';
            $i=1;
            foreach ($lines as $key => $line)
            {
                // var_dump($line);
                // continue;
            // Skip it if it's a comment
                if (substr($line, 0, 2) == '--' || $line == '' || substr($line, 0,1)=="#")
                {
                continue;
                }
                // Add this line to the current templine we are creating
                $templine .= $line;

                // If it has a semicolon at the end, it's the end of the query so can process this templine
                if (substr(trim($line), -1, 1) == ';')
                {
                    // Perform the query
                    $this->db->query($templine);

                    // Reset temp variable to empty
                    $templine = '';
                }
            }
        }
        unlink($path);
        if ($this->db->trans_status() === FALSE)
        {
            $this->session->set_flashdata('error','commit fail');
                $this->db->trans_rollback();
        }
        else
        {
                $this->db->trans_commit();
                return true;
        }
        return false;
        // print_r($count);
        // die();
    }
    public function decrypt_database($row){
       
        //  Decrypt File Working  //
        $ALGORITHM = 'AES-128-CBC';
        $IV    = '12dasdq3g5b2434b';
        $contenuto = file_get_contents($_FILES['restore_file']['tmp_name']);
        $filename  = $_FILES['restore_file']['name'];
        $contenuto = openssl_decrypt($contenuto, $ALGORITHM, $row->pass, 0, $IV);
         // print_r($contenuto);die();
        //  Decrypt File Working  //
        return $contenuto;
    }
}
?>