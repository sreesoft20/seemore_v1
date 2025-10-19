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
            <h1>
              <?php if(isset($approved))
                    {
                       echo 'Approved Booking List';
                    }
                    else
                    {
                      echo 'Pending Booking List';
                    }
              ?>
            </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Add Booking</li>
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
                <h3 class="card-title">List Of Bookings</h3>
              </div>
              <!-- /.card-header -->
              <div class="card-body table-responsive p-0">
                <table id="myTable" class="table table-hover">
                  <thead>
                    <tr>
                      <th>ID</th>
                      <th>Date</th>
                      <th>Person Name</th>
                      <th>Mobile No</th>
                      <th>Status</th>
                      <th>Action</th>
                    </tr>
                  </thead>
                  <tbody>
                    <?php
                    $i=0; 
                      foreach($bookings as $row1)
                      {
                        $i++;
                    ?>
                    <tr>
                      <td><?php echo $i;?></td>
                      <td><?php echo $row1['booking_date'];?></td>
                      <td><?php if($row1['person_name'] != '')
                                {
                                  echo $row1['person_name'];
                                }
                                else
                                {
                                  echo 'Client Side';
                                }
                              ?>
                      </td>
                      <td><?php echo $row1['conatct_no'];?></td>
                      <td><?php 
                      if($row1['active'] != 1)
                      {
                        if($row1['active'] == 1)
                        {
                          ?>
                          <small class="badge badge-success">Booked</small>
                          <?php
                        }
                        else
                        {
                          ?>
                          <small class="badge badge-warning">Pending</small>
                          <?php
                        }
                      }
                      else
                      {
                        ?>
                        <small class="badge badge-primary">Booked</small>
                        <?php
                      }
                      ?></td>
                      <?php if($is_admin == 1 || $is_admin == 2) { ?>
                      <td>  
                          <?php 
                          if(!isset($approved))
                          {
                            ?>
                             <button id="approve_section_<?php echo $row1['booking_id'];?>" type="button" class="btn btn-primary" onclick="approveBooking('<?php echo $row1['booking_id'];?>');">Approve</button>
                            <?php
                          }
                            ?>
                         
                          <button type="button" id="<?php echo $row1['booking_id'];?>_cancel" class="btn btn-warning" onclick="cancelBooking('<?php echo $row1['booking_id'];?>');">Cancel</button>
                          <div id="reason_<?php echo $row1['booking_id'];?>_section" style="display: none;">
                            <textarea id="reason_<?php echo $row1['booking_id'];?>" rows="2" cols="15" class="form-control" placeholder="Reason For Cancel"></textarea><br>
                            <button type="button" class="btn btn-warning float-right" onclick="cancelBooking('<?php echo $row1['booking_id'];?>');">Cancel</button>
                          </div>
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
  function approveBooking(id=null)
  {
      
         $.ajax({
                    type: "POST",
                    url: '<?php echo base_url();?>home/approve_request', 
                    data: {booking_id:id},
                    success : function(result){
                      var res = result.split('|');
                      if(res[0] > 0)
                      {
                         window.location = "<?php echo base_url();?>approved_booking";
                      }
                      
                    }
              });
      
  }

  function cancelBooking(id=null)
  {
    $('#reason_'+id+'_section').show();
    $('#'+id+'_cancel').hide();
    $('#approve_section_'+id).hide();
    var reason = $('#reason_'+id).val();
    if(reason != '')
    {

        $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/cancel_request', 
                  data: {booking_id:id,reason:reason},
                  success : function(result){
                    var res = result.split('|');
                    if(res[0] > 0)
                    {
                       window.location = "<?php echo base_url();?>approved_booking";
                    }
                    
                  }
            });
      }
      else
      {
        alert('Please Enter Cancel Reason');
      }
  }
</script>


</body>
</html>
