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
            <h1>Customer Enquiry List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Customer Enquiry</li>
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
                <h3 class="card-title">List Of Customer Enquiry</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">

                <div class="row">
                  <?php 
                    $i=0;
                      foreach($customer_enquiry as $row1)
                      {
                        $i++;
                    ?>

                  <div class="col-12 col-sm-6 col-md-4 d-flex align-items-stretch flex-column">
                    <div class="card bg-light d-flex flex-fill">
                      <div class="card-header text-muted border-bottom-0">
                       <?php echo ucfirst(str_replace('_',' ',$row1['category_table_name']));?>

                       <span class="pull-right"><?php echo date("d-m-Y", strtotime($row1['created_date']));?></span>
                      </div>
                        <div class="card-body pt-0">
                          <div class="row">
                            <div class="col-7">
                              <h2 class="lead"><b><?php echo $row1['cust_name'];?></b></h2>
                              <p class="text-muted text-sm"><b><?php echo $row1['cust_name'];?> </b> </p>
                              <h5 class="small">Address</h5>
                              <p class="medium"><?php echo $row1['cust_address'];?></p>
                              <h5 class="small">Phone</h5>
                              <p class="medium"><?php echo $row1['cust_mobile_no'];?></p>
                              <h5 class="small">Email</h5>
                              <p class="medium"><?php echo $row1['cust_email'];?></p>
                              <h5 class="small">Desctiption</h5>
                              <p class="medium"><?php echo $row1['enquiry_desc'];?></p>
                              <input type="hidden" id="cust_name" name="cust_name" value="<?php echo $row1['cust_name'];?>">
                              <input type="hidden" id="cust_mobile_no" name="cust_mobile_no" value="<?php echo $row1['cust_mobile_no'];?>">
                              
                            </div>
                          <div class="col-5 text-center">
                          <img src="<?php echo base_url();?>assets/img/user_logo.png" alt="user-avatar" class="img-circle img-fluid">
                          <a href="tel:<?php echo $row1['cust_mobile_no'];?>"><b>Call Now</b></a>
                          </div>
                          </div>
                        </div>
                        <div class="card-footer">
                          <div class="text-right">
                             <button class="btn btn-sm btn-success" onclick="whatsappMessage('<?php echo $row1['cust_name'];?>','<?php echo $row1['cust_mobile_no'];?>');">WhatsApp</button>

                            <?php if($row1['profile_id'] != '')
                            {
                              ?>
                                <a href="#" class="btn btn-sm btn-success">
                                 Profile Saved
                                </a>
                              <?php
                            }
                            else
                            {
                              if($row1['email_sent'] != 0)
                              {
                                ?>
                                <a href="#" class="btn btn-sm btn-success">
                               Email Sent
                              </a>
                                <?php
                              }
                              else
                              {
                                ?>
                                  <a href="<?php echo base_url();?>category_data_entry/customer_enquiry_email/<?php echo $row1['ce_id'];?>" class="btn btn-sm btn-primary">
                                 Send Email
                                </a>
                                <?php
                              }
                              ?>
                              
                              <a href="<?php echo base_url();?>category_data_entry/enquiry/<?php echo $row1['ce_id'];?>" class="btn btn-sm btn-primary">
                               Add As Category Request
                              </a>
                          <?php } ?>
                          <?php if($row1['profile_id'] != '')
                            {

                              $cat_id = $row1['cat_id'];
                              $profile_id = $row1['profile_id'];
                              $cat_cond = ['cat_id' => $cat_id];
                              $category_data  = $this->Home_model->get_result('category',$cat_cond,'single');
                              $table_name = $category_data['category_table_name'];
                              $unique_id = $category_data['cat_ref_id'];

                              $condition = array($unique_id => $profile_id);
                              $columns = array('is_verified','is_paid');
                              $res = $this->Home_model->get_selected_result($table_name,$columns,$condition);
                              $is_verified = $res[0]['is_verified'];
                              $is_paid = $res[0]['is_paid'];

                              ?>
                             <a href="#" class="btn btn-sm <?php if($is_verified == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $row1['ce_id'];?>','enquiry','verify');">
                               <?php if($is_verified == 1){ echo 'Verified';}else{ echo 'Verify';}?>
                              </a>
                              <a href="#" class="btn btn-sm <?php if($is_paid == 1){ echo 'btn-success';}else{ echo 'btn-primary';}?>" onclick="status_update('<?php echo $row1['ce_id'];?>','enquiry','payment');">
                               <?php if($is_paid == 1){ echo 'Paid';}else{ echo 'Payment';}?>
                              </a>
                          <?php } ?>
                              <a href="#" class="btn btn-sm btn-danger" onclick="status_update('<?php echo $row1['ce_id'];?>','enquiry','remove');">
                               Remove
                              </a>
                          </div>
                        </div>
                    </div>
                  </div>
                  <?php } ?>
                </div>
                <div class="row text-center">
                  <label style="display:none;" id="error_msg" class="text-danger" for="error_msg"></label>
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
<script type="text/javascript">
  function delete_enquiry(id=null)
  {
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/delete_enquiry', 
                data: {ce_id:id},
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     window.location = "<?php echo base_url();?>customer_enquiry";
                  }
                  
                }
          });
  }
</script>