<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding,construction,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $category_title;?> - <?php echo $sub_category;?> in <?php echo $category_city_name;?> Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "LocalBusiness",
      "name": "<?php echo $category_title;?>",
      "url": "<?php echo $view_page_url;?>",
      "telephone": "<?php echo $category_contact;?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $category_address;?>",
        "addressLocality": "<?php echo $category_city_name;?>",
        "addressCountry": "IN"
      },
      "category": "<?php echo $sub_category;?>"
    }
    </script>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="<?php echo $view_page_url;?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
  <style type="text/css">
    #tsum-tabs label[for*='1']:before { content: '\f0f7'; }
#tsum-tabs label[for*='2']:before { content: '\f1e6'; }
#tsum-tabs label[for*='3']:before { content: '\f1fc'; }
#tsum-tabs label[for*='4']:before { content: '\f085'; }

#tsum-tabs #tab1:checked ~ #build_material_section,
#tsum-tabs #tab2:checked ~ #electrician_section,
#tsum-tabs #tab3:checked ~ #painter_section,
#tsum-tabs #tab4:checked ~ #plumber_section,
#tsum-tabs #tab5:checked ~ #content4 {
  display: block;
}
.service-padding
{
  background-color: #e9ecef;
}
.service-item-icon 
{
  margin-bottom: 0px !important;
}
.head_title a{
  color: white;
}


/*   <!------ MOBILE BOTTOM MENU  ---> */
    /*.mobile-nav {
  background: #F1F1F1;
  position: fixed;
  bottom: 0;
  height: 70px;
  width: 100%;
  display: flex;
  justify-content: space-around;
}

.bloc-icon {
  display: flex;
  justify-content: center;
  align-items: center;
}

.bloc-icon img {
  width: 40px;
}

@media screen and (min-width: 600px) {
  .mobile-nav {
  display: none;
  }
}
*/
/*   <!------ MOBILE BOTTOM MENU  ---> */



.nav-horizontal-scroll ul li {
  min-width: 25% !important;
}

.service-padding
{
  background-color: #e9ecef;
}

.paid_view
{
  box-shadow: 3px 3px 10px 1px rgba(158,158,158,.68);
  border: 20px solid transparent;
  padding: 15px;
  border-image: url(<?php echo base_url();?>assets/img/banners/66.jpg) 50 round;
}


  </style>
  </head>
 <?php $this->load->view('header');?>
 <?php
    $this->load->library('library');
    $result = $this->library->calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_page_url);
  ?>
  <body id="page-top">
    <?php if($is_paid != 1){ ?> 
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1><?php echo $category_title;?> in <?php echo $category_city_name;?> - Seemore</h1>
      </div>
    </div> 
    <nav class="nav-horizontal-scroll about-content-box mobile_view">
        <ul>
          <?php if(count($building_material_suppliers) > 0){?>
            <li data-page="one" <?php if($category == 'building_material_suppliers'){ ?> class="nav-active" <?php } ?>>
              <span>
                <a href="<?php echo base_url();?>building-material-suppliers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                    <img src="https://www.seemore.in/assets/img/seemore_images/building_material_suppliers.png" height="35" width="35" class="responsive" alt="Building Material Suppliers">
                    <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Building Material Suppliers</p></i>
                </a>
              </span>
            </li>
          <?php } ?>
          <?php if(count($electricians) > 0){?>
          <li data-page="one" <?php if($category == 'electricians'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>electricians-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/electrician.png" height="35" width="35" class="responsive" alt="Electricians">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Electricians</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($painters) > 0){?>
          <li data-page="one" <?php if($category == 'painters'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>painters-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/painters.png" height="35" width="35" class="responsive" alt="Painters">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Painters</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($plumbers) > 0){?>
          <li data-page="one" <?php if($category == 'plumbers'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>plumbers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/plumber_1.png" height="35" width="35" class="responsive" alt="Plumbers">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Plumbers</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($build_planners) > 0){?>
          <li data-page="one" <?php if($category == 'building_design_planners'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>building-design-planners-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/plumber_1.png" height="50" width="65" class="responsive" alt="Building Design Planners">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Building Design Planners</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <!-- <li data-page="one">
            <span>One</span>
          </li>
          <li data-page="two">
            <span>Two</span>
          </li>
          <li data-page="three">
            <span>Three</span>
          </li> -->
        </ul>
      </nav>
    <?php }else{ ?> 
      <h1 class="text-center"><?php echo $category_title;?> in <?php echo $category_city_name;?></h1>
    <?php } ?>

    <section <?php if($is_paid != 1){ ?> id="comp-offer" <?php } ?>  class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>

        <div class="row">
           
           
            <div class="cities col-md-<?php if($is_paid == 1){ ?>12 <?php }else{ ?>8 <?php } ?> col-sm-12" style="display:block;">
                <div class="team-p2-cont text-center <?php if($is_paid == 1){ ?> paid_view <?php } ?>">
                    <div class="result-item-icon"> 
                      <img src="<?php echo $profile_image;?>" height="65" width="65" class="responsive" alt="HEALTHCARE">
                    </div>
                        <h3><?php echo $category_title;?></h3>
                        <h4><?php echo $category_city_name;?></h4>
                        <p>
                          <span><?php echo $category_title;?></span><br>
                          <span><?php echo $category_address;?></span><br>
                          <span><?php echo $category_contact;?></span><br>
                            <span><?php echo $category_city_name;?></span>
                        </p> 
                        <input type="hidden" id="category_title" value="<?php echo $category_title;?>">
                        <input type="hidden" id="category_address" value="<?php echo $category_address;?>">
                        <input type="hidden" id="category_contact" value="<?php echo $category_contact;?>">
                        <input type="hidden" id="category_city_name" value="<?php echo $category_city_name;?>">
                          <?php
                          if($is_paid != 1)
                          {
                            if($category_noted == 1)
                            {
                              ?>
                              <button class="btn btn-md btn-dark float-center"><i class="fa fa-check"></i> Noted</button>
                              <?php
                            }
                            else
                            {
                              ?>
                              <button class="custom-btn btn-11 float-center" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');" style="background: #0aa1b9;"><b>Note</b></button>
                              <br>
                              <?php
                            }
                          }
                        ?>
                    </div>

                     <?php if($is_paid == 1){ ?>
                    <div class="row col-12">
                      <div class="col-3">
                        <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                      </div>
                      <div class="col-3">
                        <a href="tel:<?php echo $category_contact;?>">
                        <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;"><strong><img src="<?php echo base_url();?>assets/img/call.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                        </a>
                      </div>
                      <div class="col-3">
                        <a target="_blank" href="https://www.google.com/maps/?q=<?php echo $lat;?>,<?php echo $lang;?>"><h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;"><strong> <img src="<?php echo base_url();?>assets/img/location.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                        </a>
                      </div>
                      <div class="col-3">
                         <?php
                            if($category_noted == 1)
                            {
                              ?>
                              <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;background-color: darkred;"><strong> <img src="<?php echo base_url();?>assets/img/noted.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6> 
                              <?php
                            }
                            else
                            {
                              ?>
                              <h6 class="bg-default p-2 text-center" style="color:#fff;margin-top:10px;" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');"><strong> <img src="<?php echo base_url();?>assets/img/notes.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"></strong></h6>
                              <?php
                            }
                          ?>
                      </div>
                    </div>

                    <?php if(isset($category_gallery)){ ?>
                      <!-- <h3 class="text-center">Our Gallery</h3>
                      <div class="row">
                        <div class="slider-wrapper">
                          <div class="slider-container">
                            <?php $category_gallery_data = explode(',',$category_gallery);
                            if(isset($category_gallery_data)){
                              $i = 1;
                              foreach ($category_gallery_data as $profile_image) {
                                if($profile_image != ''){
                              ?>
                              <img class="sliderImage" src="<?php echo $category_gallery_path.'/'.$profile_image;?>">
                            
                               <?php
                                }
                               $i++;
                              }
                            }
                            ?>
                            </div>

                          <div class="slider-controls">
                            <span class="control prev">&larr;</span>
                            <span class="control next">&rarr;</span>
                          </div>
                        </div>
                      </div> -->
                    <?php } ?>

                    <div class="col-12">
                        <h6 class="bg-warning p-2 text-center" style="color:#fff;margin-top:10px;color:black;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/views.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; <?php echo $profile_count;?> Views</strong></h6> 
                    </div>

                     <?php if($category_gallery){?>
                    <div>
                      <br>
                      <h3 class="text-center"><?php echo $category_title;?> Gallery</h3>
                      <div class="preview-pic tab-content">
                        <?php $category_gallery_data = explode(',',$category_gallery);
                          if(isset($category_gallery_data)){
                            $i = 1;
                            foreach ($category_gallery_data as $profile_image) {
                              if($profile_image != ''){
                            ?>
                            <div class="tab-pane <?php if($i==1){ echo 'active'; } ?>" id="pic-<?php echo $i;?>"><img src="<?php echo $category_gallery_path.'/'.$profile_image;?>" /></div>
                             <?php
                              }
                             $i++;
                            }
                          }
                          ?>
                      </div>
                      <ul class="preview-thumbnail nav nav-tabs">
                        <?php $category_gallery_data = explode(',',$category_gallery);
                          if(isset($category_gallery_data)){
                            $i = 1;
                            foreach ($category_gallery_data as $profile_image) {
                               if($profile_image != ''){
                            ?>
                            <li class="<?php if($i==1){ echo 'active'; } ?>"><a data-target="#pic-<?php echo $i;?>" data-toggle="tab"><img src="<?php echo $category_gallery_path.'/'.$profile_image;?>" /></a></li>
                        <?php
                              }
                              $i++;
                            }
                          }
                          ?>
                      </ul>
                    </div>
                    <?php } ?>

                    <?php }else{ ?>
                    <div class="row">
                      <div class="col-md-4">
                        <h6 class="bg-success p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"> Share Via WhatsApp</strong></h6> 
                      </div>
                      <div class="col-md-4">
                         <?php
                            if($category_noted == 1)
                            {
                              ?>
                              <h6 class="bg-info p-2 text-center" style="color:#fff;margin-top:10px;color:#fff;background-color: darkred;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/noted.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; Noted</strong></h6> 

                              <?php
                            }
                            else
                            {
                              ?>
                                <h6 class="bg-warning p-2 text-center" style="color:#fff;margin-top:10px;color:black;" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');" ><strong> <img src="<?php echo base_url();?>assets/img/notes.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">&nbsp;&nbsp; Note</strong></h6> 


                              <?php
                            }
                          ?>
                      </div>
                    </div>
                     <?php } ?>
                
            </div>
            <?php if($is_paid != 1){ ?>
             <div class="cities col-md-4 col-sm-12 text-center desktop_view">
              <br>
                <?php
                if($category != 'building_material_suppliers')
                {
                  if(count($building_material_suppliers) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/building_material_suppliers.png" height="35" width="35" class="responsive" alt="Building Material Suppliers">
                      <h6 class="head_title"><a href="<?php echo base_url();?>building-material-suppliers-list-in-<?php echo $category_city_alias;?>">Building Material Suppliers</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'electricians')
                {
                  if(count($electricians) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/electrician.png" height="35" width="35" class="responsive" alt="Electricians">
                      <h6 class="head_title"><a href="<?php echo base_url();?>electricians-list-in-<?php echo $category_city_alias;?>">Electricians</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'painters')
                {
                  if(count($painters) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/painters.png" height="35" width="35" class="responsive" alt="Painters">
                      <h6 class="head_title"><a href="<?php echo base_url();?>painters-list-in-<?php echo $category_city_alias;?>">Painters</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
                <?php
                if($category != 'plumbers')
                {
                  if(count($plumbers) > 0){
                ?>
                <div class="col-md-12 col-sm-12 col-xs-12">
                  <div class="about-content-box wow fadeInUp" data-wow-delay="0.5s" style="visibility: visible; animation-delay: 0.5s; animation-name: fadeInUp;">
                      <img src="https://www.seemore.in/assets/img/seemore_images/plumber_1.png" height="35" width="35" class="responsive" alt="Plumbers">
                      <h6 class="head_title"><a href="<?php echo base_url();?>plumbers-list-in-<?php echo $category_city_alias;?>">Plumbers</a></h6>
                  </div>
                </div>
                <?php 
                  }
                }
                ?>
            </div>
            <?php } ?>

          </div>

        <br>
        
        </div>
      </div>
    </section>

     <div class="container"> 
      <?php if($category == 'building_material_suppliers'){
      ?>

        <section id="build_material_section">
          <div class="container">
           <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php if(count($city_building_material_suppliers) > 0){
               ?>
              <h3 class="bg-info text-center card-header" style="color:#fff;">Building Material Suppliers in <?php echo $category_city_name;?></h3>
               <?php
                $i= 0;
                foreach ($city_building_material_suppliers as $val1) {
                //  if($i < 5){ 
                ?>   
                       <tr>
                        <td>  
                          <div class="toggle">
                             <?php $building_supplier_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val1['build_material_supplier']));?>
                              <a href="<?php base_url();?><?php echo $val1['build_sup_id'];?>-<?php echo strtolower(str_replace(' ','-',$building_supplier_alias));?>-building-material-suppliers-in-<?php echo $val1['city_alias'];?>">
                            <div class="toggle-title ">
                              <h3>
                              <span class="title-name"><?php echo $val1['build_material_supplier'];?></span>
                              </h3>
                            </div>
                            </a>
                          </div> 
                          
                      </td>
                    </tr>
                    <?php
                    //  }
                      $i++;
                    }
                  }
                  ?>
              </tbody>
          </table>
          <?php if(count($city_building_material_suppliers) > 9){
           ?>
            <a href="<?php echo base_url();?>building-material-suppliers-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </div>
      </section>

      <?php
      }
      ?>
        
      <?php if($category == 'electricians'){
      ?>
      <section id="electrician_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
             
              <?php if(count($city_electricians) > 0){
              ?>
              <div class="row">
                 <div class="row ml-2 mr-2">
                     <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                      <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                 </div>
              </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;">Electricians in <?php echo $category_city_name;?></h3>
              <?php
                  $i = 0;
                  foreach ($city_electricians as $val2) {
                  // if($i < 5){ 
                  ?>   
                         <tr>
                          <td>  
                            <div class="toggle">
                               <?php $electrician_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val2['electrician']));?>
                              <a href="<?php base_url();?><?php echo $val2['electrician_id'];?>-<?php echo strtolower(str_replace(' ','-',$electrician_alias));?>-electricians-in-<?php echo $val2['elect_city_alias'];?>">
                              <div class="toggle-title ">
                                <h3>
                                <span class="title-name"><?php echo $val2['electrician'];?></span>
                                </h3>
                              </div>
                              </a>
                            </div> 
                            
                        </td>
                      </tr>
                      <?php
                      }
                      $i++;
                    //  }
                    }
                    ?>
              </tbody>
          </table>
           <?php if(count($city_electricians) > 9){
           ?>
            <a href="<?php echo base_url();?>electricians-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
            <br>
            <?php } ?>
        </section>
        <?php } ?>

        <?php if($category == 'painters'){
      ?>
        <section id="painter_section">
          <table class="myTable" class="display" style="width:100%">
            <tbody>
               <?php 
                if(count($city_painters) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
               <h3 class="bg-info text-center card-header" style="color:#fff;">Painters in <?php echo $category_city_name;?></h3>
               <?php
                  $i = 0;
                    foreach ($city_painters as $val3) {
                     //  if($i < 5){ 
                    ?>   
                           <tr>
                            <td>  
                              <div class="toggle">
                                  <?php $painter_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val3['painter']));?>
                                  <a href="<?php base_url();?><?php echo $val3['painter_id'];?>-<?php echo strtolower(str_replace(' ','-',$painter_alias));?>-painters-in-<?php echo $val3['city_alias'];?>">
                                <div class="toggle-title ">
                                  <h3>
                                  <span class="title-name"><?php echo $val3['painter'];?></span>
                                  </h3>
                                </div>
                                </a>
                              </div> 
                              
                          </td>
                        </tr>
                        <?php
                      //  }
                        $i++;
                        }
                      }
                      ?>
              </tbody>
          </table>
          <?php if(count($city_painters) > 9){
           ?>
          <a href="<?php echo base_url();?>painters-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

      <?php if($category == 'plumbers'){
      ?>
      <section id="plumber_section">
          <table class="myTable" class="display" style="width:100%">
               <?php if(count($city_plumbers) > 0){
               ?>
                <div class="row">
                   <div class="row ml-2 mr-2">
                       <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                        <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                   </div>
                </div>
              <h3 class="bg-info text-center card-header" style="color:#fff;">Plumbers in <?php echo $category_city_name;?></h3>
               <?php
                    $i = 0;
                    foreach ($city_plumbers as $val4) {
                     // if($i < 5){ 
                      ?>   
                             <tr>
                              <td>  
                                <div class="toggle">
                                   <?php $plumber_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val4['plumber']));?>
                                    <a href="<?php base_url();?><?php echo $val4['plumber_id'];?>-<?php echo strtolower(str_replace(' ','-',$plumber_alias));?>-plumbers-in-<?php echo $val4['plumb_city_alias'];?>">
                                  <div class="toggle-title ">
                                    <h3>
                                    <span class="title-name"><?php echo $val4['plumber'];?></span>
                                    </h3>
                                  </div>
                                  </a>
                                </div> 
                                
                            </td>
                          </tr>
                          <?php
                         //   }
                          $i++;
                        }
                      }
                      ?>
              </tbody>
          </table>
          <?php if(count($city_plumbers) > 9){
           ?>
          <a href="<?php echo base_url();?>plumbers-list-in-<?php echo $category_city_alias;?>"><h4 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h4></a>
          <br>
          <?php } ?>
      </section>
      <?php } ?>

        <div id="tsum-tabs">
            <!-- <main> -->
              <!-- <?php if(count($city_building_material_suppliers) > 0){ ?>
              <input id="tab1" type="radio" name="tabs" checked>
              <label for="tab1">Build Material Suppliers</label>
              <?php } ?>
              <?php if(count($electricians) > 0){ ?>
              <input id="tab2" type="radio" name="tabs">
              <label for="tab2">Electricians</label>
               <?php } ?>
              <?php if(count($painters) > 0){ ?>
              <input id="tab3" type="radio" name="tabs">
              <label for="tab3">Painters</label>
               <?php } ?>
              <?php if(count($plumbers) > 0){ ?>
              <input id="tab4" type="radio" name="tabs">
              <label for="tab4">Plumbers</label>
               <?php } ?> -->
                

              
                
              
                

            
            
            <!-- </main> -->
          </div>
      </div>


      <div id="myModals" class="modal fade" role="dialog">
        <div class="modal-dialog">

          <!-- Modal content-->
          <div class="modal-content">
            <div class="modal-header">
              <button type="button" class="close" data-dismiss="modal">&times;</button>
              <h4 class="modal-title">Modal Header</h4>
            </div>
            <div class="modal-body">
              <p>Some text in the modal.</p>
            </div>
            <div class="modal-footer">
              <button type="button" class="btn btn-default" data-dismiss="modal">Close</button>
            </div>
          </div>

        </div>
      </div>
      

      <!------ MOBILE BOTTOM MENU  --->
    <!--  <nav class="mobile-nav">
        <a href="<?php echo base_url();?>building-material-suppliers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
            <i class="fa fa-building fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Building Material Suppliers</p></i>
        </a>
        <a href="<?php echo base_url();?>electricians-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
            <i class="fa fa-lightbulb-o fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Electricians</p></i>
        </a>
        <a href="<?php echo base_url();?>painters-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
           <i class="fa fa-paint-brush fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Painters</p></i>
        </a>
        <a href="<?php echo base_url();?>plumbers-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
           <i class="fa fa-bath fa-2x text-center"><p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Plumbers</p></i>
        </a>
    </nav>
 -->
      <!------ MOBILE BOTTOM MENU  --->



  </body>
</html>
