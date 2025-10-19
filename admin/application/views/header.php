<head>
  <link rel="stylesheet" href="<?php echo Base_path;?>assets/plugins/fontawesome-free/css/all.min.css">
  <link rel="stylesheet" href="https://code.ionicframework.com/ionicons/2.0.1/css/ionicons.min.css">

 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/1.12.1/css/jquery.dataTables.min.css"/>
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/rowreorder/1.2.8/css/rowReorder.dataTables.min.css"/>
 <link rel="stylesheet" type="text/css" href="https://cdn.datatables.net/responsive/2.3.0/css/responsive.dataTables.min.css"/>
  <link rel="stylesheet" href="<?php echo Base_path;?>assets/plugins/select2/css/select2.min.css">
 
  <link rel="stylesheet" href="<?php echo Base_path;?>assets/dist/css/adminlte.min.css">
  <link rel="stylesheet" href="<?php echo Base_path;?>assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- <link rel="stylesheet" href="<?php echo Base_path;?>assets/plugins/select2-bootstrap4-theme/select2-bootstrap4.min.css"> -->
 <link rel="stylesheet" href="<?php echo Base_path;?>assets/plugins/daterangepicker/daterangepicker.css">
  <link href="https://fonts.googleapis.com/css?family=Source+Sans+Pro:300,400,400i,700" rel="stylesheet">
   <script src="https://polyfill.io/v3/polyfill.min.js?features=default"></script>
  <style type="text/css">
    /*.sidebar-dark-primary
    {
       background-color: #ffc107;
    }*/
    .brand-image{
      max-height: 53px !important;
    }
    .rotate_text{
      font-size: 1.2rem;
    color: white;
    text-transform: uppercase;
    letter-spacing: 3px;
    transform: rotate( 
-90deg
 );
    position: absolute;
    bottom: 55;
    left: 20;
    margin-left: -30px;

    }
  </style>
</head>  

<?php
  $user_data = $this->session->userdata('users');
   $is_admin = $user_data['role'];
?>
 <nav class="main-header navbar navbar-expand-md navbar-light navbar-default">
    <div class="container">
       <a href="<?php echo base_url();?>" class="brand-link">
          <img src="<?php echo Base_path;?>assets/img/seemore_logo.jpeg"
               alt="Seemore"
               class="brand-image elevation-3"
               style="opacity: .8">
        </a>
      
      <button class="navbar-toggler order-1" type="button" data-toggle="collapse" data-target="#navbarCollapse" aria-controls="navbarCollapse" aria-expanded="false" aria-label="Toggle navigation">
        <span class="navbar-toggler-icon"></span>
      </button>

      <div class="collapse navbar-collapse order-3" id="navbarCollapse">
        <ul class="navbar-nav">
         
            <li class="nav-item">
              <a href="<?php echo base_url();?>dashboard" class="nav-link">
                <p>
                  <i class="nav-icon fas fa-chart-pie"></i>
                 <strong> Dashboard </strong>
                </p>
              </a>
            </li>
            <?php if($is_admin == 1)
            {
              ?>
                <li class="nav-item dropdown">
                  <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="nav-link dropdown-toggle">
                    <i class="nav-icon fas fa-file"></i><strong> Admin</strong> 
                  </a>
                  <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0">
                   <!-- <li class="nav-item">
                    <a href="<?php echo base_url();?>clients" class="dropdown-item">
                       <strong> Clients </strong>
                      
                    </a>
                  </li> -->
                  <li>
                    <a href="<?php echo base_url();?>topSearch" class="dropdown-item"> 
                     <strong> Top Search </strong>  
                    </a>
                  </li>
                  <li>
                    <a href="<?php echo base_url();?>category_ranking_analytics" class="dropdown-item"> 
                     <strong> Ranking Analytics </strong>  
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url();?>daily_analytics" class="dropdown-item">
                       <strong>Daily Analytics </strong>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url();?>category_analytics" class="dropdown-item">
                       <strong>Category Analytics </strong>
                    </a>
                  </li>
                  <li class="nav-item">
                    <a href="<?php echo base_url();?>notes_analytics" class="dropdown-item">
                       <strong>Notes Analytics </strong>
                    </a>
                  </li>
                  <li>
                    <a href="<?php echo base_url();?>ipl_matches" class="dropdown-item"> 
                     <strong> IPL Matches </strong>  
                    </a>
                  </li>
                  <!--
                  <li>
                    <a href="<?php echo base_url();?>add_booking" class="dropdown-item"> 
                     <strong> New Booking </strong>  
                    </a>
                  </li>
                  <li>
                    <a href="<?php echo base_url();?>pending_booking" class="dropdown-item"> 
                     <strong> Pending Bookings </strong>  
                    </a>
                  </li>
                  <li>
                    <a href="<?php echo base_url();?>approved_booking" class="dropdown-item">
                    <strong>Approved Booking </strong>
                    </a>
                  </li>
                  -->
                </ul>
              </li>

              <?php
            }
            ?>
              <li class="nav-item dropdown">
                  <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="nav-link dropdown-toggle">
                    <i class="nav-icon fas fa-file"></i><strong> Customer</strong> 
                  </a>
                  <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0">
                     <li class="nav-item">
                      <a href="<?php echo base_url();?>customer_requests" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong> Requests </strong>
                        </p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="<?php echo base_url();?>customer_enquiry" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong>  Enquiry </strong>
                        </p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="<?php echo base_url();?>customer_package_requests" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong>Email Enquiry</strong>
                        </p>
                      </a>
                    </li>
                  </ul>
              </li>
              <?php if($is_admin == 1)
             {
              ?>
               <li class="nav-item dropdown">
                  <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="nav-link dropdown-toggle">
                    <i class="nav-icon fas fa-file"></i><strong> Website</strong> 
                  </a>
                  <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0">
                     <li class="nav-item">
                      <a href="<?php echo base_url();?>websites" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong> Website List </strong>
                        </p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="<?php echo base_url();?>website_entry" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong>Website Entry </strong>
                        </p>
                      </a>
                    </li>
                    <li class="nav-item">
                      <a href="<?php echo base_url();?>color_pallets" class="nav-link">
                        <p>
                          <i class="nav-icon fas fa-chart-pie"></i>
                         <strong>Color Pallets </strong>
                        </p>
                      </a>
                    </li>
                  </ul>
              </li>
           <?php 
           }
           ?>
            <?php if($is_admin == 1)
            {
              ?>
              <!-- <li class="nav-item dropdown">-->
              <!--    <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="nav-link dropdown-toggle">-->
              <!--      <i class="nav-icon fas fa-file"></i><strong> Properties</strong> -->
              <!--    </a>-->
              <!--    <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0">-->
              <!--       <li class="nav-item">-->
              <!--        <a href="<?php echo base_url();?>properties" class="nav-link">-->
              <!--          <p>-->
              <!--            <i class="nav-icon fas fa-chart-pie"></i>-->
              <!--           <strong> Properties List </strong>-->
              <!--          </p>-->
              <!--        </a>-->
              <!--      </li>-->
              <!--      <li class="nav-item">-->
              <!--        <a href="<?php echo base_url();?>property_enquiry" class="nav-link">-->
              <!--          <p>-->
              <!--            <i class="nav-icon fas fa-chart-pie"></i>-->
              <!--           <strong>  Enquiry </strong>-->
              <!--          </p>-->
              <!--        </a>-->
              <!--      </li>-->
              <!--    </ul>-->
              <!--</li>-->
            <?php 
            }
            ?>
            <li class="nav-item dropdown">
              <a id="dropdownSubMenu1" href="#" data-toggle="dropdown" aria-haspopup="true" aria-expanded="true" class="nav-link dropdown-toggle">
                <i class="nav-icon fas fa-file"></i><strong> Category</strong> 
              </a>
              <ul aria-labelledby="dropdownSubMenu1" class="dropdown-menu border-0">
                <li>
                  <a href="<?php echo base_url();?>category_data_entry" class="dropdown-item"> 
                   <strong> Add Category Entry</strong>  
                  </a>
                </li>
                <li>
                  <a href="<?php echo base_url();?>category_entry_list" class="dropdown-item"> 
                   <strong> Category Entry List</strong>  
                  </a>
                </li>
                <li>
                  <a href="<?php echo base_url();?>paid_category_entry_list" class="dropdown-item"> 
                   <strong>Paid Entry List</strong>  
                  </a>
                </li>
                <li>
                  <a href="<?php echo base_url();?>category_gallery" class="dropdown-item"> 
                   <strong> Category Gallery Update</strong>  
                  </a>
                </li>
              </ul>
          </li>
        </ul>
        <ul class="navbar-nav ml-auto">
          <span>Welcome <b><?php echo $this->session->userdata('users')['username'];?></b></span>
            <li class="nav-item">
              <a class="nav-link" href="<?php echo base_url();?>logout">
                <i class="fas fa-sign-out-alt"></i>
              </a>
            </li>
        </ul>
      </div>
    </div>
  </nav>

