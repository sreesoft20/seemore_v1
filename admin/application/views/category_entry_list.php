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
            <h1><?php if($page == 'paid'){ ?> Paid <?php }else{ ?> Category <?php } ?> Entry List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active"><?php if($page == 'paid'){ ?> Paid <?php }else{ ?> Category <?php } ?> Entry List</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="faq-p1">

      <div class="row">
          <div class="col-12">
            <div class="card">
              <div class="card-header">
                <h3 class="card-title">List Of <?php if($type){echo $type; }else{ echo 'Categories';}?></h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-3">
                <div class="row">
                  <?php
                  if($page == 'view')
                  {
                    $x = 1;
                    foreach($categories as $row1)
                    {
                        $cond = array('category_table_name' => $row1['category_table_name']);
                        $categories = $this->Home_model->get_result('category',$cond);
                        $unique_id = $categories[0]['cat_ref_id'];
                        $column_name = $categories[0]['cat_ref_name'];
                        $profile_url = $categories[0]['cat_view_url'];
                        $cat_cond = array('is_new_customer' => 1,'is_paid' => 0);
                        $category_data = $this->Home_model->get_result($row1['category_table_name'],$cat_cond);
                        
                        if(count($category_data) > 0)
                        {
                      ?>
                      <div class="panel-group col-md-12" id="accordion">
                        <div class="panel panel-default p-3">
                          <div class="panel-heading">
                            <h4 class="panel-title"  style="background-color: lightgray;padding: 10px;" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $x;?>">
                              <?php echo ucfirst(str_replace('_',' ',$row1['category_table_name']));?>
                            </h4>
                            <br>
                          </div>
                          <div id="collapse<?php echo $x;?>" class="panel-collapse collapse in">
                            <div class="panel-body">
                              <?php
                              foreach($category_data as $row2)
                              {
                                $profile_id = $row2[$unique_id];
                                $profile_name = $row2[$column_name];
                                $profile_alias = $row2['alias'];
                                $profile_city_id = $row2['common_city_id'];

                                $this->load->model('Home_model');
                                $cond = array('city_id' => $row2['common_city_id']);
                                $city_result = $this->Home_model->get_result('common_cities',$cond);
                                
                                $city_name = $city_result[0]['city_name'];
                                $city_alias = $city_result[0]['city_alias'];
                                ?>
                                  <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                    <div class="card bg-light d-flex flex-fill">
                                      <div class="card-header text-muted border-bottom-0">
                                       <?php echo ucfirst(str_replace('_',' ',$row1['category_table_name']));?>
                                      </div>
                                        <div class="card-body pt-0">
                                          <div class="row">
                                            <div class="col-7">
                                              <h2 class="lead"><b><?php echo $profile_name;?></b></h2>
                                              <p class="text-muted text-sm"><b><?php echo $city_name;?> </b> </p>
                                            </div>
                                          <div class="col-5 text-center">
                                          <img src="<?php echo base_url();?>assets/img/user_logo.png" alt="user-avatar" class="img-circle img-fluid" height="50" width="50">
                                          </div>
                                          </div>
                                        </div>
                                        <div class="card-footer">
                                          <div class="text-right">
                                            <a href="<?php echo 'https://www.seemore.in/'.$profile_id.'-'.$profile_alias.'-'.$profile_url.'-'.$city_alias;?>" class="btn btn-sm btn-primary" target="_blank">
                                             View Profile
                                            </a>
                                            
                                           <?php
                                              $table_name = $row1['category_table_name'];
                                              $condition = array($unique_id => $profile_id);
                                              $columns = array('is_verified','is_paid','payment_date');
                                              $res = $this->Home_model->get_selected_result($table_name,$columns,$condition);
                                              $is_verified = $res[0]['is_verified'];
                                              $is_paid = $res[0]['is_paid'];


                                              ?>
                                            
                                            <a href="#" class="btn btn-sm <?php if($is_verified == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $profile_id;?>',<?php echo "'".$table_name."'";?>,'verify',<?php echo "'".$unique_id."'";?>);">
                                               <?php if($is_verified == 1){ echo 'Verified';}else{ echo 'Verify';}?>
                                              </a>
                                              <a href="#" class="btn btn-sm <?php if($is_paid == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $profile_id;?>',<?php echo "'".$table_name."'";?>,'payment',<?php echo "'".$unique_id."'";?>);">
                                               <?php if($is_paid == 1){ echo 'Paid';}else{ echo 'Payment';}?>
                                              </a>

                                          </div>
                                        </div>
                                    </div>
                                  </div>
                                <?php
                              }

                                        ?>
                            </div>
                          </div>
                        </div>
                      </div> 

                      <?php
                      }
                      $x++;
                    }

                    ?>
                          

                    <?php
                  }
                  else if($page == 'paid')
                  {
                    $x = 1;
                    foreach($categories as $row1)
                    {
                        $cond = array('category_table_name' => $row1['category_table_name']);
                        $categories = $this->Home_model->get_result('category',$cond);
                        $unique_id = $categories[0]['cat_ref_id'];
                        $column_name = $categories[0]['cat_ref_name'];
                        $profile_url = $categories[0]['cat_view_url'];
                        $cat_cond = array('is_new_customer' => 1,'is_paid' => 1);
                        $category_data = $this->Home_model->get_result($row1['category_table_name'],$cat_cond);
                        
                        if(count($category_data) > 0)
                        {
                      ?>
                      <div class="panel-group col-md-12" id="accordion">
                        <div class="panel panel-default p-3">
                          <div class="panel-heading">
                            <h4 class="panel-title"  style="background-color: lightgray;padding: 10px;" data-toggle="collapse" data-parent="#accordion" href="#collapse<?php echo $x;?>">
                              <?php echo ucfirst(str_replace('_',' ',$row1['category_table_name']));?>
                            </h4>
                            <br>
                          </div>
                          <div id="collapse<?php echo $x;?>" class="panel-collapse collapse in">
                            <div class="panel-body">
                              <?php
                              foreach($category_data as $row2)
                              {
                                $profile_id = $row2[$unique_id];
                                $profile_name = $row2[$column_name];
                                $profile_alias = $row2['alias'];
                                $profile_city_id = $row2['common_city_id'];

                                $this->load->model('Home_model');
                                $cond = array('city_id' => $row2['common_city_id']);
                                $city_result = $this->Home_model->get_result('common_cities',$cond);
                                
                                $city_name = $city_result[0]['city_name'];
                                $city_alias = $city_result[0]['city_alias'];
                                ?>
                                  <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                                    <div class="card bg-light d-flex flex-fill">
                                      <div class="card-header text-muted border-bottom-0">
                                       <?php echo ucfirst(str_replace('_',' ',$row1['category_table_name']));?>
                                      </div>
                                        <div class="card-body pt-0">
                                          <div class="row">
                                            <div class="col-7">
                                              <h2 class="lead"><b><?php echo $profile_name;?></b></h2>
                                              <p class="text-muted text-sm"><b><?php echo $city_name;?> </b> </p>
                                            </div>
                                          <div class="col-5 text-center">
                                          <img src="<?php echo base_url();?>assets/img/user_logo.png" alt="user-avatar" class="img-circle img-fluid" height="50" width="50">
                                          </div>
                                          </div>
                                        </div>
                                        <div class="card-footer">
                                          <div class="text-right">
                                           
                                           <?php
                                              $table_name = $row1['category_table_name'];
                                              $condition = array($unique_id => $profile_id);
                                              $columns = array('is_verified','is_paid','payment_date');
                                              $res = $this->Home_model->get_selected_result($table_name,$columns,$condition);
                                              $is_verified = $res[0]['is_verified'];
                                              $is_paid = $res[0]['is_paid'];
                                              $last_paid_date = $res[0]['payment_date'];
                                              
                                              echo 'Renew Date: '.date("d M Y", strtotime("+12 months", strtotime($last_paid_date)));
                                              echo '<br>';
                                              echo 'Last Paid Date: '.date("d M Y", strtotime($last_paid_date));
                                              echo '<br>';

                                              ?>
                                              
                                            <a href="<?php echo 'https://www.seemore.in/'.$profile_id.'-'.$profile_alias.'-'.$profile_url.'-'.$city_alias;?>" class="btn btn-sm btn-primary" target="_blank">
                                             View Profile
                                            </a>
                                            
                                            <a href="#" class="btn btn-sm <?php if($is_verified == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $profile_id;?>',<?php echo "'".$table_name."'";?>,'verify',<?php echo "'".$unique_id."'";?>);">
                                               <?php if($is_verified == 1){ echo 'Verified';}else{ echo 'Verify';}?>
                                              </a>
                                              <a href="#" class="btn btn-sm <?php if($is_paid == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $profile_id;?>',<?php echo "'".$table_name."'";?>,'payment',<?php echo "'".$unique_id."'";?>);">
                                               <?php if($is_paid == 1){ echo 'Paid';}else{ echo 'Payment';}?>
                                              </a>

                                          </div>
                                        </div>
                                    </div>
                                  </div>
                                <?php
                              }

                                        ?>
                            </div>
                          </div>
                        </div>
                      </div> 

                      <?php
                      }
                      $x++;
                    }

                    ?>
                          

                    <?php
                  }
                  ?>
                </div>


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
