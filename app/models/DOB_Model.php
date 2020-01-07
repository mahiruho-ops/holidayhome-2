<?php defined('BASEPATH') OR exit('No direct script access allowed');

class DOB_Model extends CI_Model
{
    public function __construct() {
        parent::__construct();
    }
    // ==================== date of Birth
    public function get_dob_info($id)
    {
        $this->db->select('*')
        ->from('mcs_dob')
        ->where('bday_id',$id);
        $q=$this->db->get();
        return $q->row();
    }
    public function insert_dob_details($data)
    {
        $this->db->insert_batch('dob',$data);
        return true;
    }
    public function update_dob_details($data, $id)
    {
        $this->db->update('dob',$data,array('bday_id' => $id));
        return true;
    }
    public function delete_dob_details($id)
    {
        $this->db->delete('dob',array('bday_id'=>$id));
        return true;
    }
    function restore_data($lines){

            $count=count($lines);
            $templine = '';
        $i=1;
                foreach ($lines as $key => $line)
                {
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
                return true;
    }
}
