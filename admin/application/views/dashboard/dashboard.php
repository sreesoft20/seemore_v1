<!DOCTYPE html>
<html>
<head><meta http-equiv="Content-Type" content="text/html; charset=utf-8">
  
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Seemore | Dashboard</title>
  <!-- Tell the browser to be responsive to screen width -->
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <!-- Tempusdominus Bbootstrap 4 -->
  <link rel="stylesheet" href="assets/plugins/tempusdominus-bootstrap-4/css/tempusdominus-bootstrap-4.min.css">
  <!-- iCheck -->
  <link rel="stylesheet" href="assets/plugins/icheck-bootstrap/icheck-bootstrap.min.css">
  <!-- JQVMap -->
  <link rel="stylesheet" href="assets/plugins/jqvmap/jqvmap.min.css">
  <!-- overlayScrollbars -->
  <link rel="stylesheet" href="assets/plugins/overlayScrollbars/css/OverlayScrollbars.min.css">
  <!-- Daterange picker -->
  <link rel="stylesheet" href="assets/plugins/daterangepicker/daterangepicker.css">
  <!-- summernote -->
  <link rel="stylesheet" href="assets/plugins/summernote/summernote-bs4.css">
  <?php
  $username = $this->session->userdata('username');
  ?>
</head>
<body class="hold-transition sidebar-collapse layout-top-nav">
<div class="wrapper">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <div class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1 class="m-0 text-dark">Dashboard</h1>
          </div><!-- /.col -->
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="<?php echo base_url();?>">Home</a></li>
              <li class="breadcrumb-item active">Dashboard</li>
            </ol>
          </div><!-- /.col -->
        </div><!-- /.row -->
      </div><!-- /.container-fluid -->
    </div>
    <!-- /.content-header -->

    <!-- Main content -->
    <section class="content">
      <div class="container-fluid">
        <!-- Small boxes (Stat box) -->
        <div class="row">
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-info">
              <div class="inner">
                <h3><?php echo $total_bussiness;?></h3>
                <p>Business</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-warning">
              <div class="inner">
                <h3><?php echo $total_requests;?></h3>

                <p>Requests</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <!--<a href="<?php echo base_url();?>paid_category_entry_list" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>-->
            </div>
          </div>
           <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-primary">
              <div class="inner">
                <h3><?php echo $total_enquiry;?></h3>

                <p>Enquiry</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
              <!--<a href="<?php echo base_url();?>getRankingAnalytics" class="small-box-footer">More info <i class="fas fa-arrow-circle-right"></i></a>-->
            </div>
          </div>
          <div class="col-lg-3 col-6">
            <!-- small box -->
            <div class="small-box bg-success">
              <div class="inner">
                <h3><?php echo $total_whatsapp_data;?></h3>
                <p>WhatsApp</p>
              </div>
              <div class="icon">
                <i class="ion ion-stats-bars"></i>
              </div>
            </div>
          </div>
          <!--<div class="col-lg-4 col-6">-->
          <!--      <div class="small-box bg-info">-->
          <!--    <div class="inner">-->
          <!--      <h3>Crone</h3>-->
          <!--    </div>-->
          <!--    <div class="icon">-->
          <!--      <i class="ion ion-stats-bars"></i>-->
          <!--    </div>-->
          <!--    <a href="<?php echo base_url();?>crone/update_crone" class="small-box-footer">Click Here <i class="fas fa-arrow-circle-right"></i></a>-->
          <!--  </div>-->
          <!--</div>-->
          
          <!--<div class="col-lg-4 col-6">-->
          <!--  <div class="small-box bg-info">-->
          <!--    <div class="inner">-->
          <!--      <h3>Sitemaps</h3>-->
          <!--    </div>-->
          <!--    <div class="icon">-->
          <!--      <i class="ion ion-stats-bars"></i>-->
          <!--    </div>-->
          <!--    <a href="https://www.seemore.in/crone/build_sitemaps" class="small-box-footer">Click Here <i class="fas fa-arrow-circle-right"></i></a>-->
          <!--  </div>-->
          <!--</div>-->
          
        <!-- /.row -->

          </div><!-- /.container-fluid -->
        </div>
    </section>
    
    <section class="content">

      <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Whatsapp Analytics</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover myTable">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Category</th>
                      <th>From Mobile No</th>
                      <th>To Mobile No</th>
                      <th>Today Count</th>
                      <th width="20%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($whatsapp_data as $row2)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $row2->category_table_name;?></td>
                      <td><?php echo $row2->from_mobile_no;?></td>
                      <td><?php echo $row2->to_mobile_no;?></td>
                      <td><?php echo $row2->count;?></td>
                      <td><a target="_blank" href="<?php echo $row2->view_url;?>"><button class="btn btn-primary">View</button></a></td>
                    </tr>
                   <?php } ?>
                    
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Most View Analytics</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover myTable">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Category</th>
                      <th>City</th>
                      <th>NAME</th>
                      <th>Today Count</th>
                      <th>Yesterday Count</th>
                      <th width="15%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($visited_data as $row1)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><a href="<?php echo base_url();?>category_analytics/<?php echo $row1['cat_id'];?>"><b><?php echo $row1['category'];?></b></a></td>
                      <td><?php echo $row1['city_name'];?></td>
                      <td><?php echo $row1['category_value'];?></td>
                      <td><?php echo $row1['count'];?></td>
                      <td>In Progress</td>
                      <td><a target="_blank" href="<?php echo $row1['url'];?>"><button class="btn btn-primary">View Information</button></a></td>
                    </tr>
                   <?php } ?>
                    
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        
        <div class="row" id="business_request">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Business Analytics</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table class="table table-hover myTable">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Category</th>
                      <th>Business Name</th>
                      <th>City</th>
                      <th>NAME</th>
                      <th>Mobile No</th>
                      <th>Package</th>
                      <th>Created Date</th>
                      <th>WhatsApp</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($business_request as $row3)
                      {
                          if($row3['business_name'] != '')
                          {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                       <td>
                      <?php 
                      
                      $condition = array('cat_id' => $row3['cat_id']);
                      $catagory = $this->library->get_selected_result('category','category_table_name',$condition,'single');echo $catagory['category_table_name'];
                      ?>
                      </td>
                     <td><?php echo $row3['business_name'];?></td>
                      <td><?php echo $row3['city_name'];?></td>
                      <td><?php echo $row3['owner_name'];?></td>
                      <td><?php echo $row3['mobile_no'];?></td>
                      <td><?php echo $row3['package'];?></td>
                      <td><?php echo $row3['created_date'];?></td>
                      <input type="hidden" id="cust_name" name="cust_name" value="<?php echo $row3['owner_name'];?>">
                      <input type="hidden" id="cust_mobile_no" name="cust_mobile_no" value="<?php echo $row3['mobile_no'];?>">
                      <td><button class="btn btn-sm btn-success" onclick="whatsappMessage('<?php echo $row3['owner_name'];?>','<?php echo $row3['mobile_no'];?>');">WhatsApp</button></td>
                      <td><a href="<?php echo base_url();?>category_data_entry"  target="_blank"><button class="btn btn-info">Add Info</button></a></td>
                    </tr>
                   <?php } 
                    } ?>
                    
                  </tbody>
                </table>
              </div>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>
        
        <!--
        <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">Most View Profiles</h3>

              </div>
              <div class="card-body table-responsive p-0">
                <table class="table table-hover myTable">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Category</th>
                      <th>City</th>
                      <th>NAME</th>
                      <th>Today Count</th>
                      <th>Yesterday Count</th>
                      <th width="15%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($profile_data as $row2)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><a href="<?php echo base_url();?>category_analytics/<?php echo $row2['cat_id'];?>"><b><?php echo $row2['category'];?></b></a></td>
                      <td><?php echo $row2['city_id'];?></td>
                      <td><?php echo $row2['category_value'];?></td>
                      <td><?php echo $row2['count'];?></td>
                      <td>In Progress</td>
                      <td><a target="_blank" href="<?php echo $row2['url'];?>"><button class="btn btn-primary">View Information</button></a></td>
                    </tr>
                   <?php } ?>
                    
                  </tbody>
                </table>
              </div>
            </div>
          </div>
          -->
    </section>
    <!-- /.content -->
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
<!-- ./wrapper -->
</body>
</html>
