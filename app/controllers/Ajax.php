<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ajax extends CI_Controller
{
    public static $logfile;
	function __construct()
	{
		parent:: __construct();
        // if (!$this->loggedIn) {
        //     $this->session->set_userdata('requested_page', $this->uri->uri_string());
        //     $this->sma->md('login');
        // }
		$this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->load->library('datatables');
        $this->load->model('Site');
        $this->load->model('Auth_model');
        $this->load->model('Ledger_model');
        $this->load->model('Purchase_model');
        $this->Client_id = $this->helper->decrypt_sha1($this->session->userdata('client_id'));
	}
//  Start Facility  //
    public function get_facility($pdf = NULL, $xls = NULL){
        if ($pdf || $xls) {
            $this->db->select('*')
            ->from('facility')
            ->where('client_id',$this->Client_id);
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Facility List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:D1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Facility Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Type'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Description'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Price'));
                $row = 2;
                    foreach ($data as $data_row) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->name);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->type);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->description);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->price);
                        $row++;
                    }
                if ($pdf) {
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(70);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(70);
                    $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(70);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(70);
                }else{
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(70);
                }
                
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Facility_List_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
    
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');
    
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'facility/update-facility?id=$1','<i class="fa fa-edit"></i> Update');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you Sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'facility/delete-facility?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i>Delete</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select("facility.id as id,facility.name,facility.type,({$this->db->dbprefix('facility')}.quantity + ifnull(sum({$this->db->dbprefix('allocation')}.alloted_quantity),0)) as total_stock,ifnull(sum({$this->db->dbprefix('allocation')}.alloted_quantity),0) as total_allocated,facility.quantity as available")->from("facility")
            ->where('facility.client_id',$this->Client_id)
            ->join('allocation','allocation.item_id=facility.id','left')
            ->group_by('facility.id');
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            // $this->datatables->add_column("Actions", $action, "encrypt_sha1(booking.id)");
            echo $this->datatables->generate();
        }
    }

    public function get_allocation($pdf = NULL, $xls = NULL)
    {
        if ($pdf || $xls) {

            $this->db->select("id,allotment_date,reference_no,total_allocation,total_discard")->from("allocation_master")
            ->where('hotel_id',$this->input->get('hotel_id'));
           
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Allocation List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }

                $this->excel->getActiveSheet()->getStyle("A1:D2")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('B1', $this->Hotel_Model->get_hotel_name($this->input->get('hotel_id')));
                $this->excel->getActiveSheet()->SetCellValue('A2', lang('Date'));
                $this->excel->getActiveSheet()->SetCellValue('B2', lang('Reference No'));
                $this->excel->getActiveSheet()->SetCellValue('C2', lang('Total Allocation'));
                $this->excel->getActiveSheet()->SetCellValue('D2', lang('Total Discard'));
                $row = 3;
                    foreach ($data as $data_row) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->allotment_date);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->reference_no);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->total_allocation);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->total_discard);
                        $row++;
                    }
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                // if ($pdf) {
                //     $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                //     $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                //     $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                //     $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                // }else{
                //     $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                //     $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                //     $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                //     $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(70);
                // }
                
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Allocation List' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
    
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');
    
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            //var_dump($_REQUEST);die();
            $edit_link = anchor(AUTHOR_URL.'facility/update-facility?id=$1','<i class="fa fa-edit"></i> Update');
            $view_link = anchor(AUTHOR_URL.'hotel/allocation?id=$1','<i class="fa fa-eye"></i> View','data-toggle="modal" data-target="#myModal"');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you Sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'facility/delete-facility?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i>Delete</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $view_link . '</li>
                
            </ul>
            </div></div>';
           $this->datatables->select("id,allotment_date,reference_no,total_allocation,total_discard")->from("allocation_master")
            ->where('hotel_id',$this->input->post('hotel_id'));
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            //$this->datatables->add_column("Actions", $action, "encrypt_sha1(booking.id)");
            echo $this->datatables->generate();
        }
    }

    public function get_facility_price_by_id(){
        $id = $this->helper->encrypt_sha1($this->input->post('val'));
        $data = $this->Facility_Model->select_facility_by_id($id);
        echo $data->price;
    }
//  End Facility  //

//  Start Category  //
    public function get_category($pdf = NULL, $xls = NULL){
        if ($pdf || $xls) {
            $this->db->select('id,name')
            ->from('category')
            ->where('client_id',$this->Client_id);
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Room Type List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:A1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Room Type'));
                // $this->excel->getActiveSheet()->SetCellValue('B1', lang('Price'));
                $row = 2;
                    foreach ($data as $data_row) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->name);
                        // $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->price);
                        $row++;
                    }
                if ($pdf) {
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(150);
                    // $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(70);
                }else{
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    // $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                }
                
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Room_Type_List_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'category/update-category?id=$1','<i class="fa fa-edit"></i> Edit Room Type');
            
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'category/delete-category?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i> Delete</a>";
            $view_link = anchor(AUTHOR_URL.'category/view-category?id=$1', '<i class="fa fa-eye"></i> View Detail');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action  <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select('id,name')
            ->from('category')
            ->where('client_id',$this->Client_id);
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            echo $this->datatables->generate();
        }
    }
//  End Category  //

//  Start Hotel  //

    public function get_hotel($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db->select('id,hotel_name, concat(addrs ,"," ,street, "," ,StateName) as address, contact, DistrictName as city,replace(status,"_"," ") as status')
            ->from("hotel_master")
            ->join('state','hotel_master.state=state.StCode','left')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->where('client_id',$this->Client_id)
            ->order_by('id');
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Hotel List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:E1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Hotel Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Address'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Contact'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('City'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('Status'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->hotel_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->address);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->contact);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->city);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->status);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Hotel_Master_Details_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'hotel/update-hotel?id=$1','<i class="fa fa-edit"></i> Update Hotel');
            // $delete_link = anchor(AUTHOR_URL.'hotel/delete-hotel/$1', '<i class="fa fa-trash"></i> Delete Hotel');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'hotel/delete-hotel?id=$1' . "'>yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i> Delete</a>";
            $room_link = anchor(AUTHOR_URL.'hotel/add-room?id=$1', '<i class="fa fa-plus"></i> New Room');
            $list_room_link = anchor(AUTHOR_URL.'hotel/list-room?id=$1', '<i class="fa fa-list"></i> Rooms');
            $view_link = anchor(AUTHOR_URL.'hotel/view-hotel?id=$1','<i class="fa fa-eye"></i> Detail');
            $allocation_link = anchor(AUTHOR_URL.'hotel/allocate-item?id=$1','<i class="fa fa-bath"></i> Allocate Item');
            $allocation_list = anchor(AUTHOR_URL.'hotel/allocation-list?id=$1','<i class="fa fa-list"></i> Allocation List');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
                <li>' . $view_link . '</li>
                 <li>' . $allocation_link . '</li>
                 <li>' . $allocation_list . '</li>
                <li class="hotel_room">' . $room_link . '</li>
                <li class="list_room">' . $list_room_link . '</li>
            </ul>
            </div></div>';
            $this->datatables
            ->select('id,hotel_name, concat(addrs ,"," ,street, "," ,StateName) as address, contact, DistrictName,replace(status,"_"," ")')
            ->from("hotel_master")
            ->join('state','hotel_master.state=state.StCode','left')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->where('client_id',$this->Client_id)
            ->order_by('id');
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            echo $this->datatables->generate();
        }
    }
    public function get_booking_details($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            // $this->db->select('id,hotel_name, concat(addrs ,"," ,street, "," ,StateName) as address, contact, DistrictName as city,replace(status,"_"," ") as status')
            // ->from("hotel_master")
            // ->join('state','hotel_master.state=state.StCode','left')
            // ->join('city','city.DistCode=hotel_master.city','left')
            // ->where('client_id',$this->Client_id)
            // ->order_by('id');

            if($this->session->userdata('group_id')=='6'){
                $this->db->select('*')
                ->from('users')
                ->where('id',$this->session->userdata('user_id'));
                $q=$this->db->get();
                $hotel_id=$q->row()->hotel_id;
            }
            $this->db->select("booking.id,hotel_name,concat(DistrictName,', ',StateName) as location,order_id,concat({$this->db->dbprefix('users')}.first_name,' ',ifnull({$this->db->dbprefix('users')}.last_name,'')) as customer,booking_kyc.contact,DATE_FORMAT({$this->db->dbprefix('booking')}.create_date,'%d-%m-%Y %h:%i %p') as create_date,DATE_FORMAT({$this->db->dbprefix('booking')}.from_date,'%d-%m-%Y %h:%i %p') as from_date,DATE_FORMAT({$this->db->dbprefix('booking')}.to_date,'%d-%m-%Y %h:%i %p') as to_date,GROUP_CONCAT(distinct({$this->db->dbprefix('room')}.room_no)) as rooms,booking_type,total_room_amount,sd,tax_amount,additional_tax,discount_amount,gross_amount,payment_mode,booking.status,min({$this->db->dbprefix('booking_room')}.checkin_time) as checkin_date, max({$this->db->dbprefix('booking_room')}.checkout_time) as checkout_date,caution_money.refunded_amount,if({$this->db->dbprefix('caution_money')}.id is null,'unsettled','setteled') as refund_status,group_concat(distinct(facility_room.room_no)) as damage_in,concat(booking_clerk.first_name,' ',booking_clerk.last_name) as booking_clerk,if(mcs_booking.status='CheckIn' or mcs_booking.status='CheckOut' ,concat(hotel_clerk.first_name,' ',hotel_clerk.last_name),'') as hotel_clerk")
            ->from("booking")
            ->join('hotel_master','booking.hotel_id=hotel_master.id','left')
            ->join('state','hotel_master.state=state.StCode','left')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->join('users','users.id=booking.user_id','left')
            ->join('booking_kyc','booking.id=booking_kyc.booking_id','left')
            ->join('booking_room','booking.id=booking_room.booking_id and booking_room.canceled=0')
            ->join('room','room.id=booking_room.room_id and booking_room.booking_id=booking.id')
            ->join('caution_money','booking.id=caution_money.booking_id','left')
            ->join('booking_room_facility','booking.id=booking_room_facility.booking_id and booking_room_facility.damaged_status=1','left')
            ->join('room as facility_room','facility_room.id=booking_room_facility.room_id','left')
            ->join('users as booking_clerk','booking_clerk.id=booking.create_by')
            ->join('users as hotel_clerk','hotel_clerk.id=booking.update_by')
            ->group_by('booking.id')
            ->where('booking.client_id',$this->Client_id)
            ->where('booking.from_date between "'.$this->input->get('first_date').'" and "'.$this->input->get('last_date').'"');
            if($this->input->get('hotel_id')){
                if($this->input->get('hotel_id')!=0 || $this->input->get('hotel_id')!='0'){
                    $this->db->where('booking.hotel_id',$this->input->get('hotel_id'));
                }
                else{
                    if($this->session->userdata('group_id')=='6'){
                        $this->db->where('booking.hotel_id',$hotel_id);
                    }
                }
            }
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('booking.id',$arr);
            }
            $result = $this->db->get()->result();
            //var_dump($this->db->last_query(),$data);
            if(!empty($result)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Hotel List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $row = 1;
                $this->excel->getActiveSheet()->getStyle("A$row:Z$row")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue("F$row","Booking Report for {$this->input->get('first_date')} to {$this->input->get('last_date')}");
                $row++;
                $this->excel->getActiveSheet()->getStyle("A$row:Z$row")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A' . $row, lang('Sl No.'));
                $this->excel->getActiveSheet()->SetCellValue('B' . $row, lang('Holiday Home'));
                $this->excel->getActiveSheet()->SetCellValue('C' . $row, lang('Location'));
                $this->excel->getActiveSheet()->SetCellValue('D' . $row, lang('Booking id'));
                $this->excel->getActiveSheet()->SetCellValue('E' . $row, lang('Customer Name'));
                $this->excel->getActiveSheet()->SetCellValue('F' . $row, lang('Primary Guest\'s Contact Number'));

                $this->excel->getActiveSheet()->SetCellValue('G' . $row, lang('Booking Date'));
                $this->excel->getActiveSheet()->SetCellValue('H' . $row, 'Booked from');
                $this->excel->getActiveSheet()->SetCellValue('I' . $row, 'Booked upto');
                $this->excel->getActiveSheet()->SetCellValue('J' . $row, 'Rooms');
                $this->excel->getActiveSheet()->SetCellValue('K' . $row, 'Booking type');
                $this->excel->getActiveSheet()->SetCellValue('L' . $row, 'Booking amount');
                $this->excel->getActiveSheet()->SetCellValue('M' . $row, 'Caution money amount');
                $this->excel->getActiveSheet()->SetCellValue('N' . $row, 'GST amount');
                $this->excel->getActiveSheet()->SetCellValue('O' . $row, 'Service Charges');
                $this->excel->getActiveSheet()->SetCellValue('P' . $row, 'Discount');
                $this->excel->getActiveSheet()->SetCellValue('Q' . $row, 'Total bill amount');
                $this->excel->getActiveSheet()->SetCellValue('R' . $row, 'Payment mode');
                $this->excel->getActiveSheet()->SetCellValue('S' . $row, 'Booking status');
                $this->excel->getActiveSheet()->SetCellValue('T' . $row, 'Check in date');
                $this->excel->getActiveSheet()->SetCellValue('U' . $row, 'Check out date');
                $this->excel->getActiveSheet()->SetCellValue('V' . $row, 'Refunded Caution money');
                $this->excel->getActiveSheet()->SetCellValue('W' . $row, 'Caution money refund status');
                $this->excel->getActiveSheet()->SetCellValue('X' . $row, 'Damage status');
                $this->excel->getActiveSheet()->SetCellValue('Y' . $row, 'Booking clerk');
                $this->excel->getActiveSheet()->SetCellValue('Z' . $row, 'Hotel clerk');
                $row++;
                $total_room_amount = 0;
                $total_sd = 0;
                $total_tax = 0;
                $total_additional = 0;
                $total_discount = 0;
                $total_gross = 0;
                foreach ($result as $data) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $row-2);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data->hotel_name);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data->location);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data->order_id);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data->customer);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data->contact);

                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data->create_date);
                    $this->excel->getActiveSheet()->SetCellValue('H' . $row, $data->from_date);
                    $this->excel->getActiveSheet()->SetCellValue('I' . $row, $data->to_date);
                    $this->excel->getActiveSheet()->SetCellValue('J' . $row, $data->rooms);
                    $this->excel->getActiveSheet()->SetCellValue('K' . $row, $data->booking_type);
                    $this->excel->getActiveSheet()->SetCellValue('L' . $row, $data->total_room_amount);
                    $this->excel->getActiveSheet()->SetCellValue('M' . $row, $data->sd);
                    $this->excel->getActiveSheet()->SetCellValue('N' . $row, $data->tax_amount);
                    $this->excel->getActiveSheet()->SetCellValue('O' . $row, $data->additional_tax);
                    $this->excel->getActiveSheet()->SetCellValue('P' . $row, $data->discount_amount);
                    $this->excel->getActiveSheet()->SetCellValue('Q' . $row, $data->gross_amount);
                    $this->excel->getActiveSheet()->SetCellValue('R' . $row, $data->payment_mode);
                    $this->excel->getActiveSheet()->SetCellValue('S' . $row, $data->status);
                    $this->excel->getActiveSheet()->SetCellValue('T' . $row, $data->checkin_date);
                    $this->excel->getActiveSheet()->SetCellValue('U' . $row, $data->checkout_date);
                    $this->excel->getActiveSheet()->SetCellValue('V' . $row, $data->refunded_amount);
                    $this->excel->getActiveSheet()->SetCellValue('W' . $row, $data->refund_status);
                    $this->excel->getActiveSheet()->SetCellValue('X' . $row, $data->damage_in);
                    $this->excel->getActiveSheet()->SetCellValue('Y' . $row, $data->booking_clerk);
                    $this->excel->getActiveSheet()->SetCellValue('Z' . $row, $data->hotel_clerk);
                    $total_room_amount += $data->total_room_amount;
                    $total_sd += $data->sd;
                    $total_tax += $data->tax_amount;
                    $total_additional += $data->additional_tax;
                    $total_discount += $data->discount_amount;
                    $total_gross += $data->gross_amount;
                    $row++;
                }
                $this->excel->getActiveSheet()->SetCellValue('K' . $row, 'Total');
                $this->excel->getActiveSheet()->SetCellValue('L' . $row, $total_room_amount);
                $this->excel->getActiveSheet()->SetCellValue('M' . $row, $total_sd);
                $this->excel->getActiveSheet()->SetCellValue('N' . $row, $total_tax);
                $this->excel->getActiveSheet()->SetCellValue('O' . $row, $total_additional);
                $this->excel->getActiveSheet()->SetCellValue('P' . $row, $total_discount);
                $this->excel->getActiveSheet()->SetCellValue('Q' . $row, $total_gross);

                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Hotel_Booking_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $view_link = anchor(AUTHOR_URL.'booking/view?id=$1','View');
            $reschedule_link = anchor(AUTHOR_URL.'booking/modify?id=$1','Reschedule');

            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('Action') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $view_link . '</li>
                
            </ul>
            </div></div>';
            // if($this->session->userdata('group_id')=='6'){
            //     $this->db->select('*')
            //     ->from('users')
            //     ->where('id',$this->session->userdata('user_id'));
            //     $q=$this->db->get();
            //     $hotel_id=$q->row()->hotel_id;
            // }
            $this->datatables->select("booking.id as bookingid,hotel_name,concat(DistrictName,', ',StateName) as location,order_id,concat({$this->db->dbprefix('users')}.first_name,' ',ifnull({$this->db->dbprefix('users')}.last_name,'')) as customer,DATE_FORMAT({$this->db->dbprefix('booking')}.create_date,'%d-%m-%Y %h:%i %p') as create_date,DATE_FORMAT({$this->db->dbprefix('booking')}.from_date,'%d-%m-%Y %h:%i %p') as from_date,DATE_FORMAT({$this->db->dbprefix('booking')}.to_date,'%d-%m-%Y %h:%i %p') as to_date,GROUP_CONCAT(distinct({$this->db->dbprefix('room')}.room_no)) as rooms,total_room_amount,sd,tax_amount,discount_amount,gross_amount,upper(payment_mode),upper({$this->db->dbprefix('booking')}.status) as status,if({$this->db->dbprefix('caution_money')}.id is null,'UNSETTELED','SETTELED') as refund_status")
            ->from("booking")
            ->join('hotel_master','booking.hotel_id=hotel_master.id','left')
            ->join('state','hotel_master.state=state.StCode','left')
            ->join('city','city.DistCode=hotel_master.city','left')
            ->join('users','users.id=booking.user_id','left')
            ->join('booking_kyc','booking.id=booking_kyc.booking_id','left')
            ->join('booking_room','booking.id=booking_room.booking_id and booking_room.canceled=0')
            ->join('room','room.id=booking_room.room_id and booking_room.booking_id=booking.id')
            ->join('caution_money','booking.id=caution_money.booking_id','left')
            ->join('booking_room_facility','booking.id=booking_room_facility.booking_id','left')
            ->join('room as facility_room','facility_room.id=booking_room_facility.room_id','left')
            ->join('users as booking_clerk','booking_clerk.id=booking.create_by')
            ->join('users as hotel_clerk','hotel_clerk.id=booking.update_by')
            ->group_by('booking.id')
            ->where('booking.client_id',$this->Client_id)
            ->where('booking.from_date between "'.$this->input->get('first_date').'" and "'.$this->input->get('last_date').'"');
            if($this->input->get('hotel_id')){
                if($this->input->get('hotel_id')!=0 || $this->input->get('hotel_id')!='0'){
                    $this->datatables->where('booking.hotel_id',$this->input->get('hotel_id'));
                }
                else{
                    if($this->session->userdata('group_id')=='6'){
                        $this->datatables->where('booking.hotel_id',$hotel_id);
                    }
                }
            }
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->datatables->where_in('booking.id',$arr);
            }
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(bookingid)");
            echo $this->datatables->generate();
            // echo "</br>".$this->db->last_query();
            // $result = $this->datatables->get()->result();
            // $this->datatables
            // ->select("booking.id,DATE_FORMAT(mcs_booking.create_date,'%d-%m-%Y %h:%i %p') as create_date,DATE_FORMAT(mcs_booking.from_date,'%d-%m-%Y %h:%i %p') as from_date,DATE_FORMAT(mcs_booking.to_date,'%d-%m-%Y %h:%i %p') as to_date, concat(hotel_name ,', ',StateName, ',' ,DistrictName) as address,concat(first_name,' ',last_name,', ',phone ) as user_dtl, booking.status, booking.gross_amount, sum(ifnull({$this->db->dbprefix(booking_payment)}.amount,0)) as paid,({$this->db->dbprefix(booking)}.gross_amount-sum(ifnull({$this->db->dbprefix(booking_payment)}.amount,0))) as due")
            // ->from("booking")
            // ->join('hotel_master','booking.hotel_id=hotel_master.id','left')
            // ->join('state','hotel_master.state=state.StCode','left')
            // ->join('city','city.DistCode=hotel_master.city','left')
            // ->join('users','users.id=booking.user_id','left')
            // ->join('booking_payment','booking_payment.booking_id=booking.id and booking_payment.failed=0','left')
            // ->group_by('booking.id')
            // ->where('booking.client_id',$this->Client_id)
            // ->where('booking.from_date between "'.$this->input->post('first_date').'" and "'.$this->input->post('last_date').'"');
            // if($this->input->post('hotel_id')!=0 || $this->input->post('hotel_id')!='0'){
            //     $this->db->where('booking.hotel_id',$this->input->post('hotel_id'));
            // }
            // else{
            //     if($this->session->userdata('group_id')=='6'){
            //         $this->db->where('booking.hotel_id',$hotel_id);
            //     }
            // }
            //$this->datatables->add_column("Payment Status","$1","booking.gross_amount-paid");
        }
    }
	public function get_state_by_city()
	{
		$city=$this->input->post('cityvalue');
		$data= $this->input->post('newstatevalue');
		$result=$this->Hotel_Model->get_city_by_state($data);
		echo '<option value="0">Select City</option>';
		foreach ($result as $row) {
            echo '<option value="'.$row->DistCode.'">'.$row->DistrictName.'</option>';
		}
	}
    public function get_bed(){
        $edit_link = anchor(AUTHOR_URL.'hotel/update-bed/$1', '<i class="fa fa-edit"></i> Edit Bed', 'data-toggle="modal" data-target="#myModal"');
        $delete_link = anchor(AUTHOR_URL.'hotel/delete-bed/$1', '<i class="fa fa-file-text-o"></i> Delete Bed');
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('actions') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $edit_link . '</li>
            <li>' . $delete_link . '</li>
        </ul>
        </div></div>';
        $this->datatables
        ->select('id,bed_name')
        ->from("bed")
        ->where('client_id',$this->Client_id)
        ->order_by('id');
        $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
        echo $this->datatables->generate();
    }

    public function get_amenities($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db->select('amenity_name,description,id')
                ->from("amenities")
                ->where('client_id',$this->Client_id);
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $this->db->order_by('id');
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Hotel List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Amenity Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Description'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->amenity_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, strip_tags($data_row->description));
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(100);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(100);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Amenities_Details_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'amenities/edit?id=$1', '<i class="fa fa-edit"></i> Edit', 'data-toggle="modal" data-target="#myModal"'); 
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                
            </ul>
            </div></div>';       
            $this->datatables
            ->select('id,amenity_name,description')
            ->from("amenities")
            ->where('client_id',$this->Client_id)
            ->order_by('id');
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            echo $this->datatables->generate();
        }
    }

     public function get_ledger_groups($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('acnt_ledger_group.id,acnt_ledger_group.ledger_group_name,parent.ledger_group_name as parent_group,acnt_ledger_group.classification')
            ->from("acnt_ledger_group")
            ->join('acnt_ledger_group as parent','parent.id=acnt_ledger_group.parent_ledger_group_id','left')
            ->where('acnt_ledger_group.client_id',$this->Client_id)->order_by('id');
            
           
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Hotel List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Group Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Parent group'));
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Classification');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Closing Balance');
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->ledger_group_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, strip_tags($data_row->parent_group));
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, strip_tags($data_row->classification));
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $this->Ledger_model->getGroupBalance($data_row->ledger_group_name));
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Ledger_groups_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'ledger/edit-group?id=$1', '<i class="fa fa-edit"></i> Edit', 'data-toggle="modal" data-target="#myModal"');
            $view_link = anchor(AUTHOR_URL.'ledger/view-group?id=$1', '<i class="fa fa-eye"></i> View');
           $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you Sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'ledger/delete-group?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i> Delete</a>";  
           $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $view_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>'; 
            $this->datatables
            ->select('acnt_ledger_group.id as id,acnt_ledger_group.ledger_group_name as name,ifnull(parent.ledger_group_name,"Root Level") as parent_group,acnt_ledger_group.classification')
            ->from("acnt_ledger_group")
            ->join('acnt_ledger_group as parent','parent.id=acnt_ledger_group.parent_ledger_group_id','left')
            ->where('acnt_ledger_group.client_id',$this->Client_id);
            $this->datatables->add_column('balance','$1',"getGroupBalance(name)");
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }
    public function get_ledgers($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('acnt_ledger.id,acnt_ledger.ledger_name,acnt_ledger_group.ledger_group_name as group,acnt_ledger.opening_balance,acnt_ledger.opening_balance_date,acnt_ledger.closing_balance,acnt_ledger.description')
            ->from("acnt_ledger")
            ->join('acnt_ledger_group','acnt_ledger_group.id=acnt_ledger.ledger_group_id','left')
            ->where('acnt_ledger.client_id',$this->Client_id)->order_by('id');
            
           
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Ledger List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Ledger'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Group'));
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Opening Balance');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Opening Balance Date');
                $this->excel->getActiveSheet()->SetCellValue('E1', 'Current Balance');
                $this->excel->getActiveSheet()->SetCellValue('F1', 'Description');
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->ledger_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, strip_tags($data_row->group));
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, strip_tags($data_row->opening_balance));
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, strip_tags($data_row->opening_balance_date));
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, strip_tags($data_row->closing_balance));
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, strip_tags($data_row->description));
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Ledgers_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'ledger/edit?id=$1', '<i class="fa fa-edit"></i> Edit'); 
            $view_link = anchor(AUTHOR_URL.'ledger/view?id=$1', '<i class="fa fa-eye"></i> View');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';       
            $this->datatables
            ->select('acnt_ledger.id as id,acnt_ledger.ledger_name,acnt_ledger_group.ledger_group_name as group,acnt_ledger.opening_balance,acnt_ledger.opening_balance_date,acnt_ledger.closing_balance')
            ->from("acnt_ledger")
            ->join('acnt_ledger_group','acnt_ledger_group.id=acnt_ledger.ledger_group_id','left')
            ->where('acnt_ledger.client_id',$this->Client_id)->order_by('id');
            
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }

    public function getPurchases($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('purchases.id as id,purchase_date,invoice_no,reference_no,acnt_ledger.ledger_name,total,total_cost,total_tax')
            ->from('purchases')
            ->join('acnt_ledger','purchases.ledger_id=acnt_ledger.id','left')
            ->where('purchases.client_id',$this->Client_id);
            
           
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle("Purchases");
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:G1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $this->excel->getActiveSheet()->SetCellValue('B1', 'Invoice No');
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Reference No');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Supplier');
                $this->excel->getActiveSheet()->SetCellValue('E1', 'Total Cost');
                $this->excel->getActiveSheet()->SetCellValue('F1', 'Total Tax');
                $this->excel->getActiveSheet()->SetCellValue('G1', 'Grand Total');
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->purchase_date);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->invoice_no);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->reference_no);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->ledger_name);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->total_cost);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->total_tax);
                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->total);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(10);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(12);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(12);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(12);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(12);
                $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(12);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Purchases_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'purchases/edit?id=$1', '<i class="fa fa-edit"></i> Edit'); 
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                
            </ul>
            </div></div>';       
            $this->datatables
            ->select('purchases.id as id,purchase_date,invoice_no,reference_no,acnt_ledger.ledger_name,total')
            ->from('purchases')
            ->join('acnt_ledger','purchases.ledger_id=acnt_ledger.id','left')
            ->where('purchases.client_id',$this->Client_id);
            
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }
    public function get_price_by_room_type(){
        $room_type = $this->input->post('val');
        $data = $this->Hotel_Model->get_price_by_room_type($room_type);
        echo $data->price;
    }
    public function get_hotel_room($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $id = $this->helper->decrypt_sha1($this->input->get('v'));
            $this->db->select('room.id as id,hotel_name,room_no,floor_no,bed_capacity,bed_name,GROUP_CONCAT(mcs_category.name," (Rs- ",mcs_hotel_category.price ,", ",mcs_hotel_category.child_capacity, ",", mcs_hotel_category.adult_capacity, ")" SEPARATOR " || ") as room_price,room.status as status ')
            ->from('room')
            ->join('hotel_master','room.hotel_id=hotel_master.id','left')
            ->join('bed','room.bed_type=bed.id','left')
            ->join('room_type','room.hotel_id=room_type.hotel_id AND room.id=room_type.room_id','left')
            ->join('category','room_type.room_type=category.id','left')
            ->join('hotel_category','hotel_category.hotel_id=room_type.hotel_id AND hotel_category.cat_id=room_type.room_type','left')
            ->where('room.hotel_id',$id)
            ->where('room.client_id',$this->Client_id)
            ->group_by('room.id','asc');
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('room.id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Hotel List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:E1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Hotel Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Room No'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Floor No'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Room Type & Price'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('status'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->hotel_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->room_no);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->floor_no);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->room_price);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->status);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(65);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Room_Details_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'hotel/update-room?id=$1&hotel_id=$2', '<i class="fa fa-edit"></i> Update');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'hotel/delete-room?id=$1&hotel_id=$2' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete Room</a>";
            // $delete_link = anchor(AUTHOR_URL.'hotel/delete-bed/$1', '<i class="fa fa-file-text-o"></i> Delete Bed');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
            $this->datatables->select('room.id as id,room.hotel_id as h_id,room_no,floor_no,GROUP_CONCAT(mcs_category.name," (Rs- ",mcs_hotel_category.price ,", ",mcs_hotel_category.child_capacity, ",", mcs_hotel_category.adult_capacity, ")" SEPARATOR " </br> ") as room_price,room.status as status ')
            ->from('room')
            // ->join('hotel_master','room.hotel_id=hotel_master.id','left')
            // ->join('bed','room.bed_type=bed.id','left')
            // ->join('room_type','room.hotel_id=room_type.hotel_id AND room.id=room_type.room_id','left')
            // ->join('category','room_type.room_type=category.id','left')
            
            ->join('room_type','room_type.room_id=room.id','left')
            ->join('hotel_category','hotel_category.hotel_id=room_type.hotel_id AND hotel_category.cat_id=room_type.room_type','left')
            ->join('category','room_type.room_type=category.id','left')
            ->where('room.client_id',$this->Client_id)
            ->where('room.hotel_id',$this->helper->decrypt_sha1($this->input->post('hotel_id')))
            ->group_by('room.id','asc');
            $this->datatables->add_column("Actions",$action,'encrypt_sha1(id),encrypt_sha1(h_id)')->unset_column('h_id');
            echo $this->datatables->generate();
        }
    }
// End Hotel

//  State Clent Offer Condition  //
    public function get_offer_condition($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('client_offer_condition.id as id,client_offer_condition.name as offer_name,DATE_FORMAT(discount_from,"%d-%m-%Y %h:%i %p") as discount_from,DATE_FORMAT(discount_to,"%d-%m-%Y %h:%i %p") as discount_to,rate_in_amount,rate_in_percentage,GROUP_CONCAT(mcs_category.name SEPARATOR " | ") as room_type')
            ->from("client_offer_condition")
            ->join('client_offer_condition_room_type','client_offer_condition.id=client_offer_condition_room_type.offer_id','left')
            ->join('category','client_offer_condition_room_type.room_type=category.id','left')
            ->where('client_offer_condition.client_id',$this->Client_id)
            ->group_by('client_offer_condition.id','asc');
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('client_offer_condition.id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Client Offer Condition'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:F1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Offer Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Discount From'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Discount To'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Rate In Amount'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('Percentage'));
                $this->excel->getActiveSheet()->SetCellValue('F1', lang('Room Type'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->offer_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->discount_from);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->discount_to);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->rate_in_amount);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->rate_in_percentage);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->room_type);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Client_offer_condition_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'offer-condition/update-condition?id=$1','<i class="fa fa-edit"></i> Edit Rule');
            $view_link = anchor(AUTHOR_URL.'offer-condition/view-condition?id=$1','<i class="fa fa-eye"></i>View Rule');
            
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'offer-condition/delete-condition?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';
            $this->datatables->select('client_offer_condition.id as id,client_offer_condition.name as offer_name,DATE_FORMAT(discount_from,"%d-%m-%Y %h:%i %p") as discount_from,DATE_FORMAT(discount_to,"%d-%m-%Y %h:%i %p") as discount_to,rate_in_amount,concat(rate_in_percentage," %") as rate_in_percentage,GROUP_CONCAT(mcs_category.name SEPARATOR " | ") as room_type,add_discount,status')
            ->from("client_offer_condition")
            ->join('client_offer_condition_room_type','client_offer_condition.id=client_offer_condition_room_type.offer_id','left')
            ->join('category','client_offer_condition_room_type.room_type=category.id','left')
            ->where('client_offer_condition.client_id',$this->Client_id)
            ->group_by('client_offer_condition.id','asc');
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
            echo $this->datatables->generate();
        }
    }
//  End Client Offer Condition  //
//User
    public function user_suggestion()
    {
        $term = $this->input->get('term');
        $limit = $this->input->get('limit');
        //var_dump($term,$limit);die();
        $users = $this->Site->searchUser($term,$limit);
        echo json_encode($users);
    }
//End User
// State and City - Common //

    public function get_states($value = "id"){
        $states = $this->Site->getStates($value);
        echo json_encode($states);
    }

    public function get_cities($stateId,$value="id"){
        $cities = $this->site->getCities($stateId,$value);
        echo json_encode($cities);
    }
    public function get_cities_by_name($stateId,$value="id")
    {
        
        $cities = $this->site->getCitiesByName($stateId,$value);
        echo json_encode($cities);
    }

// End State and City - Common //

// Start Hotel Booking //

    public function search_hotel(){
        $state = $this->input->post('state');
        $city = $this->input->post('city');
        $CheckIn = $this->sma->fsd($this->input->post('CheckIn'));
        $CheckOut = $this->sma->fsd($this->input->post('CheckOut'));
        //print_r("<pre>");
        $state = '36';
        $city ='641';
        $CheckIn ="2020-02-19" ;
        $CheckOut = "2020-02-29";
        $data = $this->Booking_Model->search_hotel($state,$city,$CheckIn,$CheckOut,$this->client_id);
        foreach ($data as $key => $value) {
            $result[$key] = $this->Offer_Condition_Model->getRoomsPriceWithOffer($value->id,$value->cat_id);
            $result[$key]->hotel_name = $value->hotel_name;
            $result[$key]->hotel_images = $this->Booking_Model->hotel_images($value->id);
            $result[$key]->amenities = $this->Booking_Model->get_hotel_amenities($value->id);
        }
        $this->data['result'] = $result;
        $this->data['CheckIn'] = $CheckIn;
        $this->data['CheckOut'] = $CheckOut;
        // echo $this->load->view($this->theme ."/booking/search_hotel_view",$this->data);
    }

// End Hotel Booking //


// start Coupon Master //

    public function get_coupon($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('couponId,couponCode,DATE_FORMAT(effectiveDate,"%d-%m-%Y %h:%i %p") as effectiveDate,DATE_FORMAT(expiryDate,"%d-%m-%Y %h:%i %p") as expiryDate,if(discountType="percentage","Percentage","Flat Amount") as discountType,discountValue,minimumBillingAmount,allowedPerUser')
            ->from("coupon")
            ->where('client_id',$this->Client_id);
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('couponId',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('coupon'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:G1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Coupon Code'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Effective Date'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Expiry Date'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Discount Type'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('Discount Value'));
                $this->excel->getActiveSheet()->SetCellValue('F1', lang('Minimum Billing Amount'));
                $this->excel->getActiveSheet()->SetCellValue('G1', lang('Allowed Per User'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->couponCode);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->effectiveDate);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->expiryDate);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->discountType);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->discountValue);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->minimumBillingAmount);
                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->allowedPerUser);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(18);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(21);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Coupon' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $edit_link = anchor(AUTHOR_URL.'coupon/edit?id=$1','<i class="fa fa-edit"></i> Edit');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'coupon/delete?id=$1' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-trash\"></i>Delete</a>";
            $view_link = anchor(AUTHOR_URL.'coupon/view?id=$1','<i class="fa fa-list"></i> View');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';
            $this->datatables
            ->select('couponId,couponCode,DATE_FORMAT(effectiveDate,"%d-%m-%Y %h:%i %p") as effectiveDate,DATE_FORMAT(expiryDate,"%d-%m-%Y %h:%i %p") as expiryDate,if(discountType="percentage","Percentage","Flat Amount"),discountValue,minimumBillingAmount,allowedPerUser')
            ->from("coupon")
            ->where('client_id',$this->Client_id);
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(couponId)");
            echo $this->datatables->generate();
        }
    }
    public function check_coupon_for_user(){
        $data = json_decode(stripslashes($_POST['data']));
        $user_id=empty($data->user_id) ? 0 : $data->user_id;
        $hotel_id=$data->hotel_id;
        $amount=$data->amount;
        //var_dump($data,$user_id,$amount);die();
        if($user_id==0){
            $new_user=1;
            $user_dtl['group_id']=2;
            $user_dtl['department_id']=0;
            $user_dtl=(object)$user_dtl;
        }
        else{
            $new_user=$this->Coupon_model->check_new_user($user_id);
        
            $user_dtl=$this->Site->getUser($user_id);
        }
        
        $client_id=$this->Coupon_model->get_client_byHotel($hotel_id);
        $available_coupon=$this->Coupon_model->get_availableCoupon($user_dtl,$client_id,$amount,$new_user);
        echo '<option value="">Select Coupon</option>';
        foreach ($available_coupon as $key => $value) {
            if($value->discountType=="flat"){
                $discount_type = "Rs. ".$value->discountValue;
            }else{
                $discount_type = $value->discountValue."%";
            }
            echo'<option value="'.$value->couponId.'">'.$value->couponCode.' ('.$discount_type.', Max Discount - '.($value->maximumDiscount==0?"Unlimited":$value->maximumDiscount).')</option>';
        }
    }
    public function check_coupon_by_id(){
        $coupon_id = $this->input->post('coupon_id');
        $data = $this->Coupon_model->check_coupon_details_by_id($coupon_id);
        echo json_encode($data);
    }

// end Coupon Master //DATE_FORMAT(effectiveDate,"%d-%m-%Y %H:%i:%s")

//Location & hOtel Search
public function searchLocationOrHotel(){
    if (isset($_GET['term'])) {
        $term = $_GET['term'];
        $result = $this->site->search_location($_GET['term'],$this->client_id);
        $res = $this->site->search_state_city($_GET['term']);
        $final_res=array_merge($result,$res);
        if (count($final_res) > 0) {
            foreach ($final_res as $key=>$row)
             $arr_result[] = array(
                'label'			=> $row['result'],
                'detail'        => $row
            );
            echo json_encode($arr_result);
        }
        else {
            echo json_encode(array(array(
                'label'=>"No result found.",
                'value'=>$term,
                'detail'=>array('hotelId'=>"","cityId"=>"",'stateId'=>"")
            )));
        }
    }
}
//Location & hOtel Search

public function fb_login(){
    // print_r($this->input->post());
    // die();
    $this->load->library('sma');
    $this->identity_column ="username";
    $email=$this->input->post('response')['email'];
    $check_user=$this->Login_Model->check_user_exist($email);
    if(!empty($check_user)){
        $this->Auth_model->set_session($check_user,'fb');
        
    }
    else{
        $additional_data=array(
            'first_name' => $this->input->post('response')['first_name'],
            'email' => $this->input->post('response')['email'],
            'last_name' => $this->input->post('response')['last_name'],
            'gender' => $this->input->post('response')['gender'],
            'd_o_b' => date('Y-m-d',strtotime($this->input->post('response')['birthday'])),
            'address' => empty($this->input->post('response')['location'])?'':$this->input->post('response')['location']['name'],
        );
        // print_r($additional_data);
        // die();
        $res=$this->Booking_Model->add_user($additional_data);
        $user=$this->site->getUser($res['user_id']);
        $this->Auth_model->set_session($user,'fb');
        // die();
    }
    $referrer = $this->session->userdata('requested_front_page') ? $this->session->userdata('requested_front_page') : '';
    echo $referrer;
}
//  Start Other Tax  //
    public function calculate_other_tax(){
        $total_room_price = $this->input->post('data');
        $tax_result = $this->Booking_Model->select_tax();
        $total_tax_amount =0;
        if($total_room_price>0){
            foreach ($tax_result as $tax_key => $tax_value) {
                if($tax_value->type == "percent"){
                    $tax_amount = ($total_room_price *  ($tax_value->value/100));
                    $total_tax_amount +=$tax_amount;
                }else{
                    $tax_amount = $tax_value->value;
                    $total_tax_amount +=$tax_amount;
                }
            }
            echo $total_tax_amount;
        }else{
            echo $total_tax_amount;
        }
        
        
    }
//  End Other Tax  //
//  Start Extra Expances  //
    public function searcExtraExpenses(){
        if (isset($_GET['term'])) {
            $term = $_GET['term'];
            $term ="bre";
            $result = $this->site->search_extra_expenses($_GET['term'],$this->Client_id);
            if (count($result) > 0) {
                foreach ($result as $key=>$row)
                $arr_result[] = array(
                    'label'			=> $row['description'],
                    'detail'        => $row['description']
                );
                echo json_encode($arr_result);
            }
            else {
                echo json_encode(array(array(
                    'label'=>"No result found.",
                    'value'=>$term,
                    'detail'=>array('description'=>"")
                )));
            }
        }
    }
//  End Extra Expences  //
    public function search_hotel_by_room_category(){
        $this->Settings = $this->site->get_setting();
        $this->theme = $this->Settings->theme . '/views/';
        $stateId=$this->input->post('state');
        $cityId=$this->input->post('city');
        $checkin=$this->input->post('checkin');
        $checkout=$this->input->post('checkout');
        $room_category = $this->input->post('hotel_room_cat');
        $this->data['hotels'] = $this->Booking_Model->search_hotel($stateId,$cityId,$checkin,$checkout,$this->Client_id,$room_category);
        echo $this->load->view($this->theme.'frontend/search_hotel_view',$this->data);
    }
//  Start User Query  //
    public function get_user_query($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('id,token_id,first_name,last_name,contact,DATE_FORMAT(create_date,"%d-%m-%Y %h:%i %p") as create_date,DATE_FORMAT(update_date,"%d-%m-%Y %h:%i %p") as update_date,status')
            ->from("users_query");
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('id',$arr);
            }
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('coupon'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:G1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Token Id'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('First Name'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('Last Name'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Contact Number'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('Create Date'));
                $this->excel->getActiveSheet()->SetCellValue('F1', lang('Update Date'));
                $this->excel->getActiveSheet()->SetCellValue('G1', lang('Statys'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->token_id);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->first_name);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->last_name);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->contact);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->create_date);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->update_date);
                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->status);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(18);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(10);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Query_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }

                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            $reply_link = anchor(AUTHOR_URL.'query/reply?id=$1&token_id=$2','<i class="fa fa-edit"></i> Reply');
            $view_link = anchor(AUTHOR_URL.'query/view?id=$1&token_id=$2','<i class="fa fa-eye"></i> View');
            $close_link = "<a href='#' class='po' title='<b>Close</b>' data-content=\"<p>Are you sure?</p><a class='btn btn-danger' href='" . AUTHOR_URL.'query/close?id=$1&token_id=$2' . "'>Yes</a> <button class='btn po-close'>No</button>\"  rel='popover'><i class=\"fa fa-window-close\"></i>Close</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li class="reply">' . $reply_link . '</li>
                <li>' . $view_link . '</li>
                <li class="closed">' . $close_link . '</li>
            </ul>
            </div></div>';
            $this->datatables
            ->select('id,token_id,first_name,last_name,contact,DATE_FORMAT(create_date,"%d-%m-%Y %h:%i %p") as create_date,DATE_FORMAT(update_date,"%d-%m-%Y %h:%i %p") as update_date,status')
            ->from("users_query");
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id),encrypt_sha1(token_id)");
            echo $this->datatables->generate();
        }
    }
//  End User Query  //
    public function get_date_time_compare(){
        $hotel_check_in = $this->input->post('hotel_check_in');
        $check_in_time = $this->input->post('check_in_time');
        $check_out_time = $this->input->post('check_out_time');
        if($hotel_check_in>=$check_in_time && $hotel_check_in<=$check_out_time){
            echo '1';
        }else{
            echo '0';
        }

    }

    public function toggleBookingFacility()
    {
        // echo json_encode(false);
        // return;
        $id = $this->input->get('bookingFacilityId');
        echo json_encode($this->Booking_Model->toggle_booking_facility($id));
    }

    public function itemSuggestion()
    {
        $facilities = $this->Facility_Model->searchFacility($this->input->get_post('term'));
        $result = array();
        foreach ($facilities as $facility) {
            $result[] = array(
                'id'=>$facility->id,
                'label'=>$facility->name,
                'row'=>$facility
            );
        }

        echo json_encode($result);
    }

    public function itemSuggestionForAllocation()
    {
        $hotel_id = $this->input->get_post('hotel_id');
        $facilities = $this->Facility_Model->searchFacility($this->input->get_post('term'));
        $result = array();
        foreach ($facilities as $facility) {

            $result[] = array(
                'id'=>$facility->id,
                'label'=>$facility->name,
                'row'=>$facility,
                'central_stock'=>$facility->quantity,
                'hotel_stock'=>$this->Hotel_Model->itemStock($facility->id,$hotel_id)
            );
        }

        echo json_encode($result);
    }

    public function ledger_suggestion()
    {
        $term = $this->input->get('term');
        $limit = $this->input->get('limit');
        $exclude = $this->input->get('exclude');
        //var_dump($term,$limit);die();
        $ledgers = $this->Ledger_model->searchLedger($term,$limit,$exclude);
        echo json_encode($ledgers);
    }

    public function getLedger($id)
    {
        $ledger = $this->Ledger_model->getLedger($id);
        echo json_encode(array('id'=>$ledger->id,'text'=>$ledger->ledger_name . " (Cur Bal: " . $ledger->closing_balance . ")"));
    }
    
     public function get_vouchers($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('txn_date,voucher_no,reference_no,total_amount,voucher_type,narration')
            ->from('acnt_transaction')
            ->where('client_id',$this->Client_id);
            
           
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Voucher List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $this->excel->getActiveSheet()->SetCellValue('B1', 'Voucher no');
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Reference no');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Amount');
                $this->excel->getActiveSheet()->SetCellValue('E1', 'Voucher Type');
                $this->excel->getActiveSheet()->SetCellValue('F1', 'Note');
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->txn_date);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, strip_tags($data_row->voucher_no));
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, strip_tags($data_row->reference_no));
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, strip_tags($data_row->total_amount));
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, strip_tags($data_row->voucher_type));
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, strip_tags($data_row->narration));
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Vouchers_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            
            $view_link = anchor(AUTHOR_URL.'vouchers/view?id=$1', '<i class="fa fa-eye"></i> View');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
            
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';       
            $this->datatables
            ->select('id,txn_date,voucher_no,reference_no,total_amount,voucher_type')
            ->from('acnt_transaction')
            ->where('client_id',$this->Client_id);
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }

    public function get_documents($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('txn_date,voucher_no,reference_no,total_amount,voucher_type,narration')
            ->from('acnt_transaction')
            ->where('client_id',$this->Client_id);
            
           
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Voucher List'));
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                }
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', 'Date');
                $this->excel->getActiveSheet()->SetCellValue('B1', 'Voucher no');
                $this->excel->getActiveSheet()->SetCellValue('C1', 'Reference no');
                $this->excel->getActiveSheet()->SetCellValue('D1', 'Amount');
                $this->excel->getActiveSheet()->SetCellValue('E1', 'Voucher Type');
                $this->excel->getActiveSheet()->SetCellValue('F1', 'Note');
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->txn_date);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, strip_tags($data_row->voucher_no));
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, strip_tags($data_row->reference_no));
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, strip_tags($data_row->total_amount));
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, strip_tags($data_row->voucher_type));
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, strip_tags($data_row->narration));
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(16);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(30);
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Vouchers_' . date('Y_m_d_H_i_s');
                if ($pdf) {
                    error_reporting(E_STRICT);
                    $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                    $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                    require_once(APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php");
                    $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
                    $rendererLibrary = 'MPDF';
                    $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
                    if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
                        die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
                            PHP_EOL . ' as appropriate for your directory structure');
                    }
                    header('Content-Type: application/pdf');
                    header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
                    header('Cache-Control: max-age=0');

                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
                    $objWriter->save('php://output');
                    exit();
                }
                if ($xls) {
                    $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
                    ob_clean();
                    header('Content-Type: application/vnd.ms-excel');
                    header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                    header('Cache-Control: max-age=0');
                    ob_clean();
                    $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                    $objWriter->save('php://output');
                    exit();
                }
            }
            $this->session->set_flashdata('error', lang('nothing_found'));
            redirect($_SERVER["HTTP_REFERER"]);
        }else{
            
            $view_link = anchor('#', '<i class="fa fa-eye"></i> View');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">Action<span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
            
                <li>' . $view_link . '</li>
            </ul>
            </div></div>';       
            $this->datatables
            ->select('id,entry_date,file_name,file_type')
            ->from('document');
            // ->where('client_id',$this->Client_id);
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }

    public function voucher_reference()
    {
        $debit_ledger = $this->input->get('debit_ledger');
        $debit_ledger_group = $this->input->get('debit_ledger_group');
        $credit_ledger = $this->input->get('credit_ledger');
        $voucher_type = $this->input->get('voucher_type');
        $credit_in_cash = $this->Ledger_model->isLedgerInGroup('CASH','',$credit_ledger);
        $debit_in_bank = $this->Ledger_model->isLedgerInGroup('BANK ACCOUNTS',$debit_ledger_group,$debit_ledger);
        $debit_in_sundry_creditors = $this->Ledger_model->isLedgerInGroup('SUNDRY CREDITORS',$debit_ledger_group,$debit_ledger);
        $is_payment_voucher = ($voucher_type == 'payment');
       //var_dump($debit_ledger,$debit_ledger_group,$credit_ledger,$voucher_type,$credit_in_cash,$debit_in_bank,$debit_in_sundry_creditors,$is_payment_voucher);die();

        if($is_payment_voucher && $debit_in_sundry_creditors)
        {
            //get purchase id
            $purchases = $this->Purchase_model->getDueBills($debit_ledger);
            echo json_encode(array('data_type'=>'purchase','result'=>$purchases));

        }
        elseif($credit_in_cash && $debit_in_bank)
        {
            //get booking_id
            $bookings = $this->Booking_Model->getCashBookings();
            echo json_encode(array('data_type'=>'bookings','result'=>$bookings));
        }
        else
        {
            echo json_encode(array('data_type'=>''));
        }
    }

    public function startSync()
    {
        try {
            $this->db->update('users',array('sync_status'=>0));
            $file_name = "uploadlogfile_".date('Ymdhi').".txt";
            $logfile = fopen("assets/sync_user_log/" . $file_name, "w") or die("Unable to open file!"); 
            $text = "start time - ".date('Y-m-d H:i:s')."\n";
            fwrite($logfile,$text);  
            fclose($logfile); 
            echo json_encode(array('result'=>true,'file_name'=>$file_name,'log'=>$text));
        } catch (Exception $e) {
            echo json_encode(array('result'=>false,'log'=>'Something went wrong! Process aborted!!!'));
        }
    }

    public function syncUser()
    {
        $rows = $this->input->post('data');
        $file_name = $this->input->post('file_name');
        $last = $this->input->post('last');
        $response = array();
        $logfile = fopen("assets/sync_user_log/" . $file_name, "a") or die("Unable to open file!"); 
        foreach ($rows as $line) {
              
          $line_array = explode(',', $line);
          $first_name = $line_array[0];
          $pf_no = $line_array[1];
          $share_account_no = $line_array[2];
          $is_shareholder = $line_array[3]=="YES"?1:0;
          $is_management=$line_array[4]=="YES"?1:0;
          $this->db->where('pf_no',$pf_no)
          ->or_where('share_account_no',$share_account_no);
          $user = $this->db->get('users')->row();
          if($user)
          {
            $update_data = array(
                'share_account_no' => $share_account_no,
                'first_name' => trim($first_name),
                'pf_no' => $pf_no,
                'is_management' => $is_management,
                'is_shareholder' => $is_shareholder,
                'sync_status' => 1
            );
            $this->db->update('users',$update_data,array('id'=>$user->id));
            $text = "{$first_name} with pf no : \"{$pf_no}\" and share account no : \"{$share_account_no}\" updated.\n";
            fwrite($logfile, $text);
            $response[] = array('log'=>$text,'type'=>'update');
          }else
          {

              $data = array(
                'share_account_no'=>$share_account_no,
                'first_name'=>trim($first_name),
                'pf_no'=>$pf_no,
                'is_shareholder'=>$is_shareholder,
                'is_management'=>$is_management,
                'group_id'=>2,
                'active'=>1,
                'client_id'=>1,
                'created_on'=>time(),
                'sync_status'=>1
              );
              //var_dump($data);die();
              $this->db->insert('users',$data);
              $text = "{$first_name} with pf no : \"{$pf_no}\" and share account no : \"{$share_account_no}\" created.\n";
              fwrite($logfile, $text);
              $response[] = array('log'=>$text,'type'=>'create');
          }
        }
        if($last)
        {
            $this->db->update('users',array('is_shareholder'=>0,'is_management'=>0,'is_employee'=>0),array('sync_status'=>0));
            $this->db->update('users',array('sync_status'=>0));
            $text = "end time - ".date('Y-m-d H:i:s');
            fwrite($logfile,$text);
            $response[] = array('log'=>$text,'type'=>'end');
        }
        fclose($logfile);
        echo json_encode($response);
        // var_dump($this->input->post('data'));
    }

    public function endSync()
    {
        $file_name = $this->input->get('file_name');
        try {
            $this->db->update('users',array('is_shareholder'=>0,'is_management'=>0,'is_employee'=>0),array('sync_status'=>0));
            $this->db->update('users',array('sync_status'=>0));
            $logfile = fopen("assets/sync_user_log/" . $file_name, "a") or die("Unable to open file!"); 
            $text = "end time - ".date('Y-m-d H:i:s');
            fwrite($logfile,$text);
            fclose($logfile);
            echo json_encode(array('result'=>true,'log'=>$text));
        } catch (Exception $e) {
            echo json_encode(array('result'=>false,'log'=>'Closing failed'));
        }
    }
}
?>
