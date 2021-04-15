<?php defined('BASEPATH') OR exit('No direct script access allowed');

class Reports extends MY_Controller
{

    function __construct()
    {
        parent::__construct();

        if (!$this->loggedIn) {
            $this->session->set_userdata('requested_page', $this->uri->uri_string());
            $this->sma->md('login');
        }
        $this->check_permission();
        $this->lang->load('reports', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->load->model('reports_model');
        $this->load->model('Ledger_model');
        $this->data['pb'] = array(
            'cash' => lang('cash'),
            'CC' => lang('CC'),
            'Cheque' => lang('Cheque'),
            'paypal_pro' => lang('paypal_pro'),
            'stripe' => lang('stripe'),
            'gift_card' => lang('gift_card'),
            'deposit' => lang('deposit'),
            'authorize' => lang('authorize'),
            );

    }

    

    

    function payments()
    {
        $this->sma->checkPermissions('payments');
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['users'] = $this->reports_model->getStaff();
        $this->data['billers'] = $this->site->getAllCompanies('biller');
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('reports'), 'page' => lang('reports')), array('link' => '#', 'page' => lang('payments_report')));
        $meta = array('page_title' => lang('payments_report'), 'bc' => $bc);
        $this->page_construct('reports/payments', $meta, $this->data);
    }

   
   

    function getUserLogins($id = NULL, $pdf = NULL, $xls = NULL)
    {
        if ($this->input->get('start_date')) {
            $login_start_date = $this->input->get('start_date');
        } else {
            $login_start_date = NULL;
        }
        if ($this->input->get('end_date')) {
            $login_end_date = $this->input->get('end_date');
        } else {
            $login_end_date = NULL;
        }
        if ($login_start_date) {
            $login_start_date = $this->sma->fld($login_start_date);
            $login_end_date = $login_end_date ? $this->sma->fld($login_end_date) : date('Y-m-d H:i:s');
        }
        if ($pdf || $xls) {

            $this->db
                ->select("login, ip_address, time")
                ->from("user_logins")
                ->where('user_id', $id)
                ->order_by('time desc');
            if ($login_start_date) {
                $this->db->where("time BETWEEN '{$login_start_date}' and '{$login_end_date}'", NULL, FALSE);
            }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {

                $this->load->library('excel');
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('staff_login_report'));
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('email'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('ip_address'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('time'));

                $row = 2;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $data_row->login);
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->ip_address);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $this->sma->hrld($data_row->time));
                    $row++;
                }

                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(35);

                $filename = 'staff_login_report';
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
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
                    $this->excel->getActiveSheet()->getStyle('C2:C' . $row)->getAlignment()->setWrapText(true);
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

        } else {

            $this->load->library('datatables');
            $this->datatables
                ->select("login, ip_address, DATE_FORMAT(time, '%Y-%m-%d %T') as time")
                ->from("user_logins")
                ->where('user_id', $id);
            if ($login_start_date) {
                $this->datatables->where("time BETWEEN '{$login_start_date}' and '{$login_end_date}'", NULL, FALSE);
            }
            echo $this->datatables->generate();

        }

    }

    

    function profit_loss($start_date = NULL, $end_date = NULL)
    {
        $this->sma->checkPermissions('profit_loss');
        if (!$start_date) {
            $start = $this->db->escape(date('Y-m') . '-1');
            $start_date = date('Y-m') . '-1';
        } else {
            $start = $this->db->escape(urldecode($start_date));
        }
        if (!$end_date) {
            $end = $this->db->escape(date('Y-m-d H:i'));
            $end_date = date('Y-m-d H:i');
        } else {
            $end = $this->db->escape(urldecode($end_date));
        }
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');

        $this->data['total_purchases'] = $this->reports_model->getTotalPurchases($start, $end);
        $this->data['total_sales'] = $this->reports_model->getTotalSales($start, $end);
        $this->data['total_expenses'] = $this->reports_model->getTotalExpenses($start, $end);
        $this->data['total_paid'] = $this->reports_model->getTotalPaidAmount($start, $end);
        $this->data['total_received'] = $this->reports_model->getTotalReceivedAmount($start, $end);
        $this->data['total_received_cash'] = $this->reports_model->getTotalReceivedCashAmount($start, $end);
        $this->data['total_received_cc'] = $this->reports_model->getTotalReceivedCCAmount($start, $end);
        $this->data['total_received_cheque'] = $this->reports_model->getTotalReceivedChequeAmount($start, $end);
        $this->data['total_received_ppp'] = $this->reports_model->getTotalReceivedPPPAmount($start, $end);
        $this->data['total_received_stripe'] = $this->reports_model->getTotalReceivedStripeAmount($start, $end);
        $this->data['total_returned'] = $this->reports_model->getTotalReturnedAmount($start, $end);
        $this->data['start'] = urldecode($start_date);
        $this->data['end'] = urldecode($end_date);
        $this->data['total_capital'] = $this->reports_model->getTotalCapital($start, $end);

        $warehouses = $this->site->getAllWarehouses();
        foreach ($warehouses as $warehouse) {
            $total_purchases = $this->reports_model->getTotalPurchases($start, $end, $warehouse->id);
            $total_sales = $this->reports_model->getTotalSales($start, $end, $warehouse->id);
            $total_expenses = $this->reports_model->getTotalExpenses($start, $end, $warehouse->id);
            $warehouses_report[] = array(
                'warehouse' => $warehouse,
                'total_purchases' => $total_purchases,
                'total_sales' => $total_sales,
                'total_expenses' => $total_expenses,
                );
        }
        $this->data['warehouses_report'] = $warehouses_report;

        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('reports'), 'page' => lang('reports')), array('link' => '#', 'page' => lang('profit_loss')));
        $meta = array('page_title' => lang('profit_loss'), 'bc' => $bc);
        $this->page_construct('reports/profit_loss', $meta, $this->data);
    }

    function profit_loss_pdf($start_date = NULL, $end_date = NULL)
    {
        $this->sma->checkPermissions('profit_loss');
        if (!$start_date) {
            $start = $this->db->escape(date('Y-m') . '-1');
            $start_date = date('Y-m') . '-1';
        } else {
            $start = $this->db->escape(urldecode($start_date));
        }
        if (!$end_date) {
            $end = $this->db->escape(date('Y-m-d H:i'));
            $end_date = date('Y-m-d H:i');
        } else {
            $end = $this->db->escape(urldecode($end_date));
        }

        $this->data['total_purchases'] = $this->reports_model->getTotalPurchases($start, $end);
        $this->data['total_sales'] = $this->reports_model->getTotalSales($start, $end);
        $this->data['total_expenses'] = $this->reports_model->getTotalExpenses($start, $end);
        $this->data['total_paid'] = $this->reports_model->getTotalPaidAmount($start, $end);
        $this->data['total_received'] = $this->reports_model->getTotalReceivedAmount($start, $end);
        $this->data['total_received_cash'] = $this->reports_model->getTotalReceivedCashAmount($start, $end);
        $this->data['total_received_cc'] = $this->reports_model->getTotalReceivedCCAmount($start, $end);
        $this->data['total_received_cheque'] = $this->reports_model->getTotalReceivedChequeAmount($start, $end);
        $this->data['total_received_ppp'] = $this->reports_model->getTotalReceivedPPPAmount($start, $end);
        $this->data['total_received_stripe'] = $this->reports_model->getTotalReceivedStripeAmount($start, $end);
        $this->data['total_returned'] = $this->reports_model->getTotalReturnedAmount($start, $end);
        $this->data['start'] = urldecode($start_date);
        $this->data['end'] = urldecode($end_date);

        $warehouses = $this->site->getAllWarehouses();
        foreach ($warehouses as $warehouse) {
            $total_purchases = $this->reports_model->getTotalPurchases($start, $end, $warehouse->id);
            $total_sales = $this->reports_model->getTotalSales($start, $end, $warehouse->id);
            $warehouses_report[] = array(
                'warehouse' => $warehouse,
                'total_purchases' => $total_purchases,
                'total_sales' => $total_sales,
                );
        }
        $this->data['warehouses_report'] = $warehouses_report;

        $html = $this->load->view($this->theme . 'reports/profit_loss_pdf', $this->data, true);
        $name = lang("profit_loss") . "-" . str_replace(array('-', ' ', ':'), '_', $this->data['start']) . "-" . str_replace(array('-', ' ', ':'), '_', $this->data['end']) . ".pdf";
        $this->sma->generate_pdf($html, $name, false, false, false, false, false, 'L');
    }

    

    public function expenses($id = null)
    {
        $this->sma->checkPermissions();
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['users'] = $this->reports_model->getStaff();
        $this->data['categories'] = $this->reports_model->getExpenseCategories();
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => site_url('reports'), 'page' => lang('reports')), array('link' => '#', 'page' => lang('expenses')));
        $meta = array('page_title' => lang('expenses'), 'bc' => $bc);
        $this->page_construct('reports/expenses', $meta, $this->data);
    }

    public function getExpensesReport($pdf = NULL, $xls = NULL)
    {
        $this->sma->checkPermissions('expenses');

        $reference_no = $this->input->get('reference_no') ? $this->input->get('reference_no') : NULL;
        $category = $this->input->get('category') ? $this->input->get('category') : NULL;
        $note = $this->input->get('note') ? $this->input->get('note') : NULL;
        $user = $this->input->get('user') ? $this->input->get('user') : NULL;
        $start_date = $this->input->get('start_date') ? $this->input->get('start_date') : NULL;
        $end_date = $this->input->get('end_date') ? $this->input->get('end_date') : NULL;

        if ($start_date) {
            $start_date = $this->sma->fld($start_date);
            $end_date = $this->sma->fld($end_date);
        }

        if ($pdf || $xls) {

            $this->db
                ->select("date, reference, {$this->db->dbprefix('expense_categories')}.name as category, amount, note, CONCAT({$this->db->dbprefix('users')}.first_name, ' ', {$this->db->dbprefix('users')}.last_name) as user, attachment, {$this->db->dbprefix('expenses')}.id as id", false)
            ->from('expenses')
            ->join('users', 'users.id=expenses.created_by', 'left')
            ->join('expense_categories', 'expense_categories.id=expenses.category_id', 'left')
            ->group_by('expenses.id');

            if (!$this->Owner && !$this->Admin && !$this->session->userdata('view_right')) {
                $this->db->where('created_by', $this->session->userdata('user_id'));
            }

            if ($note) {
                $this->db->like('note', $note, 'both');
            }
            if ($reference_no) {
                $this->db->like('reference', $reference_no, 'both');
            }
            if ($category) {
                $this->db->where('category_id', $category);
            }
            if ($user) {
                $this->db->where('created_by', $user);
            }
            if ($start_date) {
                $this->db->where('date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }

            $q = $this->db->get();
            if ($q->num_rows() > 0) {
                foreach (($q->result()) as $row) {
                    $data[] = $row;
                }
            } else {
                $data = NULL;
            }

            if (!empty($data)) {

                $this->load->library('excel');
                $this->excel->setActiveSheetIndex(0);
                $this->excel->getActiveSheet()->setTitle(lang('expenses_report'));
                $this->excel->getActiveSheet()->SetCellValue('A1', lang('date'));
                $this->excel->getActiveSheet()->SetCellValue('B1', lang('reference_no'));
                $this->excel->getActiveSheet()->SetCellValue('C1', lang('category'));
                $this->excel->getActiveSheet()->SetCellValue('D1', lang('amount'));
                $this->excel->getActiveSheet()->SetCellValue('E1', lang('note'));
                $this->excel->getActiveSheet()->SetCellValue('F1', lang('created_by'));

                $row = 2; $total = 0;
                foreach ($data as $data_row) {
                    $this->excel->getActiveSheet()->SetCellValue('A' . $row, $this->sma->hrld($data_row->date));
                    $this->excel->getActiveSheet()->SetCellValue('B' . $row, $data_row->reference);
                    $this->excel->getActiveSheet()->SetCellValue('C' . $row, $data_row->category);
                    $this->excel->getActiveSheet()->SetCellValue('D' . $row, $data_row->amount);
                    $this->excel->getActiveSheet()->SetCellValue('E' . $row, $data_row->note);
                    $this->excel->getActiveSheet()->SetCellValue('F' . $row, $data_row->created_by);
                    $total += $data_row->amount;
                    $row++;
                }
                $this->excel->getActiveSheet()->getStyle("D" . $row)->getBorders()
                    ->getTop()->setBorderStyle(PHPExcel_Style_Border::BORDER_MEDIUM);
                $this->excel->getActiveSheet()->SetCellValue('D' . $row, $total);

                $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(25);
                $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(15);
                $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(35);
                $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(25);

                $filename = 'expenses_report';
                $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                if ($pdf) {
                    $styleArray = array(
                        'borders' => array(
                            'allborders' => array(
                                'style' => PHPExcel_Style_Border::BORDER_THIN
                            )
                        )
                    );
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
                    //$this->excel->getActiveSheet()->getStyle('C2:C' . $row)->getAlignment()->setWrapText(true);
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

        } else {

            $this->load->library('datatables');
            $this->datatables
            ->select("DATE_FORMAT(date, '%Y-%m-%d %T') as date, reference, {$this->db->dbprefix('expense_categories')}.name as category, amount, note, CONCAT({$this->db->dbprefix('users')}.first_name, ' ', {$this->db->dbprefix('users')}.last_name) as user, attachment, {$this->db->dbprefix('expenses')}.id as id", false)
            ->from('expenses')
            ->join('users', 'users.id=expenses.created_by', 'left')
            ->join('expense_categories', 'expense_categories.id=expenses.category_id', 'left')
            ->group_by('expenses.id');

            if (!$this->Owner && !$this->Admin && !$this->session->userdata('view_right')) {
                $this->datatables->where('created_by', $this->session->userdata('user_id'));
            }

            if ($note) {
                $this->datatables->like('note', $note, 'both');
            }
            if ($reference_no) {
                $this->datatables->like('reference', $reference_no, 'both');
            }
            if ($category) {
                $this->datatables->where('category_id', $category);
            }
            if ($user) {
                $this->datatables->where('created_by', $user);
            }
            if ($start_date) {
                $this->datatables->where('date BETWEEN "' . $start_date . '" and "' . $end_date . '"');
            }

            echo $this->datatables->generate();
        }
    }

    public function income_expenditure()
    {
        $from_date = $this->input->get('rf');
        $to_date = $this->input->get('rt');

        if(empty($from_date))
        {
            if ( date('m') > 3 ) {
                $from_date = (date('Y') -1) .'-04-01';
                $to_date = date('Y') . '-03-31';
            }
            else {
                $from_date = (date('Y') -2) .'-04-01';
                $to_date = (date('Y') -1) . '-03-31';
            }
        }

        $to_date2 = date_create($from_date);
        date_modify($to_date2,'-1 days');
        $to_date2 = date_format($to_date2,"Y-m-d");
        
        $from_date2 = date_create($to_date2);
        $days_interval = date_diff(date_create($to_date),date_create($from_date))->format("%R$a");
        date_modify($from_date2, ($days_interval + 1) . " days");
        $from_date2 = date_format($from_date2,"Y-m-d");
        //var_dump($from_date,$to_date,$from_date2,$to_date2);die();

        if($this->input->get('rf') != null)
        {
            $this->data['incomes'] = $this->Ledger_model->getLedgerTotalForClassification('income',$from_date,$to_date,$from_date2,$to_date2,1);
            $this->data['expenses'] = $this->Ledger_model->getLedgerTotalForClassification('expenditure',$from_date,$to_date,$from_date2,$to_date2,1);
        }
       

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;
        $this->data['from_date2'] = $from_date2;
        $this->data['to_date2'] = $to_date2;
        $this->data['daterange'] = date($this->dateFormats['php_sdate'],strtotime($from_date)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date));
        $this->data['daterange2'] = date($this->dateFormats['php_sdate'],strtotime($from_date2)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date2));

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Income & Expenditure'));
        $meta = array('page_title' => 'Income & Expenditure', 'bc' => $bc);
        $this->page_construct('reports/income_expenditure', $meta, $this->data);
    }

    public function receipts_payments()
    {
        $from_date = $this->input->get('rf');
        $to_date = $this->input->get('rt');

        if(empty($from_date))
        {
            if ( date('m') > 3 ) {
                $from_date = (date('Y') -1) .'-04-01';
                $to_date = date('Y') . '-03-31';
            }
            else {
                $from_date = (date('Y') -2) .'-04-01';
                $to_date = (date('Y') -1) . '-03-31';
            }
        }

        $to_date2 = date_create($from_date);
        date_modify($to_date2,'-1 days');
        $to_date2 = date_format($to_date2,"Y-m-d");
        
        $from_date2 = date_create($to_date2);
        $days_interval = date_diff(date_create($to_date),date_create($from_date))->format("%R$a");
        date_modify($from_date2, ($days_interval + 1) . " days");
        $from_date2 = date_format($from_date2,"Y-m-d");
        //var_dump($from_date,$to_date,$from_date2,$to_date2);die();

        if($this->input->get('rf') != null)
        {
            $this->data['incomes'] = $this->Ledger_model->getLedgerTotalForGroup('DIRECT INCOME',$from_date,$to_date,$from_date2,$to_date2,1);
            $this->data['expenses'] = $this->Ledger_model->getLedgerTotalForGroup('DIRECT EXPENDITURE',$from_date,$to_date,$from_date2,$to_date2,1);

            $this->data["cash_from_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$from_date,1);
            $this->data["cash_from_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$from_date2,1);
            $this->data["cash_to_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$to_date,1);
            $this->data["cash_to_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$to_date2,1);

            $this->data["bank_from_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$from_date,1);
            $this->data["bank_to_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$to_date,1);
            $this->data["bank_from_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$from_date2,1);
            $this->data["bank_to_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$to_date2,1);
            //var_dump($this->data);die();
        }
       

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;
        $this->data['from_date2'] = $from_date2;
        $this->data['to_date2'] = $to_date2;
        $this->data['daterange'] = date($this->dateFormats['php_sdate'],strtotime($from_date)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date));
        $this->data['daterange2'] = date($this->dateFormats['php_sdate'],strtotime($from_date2)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date2));

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Receipts & Payments'));
        $meta = array('page_title' => 'Receipts & Payments', 'bc' => $bc);
        $this->page_construct('reports/receipts_payments', $meta, $this->data);
    }

    public function depreciation()
    {
        $from_date = $this->input->get('rf');
        $to_date = $this->input->get('rt');

        if(empty($from_date))
        {
            if ( date('m') > 3 ) {
                $from_date = (date('Y') -1) .'-04-01';
                $to_date = date('Y') . '-03-31';
            }
            else {
                $from_date = (date('Y') -2) .'-04-01';
                $to_date = (date('Y') -1) . '-03-31';
            }
        }

        $to_date2 = date_create($from_date);
        date_modify($to_date2,'-1 days');
        $to_date2 = date_format($to_date2,"Y-m-d");
        
        $from_date2 = date_create($to_date2);
        $days_interval = date_diff(date_create($to_date),date_create($from_date))->format("%R$a");
        date_modify($from_date2, ($days_interval + 1) . " days");
        $from_date2 = date_format($from_date2,"Y-m-d");
        //var_dump($from_date,$to_date,$from_date2,$to_date2);die();

        if($this->input->get('rf') != null)
        {
            $this->data['depreciations'] = $this->Ledger_model->getDepreciation($from_date,$to_date,$from_date2,$to_date2);
            
            
        }
       

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;
        $this->data['from_date2'] = $from_date2;
        $this->data['to_date2'] = $to_date2;
        $this->data['daterange'] = date($this->dateFormats['php_sdate'],strtotime($from_date)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date));
        $this->data['daterange2'] = date($this->dateFormats['php_sdate'],strtotime($from_date2)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date2));

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Depreciation'));
        $meta = array('page_title' => 'Depreciation', 'bc' => $bc);
        $this->page_construct('reports/depreciation', $meta, $this->data);
    }

    public function balance_sheet()
    {
        $from_date = $this->input->get('rf');
        $to_date = $this->input->get('rt');

        if(empty($from_date))
        {
            if ( date('m') > 3 ) {
                $from_date = (date('Y') -1) .'-04-01';
                $to_date = date('Y') . '-03-31';
            }
            else {
                $from_date = (date('Y') -2) .'-04-01';
                $to_date = (date('Y') -1) . '-03-31';
            }
        }

        $to_date2 = date_create($from_date);
        date_modify($to_date2,'-1 days');
        $to_date2 = date_format($to_date2,"Y-m-d");
        
        $from_date2 = date_create($to_date2);
        $days_interval = date_diff(date_create($to_date),date_create($from_date))->format("%R$a");
        date_modify($from_date2, ($days_interval + 1) . " days");
        $from_date2 = date_format($from_date2,"Y-m-d");
        //var_dump($from_date,$to_date,$from_date2,$to_date2);die();

        if($this->input->get('rf') != null)
        {
            $this->data['funds1'] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CAPITAL GROUP / GENERAL FUND GROUP',$to_date,1);
            $this->data['funds2'] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CAPITAL GROUP / GENERAL FUND GROUP',$to_date2,1);
            $this->data['ie'] = $this->reports_model->getIncomeExpenditure($from_date,$to_date,$from_date2,$to_date2);
            $this->data['liabilities'] = $this->Ledger_model->getLedgerTotalForClassification('liabilities',$from_date,$to_date,$from_date2,$to_date2,1);
            //$this->data['depreciations'] = $this->Ledger_model->getDepreciation($from_date,$to_date,$from_date2,$to_date2);
            $this->data['net_block'] = $this->Ledger_model->getFixedAssetNetBlockValue($from_date,$to_date,$from_date2,$to_date2);
             $this->data["cash_from_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$from_date,1);
            $this->data["cash_from_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$from_date2,1);
            $this->data["cash_to_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$to_date,1);
            $this->data["cash_to_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('CASH',$to_date2,1);

            $this->data["bank_from_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$from_date,1);
            $this->data["bank_to_date1"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$to_date,1);
            $this->data["bank_from_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$from_date2,1);
            $this->data["bank_to_date2"] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('BANK ACCOUNTS',$to_date2,1);
            $this->data['loans1'] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('LOANS & ADVANCES',$to_date,1);
            $this->data['loans2'] = $this->Ledger_model->asOnDateBalanceOfLedgerUnderGroup('LOANS & ADVANCES',$to_date2,1);
            $this->data['loans_add'] = $this->Ledger_model->getLedgerTotalForGroup('LOANS & ADVANCES',$from_date,$to_date,$from_date2,$to_date2,1);
        }
       

        $this->data['from_date'] = $from_date;
        $this->data['to_date'] = $to_date;
        $this->data['from_date2'] = $from_date2;
        $this->data['to_date2'] = $to_date2;
        $this->data['daterange'] = date($this->dateFormats['php_sdate'],strtotime($from_date)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date));
        $this->data['daterange2'] = date($this->dateFormats['php_sdate'],strtotime($from_date2)) . ' - ' . date($this->dateFormats['php_sdate'],strtotime($to_date2));

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        
        $bc = array(array('link' => base_url(), 'page' => lang('home')), array('link' => '#', 'page' => 'Balance Sheet'));
        $meta = array('page_title' => 'Balance Sheet', 'bc' => $bc);
        $this->page_construct('reports/balance_sheet', $meta, $this->data);
    }
}
