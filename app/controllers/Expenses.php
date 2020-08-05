<?php defined('BASEPATH') OR exit('No direct script access allowed');
/**
 * 
 */
class Expenses extends MY_Controller
{
	
	function __construct()
	{
		parent::__construct();
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->library('ion_auth');
        $this->check_permission();
	}

	public function index($id = null)
    {
    	
        
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => lang('expenses')));
        $meta = array('page_title' => lang('expenses'), 'bc' => $bc);
        $this->page_construct('expenses/expenses', $meta, $this->data);
    }
    public function getExpenses()
    {
        
        $detail_link = anchor('admin/expenses/expense_note/$1', '<i class="fa fa-file-text-o"></i> ' . lang('Expense_note'), 'data-toggle="modal" data-target="#myModal2"');
        $edit_link = anchor('admin/expenses/edit_expense/$1', '<i class="fa fa-edit"></i> ' . lang('Edit_expense'), 'data-toggle="modal" data-target="#myModal"');
        //$attachment_link = '<a href="'.base_url('assets/uploads/$1').'" target="_blank"><i class="fa fa-chain"></i></a>';
        $delete_link = "<a href='#' class='po' title='<b>" . $this->lang->line("Delete_expense") . "</b>' data-content=\"<p>"
        . lang('r_u_sure') . "</p><a class='btn btn-danger po-delete' href='" . site_url('admin/expenses/delete_expense/$1') . "'>"
        . lang('i_m_sure') . "</a> <button class='btn po-close'>" . lang('no') . "</button>\"  rel='popover'><i class=\"fa fa-trash-o\"></i> "
        . lang('Delete_expense') . "</a>";
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('actions') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $detail_link . '</li>
            <li>' . $edit_link . '</li>
            <li>' . $delete_link . '</li>
        </ul>
        </div></div>';
        $this->load->library('datatables');
        $this->datatables
            ->select($this->db->dbprefix('expenses') . ".id as id, date, reference, {$this->db->dbprefix('expense_categories')}.name as category, expense_cost,tax_rate,tax_value,total, note, attachment,payment_status", false)
            ->from('expenses')
            ->join('expense_categories', 'expense_categories.id=expenses.category_id', 'left')
            ->group_by('expenses.id');
            $this->datatables->where('created_by', $this->session->userdata('user_id'));
        //$this->datatables->edit_column("attachment", $attachment_link, "attachment");
        $this->datatables->add_column("Actions", $action, "id");
        echo $this->datatables->generate();
    }

    public function expense_note($id = null)
    {
        $expense = $this->Expense_model->getExpenseByID($id);
        $this->data['user'] = $this->site->getUser($expense->created_by);
        $this->data['category'] = $expense->category_id ? $this->Expense_model->getExpenseCategoryByID($expense->category_id) : NULL;
        
        $this->data['expense'] = $expense;
        $this->data['page_title'] = $this->lang->line("expense_note");
        $this->load->view($this->theme . 'expenses/expense_note', $this->data);
    }
    public function add_expense()
    {
        //echo "hi";die();
        $this->form_validation->set_rules('amount', lang("amount"), 'required');
        $this->form_validation->set_rules('userfile', lang("attachment"), 'xss_clean');
        if ($this->form_validation->run() == true) {
            if ($this->Owner || $this->Admin) {
                $date = $this->sma->fld(trim($this->input->post('date')));
            } else {
                $date = date('Y-m-d H:i:s');
            }
            $data = array(
                'date' => $date,
                'reference' => $this->input->post('reference'),
                'amount' => $this->input->post('amount'),
                'created_by' => $this->session->userdata('user_id'),
                'note' => $this->input->post('note', true),
                'category_id' => $this->input->post('category', true),
                'expense_cost' => $this->input->post('expenseCost',true),
                'tax_rate' => $this->input->post('taxRate',true),
                'tax_type' => $this->input->post('tax_type',true),
                'tax_value' => $this->input->post('tax',true),
                'total' => $this->input->post('total',true),
                'client_id'=> $this->Client_id,
                'payment_status'=>$this->input->post('status')
            );
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect('admin/expenses/expenses');
                }
                $photo = $this->upload->file_name;
                $data['attachment'] = $photo;
            }
            //$this->sma->print_arrays($data);
        } elseif ($this->input->post('add_expense')) {
            $this->session->set_flashdata('error', validation_errors());
            // redirect($_SERVER["HTTP_REFERER"]);
            redirect('admin/expenses/');
        }

        if ($this->form_validation->run() == true && $this->Expense_model->addExpense($data)) {
            $this->session->set_flashdata('message', lang("expense_added"));
            //redirect($_SERVER["HTTP_REFERER"]);
            redirect('admin/expenses/');
        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['exnumber'] = ''; //$this->site->getReference('ex');
            //$this->data['warehouses'] = $this->site->getAllWarehouses();
            $this->data['categories'] = $this->Expense_model->getExpenseCategories();
            $this->data['modal_js'] = $this->site->modal_js();
            //var_dump($this->data);die();
            $this->load->view($this->theme . 'expenses/add_expense', $this->data);
        }
    }
    public function edit_expense($id = null)
    {
        
        if ($this->input->get('id')) {
            $id = $this->input->get('id');
        }
        $this->form_validation->set_rules('reference', lang("reference"), 'required');
        $this->form_validation->set_rules('amount', lang("amount"), 'required');
        $this->form_validation->set_rules('userfile', lang("attachment"), 'xss_clean');
        if ($this->form_validation->run() == true) {
            if ($this->Owner || $this->Admin) {
                $date = $this->sma->fld(trim($this->input->post('date')));
            } else {
                $date = date('Y-m-d H:i:s');
            }
            
            $data = array(
                'date' => $date,
                'reference' => $this->input->post('reference'),
                'amount' => $this->input->post('amount'),
                'created_by' => $this->session->userdata('user_id'),
                'note' => $this->input->post('note', true),
                'category_id' => $this->input->post('category', true),
                
                'expense_cost' => $this->input->post('expenseCost',true),
                'tax_rate' => $this->input->post('taxRate',true),
                'tax_type' => $this->input->post('tax_type',true),
                'tax_value' => $this->input->post('tax',true),
                'total' => $this->input->post('total',true),
                'client_id'=> $this->Client_id,
            );
            if ($_FILES['userfile']['size'] > 0) {
                $this->load->library('upload');
                $config['upload_path'] = $this->upload_path;
                $config['allowed_types'] = $this->digital_file_types;
                $config['max_size'] = $this->allowed_file_size;
                $config['overwrite'] = false;
                $config['encrypt_name'] = true;
                $this->upload->initialize($config);
                if (!$this->upload->do_upload()) {
                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }
                $photo = $this->upload->file_name;
                $data['attachment'] = $photo;
            }
            //$this->sma->print_arrays($data);
        } elseif ($this->input->post('edit_expense')) {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
        if ($this->form_validation->run() == true && $this->Expense_model->updateExpense($id, $data)) {
            $this->session->set_flashdata('message', lang("expense_updated"));
            redirect("admin/expenses");
        } else {
            $this->data['error'] = (validation_errors() ? validation_errors() : $this->session->flashdata('error'));
            $this->data['expense'] = $this->Expense_model->getExpenseByID($id);
            
            $this->data['modal_js'] = $this->site->modal_js();
            $this->data['categories'] = $this->Expense_model->getExpenseCategories();
            $this->load->view($this->theme . 'expenses/edit_expense', $this->data);
        }
    }
    public function delete_expense($id = null)
    {
        
        if ($this->input->get('id')) {
            $id = $this->input->get('id');
        }
        $expense = $this->Expense_model->getExpenseByID($id);
        if ($this->Expense_model->deleteExpense($id)) {
            if ($expense->attachment) {
                unlink($this->upload_path . $expense->attachment);
            }
            echo lang("expense_deleted");
        }
    }
    public function expense_actions()
    {
        if (!$this->Owner && !$this->GP['bulk_actions']) {
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');
        if ($this->form_validation->run() == true) {
        	//var_dump($_POST['val']);die();
                if ($this->input->post('form_action') == 'delete') {
            		if (!empty($_POST['val'])) {
	                    foreach ($_POST['val'] as $id) {
	                        $this->Expense_model->deleteExpense($id);
	                    }
	                    $this->session->set_flashdata('message', "Expense deleted successfully");
	                    redirect($_SERVER["HTTP_REFERER"]);
                    } else {
		                $this->session->set_flashdata('error',"No expense selected");
		                redirect($_SERVER["HTTP_REFERER"]);
		            }
                }
                if ($this->input->post('form_action') == 'export_excel' || $this->input->post('form_action') == 'export_pdf') {
                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle(lang('expenses'));
                    $this->excel->getActiveSheet()->SetCellValue('A1', lang('date'));
                    $this->excel->getActiveSheet()->SetCellValue('B1', lang('reference'));
                    $this->excel->getActiveSheet()->SetCellValue('C1', lang('amount'));
                    $this->excel->getActiveSheet()->SetCellValue('D1', lang('note'));
                    $this->excel->getActiveSheet()->SetCellValue('E1', "Category");
                    $this->excel->getActiveSheet()->SetCellValue('F1', lang('created_by'));
                    $this->excel->getActiveSheet()->SetCellValue('G1', "Status");
                    $row = 2;
                    if (!empty($_POST['val'])) {
	                    foreach ($_POST['val'] as $id) {
	                        $expense = $this->Expense_model->getExpenseByID($id);
	                        $user = $this->site->getUser($expense->created_by);
	                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $this->sma->hrld($expense->date));
	                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $expense->reference);
	                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $this->sma->formatMoney($expense->amount));
	                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $expense->note);
	                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $expense->name);
	                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $user->first_name . ' ' . $user->last_name);
	                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, strtoupper($expense->payment_status));
	                        $row++;
	                    }
                	}
                	else
                	{
                		$expenses = $this->Expense_model->getExpenses($this->Client_id);
                		foreach ($expenses as $expense) {
	                        
	                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $this->sma->hrld($expense->date));
	                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $expense->reference);
	                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $this->sma->formatMoney($expense->amount));
	                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $expense->note);
	                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $expense->name);
	                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $expense->first_name . ' ' . $expense->last_name);
	                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, strtoupper($expense->payment_status));
	                        $row++;
	                    }

                	}
                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(35);
                    $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'expenses_' . date('Y_m_d_H_i_s');
                    if ($this->input->post('form_action') == 'export_pdf') {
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
                        return $objWriter->save('php://output');
                    }
                    if ($this->input->post('form_action') == 'export_excel') {
                        header('Content-Type: application/vnd.ms-excel');
                        header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                        header('Cache-Control: max-age=0');
                        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                        return $objWriter->save('php://output');
                    }
                    redirect($_SERVER["HTTP_REFERER"]);
                }
           
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }
}