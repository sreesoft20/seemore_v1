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
            <h1>Top Search</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Top Search</li>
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
                <h3 class="card-title">Top Search</h3>
                <span class="float-right">
                  <a href="<?php echo base_url();?>topSearchCSV"><button class="btn btn-primary">Export</button></a>
                </span>
                
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="customerTable" class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Category</th>
                      <th>Name</th>
                      <th>City</th>
                      <th>Contact</th>
                      <th>Views</th>
                      <th width="20%">Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($top_data as $row1)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $row1->category_table_name;?></td>
                      <td><?php 
                      $selected_columns = array($row1->cat_ref_name,$row1->contact_no,'common_cities.city_name');
                      $table_value = $this->library->get_table_data_value($row1->category_table_name,$row1->column_name,$row1->cat_ref_id,$selected_columns);
                      $cat_ref_name = $row1->cat_ref_name;
                      $city_name = $table_value->city_name;
                      $contact_no = $row1->contact_no;
                      echo $table_value->$cat_ref_name.' - '.$row1->cat_ref_id;
                    
                      $args = base64_encode($row1->category_table_name.'|'.$row1->column_name.'|'.$row1->cat_ref_id.'|'.$row1->cat_ref_name);
                    ?></td>
                      <td><?php echo $city_name;?></td>
                      <td><?php echo $table_value->$contact_no;?></td>
                      <td><?php echo $row1->count;?></td>
                      <td><a href="<?php echo base_url();?>profile_preview/<?php echo $row1->cat_id;?>/<?php echo $args;?>"><button class="btn btn-primary">View Result</button></a></td>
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
