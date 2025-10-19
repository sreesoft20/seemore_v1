<?php if ( ! defined('BASEPATH')) exit('No direct script access allowed');

class Home extends CI_Controller {

    public function __construct() {
        parent::__construct();
        $this->load->model(array('Home_model'));
    }

	public function index()
	{
		if(!empty($this->session->userdata('users')))
		{
			header("Location: ".Base_path."dashboard");
		}
		else
		{
			$this->load->view('customers/login');
		}
	}

	public function login()
	{
		$userdata = ['user_email' => $_POST['emp_email'],'password' => base64_encode($_POST['emp_password'])];

		if($_POST['emp_email'] != '' && $_POST['emp_password'])
		{
			$user = $this->Home_model->check_login($userdata);
			$condition = ['rol_id' => $user['role']];
			
			$client_condition = ['user_id' => $user['user_id']];
			$clients  = $this->Home_model->get_result('clients',$client_condition,'single');
			if(count($user) != 0)
			{
				if($user['company_id'] == 0)
				{
					$users = ['user_id' => $user['user_id'],'username' => $user['user_name'],'email' => $user['user_email'],'role' => $user['role'],'cat_id' => $clients['client_cat_id'],'client_ref_id' => $clients['client_ref_id'],'company_id' => $user['company_id']];
				}
				else
				{
					$users = ['user_id' => $user['user_id'],'username' => $user['user_name'],'email' => $user['user_email'],'role' => $user['role'],'cat_id' => $clients['client_cat_id'],'client_ref_id' => $clients['client_ref_id'],'company_id' => $user['company_id']];
				}
				
				$this->session->set_userdata(['users' => $users]);
				header("Location: ".Base_path."dashboard"); 
			}
			else
			{
				header("Location: ".Base_path);
			}
		}
		else
		{
			// header("Location: ".Base_path);
		}
	}

	function dashboard()
	{
		if(!empty($this->session->userdata('users')))
		{
			$user_data = $this->session->userdata('users');
   			$is_user = $user_data['role'];

   			if($is_user == 2)
   			{
   				$cond = ['cat_id' => $user_data['cat_id'],'cat_ref_id' => $user_data['client_ref_id']];
   				$book_enquiry = $this->Home_model->get_result('bookings',$cond);
   			}
   			else
   			{
   				$book_enquiry = $this->Home_model->get_result('bookings');
   			}

            
			/*
			$most_vistited_profiles = $this->Home_model->get_most_visited_profiles();
   			$profile_data  = array();

   			$j = 0;
   			if(isset($most_vistited_profiles))
   			{
   				foreach($most_vistited_profiles as $row)
   				{
   					$table_name = $row->category_table_name;
   					$column = array('common_city_id',$row->cat_ref_name);
   					$condition = array($row->cat_ref_ids => $row->cat_ref_id);
   					$profile_res = $this->Home_model->get_selected_result($table_name,$column,$condition,'single');
   					$profile_data[$j]['category'] = $row->category_table_name;
   					$profile_data[$j]['category_value'] = $profile_res[$row->cat_ref_name];
   					$profile_data[$j]['count'] = $row->count;
   					$profile_data[$j]['url'] = $row->view_url;
   					$profile_data[$j]['cat_id'] = $row->cat_id;
   					$profile_data[$j]['city_id'] = $profile_res['common_city_id'];
   					
   					$j++;
   				}
   			}
   			
			$most_vistited = $this->Home_model->get_most_visited_data();
   			$visited_data  = array();

   			$i = 0;
   			if(isset($most_vistited))
   			{
   				foreach($most_vistited as $row)
   				{
   					$table_name = $row->category_table_name;
   					$column = array('common_city_id',$row->cat_ref_name);
   					$condition = array($row->cat_ref_ids => $row->cat_ref_id);
   					$visited_res = $this->Home_model->get_selected_result($table_name,$column,$condition,'single');
   					$city_condition = array('city_id' => $visited_res['common_city_id']);
   					$visited_result = $this->Home_model->get_selected_result('common_cities','city_name',$city_condition,'single');
   					$visited_data[$i]['category'] = $row->category_table_name;
   					$visited_data[$i]['category_value'] = $visited_res[$row->cat_ref_name];
   					$visited_data[$i]['count'] = $row->count;
   					$visited_data[$i]['url'] = $row->view_url;
   					$visited_data[$i]['cat_id'] = $row->cat_id;
   					$visited_data[$i]['city_id'] = $visited_res['common_city_id'];
   					$visited_data[$i]['city_name'] = $visited_result['city_name'];
   					
   					$i++;
   				}
   			}
   			*/
   			//$ranking_data 			= $this->Home_model->getRankingAnalytics();
   			//$data['total_visitors'] = count($ranking_data);

            $cur_date = date("Y-m-d");
            
   			$whatsapp_data = $this->Home_model->get_whatsapp_data();
   			$data['whatsapp_data'] = $whatsapp_data;
   			$data['total_whatsapp_data'] = count($whatsapp_data);

   			$business_request = $this->Home_model->get_result('business_request');
   			$data['business_request'] = $business_request;
   			
   			$bus_cond = array('created_date' => $cur_date);
   			$today_business_requests = $this->Home_model->get_result('business_request',$bus_cond);
   			$data['total_bussiness'] = count($today_business_requests);

			// $data['total_bookings'] = count($book_enquiry);
			// $data['visited_data'] = $visited_data;
            
            $cur_date = date("Y-m-d");
			$condition = 'cr.is_delete = 0 AND created_date LIKE "'.$cur_date.'"';
			$customer_requests = $this->Home_model->get_customer_requests($condition);
			$data['total_requests']		=	count($customer_requests);


			
			$en_condition = 'is_delete = 0 AND created_date LIKE "'.$cur_date.'"';
			$customer_enquiry = $this->Home_model->get_result('customer_enquiry',$en_condition,null,'created_date','DESC');
			$data['total_enquiry']		=	count($customer_enquiry);
			
			$this->load->view('header',$data);
			$this->load->view('dashboard/dashboard',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	function roles()
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];
		
			$condition = ['is_delete' => 0,'company_id' => $company_id];
			$data['modules'] = $this->Home_model->get_result('emp_module');	
			$data['roles'] = $this->Home_model->get_result('emp_roles',$condition);
			$this->load->view('header',$data);
			$this->load->view('roles/roles',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function add_roles()
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];
		
			$mod=array();
			foreach ($_POST['modules'] as $key => $value) 
			{
				array_push($mod,$value);	
			}
			$mod = implode(', ', $mod);


			if($_POST['role'] != 0)
			{
				if(!empty($mod))
				{
					$role_data = ['modules' => $mod];
					$condition = ['rol_id' => $_POST['role']];
					$user = $this->Home_model->update_roles('emp_roles',$role_data,$condition);
					echo 1;
				}
				else
				{
					echo 0;
				}
				
			}
			else
			{
				if($_POST['role_name'] != '') 
			    {
			    	$role_alias = $_POST['role_alias'];
					$condition = ['role_alias' => $role_alias];
			
			    	$roles = $this->Home_model->is_already_exist('emp_roles',$condition);
			    	if(count($roles) > 0)
					{
						echo 0;
					}
					else
					{
						if(!empty($mod))
						{
							$role_data = ['role_name' => $_POST['role_name'],'role_alias'=> $_POST['role_alias'],'modules' => $mod,'company_id' => $company_id];
							$user = $this->Home_model->insert_record('emp_roles',$role_data);
							echo 1;
						}
						else
						{
							echo 0;
						}
					}
				    	
				}
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function delete_role()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['rol_id' => $_POST['rol_id']];
			$role_data = ['is_delete' => 1];
			$role = $this->Home_model->update_record('emp_roles',$role_data,$condition);
			echo '1| <div class="text-success"><strong>Role Updated Success</strong></div>';
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function get_modules()
	{
		$company_id = $this->session->userdata('users')['company_id'];
		$modules = $this->Home_model->get_roles($_POST['role']);
		$mod = $modules['modules']; 
		$res = str_replace(", ", "|", $mod);
		echo '"'.$res.'"';
	}

	function approved_booking()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$user_data = $this->session->userdata('users');
   			$is_user = $user_data['role'];

   			if($is_user == 2)
   			{
   				$cond = ['b.active' => 1, 'cat_id' => $user_data['cat_id'],'cat_ref_id' => $user_data['client_ref_id']];
   				$data['bookings'] = $this->Home_model->get_result('bookings as b',$cond);
   			}
   			else
   			{
   				$cond = ['b.active' => 1];
   				$data['bookings'] = $this->Home_model->get_result('bookings as b');
   			}

			$data['approved'] = 1;
			$this->load->view('header',$data);
			$this->load->view('booking/bookings',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function pending_booking()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$user_data = $this->session->userdata('users');
   			$is_user = $user_data['role'];

   			if($is_user == 2)
   			{
   				$cond = ['b.active' => 0, 'cat_id' => $user_data['cat_id'],'cat_ref_id' => $user_data['client_ref_id']];
   				$data['bookings'] = $this->Home_model->get_result('bookings as b',$cond);
   			}
   			else
   			{
   				$cond = ['b.active' => 0];
   				$data['bookings'] = $this->Home_model->get_result('bookings as b');
   			}

		
			$data['pending'] = 1;
			$this->load->view('header',$data);
			$this->load->view('booking/bookings',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function add_request()
	{
		if(!empty($this->session->userdata('users')))
		{

			$user_data = $this->session->userdata('users');

			if($this->input->post('days_type') == 'multiple')
			{
				$book_dates = explode(' - ',$this->input->post('book_date'));
				$start = date('Y-m-d',strtotime($book_dates[0]));
				$end = date('Y-m-d',strtotime($book_dates[1]));

				while (strtotime($start) <= strtotime($end)) {
	                
	                $book_data = ['cat_id' => $user_data['cat_id'], 'cat_ref_id' => $user_data['client_ref_id'],'booking_date' => $start,'user_type' => 'client','active' => 1];

	                $condition = ['cat_id' => $user_data['cat_id'], 'cat_ref_id' => $user_data['client_ref_id'],'booking_date' => $start,'active' => 1];
					$book_count = $this->Home_model->get_result('bookings',$condition,'single');
					if(count($book_count) == 0)
					{
						$booking = $this->Home_model->insert_record('bookings',$book_data);
					}
					else
					{
						echo '2';
					}
	                $start = date ("Y-m-d", strtotime("+1 day", strtotime($start)));
				}
			}
			else
			{

				$start = date('Y-m-d',strtotime($this->input->post('book_date')));

				$book_data = ['cat_id' => $user_data['cat_id'], 'cat_ref_id' => $user_data['client_ref_id'],'booking_date' => $start,'user_type' => 'client','active' => 1];

                $condition = ['cat_id' => $user_data['cat_id'], 'cat_ref_id' => $user_data['client_ref_id'],'booking_date' => $start,'active' => 1];
				$book_count = $this->Home_model->get_result('bookings',$condition,'single');
				if(count($book_count) == 0)
				{
					$booking = $this->Home_model->insert_record('bookings',$book_data);
				}
				else
				{
					echo '2';
				}
                $start = date ("Y-m-d", strtotime("+1 day", strtotime($start)));

			}

			

			
		
		}
		else
		{
			//header("Location: ".Base_path);
		}
	}

	function add_booking($type = null, $id = null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];

			if($type == 'edit')
			{
				// $condition = ['emp_id' => $id,'company_id' => $company_id];
				// $role_condition = ['company_id' => $company_id];
				// $data['employee'] = $this->Home_model->get_result('employee_master',$condition,'single');
				// $data['cities'] = $this->Home_model->get_cities();
				// $this->load->view('header',$data);
				// $this->load->view('booking/booking_add',$data);
				// $this->load->view('footer');
			}
			else
			{
				$this->load->view('header',$data);
				$this->load->view('booking/booking_add',$data);
				$this->load->view('footer');	
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function approve_request()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['booking_id' => $_POST['booking_id']];
			$book_data = ['active' => 1];
			$employee = $this->Home_model->update_record('bookings',$book_data,$condition);
			echo '1| <div class="text-success"><strong>Booking Updated Success</strong></div>';
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function cancel_request()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['booking_id' => $_POST['booking_id']];
			$book_data = ['active' => 2,'cancel_reason' => $_POST['reason']];
			$employee = $this->Home_model->update_record('bookings',$book_data,$condition);
			echo '1| <div class="text-success"><strong>Booking Cancelled Success</strong></div>';
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function customer_request()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['cr.is_delete' => 0];
			$data['customer_requests'] = $this->Home_model->get_customer_requests($condition);
			// $data['modules'] = $this->Home_model->get_result('emp_module');
			$this->load->view('header',$data);
			$this->load->view('customers/customer_requests',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function customer_enquiry()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['is_delete' => 0];
			$data['customer_enquiry'] = $this->Home_model->get_result('customer_enquiry',$condition,null,'created_date','DESC');
			$this->load->view('header',$data);
			$this->load->view('customers/customer_enquiry',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function delete_enquiry()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['ce_id' => $_POST['ce_id']];
			$enq_data = ['is_delete' => 1];
			$role = $this->Home_model->update_record('customer_enquiry',$enq_data,$condition);
			echo '1| <div class="text-success"><strong>Enquiry Updated Success</strong></div>';
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	
	function clients()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$condition = ['is_delete' => 0];
			$data['clients'] = $this->Home_model->get_result('clients',$condition);
			// $data['modules'] = $this->Home_model->get_result('emp_module');
			$this->load->view('header',$data);
			$this->load->view('customers/clients',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function client_add($type=null,$id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];

			if($type == 'edit')
			{
				$condition = ['client_id' => $id];
				$data['customers'] = $this->Home_model->get_result('clients',$condition,'single');
				$cat_condition = "is_delete = 0";
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);

				// $data['cities'] = $this->Home_model->get_result('cities');
				// $data['modules'] = $this->Home_model->get_result('emp_module');
				$this->load->view('header',$data);
				$this->load->view('customers/client_add',$data);
				$this->load->view('footer');
			}
			else
			{
				// $data['cities'] = $this->Home_model->get_result('cities');
				// $data['modules'] = $this->Home_model->get_result('emp_module');
				$cat_condition = ['is_delete' =>  0];
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$this->load->view('header',$data);
				$this->load->view('customers/client_add',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function client_register($type = null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];

			$this->load->library('form_validation');
			$this->form_validation->set_rules('client_name', 'client Name', 'required');
			$this->form_validation->set_rules('client_email', 'client Email', 'required|valid_email');
			$this->form_validation->set_rules('client_contact', 'Client Mobile No', 'required|regex_match[/^[0-9]{10}$/]');
			$this->form_validation->set_rules('cat_id', 'Category', 'required');
			$this->form_validation->set_rules('cat_ref_id', 'Client', 'required');
			
			if ($this->form_validation->run() == FALSE) { 
		    	 $message= '<div class="text-danger"><ul>';
					$message.= validation_errors();
					$message.= '</ul></div>';
					echo '0| ' .$message;
		     } 
		     else 
		     { 

				$client = $_POST;

				if($type == 'update')
				{
					/*
					$condition = ['cust_id' => $client['cust_id']];
					
					$cust_address = $client['flat_no'].'|'.$client['street'].'|'.$client['city'].'|'.$client['pincode'];

					$client_details = ['cust_type' => $client['cust_type'],'head_office_id'=>$client['head_office_id'],'cust_name'=>$client['cust_name'],'cust_mob_no'=>$client['cust_mob_no'],'cust_whatsapp_mob_no'=>$client['cust_whatsapp_mob_no'],'cust_land_mob_no'=>$client['cust_land_mob_no'],'cust_email'=>$client['cust_email'],'gst_no'=>$client['cust_gst_no'],'cust_office_email'=>$client['cust_office_email'],'cust_address'=>$cust_address,'city_id'=>$client['city_id']];
					
					$client = $this->Home_model->update_record('clients',$client_details,$condition);
					if(isset($client))
					{
						echo '1| <div class="text-success"><strong>client Updated Success</strong></div>';
					}
					else
					{
						echo '1| <div class="text-danger"><strong>client Updated Failed</strong></div>';
					}
					*/

				}
				else
				{
					$cat_cond = ['cat_id' => $client['cat_id']];
					$selected = ['cat_ref_id','category_table_name'];
					$category_result = $this->Home_model->get_selected_result('category',$selected,$cat_cond);
					
					$condition = ['user_mobile' => $client['client_contact'],'user_email' => $client['client_email']];
					$client_count = $this->Home_model->get_result('users',$condition,'single');
					if(count($client_count) > 0)
					{
						echo '2| <div class="text-danger"><strong>Client  Already Exists</strong></div>';	
					}
					else
					{
						$user_details = ['role' => 2,'user_name'=>$client['client_name'],'user_email'=>$client['client_email'],'user_mobile'=>$client['client_contact'],'password'=> base64_encode($client['client_password'])];
						$user_id = $this->Home_model->insert_record('users',$user_details);
						if(isset($user_id))
						{
							$client_details = ['user_id' => $user_id,'client_cat_id' => $client['cat_id'],'client_ref_id' => $client['cat_ref_id'],'client_name'=>$client['client_name'],'client_email'=>$client['client_email'],'client_contact'=>$client['client_contact'],'client_password'=>base64_encode($client['client_password'])];
							$client_id = $this->Home_model->insert_record('clients',$client_details);

							$table_name = $category_result[0]['category_table_name'];
							$cat_ref_id = $category_result[0]['cat_ref_id'];
							$client_update_condition = [$cat_ref_id => $client['cat_ref_id']];
							$client_det_data = ['owner_id' => $user_id];
							
							$clients = $this->Home_model->update_record($table_name,$client_det_data,$client_update_condition);
							
							echo '1| <div class="text-success"><strong>client Added Success</strong></div>';
						}
						else
						{
							echo '1| <div class="text-danger"><strong>client Added Failed</strong></div>';
						}
					}
					
				}
				
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function is_role_already_exist()
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];
			$role_alias = $_POST['role_alias'];
			$condition = ['role_alias' => $role_alias,'company_id' => $company_id];
			$roles = $this->Home_model->is_already_exist('emp_roles',$condition);
			if(count($roles) > 0)
			{
				echo '1| <div class="text-danger"><strong>Role Already Exists</strong></div>';
			}
			else
			{
				echo '0|';
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	
	function company_add()
	{
		$data['modules'] = $this->Home_model->get_result('emp_module');
		$data['cities'] = $this->Home_model->get_result('cities');
	
		// $this->load->view('header',$data);
		$this->load->view('customers/register',$data);
		// $this->load->view('footer');
	
	}


	public function company_register()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('company_name', 'Company Name', 'required');
		$this->form_validation->set_rules('company_alias', 'Company Alias', 'required');
		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 
	        $company_data = ['company_name' => $_POST['company_name'],'company_alias' => $_POST['company_alias']];
	       
	        $company_id = $this->Home_model->insert_record('company',$company_data);

	        $user_data = ['user_name' => $_POST['company_name'],'user_alias' => $_POST['company_alias'],'role' => 1,'company_id' => 0,'user_email' => $_POST['user_email'],'password' => $_POST['password'],'user_mobile' => $_POST['user_mobile'],'city_id' => $_POST['city_id'],'is_paid' => 1];
       
	        $user_id = $this->Home_model->insert_record('users',$user_data);

	        $users_data = ['user_id' => $user_id];
			$condition = ['company_id' => $company_id];
			$company = $this->Home_model->update_roles('company',$users_data,$condition);
			

	        if($company_id != '')
	        {
	        	$role_data = ['company_id' => $company_id,'role_name' => 'Company', 'role_alias' => 'company','modules' => '1, 2, 3, 4, 5, 6, 7, 8, 9, 10'];
	        	$role_id = $this->Home_model->insert_record('emp_roles',$role_data);

	        	$company_data = ['role' => $role_id];
				$com_condition = ['user_id' => $user_id];
				$companies = $this->Home_model->update_roles('users',$company_data,$com_condition);
		        // $db_first_name = str_replace('-','_',$_POST['company_alias']);
          //       $new_db_name = 'tms_'.$db_first_name.'_'.$company_id;
          //       $newdb = $new_db_name;
          //       $create = "CREATE DATABASE ".$newdb;
          //       $this->db->query($create);
          //       $database1 = $newdb; // destination database
               
          //       $database = 'tms'; //original database
               
          //       // $tables = $this->db->query("SHOW TABLES FROM $database")->result_array();
          //       $tables = ['customer_enquiry','emp_roles','expenses','incomes','payment_transaction','services','service_transaction','trips'];
          //       foreach ($tables as $value) 
          //       {
          //           $tbl = $value;
          //           $this->db->query("DROP TABLE IF EXISTS $database1.$tbl");
          //           $this->db->query("CREATE TABLE $database1.$tbl LIKE $database.$tbl");
          //       }
                echo '1| <div class="text-success"><strong>Company Added Success</strong></div>';
            }
	     } 
	
	}

	function view_analytics()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$data['notes_analytics'] = $this->Home_model->get_result('notes_analytics',null,null,'na_id','DESC');
			$data['type'] = 'Notes';
			$this->load->view('header',$data);
			$this->load->view('customers/notes_analytics',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	function daily_analytics()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$data['daily_analytics'] = $this->Home_model->get_daily_analytics();
			$data['type'] = 'Daily';
			$this->load->view('header',$data);
			$this->load->view('customers/notes_analytics',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}



	function notes_preview($preview_date=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			
		  //$preview_date = json_decode($preview_date);
		  $count_cond = array('date' => $preview_date);
	      $data['result_data'] = $this->Home_model->get_result('notes_analytics_info',$count_cond); 

		  	$this->load->view('header',$data);
			$this->load->view('dashboard/notes_preview',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function properties()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['p.is_delete' => 0];
			$data['properties'] = $this->Home_model->get_properties($condition);
			$this->load->view('header',$data);
			$this->load->view('properties',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function property_enquiry()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['is_verified' => 0];
			$data['enquries'] = $this->Home_model->get_property_enquiry($condition);
			$this->load->view('header',$data);
			$this->load->view('property_enquiry',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function properties_add($type = null, $id = null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];

			if($type == 'edit')
			{
				$condition = ['prop_id' => $id];
				$data['properties'] = $this->Home_model->get_result('properties',$condition,'single');
				$data['cities'] = $this->Home_model->get_result('prop_cities');
				$this->load->view('header',$data);
				$this->load->view('properties_add',$data);
				$this->load->view('footer');	
			}
			else
			{
				$prop_result = $this->Home_model->get_last_table_id('properties','prop_id');
				$data['last_id'] = $prop_result->max_id;
				$data['cities'] = $this->Home_model->get_result('prop_cities');
				$this->load->view('header',$data);
				$this->load->view('properties_add',$data);
				$this->load->view('footer');	
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function properties_register($type = null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$company_id = $this->session->userdata('users')['company_id'];

			$this->load->library('form_validation');
			$this->form_validation->set_rules('prop_name', 'Property Name', 'required');
			if ($this->form_validation->run() == FALSE) 
			{ 
		    	$message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
		     } 
		     else 
		     { 

		     	$property_data = $_POST;
		     	if($type == 'update')
		     	{
			     		

		     		$condition = ['prop_id' => $property_data['prop_id']];
		     		
		     		$prop_address = $property_data['prop_no'].'|'.$property_data['prop_street'].'|'.$property_data['prop_city'].'|'.$property_data['prop_pincode'];
					

		     		$prop_data = ['prop_name' => $property_data['prop_name'],'prop_alias' => $property_data['prop_alias'],'area_sqft' => $property_data['area_sqft'],'area_sqm' => $property_data['area_sqm'],'budget_value'=> $property_data['budget_value'],'prop_desc' => $property_data['prop_desc'],'city_id' => $property_data['city_id'],'owner_name' => $property_data['owner_name'],'owner_proof' => $property_data['owner_proof'],'owner_contact' => $property_data['owner_contact'],'address'=> $prop_address,'lat'=>$property_data['lat'],'lang'=>$property_data['lang']];

					$property = $this->Home_model->update_record('properties',$prop_data,$condition);

						$error=array();
						$filenames = array();
						$extension=array("jpeg","jpg","png","gif");
						
							foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
							    $file_name=$_FILES["files"]["name"][$key];
							    $file_tmp=$_FILES["files"]["tmp_name"][$key];
							    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

							    $property_upload_path = './uploads/owners/properties/'.$property_data['prop_id'];
							    if(in_array($ext,$extension)) {
							        if(!file_exists("./uploads/owners/properties/".$property_data['prop_id']."/".$file_name)) {
							            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/owners/properties/".$property_data['prop_id']."/".$file_name);
							            array_push($filenames,$file_name);
							        }
							        else {
							            $filename=basename($file_name,$ext);
							            $newFileName=$filename.time().".".$ext;
							            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/owners/properties/".$property_data['prop_id']."/".$newFileName);
							            array_push($filenames,$newFileName);
							        }
							        
							    }
							    else {
							        array_push($error,"$file_name, ");
							    }
							}

							$filenamesData = implode(',',$filenames);
							$prop_condition = ['prop_id' => $property_data['prop_id']];
							$prop_image_data = ['prop_image' => $filenamesData];
					    	$property_image = $this->Home_model->update_record('properties',$prop_image_data,$prop_condition);
						

					

					if(isset($property))
					{
						header("Location: ".Base_path."/properties");
					}
					else
					{
						header("Location: ".Base_path."/properties_add");
					}
		     	}
		     	else
		     	{
		     		

			     		$condition = ['prop_alias' => $property_data['prop_alias']];
						$property_count = $this->Home_model->get_result('properties',$condition,'single');

						if(count($property_count) > 0)
						{
							echo '<div class="text-danger"><strong>Property Already Exists</strong></div>';	
							header("Location: ".Base_path."/properties_add");
						}
						else
						{
							$prop_address = $property_data['prop_no'].'|'.$property_data['prop_street'].'|'.$property_data['prop_city'].'|'.$property_data['prop_pincode'];
		     			
							$prop_data = ['prop_name' => $property_data['prop_name'],'prop_alias' => $property_data['prop_alias'],'area_sqft' => $property_data['area_sqft'],'area_sqm' => $property_data['area_sqm'],'budget_value'=> $property_data['budget_value'],'prop_desc' => $property_data['prop_desc'],'city_id' => $property_data['city_id'],'owner_name' => $property_data['owner_name'],'owner_proof' => $property_data['owner_proof'],'owner_contact' => $property_data['owner_contact'],'address'=> $prop_address,'lat'=>$property_data['lat'],'lang'=>$property_data['lang']];

							$property = $this->Home_model->insert_record('properties',$prop_data);
				     		

					     	$error=array();
							$filenames = array();
							$extension=array("jpeg","jpg","png","gif");
							
								foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
								    $file_name=$_FILES["files"]["name"][$key];
								    $file_tmp=$_FILES["files"]["tmp_name"][$key];
								    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

								    $property_upload_path = './uploads/owners/properties/'.$property;
								    if(in_array($ext,$extension)) {
								        if(!file_exists("./uploads/owners/properties/".$property."/".$file_name)) {
								            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/owners/properties/".$property."/".$file_name);
								            array_push($filenames,$file_name);
								        }
								        else {
								            $filename=basename($file_name,$ext);
								            $newFileName=$filename.time().".".$ext;
								            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/owners/properties/".$property."/".$newFileName);
								            array_push($filenames,$newFileName);
								        }
								        
								    }
								    else {
								        array_push($error,"$file_name, ");
								    }
								}

								$filenamesData = implode(',',$filenames);
								$prop_condition = ['prop_id' => $property];
								$prop_image_data = ['prop_image' => $filenamesData];
						    	$property_image = $this->Home_model->update_record('properties',$prop_image_data,$prop_condition);
							

				     		if(isset($property))
							{
								header("Location: ".Base_path."/properties");
							}
							else
							{
								header("Location: ".Base_path."/properties_add");
							}
						}
						
		     		}
					
		     		
		     	}
			}
		
	}

	function category_data_entry($type=null,$id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['categories'] = $this->Home_model->get_result('category');

			if($type == 'edit')
			{
				$cat_condition = "is_delete = 0";
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$data['request_from'] = '';
				$this->load->view('header',$data);
				$this->load->view('category_wise_data_entry',$data);
				$this->load->view('footer');
			}
			else if($type == 'enquiry')
			{
				$enq_condition = array('ce_id' => $id);
				$data['category_data'] = $this->Home_model->get_result('customer_enquiry',$enq_condition,'single');
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$data['request_from'] = 'customer_enquiry';
				$data['request_from_id'] = $id;
				$this->load->view('header',$data);
				$this->load->view('category_wise_data_entry',$data);
				$this->load->view('footer');
			}
			else if($type == 'customer_request')
			{
				$enq_condition = array('cr_id' => $id);
				$data['category_data'] = $this->Home_model->get_result('customer_request',$enq_condition,'single');
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$data['request_from'] = 'customer_request';
				$data['request_from_id'] = $id;
				$this->load->view('header',$data);
				$this->load->view('category_wise_data_entry',$data);
				$this->load->view('footer');
			}
			else if($type == 'customer_request_email')
			{
				$enq_condition = array('cr_id' => $id);
				$data['category_data'] = $this->Home_model->get_result('customer_request',$enq_condition,'single');
				$cust_email = $data['category_data']['cust_email'];

				$this->PricingEmailSend($cust_email);
				$email_data = ['email_sent' => 1];
				$email_condition = ['cr_id' => $id];
				$customer_request_email = $this->Home_model->update_roles('customer_request',$email_data,$email_condition);
				header("Location: ".Base_path.'customer_requests');

			}
			else if($type == 'customer_enquiry_email')
			{
				$enq_condition = array('ce_id' => $id);
				$data['category_data'] = $this->Home_model->get_result('customer_enquiry',$enq_condition,'single');
				$cust_email = $data['category_data']['cust_email'];

				$this->PricingEmailSend($cust_email);
				$email_data = ['email_sent' => 1];
				$email_condition = ['ce_id' => $id];
				$customer_enquiry_email = $this->Home_model->update_roles('customer_enquiry',$email_data,$email_condition);
				header("Location: ".Base_path.'customer_enquiry');

			}
			else
			{
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$cat_condition = ['is_delete' =>  0];
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$data['request_from'] = '';
				$this->load->view('header',$data);
				$this->load->view('category_wise_data_entry',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function category_data_entry_register()
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('category_id', 'Catagory', 'required');
		$this->form_validation->set_rules('common_city_id', 'City', 'required');
		$this->form_validation->set_rules('cust_name', 'Name', 'required');
		$this->form_validation->set_rules('cust_contact', 'Mobile No', 'required|regex_match[/^[0-9]{10}$/]');

		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 
	        
	        $category_cond = ['cat_id' => $this->input->post('category_id')];
			$cat_data  = $this->Home_model->get_result('category',$category_cond,'single');
			$cat_val = $cat_data['category_table_name'];
			$cat_id = $cat_data['cat_id'];

			$city_cond = ['city_id' => $this->input->post('common_city_id')];
			$city_data  = $this->Home_model->get_result('common_cities',$city_cond,'single');
			$city_name = $city_data['city_name'];
			$city_alias = $city_data['city_alias'];
			$common_city_id = $city_data['city_id'];
			
			$name = $this->input->post('cust_name');
			$alias = $alias_val;
			$city_name = $city_name;
			$city_alias = $city_alias;
			$email = $this->input->post('cust_email');
			$address = $this->input->post('cust_address');
			$cust_contact = $this->input->post('cust_contact');
			$about = $this->input->post('about');
			$request_from = $this->input->post('request_from');
			$request_from_id = $this->input->post('request_from_id');

			$cust_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($name));
			$alias = strtolower(str_replace(' ','-',$cust_alias));
			$alias_val = str_replace('--','-',$alias);

			$category_data['alias'] = $alias_val;
			$category_data['common_city_id'] = $common_city_id;
			$category_data['email'] = $email;
			$category_data['about'] = $about;
			$category_data['is_new_customer'] = 1;
			$category_data['created_by'] = $this->session->userdata('users')['user_id'];
			

			if($cat_val == 'beauty_parlors')
			{
				$category_data['parlor_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['parlor_address'] = $address;
				$category_data['parlor_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'building_material_suppliers')
			{
				$category_data['build_material_supplier'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['supplier_address'] = $address;
				$category_data['supplier_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'cabs')
			{
				$category_data['cab_name'] = $name;
				$category_data['cab_city_name'] = $city_name;
				$category_data['cab_city_alias'] = $city_alias;
				$category_data['cab_address'] = $address;
				$category_data['cab_mobile_no'] = $cust_contact;				
			}
			else if($cat_val == 'catering_services')
			{
					
				$category_data['caterer_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['caterer_address'] = $address;
				$category_data['caterer_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'covering_jwellery_shops')
			{
				$category_data['shop_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['shop_address'] = $address;
				$category_data['shop_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'electricians')
			{
				$category_data['electrician'] = $name;
				$category_data['elect_city_name'] = $city_name;
				$category_data['elect_city_alias'] = $city_alias;
				$category_data['elect_address'] = $address;
				$category_data['elect_mobile_no'] = $cust_contact;
				
			}
			else if($cat_val == 'hospitals')
			{
				$category_data['hospital'] = $name;
				$category_data['hospital_city_name'] = $city_name;
				$category_data['hospital_city_alias'] = $city_alias;
				$category_data['hospital_address'] = $address;
				$category_data['hospital_contact_no'] = $cust_contact;

			}
			else if($cat_val == 'lab_centres')
			{
				$category_data['lab_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['lab_address'] = $address;
				$category_data['lab_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'marriage_decorators')
			{
				$category_data['decorator_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['decorator_address'] = $address;
				$category_data['decorator_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'marriage_halls')
			{
				$category_data['marriage_hall'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['hall_address'] = $address;
				$category_data['hall_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'matrimonial_services')
			{
				$category_data['matrimonial_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['matrimonial_address'] = $address;
				$category_data['matrimonial_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'medicals')
			{
				$category_data['medical_name'] = $name;
				$category_data['med_city_name'] = $city_name;
				$category_data['med_city_alias'] = $city_alias;
				$category_data['medical_address'] = $address;
				$category_data['medical_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'painters')
			{
				$category_data['painter'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['painter_address'] = $address;
				$category_data['painter_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'photographers')
			{
					
				$category_data['photographer_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['address'] = $address;
				$category_data['mobile_no'] = $cust_contact;
				
			}
			else if($cat_val == 'plumbers')
			{
				$category_data['plumber'] = $name;
				$category_data['plumb_city_name'] = $city_name;
				$category_data['plumb_city_alias'] = $city_alias;
				$category_data['plumb_address'] = $address;
				$category_data['plumb_mobile_no'] = $cust_contact;
				
			}

	        if($cat_val != '' && isset($category_data))
	        {
	        	$profile_id = $this->Home_model->insert_record($cat_val,$category_data);

	        	if($request_from == 'customer_request')
	        	{
	        		$req_data = array('profile_id' => $profile_id,'cat_id' => $cat_id);
					$req_condition = array('cr_id' => $request_from_id);
					$res = $this->Home_model->update_record('customer_request',$req_data,$req_condition);
	        	}
	        	else if($request_from == 'customer_enquiry')
	        	{
	        		$enq_data = array('profile_id' => $profile_id,'cat_id' => $cat_id);
					$enq_condition = array('ce_id' => $request_from_id);
					$res = $this->Home_model->update_record('customer_enquiry',$enq_data,$enq_condition);

	        	}

	        }

            echo '1| <div class="text-success"><strong>Profile Added Success</strong></div>';
	     } 
	
	}

	function category_entry_list($table=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			if($table == '')
			{
				$data['categories'] = $this->Home_model->get_result('category');
				$data['page'] = 'view';
				$this->load->view('header',$data);
				$this->load->view('category_entry_list',$data);
				$this->load->view('footer');
			}
			else
			{
				$cond = array('category_table_name' => $table);
				$categories = $this->Home_model->get_result('category',$cond);
				$data['unique_id'] = $categories[0]['cat_ref_id'];
				$data['column_name'] = $categories[0]['cat_ref_name'];
				$data['profile_url'] = $categories[0]['cat_view_url'];
				$cat_cond = array('is_new_customer' => 1,'is_paid' => 0);
				$data['category_data'] = $this->Home_model->get_result($table,$cat_cond);
				$data['table_name'] = $table;
				$data['type'] = ucfirst($table);
				$data['page'] = 'list';

				$this->load->view('header',$data);
				$this->load->view('category_entry_list',$data);
				$this->load->view('footer');
			}
			
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function paid_category_entry_list($table=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			if($table == '')
			{
				$data['categories'] = $this->Home_model->get_result('category');
				$data['page'] = 'paid';
				$this->load->view('header',$data);
				$this->load->view('category_entry_list',$data);
				$this->load->view('footer');
			}
			else
			{
				$cond = array('category_table_name' => $table);
				$categories = $this->Home_model->get_result('category',$cond);
				$data['unique_id'] = $categories[0]['cat_ref_id'];
				$data['column_name'] = $categories[0]['cat_ref_name'];
				$data['profile_url'] = $categories[0]['cat_view_url'];
				$cat_cond = array('is_new_customer' => 1,'is_paid' => 0);
				$data['category_data'] = $this->Home_model->get_result($table,$cat_cond);
				$data['table_name'] = $table;
				$data['type'] = ucfirst($table);
				$data['page'] = 'view';

				$this->load->view('header',$data);
				$this->load->view('category_entry_list',$data);
				$this->load->view('footer');
			}
			
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function status_update()
	{
		$table = $this->input->post('table');
		$type = $this->input->post('type');
		$id = $this->input->post('id');
		$unique_id = $this->input->post('unique_id');
		$payment_amt = $this->input->post('payment_amt');

		date_default_timezone_set('Asia/Kolkata');
		$date = date('Y-m-d', time());
		
		if($type == 'verify')
		{
			if($table == 'enquiry')
			{
				$cond = ['ce_id' => $id];
				$cust_data  = $this->Home_model->get_result('customer_enquiry',$cond,'single');
				$cat_id = $cust_data['cat_id'];
				$profile_id = $cust_data['profile_id'];
				$cat_cond = ['cat_id' => $cat_id];
				$category_data  = $this->Home_model->get_result('category',$cat_cond,'single');
				$table_name = $category_data['category_table_name'];
				$unique_id = $category_data['cat_ref_id'];

				$update_data = array('is_verified' => 1);
				$update_condition = array($unique_id => $profile_id);
				$res = $this->Home_model->update_record($table_name,$update_data,$update_condition);

			}
			else if($table == 'request')
			{
				$cond = ['cr_id' => $id];
				$cust_data  = $this->Home_model->get_result('customer_request',$cond,'single');
				$cat_id = $cust_data['cat_id'];
				$profile_id = $cust_data['profile_id'];
				$cat_cond = ['cat_id' => $cat_id];
				$category_data  = $this->Home_model->get_result('category',$cat_cond,'single');
				$table_name = $category_data['category_table_name'];
				$unique_id = $category_data['cat_ref_id'];

				$update_data = array('is_verified' => 1);
				$update_condition = array($unique_id => $profile_id);
				$res = $this->Home_model->update_record($table_name,$update_data,$update_condition);
			}
			else
			{
				$update_data = array('is_verified' => 1);
				$update_condition = array($unique_id => $id);
				$res = $this->Home_model->update_record($table,$update_data,$update_condition);
				echo $this->db->last_query();
			}
		}
		else if($type == 'payment')
		{
			if($table == 'enquiry')
			{
				$cond = ['ce_id' => $id];
				$cust_data  = $this->Home_model->get_result('customer_enquiry',$cond,'single');
				$cat_id = $cust_data['cat_id'];
				$profile_id = $cust_data['profile_id'];
				$cat_cond = ['cat_id' => $cat_id];
				$category_data  = $this->Home_model->get_result('category',$cat_cond,'single');
				$table_name = $category_data['category_table_name'];
				$unique_id = $category_data['cat_ref_id'];

				$update_data = array('is_paid' => 1,'payment_date' => $date,'payment_amt' => $payment_amt);
				$update_condition = array($unique_id => $profile_id);
				$res = $this->Home_model->update_record($table_name,$update_data,$update_condition);

			}
			else if($table == 'request')
			{
				$cond = ['cr_id' => $id];
				$cust_data  = $this->Home_model->get_result('customer_request',$cond,'single');
				$cat_id = $cust_data['cat_id'];
				$profile_id = $cust_data['profile_id'];
				$cat_cond = ['cat_id' => $cat_id];
				$category_data  = $this->Home_model->get_result('category',$cat_cond,'single');
				$table_name = $category_data['category_table_name'];
				$unique_id = $category_data['cat_ref_id'];

				$update_data = array('is_paid' => 1,'payment_date' => $date,'payment_amt' => $payment_amt);
				$update_condition = array($unique_id => $profile_id);
				$res = $this->Home_model->update_record($table_name,$update_data,$update_condition);
			}
			else
			{
				$update_data = array('is_paid' => 1,'payment_date' => $date,'payment_amt' => $payment_amt);
				$update_condition = array($unique_id => $id);
				$res = $this->Home_model->update_record($table,$update_data,$update_condition);
				echo $this->db->last_query();
			}
		}
		else if($type == 'remove')
		{
			$update_data = array('is_delete' => 1);

			if($table == 'enquiry')
			{
				$update_condition = array('ce_id' => $id);
				$table_name = 'customer_enquiry';
			}
			else if($table == 'request')
			{
				$update_condition = array('cr_id' => $id);
				$table_name = 'customer_request';
			}


			$res = $this->Home_model->update_record($table_name,$update_data,$update_condition);
		}
	
		if($res)
		{
			echo '1| <div class="text-danger"><strong>Profile '.ucfirst($type).' Successfully</strong></div>';
		}
	}

	function category_gallery($type=null,$id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			
			if($type == 'update')
			{

				$cat_id = $this->input->post('cat_id');
				$profile_id = $this->input->post('cat_ref_id');

				$error=array();
				$filenames = array();
				$extension=array("jpeg","jpg","png","gif");
				$filenamesData = '';
				
				if (!file_exists("./uploads/category/".$cat_id."/".$profile_id."/")) {
				    mkdir("./uploads/category/".$cat_id."/".$profile_id."/", 0777, true);
				}

					foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
					    $file_name=$_FILES["files"]["name"][$key];
					    $file_tmp=$_FILES["files"]["tmp_name"][$key];
					    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

					    //$property_upload_path = './uploads/category/'.$_POST['cat_id'];
					    if(in_array($ext,$extension)) {
					        if(!file_exists("./uploads/category/".$cat_id."/".$profile_id."/".$file_name)) {
					            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$file_name);
					            array_push($filenames,$file_name);
					        }
					        else {
					            $filename=basename($file_name,$ext);
					            $newFileName=$filename.time().".".$ext;
					            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$newFileName);
					            array_push($filenames,$newFileName);
					        }
					        
					    }
					    else {
					        array_push($error,"$file_name, ");
					    }
					}

				$filenamesData = implode(',',$filenames);
				

				$condition = ['cat_id' => $cat_id,'profile_id' => $profile_id];
				$gallery = $this->Home_model->is_already_exist('category_gallery',$condition);
		    	if(count($gallery) > 0)
				{
					$profile_images = $gallery['profile_image'].','.$filenamesData;
					$profile_images = ltrim($profile_images, ',');
					$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $profile_id,'profile_image' => $profile_images];
		    		$category_gallery = $this->Home_model->update_record('category_gallery',$prop_image_data,$condition);
		    	}
		    	else
		    	{
		    		$filenamesData = ltrim($filenamesData, ',');
		    		$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $profile_id,'profile_image' => $filenamesData];
		    		$category_gallery = $this->Home_model->insert_record('category_gallery',$prop_image_data);
		    	}

				header("Location: ".Base_path."/category_gallery");
			}
			else
			{
				$cat_condition = ['is_delete' =>  0];
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$this->load->view('header',$data);
				$this->load->view('category_gallery',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	function is_already_exist($type=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			if($type == 'properties')
			{
				$prop_alias = $_POST['prop_alias'];
				$condition = ['prop_alias' => $prop_alias];
				$result = $this->Home_model->is_already_exist('properties',$condition);
			}
			else if($type == 'employee')
			{
				$email = $_POST['email'];
				$condition = ['user_email' => $email];
				$result = $this->Home_model->is_already_exist('users',$condition);
			}
		
			if(count($result) > 0)
			{
				echo '1| <div class="text-danger"><strong>Employee Already Exists</strong></div>';
			}
			else
			{
				echo '0|';
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}
	
	function download_images()
	{
	    $image_data  = $this->Home_model->get_photography();
		$cat_id = 11;
		$filenames = array();
		$image_file_names = '';
			
		foreach($image_data as $row)
		{
			$profile_id = $row['photographer_id'];
			$image_url = 'http:'.$row['image_url'];
			$file_name_val = explode('/',$row['image_url']);
			$file_name = $file_name_val[count($file_name_val)-1];
			$image_file_name = basename($file_name);
			
			
			if($profile_id == $row['photographer_id']);
			{
				//array_push($filenames,$image_file_name);
				$filenames[$profile_id][] = $image_file_name;
				//$profile_images = implode(',',array_unique($filenames));
				
			}

			/*
			$profile_id = $profile_id;
			if (!file_exists("./uploads/category/".$cat_id."/".$profile_id."/")) {
			    mkdir("./uploads/category/".$cat_id."/".$profile_id."/", 0777, true);
			}

			$img =  "./uploads/category/".$cat_id."/".$profile_id."/".$image_file_name;
			file_put_contents($img, file_get_contents($image_url));
            */

		}
		
		if($filenames)
		{
			foreach($filenames as $key => $value)
			{
				$filenamesData = implode(',',$value);
				$condition = ['cat_id' => $cat_id,'profile_id' => $key];
				$gallery = $this->Home_model->is_already_exist('category_gallery',$condition);
		    	if(count($gallery) > 0)
				{
					$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $key,'profile_image' => $filenamesData];
					$category_gallery = $this->Home_model->update_record('category_gallery',$prop_image_data,$condition);	
				}
				else
				{
					$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $key,'profile_image' => $filenamesData];
					$category_gallery = $this->Home_model->insert_record('category_gallery',$prop_image_data);	
				}
			}	
		}
	}
	
	function category_analytics($cat_id = null,$city_id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			date_default_timezone_set('Asia/Kolkata');
			$date = date('Y-m-d', time());
			if($cat_id != '' && $city_id == '')
			{
				$cat_condition = array('cat_id'=> $cat_id);
				$category = $this->Home_model->get_result('category',$cat_condition);
				$cat_table = $category[0]['category_table_name'];
				$cat_ref_id = $category[0]['cat_ref_id'];
				$data['city_category_analytics'] = $this->Home_model->get_city_category_analytics($date,$cat_id,$cat_table,$cat_ref_id);
				$data['page'] = 'Category';
			}
			else if($cat_id != '' && $city_id != '')
			{
				$cat_condition = array('cat_id'=> $cat_id);
				$category = $this->Home_model->get_result('category',$cat_condition);
				$cat_table = $category[0]['category_table_name'];
				$cat_ref_id = $category[0]['cat_ref_id'];
				$cat_ref_name = $category[0]['cat_ref_name'];
				$data['city_wise_category_analytics'] = $this->Home_model->get_city_wise_category_analytics($date,$cat_id,$cat_table,$cat_ref_id,$cat_ref_name,$city_id);
				$data['page'] = 'CityCategory';
			}
			else
			{
			    $data['category_analytics'] = $this->Home_model->get_category_analytics($date);
				$count_cond = array('date' => $date);
	      		$data['result_data'] = $this->Home_model->get_result('category_analytics_info',$count_cond); 
	      		$data['today_count'] = count($data['result_data']);
				$data['page'] = 'Main';
			}
			
			$this->load->view('header',$data);
			$this->load->view('category_analytics',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

    function category_ranking_analytics()
	{
		if(!empty($this->session->userdata('users')))
		{
			date_default_timezone_set('Asia/Kolkata');
			$date = date('Y-m-d', time());
		  	$data['ranking_analytics'] = $this->Home_model->get_category_ranking_analytics($date);
		  
			$count_cond = array('date' => $date);
	  		$data['result_data'] = $this->Home_model->get_result('category_analytics_info',$count_cond); 
	  		$data['today_count'] = count($data['result_data']);
			$data['type'] = 'Ranking';


			$this->load->view('header',$data);
			$this->load->view('customers/notes_analytics',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function city_category_analytics($preview_date=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			
		  //$preview_date = json_decode($preview_date);
		  $count_cond = array('date' => $preview_date);
	      $data['result_data'] = $this->Home_model->get_result('notes_analytics_info',$count_cond); 

		  	$this->load->view('header',$data);
			$this->load->view('dashboard/notes_preview',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function sendSMS()
	{
		$api_key = '4602D619EADDB7';
		$contacts = '9600563280';
		$from = 'SHTSMS';
		$sms_text = urlencode('Hello People, have a great day');

		//Submit to server

		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL, "http://test.shootbulksms.com/app/smsapi/index.php");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS, "key=".$api_key."&campaign=0&routeid=35&type=text&contacts=".$contacts."&senderid=".$from."&msg=".$sms_text);
		$response = curl_exec($ch);
		curl_close($ch);
		echo $response;
	}
	
	function PricingEmailSend($to)
	{
		$this->load->library('email');

		//SMTP & mail configuration
		$config = array(
		    'protocol'  => 'smtp',
		    'smtp_host' => 'tcp://smtp.hostinger.in',
		    'smtp_port' => 587,
		    'smtp_user' => 'info@seemore.in',
		    'smtp_pass' => 'dveCGuH8kU$',
		    'mailtype'  => 'html',
		    'charset'   => 'utf-8'
		);
		$this->email->initialize($config);
		$this->email->set_mailtype("html");
		$this->email->set_newline("\r\n");

		
		//$htmlContent = $this->load->view('pricing');
		$htmlContent = '<!DOCTYPE html>
						<html lang="en">
						  <head>
						    <meta charset="utf-8">
						    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
						    <meta name="description" content="">
						    <meta name="author" content="">

						    <title>Pricing List</title>
						    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
						    <link href="<?php echo Base_path;?>assets/css/bootstrap/bootstrap.min.css" rel="stylesheet">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/font-awesome-4.7.0/css/font-awesome.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/animate/animate.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.carousel.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/owl-carousel/owl.theme.default.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/fullcalendar.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/semantic.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/seemore.min.css">
						    <link rel="stylesheet" href="<?php echo Base_path;?>assets/css/mobiscroll.jquery.min.css">
						    <link href="https://cdnjs.cloudflare.com/ajax/libs/select2/4.0.10/css/select2.min.css" rel="stylesheet"/>
						    <!-- <link href="https://cdn.datatables.net/1.11.4/css/jquery.dataTables.min.css" rel="stylesheet"/> -->
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"/>
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css"/>
						    <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css"/>
						     
						  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/jquery-typeahead/2.11.2/jquery.typeahead.min.css"/>

						    <link rel="stylesheet" type="text/css" href="https://cdnjs.cloudflare.com/ajax/libs/toastr.js/latest/css/toastr.min.css">
						    <link rel="shortcut icon" href="<?php echo Base_path;?>assets/img/favicon.ico" />

						    <!-- Global Stylesheets -->
						    <link href="https://fonts.googleapis.com/css?family=Roboto+Condensed:300,300i,400,400i,700,700i" rel="stylesheet">
						    <link href="css/bootstrap/bootstrap.min.css" rel="stylesheet">
						    <link rel="stylesheet" href="font-awesome-4.7.0/css/font-awesome.min.css">
						    <link rel="stylesheet" href="css/animate/animate.min.css">
						    <link rel="stylesheet" href="css/owl-carousel/owl.carousel.min.css">
						    <link rel="stylesheet" href="css/owl-carousel/owl.theme.default.min.css">
						    <link rel="stylesheet" href="css/style.css">


						    <!-- Core Stylesheets -->
						    <link rel="stylesheet" href="css/pricing.css"> 
						  </head>

						  <body id="page-top">
						    <section id="price">  
						        <div class="container">
						            <span style="font-size:x-large;"> Thank you for contacting us.
						            <br><br><br> 
						            We appreciate your interest in our services and we are happy to provide you with a quote.</span>
						            <br><br><br>
						                
						            <div class="row">
						                <table class="table table-bordered">
						                	<thead>
						                		<tr>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Standard<h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Business</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>Premium</h3></td>
						                		</tr>
						                	</thead>
						                	<tbody>
						                		<tr>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 499 <br><br> Per Year</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 999 <br><br> Per Year</h3></td>
						                			<td style="padding: 8px;line-height: 1.42857143;vertical-align: top;border: 1px solid #333;width:150px;text-align:center"><h3>₹ 1999 <br><br> Per Year</h3></td>
						                		</tr>
						                	</tbody>
						                </table
						            </div>
						            <br><br>
						            <a href="https://www.seemore.in/pricing/'.json_encode($to).'">Click Here to Join With Us</a>
						            <br><br>
						             <span style="font-size:large;">
						            Thank you for choosing us, and we look forward to serving you in the future.
						            <br><br>
						            Best regards,
						            <br>
						            Seemore.in
						            </span>
						        </div>
						    </section>
						  </body>
						</html>
						';

		$this->email->to($to);
		$this->email->from('info@seemore.in','Seemore.in');
		$this->email->subject('Seemore.in - Thank you for choosing us');
		$this->email->message($htmlContent);

		//Send email
		$this->email->send();
	}

    public function customer_package_requests()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['is_delete' => 0];
			$data['customer_package_requests'] = $this->Home_model->get_result('customer_response',$condition,null,'created_date','DESC');
			$this->load->view('header',$data);
			$this->load->view('customers/customer_package_requests',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	public function getRankingAnalytics()
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['ranking_data'] = $this->Home_model->getRankingAnalytics();
			$this->load->view('header',$data);
			$this->load->view('customers/ranking_analytics',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	public function profile_preview($cat_id,$args)
	{
		if(!empty($this->session->userdata('users')))
		{
			$agrs_data = explode('|',base64_decode($args));
			$table_name = $agrs_data[0];
			$column_name = $agrs_data[1];
			$profile_id = $agrs_data[2];
			$profile_name = $agrs_data[3];

			
			$data['profile_chart'] = $this->library->get_profile_table_data($table_name,$column_name,$profile_id,$profile_name,$cat_id);
			$data['profile_name'] = $data['profile_chart'][0][$profile_name];
			$this->load->view('header',$data);
			$this->load->view('customers/profile_preview',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	public function ipl_matches()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['completed' => 0];
			$data['ipl_matches'] = $this->Home_model->get_result('ipl_matches',$condition,null,'match_id','ASC');
			$this->load->view('header',$data);
			$this->load->view('ipl/ipl_matches',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	public function update_match()
	{
		if(!empty($this->session->userdata('users')))
		{
			$condition = ['ref_id' => $_POST['ref_id']];
			$role_data = ['completed' => 1];
			$role = $this->Home_model->update_record('ipl_matches',$role_data,$condition);
			echo '1| <div class="text-success"><strong>Match Updated Success</strong></div>';
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

    function sendWhatsappSMS()
	{
		
		
		$api_key = '35f97ec665dc198871ee75411e5f4236';
		$contacts = '+919600563280';
		$from = 'SEEMORE';
		$sms_text = urlencode('Hello People, have a great day');

		//Submit to server

		$ch = curl_init();
		curl_setopt($ch,CURLOPT_URL, "https://app.wmsqr.in/api/createinstance.php?access_token=35f97ec665dc198871ee75411e5f4236");
		curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		curl_setopt($ch, CURLOPT_POST, 1);
		curl_setopt($ch, CURLOPT_POSTFIELDS,"https://app.wmsqr.in/api/send.php?number=9600563280&type=text&message=test%20message&instance_id=609ACF283XXXX&access_token=35f97ec665dc198871ee75411e5f4236");
		$response = curl_exec($ch);
		curl_close($ch);
		echo $response;
		

        /*
		 $instance = '35f97ec665dc198871ee75411e5f4236'; 
		 $whatsapp_number = '919600563280'; // with country Code  
		 $content = 'Hello World'; 

		 $url = "http://whatsappsms.domain.in/api/sendText?token=".$instance."&phone=".$whatsapp_number."&message=".urlencode($content)."";
		 $ch = curl_init();
		 // set url
		 curl_setopt($ch, CURLOPT_URL,$url);
		 //return the transfer as a string
		 curl_setopt($ch, CURLOPT_RETURNTRANSFER, 1);
		 curl_close($ch);
		 */

	}
	
	function category_city_mapping()
	{
		
		$column = array('school_id','common_city_id');
		$condition = "school_id BETWEEN 50000 AND 55000 ";
		$cat_res = $this->Home_model->get_selected_result('schools',$column,$condition);
       	foreach($cat_res as $cat1)
		{
			if($cat1['common_city_id'] != '')
			{
				$map_condition = array('cat_ref_id' => $cat1['school_id'],'city_id' => $cat1['common_city_id'],'cat_id' => 17);
		
		    	$city_map = $this->Home_model->is_already_exist('category_city_mapping',$map_condition);
		    	if(count($city_map) == 0)
				{
				
					$insert_data = array('cat_ref_id' => $cat1['school_id'],'city_id' => $cat1['common_city_id'],'cat_id' => 17);

					$res = $this->Home_model->insert_record('category_city_mapping',$insert_data);
				}
			}
			

		}
	
	}
	
	
	function topSearch()
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['top_data'] = $this->Home_model->getTopSearch();
			$this->load->view('header',$data);
			$this->load->view('customers/top_search',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	
	}

	public function topSearchCSV()
	{
		$top_search_data = $this->Home_model->getTopSearch();
			

		if(count($top_search_data) > 0)
		{
			// file name
	        $filename = 'top_search_'.date('Ymd').'.csv';
	        header("Content-Description: File Transfer");
	        header("Content-Disposition: attachment; filename=$filename");
	        header("Content-Type: application/csv; ");
	 
	        // file creation
	        $file = fopen('php://output', 'w');
	 
	        $header = array("Category","Name","City","Conatct","Visitors Count","URL");
	        
	       fputcsv($file, $header);
	 		
	 		// echo '<pre>';
	 		// print_r($top_search_data);
	 		$i = 1;
	        foreach ($top_search_data as $row1){
	        		$selected_columns = array($row1->cat_ref_name,$row1->contact_no,'common_cities.city_name');
                    $table_value = $this->library->get_table_data_value($row1->category_table_name,$row1->column_name,$row1->cat_ref_id,$selected_columns);
                    
                      $cat_ref_name = $row1->cat_ref_name;
                      $city_name = $table_value->city_name;
                      $contact_no = $row1->contact_no;
                      
                      $args = base64_encode($row1->category_table_name.'|'.$row1->column_name.'|'.$row1->cat_ref_id.'|'.$row1->cat_ref_name);
                      $url = base_url().'profile_preview/'.$row1->cat_id.'/'.$args;
	        	fputcsv($file,array($row1->category_table_name,$table_value->$cat_ref_name,$city_name,$table_value->$contact_no,$row1->count,$url));
	            $i++;
	        }
	 
	        fclose($file);
	        exit;
		}
		else
		{
			header("Location: ".Base_path."services");
		}
        
    }
	
	
    function website_entry($type=null,$id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['categories'] = $this->Home_model->get_result('category');

			if($type == 'edit')
			{
				$web_condition = array('ws_id' => $id);
				$website = $this->Home_model->get_result('websites',$web_condition);

				$cat_id = $website[0]['cat_id'];
				$profile_id = $website[0]['profile_id'];

				$cat_cond = array('cat_id' => $cat_id);
				$category = $this->Home_model->get_result('category',$cat_cond);
				$category_table_name = $category[0]['category_table_name'];
				$table_id = $category[0]['cat_ref_id'];
				
				$data['website'] = $website;
				$data['website_services'] = $this->Home_model->get_result('website_services',$web_condition);
				$data['website_teams'] = $this->Home_model->get_result('website_teams',$web_condition);
				$data['website_gallery'] = $this->Home_model->get_result('website_gallery',$web_condition);
				
				$cat_condition = "is_delete = 0";
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$data['request_from'] = 'edit';

				$temp_columns = array('wt_id','template_name');
				$data['website_templates'] = $this->Home_model->get_selected_result('website_templates',$temp_columns,$cat_cond);
				$service_columns = array('wst_id','service_title','service_desc');
				$data['website_services_templates'] = $this->Home_model->get_selected_result('website_services_templates',$service_columns,$cat_cond);
				$data['color_pallets'] = $this->Home_model->get_result('website_color_pallets');

				$this->load->view('header',$data);
				$this->load->view('website/website_entry',$data);
				$this->load->view('footer');
			}
			else
			{
				$data['common_cities'] = $this->Home_model->get_result('common_cities');
				$cat_condition = ['is_delete' =>  0];
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$data['request_from'] = '';

				$this->load->view('header',$data);
				$this->load->view('website/website_entry',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	public function website_entry_register($type=null)
	{
		$this->load->library('form_validation');
		$this->form_validation->set_rules('category_id', 'Catagory', 'required');
		$this->form_validation->set_rules('common_city_id', 'City', 'required');
		$this->form_validation->set_rules('cust_contact', 'Mobile No', 'required');

		if ($this->form_validation->run() == FALSE) { 
	    	 $message= '<div class="text-danger"><ul>';
				$message.= validation_errors();
				$message.= '</ul></div>';
				echo '0| ' .$message;
	     } 
	     else 
	     { 
	        
	        $category_cond = ['cat_id' => $this->input->post('category_id')];
			$cat_data  = $this->Home_model->get_result('category',$category_cond,'single');
			$cat_val = $cat_data['category_table_name'];
			$cat_id = $cat_data['cat_id'];
			$table_id = $cat_data['cat_ref_id'];

			$city_cond = ['city_id' => $this->input->post('common_city_id')];
			$city_data  = $this->Home_model->get_result('common_cities',$city_cond,'single');
			$city_name = $city_data['city_name'];
			$city_alias = $city_data['city_alias'];
			$common_city_id = $city_data['city_id'];
			
			$name = $this->input->post('cust_name');
			$alias = $alias_val;
			$city_name = $city_name;
			$city_alias = $city_alias;
			$email = $this->input->post('cust_email');
			$address = $this->input->post('cust_address');
			$cust_contact = $this->input->post('cust_contact');
			$about = $this->input->post('about');
			$request_from = $this->input->post('request_from');
			$request_from_id = $this->input->post('request_from_id');


			$home_title = $this->input->post('home_title');
			$profile_email = $this->input->post('profile_email');
			$profile_whatsapp = $this->input->post('profile_whatsapp');
			$profile_address = $this->input->post('profile_address');
			$profile_contact_no = $this->input->post('profile_contact_no');
			$our_work = $this->input->post('our_work');
			$our_vision = $this->input->post('our_vision');
			$our_mission = $this->input->post('our_mission');
			$about_1 = $this->input->post('about_1');
			$about_2 = $this->input->post('about_2');
			$service_title = $this->input->post('service_title');
			$service_content = $this->input->post('service_content');
			$team_title = $this->input->post('team_title');
			$team_gender = $this->input->post('team_gender');
			$team_content = $this->input->post('team_content');
			$cust_id = $this->input->post('cat_ref_id_value');
			$lat = $this->input->post('lat');
			$lang = $this->input->post('lang');
			$colorPalletID = $this->input->post('colorPalletID');


			$cust_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($name));
			$alias = strtolower(str_replace(' ','-',$cust_alias));
			$alias_val = str_replace('--','-',$alias);

			$category_data['alias'] = $alias_val;
			$category_data['common_city_id'] = $common_city_id;
			$category_data['email'] = $email;
			$category_data['about'] = $about;
			$category_data['is_new_customer'] = 1;
			$category_data['created_by'] = $this->session->userdata('users')['user_id'];
			

			if($cat_val == 'beauty_parlors')
			{
				$category_data['parlor_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['parlor_address'] = $address;
				$category_data['parlor_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'building_material_suppliers')
			{
				$category_data['build_material_supplier'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['supplier_address'] = $address;
				$category_data['supplier_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'cabs')
			{
				$category_data['cab_name'] = $name;
				$category_data['cab_city_name'] = $city_name;
				$category_data['cab_city_alias'] = $city_alias;
				$category_data['cab_address'] = $address;
				$category_data['cab_mobile_no'] = $cust_contact;				
			}
			else if($cat_val == 'catering_services')
			{
					
				$category_data['caterer_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['caterer_address'] = $address;
				$category_data['caterer_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'covering_jwellery_shops')
			{
				$category_data['shop_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['shop_address'] = $address;
				$category_data['shop_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'electricians')
			{
				$category_data['electrician'] = $name;
				$category_data['elect_city_name'] = $city_name;
				$category_data['elect_city_alias'] = $city_alias;
				$category_data['elect_address'] = $address;
				$category_data['elect_mobile_no'] = $cust_contact;
				
			}
			else if($cat_val == 'hospitals')
			{
				$category_data['hospital'] = $name;
				$category_data['hospital_city_name'] = $city_name;
				$category_data['hospital_city_alias'] = $city_alias;
				$category_data['hospital_address'] = $address;
				$category_data['hospital_contact_no'] = $cust_contact;

			}
			else if($cat_val == 'lab_centres')
			{
				$category_data['lab_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['lab_address'] = $address;
				$category_data['lab_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'marriage_decorators')
			{
				$category_data['decorator_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['decorator_address'] = $address;
				$category_data['decorator_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'marriage_halls')
			{
				$category_data['marriage_hall'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['hall_address'] = $address;
				$category_data['hall_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'matrimonial_services')
			{
				$category_data['matrimonial_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['matrimonial_address'] = $address;
				$category_data['matrimonial_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'medicals')
			{
				$category_data['medical_name'] = $name;
				$category_data['med_city_name'] = $city_name;
				$category_data['med_city_alias'] = $city_alias;
				$category_data['medical_address'] = $address;
				$category_data['medical_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'painters')
			{
				$category_data['painter'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['painter_address'] = $address;
				$category_data['painter_contact_no'] = $cust_contact;
				
			}
			else if($cat_val == 'photographers')
			{
					
				$category_data['photographer_name'] = $name;
				$category_data['city_name'] = $city_name;
				$category_data['city_alias'] = $city_alias;
				$category_data['address'] = $address;
				$category_data['mobile_no'] = $cust_contact;
				
			}
			else if($cat_val == 'plumbers')
			{
				$category_data['plumber'] = $name;
				$category_data['plumb_city_name'] = $city_name;
				$category_data['plumb_city_alias'] = $city_alias;
				$category_data['plumb_address'] = $address;
				$category_data['plumb_mobile_no'] = $cust_contact;
				
			}


			
	        if($cat_val != '' && !empty($category_data))
	        {

	        	$profile_cond = [$table_id => $cust_id];
				$prof_data  = $this->Home_model->get_result($cat_val,$profile_cond,'single');

				$profile_alias = $prof_data['alias'];
				

				$website_id = $this->input->post('website_id');
				$profile_id = $this->input->post('cat_ref_id_value');


				if(!empty($profile_id))
				{
					// $p_cond = [$table_id => $cust_id];
			        // $profile_update = $this->Home_model->update_record($cat_val,$category_data,$p_cond);

			        $website_id = $this->input->post('website_id');
					if(!empty($website_id))
					{
						$website_data = array('home_title' => $home_title,'our_work' => $our_work,'our_vision' => $our_vision,'our_mission' => $our_mission,'about_1' => $about_1,'about_2' => $about_2,'lat' => $lat,'lang' => $lang,'address' => $profile_address,'contact_no' => $profile_contact_no,'whatsapp_contact' => $profile_whatsapp,'email' => $profile_email,'color_pallet_id' => $colorPalletID,'ws_alias' => $profile_alias);

						$web_cond = array('ws_id' => $website_id);
			        	$website = $this->Home_model->update_record('websites',$website_data,$web_cond);

			        	$service_ids = $this->input->post('service_id');

			        	if(!empty($service_ids))
						{
							for($p = 0;$p < count($service_ids);$p++)
							{
								if(!empty($service_ids[$p]) && !empty($service_title[$p]))
								{

									$services_data = array('service_title' => $service_title[$p], 'service_content' => $service_content[$p]);

									$ser_cond = array('wss_id' => $service_ids[$p]);
									$services = $this->Home_model->update_record('website_services',$services_data,$ser_cond);
								}
							}
						}
						else
						{
							if(!empty($service_title))
							{
								for($k = 0;$k < count($service_title);$k++)
								{
									$web_service_data['service_title'][] = $service_title[$k];
								}
							}

							if(!empty($service_content))
							{
								for($l = 0;$l < count($service_content);$l++)
								{
									$web_service_data['service_content'][] = $service_content[$l];
								}
							}

							if(!empty($web_service_data['service_title']))
							{
								for($p = 0;$p < count($web_service_data['service_title']);$p++)
								{
									if(!empty($web_service_data['service_title'][$p]) && !empty($web_service_data['service_content'][$p]))
									{

										$services_data = array('ws_id' => $website_id,'service_title' => $web_service_data['service_title'][$p], 'service_content' => $web_service_data['service_content'][$p]);

										$services = $this->Home_model->insert_record('website_services',$services_data);
									}
								}
							}

						}

						$team_ids = $this->input->post('team_id');

			        	if(!empty($team_ids))
						{
							for($q = 0;$q < count($team_ids);$q++)
							{
								if(!empty($team_ids[$q]) && !empty($team_title[$q]) && !empty($team_gender[$q]))
								{

									$teams_data = array('team_title' => $team_title[$q],'team_gender' => $team_gender[$q], 'team_content' => $team_content[$q]);

									$team_cond = array('wt_id' => $team_ids[$q]);
									$services = $this->Home_model->update_record('website_teams',$teams_data,$team_cond);
								}
							}
						}
						else
						{
							if(!empty($team_title))
							{
								for($m = 0;$m < count($team_title);$m++)
								{
									$web_team_data['team_title'][] = $team_title[$m];
								}
							}

							if(!empty($team_content))
							{
								for($n = 0;$n < count($team_content);$n++)
								{
									$web_team_data['team_content'][] = $team_content[$n];
								}
							}

							if(!empty($team_gender))
							{
								for($o = 0;$o < count($team_gender);$o++)
								{
									$web_team_data['team_gender'][] = $team_gender[$o];
								}
							}

							if(!empty($web_team_data['team_title']))
							{
								for($q = 0;$q < count($web_team_data['team_title']);$q++)
								{
									if(!empty($web_team_data['team_title'][$q]) && !empty($web_team_data['team_content'][$q]))
									{

										$teams_data = array('ws_id' => $website_id,'team_title' => $web_team_data['team_title'][$q],'team_gender' => $web_team_data['team_gender'][$q], 'team_content' => $web_team_data['team_content'][$q]);

										$teams = $this->Home_model->insert_record('website_teams',$teams_data);
									}
								}
							}
						}


							$error=array();
							$filenames = array();
							$extension=array("jpeg","jpg","png","gif");
							$filenamesData = '';
							
							if (!file_exists("./uploads/category/".$cat_id."/".$profile_id."/")) {
							    mkdir("./uploads/category/".$cat_id."/".$profile_id."/", 0777, true);
							}

							if(!empty($_FILES["files"]["tmp_name"]))
							{
								foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
								    $file_name=$_FILES["files"]["name"][$key];
								    $file_tmp=$_FILES["files"]["tmp_name"][$key];
								    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

								    if(in_array($ext,$extension)) {
								        if(!file_exists("./uploads/category/".$cat_id."/".$profile_id."/".$file_name)) {
								            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$file_name);
								            array_push($filenames,$file_name);
								        }
								        else {
								            $filename=basename($file_name,$ext);
								            $newFileName=$filename.time().".".$ext;
								            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$newFileName);
								            array_push($filenames,$newFileName);
								        }
								        
								    }
								    else {
								        array_push($error,"$file_name, ");
								    }
								}
							}
								

							if(!empty($filenames))
							{
								foreach($filenames as $file)
								{
									$condition = ['ws_id' => $website_id,'profile_id' => $profile_id,'profile_image' => $file];
									$gallery = $this->Home_model->is_already_exist('website_gallery',$condition);
							    	if(count($gallery) > 0)
									{
										$prof_image_data = ['ws_id' => $website_id,'profile_id' => $profile_id,'profile_image' => $file];
							    		$website_gallery = $this->Home_model->update_record('website_gallery',$prof_image_data,$condition);
							    	}
							    	else
							    	{
							    		$prof_image_data = ['ws_id' => $website_id,'profile_id' => $profile_id,'profile_image' => $file];
							    		$website_gallery = $this->Home_model->insert_record('website_gallery',$prof_image_data);
							    	}
								}
								
							}


							$Logofilenames = array();

							if(!empty($_FILES["logo_files"]["tmp_name"]))
							{
								foreach($_FILES["logo_files"]["tmp_name"] as $key=>$tmp_name) {
								    $logo_file_name=$_FILES["logo_files"]["name"][$key];
								    $logo_file_tmp=$_FILES["logo_files"]["tmp_name"][$key];
								    $ext=pathinfo($logo_file_name,PATHINFO_EXTENSION);

								    if(in_array($ext,$extension)) {
								        if(!file_exists("./uploads/category/".$cat_id."/".$profile_id."/".$logo_file_name)) {
								            move_uploaded_file($logo_file_tmp=$_FILES["logo_files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$logo_file_name);
								            array_push($Logofilenames,$logo_file_name);

								        }
								        else {
								            $filename=basename($logo_file_name,$ext);
								            $newFileName=$filename.time().".".$ext;

								            echo $filename.' - '.$newFileName;
								            move_uploaded_file($logo_file_tmp=$_FILES["logo_files"]["tmp_name"][$key],"./uploads/category/".$cat_id."/".$profile_id."/".$newFileName);
								            array_push($Logofilenames,$newFileName);
								        }
								        
								    }
								    else {
								        array_push($logoError,"$logo_file_name, ");
								    }
								}
							}
								

							if(!empty($Logofilenames))
							{
								foreach($Logofilenames as $logofile)
								{
									$condition = ['ws_id' => $website_id];
									$logo_image_data = ['logo' => $logofile];
							    	$website_logo = $this->Home_model->update_record('websites',$logo_image_data,$condition);
								}
								
							}

							

			        }
			        else
			        {
			        	if($home_title != '')
			        	{
			        		$profile_city_id = $prof_data['common_city_id'];

				        	$website_data = array('profile_id' => $profile_id,'cat_id' => $cat_id, 'home_title' => $home_title,'our_work' => $our_work,'our_vision' => $our_vision,'our_mission' => $our_mission,'about_1' => $about_1,'about_2' => $about_2,'lat' => $lat,'lang' => $lang,'address' => $profile_address,'contact_no' => $profile_contact_no,'whatsapp_contact' => $profile_whatsapp,'email' => $profile_email,'color_pallet_id' => $colorPalletID,'ws_alias' => $profile_alias,'profile_city_id' => $profile_city_id);

				        	$website_id = $this->Home_model->insert_record('websites',$website_data);

							if(!empty($service_title))
							{
								for($k = 0;$k < count($service_title);$k++)
								{
									$web_service_data['service_title'][] = $service_title[$k];
								}
							}

							if(!empty($service_content))
							{
								for($l = 0;$l < count($service_content);$l++)
								{
									$web_service_data['service_content'][] = $service_content[$l];
								}
							}

							if(!empty($web_service_data['service_title']))
							{
								for($p = 0;$p < count($web_service_data['service_title']);$p++)
								{
									if(!empty($web_service_data['service_title'][$p]) && !empty($web_service_data['service_content'][$p]))
									{

										$services_data = array('ws_id' => $website_id,'service_title' => $web_service_data['service_title'][$p], 'service_content' => $web_service_data['service_content'][$p]);

										$services = $this->Home_model->insert_record('website_services',$services_data);
									}
								}
							}


							if(!empty($team_title))
							{
								for($m = 0;$m < count($team_title);$m++)
								{
									$web_team_data['team_title'][] = $team_title[$m];
								}
							}

							if(!empty($team_content))
							{
								for($n = 0;$n < count($team_content);$n++)
								{
									$web_team_data['team_content'][] = $team_content[$n];
								}
							}

							if(!empty($team_gender))
							{
								for($o = 0;$o < count($team_gender);$o++)
								{
									$web_team_data['team_gender'][] = $team_gender[$o];
								}
							}

							if(!empty($web_team_data['team_title']))
							{
								for($q = 0;$q < count($web_team_data['team_title']);$q++)
								{
									if(!empty($web_team_data['team_title'][$q]) && !empty($web_team_data['team_content'][$q]) && !empty($web_team_data['team_gender'][$q]))
									{

										$teams_data = array('ws_id' => $website_id,'team_title' => $web_team_data['team_title'][$q], 'team_gender' => $web_team_data['team_gender'][$q], 'team_content' => $web_team_data['team_content'][$q]);

										$teams = $this->Home_model->insert_record('website_teams',$teams_data);
									}
								}
							}
						}
			        }

			        header("Location: ".Base_path."websites");

				}
				else
				{

					$profile_id = $this->Home_model->insert_record($cat_val,$category_data);

		        	$profile_cond = [$table_id => $profile_id];
					$prof_data  = $this->Home_model->get_result($cat_val,$profile_cond,'single');

					$profile_alias = $prof_data['alias'];
					$profile_city_id = $prof_data['common_city_id'];

					$website_data = array('profile_id' => $profile_id,'cat_id' => $cat_id, 'home_title' => $home_title,'our_work' => $our_work,'our_vision' => $our_vision,'our_mission' => $our_mission,'about_1' => $about_1,'about_2' => $about_2,'lat' => $lat,'lang' => $lang,'address' => $profile_address,'contact_no' => $profile_contact_no,'whatsapp_contact' => $profile_whatsapp,'email' => $profile_email,'color_pallet_id' => $colorPalletID,'ws_alias' => $profile_alias,'profile_city_id' => $profile_city_id);

					if($home_title != '')
			        {
			        	$website_id = $this->Home_model->insert_record('websites',$website_data);

			        	if(!empty($service_title))
						{
							for($k = 0;$k < count($service_title);$k++)
							{
								$web_service_data['service_title'][] = $service_title[$k];
							}
						}

						if(!empty($service_content))
						{
							for($l = 0;$l < count($service_content);$l++)
							{
								$web_service_data['service_content'][] = $service_content[$l];
							}
						}

						if(!empty($web_service_data['service_title']))
						{
							for($p = 0;$p < count($web_service_data['service_title']);$p++)
							{
								if(!empty($web_service_data['service_title'][$p]) && !empty($web_service_data['service_content'][$p]))
								{

									$services_data = array('ws_id' => $website_id,'service_title' => $web_service_data['service_title'][$p], 'service_content' => $web_service_data['service_content'][$p]);

									$services = $this->Home_model->insert_record('website_services',$services_data);
								}
							}
						}


						if(!empty($team_title))
						{
							for($m = 0;$m < count($team_title);$m++)
							{
								$web_team_data['team_title'][] = $team_title[$m];
							}
						}

						if(!empty($team_content))
						{
							for($n = 0;$n < count($team_content);$n++)
							{
								$web_team_data['team_content'][] = $team_content[$n];
							}
						}

						if(!empty($team_gender))
						{
							for($o = 0;$o < count($team_gender);$o++)
							{
								$web_team_data['team_gender'][] = $team_gender[$o];
							}
						}

						if(!empty($web_team_data['team_title']))
						{
							for($q = 0;$q < count($web_team_data['team_title']);$q++)
							{
								if(!empty($web_team_data['team_title'][$q]) && !empty($web_team_data['team_content'][$q]) && !empty($web_team_data['team_gender'][$q]))
								{

									$teams_data = array('ws_id' => $website_id,'team_title' => $web_team_data['team_title'][$q], 'team_gender' => $web_team_data['team_gender'][$q], 'team_content' => $web_team_data['team_content'][$q]);

									$teams = $this->Home_model->insert_record('website_teams',$teams_data);
								}
							}
						}
					}

					 header("Location: ".Base_path."websites");
				}

	        	

	        }

          // echo '1| <div class="text-success"><strong>Profile Updated Success</strong></div>';
	     } 
	
	}

	
    function websites()
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['categories'] = $this->Home_model->get_result('category');
			$data['common_cities'] = $this->Home_model->get_result('common_cities');
			$cat_condition = ['is_delete' =>  0];
			$data['category'] = $this->Home_model->get_result('category',$cat_condition);
			$data['request_from'] = '';

			$website = $this->Home_model->get_websites();
			$data['websites'] = $website;

			$this->load->view('header',$data);
			$this->load->view('website/website_list',$data);
			$this->load->view('footer');
		
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	function delete_websites()
	{
		$ws_id = $this->input->post('ws_id');
		$condition = ['ws_id' => $ws_id];
		
		$this->Home_model->delete_record('website_teams',$condition);
		$this->Home_model->delete_record('website_gallery',$condition);
		$this->Home_model->delete_record('website_services',$condition);
		$this->Home_model->delete_record('websites',$condition);
		echo 1;
	}

	function color_pallets($category=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			$data['color_pallets'] = $this->Home_model->get_result('website_color_pallets');
			$this->load->view('header',$data);
			$this->load->view('color_pallets',$data);
			$this->load->view('footer');
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function add_color_pallets()
	{
		if(!empty($this->session->userdata('users')))
		{
			
			$color_id = $this->input->post('color_id');
			if(!empty($color_id))
			{
				$font_color = substr(strtoupper($this->input->post('font_color')),1);
				$bg_color = substr(strtoupper($this->input->post('bg_color')),1);
				$header_color = substr(strtoupper($this->input->post('header_color')),1);
				$additional_color = substr(strtoupper($this->input->post('additional_color')),1);
				
				$color_data = ['font_color' => $font_color,'bg_color' => $bg_color,'header_color' => $header_color,'additional_color' => $additional_color];
				$condition = ['wcp_id' => $color_id];
				$colors = $this->Home_model->update_record('website_color_pallets',$color_data,$condition);
				echo 1;
			}
			else
			{
				$font_color = substr(strtoupper($this->input->post('font_color')),1);
				$bg_color = substr(strtoupper($this->input->post('bg_color')),1);
				$header_color = substr(strtoupper($this->input->post('header_color')),1);
				$additional_color = substr(strtoupper($this->input->post('additional_color')),1);
				$col_condition = ['font_color' => $font_color,'bg_color' => $bg_color,'header_color' => $header_color,'additional_color' => $additional_color];
				$color_data_exists = $this->Home_model->get_result('website_color_pallets',$col_condition,'single');
				if(empty($color_data_exists))
				{
					$color_data = ['font_color' => $font_color,'bg_color' => $bg_color,'header_color' => $header_color,'additional_color' => $additional_color];
					$colors = $this->Home_model->insert_record('website_color_pallets',$color_data);
					echo 1;
				}
			}
			
	

		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	function removeColorPallet()
	{
		$color_id = $this->input->post('color_id');
		$condition = ['wcp_id' => $color_id];
		$images = $this->Home_model->delete_record('website_color_pallets',$condition);
		echo 1;
	}


	function removeGalleryItem()
	{
		$wg_id = $this->input->post('gal_id');
		$cat_id = $this->input->post('cat_id');
		
   		$gal_condition = ['wg_id' => $wg_id];
		$gallery_image_data = $this->Home_model->get_result('website_gallery',$gal_condition,'single');
	
		$image = $gallery_image_data['profile_image'];
		$profile_id = $gallery_image_data['profile_id'];

		unlink('./uploads/category/'.$cat_id.'/'.$profile_id.'/'.$image);
		
		$condition = ['wg_id' => $wg_id];
		$images = $this->Home_model->delete_record('website_gallery',$condition);


		echo 1;
	}

	function get_template_details()
	{
		$cat_id = $this->input->post('cat_id');
		$template_id = $this->input->post('template_id');
		$cust_name = $this->input->post('cust_name');
		
   		$temp_condition = ['cat_id' => $cat_id,'wt_id' => $template_id];
		$template_data = $this->Home_model->get_result('website_templates',$temp_condition,'single');
		
		$our_work = str_replace('[Business Name]',$cust_name,$template_data['our_work']);
		$our_vision = str_replace('[Business Name]',$cust_name,$template_data['our_vision']);
		$our_mission = str_replace('[Business Name]',$cust_name,$template_data['our_mission']);
		$about_1 = str_replace('[Business Name]',$cust_name,$template_data['about_1']);
		$about_2 = str_replace('[Business Name]',$cust_name,$template_data['about_2']);

		echo $our_work.'|'.$our_vision.'|'.$our_mission.'|'.$about_1.'|'.$about_2;
	}

	function get_service_template_details()
	{
		$cat_id = $this->input->post('cat_id');
		$template_id = $this->input->post('template_id');
		$cust_name = $this->input->post('cust_name');
		
   		$temp_condition = ['cat_id' => $cat_id,'wst_id' => $template_id];
		$template_data = $this->Home_model->get_result('website_services_templates',$temp_condition,'single');
		$service_title = str_replace('[Business Name]',$cust_name,$template_data['service_title']);
		$service_desc = str_replace('[Business Name]',$cust_name,$template_data['service_desc']);
		
		echo $service_title.'|'.$service_desc;
	}


	function get_cat_templates()
	{
		$cat_id = $this->input->post('category');
		$temp_condition = ['cat_id' => $cat_id];
		$template_data = $this->Home_model->get_result('website_templates',$temp_condition);
		
		$result = '';
		foreach($template_data as $row1)
		{
			$result .= "<option value=".$row1['wt_id'].">".$row1['template_name']."</option>";
		}
		
		echo $result;
		
	}

    
	function get_category_details()
	{
		if(!empty($this->session->userdata('users')))
		{
			$cat_id = $this->input->post('cat_id');
			$profile_id = $this->input->post('profile_id');
			
			if($cat_id != '')
			{
				$cat_condition = ['cat_id' => $cat_id];
				$categories = $this->Home_model->get_result('category',$cat_condition);
				
				
				$table_name = $categories[0]['category_table_name'];
				$table_id = $categories[0]['cat_ref_id'];
				$column_name = $categories[0]['cat_ref_name'];

				$selctedValues = [$table_id,$column_name];
				$condition  = ['is_delete' => 0];
				
				$category_result = $this->Home_model->get_selected_result($table_name,$selctedValues,$condition);
				
				$result = '<select id="cat_ref_id_value" name="cat_ref_id_value" class="form-control select2" onChange="getProfileData(this.value);"> ">';
				if(empty($profile_id))
				{
					$result .= "<option value =''>New Customer</option>";
				}
				foreach($category_result as $row1)
    			{
    				$result .= "<option value=".$row1[$table_id].">".$row1[$column_name]."</option>";
    			}
				
				$result .= '<select>';
				echo $result;
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
	}

	public function get_category_data_details()
	{
		if(!empty($this->session->userdata('users')))
		{
			$cat_id = $this->input->post('category');
			$cat_ref_id = $this->input->post('cat_ref_id');
			
			if($cat_id != '')
			{
				$cat_condition = ['cat_id' => $cat_id];
				$categories = $this->Home_model->get_result('category',$cat_condition);
				
				
				$table_name = $categories[0]['category_table_name'];
				$table_id = $categories[0]['cat_ref_id'];
				$profile_name = $categories[0]['cat_ref_name'];
				
				

				if($cat_id == 1)
				{
					$address = 'hall_address as address';
					$contact_no = 'hall_contact_no as contact_no';
				}
				else if($cat_id == 2)
				{
					$address = 'matrimonial_address as address';
					$contact_no = 'matrimonial_contact_no as contact_no';
				}
				else if($cat_id == 3)
				{
					$address = 'decorator_address as address';
					$contact_no = 'decorator_contact_no as contact_no';
				}
				else if($cat_id == 4)
				{
					$address = 'shop_address as address';
					$contact_no = 'shop_contact_no as contact_no';
				}
				else if($cat_id == 5)
				{
					$address = 'caterer_address as address';
					$contact_no = 'caterer_contact_no as contact_no';
				}
				else if($cat_id == 6)
				{
					$address = 'parlor_address as address';
					$contact_no = 'parlor_contact_no as contact_no';
				}
				else if($cat_id == 7)
				{
					$address = 'supplier_address as address';
					$contact_no = 'supplier_contact_no as contact_no';
				}
				else if($cat_id == 8)
				{
					$address = 'elect_address as address';
					$contact_no = 'elect_mobile_no as contact_no';
				}
				else if($cat_id == 9)
				{
					$address = 'painter_address as address';
					$contact_no = 'painter_contact_no as contact_no';
				}
				else if($cat_id == 10)
				{
					$address = 'plumb_address as address';
					$contact_no = 'plumb_mobile_no as contact_no';
				}
				else if($cat_id == 11)
				{
					$address = 'address';
					$contact_no = 'mobile_no as contact_no';
				}
				else if($cat_id == 12)
				{
					$address = 'cab_address as address';
					$contact_no = 'cab_mobile_no as contact_no';
				}
				else if($cat_id == 13)
				{
					$address = 'hospital_address as address';
					$contact_no = 'hospital_contact_no';
				}
				else if($cat_id == 14)
				{
					$address = 'medical_address as address';
					$contact_no = 'medical_contact_no as contact_no';
				}
				else if($cat_id == 15)
				{
					$address = 'lab_address as address';
					$contact_no = 'lab_contact_no as contact_no';
				}

				$condition  = [$table_id => $cat_ref_id,'is_delete' => 0];
				
				$selctedValues = [$table_id.' as ID',$profile_name.' as name','common_city_id','email','about','lat','lang',$address,$contact_no,'is_paid'];

				$category_result = $this->Home_model->get_selected_result($table_name,$selctedValues,$condition);

				echo $category_result[0]['ID'].'|'.$category_result[0]['name'].'|'.$category_result[0]['common_city_id'].'|'.$category_result[0]['email'].'|'.$category_result[0]['about'].'|'.$category_result[0]['lat'].'|'.$category_result[0]['lang'].'|'.$category_result[0]['address'].'|'.$category_result[0]['contact_no'].'|'.$category_result[0]['is_paid'];
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
	}
	
	function iplMatches()
	{
		if(!empty($this->session->userdata('users')))
		{
			$cond = 'completed != 1';
			$data['ipl_matches'] = $this->Home_model->get_result('ipl_matches',$cond);
			$this->load->view('header',$data);
			$this->load->view('matches',$data);
			$this->load->view('footer');
		
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}

	function updateMatches()
	{
		$match_data = ['completed' => 1];
		$condition = ['match_id' => $_POST['match_id']];
		$user = $this->Home_model->update_record('ipl_matches',$match_data,$condition);
		echo 1;
	}
	

	function logout()
	{
		$this->session->unset_userdata('users');
		header("Location: ".Base_path);
	}
	
	function test_upload($type=null,$id=null)
	{
		if(!empty($this->session->userdata('users')))
		{
			//phpinfo();
			//exit();
			if($type == 'update')
			{

				
				$error=array();
				$filenames = array();
				$extension=array("zip");
				$filenamesData = '';
				
				if (!file_exists("./uploads/category/")) {
				    mkdir("./uploads/category/", 0777, true);
				}

				echo '<pre>';
				print_r($_FILES);
					foreach($_FILES["files"]["tmp_name"] as $key=>$tmp_name) {
					    $file_name=$_FILES["files"]["name"][$key];
					    $file_tmp=$_FILES["files"]["tmp_name"][$key];
					    $ext=pathinfo($file_name,PATHINFO_EXTENSION);

					    //$property_upload_path = './uploads/category/'.$_POST['cat_id'];
					    if(in_array($ext,$extension)) {
					        if(!file_exists("./uploads/category/".$file_name)) {
					            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$file_name);
					        }
					        else {
					            $filename=basename($file_name,$ext);
					            $newFileName=$filename.time().".".$ext;
					            move_uploaded_file($file_tmp=$_FILES["files"]["tmp_name"][$key],"./uploads/category/".$newFileName);
					        }
					        
					    }
					    else {
					        array_push($error,"$file_name, ");
					    }
					}

				$filenamesData = implode(',',$filenames);
				

				$condition = ['cat_id' => $cat_id,'profile_id' => $profile_id];
				$gallery = $this->Home_model->is_already_exist('category_gallery',$condition);
		    	if(count($gallery) > 0)
				{
					$profile_images = $gallery['profile_image'].','.$filenamesData;
					$profile_images = ltrim($profile_images, ',');
					$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $profile_id,'profile_image' => $profile_images];
		    		//$category_gallery = $this->Home_model->update_record('category_gallery',$prop_image_data,$condition);
		    	}
		    	else
		    	{
		    		$filenamesData = ltrim($filenamesData, ',');
		    		$prop_image_data = ['cat_id' => $cat_id,'profile_id' => $profile_id,'profile_image' => $filenamesData];
		    		//$category_gallery = $this->Home_model->insert_record('category_gallery',$prop_image_data);
		    	}

				//header("Location: ".Base_path."test_upload");
			}
			else
			{
				$cat_condition = ['is_delete' =>  0];
				$data['category'] = $this->Home_model->get_result('category',$cat_condition);
				$this->load->view('header',$data);
				$this->load->view('test_upload',$data);
				$this->load->view('footer');
			}
		}
		else
		{
			header("Location: ".Base_path);
		}
		
	}
	
	function testUploads()
	{
	    $this->load->view('upload.html');
	}
	
	
	function verbose($ok = 1, $info = "")
    {
        if ($ok == 0) {
            http_response_code(400);
        }
        exit(json_encode(["ok" => $ok, "info" => $info]));
    }
    
    
	function uploadData()
	{
	   
        // (b) invalid upload
        if (empty($_FILES) || $_FILES["file"]["error"]) {
            verbose(0, "Failed to move uploaded file.");
        }
        
        // (c) upload destination - change folder if required!
        $filePath = "./testuploads";
        if (!file_exists($filePath)) {
            if (!mkdir($filePath, 0777, true)) {
                verbose(0, "Failed to create $filePath");
            }
        }
        
       
        $fileName = isset($_REQUEST["name"])
            ? $_REQUEST["name"]
            : $_FILES["file"]["name"];
        $filePath = $filePath . DIRECTORY_SEPARATOR . $fileName;
        
       
        // (d) deal with chunks
        $chunk = isset($_REQUEST["chunk"]) ? intval($_REQUEST["chunk"]) : 0;
        $chunks = isset($_REQUEST["chunks"]) ? intval($_REQUEST["chunks"]) : 0;
        $out = @fopen("{$filePath}.part", $chunk == 0 ? "wb" : "ab");
        if ($out) {
            $in = @fopen($_FILES["file"]["tmp_name"], "rb");
            if ($in) {
                while ($buff = fread($in, 4096)) {
                    fwrite($out, $buff);
                }
            } else {
                verbose(0, "Failed to open input stream");
            }
            @fclose($in);
            @fclose($out);
            @unlink($_FILES["file"]["tmp_name"]);
        } else {
            verbose(0, "Failed to open output stream");
        }
        
        // (e) check if file has been uploaded
        if (!$chunks || $chunk == $chunks - 1) {
            rename("{$filePath}.part", $filePath);
        }
        verbose(1, "Upload OK");
	}
	

}
