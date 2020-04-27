<?php    
defined('BASEPATH') OR exit('No direct script access allowed');
//require_once(APPPATH.'controllers/user/Home.php');    
class HomeIndex extends MY_Controller { 
	function __construct()
    {
        parent::__construct();
    }   
    public function index() {
    	$data['header'] = "headerHome";
        $this->page_userconstruct('welcome',$data);
    }    
}