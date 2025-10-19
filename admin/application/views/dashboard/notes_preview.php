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
            <h1>Notes Analytics</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Notes Analytics</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">

      <div class="container-fluid">
          <div class="col-12">
                <?php 
                if(isset($result_data))
                {
                  ?>
                <div class="row col-md-12">
                    <h5><strong><?php echo $row['category'];?></strong></h5><br>
                </div>  
                
                  <?php
                    foreach ($result_data as  $row) 
                    {
                     
                     if($row['category'] == 'Hospitals')
                     {
                      ?>
                       <h5><strong><?php echo $row['category'];?></strong></h5>
                        
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->hospital;?></h5>
                                     <h6><?php echo $result_notes[$x]->hospital_city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->hospital_address;?>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Medicals')
                     {
                      ?>
                       <h5><strong><?php echo $row['category'];?></strong></h5>
                         
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->medical_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->med_city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->medical_desc;?>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Labs')
                     {
                      ?>
                         <h5><strong><?php echo $row['category'];?></strong></h5>
                      
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->lab_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->lab_address;?>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Parlors')
                     {
                      ?>
                      <h5><strong><?php echo $row['category'];?></strong></h5>
                         
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->parlor_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->parlor_address;?><br>
                                        <?php echo $result_notes[$x]->parlor_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Cabs')
                     {
                      ?>
                        <h5><strong><?php echo $row['category'];?></strong></h5>
                         
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->cab_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->cab_city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->cab_address;?><br>
                                        <?php echo $result_notes[$x]->cab_mobile_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Catering Services')
                     {
                      ?>
                        <h5><strong><?php echo $row['category'];?></strong></h5>
                       
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->caterer_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->caterer_address;?><br>
                                        <?php echo $result_notes[$x]->caterer_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                      if($row['category'] == 'Covering Jewellery')
                     {
                      ?>
                        <h5><strong><?php echo $row['category'];?></strong></h5>
                       
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->shop_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->shop_address;?><br>
                                        <?php echo $result_notes[$x]->shop_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                    if($row['category'] == 'Marriage Decorators')
                     {
                      ?>
                      <h5><strong><?php echo $row['category'];?></strong></h5>
                         
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->decorator_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->decorator_address;?><br>
                                        <?php echo $result_notes[$x]->decorator_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }


                     if($row['category'] == 'Marriage Halls')
                     {
                      ?>
                       <h5><strong><?php echo $row['category'];?></strong></h5>
                        
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->marriage_hall;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->hall_address;?><br>
                                        <?php echo $result_notes[$x]->hall_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }


                     if($row['category'] == 'Matrimonial Services')
                     {
                      ?>
                      <h5><strong><?php echo $row['category'];?></strong></h5>
                         
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->matrimonial_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->matrimonial_address;?><br>
                                        <?php echo $result_notes[$x]->matrimonial_contact_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                     if($row['category'] == 'Photography')
                     {
                      ?>
                       <h5><strong><?php echo $row['category'];?></strong></h5>
                        
                        <div class="row">
                            <?php
                              $result_notes = json_decode($row['notes']);
                              for($x = 0; $x < count($result_notes); $x++) 
                              {
                                ?>
                                <div class="row col-md-6">
                                  <div class="form-group ml-2">
                                    <h5><?php echo $result_notes[$x]->photographer_name;?></h5>
                                     <h6><?php echo $result_notes[$x]->city_name;?></h6>
                                      <p class="form-group ml-2">
                                        <?php echo $result_notes[$x]->address;?><br>
                                        <?php echo $result_notes[$x]->area_name;?><br>
                                        <?php echo $result_notes[$x]->address;?><br>
                                        <?php echo $result_notes[$x]->pincode;?><br>
                                        <?php echo $result_notes[$x]->mobile_no;?><br>
                                      </p>
                                  </div>
                                     
                                </div>      
                                <?php
                              }
                            ?>
                        </div>    
                      <?php
                     }

                   }
                      
                  ?>
                </div>
              <?php } ?>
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

