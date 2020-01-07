<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump( $this->Owner);
        //var_dump($this->Admin);
       // var_dump($this->Shop_Admin);
class Test extends MY_Controller
{

    function __construct()
    {

        parent::__construct();
    //var_dump($this->controller_permission());
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->model('auth_model');
        $this->load->library('ion_auth');
    }

    function index()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/create_allocation', $meta, $this->data);
    }

    function list_allocation()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/list_allocation', $meta, $this->data);
    }
    function issue_check()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/issue_check', $meta, $this->data);
    }
    function view_allocation()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/view_allocation', $meta, $this->data);
    }

    function raise_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/raise_bill', $meta, $this->data);
    }

    function verify_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/verify_bill', $meta, $this->data);
    }
    function processing_details()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/processing_details', $meta, $this->data);
    }

    function source_master()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/source_master', $meta, $this->data);
    }

    function bank_master()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/bank_master', $meta, $this->data);
    }
    function scheme_master()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/scheme_master', $meta, $this->data);
    }
    function refund_sd()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/refund_sd', $meta, $this->data);
    }

    function future_payment()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/future_payment', $meta, $this->data);
    }

    function fund_transfer()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/fund_transfer', $meta, $this->data);
    }

    function list_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/list_bill', $meta, $this->data);
    }
    function list_cheque()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/list_cheque', $meta, $this->data);
    }


    function cheque_delivery()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/cheque_delivery', $meta, $this->data);
    }
    function pay_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/pay_bill', $meta, $this->data);
    }

    function party_master()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/party_master', $meta, $this->data);
    }

    function view_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/view_bill', $meta, $this->data);
    }

    function view_allotment()
        {
            // if ( ! $this->loggedIn) {
            //     redirect('login');
            // }
            // if ($this->Owner || $this->Shop_Admin) {
                
            // }else{
            //     $this->session->set_flashdata('warning', lang('access_denied'));
            //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
            // }

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

            $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
            $meta = array('page_title' => lang('users'), 'bc' => $bc);
            $this->page_construct('test/view_allotment', $meta, $this->data);
        }

    function pay_now_bill()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/pay_now_bill', $meta, $this->data);
    }
    function deduction_master()
    {
        // if ( ! $this->loggedIn) {
        //     redirect('login');
        // }
        // if ($this->Owner || $this->Shop_Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/deduction_master', $meta, $this->data);
    }
    function transfer_fund()
    {

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/transfer_fund', $meta, $this->data);
    }

    function view_raise_bill()
    {

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('test/view_raise_bill', $meta, $this->data);
    }




}
