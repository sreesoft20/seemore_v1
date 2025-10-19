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
            <h1>Add Color Pallets</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Color Pallets Add</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      
      <div class="row">
        <div class="col-md-4 mt-4">
            <form id="color_pallet_form" method="post" enctype="multipart/form-data">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Add New Color Pallets</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                        <i class="fas fa-minus"></i></button>
                    </div>
                  </div>
                  <div class="card-body">
                    <div class="form-group">
                      <label for="inputName">Font Color </label>
                      <input type="color" id="font_color" name="font_color" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="inputName">Background Color </label>
                      <input type="color" id="bg_color" name="bg_color" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="inputName">Header Color </label>
                      <input type="color" id="header_color" name="header_color" class="form-control">
                    </div>
                    <div class="form-group">
                      <label for="inputName">Additional Color </label>
                      <input type="color" id="additional_color" name="additional_color" class="form-control">
                    </div>
                  </div>
                  <input type="hidden" id="color_id" name="color_id" value="">
                <!-- /.card -->
                <input type="button" value="Submit" name="Submit" class="btn btn-success" onclick="add_color_pallets();">
              </div>
            </form>
            <div class="row">
                <div class="col-12">
                <label style="display:none;margin-left: 20px;" id="error_cat_msg" class="text-danger" for="error_msg">Enter the valid Name</label>
                  <!-- <input type="button" id="add" value="Submit" onclick="add_prod_category();"class="btn btn-success float-right"> -->
                  <!-- <input type="button" id="update" value="Update" onclick="update_prod_category();"class="btn btn-info float-right" style="display:none;"> -->
                </div>
            </div>
              <!-- /.card-body -->
        </div>
        <div class="col-md-8 mt-4">
                <div class="card card-primary">
                  <div class="card-header">
                    <h3 class="card-title">Color Pallets List</h3>

                    <div class="card-tools">
                      <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                        <i class="fas fa-minus"></i></button>
                    </div>
                  </div>
                  <div class="card-body">
                    <table class="table table-hover">
                      <thead>
                        <tr>
                          <td  align="center"><strong>Font Color</strong></td>
                          <td  align="center"><strong>Background Color</strong></td>
                          <td  align="center"><strong>Header Color</strong></td>
                          <td  align="center"><strong>Additional Color</strong></td>
                          <td></td>
                          <td></td>
                        </tr>
                      </thead>
                      <tbody>
                      <?php 
                      if(isset($color_pallets))
                      {
                        foreach($color_pallets as $row)
                        {

                          ?>
                          <tr id="category_<?php echo $row['wcp_id'];?>">
                            <td  width="20%" style="background-color: <?php echo '#'.$row['font_color']; ?> "></td>
                            <td width="20%" style="background-color: <?php echo '#'.$row['bg_color']; ?> "></td>
                            <td width="20%" style="background-color: <?php echo '#'.$row['header_color']; ?> "></td>
                            <td width="20%" style="background-color: <?php echo '#'.$row['additional_color']; ?> "></td>
                            <td width="10%">
                             <button class="btn btn-sm btn-info" onclick="chooseColor('<?php echo '#'.$row['font_color']; ?>','<?php echo '#'.$row['bg_color']; ?>','<?php echo '#'.$row['header_color']; ?>','<?php echo '#'.$row['additional_color']; ?>',<?php echo $row['wcp_id']; ?>)">Edit</button>
                           </td>
                           <td width="10%">
                             <button class="btn btn-sm btn-danger" onclick="removeColorPallet(<?php echo $row['wcp_id'];?>)">Remove</button>
                           </td>
                          </tr>

                          <?php
                        }
                      }
                      ?>
                      </tbody>
                    </table>
                  </div>
                  
                <!-- /.card -->
              </div>
              <!-- /.card-body -->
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
<!-- ./wrapper -->

<script src="<?php echo base_url();?>assets/dist/js/dropzone.min.js"></script>
<script type="text/javascript">

  function add_color_pallets()
  {
    
      $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/add_color_pallets',
                data: $("#color_pallet_form").serialize(),
                success : function(result)
                {
                  location.reload();
                }
          });
  }

  function chooseColor(font_color,bg_color,header_color,additional_color,color_id)
  {
    $('#font_color').val(font_color);
    $('#bg_color').val(bg_color);
    $('#header_color').val(header_color);
    $('#additional_color').val(additional_color);
    $('#color_id').val(color_id);
  }

 
  function removeColorPallet(color_id)
  {

     let text = "Are you sure Remove This Color ?";
     if (confirm(text) == true) 
     {

       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/removeColorPallet', 
                  data: {color_id:color_id},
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

</body>
</html>
