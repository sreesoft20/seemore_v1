<!DOCTYPE html>
<html>
<head>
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
              <?php if(isset($clients)){
                ?>
                Client Edit
              <?php } else { ?>
                Client Add
              <?php } ?>
              </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Client Add</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="client_form">
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Client</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputName">Client Name (*)</label>
                <input type="text" id="client_name" name="client_name" class="form-control"
                <?php if(isset($clients)){ ?> value = "<?php echo $clients['cust_name'];?>" <?php }?>>
                <?php if(isset($clients)){ ?> <input type="hidden" name="cust_id" id="cust_id" value="<?php echo $clients['client_id'];?>"> <?php }?>
              </div>
              <div class="form-group">
                <label for="client_contact">Client Mobile</label>
                <input type="text" id="client_contact" name="client_contact" class="form-control"
                <?php if(isset($clients)){ ?> value = "<?php echo $clients['client_contact'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="client_email">Client Email (*)</label>
                <input type="text" id="client_email" name="client_email" class="form-control"
                <?php if(isset($clients)){ ?> value = "<?php echo $clients['client_email'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="client_password">Client Password (*)</label>
                <input type="password" id="client_password" name="client_password" class="form-control"
                <?php if(isset($clients)){ ?> value = "<?php echo $clients['client_password'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="inputStatus">Category </label>
                <select id="cat_id" name="cat_id" class="form-control select2" onchange="category_details();">
                  <option value="" selected>Select</option>
                     <?php 
                      if(isset($category))
                      { 
                        
                        foreach($category as $row)
                        {
                            ?>
                            <option value="<?php echo $row['cat_id'];?>"><?php echo ucfirst(str_replace("_"," ",$row['category_table_name']));?></option>
                            <?php
                        }
                      }
                    ?>
                    
                </select>
              </div>
              <div class="form-group" id="category_list_section" style="display:none;">
                <label for="inputStatus">Choose Client </label>
                <div id="category_list">
                </div>
              </div>
            </div>
            <!-- /.card-body -->
          </div>
          <!-- /.card -->
        </div>
      </div>
      <div id="success_msg" class="col-6 alert alert-success alert-dismissible" style="display:none;">
        <button type="button" class="close" data-dismiss="alert" aria-hidden="true">&times;</button>
        <h5><i class="icon fas fa-check"></i> Success!</h5>
        client Added Successfully
      </div>

      <div class="row">
        <div class="col-6">
          <div class="row">
            <label style="display:none;" id="error_msg" class="text-danger" for="error_msg">Enter the valid Name , Valid Email</label>
          </div>
          <a href="#" class="btn btn-secondary">Cancel</a>
          <input type="button" value="Submit" onclick="client_register();"class="btn btn-success float-right">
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

  function category_details()
  {
    var cat_id = $('#cat_id').val();
      if(cat_id != '')
      {
       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_category_details', 
                  data: {cat_id:cat_id},
                  success : function(result){
                    $('#category_list_section').show();
                    $('#category_list').html(result);
                    $('.select2').select2();
                  }
            });
      }
  }

  function client_register()
  {
    <?php if(isset($clients)) 
    {
      ?>
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/client_register/update', 
                data: $("#client_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>clients";
                  }
                  else
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                   // window.location = "<?php echo base_url();?>/dashboard";
                  }
                }
          });
    <?php } else { ?>
      $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/client_register', 
                data: $("#client_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>clients";
                  }
                  else
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                   // window.location = "<?php echo base_url();?>/dashboard";
                  }
                }
          });
    <?php } ?>
    
  }
</script>

</body>
</html>
