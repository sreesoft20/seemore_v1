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
                Category Data Entry Edit
              <?php } else { ?>
                New Category Data Entry
              <?php } ?>
              </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Category Data Entry</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="category_form">
      <div class="row">
        <div class="col-md-8">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">New Category Data Entry</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
              <div class="form-group">
                <label for="inputName">Category (*)</label>
                <select class="form-control select2" id="category" name="category_id">
                  <option value="" selected>Please Select
                  </option>
                  <?php if(isset($categories)){
                    foreach($categories as $val){
                        if(isset($category_data)){
                          if($category_data['cat_id'] == $val['cat_id'])
                          {
                            ?>
                            <option value="<?php echo $val['cat_id'];?>" selected><?php echo ucfirst($val['category_table_name']);?></option>
                            <?php
                          }
                          else
                          {
                            ?>
                            <option value="<?php echo $val['cat_id'];?>"><?php echo ucfirst($val['category_table_name']);?></option>
                            <?php
                          }
                        }
                        else
                        {

                      ?>
                          <option value="<?php echo $val['cat_id'];?>"><?php echo ucfirst($val['category_table_name']);?></option>
                          <?php
                        }
                      }
                    }
                ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">City (*)</label>
                <select class="form-control select2" id="common_city_id" name="common_city_id">
                  <option value="" selected>Please Select
                  </option>
                  <?php if(isset($common_cities)){
                    foreach($common_cities as $val1){
                    ?>
                        <option value="<?php echo $val1['city_id'];?>"><?php echo $val1['city_name'];?></option>
                        <?php
                      }
                    }
                ?>
                </select>
              </div>
              <div class="form-group">
                <label for="inputName">Owner Name (*)</label>
                <input type="text" id="cust_name" name="cust_name" class="form-control"
                <?php if(isset($category_data)){ ?> value = "<?php echo $category_data['cust_name'];?>" <?php }?>>
                <?php if(isset($category_data)){ ?> <input type="hidden" name="cust_id" id="cust_id" value="<?php echo $category_data['cust_id'];?>"> <?php }?>
              </div>
              <div class="form-group">
                <label for="cust_contact">Mobile (*)</label>
                <input type="text" id="cust_contact" name="cust_contact" class="form-control"
                <?php if(isset($category_data)){ ?> value = "<?php echo $category_data['cust_mobile_no'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="cust_email">Email</label>
                <input type="text" id="cust_email" name="cust_email" class="form-control"
                <?php if(isset($category_data)){ ?> value = "<?php echo $category_data['cust_email'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="cust_address">Address (*)</label>
                <textarea class="form-control" cols="5" rows="3" placeholder="Address" name="cust_address" id="cust_address"><?php if(isset($category_data)){ ?><?php echo $category_data['cust_address'];?><?php }?></textarea>
              </div>
              <div class="form-group">
                <label for="cust_address">About Service</label>
                <textarea class="form-control" cols="5" rows="3" placeholder="About Service" name="about" id="about"><?php if(isset($category_data)){ ?> <?php echo $category_data['enquiry_desc'];?> <?php }?></textarea>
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
        owner Added Successfully
      </div>
      <input type="hidden" name="request_from" value="<?php echo $request_from;?>">
      <input type="hidden" name="request_from_id" value="<?php echo $request_from_id;?>">
      <div class="row">
        <div class="col-6">
          <div class="row">
            <label style="display:none;" id="error_msg" class="text-danger" for="error_msg">Enter the valid Name , Valid Email</label>
          </div>
          <a href="#" class="btn btn-secondary">Cancel</a>
          <input type="button" value="Submit" onclick="category_register();"class="btn btn-success float-right">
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

  function category_register()
  {
    <?php if(isset($category_data_entry)) 
    {
      ?>
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/category_data_entry_register/update', 
                data: $("#category_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>category_data_entry";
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
                url: '<?php echo base_url();?>home/category_data_entry_register', 
                data: $("#category_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>category_data_entry";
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
