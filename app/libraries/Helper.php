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
		if(empty($data)){
			return ;
		}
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

	public function decrypt_get()
	{
		//$get = $_GET;
		$result = array();
		if(count($_GET) > 0)
		{
			foreach($_GET as $key=>&$value)
			{
				$value = $this->decrypt_sha1($value);
				$result[$key] = $value;
			}
		}
		return $result;
	}

	public function getToPost()
	{
		//$get = $this->input->get();
		if(count($_GET) > 0)
		{
			foreach($_GET as $key=>$value)
			{
				$_POST[$key] = $value;
			}
		}
	}

	public function buildGetQuery($data)
	{
		if(is_array($data) && count($data)> 0)
		{
			$result = array();
			foreach($data as $key=>$value)
			{
				$result[$key] = $this->encrypt_sha1($value);
			}
			return http_build_query($result);
		}
		return "";
	}
	public function generate_token($length){
		$result = '';
		$characters       = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ0123456789';
		$charactersLength = strlen($characters);
		for ( $i = 0; $i < $length; $i++ ) {
			$result .= $characters[round((rand(0,10) / 10) * $charactersLength)];
		}
		return $result;
	}
}

?>