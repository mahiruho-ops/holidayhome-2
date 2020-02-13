<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ajax extends MY_Controller
{
	function __construct()
	{
		parent:: __construct();
        if (!$this->loggedIn) {
            $this->session->set_userdata('requested_page', $this->uri->uri_string());
            $this->sma->md('login');
        }
		$this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->load->library('datatables');
        $this->load->model('Site');

	}
//  Start Facility  //
    public function get_facility($pdf = NULL, $xls = NULL){
        if ($pdf || $xls) {
            $this->db->select('id,name,price')
            ->from('facility')
            ->where('client_id',$this->Client_id);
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
                $this->excel->getActiveSheet()->getStyle("A1:B1")->getFont()->setBold( true );
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Facility Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Price'));
                $row = 2;
                    foreach ($data as $data_row) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->name);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->price);
                        $row++;
                    }
                if ($pdf) {
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(70);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(70);
                }else{
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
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
            $edit_link = anchor(AUTHOR_URL.'facility/update-facility/$1','<i class="fa fa-edit"></i> Edit Facility');
            $delete_link = anchor(AUTHOR_URL.'facility/delete-facility/$1', '<i class="fa fa-file-text-o"></i> Delete Facility');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select('id,name,price')
            ->from('facility')
            ->where('client_id',$this->Client_id);
            $this->datatables->add_column("Actions", $action, "encrypt_sha1(id)");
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
            $this->db->select('id,name,price')
            ->from('category')
            ->where('client_id',$this->Client_id);
            $data = $this->db->get()->result();
            if(!empty($data)){
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('Category List'));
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
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('Category Name'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('Price'));
                $row = 2;
                    foreach ($data as $data_row) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->name);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->price);
                        $row++;
                    }
                if ($pdf) {
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(70);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(70);
                }else{
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                }
                
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                $filename = 'Category_List_' . date('Y_m_d_H_i_s');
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
            $edit_link = anchor(AUTHOR_URL.'category/update-category/$1','<i class="fa fa-edit"></i> Edit Category');
            $delete_link = anchor(AUTHOR_URL.'category/delete-category/$1', '<i class="fa fa-file-text-o"></i> Delete Category');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select('id,name,price')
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
            // ->join('')
            ->where('client_id',$this->Client_id)
            ->order_by('id');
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
            $edit_link = anchor(AUTHOR_URL.'hotel/update-hotel/$1','<i class="fa fa-edit"></i> Edit Hotel');
            $delete_link = anchor(AUTHOR_URL.'hotel/delete-hotel/$1', '<i class="fa fa-file-text-o"></i> Delete Hotel');
            $room_link = anchor(AUTHOR_URL.'hotel/add-room/$1', '<i class="fa fa-file-text-o"></i> Add Room');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
                <li class="hotel_room">' . $room_link . '</li>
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
    public function get_price_by_room_type(){
        $room_type = $this->input->post('val');
        $data = $this->Hotel_Model->get_price_by_room_type($room_type);
        echo $data->price;
    }
    public function get_hotel_room($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db->select('room.id as id,hotel_name,room_no,floor_no,bed_capacity,bed_name,GROUP_CONCAT(name," = ",mcs_room_type.price SEPARATOR " | ") as room_price,room.status as status ')
            ->from('room')
            ->join('hotel_master','room.hotel_id=hotel_master.id','left')
            ->join('bed','room.bed_type=bed.id','left')
            ->join('room_type','room.hotel_id=room_type.hotel_id AND room.id=room_type.room_id','left')
            ->join('category','room_type.room_type=category.id','left')
            ->where('room.client_id',$this->Client_id)
            ->group_by('room.id','asc');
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
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('Bed Capacity'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('Bed Type'));
                $this->excel->getActiveSheet()->SetCellValue('F1', lang('Room Type & Price'));
                $this->excel->getActiveSheet()->SetCellValue('G1', lang('status'));
                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->hotel_name);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->room_no);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->floor_no);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->bed_capacity);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->bed_name);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->room_price);
                    $this->excel->getActiveSheet()->SetCellValue('G' . $row, $data_row->status);
                    $row++;
                }
                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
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
            $edit_link = anchor(AUTHOR_URL.'hotel/update-room/$1', '<i class="fa fa-edit"></i> Edit Room');
            // $delete_link = anchor(AUTHOR_URL.'hotel/delete-bed/$1', '<i class="fa fa-file-text-o"></i> Delete Bed');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
            $this->datatables->select('room.id as id,hotel_name,room_no,floor_no,bed_capacity,bed_name,GROUP_CONCAT(name," = ",mcs_room_type.price SEPARATOR " | ") as room_price,room.status as status ')
            ->from('room')
            ->join('hotel_master','room.hotel_id=hotel_master.id','left')
            ->join('bed','room.bed_type=bed.id','left')
            ->join('room_type','room.hotel_id=room_type.hotel_id AND room.id=room_type.room_id','left')
            ->join('category','room_type.room_type=category.id','left')
            ->where('room.client_id',$this->Client_id)
            ->group_by('room.id','asc');
            $this->datatables->add_column("Actions",$action,'encrypt_sha1(id)');
            echo $this->datatables->generate();
        }
    }
// End Hotel

//  State Clent Offer Condition  //
    public function get_offer_condition($pdf=null,$xls=null){
        if($pdf || $xls)
        {
            $this->db
            ->select('client_offer_condition.id as id,client_offer_condition.name as offer_name,discount_from,discount_to,rate_in_amount,rate_in_percentage,GROUP_CONCAT(mcs_category.name SEPARATOR " | ") as room_type')
            ->from("client_offer_condition")
            ->join('client_offer_condition_room_type','client_offer_condition.id=client_offer_condition_room_type.offer_id','left')
            ->join('category','client_offer_condition_room_type.room_type=category.id','left')
            ->where('client_offer_condition.client_id',$this->Client_id)
            ->group_by('client_offer_condition.id','asc');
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
            $edit_link = anchor(AUTHOR_URL.'offer-condition/update-condition/$1','<i class="fa fa-edit"></i> Edit Offer');
            $delete_link = anchor(AUTHOR_URL.'offer-condition/delete-condition/$1', '<i class="fa fa-file-text-o"></i> Delete Offer');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
            $this->datatables
            ->select('client_offer_condition.id as id,client_offer_condition.name as offer_name,discount_from,discount_to,rate_in_amount,rate_in_percentage,GROUP_CONCAT(mcs_category.name SEPARATOR " | ") as room_type')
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

// State and City - Common //

    public function get_states(){
        $states = $this->Site->getStates();
        echo json_encode($states);
    }

    public function get_cities($stateId){
        $cities = $this->site->getCities($stateId);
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
        // $state = '36';
        // $city ='641';
        // $CheckIn ="2020-02-19" ;
        // $CheckOut = "2020-02-29";
        $data = $this->Booking_Model->search_hotel($state,$city,$CheckIn,$CheckOut);
        foreach ($data as $key => $value) {
            $result[$key] = $this->Offer_Condition_Model->getRoomsPriceWithOffer($value->id,$value->cat_id);
            $result[$key]->hotel_name = $value->hotel_name;
            $result[$key]->hotel_images = $this->Booking_Model->hotel_images($value->id);
            $result[$key]->amenities = $this->Booking_Model->get_hotel_amenities($value->id);
        }
        foreach ($result as $result_key => $result_value) {
            // echo'<div class="col-sm-12">
            //         <div class="panel panel-default">
            //             <div class="panel-heading">
            //                 <p>'.$result_value->hotel_name.'</p>
            //             </div>
            //             <div class="panel-body">
            //                 <div class="row">
            //                     <div class="col-sm-3">
            //                         <img width="100%" src="'.base_url().'assets/uploads/hotel_image/'.$result_value->hotel_images[0]->image.'">
            //                     </div>
            //                     <div class="col-sm-7">
            //                     </div>
            //                     <div class="col-sm-2">
            //                         <a class="btn btn-success" href="'.AUTHOR_URL.("booked/hotel_id/cat_id").'">Booked</a>
            //                     </div>
            //                 </div>
            //             </div>
            //         </div>
            //     </div>';
            echo'<div class="hotel_item">
                    <div class="row">
                        <div class="col-sm-3">
                            <img width="100%" src="'.base_url().'assets/uploads/hotel_image/'.$result_value->hotel_images[0]->image.'">
                        </div>
                        <div class="col-sm-7">
                            <div class="hotel_details">
                                <h3 class="hotel_name">'.$result_value->hotel_name.'</h3>
                                <p class="hotel_desc"><b>Hotel Description : </b> Please fill in the information below. The field labels marked with are required input fields.</p>
                                <ul class="facilities">
                                    <li>Swiming</li>
                                    <li>Car Parking</li>
                                    <li>Table Tanis</li>
                                </ul>
                                <h3 class="hotel_price"><b>₹ 1200 &nbsp;</b> <strike>₹ 12000</strike></h3>
                            </div>
                        </div>
                        <div class="col-sm-2 text-center">
                            <button class="btn btn-primary">Booked</button>
                        </div>
                    </div>
                </div>';
        }


// [{"id":"2","hotel_id":"39","cat_id":"19","price":"100","create_date":"0000-00-00 00:00:00","created_by":"1","update_date":"0000-00-00 00:00:00","updated_by":"1","client_id":"1","new_price":100,"hotel_name":"Night Vila","hotel_images":[{"id":"103","hotel_id":"39","image":"9903520200206140434.jpeg","create_date":"2020-02-06 14:04:34"},{"id":"104","hotel_id":"39","image":"7630920200206140434.jpeg","create_date":"2020-02-06 14:04:34"}]},{"id":"5","name":"Basant Utsav Offer","discount_from":"2020-02-01 00:00:00","discount_to":"2020-03-31 23:55:00","description":"","add_discount":"discount","rate_in_amount":"0.00","rate_in_percentage":"7.00","client_id":"1","status":"Active","create_date":"0000-00-00 00:00:00","create_by":"1","update_date":"0000-00-00 00:00:00","update_by":"1","offer_create_date":"2020-02-11 17:22:38","offer_create_by":"1","offer_update_date":"2020-02-11 17:22:38","offer_updated_by":"1","hotel_id":"41","cat_id":"19","price":"900","created_by":"1","updated_by":"1","new_price":837,"hotel_name":"Hotel 1","hotel_images":[{"id":"105","hotel_id":"41","image":"6321720200207132045.jpeg","create_date":"2020-02-07 13:20:46"}]}]
        //print_r($result);
        // echo json_encode($result);
        // echo "State".$state." City".$city." CheckIn".$CheckIn." CheckOut".$CheckOut;
    }

// End Hotel Booking //


// start Coupon Master //

    public function get_coupon(){
        $edit_link = anchor(AUTHOR_URL.'coupon/edit/$1','<i class="fa fa-edit"></i> Edit');
        $delete_link = anchor(AUTHOR_URL.'offer-condition/delete-condition/$1', '<i class="fa fa-file-text-o"></i> Delete');
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('actions') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $edit_link . '</li>
            <li>' . $delete_link . '</li>
        </ul>
        </div></div>';
        $this->datatables
        ->select('couponId,couponCode,DATE_FORMAT(effectiveDate,"%d-%m-%Y %H:%i:%s") as effectiveDate,DATE_FORMAT(expiryDate,"%d-%m-%Y %H:%i:%s") as expiryDate,if(discountType="percentage","Percentage","Flat Amount"),discountValue,minimumBillingAmount,allowedPerUser')
        ->from("coupon")
        // ->join('client_offer_condition_room_type','client_offer_condition.id=client_offer_condition_room_type.offer_id','left')
        // ->join('category','client_offer_condition_room_type.room_type=category.id','left')
        ->where('client_id',$this->Client_id);
        // ->group_by('client_offer_condition.id','asc');
        $this->datatables->add_column("Actions", $action, "encrypt_sha1(couponId)");
        echo $this->datatables->generate();
    }

// end Coupon Master //DATE_FORMAT(effectiveDate,"%d-%m-%Y %H:%i:%s")

    
}
?>
