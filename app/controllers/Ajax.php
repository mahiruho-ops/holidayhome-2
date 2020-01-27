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
	}
//  Start Facility  //
    public function get_facility($pdf = NULL, $xls = NULL){
        if ($pdf || $xls) {
            $this->db->select('id,name,price')
            ->from('facility');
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
            $edit_link = anchor('facility/update-facility/$1','<i class="fa fa-edit"></i> Edit Facility');
            $delete_link = anchor('facility/delete-facility/$1', '<i class="fa fa-file-text-o"></i> Delete Facility');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select('id,name,price')
            ->from('facility');
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }
//  End Facility  //

//  Start Category  //
    public function get_category($pdf = NULL, $xls = NULL){
        if ($pdf || $xls) {
            $this->db->select('id,name,price')
            ->from('category');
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
            $edit_link = anchor('category/update-category/$1','<i class="fa fa-edit"></i> Edit Category');
            $delete_link = anchor('category/delete-category/$1', '<i class="fa fa-file-text-o"></i> Delete Category');
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $edit_link . '</li>
                <li>' . $delete_link . '</li>
            </ul>
            </div></div>';
           $this->datatables->select('id,name,price')
            ->from('category');
            $this->datatables->add_column("Actions", $action, "id");
            echo $this->datatables->generate();
        }
    }
    public function get_facility_price_by_id(){
        $id = $this->input->post('val');
        $data = $this->Facility_Model->select_facility_by_id($id);
        echo $data->price;
    }
//  End Category  //
}
?>