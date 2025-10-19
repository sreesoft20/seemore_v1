<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/preview-download" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>

  </head>
    <?php $this->load->view('header');?>
  <body id="page-top">
        

<!--====================================================
                      TEAM-P2 
======================================================-->
    <section id="comp-offer" class="team-p2">
      <div class="container">
        <div class="row float-right">
          <button class="btn btn-primary mr-2" onclick="preview_download();"><i class="fa fa-download"></i> Download Notes</button>
          <button class="btn btn-danger" onclick="remove_notes();"><i class="fa fa-trash"></i> Remove Notes</button>
        </div>
        <br><br>
        <?php  
  
        session_start(); 
           
        if(isset($_SESSION['views'])) 
            $_SESSION['views'] = $_SESSION['views']+1; 
        else
            $_SESSION['views']=1; 
            
        ?>
        <span style="display:none">Total Count: <?php echo $_SESSION['views']; ?></span>
        
        <div id="saved_notes_section">
        <?php if(isset($hospitals))
          {
            ?>
          <div class="row">
            <div class="col-md-4 col-sm-6 ">
              <h5>Hospitals</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($hospitals as $key => $hosp) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $hosp['hospital'];?></h5>
                     <h6><?php echo $hosp['hospital_city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $hosp['hospital_address'];?>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

         <?php if(isset($medicals))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Medicals</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($medicals as $key => $med) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $med['medical_name'];?></h5>
                     <h6><?php echo $med['med_city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $med['medical_desc'];?>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($labs))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Labs Centres</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($labs as $key => $lab) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $lab['lab_name'];?></h5>
                     <h6><?php echo $lab['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $lab['lab_address'];?>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($beauty_parlors))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Beauty Parlors</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($beauty_parlors as $key => $parlor) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $parlor['parlor_name'];?></h5>
                     <h6><?php echo $parlor['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $parlor['parlor_address'];?><br>
                        <?php echo $parlor['parlor_contact_no'];?><br>
                        <?php echo $parlor['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($cabs))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Cabs</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($cabs as $key => $cab) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $cab['cab_name'];?></h5>
                     <h6><?php echo $cab['cab_city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $cab['cab_address'];?><br>
                        <?php echo $cab['cab_mobile_no'];?><br>
                        <?php echo $cab['cab_city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>



        <?php if(isset($catering_services))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Catering services</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($catering_services as $key => $cat) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $cat['caterer_name'];?></h5>
                     <h6><?php echo $cat['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $cat['caterer_address'];?><br>
                        <?php echo $cat['caterer_contact_no'];?><br>
                        <?php echo $cat['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>


        <?php if(isset($covering_jewellery_shops))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Covering Jwellery Shops</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($covering_jewellery_shops as $key => $cjs) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $cjs['shop_name'];?></h5>
                     <h6><?php echo $cjs['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $cjs['shop_address'];?><br>
                        <?php echo $cjs['shop_contact_no'];?><br>
                        <?php echo $cjs['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($marriage_decorators))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Marriage Decorator</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($marriage_decorators as $key => $decorator) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $decorator['decorator_name'];?></h5>
                     <h6><?php echo $decorator['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $decorator['decorator_address'];?><br>
                        <?php echo $decorator['decorator_contact_no'];?><br>
                        <?php echo $decorator['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

         <?php if(isset($marriage_halls))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Marriage Halls</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($marriage_halls as $key => $halls) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $halls['marriage_hall'];?></h5>
                     <h6><?php echo $halls['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $halls['hall_address'];?><br>
                        <?php echo $halls['hall_contact_no'];?><br>
                        <?php echo $halls['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>


         <?php if(isset($matiromony_services))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Matrimony Services</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($matiromony_services as $key => $matrimony) 
              {
                ?>
                <div class="col-md-6 col-sm-6 mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $matrimony['matrimonial_name'];?></h5>
                     <h6><?php echo $matrimony['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $matrimony['matrimonial_address'];?><br>
                        <?php echo $matrimony['matrimonial_contact_no'];?><br>
                        <?php echo $matrimony['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($photography))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Photography</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($photography as $key => $photo) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $photo['photographer_name'];?></h5>
                     <h6><?php echo $photo['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $photo['address'];?><br>
                        <?php echo $photo['area_name'];?><br>
                        <?php echo $photo['city_name'];?><br>
                        <?php echo $photo['pincode'];?><br>
                        <?php echo $photo['mobile_no'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

         <?php if(isset($building_suppliers))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-6 col-sm-6 ">
              <h5>Building Material Suppliers</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($building_suppliers as $key => $suppliers) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $suppliers['build_material_supplier'];?></h5>
                     <h6><?php echo $suppliers['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $suppliers['supplier_address'];?><br>
                        <?php echo $suppliers['supplier_contact_no'];?><br>
                        <?php echo $suppliers['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

         <?php if(isset($electricians))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Electricians</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($electricians as $key => $elect) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $elect['electrician'];?></h5>
                     <h6><?php echo $elect['elect_city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $elect['elect_address'];?><br>
                        <?php echo $elect['elect_mobile_no'];?><br>
                        <?php echo $elect['elect_city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

         <?php if(isset($painters))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Painters</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($painters as $key => $paint) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $paint['painter'];?></h5>
                     <h6><?php echo $paint['city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $paint['painter_address'];?><br>
                        <?php echo $paint['painter_contact_no'];?><br>
                        <?php echo $paint['city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>

        <?php if(isset($plumbers))
          {
            ?>
          <div class="row mt-4">
            <div class="col-md-4 col-sm-6 ">
              <h5>Plumbers</h5>
              <div class="heading-border-light"></div> 
            </div>
          </div>  
          <div class="row">  
            <?php
              foreach ($plumbers as $key => $plumb) 
              {
                ?>
                <div class="col-md-6 col-sm-6  mt-4">
                  <div class="team-p2-cont wow">
                     <h5><?php echo $plumb['plumber'];?></h5>
                     <h6><?php echo $plumb['plumb_city_name'];?></h6>
                      <p class="form-group ml-2">
                        <?php echo $plumb['plumb_address'];?><br>
                        <?php echo $plumb['plumb_mobile_no'];?><br>
                        <?php echo $plumb['plumb_city_name'];?><br>
                      </p>
                    </div>
                </div>    
                <?php
              }
            ?>
          </div>
        <?php } ?>
        </div>
      </div>
    </section>

  </body>

<script type="text/javascript"> 
  function preview_download()
  {
      var divContents = document.getElementById("saved_notes_section").innerHTML;
      var a = window.open('', '', 'height=auto, width=auto,font-family: hine,sans-serif;');
      a.document.write('<html><head><link href="https://fonts.googleapis.com/css?family=Open+Sans" rel="stylesheet" type="text/css"></head>');
      a.document.write('<body style="font-family: Open Sans !important"> <h1><img src="<?php echo base_url();?>/assets/img/seemore_logo.jpeg" alt="logo" align="center"> <br>');
      a.document.write(divContents);
      a.document.write('</body></html>');
      a.document.close();
      a.print();
      window.top.close();
  }
  
  function remove_notes()
  {
    if(confirm('Are you Sure want to Remove All Notes ?'))
    {
       window.location = "<?php echo base_url();?>remove-notes";
    }
   
  }
 
</script>
</html>
