<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('Home_model'));
    }

	public function index()
	{
		$this->load->view('customers/login');
	}

	public function login()
	{
		$userdata = $_POST;
		
		if($_POST['emp_email'] != '' && $_POST['emp_password'])
		{
			$user = $this->Home_model->check_login($userdata);
			
			if(count($user) != 0)
			{
				$this->session->set_userdata(['username' => $user['emp_name'],'email' => $user['emp_email']]);
				header("Location: http://www.prvivek.com/CRM/dashboard"); 
			}
			else
			{
				header("Location: http://www.prvivek.com/CRM/"); 
			}
		}
		else
		{
			header("Location: http://www.prvivek.com/CRM/"); 
		}
		
		
	}

	public function register()
	{
		$this->load->view('customer/register');
	}

	function dashboard()
	{
		$products = $this->Home_model->get_result(USER_DB.'.products');
		$employee = $this->Home_model->get_result(MAIN_DB.'.employee_master');
		$roles = $this->Home_model->get_result(USER_DB.'.emp_roles');
		$customers = $this->Home_model->get_result(MAIN_DB.'.customer_master');

		$data['product_count'] = count($products);
		$data['employee_count'] = count($employee);
		$data['roles_count'] = count($roles);
		$data['customers_count'] = count($customers);
		

		$this->load->view('header');
		$this->load->view('dashboard/dashboard',$data);
		$this->load->view('footer');
	}

	function roles()
	{
		$data['modules'] = $this->Home_model->get_result('emp_module');	
		$data['roles'] = $this->Home_model->get_result(USER_DB.'.emp_roles');
		$this->load->view('header');
		$this->load->view('roles/roles',$data);
		$this->load->view('footer');
	}

	function add_roles()
	{
	
		$mod=array();
		foreach ($_POST['modules'] as $key => $value) 
		{
			array_push($mod,$value);	
		}
		$mod = implode(', ', $mod);

		if($_POST['role'] != 0)
		{
		    $role_data = ['modules' => $mod];
			$condition = ['rol_id' => $_POST['role']];
			$user = $this->Home_model->update_roles(USER_DB.'.emp_roles',$role_data,$condition);
		}
		else
		{
		   if($_POST['role_name'] != '') 
		    {
		    	$role_alias = $_POST['role_alias'];
				$condition = ['role_alias' => $role_alias];
		
		    	$roles = $this->Home_model->is_already_exist(USER_DB.'.emp_roles',$condition);
		    	if(count($roles) > 0)
				{
					echo 0;
				}
				else
				{
					if(!empty($mod))
					{
						$role_data = ['role_name' => $_POST['role_name'],'role_alias'=> $_POST['role_alias'],'modules' => $mod];
						$user = $this->Home_model->insert_record(USER_DB.'.emp_roles',$role_data);
						echo 1;
					}
					else
					{
						echo 0;
					}
				}
			    	
			}	
		}

		echo 1;
		

	}

	public function get_modules()
	{
		$modules = $this->Home_model->get_roles($_POST['role']);
		$mod = $modules['modules']; 
		$res = str_replace(", ", "|", $mod);
		echo '"'.$res.'"';
	}

	function employee()
	{
        $condition = ['is_delete' => 0];
		$data['emplyees'] = $this->Home_model->get_result(MAIN_DB.'.employee_master',$condition);
		$data['roles'] = $this->Home_model->get_result(USER_DB.'.emp_roles');
		$this->load->view('header');
		$this->load->view('employee/employee',$data);
		$this->load->view('footer');
	}

	function employee_add($type = null, $id = null)
	{

		if($type == 'edit')
		{
			$condition = ['emp_id' => $id];
			$data['employee'] = $this->Home_model->get_result(MAIN_DB.'.employee_master',$condition,'single');
			$data['roles'] = $this->Home_model->get_result(USER_DB.'.emp_roles');	
			$this->load->view('header');
			$this->load->view('employee/employee_add',$data);
			$this->load->view('footer');
		}
		else
		{
			$data['roles'] = $this->Home_model->get_result(USER_DB.'.emp_roles');	
			$this->load->view('header');
			$this->load->view('employee/employee_add',$data);
			$this->load->view('footer');	
		}
	}

	public function employee_register($type = null)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('emp_name', 'Employee Name', 'required|alpha');
		$this->form_validation->set_rules('emp_email', 'Email', 'required');
		$this->form_validation->set_rules('emp_password', 'Password', 'required');
		if ($this->form_validation->run() == FALSE) 
		{ 
	    	$message= '<div class="text-danger"><ul>';
			$message.= validation_errors();
			$message.= '</ul></div>';
			echo '0| ' .$message;
	     } 
	     else 
	     { 

	     	$employee_data = $_POST;
	     	if($type == 'update')
	     	{
	     		$condition = ['emp_id' => $employee_data['emp_id']];
				$employee = $this->Home_model->update_record(MAIN_DB.'.employee_master',$employee_data,$condition);
				if(isset($employee))
				{
					echo '1| <div class="text-success"><strong>Employee Updated Success</strong></div>';
				}
				else
				{
					echo '1| <div class="text-danger"><strong>Employee Updated Failed</strong></div>';
				}
	     	}
	     	else
	     	{
	     		$condition = ['emp_email' => $employee_data['emp_email'],'emp_alias' => $employee_data['emp_alias']];
				$employee_count = $this->Home_model->get_result(MAIN_DB.'.employee_master',$condition,'single');
				if(count($employee_count) > 0)
				{
					echo '2| <div class="text-danger"><strong>Employee Already Exists</strong></div>';	
				}
				else
				{
					$employee = $this->Home_model->insert_record(MAIN_DB.'.employee_master',$employee_data);
		     		if(isset($employee))
					{
						echo '1| <div class="text-success"><strong>Employee Added Success</strong></div>';
					}
					else
					{
						echo '1| <div class="text-danger"><strong>Employee Added Failed</strong></div>';
					}
				}
	     		
	     	}
		}
	}
	
	public function delete_employee()
	{
		$condition = ['emp_id' => $_POST['emp_id']];
		$employee_data = ['is_delete' => 1];
		$employee = $this->Home_model->update_record(MAIN_DB.'.employee_master',$employee_data,$condition);
		echo '1| <div class="text-success"><strong>Employee Updated Success</strong></div>';
		
	}

	public function product_add()
	{

		$data['categories'] = $this->Home_model->get_result(MAIN_DB.'.product_category');
		$this->load->view('header');
		$this->load->view('products/product_add',$data);
		$this->load->view('footer');
	}

	public function add_prod_category()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('prod_cat_name', 'Product Category', 'required');
		if ($this->form_validation->run() == FALSE) 
		{ 
	    	$message= '<div class="text-danger"><ul>';
			$message.= validation_errors();
			$message.= '</ul></div>';
			echo '0| ' .$message;
	     } 
	     else 
	     { 
			$prod_cat_data = ['prod_category_name' => $_POST['prod_cat_name']];

			$categories = $this->Home_model->insert_record(MAIN_DB.'.product_category',$prod_cat_data);
			
			if(isset($categories))
			{
				echo '1| <div class="text-success"><strong>Product Category Added Success</strong></div>';
			}
			else
			{
				echo '1| <div class="text-danger"><strong>Product Category Added Failed</strong></div>';
			}
		 }

	}

	public function add_product()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('prod_name', 'Product Name', 'required');
		$this->form_validation->set_rules('prod_cat_id', 'Product Category', 'required');
		if ($this->form_validation->run() == FALSE) 
		{ 
	    	$message= '<div class="text-danger"><ul>';
			$message.= validation_errors();
			$message.= '</ul></div>';
			echo '0| ' .$message;
	     } 
	     else 
	     { 

			$product = $_POST;
			$products = $this->Home_model->insert_record(USER_DB.'.products',$product);	
			
			if(isset($products))
			{
				echo '1| <div class="text-success"><strong>Product Added Success</strong></div>';
			}
			else
			{
				echo '1| <div class="text-danger"><strong>Product Added Failed</strong></div>';
			}
		}

	}

	function products()
	{

		$data['categories'] = $this->Home_model->get_result(MAIN_DB.'.product_category');
		$data['products'] = $this->Home_model->get_products(USER_DB.'.products as p');
		$this->load->view('header');
		$this->load->view('products/products',$data);
		$this->load->view('footer');
	}

	function customers()
	{

		$data['customers'] = $this->Home_model->get_result(MAIN_DB.'.customer_master');
		$this->load->view('header');
		$this->load->view('customers/customers',$data);
		$this->load->view('footer');
	}

	function customer_add()
	{
		$this->load->view('header');
		$this->load->view('customers/customer_add');
		$this->load->view('footer');
	}

	public function customer_register()
	{
		$customer_data = $_POST;
		if($_POST['cust_name'] !== '' && $_POST['cust_email'] !== '')
		{
			$customer = $this->Home_model->insert_record(MAIN_DB.'.customer_master',$customer_data);
		}
		else
		{
			echo 0;
		}
		
		if(isset($customer))
		{
			echo 1;
		}
		else
		{
			echo 0;
		}
	}
	
	function purchase()
	{
		$data['purchase'] = $this->Home_model->get_purchase_products(USER_DB.'.customer_purchase as cp');
		$this->load->view('header');
		$this->load->view('purchase/purchase',$data);
		$this->load->view('footer');
	}

	function purchase_add()
	{
		$data['customers'] = $this->Home_model->get_result(MAIN_DB.'.customer_master');
		$data['products'] = $this->Home_model->get_products(USER_DB.'.products as p');
		$this->load->view('header');
		$this->load->view('purchase/purchase_add',$data);
		$this->load->view('footer');
	}

	public function purchase_register()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('prod_id', 'Product', 'required');
		$this->form_validation->set_rules('cust_id', 'Customer', 'required');
		$this->form_validation->set_rules('quantity', 'Quantity', 'required');
		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 
	        $purchase_data = $_POST;
			$purchase = $this->Home_model->insert_record(USER_DB.'.customer_purchase',$purchase_data);
			
			if(isset($purchase))
			{
				echo '1| <div class="text-success"><strong>Purchase Added Success</strong></div>';
			}
			else
			{
				echo '1| <div class="text-danger"><strong>Purchase Added Failed</strong></div>';
			}
	     } 

		
	}

	function get_product()
	{
		$prod_id = $_POST['prod_id'];
		$condition = ['prod_id' => $prod_id];
		$prod = $this->Home_model->get_products(USER_DB.'.products as p',$prod_id);
		echo $prod['prod_desc'].'|'.$prod['prod_company'].'|'.$prod['prod_category_name'];
	}
	
	function is_role_already_exist()
	{
		$role_alias = $_POST['role_alias'];
		$condition = ['role_alias' => $role_alias];
		$roles = $this->Home_model->is_already_exist(USER_DB.'.emp_roles',$condition);
		if(count($roles) > 0)
		{
			echo '1| <div class="text-danger"><strong>Role Already Exists</strong></div>';
		}
		else
		{
			echo '0|';
		}
		
		// echo $prod['prod_desc'].'|'.$prod['prod_company'].'|'.$prod['prod_category_name'];
	}

	
	public function testPDF()
	{
		$this->load->library('M_pdf');
        // $pdffile = time()."_order.pdf";
        // $this->m_pdf->pdf->writehtml("My First Codeigniter in First Pdf 
        // Create.");
        // $this->m_pdf->pdf->Output($pdffile, "I");

		require_once APPPATH.'third_party/mpdf/mpdf.php';
		
		$this->load->model('Home_model');
		$condition = ['s.is_delete' => 0,'s.ser_id' => $id,'s.company_id' => $company_id];
		$pay_condition = ['is_delete' => 0,'service_id' => $id,'company_id' => $company_id];
		$data['service'] = $this->Home_model->get_services('services as s',$condition);
		$data['payment_transaction'] = $this->Home_model->get_result('payment_transaction',$pay_condition);
		$data['modules'] = $this->Home_model->get_result('emp_module');
		$data['services'] = $data['service'][0];

		$html = $this->load->view('services/lr_copy_print', $data, true);

		ob_clean();
		ob_flush();

	     $mpdf = new \mPDF();
  	     $mpdf->SetTitle("-TicketReport");
         header("Content-type:application/pdf");
		 header("Content-Disposition:attachment;"); 
   		 $mpdf->SetHTMLHeader('<div class = "header-title">Tickets Report</div>');
   			$mpdf->defaultfooterline = 0;
  			$mpdf->setFooter('<div class = "footer-bg"><span>Page</span> {PAGENO}</div>');
  			$mpdf->WriteHTML((string) $html);

  		    //  $mpdf->Output("-TicketReport.pdf", "D");
  		      $mpdf->Output('', "I"); 
        
        // $pdffile = time()."_order.pdf";
        // $this->m_pdf->pdf->WriteHTML("My First Codeigniter in First Pdf 
        // Create.");
        // $this->m_pdf->pdf->Output($pdffile, "I");

        ob_end_flush();
		ob_end_clean();
		exit;
	}

	function testingPDF()
	{
		$this->load->library('Pdf');
		//$this->load->view('view_file');

		$this->load->model('Home_model');
		$condition = ['s.is_delete' => 0,'s.ser_id' => $id,'s.company_id' => $company_id];
		$pay_condition = ['is_delete' => 0,'service_id' => $id,'company_id' => $company_id];
		$data['service'] = $this->Home_model->get_services('services as s',$condition);
		$data['payment_transaction'] = $this->Home_model->get_result('payment_transaction',$pay_condition);
		$data['modules'] = $this->Home_model->get_result('emp_module');
		$data['services'] = $data['service'][0];

		$html = "<!DOCTYPE html>
<html>
<head>
<style>
table {
  font-family: arial, sans-serif;
  font-size: 12px;
  border-collapse: collapse;
  width: 100%;
}

td, th {
  border: 1px solid #dddddd;
  text-align: left;
  padding: 4px;
}

.topTable td, th {
  text-align: right;border: 0px solid #dddddd;
}

</style>
</head>
<body>
<table class='topTable'>
  <tr>
    <td></td><td></td>
    <td>2021-08-13 23:33:12</td>
  </tr>
  <tr>
    <td></td><td></td>
    <td>TFLTBM00008</td>
  </tr>
  <tr>
    <td></td><td></td>
    <td>Coimbatore</td>
  </tr>
  <tr>
    <td>TN 72 AB 7862</td>
    <td>TBB</td>
    <td>Pattukkottai</td>
  </tr>
</table>
<table>
  <tr>
    <td rowspan='3' colspan='3'>
      Consignor : Three Face Logistics - Tirunelveli<br>
    134,Madurai Road , Thachanallur, Tirunelveli,627358<br>
    Phone: 0465252052 , Email: tfl@gmail.com
    </td>
    <td rowspan='3' colspan='2'>
      Consignee : New Customer 1<br>
    25,7th street , thachanallur,627358<br>
    Phone: 9874563215 , Email: asd@gmail.com
    </td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>

  <tr>
    <td>Goods Description</td>
    <td>Said To Contain</td>
    <td>No of Articles:</td>
    <td>Actual Weight:</td>
    <td>Charged Weight:</td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td>Wooden BOx</td>
    <td>ABCD</td>
    <td>3</td>
    <td>250</td>
    <td>65000</td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td colspan='2'>Invoice No</td>
    <td>Date</td>
    <td>Value </td>
    <td>Inward No :</td>
    <td>Act Freight</td>
    <td>25000</td>
  </tr>
  <tr>
    <td colspan='2'>Eway Bill No</td>
    <td>Ex Date</td>
    <td>Del Hub</td>
    <td>Date</td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td colspan='3'>Seal / Sign Required Invoice:</td>
    <td colspan='2'>Delivery Phone No</td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td>Seal</td>
    <td>No</td>
    <td>Sign:</td>
    <td>No:</td>
    <td>Date:</td>
    <td>Act Freight :</td>
    <td>25000</td>
  </tr>
  <tr>
    <td  rowspan='2' colspan='5'>Booking Office: Chennai Tambaram</td>
    <td>Act Freight :</td>
    <td>25000</td>
    <tr>
      <td>Act Freight :</td>
      <td>25000</td>
    </tr>
  </tr>
</table>

<br>
<br>
<br>
<br>
<br>
<br>

</body>
</html>
";

		$pdf = new Pdf('P', 'mm', 'A3', true, 'UTF-8', false);
		$pdf->SetTitle('My Title');
		//$pdf->SetHeaderMargin(0);
		$pdf->SetTopMargin(10);
		//$pdf->setFooterMargin(0);
		$pdf->SetAutoPageBreak(true);
		$pdf->SetAuthor('Author');
		$pdf->SetDisplayMode('real', 'default');
		$pdf->SetFont('', '', 8);
		$pdf->AddPage();
		$pdf->writeHTML($html, true, 0, true, 0);
		$pdf->Output('My-File-Name.pdf', 'I');

	}

	function testLR()
	{
		$id = 10;
		$company_id = $this->session->userdata('users')['company_id'];
		$this->load->model('Home_model');
		$condition = ['s.is_delete' => 0,'s.ser_id' => $id,'s.company_id' => $company_id];
		$pay_condition = ['is_delete' => 0,'service_id' => $id,'company_id' => $company_id];
		$data['service'] = $this->Home_model->get_services('services as s',$condition);
		$data['payment_transaction'] = $this->Home_model->get_result('payment_transaction',$pay_condition);
		$data['modules'] = $this->Home_model->get_result('emp_module');
		$data['services'] = $data['service'][0];

		//$this->load->view('header',$data);
		$this->load->view('services/lr_copy_print_view',$data);
		//$this->load->view('footer');

		//$this->load->view('services/lr_copy_print_view',$data);
		
	}
}
