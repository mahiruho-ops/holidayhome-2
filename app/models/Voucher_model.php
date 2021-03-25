<?php defined('BASEPATH') or exit('No direct script access allowed');
//error_reporting(0);
class Voucher_model extends CI_Model
{
    public function __construct()
    {
        parent::__construct();
    }

    public function addJournal($data,$entries)
    {
        $this->db->trans_begin();
        if($this->db->insert('acnt_transaction',$data))
        {
            $txnid = $this->db->insert_id();
            $this->site->updateReference('journal');
            foreach ($entries as $item) {
                $item['txn_id'] = $txnid;
                $this->db->insert('acnt_trasaction_record',$item);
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
}
