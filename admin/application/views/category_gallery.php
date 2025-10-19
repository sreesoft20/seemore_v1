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
                Cagetory Gallery Update
              <?php } else { ?>
                Cagetory Gallery Update
              <?php } ?>
              </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Cagetory Gallery Add</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form id="gallery_form" method="POST" enctype="multipart/form-data" action='<?php echo base_url();?>home/category_gallery/update'>
      <div class="row">
        <div class="col-md-6">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Cagetory Gallery</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
              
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
                <label for="inputStatus">Choose Profile </label>
                <div id="category_list">
                </div>
              </div>
              <div class="form-group col-sm-12 col-lg-4">
                  <label for="prop_image">Upload Img</label><br>
                  <input type="file" name="files[]" id="file" multiple>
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
          <input type="submit" value="Submit" onclick="category_gallery();"class="btn btn-success float-right">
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

  function category_gallery()
  {
    var file = $('#file').val();
    console.log(file);
   if(file != '')
    {
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/category_gallery/update', 
                data: $("#gallery_form").serialize(),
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
    }
    
  }
</script>

</body>
</html>
