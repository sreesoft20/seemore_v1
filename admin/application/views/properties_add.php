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
<?php if(isset($properties)){
  $prop_image = Base_path.'uploads/owners/properties/'.$properties['prop_id'].'/';
 } ?>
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
            <h1>Properties Add</h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Properties Add</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <!-- Main content -->
    <section class="content">
      <form method="post" id="properties_form" enctype="multipart/form-data" <?php if(isset($properties)){ ?> action='<?php echo base_url();?>home/properties_register/update' <?php }else{ ?> action='<?php echo base_url();?>home/properties_register' <?php } ?>>
              
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">Properties</h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            <div class="card-body">
              
              <div class="row">
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="inputName">Property Name (Unit No) *</label>
                  <input type="text" id="prop_name" name="prop_name" class="form-control" onblur="is_already_exist();"
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['prop_name'];?>" <?php }?> required>
                  <?php if(isset($properties)){ ?> <input type="hidden" name="prop_id" id="prop_id" value="<?php echo $properties['prop_id'];?>"> <?php }?>
                  <div id="is_already_exist" class="form-group" style="display:none;"></div>
                  <input type="hidden" id="prop_alias" name="prop_alias" <?php if(isset($properties)){ ?> value="<?php echo $properties['prop_alias'];?>" <?php } ?>>
                  <label for="inputStatus">City </label>
                    <select id="city_id" name="city_id" class="form-control select2">
                      <option value="" selected>Select</option>
                         <?php 
                         if(isset($properties))
                         {
                            foreach($cities as $row)
                            {
                              if($row['city_id'] == $properties['city_id'])
                              {
                                ?>
                                <option value="<?php echo $row['city_id'];?>" selected><?php echo $row['city_name'];?></option>
                                <?php
                              }
                            }
                         }
                         else
                          {
                            foreach($cities as $row)
                            {
                                ?>
                                <option value="<?php echo $row['city_id'];?>"><?php echo $row['city_name'];?></option>
                                <?php
                            }  
                          }
                          
                        ?>
                        
                    </select>
                </div>
                <div class="form-group col-sm-12 col-lg-8">
                  <label for="inputDescription">Address</label>
                  <div class="row">
                    <?php if(isset($properties)){ 
                    $prop_address = explode('|',$properties['address']);
                      }
                    ?>
                    <input type="text" id="prop_no" name="prop_no" class="form-control col-4" placeholder="properties No"
                    <?php if(isset($properties)){ ?>value = "<?php echo $prop_address[0];?>" <?php }else{ ?> value = "" <?php } ?>>
                    <input type="text" id="prop_street" name="prop_street" class="form-control col-8" placeholder="Street"
                    <?php if(isset($properties)){ ?>value = "<?php echo $prop_address[1];?>" <?php }else{ ?> value = "" <?php } ?>>
                   </div>
                  <div class="row">
                     <input type="text" id="prop_city" name="prop_city" class="form-control col-12" placeholder="Location & City"
                    <?php if(isset($properties)){ ?>value = "<?php echo $prop_address[2];?>" <?php }else{ ?> value = "" <?php } ?>>
                  </div>
                  <div class="row">
                    <input type="text" id="prop_pincode" name="prop_pincode" class="form-control col-12" placeholder="Pincode (*)"
                    <?php if(isset($properties)){ ?>value = "<?php echo $prop_address[3];?>" <?php }else{ ?> value = "" <?php } ?>>
                  </div>
                </div>
              </div>
              
              <div class="row">
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="inputStatus">Budget Value </label>
                    <input type="text" id="budget_value" name="budget_value" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['budget_value'];?>" <?php }?>>
                  </div>
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="inputStatus">Area Sq.Ft </label>
                    <input type="text" id="area_sqft" name="area_sqft" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['area_sqft'];?>" <?php }?>>
                  </div>
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="inputStatus">Area Sq.Metre </label>
                    <input type="text" id="area_sqm" name="area_sqm" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['area_sqm'];?>" <?php }?>>
                  </div>
              </div>
              <div class="row">
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="owner_name">Owner Name</label>
                  <input type="text" id="owner_name" name="owner_name" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['owner_name'];?>" <?php }?>>
                </div>
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="owner_contact">Owner Contact No</label>
                  <input type="text" id="owner_contact" name="owner_contact" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['owner_contact'];?>" <?php }?>>
                </div>
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="owner_proof">Owner Proof</label>
                  <input type="text" id="owner_proof" name="owner_proof" class="form-control" required 
                  <?php if(isset($properties)){ ?> value = "<?php echo $properties['owner_proof'];?>" <?php }?>>
                </div>
                 
              </div>
              <div class="row">
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="emp_mobile">Property Description</label>
                  <textarea class="form-control" id="prop_desc" name="prop_desc" style="height: 120px"><?php if(isset($properties)){ echo $properties['prop_desc']; } ?></textarea>
                </div>
                <div class="form-group col-sm-12 col-lg-4">
                  <label for="prop_image">Upload Property Img</label><br>
                  <input type="file" name="file" id="file" <?php if(isset($properties)){ ?> value="<?php echo $properties['prop_image'];?>" <?php } ?>>
                  <?php if(isset($properties)){ ?><img width="100" height="100" src="<?php echo $prop_image.$properties['prop_image'];?>"><?php } ?>
                </div>
              </div>
              <div class="form-group" id="dvMap" style="width: 1200px; height: 500px">
                
              </div>
               <div class="row">
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="lat">Latitude</label>
                    <input type="text" id="lat" name="lat" class="form-control"
                    <?php if(isset($properties)){ ?> value = "<?php echo $properties['lat'];?>" <?php }?>>
                  </div>
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="lang">Logtitude</label>
                    <input type="text" id="lang" name="lang" class="form-control"
                    <?php if(isset($properties)){ ?> value = "<?php echo $properties['lang'];?>" <?php }?>>
                  </div>
                </div>
             </div>
            <!-- /.card-body -->
            <div class="row">
              <div class="form-group col-12">
                <a href="#" class="btn btn-secondary">Cancel</a>
                <input type="submit" value="submit" name="submit" class="btn btn-success float-right">
              </div>
            </div>
          </div>
          <!-- /.card -->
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
        window.onload = function () {
            var mapOptions = {
                center: new google.maps.LatLng(11.1271, 78.6569),
                zoom: 8,
                mapTypeId: google.maps.MapTypeId.ROADMAP
            };
            var infoWindow = new google.maps.InfoWindow();
            var latlngbounds = new google.maps.LatLngBounds();
            var map = new google.maps.Map(document.getElementById("dvMap"), mapOptions);
            google.maps.event.addListener(map, 'click', function (e) {
              $('#lat').val(e.latLng.lat());
              $('#lang').val(e.latLng.lng());
            });
        }
</script>
<script type="text/javascript">

  function is_already_exist()
  {
    var prop_name = $('#prop_name').val();

    var prop_alias = prop_name.replace(/[^\w\s]/gi, '')
    prop_alias = prop_alias.toLowerCase();
    prop_alias = prop_alias.replace(/#|_/g,'-')
    prop_alias = prop_alias.replace(/[`~!@#$%^&*()_|+\-=?;:'",.<>\{\}\[\]\\\/]/gi, ' ');
    prop_alias = prop_alias.replace(/\s{1,}/g,'-');

     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/is_already_exist/properties',
                data: {prop_alias: prop_alias},
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                    $('#is_already_exist').show();
                    $('#is_already_exist').html(res[1]);
                  }
                  else
                  {
                    $('#is_already_exist').hide();
                    $('#prop_alias').val(prop_alias);
                  }
                  
                  
                }
          });

  }
  // function properties_register()
  // $("#properties_form").submit(function(e) 
  // {
  
  //   <?php if(isset($properties)) {
  //     ?>
  //    $.ajax({
  //               type: "POST",
  //               url: '<?php echo base_url();?>home/properties_register/update', 
  //               data: $("#properties_form").serialize(),
  //               success : function(result){
  //                 var res = result.split('|');
  //                 if(res[0] > 0)
  //                 {
  //                    $('#error_msg').show();
  //                    $('#error_msg').html(res[1]);
  //                    window.location = "<?php echo base_url();?>properties";
  //                 }
  //                 else
  //                 {
  //                    $('#error_msg').show();
  //                    $('#error_msg').html(res[1]);
  //                  // window.location = "<?php echo base_url();?>/dashboard";
  //                 }
  //               }
  //         });
  //  <?php } else { ?>
  //   $.ajax({
  //               type: "POST",
  //               url: '<?php echo base_url();?>home/properties_register', 
  //               data: $("#properties_form").serialize(),
  //               success : function(result){
  //                 var res = result.split('|');
  //                 if(res[0] > 0)
  //                 {
  //                    $('#error_msg').show();
  //                    $('#error_msg').html(res[1]);
  //                    window.location = "<?php echo base_url();?>properties";
  //                 }
  //                 else
  //                 {
  //                    $('#error_msg').show();
  //                    $('#error_msg').html(res[1]);
  //                  // window.location = "<?php echo base_url();?>/dashboard";
  //                 }
  //               }
  //         });
  // <?php } ?>
    
  // });
</script>

</body>
</html>
