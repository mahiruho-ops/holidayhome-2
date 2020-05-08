<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Payment extends MY_Controller
{
    function __construct()
    {
        parent::__construct();
        // $this->check_permission();
    }
    public function payment()
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        if ($this->input->post('pay_method')) {
            header("Pragma: no-cache");
            header("Cache-Control: no-cache");
            header("Expires: 0");
            $this->load->view($this->theme . 'paytm_gateway/config_paytm');
            $this->load->view($this->theme . 'paytm_gateway/encdec_paytm');

            $checkSum = "";
            $paramList = array();

            $ORDER_ID = $_POST["order_id"];
            $CUST_ID = "jsjsjsj";
            $INDUSTRY_TYPE_ID = "yfhfhfhf";
            $CHANNEL_ID = "WEB";
            $TXN_AMOUNT = $_POST["amount"];

            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = PAYTM_MERCHANT_MID;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
            $paramList["CALLBACK_URL"] = base_url('Payment_Controller/paytmResponse');

            //Here checksum string will return by getChecksumFromArray() function.
            $checkSum = getChecksumFromArray($paramList, PAYTM_MERCHANT_KEY);
            echo "<html>
            <head>
            <title>Merchant Check Out Page</title>
            </head>
            <body>
                <center><h1>Please do not refresh this page...</h1></center>
                    <form method='post' action='".PAYTM_TXN_URL."' name='f1'>
            <table border='1'>
            <tbody>";

            foreach($paramList as $name => $value) {
            echo '<input type="hidden" name="' . $name .'" value="' . $value .         '">';
            }

            echo "<input type='hidden' name='CHECKSUMHASH' value='". $checkSum . "'>
            </tbody>
            </table>
            <script type='text/javascript'>
            document.f1.submit();
            </script>
            </form>
            </body>
            </html>";
        } else {
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL . 'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
            $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
            $this->page_userconstruct('payment/make_payment', $meta, $this->data);
        }

    }
    public function paytmResponse()
    {
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0");

        // following files need to be included
        $client_dtl=$this->Booking_Model->get_client_detail($this->session->userdata('hotel_client_id'));
        $this->data['client_dtl']=$client_dtl;
        $this->load->view($this->theme . 'paytm_gateway/config_paytm',$this->data);
        $this->load->view($this->theme . 'paytm_gateway/encdec_paytm');

        $paytmChecksum = "";
        $paramList = array();
        $isValidChecksum = "FALSE";

        $paramList = $_POST;
        $paytmChecksum = isset($_POST["CHECKSUMHASH"]) ? $_POST["CHECKSUMHASH"] : ""; //Sent by Paytm pg

        //Verify all parameters received from Paytm pg to your application. Like MID received from paytm pg is same as your application’s MID, TXN_AMOUNT and ORDER_ID are same as what was sent by you to Paytm PG for initiating transaction etc.
        $isValidChecksum = verifychecksum_e($paramList, PAYTM_MERCHANT_KEY, $paytmChecksum); //will return TRUE or FALSE string.

        if ($isValidChecksum == "TRUE") {
            $id=$this->Booking_Model->paytm_transaction_control();
            if($id){
                $this->session->set_flashdata('messgae',$this->input->post('RESPMSG'));
                
                $this->session->unset_userdata(array('failed_booking'));
                $this->session->unset_userdata(array('hotel_client_id'));
                redirect(base_url('mybooking?id=').urlencode($this->helper->encrypt_sha1($id)));
                // redirect(AUTHOR_URL.'booking/view/'.$this->helper->encrypt_sha1($id));
            }
        } else {
            echo "<b>Checksum mismatched.</b>";
            //Process transaction as suspicious.
        }
    }
    public function razorpay_success(){
        $id=$this->Booking_Model->razorpapy_transaction_control();
        if($id){
            $this->session->set_flashdata('messgae','Payment Completed Successfully !');
            $this->session->unset_userdata(array('failed_booking'));
            redirect(base_url('mybooking?id=').urlencode($this->helper->encrypt_sha1($id)));
            // redirect(AUTHOR_URL.'booking/view/'.$this->helper->encrypt_sha1($id));
        }
    }
    public function create_order($order_dtl){


    }
    public function make_payment(){
        if (!$this->loggedIn) {
            redirect(base_url('login'));
        }
        $this->helper->decrypt_get();
        extract($_GET);
        $user=$this->site->getUser($user_id);
        $client_dtl=$this->Booking_Model->get_client_detail($client_id);
        $this->data['user']=$user;
        
        $amount=(float)$amount;
        $this->data['amount']=$amount;
        $this->data['client_dtl']=$client_dtl;

        if($payment_method=='razorpay'){
            $this->load->library('Razor');
            $this->data['order_id']=$order_id;
            $this->data['razorpay_order_id']=$this->razor->create_order($client_dtl->razorpay_dataKey,$client_dtl->razorpay_secret_key,$amount*100,$order_id);
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
            $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
            $this->page_userconstruct('payment/razorpay', $this->data);
        }
        elseif($payment_method=='paytm'){
            $this->session->set_userdata(array('hotel_client_id'=>$client_id));
            $order_id=$order_id.'_'.strtotime("now");
            $this->data['order_id']=$order_id;
            header("Pragma: no-cache");
            header("Cache-Control: no-cache");
            header("Expires: 0");
            $this->load->view($this->theme . 'paytm_gateway/config_paytm',$this->data);
            $this->load->view($this->theme . 'paytm_gateway/encdec_paytm');
            $checkSum = "";
            $paramList = array();

            $ORDER_ID = $order_id;
            $CUST_ID = "123";
            $INDUSTRY_TYPE_ID = "11";
            $CHANNEL_ID = "WEB";
            $TXN_AMOUNT = $amount;

            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = PAYTM_MERCHANT_MID;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
            $paramList["CALLBACK_URL"] = base_url('user/Payment/paytmResponse');

            //Here checksum string will return by getChecksumFromArray() function.
            $checkSum = getChecksumFromArray($paramList, PAYTM_MERCHANT_KEY);
            echo "<html>
            <head>
            <title>Merchant Check Out Page</title>
            </head>
            <body>
                <center><h1>Please do not refresh this page...</h1></center>
                    <form method='post' action='".PAYTM_TXN_URL."' name='f1'>
            <table border='1'>
            <tbody>";

            foreach($paramList as $name => $value) {
            echo '<input type="hidden" name="' . $name .'" value="' . $value .         '">';
            }

            echo "<input type='hidden' name='CHECKSUMHASH' value='". $checkSum . "'>
            </tbody>
            </table>
            <script type='text/javascript'>
            document.f1.submit();
            </script>
            </form>
            </body>
            </html>";
        }

    }
}
