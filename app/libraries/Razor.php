<?php defined('BASEPATH') OR exit('No direct script access allowed');
/* 
 *  ============================================================================== 
 *  Author	: Gaurav SIngh
 *  Email	: gauravsingh.8026@gmail.com
 *  ============================================================================== 
 */
require_once APPPATH . "/third_party/Razorpay/Api/Razorpay.php";
use Razorpay\Api\Api;

class Razor {
    /**
     * Crerate Razorpay Order id
     * @param string $api_key Razorpay Api key
     * @param string $secret_key Razorpay secret key
     * @param float $amount
     * @param string $order_id
     * @return string razorpay_order_id
     */
    public function create_order($api_key,$secret_key,$amount,$order_id)
    {
        $api = new Api($api_key,$secret_key);
        $data = ['amount'=>$amount, 'currency'=>'INR','receipt'=>$order_id,'payment_capture'=>'0'];
        $razorpayOrder =$api->order->create($data);
        return $razorpayOrder['id'];
    }

    public function refund($api_key,$secret_key,$amount,$payment_id)
    {
        $api = new Api($api_key,$secret_key);
        $payment = $api->payment->fetch($payment_id);
        $refund = $payment->refund(array('amount' => $amount));
        return $refund;
    }

    public function fullRefund($api_key,$secret_key,$payment_id)
    {
        $api = new Api($api_key,$secret_key);
        $payment = $api->payment->fetch($payment_id);
        $refund = $payment->refund();
        return $refund;   
    }
}


