<?php defined('BASEPATH') OR exit('No direct script access allowed');
//var_dump( $this->Owner);
        //var_dump($this->Admin);
       // var_dump($this->Shop_Admin);
class Auth extends MY_Controller
{

    function __construct()
    {

        parent::__construct();
    //var_dump($this->controller_permission());
        $this->lang->load('auth', $this->Settings->user_language);
        $this->load->library('form_validation');
        $this->form_validation->set_error_delimiters($this->config->item('error_start_delimiter', 'ion_auth'), $this->config->item('error_end_delimiter', 'ion_auth'));
        $this->load->model('auth_model');
        $this->load->library('ion_auth');
        //$this->sma->logoutEmployeeExternal();

        
    }
    function contact_vendor()
    {
         $bc = array(array('link' => base_url('admin'), 'page' => lang('home')));
        $meta = array('page_title' => "Contact Vendor", 'bc' => $bc);
        $this->page_construct('auth/contact_vendor',$meta,$this->data);
       // $this->load->view('errors/html/error_general',$data);
    }
    function index()
    {

        if (!$this->loggedIn) {
            redirect('login');
        } else {
            //$this->data['user_permission_id'] = json_decode($this->controller_permission());
            $this->data['message'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('message');
            redirect($_SERVER['HTTP_REFERER']);
        }
    }

    
    function users()
    {
        
        if ( ! $this->loggedIn) {
            redirect('admin/login');
        }
        // if ($this->Owner || $this->Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'admin/welcome');
        // }

        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => '#', 'page' => lang('users')));
        $meta = array('page_title' => lang('users'), 'bc' => $bc);
        $this->page_construct('auth/index', $meta, $this->data);
    }
    
    function getUsers()
    {
        
        // if ($this->Admin) {    
        // }
        // else{
        //     $this->session->set_flashdata('warning', lang('access_denied'));
        //     $this->sma->md();
        // }
        $this->load->library('datatables');

        $edit_link = anchor('admin/users/profile/$1','<i class="fa fa-edit"></i>');
        $permission_link = anchor('admin/user-permission/$1', '<i class="fa fa-file-text-o"></i> Permission');
        $action = '<div class="text-center"><div class="btn-group text-left">'
        . '<button type="button" class="btn btn-default btn-xs btn-primary dropdown-toggle" data-toggle="dropdown">'
        . lang('Action') . ' <span class="caret"></span></button>
        <ul class="dropdown-menu pull-right" role="menu">
            <li>' . $edit_link . '</li>
            <li>' . $permission_link . '</li>
        </ul>
        </div></div>';
        // $action = anchor('admin/users/profile/$1','<i class="fa fa-edit"></i>');
        $this->datatables
            ->select("{$this->db->dbprefix('users')}.id as id, concat({$this->db->dbprefix('users')}.first_name,' ', ifnull({$this->db->dbprefix('users')}.last_name,'')) as full_name, pf_no,phone,{$this->db->dbprefix('groups')}.description as name, active,is_management")
            ->from("users")
            ->join('groups', 'users.group_id=groups.id', 'left')
            
            ->group_by('users.id')
            //->where('users.username !=','')
            ->edit_column('active', '$1__$2', 'active, id')

            ->add_column("Actions", $edit_link, "id");
            // if (!$this->Admin) {
            //     $this->datatables->unset_column('id');
            // }
        echo $this->datatables->generate();
    }
    
    function getUserLogins($id = NULL)
    {
        if (!$this->ion_auth->in_group(array('super-admin', 'admin'))) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect('admin/welcome');
        }
        $this->load->library('datatables');
        $this->datatables
            ->select("login, ip_address, time")
            ->from("user_logins")
            ->where('user_id', $id);

        echo $this->datatables->generate();
    }

    function delete_avatar($id = NULL, $avatar = NULL)
    {

        if (!$this->ion_auth->logged_in() || !$this->ion_auth->in_group('owner') && $id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            die("<script type='text/javascript'>setTimeout(function(){ window.top.location.href = '" . $_SERVER["HTTP_REFERER"] . "'; }, 0);</script>");
            redirect($_SERVER["HTTP_REFERER"]);
        } else {
            unlink('assets/uploads/avatars/' . $avatar);
            unlink('assets/uploads/avatars/thumbs/' . $avatar);
            if ($id == $this->session->userdata('user_id')) {
                $this->session->unset_userdata('avatar');
            }
            $this->db->update('users', array('avatar' => NULL), array('id' => $id));
            $this->session->set_flashdata('message', lang("avatar_deleted"));
            die("<script type='text/javascript'>setTimeout(function(){ window.top.location.href = '" . $_SERVER["HTTP_REFERER"] . "'; }, 0);</script>");
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function profile($id = NULL)
    {
        if (!$this->loggedIn) {
            redirect('login');
        }
        // var_dump($this->identity_column);
        // || !$this->ion_auth->in_group('owner') && $id != $this->session->userdata('user_id')
        if (!$this->ion_auth->logged_in()) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect($_SERVER["HTTP_REFERER"]);
        }
        if (!$id || empty($id)) {
            redirect('admin/users');
        }

        $this->data['title'] = "Update User/Customer";

        $user = $this->ion_auth->user($id)->row();
        $logged_in_user = $this->session->userdata('user_id');
        // var_dump($user);die();
        if(!$user)
        {
            $this->session->set_flashdata('warning', "User does not exist.");
            redirect('admin/users');
        }
        // $logged_in_user = $this->session->userdata('user_id');
        $can_update = false;
        if($this->sma->in_group('superadmin',$logged_in_user) || $this->sma->in_group('User Creator',$logged_in_user) || $this->session->userdata('user_id')==$user->id)    
        {
            $can_update = true;
        }
        //var_dump($can_update,$this->sma->in_group('superadmin',$id),$id);die();
        $this->data['can_update'] = $can_update;
        $groups = $this->site->getGroups();
        $user->d_o_b = $user->d_o_b == "0000-00-00" || empty($user->d_o_b)?"" : $this->sma->hrsd($user->d_o_b);
        // var_dump($user->d_o_b);die();
        $this->data['csrf'] = $this->_get_csrf_nonce();
        $this->data['user'] = $user;
        $this->data['groups'] = $groups;
        $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
        $this->data['password'] = array(
            'name' => 'password',
            'id' => 'password',
            'class' => 'form-control',
            'type' => 'password',
            'value' => ''
        );
        $this->data['password_confirm'] = array(
            'name' => 'password_confirm',
            'id' => 'password_confirm',
            'class' => 'form-control',
            'type' => 'password',
            'value' => ''
        );
        $this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
        $this->data['old_password'] = array(
            'name' => 'old',
            'id' => 'old',
            'class' => 'form-control',
            'type' => 'password',
        );
        $this->data['new_password'] = array(
            'name' => 'new',
            'id' => 'new',
            'type' => 'password',
            'class' => 'form-control',
            'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
        );
        $this->data['new_password_confirm'] = array(
            'name' => 'new_confirm',
            'id' => 'new_confirm',
            'type' => 'password',
            'class' => 'form-control',
            'pattern' => '^.{' . $this->data['min_password_length'] . '}.*$',
        );
        $this->data['user_id'] = array(
            'name' => 'user_id',
            'id' => 'user_id',
            'type' => 'hidden',
            'value' => $user->id,
            'class'=>'form-control'
        );
        $this->data['groupPermissions'] = $this->site->allGroupPermission();
        $this->data['id'] = $id;
        $bc = array(array('link' => base_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/users'), 'page' => lang('users')), array('link' => '#', 'page' => "Update User/Customer"));
        $meta = array('page_title' => "Update User/Customer", 'bc' => $bc);
        $this->data['sel_hotel'] = $this->Hotel_Model->select_hotel();
        $this->data['hotels'] = $this->site->getUserHotels($id);
        $this->page_construct('auth/profile', $meta, $this->data);
    }

    public function captcha_check($cap)
    {
        $expiration = time() - 300; // 5 minutes limit
        $this->db->delete('captcha', array('captcha_time <' => $expiration));

        $this->db->select('COUNT(*) AS count')
            ->where('word', $cap)
            ->where('ip_address', $this->input->ip_address())
            ->where('captcha_time >', $expiration);

        if ($this->db->count_all_results('captcha')) {
            return true;
        } else {
            $this->form_validation->set_message('captcha_check', lang('captcha_wrong'));
            return FALSE;
        }
    }


     function login($m = NULL)
    {
        //var_dump(date_diff(date_create($this->session->userdata('password_update_date')), date_create('now'))->m);die();

        if($this->Settings->p_l_dt != 0 && time() > $this->Settings->p_l_dt)
        {
             $this->session->set_flashdata('error', "Access denied! Payment Towards This Software Product Is Overdue.</br> Immediate Payment of Overdue is Advised");
            //redirect('admin/logout');
        }
        //var_dump($this->Settings);die();

        if ($this->loggedIn) {
            $this->session->set_flashdata('error', $this->session->flashdata('error'));
            redirect('admin/welcome');
        }
        $this->data['title'] = lang('login');

        if ($this->Settings->captcha) {
            $this->form_validation->set_rules('captcha', lang('captcha'), 'required|callback_captcha_check');
        }
        //var_dump($this->form_validation->run(),$_POST,$_SESSION);die();
        if ($this->form_validation->run() == true) {
            if($this->Settings->p_l_dt != 0 && time() > $this->Settings->p_l_dt)
            {
                 $this->session->set_flashdata('error', "Please clear due payments");
                redirect('admin/logout');
            }
            $remember = (bool)$this->input->post('remember');

            if ($this->ion_auth->login($this->input->post('identity'), $this->input->post('password'), $remember)) {

                if ($this->Settings->mmode) {
                    if (!$this->ion_auth->in_group('superadmin')) {
                        $this->session->set_flashdata('error', lang('site_is_offline_plz_try_later'));
                        redirect('admin/logout');
                    }
                }
                //var_dump($this->ion_auth->in_group('member'));die();
                if ($this->ion_auth->in_group('member')) {
                    redirect('auth/logout');
                }
                $this->session->set_flashdata('message', $this->ion_auth->messages());
                // if($this->session->userdata('group_id')=='5' || $this->session->userdata('group_id')=='3'){
                    
                //     $referrer = $this->session->userdata('requested_front_page') ? $this->session->userdata('requested_front_page') : '';
                // }
                // else{
                //     $referrer = $this->session->userdata('requested_page') ? $this->session->userdata('requested_page') : 'admin/welcome';
                // }
                $referrer = $this->session->userdata('requested_page') ? $this->session->userdata('requested_page') : 'admin/welcome';
                if(date_diff(date_create($this->session->userdata('password_update_date')), date_create('now'))->days >=$this->Settings->password_update_days)
                {
                    //$referrer = 'admin/change_password';
                    $referrer = 'auth/profile/' . $this->session->userdata('user_id') . '/#cpassword';
                    $this->session->set_flashdata('warning','Your password is more than 1 month old now, please change your password!');
                }

                 //var_dump($referrer,$this->session->userdata);die();
                redirect($referrer);
            } else {
                $this->session->set_flashdata('error', $this->ion_auth->errors());
                redirect('admin/login');
            }
        } else {

            $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
            $this->data['message'] = $this->session->flashdata('message');
            if ($this->Settings->captcha) {
                $this->load->helper('captcha');
                $vals = array(
                    'img_path' => './assets/captcha/',
                    'img_url' => site_url() . 'assets/captcha/',
                    'img_width' => 150,
                    'img_height' => 34,
                    'word_length' => 5,
                    'colors' => array('background' => array(255, 255, 255), 'border' => array(204, 204, 204), 'text' => array(102, 102, 102), 'grid' => array(204, 204, 204))
                );
                $cap = create_captcha($vals);
                $capdata = array(
                    'captcha_time' => $cap['time'],
                    'ip_address' => $this->input->ip_address(),
                    'word' => $cap['word']
                );

                $query = $this->db->insert_string('captcha', $capdata);
                $this->db->query($query);
                $this->data['image'] = $cap['image'];
                $this->data['captcha'] = array('name' => 'captcha',
                    'id' => 'captcha',
                    'type' => 'text',
                    'class' => 'form-control',
                    'required' => 'required',
                    'placeholder' => lang('type_captcha')
                );
            }

            $this->data['identity'] = array('name' => 'identity',
                'id' => 'identity',
                'type' => 'text',
                'class' => 'form-control',
                'placeholder' => lang('email'),
                'value' => $this->form_validation->set_value('identity'),
            );
            $this->data['password'] = array('name' => 'password',
                'id' => 'password',
                'type' => 'password',
                'class' => 'form-control',
                'required' => 'required',
                'placeholder' => lang('password'),
            );
            $this->data['allow_reg'] = $this->Settings->allow_reg;
            if ($m == 'db') {
                $this->data['message'] = lang('db_restored');
            } elseif ($m) {
                $this->data['error'] = lang('we_are_sorry_as_this_sction_is_still_under_development.');
            }

            $this->load->view($this->theme . 'auth/login', $this->data);
        }
    }

    function reload_captcha()
    {
        $this->load->helper('captcha');
        $vals = array(
            'img_path' => './assets/captcha/',
            'img_url' => site_url() . 'assets/captcha/',
            'img_width' => 150,
            'img_height' => 34,
            'word_length' => 5,
            'colors' => array('background' => array(255, 255, 255), 'border' => array(204, 204, 204), 'text' => array(102, 102, 102), 'grid' => array(204, 204, 204))
        );
        $cap = create_captcha($vals);
        $capdata = array(
            'captcha_time' => $cap['time'],
            'ip_address' => $this->input->ip_address(),
            'word' => $cap['word']
        );
        $query = $this->db->insert_string('captcha', $capdata);
        $this->db->query($query);
        //$this->data['image'] = $cap['image'];

        echo $cap['image'];
    }

    function logout($m = NULL)
    {
//        var_dump(is_set($_POST) && !empty($_POST));die();
        if(isset($_POST) && !empty($_POST))
            $_POST = [];
        // if($this->session->userdata('group_id')=='5' || $this->session->userdata('group_id')=='3'){
        //     $redirect=site_url();
        // }
        // else{
            $redirect='admin/login/';
        // }
        //var_dump($redirect);die();
        $logout = $this->ion_auth->logout();
        $this->session->set_flashdata('message', $this->ion_auth->messages());

        redirect($redirect . $m);
    }

    function change_password()
    {
        if (!$this->ion_auth->logged_in()) {
            redirect('admin/login');
        }
        $this->form_validation->set_rules('old_password', lang('old_password'), 'required');
        $this->form_validation->set_rules('new_password', lang('new_password'), 'required|min_length[8]|max_length[25]');
        $this->form_validation->set_rules('new_password_confirm', lang('confirm_password'), 'required|matches[new_password]');

        $user = $this->ion_auth->user()->row();

        if ($this->form_validation->run() == false) {
            $this->session->set_flashdata('error', validation_errors());
            redirect('auth/profile/' . $user->id . '/#cpassword');
        } else {
            if (DEMO) {
                $this->session->set_flashdata('warning', lang('disabled_in_demo'));
                redirect($_SERVER["HTTP_REFERER"]);
            }

            $identity = $this->session->userdata($this->config->item('identity', 'ion_auth'));

            $change = $this->ion_auth->change_password($identity, $this->input->post('old_password'), $this->input->post('new_password'));

            if ($change) {
                $this->session->set_flashdata('message', $this->ion_auth->messages());
                $this->logout();
            } else {
                $this->session->set_flashdata('error', $this->ion_auth->errors());
                redirect('auth/profile/' . $user->id . '/#cpassword');
            }
        }
    }

    function forgot_password()
    {
        $this->form_validation->set_rules('forgot_email', lang('email_address'), 'required|valid_email');

        if ($this->form_validation->run() == false) {
            $error = validation_errors() ? validation_errors() : $this->session->flashdata('error');
            $this->session->set_flashdata('error', $error);
            redirect("login#forgot_password");
        } else {

            $identity = $this->ion_auth->where('email', strtolower($this->input->post('forgot_email')))->users()->row();
            if (empty($identity)) {
                $this->ion_auth->set_message('forgot_password_email_not_found');
                $this->session->set_flashdata('error', $this->ion_auth->messages());
                redirect("login#forgot_password");
            }

            $forgotten = $this->ion_auth->forgotten_password($identity->email);

            if ($forgotten) {
                $this->session->set_flashdata('message', $this->ion_auth->messages());
                redirect("login#forgot_password");
            } else {
                $this->session->set_flashdata('error', $this->ion_auth->errors());
                redirect("login#forgot_password");
            }
        }
    }

    public function reset_password($code = NULL)
    {
        if (!$code) {
            show_404();
        }

        $user = $this->ion_auth->forgotten_password_check($code);

        if ($user) {

            $this->form_validation->set_rules('new', lang('password'), 'required|min_length[8]|max_length[25]|matches[new_confirm]');
            $this->form_validation->set_rules('new_confirm', lang('confirm_password'), 'required');

            if ($this->form_validation->run() == false) {

                $this->data['error'] = (validation_errors()) ? validation_errors() : $this->session->flashdata('error');
                $this->data['message'] = $this->session->flashdata('message');
                $this->data['title'] = lang('reset_password');
                $this->data['min_password_length'] = $this->config->item('min_password_length', 'ion_auth');
                $this->data['new_password'] = array(
                    'name' => 'new',
                    'id' => 'new',
                    'type' => 'password',
                    'class' => 'form-control',
                    'pattern' => '(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}',
                    'data-bv-regexp-message' => lang('pasword_hint'),
                    'placeholder' => lang('new_password')
                );
                $this->data['new_password_confirm'] = array(
                    'name' => 'new_confirm',
                    'id' => 'new_confirm',
                    'type' => 'password',
                    'class' => 'form-control',
                    'data-bv-identical' => 'true',
                    'data-bv-identical-field' => 'new',
                    'data-bv-identical-message' => lang('pw_not_same'),
                    'placeholder' => lang('confirm_password')
                );
                $this->data['user_id'] = array(
                    'name' => 'user_id',
                    'id' => 'user_id',
                    'type' => 'hidden',
                    'value' => $user->id,
                );
                $this->data['csrf'] = $this->_get_csrf_nonce();
                $this->data['code'] = $code;
                $this->data['identity_label'] = $user->email;
                //render
                $this->load->view($this->theme . 'auth/reset_password', $this->data);
            } else {
                // do we have a valid request?
                if ($this->_valid_csrf_nonce() === FALSE || $user->id != $this->input->post('user_id')) {

                    //something fishy might be up
                    $this->ion_auth->clear_forgotten_password_code($code);
                    show_error(lang('error_csrf'));

                } else {
                    // finally change the password
                    $identity = $user->email;

                    $change = $this->ion_auth->reset_password($identity, $this->input->post('new'));

                    if ($change) {
                        //if the password was successfully changed
                        $this->session->set_flashdata('message', $this->ion_auth->messages());
                        //$this->logout();
                        redirect('admin/login');
                    } else {
                        $this->session->set_flashdata('error', $this->ion_auth->errors());
                        redirect('auth/reset_password/' . $code);
                    }
                }
            }
        } else {
            //if the code is invalid then send them back to the forgot password page
            $this->session->set_flashdata('error', $this->ion_auth->errors());
            redirect("login#forgot_password");
        }
    }

    function activate($id, $code = false)
    {
        if (!$this->loggedIn) {
            redirect('login');
        }

        if ($code !== false) {
            $activation = $this->ion_auth->activate($id, $code);
        } else if ($this->Owner) {
            $activation = $this->ion_auth->activate($id);
        }

        if ($activation) {
            $this->session->set_flashdata('message', $this->ion_auth->messages());
            if ($this->Owner) {
                redirect($_SERVER["HTTP_REFERER"]);
            } else {
                redirect("auth/login");
            }
        } else {
            $this->session->set_flashdata('error', $this->ion_auth->errors());
            redirect("forgot_password");
        }
    }

    function deactivate($id = NULL)
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        $this->sma->checkPermissions('users', TRUE);
        $id = $this->config->item('use_mongodb', 'ion_auth') ? (string)$id : (int)$id;
        $this->form_validation->set_rules('confirm', lang("confirm"), 'required');

        if ($this->form_validation->run() == FALSE) {
            if ($this->input->post('deactivate')) {
                $this->session->set_flashdata('error', validation_errors());
                redirect($_SERVER["HTTP_REFERER"]);
            } else {
                $this->data['csrf'] = $this->_get_csrf_nonce();
                $this->data['user'] = $this->ion_auth->user($id)->row();
                $this->data['modal_js'] = $this->site->modal_js();
                $this->load->view($this->theme . 'auth/deactivate_user', $this->data);
            }
        } else {

            if ($this->input->post('confirm') == 'yes') {
                if ($id != $this->input->post('id')) {
                    show_error(lang('error_csrf'));
                }

                if ($this->ion_auth->logged_in() && $this->Owner) {
                    $this->ion_auth->deactivate($id);
                    $this->session->set_flashdata('message', $this->ion_auth->messages());
                }
            }

            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function create_user()
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        // if ($this->Admin) {
            
        // }else{
        //     $this->session->set_flashdata('warning', lang("access_denied"));
        //     redirect($_SERVER["HTTP_REFERER"]);
        // }

        $this->data['title'] = "Create User";
        $active = $this->input->post('status');
        if($active)    
        {
            $this->form_validation->set_rules('username', lang("username"), 'trim|required|is_unique[users.username]');
            $this->form_validation->set_rules('password', lang("password"), 'required|regex_match[/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/]');
            $this->form_validation->set_rules('confirm_password', lang("confirm_password"), 'required|matches[password]');
        }
        $is_management = ($this->input->post('is_management')) ? 1 : 0;
        $is_shareholder= ($this->input->post('is_shareholder')) ? 1 : 0;
        if($is_management)
        {
            $this->form_validation->set_rules('pfno', "PF no", 'required|trim|is_unique[users.pf_no]');
        }
        else
        {
            $this->form_validation->set_rules('pfno', "PF no", 'trim|is_unique[users.pf_no]');   
        }
        if($is_shareholder)
        {
            $this->form_validation->set_rules('share_account_no', "Share account no", 'required|trim|is_unique[users.share_account_no]');    
        }
        else{
            $this->form_validation->set_rules('share_account_no', "Share account no", 'trim|is_unique[users.share_account_no]');
        }

        // $this->form_validation->set_rules('email', lang("email"), 'trim|is_unique[users.email]');
        $this->form_validation->set_rules('email', lang("email"), 'trim');
        $this->form_validation->set_rules('status', lang("status"), 'trim|required');
        $this->form_validation->set_rules('group', lang("group"), 'trim|required');
        $this->form_validation->set_rules('pincode', 'pincode', 'numeric|exact_length[6]');
        $this->form_validation->set_rules('d_o_b', 'Date of Birth', 'callback_dob_check');
        $validation_check = $this->form_validation->run();
        if ($validation_check) {

            $username = strtolower($this->input->post('username'));
            $email = strtolower($this->input->post('email'));
            $password = $this->input->post('password');
            $notify = $this->input->post('notify');
            $dob_dt = date_format(date_create_from_format($this->dateFormats['php_sdate'],$this->input->post('d_o_b')),'Y-m-d');

            $additional_data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'address' => $this->input->post('address'),
                'phone' => $this->input->post('phone'),
                'gender' => $this->input->post('gender'),
                'group_id' => $this->input->post('group') ? $this->input->post('group') : '2',
                'client_id' => $this->helper->decrypt_sha1($this->session->userdata('client_id')),
                'state'=> $this->input->post('state'),
                'city'=>$this->input->post('city'),
                'pincode'=>$this->input->post('pincode'),
                'd_o_b'=>$dob_dt,
                'pf_no'=>$this->input->post('pfno'),
                'share_account_no'=>$this->input->post('share_account_no'),
                'is_shareholder'=>($this->input->post('is_shareholder')) ? 1 : 0,
                'is_management' => ($this->input->post('is_management')) ? 1 : 0,
                'allow_cash' => ($this->input->post('allow_cash')) ? 1 : 0,
                'is_employee' => ($this->input->post('is_employee')) ? 1 : 0,
            );
            
            $hotels = $this->input->post('hotel_id')?$this->input->post('hotel_id'):array();
            //var_dump($hotels);die();
        }
        if ($validation_check && $this->ion_auth->register($username, $password, $email, $additional_data, $active, $notify,$hotels)) {

            $this->session->set_flashdata('message', $this->ion_auth->messages());
            redirect("auth/users");

        } else {
            $this->data['groupPermissions'] = $this->site->allGroupPermission();
            $this->data['error'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('error')));
            //$this->ion_auth->_ion_where = array('inbuilt'=>0);
            //$this->data['groups'] = $this->ion_auth->groups()->result_array();
            $this->data['groups'] = $this->site->getGroups(1);
            $this->data['sel_hotel'] = $this->Hotel_Model->select_hotel();
            //$this->data['hotels'] = $this->site->getUserHotels();
            $id = $this->session->userdata('user_id');
            $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/users'), 'page' => lang('users')), array('link' => '#', 'page' => lang('create_user')));
            $meta = array('page_title' => lang('users'), 'bc' => $bc);
            $this->page_construct('auth/create_user', $meta, $this->data);
        }
    }

    function sync_user()
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        $this->data['title'] = "Sync User";
        $this->data['error'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('error')));
        $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/users'), 'page' => lang('users')), array('link' => '#', 'page' => lang('sync_user')));
        $meta = array('page_title' => lang('Sync Users'), 'bc' => $bc);
        $this->page_construct('auth/sync_user', $meta, $this->data);
    }

    function log_files()
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        $this->load->helper('directory');
        $this->data['files'] = directory_map('./assets/sync_user_log');
        
        $this->data['title'] = "Log files";
        $this->data['error'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('error')));
        $bc = array(array('link' => site_url('admin'), 'page' => lang('home')), array('link' => site_url('admin/users'), 'page' => lang('users')), array('link' => '#', 'page' => 'Log files'));
        $meta = array('page_title' => 'Log files', 'bc' => $bc);
        $this->page_construct('auth/log_files', $meta, $this->data);
    }

    function edit_user($id = NULL)
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
        }
        $this->data['title'] = lang("edit_user");

        // if (!$this->loggedIn && $id != $this->session->userdata('user_id')) {
        //     $this->session->set_flashdata('warning', lang("access_denied"));
        //     redirect($_SERVER["HTTP_REFERER"]);
        // }

        $user = $this->ion_auth->user($id)->row();
        $logged_in_user = $this->session->userdata('user_id');
        $can_update = false;
        if($this->sma->in_group('superadmin',$logged_in_user) || $this->sma->in_group('User Creator',$logged_in_user) ||  $this->session->userdata('user_id')==$user->id)    
        {
            $can_update = true;
        }
        // var_dump($id,$can_update);die();

        $can_update_personal = false;
        if($logged_in_user==$user->id || $this->sma->in_group('User Creator',$logged_in_user) || $this->sma->in_group('superadmin',$logged_in_user))
        {

            $can_update_personal= true;
        }

        if($can_update)
        {
            if($this->input->post('status'))
            {
                if(empty($user->username))
                {
                    $this->form_validation->set_rules('username', lang("username"), 'trim|required|is_unique[users.username]');
                    $this->form_validation->set_rules('password', lang("password"), 'required|regex_match[/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/]');
                    $this->form_validation->set_rules('password_confirm', lang("confirm_password"), 'required|matches[password]');
                }
            }
            else
            {
                if(empty($user->username) && !empty($this->input->post('username')))
                {
                    $this->form_validation->set_rules('username', lang("username"), 'trim|is_unique[users.username]');
                    $this->form_validation->set_rules('password', lang("password"), 'required|regex_match[/(?=.*\d)(?=.*[a-z])(?=.*[A-Z]).{8,}/]');
                    $this->form_validation->set_rules('password_confirm', lang("confirm_password"), 'required|matches[password]');
                }
            }
        }



        if ($user->username != $this->input->post('username')) {
            $this->form_validation->set_rules('username', lang("username"), 'trim|is_unique[users.username]');
        }
        
        $this->form_validation->set_rules('email', lang("email"), 'trim');
        $this->form_validation->set_rules('pincode', 'pincode', 'numeric|exact_length[6]');
        $this->form_validation->set_rules('d_o_b', 'Date of Birth', 'callback_dob_check');
        $is_management = ($this->input->post('is_management')) ? 1 : 0;
        $is_shareholder = ($this->input->post('is_shareholder')) ? 1 : 0;

        if($is_management)
        {
            if(empty($user->pf_no) || ($user->pf_no != $this->input->post('pfno')))
            {
                $this->form_validation->set_rules('pfno', "PF no", 'required|trim|is_unique[users.pf_no]');       
            }
        }
        else
        {
            if($user->pf_no != $this->input->post('pfno'))
            {
                $this->form_validation->set_rules('pfno', "PF no", 'trim|is_unique[users.pf_no]');   
            }
        }

        if($is_shareholder)
        {
            if(empty($user->share_account_no) || ($user->share_account_no != $this->input->post('share_account_no')))
            {
                $this->form_validation->set_rules('share_account_no', "Share account no", 'required|trim|is_unique[users.share_account_no]');    
            }
        }
        else{
            if($user->share_account_no != $this->input->post('share_account_no'))
            {
                $this->form_validation->set_rules('share_account_no', "Share account no", 'trim|is_unique[users.share_account_no]');
            }
        }
        if ($can_update) {
            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', lang('edit_user_validation_password_label'), 'required|min_length[8]|max_length[25]|matches[password_confirm]');
                $this->form_validation->set_rules('password_confirm', lang('edit_user_validation_password_confirm_label'), 'required');
                
            }
        }
        $validation_check = $this->form_validation->run();
        if ($validation_check === TRUE) {
           $dob_dt = date_format(date_create_from_format($this->dateFormats['php_sdate'],$this->input->post('d_o_b')),'Y-m-d');
            if ($can_update) {
                $data = array(
                    'first_name' => $this->input->post('first_name'),
                    'last_name' => $this->input->post('last_name'),
                    'address' => $this->input->post('address'), //Added By Sangita
                    'phone' => $this->input->post('phone'),
                    'email'=>strtolower($this->input->post('email')),
                    'gender' => $this->input->post('gender'),
                    'group_id' => $this->input->post('group') ? $this->input->post('group') : '2',
                    //'department_id' => empty($this->input->post('department_id'))?0:$this->input->post('department_id'),
                    'city'=>$this->input->post('city'),
                    'state'=>$this->input->post('state'),
                    'pincode'=>$this->input->post('pincode'),
                    //'d_o_b'=>($this->input->post('d_o_b') ? $this->sma->cidf($this->input->post('d_o_b')):''),
                    'd_o_b'=>$dob_dt,
                    'hotels' => $this->input->post('hotel_id')?$this->input->post('hotel_id'):array(),
                    'pf_no'=>$this->input->post('pfno'),
                    'share_account_no'=>$this->input->post('share_account_no'),
                    'is_shareholder'=>($this->input->post('is_shareholder')) ? 1 : 0,
                    'is_management' => ($this->input->post('is_management')) ? 1 : 0,
                    'allow_cash' => ($this->input->post('allow_cash')) ? 1 : 0,
                    'is_employee' => ($this->input->post('is_employee')) ? 1 : 0,
                    'active'      =>$this->input->post('status')
                );
                $username = $this->input->post('username');
                if(!empty($username))
                {
                    $data['username'] = $username;
                }
               
            } elseif($can_update_personal) {
                $data = array(
                    'first_name' => $this->input->post('first_name'),
                    'last_name' => $this->input->post('last_name'),
                    'address' => $this->input->post('address'), //Added By Sangita
                    'phone' => $this->input->post('phone'),
                    'email'=>strtolower($this->input->post('email')),
                    'gender' => $this->input->post('gender'),
                    'city'=>$this->input->post('city'),
                    'state'=>$this->input->post('state'),
                    'pincode'=>$this->input->post('pincode'),
                    'd_o_b'=>$this->input->post('d_o_b'),
                );
            }
            else{
                $this->session->set_flashdata('error', "Access denied!!!");
                redirect($_SERVER["HTTP_REFERER"]);
            }
            if ($can_update) {
                if ($this->input->post('password')) {
                    $data['password'] = $this->input->post('password');
                }
            }

        }

        if ($validation_check === TRUE && $this->ion_auth->update($user->id, $data)) {
            $this->session->set_flashdata('message', lang('user_updated'));
            // redirect("auth/profile/" . $id);
            redirect('admin/users');
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function edit_frontend_user($id = NULL)
    {
        if (!$this->loggedIn) {
            redirect('admin/login');
        }
        //var_dump($id);die();
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
        }
        $this->data['title'] = lang("edit_user");

        if (!$this->loggedIn && $id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        $user = $this->ion_auth->user($id)->row();
        if (!empty($this->input->post('first_name'))) {
            if ($user->username != $this->input->post('username')) {
                $this->form_validation->set_rules('username', lang("username"), 'trim|is_unique[users.username]');
            }
            if ($user->email != $this->input->post('email')) {
                $this->form_validation->set_rules('email', lang("email"), 'trim|is_unique[users.email]');
            }
            
            
            if ($this->form_validation->run() === true) {
                if ($this->Admin) {
                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'address' => $this->input->post('address'), //Added By Sangita
                        'phone' => $this->input->post('phone'),
                        'email'=>strtolower($this->input->post('email')),
                        'gender' => $this->input->post('gender'),
                        'group_id' => $this->input->post('group') ? $this->input->post('group') : '5',
                        'department_id' => empty($this->input->post('department_id'))?0:$this->input->post('department_id'),
                        'city'=>$this->input->post('city'),
                        'state'=>$this->input->post('state'),
                        'pincode'=>$this->input->post('pincode'),
                        'd_o_b'=>($this->input->post('d_o_b') ? $this->sma->fsd($this->input->post('d_o_b')):'')
                    );
                } else {
                    $data = array(
                        'first_name' => $this->input->post('first_name'),
                        'last_name' => $this->input->post('last_name'),
                        'address' => $this->input->post('address'), //Added By Sangita
                        'phone' => $this->input->post('phone'),
                        'email'=>strtolower($this->input->post('email')),
                        'gender' => $this->input->post('gender'),
                        'city'=>$this->input->post('city'),
                        'state'=>$this->input->post('state'),
                        'pincode'=>$this->input->post('pincode'),
                        'd_o_b'=>($this->input->post('d_o_b') ? $this->sma->fsd($this->input->post('d_o_b')):'')
                    );
                }
            }
        }
        else{
                
                // if ($this->Admin) {
            if ($this->input->post('password')) {
                $this->form_validation->set_rules('password', lang('Password'), 'required|min_length[8]|max_length[25]|matches[password_confirm]');
                $this->form_validation->set_rules('password_confirm', lang('Confirm Password'), 'required');
                $data['password'] = $this->input->post('password');
            }
            if($this->form_validation->run()=== true && $this->ion_auth->change_password($user->username,$this->input->post('old_password'),$this->input->post('password'))){
                $this->session->set_flashdata('message', lang('password_updated'));
            // redirect(base_url());
            redirect($_SERVER["HTTP_REFERER"]);
            }
            else {
                $this->session->set_flashdata('error', validation_errors());
                redirect($_SERVER["HTTP_REFERER"]);
            }
            // }
        }
        
        
        if ($this->form_validation->run() === TRUE && $this->ion_auth->update($user->id, $data)) {
            $this->session->set_flashdata('message', lang('user_updated'));
            // redirect(base_url());
            redirect($_SERVER["HTTP_REFERER"]);
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function _get_csrf_nonce()
    {
        $this->load->helper('string');
        $key = random_string('alnum', 8);
        $value = random_string('alnum', 20);
        $this->session->set_flashdata('csrfkey', $key);
        $this->session->set_flashdata('csrfvalue', $value);

        return array($key => $value);
    }

    function _valid_csrf_nonce()
    {
        if ($this->input->post($this->session->flashdata('csrfkey')) !== FALSE &&
            $this->input->post($this->session->flashdata('csrfkey')) == $this->session->flashdata('csrfvalue')
        ) {
            return TRUE;
        } else {
            return FALSE;
        }
    }

    function _render_page($view, $data = null, $render = false)
    {

        $this->viewdata = (empty($data)) ? $this->data : $data;
        $view_html = $this->load->view('header', $this->viewdata, $render);
        $view_html .= $this->load->view($view, $this->viewdata, $render);
        $view_html = $this->load->view('footer', $this->viewdata, $render);

        if (!$render)
            return $view_html;
    }

    /**
     * @param null $id
     */
    function update_avatar($id = NULL)
    {
        if ($this->input->post('id')) {
            $id = $this->input->post('id');
        }

        if (!$this->ion_auth->logged_in() && $id != $this->session->userdata('user_id')) {
            $this->session->set_flashdata('warning', lang("access_denied"));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        //validate form input
        $this->form_validation->set_rules('avatar', lang("avatar"), 'trim');

        if ($this->form_validation->run() == true) {

            if ($_FILES['avatar']['size'] > 0) {

                $this->load->library('upload');

                $config['upload_path'] = 'assets/uploads/avatars';
                $config['allowed_types'] = 'gif|jpg|png';
                //$config['max_size'] = '500';
                $config['max_width'] = $this->Settings->iwidth;
                $config['max_height'] = $this->Settings->iheight;
                $config['overwrite'] = FALSE;
                $config['encrypt_name'] = TRUE;
                $config['max_filename'] = 25;

                $this->upload->initialize($config);

                if (!$this->upload->do_upload('avatar')) {

                    $error = $this->upload->display_errors();
                    $this->session->set_flashdata('error', $error);
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                $photo = $this->upload->file_name;

                $this->load->helper('file');
                $this->load->library('image_lib');
                $config['image_library'] = 'gd2';
                $config['source_image'] = 'assets/uploads/avatars/' . $photo;
                $config['new_image'] = 'assets/uploads/avatars/thumbs/' . $photo;
                $config['maintain_ratio'] = TRUE;
                $config['width'] = 150;
                $config['height'] = 150;;

                $this->image_lib->clear();
                $this->image_lib->initialize($config);

                if (!$this->image_lib->resize()) {
                    echo $this->image_lib->display_errors();
                }
                $user = $this->ion_auth->user($id)->row();
            } else {
                $this->form_validation->set_rules('avatar', lang("avatar"), 'required');
            }
        }

        if ($this->form_validation->run() == true && $this->auth_model->updateAvatar($id, $photo)) {
            unlink('assets/uploads/avatars/' . $user->avatar);
            unlink('assets/uploads/avatars/thumbs/' . $user->avatar);
            $this->session->set_userdata('avatar', $photo);
            $this->session->set_flashdata('message', lang("avatar_updated"));
            redirect("auth/profile/" . $id);
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect("auth/profile/" . $id);
        }
    }

    function register()
    {
        $this->data['title'] = "Register";
        if (!$this->allow_reg) {
            $this->session->set_flashdata('error', lang('registration_is_disabled'));
            redirect("login");
        }

        $this->form_validation->set_message('is_unique', lang('account_exists'));
        $this->form_validation->set_rules('first_name', lang('first_name'), 'required');
        $this->form_validation->set_rules('last_name', lang('last_name'), 'required');
        $this->form_validation->set_rules('email', lang('email_address'), 'required|valid_email|is_unique[users.email]');
        $this->form_validation->set_rules('usernam', lang('usernam'), 'required|is_unique[users.username]');
        $this->form_validation->set_rules('password', lang('password'), 'required|min_length[8]|max_length[25]|matches[password_confirm]');
        $this->form_validation->set_rules('password_confirm', lang('confirm_password'), 'required');
        if ($this->Settings->captcha) {
            $this->form_validation->set_rules('captcha', lang('captcha'), 'required|callback_captcha_check');
        }

        if ($this->form_validation->run() == true) {
            $username = strtolower($this->input->post('username'));
            $email = strtolower($this->input->post('email'));
            $password = $this->input->post('password');

            $additional_data = array(
                'first_name' => $this->input->post('first_name'),
                'last_name' => $this->input->post('last_name'),
                'company' => $this->input->post('company'),
                'phone' => $this->input->post('phone'),
            );
        }
        if ($this->form_validation->run() == true && $this->ion_auth->register($username, $password, $email, $additional_data)) {

            $this->session->set_flashdata('message', $this->ion_auth->messages());
            redirect("login");
        } else {

            $this->data['error'] = (validation_errors() ? validation_errors() : ($this->ion_auth->errors() ? $this->ion_auth->errors() : $this->session->flashdata('error')));
            $this->data['groups'] = $this->ion_auth->groups()->result_array();

            $this->load->helper('captcha');
            $vals = array(
                'img_path' => './assets/captcha/',
                'img_url' => site_url() . 'assets/captcha/',
                'img_width' => 150,
                'img_height' => 34,
            );
            $cap = create_captcha($vals);
            $capdata = array(
                'captcha_time' => $cap['time'],
                'ip_address' => $this->input->ip_address(),
                'word' => $cap['word']
            );

            $query = $this->db->insert_string('captcha', $capdata);
            $this->db->query($query);
            $this->data['image'] = $cap['image'];
            $this->data['captcha'] = array('name' => 'captcha',
                'id' => 'captcha',
                'type' => 'text',
                'class' => 'form-control',
                'placeholder' => lang('type_captcha')
            );

            $this->data['first_name'] = array(
                'name' => 'first_name',
                'id' => 'first_name',
                'type' => 'text',
                'class' => 'form-control',
                'required' => 'required',
                'value' => $this->form_validation->set_value('first_name'),
            );
            $this->data['last_name'] = array(
                'name' => 'last_name',
                'id' => 'last_name',
                'type' => 'text',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('last_name'),
            );
            $this->data['email'] = array(
                'name' => 'email',
                'id' => 'email',
                'type' => 'text',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('email'),
            );
            $this->data['company'] = array(
                'name' => 'company',
                'id' => 'company',
                'type' => 'text',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('company'),
            );
            $this->data['phone'] = array(
                'name' => 'phone',
                'id' => 'phone',
                'type' => 'text',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('phone'),
            );
            $this->data['password'] = array(
                'name' => 'password',
                'id' => 'password',
                'type' => 'password',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('password'),
            );
            $this->data['password_confirm'] = array(
                'name' => 'password_confirm',
                'id' => 'password_confirm',
                'type' => 'password',
                'required' => 'required',
                'class' => 'form-control',
                'value' => $this->form_validation->set_value('password_confirm'),
            );

            $this->load->view('auth/register', $this->data);
        }
    }

    function user_actions()
    {
        if ($this->Owner || $this->Shop_Admin) {
            
        }else{
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect($_SERVER["HTTP_REFERER"]);
        }

        $this->form_validation->set_rules('form_action', lang("form_action"), 'required');

        if ($this->form_validation->run() == true) {

            // if (!empty($_POST['val'])) {
                if ($this->input->post('form_action') == 'delete') {
                    foreach ($_POST['val'] as $id) {
                        if ($id != $this->session->userdata('user_id')) {
                            $this->auth_model->delete_user($id);
                        }
                    }
                    $this->session->set_flashdata('message', lang("users_deleted"));
                    redirect($_SERVER["HTTP_REFERER"]);
                }

                if ($this->input->post('form_action') == 'export_excel' || $this->input->post('form_action') == 'export_pdf') {

                    $this->load->library('excel');
                    $this->excel->setActiveSheetIndex(0);
                    $this->excel->getActiveSheet()->setTitle(lang('sales'));
                    $this->excel->getActiveSheet()->SetCellValue('A1', lang('first_name'));
                    $this->excel->getActiveSheet()->SetCellValue('B1', lang('last_name'));
                    $this->excel->getActiveSheet()->SetCellValue('C1', lang('email'));
                    $this->excel->getActiveSheet()->SetCellValue('D1', lang('contact'));
                    $this->excel->getActiveSheet()->SetCellValue('E1', lang('Department'));
                    $this->excel->getActiveSheet()->SetCellValue('F1', lang('group'));
                    $this->excel->getActiveSheet()->SetCellValue('G1', lang('status'));

                    $row = 2;
                    $users = $this->site->getUserall();
                    foreach ($users as $user) {
                        $this->excel->getActiveSheet()->SetCellValue('A' . $row, $user->first_name);
                        $this->excel->getActiveSheet()->SetCellValue('B' . $row, $user->last_name);
                        $this->excel->getActiveSheet()->SetCellValue('C' . $row, $user->email);
                        $this->excel->getActiveSheet()->SetCellValue('D' . $row, $user->phone);
                        $this->excel->getActiveSheet()->SetCellValue('E' . $row, $user->department_name);
                        $this->excel->getActiveSheet()->SetCellValue('F' . $row, $user->name);
                        $this->excel->getActiveSheet()->SetCellValue('G' . $row, ($user->active==1?"Active":"Deactive"));
                        $row++;
                    }

                    $this->excel->getActiveSheet()->getColumnDimension('A')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('B')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('C')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('D')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('E')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('F')->setWidth(20);
                    $this->excel->getActiveSheet()->getColumnDimension('G')->setWidth(20);
                    $this->excel->getDefaultStyle()->getAlignment()->setVertical(PHPExcel_Style_Alignment::VERTICAL_CENTER);
                    $filename = 'users_' . date('Y_m_d_H_i_s');
                    if ($this->input->post('form_action') == 'export_pdf') {
                        $styleArray = array('borders' => array('allborders' => array('style' => PHPExcel_Style_Border::BORDER_THIN)));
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
                        return $objWriter->save('php://output');
                    }
                    if ($this->input->post('form_action') == 'export_excel') {
                        header('Content-Type: application/vnd.ms-excel');
                        header('Content-Disposition: attachment;filename="' . $filename . '.xls"');
                        header('Cache-Control: max-age=0');
                        ob_clean();

                        $objWriter = PHPExcel_IOFactory::createWriter($this->excel, 'Excel5');
                        return $objWriter->save('php://output');
                    }

                    redirect($_SERVER["HTTP_REFERER"]);
                }
            // } else {
            //     $this->session->set_flashdata('error', lang("no_user_selected"));
            //     redirect($_SERVER["HTTP_REFERER"]);
            // }
        } else {
            $this->session->set_flashdata('error', validation_errors());
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    function delete($id = NULL)
    {
        if (DEMO) {
            $this->session->set_flashdata('warning', lang('disabled_in_demo'));
            redirect($_SERVER["HTTP_REFERER"]);
        }
        if ($this->input->get('id')) { $id = $this->input->get('id'); }

        if (  $id == $this->session->userdata('user_id')) {
            $this->session->set_flashdata('warning', lang('access_denied'));
            redirect(isset($_SERVER['HTTP_REFERER']) ? $_SERVER['HTTP_REFERER'] : 'welcome');
        }

        if ($this->auth_model->delete_user($id)) {
            //echo lang("user_deleted");
            $this->session->set_flashdata('message', 'user_deleted');
            redirect($_SERVER["HTTP_REFERER"]);
        }
    }

    

    

}
