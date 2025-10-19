<!DOCTYPE html>
<html>
<head>
  <?php
   $user_data = $this->session->userdata('users');
   $is_admin = $user_data['role'];
  ?>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Seemore</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
</head>
<body class="hold-transition sidebar-collapse layout-top-nav">
<!-- Site wrapper -->
<div class="wrapper">
  <!-- Content Wrapper. Contains page content -->
  <div class="content-wrapper">
    <!-- Content Header (Page header) -->
    <section class="content-header">
      <div class="container-fluid">
        <div class="row mb-2">
          <div class="col-sm-6">
            <h1> Categories Analytics List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Categories Analytics</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
               <span class="pull-right"> <?php if($page == 'Main'){ ?><h3>Today Vists Count: <?php echo $today_count;?></h3><?php } ?></span>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">

                <div class="row">
                  <?php 
                    $i=0;
                      if(isset($category_analytics))
                      {
                      foreach($category_analytics as $row1)
                      {
                        $i++;
                    ?>

                  <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                    <div class="card bg-light d-flex flex-fill">
                      <div class="card-header text-muted border-bottom-0">
                       <span class="pull-right"></span>
                      </div>
                        <div class="card-body pt-0">
                          <div class="row">
                            <div class="col-12">
                              <h2 class="lead"><b><?php echo ucfirst($row1->category_table_name);?></b></h2>
                              <p><strong><?php echo $row1->row_count;?> </strong> </p>
                            </div>
                            <div class="col-4 pull-right">
                              <a href="<?php echo base_url();?>category_analytics/<?php echo $row1->cat_id;?>"><button class="btn btn-primary">Click Here</button></a>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <?php } } ?>

                   <?php 
                    $j=0;
                      if(isset($city_category_analytics))
                      {
                      foreach($city_category_analytics as $row2)
                      {
                        $j++;
                    ?>

                  <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                    <div class="card bg-light d-flex flex-fill">
                      <div class="card-header text-muted border-bottom-0">
                       <span class="pull-right"></span>
                      </div>
                        <div class="card-body pt-0">
                          <div class="row">
                            <div class="col-12">
                              <h2 class="lead"><b><?php echo ucfirst($row2->city_name);?></b></h2>
                              <p><strong><?php echo $row2->cat_count;?> </strong> </p>
                            </div>
                            <div class="col-4 pull-right">
                              <a href="<?php echo base_url();?>category_analytics/<?php echo $row2->cat_id;?>/<?php echo $row2->common_city_id;?>"><button class="btn btn-primary">Click Here</button></a>
                            </div>
                          </div>
                        </div>
                    </div>
                  </div>
                  <?php } } ?>


                  <div class="row text-center">
                    <label style="display:none;" id="error_msg" class="text-danger" for="error_msg"></label>
                  </div>
                </div>
              </div>
              <?php
              if(isset($city_wise_category_analytics))
              {
              ?>
              <table id="customerTable" width="100%">
              <thead>
              <tr>
              <td>Profile Name</td>
              <td>Views</td>
              <td>URL</td>
              </tr>
              </thead>
              <tbody>

              <?php 
              $k=0;

              foreach($city_wise_category_analytics as $row3)
              {
              $k++;
              ?>
              <tr>
              <td><?php echo ucfirst($row3->profile_name);?></td>
              <td><?php echo $row3->row_count;?></td>
              <td><a target="_blank" href="<?php echo $row3->view_url;?>"><button class="btn btn-primary">Click Here</button></a></td>
              </tr>

              <?php }  ?>
              </tbody>
              </table>
              <?php } ?>
              <!-- /.card-body -->
            </div>
            <!-- /.card -->
          </div>
        </div>

    </section>
    <!-- /.content -->
  </div>
  <!-- /.content-wrapper -->

  <!-- Control Sidebar -->
  <aside class="control-sidebar control-sidebar-dark">
    <!-- Control sidebar content goes here -->
  </aside>
  <!-- /.control-sidebar -->
</div>
</body>
</html>
