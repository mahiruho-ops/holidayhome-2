<?php
    defined('BASEPATH') OR exit('No direct script access allowed');
    class Payment_Controller extends MY_Controller
    {
        public function payment(){
            if ( ! $this->loggedIn) {
                redirect('admin/login');
            }
            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => AUTHOR_URL.'hotel/list-room', 'page' => lang('Room Master')), array('link' => '#', 'page' => 'List'));
        $meta = array('page_title' => 'Hotel List', 'bc' => $bc);
        $this->page_construct('payment/make_payment', $meta, $this->data);
        }
    }
?>