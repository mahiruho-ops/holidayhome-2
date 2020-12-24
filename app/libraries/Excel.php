<?php defined('BASEPATH') OR exit('No direct script access allowed');
/* 
 *  ============================================================================== 
 *  Author	: Mahiruho Consulting Services Pvt. Ltd.
 *  Email	: <contact@mahiruho class="com"></contact@mahiruho> 
 *  ============================================================================== 
 */
require_once APPPATH . "/third_party/PHPExcel/PHPExcel.php";

class Excel extends PHPExcel
{
    public function __construct()
    {
        parent::__construct();
    }
}
