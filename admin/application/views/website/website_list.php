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
            <h1>websites List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">websites Add</li>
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
                <h3 class="card-title">List Of Websites</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="customerTable" class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Profile</th>
                      <th>Category</th>
                      <th>City</th>
                      <th>Status</th>
                      <?php if($is_admin == 1) { ?>
                      <th>Action</th>
                      <?php } ?>
                      </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($websites as $row1)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $row1['home_title'];?></td>
                      <td><?php echo $row1['category_table_name'];?></td>
                      <td><?php echo $row1['city_name'];?></td>
                      <td>
                        <a target="_blank" href="https://www.seemore.in/profile/<?php echo str_replace('-in','',$row1['cat_view_url']);?>/<?php echo $row1['profile_id'].'-'.$row1['ws_alias'];?>"><span class="right badge badge-dark">Profile</span></a>
                      </td>
                      <?php if($is_admin == 1) { ?>
                      <td>  
                        <a href="<?php echo base_url();?>website_entry/edit/<?php echo $row1['ws_id'];?>">
                          <i class="fas fa-edit"></i> 
                        </a>&nbsp;&nbsp;
                        <a onclick="delete_websites('<?php echo $row1["ws_id"];?>');">
                          <i class="fas fa-trash"></i> 
                        </a>
                      </td>
                      <?php } ?>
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
<script type="text/javascript">
  function delete_websites(id=null)
  {
    let text = "Are you sure Remove This Website ?";
     if (confirm(text) == true) 
     {

     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/delete_websites', 
                data: {ws_id:id},
                success : function(result){
                  if(result > 0)
                  {
                     location.reload();
                  }
                  
                }
          });
    }
  }
</script>

