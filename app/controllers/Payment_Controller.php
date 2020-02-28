<?php
defined('BASEPATH') or exit('No direct script access allowed');
class Payment_Controller extends MY_Controller
{
    public function payment()
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        if ($this->input->post('pay_method')) {
            // print_r($this->input->post('pay_method'));
            // require_once("../paytm_gateway/config_paytm.php");
            // require_once("../paytm_gateway/encdec_paytm.php");
            header("Pragma: no-cache");
            header("Cache-Control: no-cache");
            header("Expires: 0");
            $this->load->view($this->theme . 'paytm_gateway/config_paytm');
            $this->load->view($this->theme . 'paytm_gateway/encdec_paytm');

            $checkSum = "";
            $paramList = array();

            $ORDER_ID = $_POST["order_id"];
            // $CUST_ID = $_POST["CUST_ID"];
            $CUST_ID = "jsjsjsj";
            $INDUSTRY_TYPE_ID = "yfhfhfhf";
            $CHANNEL_ID = "WEB";
            $TXN_AMOUNT = $_POST["amount"];
            // $EMAIL="biplab.das@mahiruho.com";

            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = PAYTM_MERCHANT_MID;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
            // $paramList["EMAIL"] = $EMAIL; //Email ID of customer
            // $paramList["VERIFIED_BY"] = "EMAIL"; //
            // $paramList["IS_USER_VERIFIED"] = "YES"; //
            // $paramList["EMAIL"] = $EMAIL;
            // $paramList[$this->security->get_csrf_token_name()] = $this->security->get_csrf_hash();
            $paramList["CALLBACK_URL"] = base_url('Payment_Controller/paytmResponse');
            /*
            $paramList["CALLBACK_URL"] = "http://localhost/PaytmKit/pgResponse.php";
            $paramList["MSISDN"] = $MSISDN; //Mobile number of customer
            $paramList["EMAIL"] = $EMAIL; //Email ID of customer
            $paramList["VERIFIED_BY"] = "EMAIL"; //
            $paramList["IS_USER_VERIFIED"] = "YES"; //

             */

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
            // $dt = '';
            // foreach ($paramList as $key => $value) {
            //     $dt .= '<input type="hidden" name="' . $key . '" value="' . $value . '">';
            // }
            // $data['hidden'] = $dt;
            // $data['checkSum'] = $checkSum;
            // $this->load->view($this->theme . 'payment/paytmRedirect', $data);
            // echo "<pre>";
            // print_r($dt);
            // die();

            // $this->data['order_id'] = $this->input->post('order_id');
            // $this->data['amount'] = $this->input->post('amount');
            // if($this->input->post('pay_method')=='razorpay'){
            //     // $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
            //     // $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
            //     // $this->page_construct('payment/razorpay', $meta, $this->data);
            // }
            // elseif ($this->input->post('pay_method')=='paytm') {
            //     // $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
            //     // $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
            //     // $this->page_construct('payment/paytm', $meta, $this->data);
            // }
        } else {
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL . 'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
            $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
            $this->page_construct('payment/make_payment', $meta, $this->data);
        }

    }
    public function paytmResponse()
    {
        header("Pragma: no-cache");
        header("Cache-Control: no-cache");
        header("Expires: 0");

        // following files need to be included
        $client_dtl=$this->Booking_Model->get_client_detail($this->Client_id);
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
                // redirect(base_url('Booking_Controller/booking_detail/'.$this->helper->encrypt_sha1($id)));
                redirect(base_url('admin/booking/view/'.$this->helper->encrypt_sha1($id)));
            }
            // echo "<b>Checksum matched and following are the transaction details:</b>" . "<br/>";
            // $booking_dtl=$this->Bookin_Model->get_booking_detail($this->input->post('ORDERID'));
            // if ($_POST["STATUS"] == "TXN_SUCCESS") {
            //     echo "<b>Transaction status is success</b>" . "<br/>";
            //     $total_paid_amnt=$this->Booking_Model->total_paid_booking_amount($booking_dtl->id);
            //     //Process your transaction here as success transaction.
            //     //Verify amount & order id received from Payment gateway with your application's order id and amount.
            // } else {
            //     echo "<b>Transaction status is failure</b>" . "<br/>";
            // }

            // if (isset($_POST) && count($_POST) > 0) {
            //     foreach ($_POST as $paramName => $paramValue) {
            //         echo "<br/>" . $paramName . " = " . $paramValue;
            //     }
            // }
        } else {
            echo "<b>Checksum mismatched.</b>";
            //Process transaction as suspicious.
        }
    }
    public function razorpay_success(){
        // print_r($this->input->post());
        // die();
        $id=$this->Booking_Model->razorpapy_transaction_control();
        if($id){
            $this->session->set_flashdata('messgae','Payment Completed Successfully !');
            // redirect(base_url('admin/booking/view/'.$this->helper->encrypt_sha1($id)));
            $this->session->unset_userdata(array('failed_booking'));
            redirect(base_url('admin/booking/view/'.$this->helper->encrypt_sha1($id)));
            // redirect(base_url('Booking_Controller/booking_detail/'.$this->helper->encrypt_sha1($id)));
        }
    }
    public function create_order($order_dtl){


    }
    public function make_payment(){
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        $this->helper->decrypt_get();
        extract($_GET);
        $user=$this->site->getUser($user_id);
        $client_dtl=$this->Booking_Model->get_client_detail($this->Client_id);
        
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
            $this->page_construct('payment/razorpay', $meta, $this->data);
        }
        elseif($payment_method=='paytm'){
            $order_id=$order_id.'_'.strtotime("now");
            $this->data['order_id']=$order_id;
            header("Pragma: no-cache");
            header("Cache-Control: no-cache");
            header("Expires: 0");
            $this->load->view($this->theme . 'paytm_gateway/config_paytm',$this->data);
            $this->load->view($this->theme . 'paytm_gateway/encdec_paytm');
            // print_r(PAYTM_MERCHANT_KEY);
            // die();
            $checkSum = "";
            $paramList = array();

            $ORDER_ID = $order_id;
            // $CUST_ID = $_POST["CUST_ID"];
            $CUST_ID = "123";
            $INDUSTRY_TYPE_ID = "11";
            $CHANNEL_ID = "WEB";
            $TXN_AMOUNT = $amount;
            // $EMAIL="biplab.das@mahiruho.com";

            // Create an array having all required parameters for creating checksum.
            $paramList["MID"] = PAYTM_MERCHANT_MID;
            $paramList["ORDER_ID"] = $ORDER_ID;
            $paramList["CUST_ID"] = $CUST_ID;
            $paramList["INDUSTRY_TYPE_ID"] = $INDUSTRY_TYPE_ID;
            $paramList["CHANNEL_ID"] = $CHANNEL_ID;
            $paramList["TXN_AMOUNT"] = $TXN_AMOUNT;
            $paramList["WEBSITE"] = PAYTM_MERCHANT_WEBSITE;
            // $paramList["EMAIL"] = $EMAIL; //Email ID of customer
            // $paramList["VERIFIED_BY"] = "EMAIL"; //
            // $paramList["IS_USER_VERIFIED"] = "YES"; //
            // $paramList["EMAIL"] = $EMAIL;
            // $paramList[$this->security->get_csrf_token_name()] = $this->security->get_csrf_hash();
            $paramList["CALLBACK_URL"] = base_url('Payment_Controller/paytmResponse');
            /*
            $paramList["CALLBACK_URL"] = "http://localhost/PaytmKit/pgResponse.php";
            $paramList["MSISDN"] = $MSISDN; //Mobile number of customer
            $paramList["EMAIL"] = $EMAIL; //Email ID of customer
            $paramList["VERIFIED_BY"] = "EMAIL"; //
            $paramList["IS_USER_VERIFIED"] = "YES"; //

             */

            //Here checksum string will return by getChecksumFromArray() function.
            $checkSum = getChecksumFromArray($paramList, PAYTM_MERCHANT_KEY);
            // print_r($checkSum);
            // die();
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
    public function google_api(){
        // die('hi');
        require_once APPPATH . "/third_party/google-api/vendor/autoload.php";

        $google =new Google_Client();
        // die('hi');
        $google->setClientId("330137697266-kea6ipsd1amla0lfn92tmclsqma9bpa3.apps.googleusercontent.com");
        // die('hi');
        $google->setClientSecret("gCyzfrD9Ab2toiPSfkZEcYwA");
        $google->setApplicationName("Holiday Home");
        $google->setRedirectUri("http://localhost/HolidayHome/Login/google_api");
        $google->addScope("email");
        // die('hi');
        $login_url=$google->createAuthUrl();
        echo "<script>window.location.href='".$login_url."'</script>";
    } 
}
