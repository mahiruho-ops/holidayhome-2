<?php defined('BASEPATH') OR exit('No direct script access allowed');


function encrypt_sha1($data, $urlencode=true){
    $ci = & get_instance();
    $ci->load->library('helper');
    $data = $ci->helper->encrypt_sha1($data,$urlencode);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    // $data = base64_encode($data);
    return $data;
}

function getGroupBalance($group_name)
{
    $ci = & get_instance();
    $ci->load->model('Ledger_model');
    //var_dump($group_name);die();
    return $ci->Ledger_model->getGroupBalance($group_name);
}