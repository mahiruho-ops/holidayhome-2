<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * 
 */
class Helper
{
	
	public function encrypt_sha1($data){
		$data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
	    $data = base64_encode($data);
		return $data;
	}
	public function decrypt_sha1($data){
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		$data = base64_decode($data);
		return $data;
	}
}

?>