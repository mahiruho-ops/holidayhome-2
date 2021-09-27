<?php defined('BASEPATH') or exit('No direct script access allowed');

/**
 * 
 */
class Helper
{
	private $ci;
	public function __construct()
    {
        $this->ci =& get_instance();
        $this->ci->load->library('encrypt');
        $this->ci->load->model('Ledger_model');
    }

    
	public function encrypt_sha1($data,$urlencode = false){
		if($urlencode)
		{
			return urlencode($data);
		}
		else{
			return $data;
		}
		if(empty($data)){
			return ;
		}

		if(is_array($data))
		{
			foreach ($data as $key => $value) {
				$data[$key] = $this->encrypt_sha1($value,$urlencode);
			}
			return $data;
		}

		//if string
		$data = $this->ci->encrypt->encode($data);
		if($urlencode)
		{
			$data = urlencode($data);
		}
		return $data;


		// $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
		//    $data = base64_encode($data);
	}
	public function decrypt_sha1($data){
		//var_dump($data);die();
		if(empty($data)){
			return ;
		}

		if(is_array($data))
		{
			foreach ($data as $key => $value) {
				$decoded = $this->decrypt_sha1($value);
				$data[$key] = $decoded === false ? $value : $decoded;
			}
			return $data;
		}

		//if string
		$decoded = $this->ci->encrypt->decode($data);
		return $decoded === false ? $data : $decoded;

		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);
		// $data = base64_decode($data);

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



	public function buildGetQuery($data,$encrypt=true)
	{
		//var_dump($data);die();
		if(is_array($data) && count($data)> 0)
		{
			$result = array();
			if($encrypt)
				$result = $this->encrypt_sha1($data);
			else
				$result = $data;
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