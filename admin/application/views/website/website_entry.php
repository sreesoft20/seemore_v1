<!DOCTYPE html>
<html>
<head>
  <meta charset="utf-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <title>Seemore</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style type="text/css">
    .borderColor
    {
      border-style: solid;
    }
  </style>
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
                Website Data Entry Edit
              <?php } else { ?>
                New Website Data Entry
              <?php } ?>
              </h1>
          </div>
          <div class="col-sm-6">
            <ol class="breadcrumb float-sm-right">
              <li class="breadcrumb-item"><a href="#">Home</a></li>
              <li class="breadcrumb-item active">Website Data Entry</li>
            </ol>

          </div>
        </div>
      </div><!-- /.container-fluid -->
    </section>

    <?php
    $ws_id = $website[0]['ws_id'];
    $cat_id = $website[0]['cat_id'];
    $profile_id = $website[0]['profile_id'];
    $home_title = $website[0]['home_title'];
    $our_work = $website[0]['our_work'];
    $our_vision = $website[0]['our_vision'];
    $our_mission = $website[0]['our_mission'];
    $about_1 = $website[0]['about_1'];
    $about_2 = $website[0]['about_2'];
    $lat = $website[0]['lat'];
    $lang = $website[0]['lang'];
    $address = $website[0]['address'];
    $contact_no = $website[0]['contact_no'];
    $email = $website[0]['email'];
    $whatsappContact = $website[0]['whatsapp_contact'];
    $logo = $website[0]['logo'];
    $color_pallet_id = $website[0]['color_pallet_id'];
    ?>

    <!-- Main content -->
    <section class="content">
      <form id="profile_form"  method="POST" enctype="multipart/form-data" action="<?php echo base_url();?>home/website_entry_register/<?php if($ws_id){ echo 'update'; } ?>">
      <div class="row">
        <div class="col-md-12">
          <div class="card card-primary">
            <div class="card-header">
              <h3 class="card-title">New Website Data Entry <?php echo $ws_id;?></h3>
              <div class="card-tools">
                <button type="button" class="btn btn-tool" data-card-widget="collapse" data-toggle="tooltip" title="Collapse">
                  <i class="fas fa-minus"></i></button>
              </div>
            </div>
            
            <input type="hidden" id="website_id" name="website_id" value="<?php echo $ws_id;?>">
            <div class="card-body row">
              <div class="col-md-6">
              <div class="form-group">
                <label for="inputName">Category (*) </label>
                <select class="form-control select2" id="category" name="category_id" onchange="getData();">
                  <option value="" selected>Please Select
                  </option>
                  <?php if(isset($categories)){
                    foreach($categories as $val){
                        if(isset($cat_id)){
                          if($cat_id == $val['cat_id'])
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
              <div class="form-group" id="category_list_section">
                <label for="inputStatus">Choose Profile </label>
                <div id="category_list">
                </div>
              </div>
              <input type="hidden" id="profile_id" name="profile_id" value="<?php echo $profile_id;?>">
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
                <?php if(isset($category_data['cust_mobile_no'])){ ?> value = "<?php echo $category_data['cust_mobile_no'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="cust_email">Email</label>
                <input type="text" id="cust_email" name="cust_email" class="form-control"
                <?php if(isset($category_data['cust_email'])) { ?> value = "<?php echo $category_data['cust_email'];?>" <?php }?>>
              </div>
              <div class="form-group">
                <label for="cust_address">Address (*)</label>
                <textarea class="form-control" cols="5" rows="3" placeholder="Address" name="cust_address" id="cust_address"><?php if(isset($category_data)){ ?><?php echo $category_data['cust_address'];?><?php }?></textarea>
              </div>
              <div class="form-group">
                <label for="cust_address">About Service</label>
                <textarea class="form-control" cols="5" rows="3" placeholder="About Service" name="about" id="about"><?php if(isset($category_data)){ ?> <?php echo $category_data['enquiry_desc'];?> <?php }?></textarea>
              </div>
              
              <div class="form-group">
                <label for="">Geo Location</label>
                <input type="text" id="location" name="location" class="form-control" onblur="getGeoData()">
              </div>

              <div class="form-group" id="dvMap" style="width: 700px; height: 500px">
                
              </div>
              <div class="row">
                <div class="form-group col-sm-12 col-md-4">
                  <label for="lat">Latitude</label>
                  <input type="text" id="lat" name="lat" class="form-control"
                  <?php if(isset($lat)){ ?> value="<?php echo $lat;?>" <?php }?> />
                </div>
                <div class="form-group">
                  <label for="lang">Logtitude</label>
                  <input type="text" id="lang" name="lang" class="form-control"
                  <?php if(isset($lang)){ ?> value="<?php echo $lang;?>" <?php }?> />
                </div>
              </div>
              <div class="form-group col-sm-12 col-md-4">
                <label for="inputName">Payment</label>
                <select class="form-control select2" id="payment" name="payment">
                  <option value="" selected>Please Select</option>
                  <option value="1">Paid</option>
                  <option value="0">Not Paid</option>
                </select>
              </div>
            </div>

            <div class="col-md-6">
                <div class="row">
                  <a href="https://logo.com/dashboard/brand-kit" target="_blank" class="btn btn-info ml-2">Create Logo</a>
                  <a href="https://www.remove.bg/" target="_blank" class="btn btn-warning ml-2">Remove Background</a>
                  <label for="prop_image" class="ml-2">Upload Logo</label><br>
                  <input class="ml-2" type="file" name="logo_files[]" id="logo_files">
                  <img src="<?php echo base_url();?>uploads/category/<?php echo $cat_id;?>/<?php echo $profile_id;?>/<?php echo $logo;?>">
                </div>
                <div class="row p-3">
                    <label for="inputName">Template (*)</label>
                    <select class="form-control select2" id="template_id" name="template_id" onchange ="getTemplateData();">
                      <option value="" selected>Please Select
                      </option>
                      <?php if(isset($website_templates)){
                        foreach($website_templates as $temp){
                        ?>
                            <option value="<?php echo $temp['wt_id'];?>"><?php echo $temp['template_name'];?></option>
                            <?php
                          }
                        }
                    ?>
                    </select>
                </div>
                <div class="row p-3">
                  <label for="inputName">Home Title</label>
                  <input type="text" class="form-control" name="home_title" id="home_title" value="<?php if(isset($home_title)){ echo $home_title; }?>">
                </div>
                <?php
                if(isset($color_pallets))
                {
                  $colorCount = 1;
                  foreach($color_pallets as $color)
                  {
                    ?>
                    <div class="row p-3 <?php if($color['wcp_id'] == $color_pallet_id){ echo 'borderColor'; }?>" onclick="chooseColorPallet(<?php echo $color['wcp_id'];?>);" id="color_pallet_<?php echo $color['wcp_id'];?>">
                      <div class="col-3" style="background-color: <?php echo '#'.$color['font_color']; ?> ">
                        &nbsp;
                      </div>
                      <div class="col-3" style="background-color: <?php echo '#'.$color['bg_color']; ?> ">
                        &nbsp;
                      </div>
                      <div class="col-3" style="background-color: <?php echo '#'.$color['header_color']; ?>">
                        &nbsp;
                      </div>
                      <div class="col-3" style="background-color: <?php echo '#'.$color['additional_color']; ?>">
                        &nbsp;
                      </div>
                    </div>
                    <input type="hidden" id="colorCount" value="<?php echo $colorCount;?>">
                    <?php
                    $colorCount++;
                  }
                }

                    
                ?>
                <input type="hidden" id="colorPalletID" name="colorPalletID" value="<?php echo $color_pallet_id;?>">
                
                <div class="row p-3">
                  <label for="inputName">Contact No</label>
                  <input type="text" class="form-control" name="profile_contact_no" id="profile_contact_no" value="<?php if(isset($contact_no)){ echo $contact_no; }?>">
                </div>
                <div class="row p-3">
                  <label for="inputName">Email</label>
                  <input type="text" class="form-control" name="profile_email" id="profile_email" value="<?php if(isset($email)){ echo $email; }?>">
                </div>

              <div class="form-group">
                <label for="inputName">WhatsApp Contact</label>
                <input type="text" id="profile_whatsapp" name="profile_whatsapp" class="form-control" value="<?php if(isset($whatsappContact)){ echo $whatsappContact; }?>">
              </div>
                <div class="row p-3">
                  <label for="inputName">Address</label>
                  <textarea class="form-control" name="profile_address" id="profile_address"><?php if(isset($address)){ echo $address; }?></textarea>
                </div>
                <div class="row p-3">
                  <div class="row">
                    <div class="col-md-4">
                      <label for="inputName">Our Work</label>
                      <textarea class="form-control"  placeholder="Our Work" name="our_work" id="our_work" rows="5"><?php if(isset($our_work)){ echo $our_work; }?></textarea>
                    </div>
                    <div class="col-md-4">
                      <label for="inputName">Our Vision</label>
                      <textarea class="form-control"  placeholder="Our Vision" name="our_vision" id="our_vision"  rows="5"><?php if(isset($our_vision)){ echo $our_vision; }?></textarea>
                    </div>
                    <div class="col-md-4">
                      <label for="inputName">Our Mission</label>
                      <textarea class="form-control"  placeholder="Our Mission" name="our_mission" id="our_mission"  rows="5"><?php if(isset($our_mission)){ echo $our_mission; }?></textarea>
                    </div>
                  </div>
                </div>

                <label for="inputName">About Content</label>
                  
                <div class="row p-3">
                  <div class="col-md-6">
                    <textarea class="form-control" cols="5" rows="5" placeholder="About Content 1" name="about_1" id="about_1"  rows="5"><?php if(isset($about_1)){ echo $about_1; }?></textarea>
                  </div>
                  <div class="col-md-6">
                    <textarea class="form-control" cols="5" rows="5" placeholder="About Content 2" name="about_2" id="about_2"><?php if(isset($about_2)){ echo $about_2; }?></textarea>
                  </div>
                </div>

                <?php 
                if(!empty($ws_id))
                {
                ?>
                <label for="inputName">Service Content</label>
                  
                <div class="row p-3">
                    <?php 
                    if(!empty($website_services))
                    {
                      for($p = 0;$p < count($website_services);$p++)
                      {
                        ?>
                        <div class="col-md-6">
                          <div class="row p-3">
                            <label for="inputName">Service Template <?php echo $p;?></label>
                            <select class="form-control select2" id="service_template_id_<?php echo $p;?>" name="service_template_id" onchange ="getServiceTemplateData(<?php echo $p;?>);">
                              <option value="" selected>Please Select
                              </option>
                              <?php if(isset($website_services_templates)){
                                $k = 1;
                                foreach($website_services_templates as $ser){
                                ?>
                                    <option value="<?php echo $ser['wst_id'];?>"><?php echo $ser['service_title'];?></option>
                                    <?php
                                    $k++;
                                  }
                                }
                            ?>
                            </select>
                        </div>
                          <input type="hidden" class="form-control mt-2" id="service_id_<?php echo $p;?>" name="service_id[]" value="<?php if(isset($website_services)){ echo $website_services[$p]['wss_id']; }?>">
                          <input type="text" class="form-control mt-2" id="service_title_<?php echo $p;?>" name="service_title[]" placeholder="Service Title <?php echo $p;?>" value="<?php if(isset($website_services)){ echo $website_services[$p]['service_title']; }?>">
                          <textarea class="form-control mt-2" cols="5" rows="3" placeholder="Service Content <?php echo $p;?>" name="service_content[]" id="service_content_<?php echo $p;?>"><?php if(isset($website_services)){ echo $website_services[$p]['service_content']; }?></textarea>
                       </div>
                        <?php
                      }
                    }
                    else
                    {
                      for($i = 1;$i <= 6;$i++)
                      {
                      ?>
                      <div class="col-md-6">
                        <div class="row p-3">
                          <label for="inputName">Service Template (*)</label>
                          <select class="form-control select2" id="service_template_id_<?php echo $i;?>" name="service_template_id" onchange ="getServiceTemplateData(<?php echo $i;?>);">
                            <option value="" selected>Please Select
                            </option>
                            <?php if(isset($website_services_templates)){
                              $k = 1;
                              foreach($website_services_templates as $ser){
                              ?>
                                  <option value="<?php echo $ser['wst_id'];?>">Template <?php echo $k;?></option>
                                  <?php
                                  $k++;
                                }
                              }
                          ?>
                          </select>
                      </div>
                        <input type="text" class="form-control mt-2" id="service_title_<?php echo $i;?>" name="service_title[]" placeholder="Service Title <?php echo $i;?>">
                        <textarea class="form-control mt-2" cols="5" rows="3" placeholder="Service Content <?php echo $i;?>" name="service_content[]" id="service_content_<?php echo $i;?>"></textarea>
                     </div>
                      <?php 
                      }
                    }
                    
                    ?>
                </div>


                <label for="inputName">Team Content</label>
                  
                <div class="row p-3">
                    <?php 
                    if(!empty($website_teams))
                    {
                      for($s = 0;$s < count($website_teams);$s++)
                      {
                      ?>
                      <div class="col-md-6">
                        <input type="hidden" class="form-control mt-2" id="team_id_<?php echo $s;?>" name="team_id[]" value="<?php if(isset($website_teams)){ echo $website_teams[$s]['wt_id']; }?>">
                        <input type="text" class="form-control mt-2" id="team_title_<?php echo $s;?>" name="team_title[]" placeholder="Team Title <?php echo $s;?>" value="<?php if(isset($website_teams)){ echo $website_teams[$s]['team_title']; }?>">
                        <select class="form-control mt-2" id="team_gender_<?php echo $s;?>" name="team_gender[]">
                          <option value="">Gender</option>
                          <option value="Male" <?php if(isset($website_teams)){ if($website_teams[$s]['team_gender'] == 'Male'){ echo 'selected'; }}?>>Male</option>
                          <option value="Female" <?php if(isset($website_teams)){ if($website_teams[$s]['team_gender'] == 'Female'){ echo 'selected'; }}?>>Female</option>
                        </select>
                        <textarea class="form-control mt-2" cols="5" rows="3" placeholder="Team Content <?php echo $s;?>" name="team_content[]" id="team_content_<?php echo $s;?>"><?php if(isset($website_teams)){ echo $website_teams[$s]['team_content']; }?></textarea>
                     </div>
                      <?php 
                      }
                    }
                    else
                    {
                      for($j = 1;$j <= 4;$j++)
                      {
                      ?>
                      <div class="col-md-6">
                        <input type="text" class="form-control mt-2" id="team_title_<?php echo $j;?>" name="team_title[]" placeholder="Team Title <?php echo $j;?>">
                        <select class="form-control mt-2" id="team_gender_<?php echo $j;?>" name="team_gender[]">
                          <option value="">Gender</option>
                          <option value="Male">Male</option>
                          <option value="Female">Female</option>
                        </select>
                        <textarea class="form-control mt-2" cols="5" rows="3" placeholder="Team Content <?php echo $j;?>" name="team_content[]" id="team_content_<?php echo $j;?>"></textarea>
                     </div>
                      <?php 
                      }
                    }
                    ?>
                </div>

                <label>Images</label>

                <div class="row p-3">
                  <div class="form-group col-sm-12 col-lg-4">
                    <label for="prop_image">Upload Img</label><br>
                    <input type="file" name="files[]" id="file" multiple>
                  </div>
                </div>
                <div class="row">
                  <div class="row col-12">
                      <?php
                      if(isset($website_gallery))
                      {
                        foreach($website_gallery as $gal)
                        {
                          ?>
                           <div class="col-3 p-3" id="gal_div_<?php echo $gal['wg_id'];?>">
                              <img src="<?php echo base_url();?>uploads/category/<?php echo $cat_id;?>/<?php echo $gal['profile_id'];?>/<?php echo $gal['profile_image'];?>" height="100" width="100">
                              <a class="btn btn-sm btn-danger mt-2" onclick="removeGallery(<?php echo $gal['wg_id'];?>,<?php echo $cat_id;?>);">REMOVE</a>
                           </div>
                          <?php
                        }
                      }
                      ?>
                  </div>
                  
                </div>
              <?php } ?>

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
            <label style="display:none;" id="error_msg" class="text-danger" for="error_msg"></label>
          </div>
          <a href="#" class="btn btn-secondary">Cancel</a>
          <input type="submit" value="Submit" class="btn btn-success float-right">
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

          var category = $('#category').val();
          getData();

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

  function getData()
  {
     var cat_id = $('#category').val();
     var profile_id = $('#profile_id').val();
     
      if(cat_id != '')
      {
        
       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_category_details', 
                  data: {cat_id:cat_id,profile_id:profile_id},
                  success : function(result){
                    $('#category_list_section').show();
                    $('#category_list').html(result);
                    $('.select2').select2();
                      var profile_id = $('#profile_id').val();
                      if(profile_id)
                      {
                        $('#cat_ref_id_value').val(profile_id);
                        $('#cat_ref_id_value').trigger('change');
                        getProfileData(profile_id);
                      }
                  }
            });
      }
  }

    function getProfileData(value)
    {
      
      var cat_ref_id = value;
      var profile_id = $('#profile_id').val();
      if(profile_id)
      {
        $('#cat_ref_id_value').val(profile_id);
        
      }

      var category   = $('#category').val();

      if(category != '' && cat_ref_id != '')
      {
        
       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_category_data_details', 
                  data: {category:category,cat_ref_id:cat_ref_id},
                  success : function(result){
                    var res = result.split('|');
                    $('#cust_name').val(res[1]);
                    $('#common_city_id').val(res[2]);
                    $('#common_city_id').trigger('change');
                    $('#cust_email').val(res[3]);
                    $('#about').val(res[4]);
                    // $('#lat').val(res[5]);
                    // $('#lang').val(res[6]);
                    $('#cust_address').val(res[7]);
                    $('#cust_contact').val(res[8]);
                    $('#payment').val(res[9]);
                    $('#payment').trigger('change');

                    get_cat_templates(category);
                  }
            });
      }
    }

    function get_cat_templates(category)
    {
         $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_cat_templates', 
                  data: {category:category},
                  success : function(result){
                    $('#template_id').html(result);

                  }
            });
    }
  function category_register()
  {
    <?php if(isset($category_data_entry)) 
    {
      
      ?>
     $.ajax({
                type: "POST",
                url: '<?php echo base_url();?>home/website_entry_register/update', 
                data: $("#profile_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>websites";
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
                url: '<?php echo base_url();?>home/website_entry_register', 
                data: $("#profile_form").serialize(),
                success : function(result){
                  var res = result.split('|');
                  if(res[0] > 0)
                  {
                     $('#error_msg').show();
                     $('#error_msg').html(res[1]);
                     window.location = "<?php echo base_url();?>websites";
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

  function getGeoData()
  {
    var location = $('#location').val();
    locationData = location.split(',');
  }

  function removeGallery(gal_id=null,cat_id=null)
  {
    let text = "Are you sure Remove This Image ?";
    if (confirm(text) == true) 
    {
      if(gal_id)
      {
        $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>home/removeGalleryItem', 
              data: {gal_id:gal_id,cat_id:cat_id},
              success : function(result){
                $('#gal_div_'+gal_id).remove();
              }
        });
      }
    }
    
  }

  function getTemplateData()
  {
     var cat_id = $('#category').val();
     var template_id = $('#template_id').val();
     var cust_name = $('#cust_name').val();
      if(template_id != '' && cust_name != '')
      {
        
       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_template_details', 
                  data: {cat_id:cat_id,template_id:template_id,cust_name:cust_name},
                  success : function(result){
                    var res = result.split('|');
                    if(res[0] != '')
                    {
                      $('#our_work').html(res[0]);
                    }
                    if(res[1] != '')
                    {
                      $('#our_vision').html(res[1]);
                    }
                    if(res[2] != '')
                    {
                      $('#our_mission').html(res[2]);
                    }
                    if(res[3] != '')
                    {
                      $('#about_1').html(res[3]);
                    }
                    if(res[4] != '')
                    {
                      $('#about_2').html(res[4]);
                    }
                  }
            });
      }
  }

  function getServiceTemplateData(id=null)
  {
     var cat_id = $('#category').val();
     var template_id = $('#service_template_id_'+id).val();
     var cust_name = $('#cust_name').val();
      if(template_id != '' && cust_name != '')
      {
        
       $.ajax({
                  type: "POST",
                  url: '<?php echo base_url();?>home/get_service_template_details', 
                  data: {cat_id:cat_id,template_id:template_id,cust_name:cust_name},
                  success : function(result){
                    var res = result.split('|');
                    if(res[0] != '')
                    {
                      $('#service_title_'+id).val(res[0]);
                    }
                    if(res[1] != '')
                    {
                     $('#service_content_'+id).html(res[1]);
                    }
                    
                  }
            });
      }
  }

  function chooseColorPallet(color_id)
  {
    var colorCount = $('#colorCount').val();
    for(var i = 1;i <= colorCount;i++)
    {
      $('#color_pallet_'+i).removeClass('borderColor');  
    }
    $('#color_pallet_'+color_id).addClass('borderColor');
    $('#colorPalletID').val(color_id);
  }
</script>

</body>
</html>
