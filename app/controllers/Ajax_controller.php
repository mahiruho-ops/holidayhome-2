<?php
defined('BASEPATH') OR exit('No direct script access allowed');
class Ajax_controller extends MY_Controller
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
	}
	// public function get_branch()
	// {
	// 	$bank=$this->input->post('bank');
	// 	$branch=$this->Bank_Model->get_branch($bank);
	// 	echo '<option value="">Select Branch</option>';
	// 	foreach ($branch as $key => $value) 
	// 	{
	// 		echo '<option value="'.$value->bb_id.'">'.$value->branch_name.'</option>';
	// 	}
	// }
	// public function get_bank_list_detail($pdf=null,$xls=null)
	// {
 //        if($pdf || $xls)
 //        {
 //            $this->db->select("bkd_id,bank.bank_name as bank_name,bank_branch.branch_name as branch_name,account_no,account_holder_name,address,contact")
 //            ->from('bank_detail')
 //            ->join('bank','bank_detail.bank_name=bank.bk_id')
 //            ->join('bank_branch','bank_branch.bb_id=bank_detail.branch_name');
 //            if($this->input->get('sel_val')!='')
 //            {
 //                $arr=explode(',',$this->input->get('sel_val'));
 //                $this->db->where_in('bkd_id',$arr);
 //            }
 //            $query = $this->db->get();
 //            $this->load->library('excel');
 //            $this->excel->setActiveSheetIndex(0);
 //            $this->excel->getActiveSheet()->setTitle(lang('tasks'));
 //            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
 //            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
 //            $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
 //            $this->excel->getActiveSheet()->mergeCells('A1:F1');
 //            $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
 //            $this->excel->getActiveSheet()->SetCellValue('A2', 'Bank Name');
 //            $this->excel->getActiveSheet()->SetCellValue('B2', 'Branch Name');
 //            $this->excel->getActiveSheet()->SetCellValue('C2', 'Account No');
 //            $this->excel->getActiveSheet()->SetCellValue('D2', 'Account Holder Name');
 //            $this->excel->getActiveSheet()->SetCellValue('E2', 'Address');
 //            $this->excel->getActiveSheet()->SetCellValue('F2', 'Contact No');
 //            $row = 3;
 //            foreach ($query->result() as $result) 
 //            {
 //                $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->bank_name);
 //                $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->branch_name);
 //                $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->account_no);
 //                $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->account_holder_name);
 //                $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->address);
 //                $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->contact);
 //                $row++;
 //            }
 //            $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
 //            $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
 //            $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
 //            $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
 //            $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
 //            $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
 //            $filename = 'Bank_details_' . date('Y_m_d_H_i_s');
 //            if ($pdf) {
 //                $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
 //                $this->excel->getDefaultStyle()->applyFromArray($styleArray);
 //                $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
 //                require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
 //                $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
 //                $rendererLibrary = 'MPDF';
 //                $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
 //                if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
 //                    die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
 //                        PHP_EOL . ' as appropriate for your directory structure');
 //                }
 //                header('Content-Type: application/pdf');
 //                header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
 //                header('Cache-Control: max-age=0');
 //                $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
 //                $objWriter->save('php://output');
 //                exit();
 //            }
 //            if ($xls) {
 //                $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
 //                ob_clean();
 //                header('Content-Type: application/vnd.ms-excel');
 //                header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
 //                header('Cache-Control: max-age=0');
 //                ob_clean();
 //                $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
 //                $objWriter->save('php://output');
 //                exit();
 //            }
 //        }
 //        else
 //        {
 //    		$this->load->library('datatables');
 //            $edit_link = anchor('edit-bank/$1', '<i class="fa fa-file-text-o"></i> Edit');
 //            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
 //            . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-bank/$1') . "'>"
 //            . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete</a>";
 //            $action = '<div class="text-center"><div class="btn-group text-left">'
 //            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
 //            . lang('actions') . ' <span class="caret"></span></button>
 //            <ul class="dropdown-menu pull-right" role="menu">
 //                <li>' . $edit_link . '</li>
 //                <li class="accept">' . $delete_link . '</li>
 //            </ul>
 //            </div></div>';
 //            $this->datatables->select("bkd_id,bank.bank_name,bank_branch.branch_name,account_no,account_holder_name,address,contact")
 //            ->from('bank_detail')
 //            ->join('bank','bank_detail.bank_name=bank.bk_id')
 //            ->join('bank_branch','bank_branch.bb_id=bank_detail.branch_name');
 //            $this->datatables->add_column("Actions", $action, "bkd_id");
 //            echo $this->datatables->generate();
 //        }
	// }
    // public function get_scheme_list_detail($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("scheme_id,scheme_auto_gen_id,scheme_master.scheme_name,scheme_number,utilization_approach,sum(allotment_amount-use_amount) as available_amount")
    //         ->from('scheme_master')
    //         ->join('allotment_scheme','allotment_scheme.scheme_name=scheme_master.scheme_id','left');
    //         if($this->input->get('sel_val')!='')
    //         {
    //             $arr=explode(',',$this->input->get('sel_val'));
    //             $this->db->where_in('scheme_id',$arr);
    //         }
    //         $this->db->group_by('scheme_id');
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:E1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Scheme Id');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Scheme Name');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'Scheme No');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'Utilization Approach');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Available Amount');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->scheme_auto_gen_id);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->scheme_name);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->scheme_number);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->utilization_approach);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->available_amount);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(40);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(40);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(35);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(35);
    //         $filename = 'Scheme_details_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $edit_link = anchor('edit-scheme/$1', '<i class="fa fa-file-text-o"></i> Edit');
    //         $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
    //         . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-scheme/$1') . "'>"
    //         . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete</a>";
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li>' . $edit_link . '</li>
    //             <li class="accept">' . $delete_link . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select("scheme_id,scheme_auto_gen_id,scheme_master.scheme_name,scheme_number,utilization_approach,bank.bank_name as bank_name,account_no,sum(allotment_amount-use_amount)")
    //         ->from('scheme_master')
    //         ->join('allotment_scheme','allotment_scheme.scheme_name=scheme_master.scheme_id','left')
    //         ->join('bank','scheme_master.bank_id=bank.bk_id','left')
    //         ->join('bank_detail','scheme_master.bank_account_id=bank_detail.bkd_id and scheme_master.bank_id=bank_detail.bank_name','left')
    //         ->group_by('scheme_id');
    //         $this->datatables->add_column("Actions", $action, "scheme_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_account_no()
    // {
    //     $bank=$this->input->post('bank');
    //     $branch=$this->input->post('branch');
    //     $acc_no=$this->Bank_Model->get_account_no($bank,$branch);
    //     echo '<option value="" selected>Select Account No</option>';
    //     foreach ($acc_no as $key => $value) 
    //     {
    //         echo '<option value="'.$value->bkd_id.'">'.$value->account_no.'</option>';
    //     }
    // }
    // public function get_account_no_dtl()
    // {
    //     $bank=$this->input->post('bank');
    //     $branch=$this->input->post('branch');
    //     $acc=$this->input->post('account');
    //     $acc_no=$this->Bank_Model->get_account_no($bank,$branch);
    //     echo '<option value="">Select Branch</option>';
    //     foreach ($acc_no as $key => $value) 
    //     {
    //         echo '<option value="'.$value->bkd_id.'" '.($value->bkd_id==$acc?'selected':'').'>'.$value->account_no.'</option>';
    //     }
    // }
    // public function get_branch_info()
    // {
    //     $bank=$this->input->post('bank');
    //     $branch_id=$this->input->post('branch');
    //     $branch=$this->Bank_Model->get_branch($bank);
    //     echo '<option value="">Select Branch</option>';
    //     foreach ($branch as $key => $value) 
    //     {
    //         echo '<option value="'.$value->bb_id.'" '.($value->bb_id==$branch_id?'selected':'').'>'.$value->branch_name.'</option>';
    //     }
    // }
    //    Supplier    //
    // public function get_all_party($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("party_id,party_auto_id,party_name,contact_person_name,contact_no,email_id,address,pan_no,gstin,tl_no")
    //         ->from('party');
    //         if($this->input->get('sel_val')!='')
    //         {
    //             $arr=explode(',',$this->input->get('sel_val'));
    //             $this->db->where_in('party_id',$arr);
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:H1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Party Id');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Party Name');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'Contact Person Name');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'Contact No');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Email Id');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'PAN No');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'GSTIN No');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Trade License No');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $pan=$result->pan_no==''?'N.A.':$result->pan_no;
    //             $gst=$result->gstin==''?'N.A.':$result->gstin;
    //             $tl=$result->tl_no==''?'N.A.':$result->tl_no;
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->party_auto_id);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->party_name);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->contact_person_name);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->contact_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->email_id);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $pan);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $gst);
    //              $this->excel->getActiveSheet()->SetCellValue('H' . $row, $tl);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $filename = 'Vendor_details_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $edit_link = anchor('edit-party/$1', '<i class="fa fa-file-text-o"></i> Edit');
    //         $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
    //         . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-party/$1') . "'>"
    //         . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete</a>";
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li>' . $edit_link . '</li>
    //             <li class="accept">' . $delete_link . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select("party_id,party_auto_id,party_name,contact_person_name,contact_no,email_id,address,IF(pan_no='','N.A.',pan_no),IF(gstin='','N.A.',gstin),IF(tl_no='','N.A.',tl_no)")
    //         ->from('party');
    //         $this->datatables->add_column("Actions", $action, "party_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_supplier_id()
    // {
    //     $id = $this->input->post('supplier_id');
    //     $data = $this->Party_model->get_party_info($id);
    //     echo json_encode($data);
    // }
    //    Supplier    //
    //   Deduction  //
    // public function get_all_deduction($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("deduction_id,deduction_name,deduction_percent,deduction_amount")
    //         ->from('deduction');
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:C1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Deduction Name');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Deduction Percentage');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'Deduction Amount');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->deduction_name);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->deduction_percent);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->deduction_amount);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $filename = 'Deduction_details_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $edit_link = anchor('edit-deduction/$1', '<i class="fa fa-file-text-o"></i> Edit');
    //         $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
    //         . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-deduction/$1') . "'>"
    //         . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-arrow-circle-o-down\"></i>Delete</a>";
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li>' . $edit_link . '</li>
    //             <li class="accept">' . $delete_link . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select("deduction_id,deduction_name,deduction_percent,deduction_amount")
    //         ->from('deduction');
    //         $this->datatables->add_column("Actions", $action, "deduction_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function deduction_detail_id()
    // {
    //     $id = $this->input->post('deduction_val');
    //     $data = $this->Deduction_model->get_deduction_info($id);
    //     echo json_encode($data);
    // }
    // //   Deduction  //
    // //    Bill    //
    // public function get_bill_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("raise_bill.create_date as create_date,ward_number,g_o_no,m_b_no,tender_number,work_order_amount,extra_amount,bill_amount,raise_bill.pay_amount as pay_amount,work_completion_date")
    //         ->from('raise_bill')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('work_order.add_pwd_bill',"No")
    //         ->where('raise_bill.bill_status','Submitted');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //         	$this->db->where('work_order.dynamic_bill','NO');
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:I1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Date of entry');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Ward No.');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'G.O.No');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'M.B.No. & Page');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Tender No. & Opening date');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Work Order Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Bill Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Pay Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Cmpl. Date');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->create_date);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->ward_number);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->g_o_no);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->m_b_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->tender_number);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->work_order_amount + $result->work_order_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->bill_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->pay_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->work_completion_date);
    //             // $bill_amount+=$result->bill_amount;
    //             // $approved_amount+=$result->approved_amount;
    //             $row++;
    //         }
    //         // $this->excel->getActiveSheet()->SetCellValue('E' . $row, $bill_amount);
    //         // $this->excel->getActiveSheet()->SetCellValue('H' . $row, $approved_amount);
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $filename = 'Bill_details_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $verify_link = anchor('verify-bill/$1', '<i class="fa fa-file-text-o"></i> Verify Bill');
    //         $view_link = anchor('view-bill/$1', '<i class="fa fa-file-text-o"></i> View Bill');
    //         $first_approved_link = anchor('approved/$1', '<i class="fa fa-file-text-o"></i> 1st level Approved');
    //         $edit_link = anchor('edit-bill/$1', '<i class="fa fa-file-text-o"></i> Edit Bill');
    //         // $status_link = anchor('bill-status/$1', '<i class="fa fa-arrow-circle-o-right"></i> Change Status', 'data-toggle="modal" data-target="#myModal"');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li class="bill_verify">' . $verify_link . '</li>
    //             <li class="bill_approved">' . $first_approved_link . '</li>
    //             <li class="bill_view">' . $view_link . '</li>
    //             <li class="bill_edit">' . $edit_link . '</li>
    //         </ul>
    //         </div></div>';
    //         if($this->session->userdata('user_id')==1)
    //         {
    //             $this->datatables->select('rb_id,bill_number,supplier_code,party_name,supplier_bill_no,raise_bill.work_order_no,bill_amount,bill_status,pay_status as payment_status,raise_bill.pay_amount as pay_amount')
    //             ->from('raise_bill')
    //             ->join('party','raise_bill.supplier_name=party.party_id')
    //             ->join('work_order','raise_bill.work_order_id = work_order.wo_id')
    //             ->where('raise_bill.bill_status!=','Approved')
    //             ->where('work_order.add_pwd_bill',"No")
    //             ->group_by('raise_bill.rb_id')
    //             ->order_by('raise_bill.rb_id','desc');
    //         }
    //         else
    //         {
    //             $this->datatables->select('rb_id,bill_number,supplier_code,party_name,supplier_bill_no,raise_bill.work_order_no,bill_amount,bill_status,pay_status as payment_status,raise_bill.pay_amount as pay_amount')
    //             ->from('raise_bill')
    //             ->join('party','raise_bill.supplier_name=party.party_id')
    //             ->join('work_order','raise_bill.work_order_id = work_order.wo_id')
    //             ->where('raise_bill.bill_status!=','Approved')
    //             ->where('work_order.dynamic_bill',"No")
    //             ->where('work_order.add_pwd_bill',"No")
    //             ->group_by('raise_bill.rb_id')
    //             ->order_by('raise_bill.rb_id','desc');
    //         }
            
    //         $this->datatables->add_column("Actions", $action, "rb_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_PWD_bill_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("raise_bill.create_date as create_date,ward_number,g_o_no,m_b_no,tender_number,work_order_amount,extra_amount,bill_amount,raise_bill.pay_amount as pay_amount,work_completion_date")
    //         ->from('raise_bill')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('work_order.add_pwd_bill',"Yes")
    //         ->where('raise_bill.bill_status','Submitted');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //             $this->db->where('work_order.dynamic_bill','NO');
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:I1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Date of entry');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Ward No.');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'G.O.No');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'M.B.No. & Page');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Tender No. & Opening date');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Work Order Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Bill Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Pay Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Cmpl. Date');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->create_date);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->ward_number);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->g_o_no);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->m_b_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->tender_number);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->work_order_amount + $result->work_order_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->bill_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->pay_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->work_completion_date);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $filename = 'PWD_Bill_list_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $verify_link = anchor('verify-bill/$1', '<i class="fa fa-file-text-o"></i> Verify Bill');
    //         $view_link = anchor('view-bill/$1', '<i class="fa fa-file-text-o"></i> View Bill');
    //         // $edit_link = anchor('view-bill/$1', '<i class="fa fa-file-text-o"></i> Edit Bill');
    //         $status_link = anchor('bill-status/$1', '<i class="fa fa-arrow-circle-o-right"></i> Change Status', 'data-toggle="modal" data-target="#myModal"');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li class="bill_verify">' . $verify_link . '</li>
    //             <li class="bill_view">' . $view_link . '</li>
    //             <li class="bill_edit">' . $edit_link . '</li>
    //             <li class="bill_status">' . $status_link . '</li>
    //         </ul>
    //         </div></div>';
    //         if($this->session->userdata('user_id')==1)
    //         {
    //             $this->datatables->select('rb_id,bill_number,supplier_code,party_name,supplier_bill_no,raise_bill.work_order_no,bill_amount,bill_status,pay_status as payment_status,raise_bill.pay_amount as pay_amount')
    //             ->from('raise_bill')
    //             ->join('party','raise_bill.supplier_name=party.party_id')
    //             ->join('work_order','raise_bill.work_order_id = work_order.wo_id')
    //             ->where('raise_bill.bill_status','Submitted')
    //             ->where('work_order.add_pwd_bill',"Yes")
    //             ->group_by('raise_bill.rb_id')
    //             ->order_by('raise_bill.rb_id','desc');
    //         }
    //         else
    //         {
    //             $this->datatables->select('rb_id,bill_number,supplier_code,party_name,supplier_bill_no,raise_bill.work_order_no,bill_amount,bill_status,pay_status as payment_status,raise_bill.pay_amount as pay_amount')
    //             ->from('raise_bill')
    //             ->join('party','raise_bill.supplier_name=party.party_id')
    //             ->join('work_order','raise_bill.work_order_id = work_order.wo_id')
    //             ->where('raise_bill.bill_status!=','Approved')
    //             ->where('work_order.dynamic_bill',"No")
    //             ->where('work_order.add_pwd_bill',"Yes")
    //             ->group_by('raise_bill.rb_id')
    //             ->order_by('raise_bill.rb_id','desc');
    //         }
            
    //         $this->datatables->add_column("Actions", $action, "rb_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_verify_bill_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("raise_bill.create_date as create_date,ward_number,g_o_no,m_b_no,tender_number,work_order_amount,extra_amount,bill_amount,raise_bill.pay_amount as pay_amount,work_completion_date")
    //         ->from('raise_bill')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('work_order.add_pwd_bill',"No")
    //         ->where('raise_bill.bill_status','Approved');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //             $this->db->where('work_order.dynamic_bill','NO');
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:I1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Date of entry');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Ward No.');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'G.O.No');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'M.B.No. & Page');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Tender No. & Opening date');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Work Order Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Bill Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Pay Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Cmpl. Date');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->create_date);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->ward_number);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->g_o_no);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->m_b_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->tender_number);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->work_order_amount + $result->work_order_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->bill_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->pay_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->work_completion_date);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $filename = 'Approved_bill_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $cheque_issue_link = anchor('cheque-issue-list/$1', '<i class="fa fa-arrow-circle-o-right"></i> Cheque Issue', 'data-toggle="modal" data-target="#myModal"');
    //         $view_link = anchor('view-bill/$1', '<i class="fa fa-file-text-o"></i> View Bill');
    //         $future_pay_link = anchor('re-pay/$1', '<i class="fa fa-file-text-o"></i> Re Pay');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li class="cheque_issue">' . $cheque_issue_link . '</li>
    //             <li>' . $view_link . '</li>
    //             <li class="re_pay">' . $future_pay_link . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select('rb_id,supplier_bill_no,bill_number,party_name,gross_amount,raise_bill.bill_status,raise_bill.pay_amount,pay_status')
    //         ->from('raise_bill')
    //         ->join('party','raise_bill.supplier_name=party.party_id')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('raise_bill.bill_status','Approved');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //         	$this->datatables->where('work_order.dynamic_bill',"NO");
    //         }
    //         $this->datatables->where('work_order.add_pwd_bill','No');
    //         $this->datatables->add_column("Actions", $action, "rb_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_pwd_verify_bill_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select("raise_bill.create_date as create_date,ward_number,g_o_no,m_b_no,tender_number,work_order_amount,extra_amount,bill_amount,raise_bill.pay_amount as pay_amount,work_completion_date")
    //         ->from('raise_bill')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('work_order.add_pwd_bill',"Yes")
    //         ->where('raise_bill.bill_status','Approved');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //             $this->db->where('work_order.dynamic_bill','NO');
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:I1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Date of entry');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Ward No.');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'G.O.No');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'M.B.No. & Page');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Tender No. & Opening date');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Work Order Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Bill Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Pay Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Cmpl. Date');
    //         $row = 3;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->create_date);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->ward_number);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->g_o_no);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->m_b_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->tender_number);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->work_order_amount + $result->work_order_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->bill_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->pay_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->work_completion_date);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $filename = 'Approved_bill_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $cheque_issue_link = anchor('cheque-issue-list/$1', '<i class="fa fa-arrow-circle-o-right"></i> Cheque Issue', 'data-toggle="modal" data-target="#myModal"');
    //         $view_link = anchor('view-bill/$1', '<i class="fa fa-file-text-o"></i> View Bill');
    //         $future_pay_link = anchor('re-pay/$1', '<i class="fa fa-file-text-o"></i> Re Pay');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li class="cheque_issue">' . $cheque_issue_link . '</li>
    //             <li>' . $view_link . '</li>
    //             <li class="re_pay">' . $future_pay_link . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select('rb_id,supplier_bill_no,bill_number,party_name,gross_amount,raise_bill.bill_status,raise_bill.pay_amount,pay_status')
    //         ->from('raise_bill')
    //         ->join('party','raise_bill.supplier_name=party.party_id')
    //         ->join('work_order','raise_bill.work_order_no=work_order.work_order_no and raise_bill.work_order_id=work_order.wo_id')
    //         ->where('raise_bill.bill_status','Approved');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //         	$this->datatables->where('work_order.dynamic_bill',"NO");
    //         }
    //         $this->datatables->where('work_order.add_pwd_bill','Yes');
    //         $this->datatables->add_column("Actions", $action, "rb_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function get_cheque_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //         $this->db->select('cheque_generate.create_date as cheque_date,bank.bank_name AS bank_name,cheque_number,party_name,particulars,cheque_generate.pay_amount AS pay_amount')
    //         ->from('cheque_generate')
    //         ->join('bank_detail','cheque_generate.account_no = bank_detail.account_no')
    //         ->join('bank','bank_detail.bank_name = bank.bk_id')
    //         ->join('raise_bill','cheque_generate.raise_bill = raise_bill.rb_id')
    //         ->join('work_order','raise_bill.work_order_id=work_order.wo_id');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //         	$this->db->where('work_order.dynamic_bill','No');
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:F1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->getStyle('A2')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A2')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A2')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A2:F2');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'CHEQUE REGISTER');
    //         $this->excel->getActiveSheet()->SetCellValue('A3', 'DATE');
    //         $this->excel->getActiveSheet()->SetCellValue('B3', 'NAME OF THE BANK');
    //         $this->excel->getActiveSheet()->SetCellValue('C3', 'CHEQUE NO');
    //         $this->excel->getActiveSheet()->SetCellValue('D3', 'TO WHOM PAID');
    //         $this->excel->getActiveSheet()->SetCellValue('E3', 'PARTICULARS OF PAYMENT');
    //         $this->excel->getActiveSheet()->SetCellValue('F3', 'AMOUNT');
    //         $row = 4;
    //         foreach ($query->result() as $result) 
    //         {
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, date("d-m-Y", strtotime($result->cheque_date)));
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->bank_name);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->cheque_number);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->party_name);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->particulars);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->pay_amount);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $filename = 'cheque_register_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $cheque_deliver_link = anchor('cheque-deliver/$1', '<i class="fa fa-file-text-o"></i> Deliver Cheque');
    //         $this->datatables->select('cg_id,cheque_generate.supplier_bill_no,party_name,scheme_name,account_no,cheque_number,status')
    //         ->from('cheque_generate')
    //         ->join('raise_bill','cheque_generate.raise_bill=raise_bill.rb_id','left')
    //         ->join('work_order','raise_bill.work_order_id=work_order.wo_id');
    //         if($this->session->userdata('user_id')!=1)
    //         {
    //         	$this->datatables->where('work_order.dynamic_bill','No');
    //         }
    //         $this->datatables->add_column("Actions", $action, "cg_id");
    //         echo $this->datatables->generate();
    //     }
        
    // }
    // public function check_work_order_id()
    // {
    //     $work_order_no = $this->input->post('work_order_no');
    //     $work_order_date = $this->input->post('work_order_date');
    //     $data = $this->Bill_Model->get_chek_work_order_id($work_order_no,$work_order_date);
    //     echo json_encode($data);
    // }
    // public function get_previous_bill_by_supplier()
    // {
    //     $supplier_id = $this->input->post('supplier_id');
    //     $data = $this->Bill_Model->select_previous_bill_by_supplier_id($supplier_id);
    //     foreach ($data as $key => $row_previous_bill) 
    //     {
    //         echo'
    //             <tr>
    //                 <td>'.$row_previous_bill->bill_number.'</td>
    //                 <td>'.$row_previous_bill->supplier_bill_no.'</td>
    //                 <td>'.$row_previous_bill->create_date.'</td>
    //                 <td>'.$row_previous_bill->gross_amount.'</td>
    //                 <td>'.$row_previous_bill->pay_amount.'</td>
    //                 <td>'.$row_previous_bill->due_amount.'</td>
    //                 <td>'.$row_previous_bill->bill_status.'</td>
    //                 <td>'.$row_previous_bill->work_order_no.'</td>
    //             </tr>';
    //     }
    // }
    // //    Bill    //
    // //  Allotment  //
    // public function get_allotment_list($pdf=null,$xls=null)
    // {
    //     $scheme = $this->input->get('scheme_name_search');
    //     $purpose = $this->input->get('purpose_dtl');
    //     $fy = $this->input->get('fyear');
    //     $start_date=$this->input->get('start_date');
    //     $end_date=$this->input->get('end_date');
    //     if($pdf || $xls)
    //     {
    //         // print_r($_POST);
    //         // print_r($this->input->get('sel_val'));
    //         // die();
            
    //         // $new_ar='"'.implode('","',$arr).'"';
    //         // $org_ar=explode(',',$new_ar);
    //         // print_r($org_ar);
    //         // die();
    //         $this->db->select("*")
    //         ->from('mcs_allotment')
    //         ->join('allotment_scheme','mcs_allotment.id=allotment_scheme.at_id','left')
    //         ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left');
    //         if($this->input->get('sel_val')!='')
    //         {
    //             $arr=explode(',',$this->input->get('sel_val'));
    //             $this->db->where_in('mcs_allotment.id',$arr);
    //         }
    //         $query = $this->db->get();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:K1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Allotment Order No');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Order Date');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'Scheme Name');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'Scheme No');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Purpose');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Allotment Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Financial Year');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Bank Name');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Branch Name');
    //         $this->excel->getActiveSheet()->SetCellValue('J2', 'Account No');
    //         $this->excel->getActiveSheet()->SetCellValue('K2', 'Uc Status');
    //         $row = 3;
    //         $check_id='';
    //         $total = '';
    //         foreach ($query->result() as $key => $result) 
    //         {
    //             if($check_id!='')
    //             {
    //                 if($check_id!=$result->id)
    //                 {
    //                     $this->excel->getActiveSheet()->SetCellValue('A' . $row, "Total");
    //                     $this->excel->getActiveSheet()->SetCellValue('F' . $row, $total);
    //                     $row+=1;
    //                 }
    //             }
    //             // $uc=$result->uc_status=='not_generated'?'Not Generated':'Generated';
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->allot_order);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, date("d-m-Y",strtotime($result->allot_order_date)));
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->scheme_name);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->scheme_no);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->purpose);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->allotment_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->financial_year);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->allot_bank_name);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->allot_branch);
    //             $this->excel->getActiveSheet()->SetCellValue('J' . $row, $result->allot_account);
    //             $this->excel->getActiveSheet()->SetCellValue('K' . $row, $result->uc_status);
    //             $check_id = $result->id;
    //             $total = $result->allot_total_amount;
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->SetCellValue('A' . $row, "Total");
    //         $this->excel->getActiveSheet()->SetCellValue('F' . $row, $total);
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('J')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('K')->setWidth(20);
    //         $filename = 'Allotment_list_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $generate_uc = anchor('generate-uc/$1', '<i class="fa fa-file-text-o"></i> Generate UC');
    //         $fund_transfer = anchor('fund-transfer/$1', '<i class="fa fa-file-text-o"></i> Fund Transfer');
    //         $view_allot = anchor('view-allotment/$1', '<i class="fa fa-file-text-o"></i> View Allotment');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
    //             <li>' . $edit_link . '</li>
    //             <li class="delete">' . $delete_link . '</li>
    //             <li class="uc">' . $generate_uc . '</li>
    //             <li class="fund">' . $fund_transfer . '</li>
    //             <li class="fund">' . $view_allot . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select("id,allot_order,DATE_FORMAT(allot_order_date,'%d-%m-%Y') as allot_date,group_concat(mcs_scheme_master.scheme_name separator ' | ') as scheme_name,group_concat(mcs_scheme_master.scheme_number separator ' | ') as scheme_number,group_concat(purpose separator ' | ') as purpose,group_concat(allotment_amount separator ' | ') as allotment_amount,group_concat(financial_year separator ' | ') as financial_year,allot_bank_name,allot_branch,allot_account,uc_status")
    //         ->from('mcs_allotment')
    //         ->join('allotment_scheme','mcs_allotment.id=allotment_scheme.at_id','left')
    //         ->join('scheme_master','allotment_scheme.scheme_name=scheme_master.scheme_id','left');
    //         if($scheme)
    //         {
    //             $ar = explode(',', $scheme);
    //             foreach($ar as $key=>$w) 
    //             {
    //             $this->datatables->or_where('scheme_master.scheme_name', $w);
    //             }
    //         }
    //         if($purpose)
    //         {
    //             $arr = explode(',', $purpose);
    //             foreach($arr as $key=>$w) 
    //             {
    //             $this->datatables->or_where('allotment_scheme.purpose', $w);
    //             }
    //         }
    //         if($fy)
    //         {
    //             $arrr = explode(',', $fy);
    //             foreach($arrr as $key=>$w) 
    //             {
    //             $this->datatables->or_where('allotment_scheme.financial_year', $w);
    //             }
    //         }
    //         if($start_date && $end_date)
    //         {
    //             $this->datatables->where('allot_order_date BETWEEN "'. $this->sma->fsd($start_date).' 00:00:00'. '" and "'. $this->sma->fsd($end_date).' 23:59:59'.'"');
    //         }
    //         $this->datatables->group_by('id');
            
    //         $this->datatables->add_column("Actions", $action, "id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // public function scheme_allotment_id()
    // {
    //     $id = $this->input->post('scheme_val');
    //     $name_index = $this->input->post('name_index');
    //     $data = $this->Allotment_Model->get_scheme_allotment_detail($id);
    //     $amount = $this->input->post('amount');
    //     $total_amount = 0;
    //     foreach ($data as $key => $row_val) 
    //     {
    //         if($row_val->allotment_amount>$row_val->use_amount)
    //         {
    //         	if($row_val->utilization_approach=="manual"||$row_val->utilization_approach=="MANULA")
    //         	{
    //                 $availble_amount = $row_val->allotment_amount-$row_val->use_amount;
    //             }
    //         	else
    //         	{
    //             $availble_amount = $row_val->allotment_amount-$row_val->use_amount;
    //             if($availble_amount>=$amount)
    //             {
    //                 if($amount>0)
    //                 {
    //                     $deduct_amount = $amount;
    //                     $amount = 0;
    //                 }
    //                 else
    //                 {
    //                     $deduct_amount ='';
    //                 }
    //             }
    //             else
    //             {
    //                 $temp_amount = $amount-$availble_amount;
    //                 $amount = $temp_amount;
    //                 $deduct_amount = $availble_amount;
    //             }
    //             }
    //             echo '<tr><td><input type="hidden" name="allotment_id_'.$name_index.'[]" value="'.$row_val->allotemt_id.'"><input type="hidden" name="allotment_scheme_id_'.$name_index.'[]" value="'.$row_val->allotment_scheme_id.'">'.$row_val->allot_order.'</td><td>'.$row_val->allot_order_date.'</td><td>'.$row_val->allotment_amount.'</td><td>'.$row_val->use_amount.'</td><td><input type="hidden" name="availble_amount_'.$name_index.'[]" id="availble_amount_'.$name_index.'_'.$key.'" value="'.$availble_amount.'">'.$availble_amount.'</td><td>'.$row_val->purpose.'</td><td><input type="text" name="scheme_pay_amount_'.$name_index.'[]" id="scheme_pay_amount_'.$name_index.'_'.$key.'" value="'.$deduct_amount.'" class="form-control" '.($row_val->utilization_approach=="manual"||$row_val->utilization_approach=="MANULA"?'onblur="calc_drawing_amount(this.id)" onkeyup = "check_input_val(this.id)"':"readonly").' onclick="get_val(this.id)" onfocus="get_val(this.id)" autocomplete="off"></td></tr>';
    //             $total_amount = $total_amount+$deduct_amount;
    //         }
    //     }
    //     echo '<input type="hidden" name="name_id[]" value="'.$name_index.'">';
    //     echo '<input type="hidden" name="calc_amount" id="calc_amount_'.$name_index.'" value="'.$amount.'">';
    //     echo '<input type="hidden" name="total_amount" id="calc_total_amount_'.$name_index.'" value="'.$total_amount.'">';
    //     // echo json_encode($data);
    // }
    // //  Allotment  //
    // //  Scheme  //
    // public function get_scheme_dtl()
    // {
    //     $scheme_id=$this->input->post('scheme_id');
    //     $data=$this->Scheme_model->get_scheme_information($scheme_id);
    //     echo json_encode($data);
    // }
    // //  Scheme  //
    // public function get_uc_list($pdf=null,$xls=null)
    // {
    //     if($pdf || $xls)
    //     {
    //        $this->db->select('template_name,order_no,order_date,scheme_name,purpose,total_allotment_amount,financial_year,utilization_duration,total_utilised_amount')
    //         ->from('uc_details');
    //         $query = $this->db->get()->result();
    //         // print_r($query);
    //         // die();
    //         $this->load->library('excel');
    //         $this->excel->setActiveSheetIndex(0);
    //         $this->excel->getActiveSheet()->setTitle(lang('tasks'));
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
    //         $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
    //         $this->excel->getActiveSheet()->mergeCells('A1:I1');
    //         $this->excel->getActiveSheet()->SetCellValue('A1', 'KAMARHATI MUNICIPALITY');
    //         $this->excel->getActiveSheet()->SetCellValue('A2', 'Form Name');
    //         $this->excel->getActiveSheet()->SetCellValue('B2', 'Allotment Order No');
    //         $this->excel->getActiveSheet()->SetCellValue('C2', 'Order Date');
    //         $this->excel->getActiveSheet()->SetCellValue('D2', 'Scheme Name');
    //         $this->excel->getActiveSheet()->SetCellValue('E2', 'Purpose');
    //         $this->excel->getActiveSheet()->SetCellValue('F2', 'Total Allotment Amount');
    //         $this->excel->getActiveSheet()->SetCellValue('G2', 'Financial Year');
    //         $this->excel->getActiveSheet()->SetCellValue('H2', 'Utilization Duration');
    //         $this->excel->getActiveSheet()->SetCellValue('I2', 'Total Utilised Amount');
    //         $row = 3;
    //         foreach ($query as $result) 
    //         {
    //             $template_name=$result->template_name=='sr_330A'?'S.R. 330A':($result->template_name=='gfr_19a'?'G.R.F 19A':'MP LADS');
    //             // $pan=$result->pan_no==''?'N.A.':$result->pan_no;
    //             // $gst=$result->gstin==''?'N.A.':$result->gstin;
    //             // $tl=$result->tl_no==''?'N.A.':$result->tl_no;
    //             $this->excel->getActiveSheet()->SetCellValue('A' . $row, $template_name);
    //             $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->order_no);
    //             $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->order_date);
    //             $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->scheme_name);
    //             $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->purpose);
    //             $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->total_allotment_amount);
    //             $this->excel->getActiveSheet()->SetCellValue('G' . $row, $result->financial_year);
    //             $this->excel->getActiveSheet()->SetCellValue('H' . $row, $result->utilization_duration);
    //             $this->excel->getActiveSheet()->SetCellValue('I' . $row, $result->total_utilised_amount);
    //             $row++;
    //         }
    //         $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
    //         $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
    //         $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('H')->setWidth(20);
    //         $this->excel->getActiveSheet()->getColumnDimension('I')->setWidth(20);
    //         $filename = 'Uc_details_' . date('Y_m_d_H_i_s');
    //         if ($pdf) {
    //             $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
    //             $this->excel->getDefaultStyle()->applyFromArray($styleArray);
    //             $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
    //             require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
    //             $rendererName = PHPExcel_Settings::PDF_RENDERER_MPDF;
    //             $rendererLibrary = 'MPDF';
    //             $rendererLibraryPath = APPPATH . 'third_party' . DIRECTORY_SEPARATOR . $rendererLibrary;
    //             if (!PHPExcel_Settings::setPdfRenderer($rendererName, $rendererLibraryPath)) {
    //                 die('Please set the $rendererName: ' . $rendererName . ' and $rendererLibraryPath: ' . $rendererLibraryPath . ' values' .
    //                     PHP_EOL . ' as appropriate for your directory structure');
    //             }
    //             header('Content-Type: application/pdf');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.pdf"');
    //             header('Cache-Control: max-age=0');
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'PDF');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //         if ($xls) {
    //             $this->excel->getActiveSheet()->getStyle('F2:F' . $row)->getAlignment()->setWrapText(true);
    //             ob_clean();
    //             header('Content-Type: application/vnd.ms-excel');
    //             header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
    //             header('Cache-Control: max-age=0');
    //             ob_clean();
    //             $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
    //             $objWriter->save('php://output');
    //             exit();
    //         }
    //     }
    //     else
    //     {
    //         $this->load->library('datatables');
    //         $view_uc = anchor('view-uc/$1', '<i class="fa fa-file-text-o"></i> View Details');
    //         $action = '<div class="text-center"><div class="btn-group text-left">'
    //         . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //         . lang('actions') . ' <span class="caret"></span></button>
    //         <ul class="dropdown-menu pull-right" role="menu">
               
    //             <li class="uc">' . $view_uc . '</li>
    //         </ul>
    //         </div></div>';
    //         $this->datatables->select('uc_id,order_no,order_date,scheme_name,purpose,total_allotment_amount,financial_year,utilization_duration,total_utilised_amount')
    //         ->from('uc_details');
    //         $this->datatables->add_column("Actions", $action, "uc_id");
    //         echo $this->datatables->generate();
    //     }
    // }
    // //  Start SD  //
    // public function get_sd_list()
    // {
    //     $this->load->library('datatables');
    //     $view_uc = anchor('pay-sd/$1', '<i class="fa fa-file-text-o"></i> Pay SD');
    //     $action = '<div class="text-center"><div class="btn-group text-left">'
    //     . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
    //     . lang('actions') . ' <span class="caret"></span></button>
    //     <ul class="dropdown-menu pull-right" role="menu">
           
    //         <li class="pay_sd">' . $view_uc . '</li>
    //     </ul>
    //     </div></div>';
    //     $this->datatables->select('wo_id,party_name,work_order_no,sd_amount,concat(sd_percentage," %") as sd_percentage,sd_pay_amount,(sd_amount - sd_pay_amount) as sd_balance_amount')
    //     ->from('work_order')
    //     ->join('party','work_order.supplier_id=party.party_id','left')
    //     ->where('sd_pay_status','Yes');
    //     $this->datatables->add_column("Actions",$action, "wo_id");
    //     echo $this->datatables->generate();
    // }
    //  End SD  //
    // public function Generate_Multiple_Cheque($modal=null)
    // {
    //     // print_r("<pre>");
    //     // print_r($this->input->post('val'));
    //     // $id = $this->input->post('val');
    //     // $this->data['check_vendor'] = $this->Bill_Model->check_vendor_detail($id);
    //     // print_r($this->data['check_vendor']);
    //     // die();
    //     // $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
    //     // $this->data['message'] = $this->session->flashdata('message');
    //     // $this->data['modal_js'] = $this->site->modal_js();
    //     // // $this->data['id'] = $id;
    //     // // $this->data['sel_cheque'] = $this->Bill_Model->Select_Cheque($id);
    //     // $this->load->view($this->theme . 'bill/cheque_generate_single', $this->data);
    // }
    // ========== Birth and Death ==============
    // =============== Date of Birth ============
    public function get_dob_list_detail($pdf=null,$xls=null)
    {
        if($pdf || $xls)
        {
            $this->db->select("*")
            ->from('dob');
            $query=$this->db->get();
            return $query->row();
            die();
            // ->join('bank','bank_detail.bank_name=bank.bk_id')
            // ->join('bank_branch','bank_branch.bb_id=bank_detail.branch_name');
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('bkd_id',$arr);
            }
            $query = $this->db->get();
            $this->load->library('excel');
            $this->excel->setActiveSheetIndex(0);
            $this->excel->getActiveSheet()->setTitle(lang('tasks'));
            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->mergeCells('A1:F1');
            $this->excel->getActiveSheet()->SetCellValue('A1', 'BHADRASWAR MUNICIPALITY');
            $this->excel->getActiveSheet()->SetCellValue('A2', 'Bank Name');
            $this->excel->getActiveSheet()->SetCellValue('B2', 'Branch Name');
            $this->excel->getActiveSheet()->SetCellValue('C2', 'Account No');
            $this->excel->getActiveSheet()->SetCellValue('D2', 'Account Holder Name');
            $this->excel->getActiveSheet()->SetCellValue('E2', 'Address');
            $this->excel->getActiveSheet()->SetCellValue('F2', 'Contact No');
            $row = 3;
            foreach ($query->result() as $result) 
            {
                $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->bank_name);
                $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->branch_name);
                $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->account_no);
                $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->account_holder_name);
                $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->address);
                $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->contact);
                $row++;
            }
            $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
            $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
            $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
            $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
            $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
            $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
            $filename = 'Bank_details_' . date('Y_m_d_H_i_s');
            if ($pdf) {
                $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
                $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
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
        else
        {
            $this->load->library('datatables');
            $view_link = anchor('view-dob/$1', '<i class="fa fa-eye"></i> View details');
            $edit_link = anchor('edit-dob/$1', '<i class="fa fa-pencil-square-o"></i> Edit');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
            . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-dob/$1') . "'>"
            . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-trash-o\"></i>Delete</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $view_link . '</li>
                <li>' . $edit_link . '</li>
                <li class="accept">' . $delete_link . '</li>
            </ul>
            </div></div>';
            $this->datatables->select("bday_id,register_no,reg_sl_no,page_no,child_name,dt_of_birth,father_name")
            ->from('dob');
            $this->datatables->add_column("Actions", $action, "bday_id");
            echo $this->datatables->generate();
        }
    }
    // ================ Date of Death =============
    public function get_dod_list_detail($pdf=null,$xls=null)
    {
        if($pdf || $xls)
        {
            $this->db->select("*")
            ->from('dod');
            $query=$this->db->get();
            return $query->row();
            die();
            // ->join('bank','bank_detail.bank_name=bank.bk_id')
            // ->join('bank_branch','bank_branch.bb_id=bank_detail.branch_name');
            if($this->input->get('sel_val')!='')
            {
                $arr=explode(',',$this->input->get('sel_val'));
                $this->db->where_in('dod_id',$arr);
            }
            $query = $this->db->get();
            $this->load->library('excel');
            $this->excel->setActiveSheetIndex(0);
            $this->excel->getActiveSheet()->setTitle(lang('tasks'));
            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setSize(15);
            $this->excel->getActiveSheet()->getStyle('A1')->getFont()->setBold(true);
            $this->excel->getActiveSheet()->getStyle('A1')->getAlignment()->setHorizontal(PHPExcel_Style_Alignment::HORIZONTAL_CENTER);
            $this->excel->getActiveSheet()->mergeCells('A1:F1');
            $this->excel->getActiveSheet()->SetCellValue('A1', 'BHADRASWAR MUNICIPALITY');
            $this->excel->getActiveSheet()->SetCellValue('A2', 'Bank Name');
            $this->excel->getActiveSheet()->SetCellValue('B2', 'Branch Name');
            $this->excel->getActiveSheet()->SetCellValue('C2', 'Account No');
            $this->excel->getActiveSheet()->SetCellValue('D2', 'Account Holder Name');
            $this->excel->getActiveSheet()->SetCellValue('E2', 'Address');
            $this->excel->getActiveSheet()->SetCellValue('F2', 'Contact No');
            $row = 3;
            foreach ($query->result() as $result)
            {
                $this->excel->getActiveSheet()->SetCellValue('A' . $row, $result->bank_name);
                $this->excel->getActiveSheet()->SetCellValue('B' . $row, $result->branch_name);
                $this->excel->getActiveSheet()->SetCellValue('C' . $row, $result->account_no);
                $this->excel->getActiveSheet()->SetCellValue('D' . $row, $result->account_holder_name);
                $this->excel->getActiveSheet()->SetCellValue('E' . $row, $result->address);
                $this->excel->getActiveSheet()->SetCellValue('F' . $row, $result->contact);
                $row++;
            }
            $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
            $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
            $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
            $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
            $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(30);
            $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
            $filename = 'Bank_details_' . date('Y_m_d_H_i_s');
            if ($pdf) {
                $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
                $this->excel->getDefaultStyle()->applyFromArray($styleArray);
                $this->excel->getActiveSheet()->getPageSetup()->setOrientation(PHPExcel_Worksheet_PageSetup::ORIENTATION_LANDSCAPE);
                require_once APPPATH . "third_party" . DIRECTORY_SEPARATOR . "MPDF" . DIRECTORY_SEPARATOR . "mpdf.php";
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
        else
        {
            $this->load->library('datatables');
            $view_link = anchor('view-dod/$1', '<i class="fa fa-eye"></i> View details');
            $edit_link = anchor('edit-dod/$1', '<i class="fa fa-pencil-square-o"></i> Edit');
            $delete_link = "<a href='#' class='po' title='<b>Delete</b>' data-content=\"<p>"
            . lang('r_u_sure') . "</p><a class='btn btn-danger' href='" . site_url('delete-dod/$1') . "'>"
            . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-trash-o\"></i>Delete</a>";
            $action = '<div class="text-center"><div class="btn-group text-left">'
            . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
            . lang('actions') . ' <span class="caret"></span></button>
            <ul class="dropdown-menu pull-right" role="menu">
                <li>' . $view_link . '</li>
                <li>' . $edit_link . '</li>
                <li class="accept">' . $delete_link . '</li>
            </ul>
            </div></div>';
            $this->datatables->select("dod_id,dt_of_register,dt_of_birth,body_name,place_of_death,religion,cause_of_death")
            ->from('dod');
            $this->datatables->add_column("Actions", $action, "dod_id");
            echo $this->datatables->generate();
        }
    }
    //  gender  //
    // public function get_registration_dtl()
    // {
    //     $this->input->post('getvalue'),
    //     $data['getregistration'] = $this->DOD_Model->get_registratio_info();
    //     $this->load->view('add-dod',$data); 
    // }
    //  gender  //
}
?>