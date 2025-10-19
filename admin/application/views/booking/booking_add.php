<!DOCTYPE html>
<?php
 if (!empty(validation_errors())) {
        ?>
        <div class="content pt0 flashmsg">
            <div class = "alert alert-danger">
                <a class="close" data-dismiss="alert">X</a>
                <strong><?php echo validation_errors(); ?></strong>       
            </div>
        </div>
        <?php
    }
?>
<html>
<head>
  <meta http-equiv="Content-Type" content="text/html; charset=utf-8">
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
            <h1>Add Booking</h1>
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
      <form id="employee_form">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Booking</h3>
               <input type="hidden" name="user_id" <?php if(isset($employee)){ ?> value = "<?php echo $employee['user_id'];?>" <?php }?>>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputStatus">How Many Days ? </label>
                <select id="days_type" name="days_type" class="form-control" onchange="chooseDays();">
                  <option value="" selected>Select</option>
                  <option value="single">One Day</option>
                  <option value="multiple">Multiple Days</option>
                </select>
              </div>
              <div class="form-group">
                <label for="book_date">Date Of Booking</label>
                 <input type="text" class="ml-2 form-control float-right multiple_days" id="reservation" style="height: 40px;display: none;">
                <input type="date" id="book_date" name="book_date" class="form-control single_day"
                <?php if(isset($employee)){ ?> value = "<?php echo $employee['book_date'];?>" <?php }?> style="display: none;">
              </div>
              <input type="hidden" id="cat_ref_id" name="cat_ref_id" value="149">
              <input type="hidden" id="cat_id" name="cat_id" value="1">
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <div class="row">
        <div class="col-6">
          <div class="row">
            <label style="display:none;" id="error_msg" class="text-danger" for="error_msg"></label>
          </div>
          <a href="#" class="btn btn-secondary">Cancel</a>
          <input type="button" value="Submit" onclick="add_request();"class="btn btn-success float-right">
        </div>
      </div>
    </form>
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
<!-- ./wrapper -->

<script type="text/javascript">
  function chooseDays()
  {
    var days_type = $('#days_type').val();
    if(days_type == 'single')
    {
        $('.multiple_days').hide();
        $('.single_day').show();
    }
    else if(days_type == 'multiple')
    {
       $('.multiple_days').show();
       $('.single_day').hide();
    }


  }

  function add_request()
  {
    var cat_id = $('#cat_id').val();
    var cat_ref_id = $('#cat_ref_id').val();
    var days_type = $('#days_type').val();

    if(days_type == 'single')
    {
        $('.multiple_days').hide();
        $('.single_day').show();
        var date = $('.single_day').val();
    }
    else if(days_type == 'multiple')
    {
       $('.multiple_days').show();
       $('.single_day').hide();
       var date = $('.multiple_days').val();
    }

    if(days_type != '' && date != '' && date != '1970-01-01')
    {
      $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/add_request',
                data: {days_type:days_type,book_date: date,cat_id:cat_id,cat_ref_id:cat_ref_id},
                success : function(result){
                  if(result != 2)
                  {
                     window.location = "<?php echo base_url();?>approved_booking"; 
                  }
                  else
                  {
                    alert('Already This Date was Booked');
                  }
                }
          });
    }
    
  }
</script>

</body>
</html>
