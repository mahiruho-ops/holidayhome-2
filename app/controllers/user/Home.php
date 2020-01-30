<?php  defined('BASEPATH') OR exit('No direct script access allowed');
class Home extends MY_Controller
{
	public function index(){
        $this->page_userconstruct('welcome');
	}

	public function about(){
        $this->page_userconstruct('about');
	}
	public function contact(){
		$this->page_userconstruct('contact');
	}
	public function destination(){
		$this->page_userconstruct('destination');
	}
	public function hotels_list(){
		$this->page_userconstruct('hotels_list');
	}
	public function tour_details(){
		$this->page_userconstruct('tour_details');
	}

}