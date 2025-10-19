<?php

defined('BASEPATH') OR exit('No direct script access allowed');

class MY_Controller extends CI_Controller {

    static $user_db = array();
    
    public function __construct() {

        parent::__construct();
        
        $this->load->model(['Home_model']);
        $userdata = ['user_email' => $_POST['emp_email'],'password' => $_POST['emp_password']];
        $user = $this->Home_model->check_login($userdata);
        MY_Controller::$user_db = 'u693565330_tms_sree_1';
       
    }

}

/* End of file MY_Controller.php */
/* Location: ./application/core/MY_Controller.php */