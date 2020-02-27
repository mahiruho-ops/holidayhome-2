<?php defined('BASEPATH') OR exit('No direct script access allowed');
//ini_set('display_errors',0);
class Payment_Model extends CI_Model
{

    public function __construct() {
        parent::__construct();
    }
    public function getSuccessfullPaymentDetail($booking_id){
        $this->db->select('*')
        ->from('booking_payment')
        ->where('booking_id',$booking_id)
        ->where('failed',0);
        $q=$this->db->get();
        return $q->result();
    }
    public function getFailedPaymentDetail($booking_id){
        $this->db->select('*')
        ->from('booking_payment')
        ->where('booking_id',$booking_id)
        ->where('failed',1);
        $q=$this->db->get();
        return $q->result();
    }
}