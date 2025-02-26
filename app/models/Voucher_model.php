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

    public function getVoucher($id)
    {
        $voucher = $this->db->get_where('acnt_transaction',array('id'=>$id))->row();
        if($voucher && count($voucher) > 0)
        {
            $this->db->select('acnt_trasaction_record.*,debit.ledger_name as debit_ledger_name,credit.ledger_name as credit_ledger_name');
            
            $this->db->order_by('acnt_trasaction_record.id')
            ->where('txn_id',$id)
            ->join('acnt_ledger as debit','debit.id=acnt_trasaction_record.debit_ledger')
            ->join('acnt_ledger as credit','credit.id=acnt_trasaction_record.credit_ledger');
            $transactions = $this->db->get('acnt_trasaction_record');
            $voucher->transactions = $transactions->result();
        }
        return $voucher;
    }

    public function addDocument($data)
    {
        if($this->db->insert('document',$data))
        {
            return true;
        }
        return false;
    }

    public function updateDocument($data,$id)
    {
        //var_dump($data,$id);die();
        if($this->db->update('document',$data,array('id'=>$id)))
        {
            return true;
        }
        return false;
    }

    public function getDoc($id)
    {
        $q = $this->db->get_where('document',array('id'=>$id));
        return $q->row();
    }
}
