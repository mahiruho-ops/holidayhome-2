<?php defined('BASEPATH') OR exit('No direct script access allowed');


class Terms extends MY_Controller
{

    function __construct()
    {
        parent::__construct();
       
        $this->lang->load('products', $this->Settings->user_language);
        $this->load->library('form_validation');
        
    }
    
    function index()
    {

       

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Terms And Conditions'));
        
        $meta = array('page_title' => 'Terms And Conditions', 'bc' => $bc);
        $this->page_construct('terms/index', $meta, $this->data);
    }

    

}
