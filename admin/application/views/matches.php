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
            <h1>Matches List</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Matches</li>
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
                <h3 class="card-title">List Of Matchess</h3>

              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="customerTable" class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Match ID</th>
                      <th>Team 1</th>
                      <th>Team 2</th>
                      <th>Date</th>
                      <?php if($is_admin == 1) { ?>
                      <th>Action</th>
                      <?php } ?>
                    </tr>
                  </thead>
                  <tbody>
                    <?php 
                    $i=0;
                      foreach($ipl_matches as $row1)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $row1['ref_id'];?></td>
                      <td><?php echo $row1['team_1'];?></td>
                      <td><?php echo $row1['team_2'];?></td>
                      <td><?php echo $row1['start_date_time'];?></td>
                      <?php if($is_admin == 1) { ?>
                      <td>  
                        <a onclick="updateMatch('<?php echo $row1["match_id"];?>');">
                          <button class="btn btn-info">Completed</button>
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
<script type="text/javascript">
  function updateMatch(match_id=null)
  {
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/updateMatches', 
                data: {match_id:match_id},
                success : function(result){
                  if(result > 0)
                  {
                     window.location = "<?php echo base_url();?>ipl_matches";
                  }
                  
                }
          });
  }
</script>
</body>
</html>
