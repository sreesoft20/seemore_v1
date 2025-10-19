
<!DOCTYPE html>
<html lang="en">

 <head>

    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="<?php echo $photography['photographer_name'];?> - Seemore - Best Photographers and Videographers for Wedding & Special Occasions - Best Pre Wedding and Post Wedding Photoshoot " />
    <meta name="description" content="Seemore - Best Photographers and Videographers for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, Best Photographers/Videographers for Wedding & Special Occasions. common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $photography['photographer_name'];?> - Seemore - Best Photographers and Videographers for Wedding & Special Occasions - Best Pre Wedding and Post Wedding Photoshoot</title>
    <meta property="og:title" content="<?php echo $photography['photographer_name'];?> - Seemore - Best Photographers/Videographers for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Best Photographers/Videographers for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <?php $photography_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($photography['photographer_name']));?>
    <link rel="canonical" href="<?php echo $view_page_url;?>" />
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
<?php
    $this->load->library('library');
    $result = $this->library->calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_page_url);
  ?>
   <div id="home-p" class="home-p photography_banner text-center">
      <div class="container">
        <h1> <?php echo $photography['photographer_name'];?></h1>
        <p><?php echo $photography['city_name'];?></p>
      </div>
    </div> 
    <nav class="nav-horizontal-scroll about-content-box mobile_view">
        <ul>
          <?php if(count($beauty_parlours) > 0){?>
            <li data-page="one" <?php if($category == 'beauty_parlours'){ ?> class="nav-active " <?php } ?>>
              <span>
                <a href="<?php echo base_url();?>beauty-parlour-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                    <img src="https://www.seemore.in/assets/img/seemore_images/beauty_parlor.png" height="50" width="65" class="responsive" alt="Beauty Parlour">
                    <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Beauty Parlour</p></i>
                </a>
              </span>
            </li>
          <?php } ?>
          <?php if(count($catering_services) > 0){?>
          <li data-page="one" <?php if($category == 'catering_services'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>catering-services-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/catering_services.png" height="50" width="65" class="responsive" alt="Catering Services">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Catering Services</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($covering_jewellery_shops) > 0){?>
          <li data-page="one" <?php if($category == 'covering_jewellery_shops'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>covering-jewellery-shops-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/covering_jwellery.png" height="50" width="65" class="responsive" alt="Covering Jewellery Shops">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Covering Jewellery Shops</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($marriage_decorators) > 0){?>
          <li data-page="one" <?php if($category == 'marriage_decorators'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>marriage-decorators-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/marriage_decoration.png" height="50" width="65" class="responsive" alt="Marriage Decorators">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Marriage Decorators</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($marriage_halls) > 0){?>
          <li data-page="one" <?php if($category == 'marriage_halls'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>marriage-halls-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/marriage_halls.png" height="50" width="65" class="responsive" alt="Marriage Halls">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Marriage Halls</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($matiromony_services) > 0){?>
          <li data-page="one" <?php if($category == 'matiromony_services'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>matiromony-services-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                   <img src="https://www.seemore.in/assets/img/seemore_images/matrimony_services.png" height="50" width="65" class="responsive" alt="Matiromony Services">
                   <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Matiromony Services</p></i>
              </a>
            </span>
          </li>
          <?php } 
          ?>
          <?php if(count($photography) > 0){?>
          <li data-page="one" <?php if($category == 'photography'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>photography-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/photography.png" height="50" width="65" class="responsive" alt="Photography">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Photography</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
          <?php if(count($cabs) > 0){?>
          <li data-page="one" <?php if($category == 'cabs'){ ?> class="nav-active " <?php } ?>>
            <span>
              <a href="<?php echo base_url();?>cabs-list-in-<?php echo $category_city_alias;?>" class="bloc-icon">
                  <img src="https://www.seemore.in/assets/img/seemore_images/cab.png" height="50" width="65" class="responsive" alt="Cabs">
                  <p class="text-muted" style="font-size:xx-small;font-weight: bolder;">Cabs</p></i>
              </a>
            </span>
          </li>
          <?php } ?>
        </ul>
      </nav>
    <section id="project-p1" class="project-p1">
      <div class="container-fluid">
        <br>
        <?php $this->load->view('home/breadcrumb');?>
        <div class="  row">
              <div class="col-md-3 col-sm-6 col-xs-12 bg-matisse">
              <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="0.3s">
                <i class="fa fa-address-card fa-2x"></i>
                <p>Address
                  <br>
                <?php echo $photography['address'];?></p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12 bg-chathams">
              <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="0.6s">
                <i class="fa fa-line-chart fa-2x"></i>
                <p>Budget<br>
                <?php 
                if($photography['average_budget'] == '-1')
                {
                  echo '-';
                }
                else
                {
                  echo '₹ '.$photography['average_budget'];  
                }
                
                ?></p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12 bg-atlis">
              <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="0.9s">
                <i class="fa fa-phone fa-2x"></i>
                <p>Contact No<br>
                <?php echo $photography['mobile_no'];?></p>
              </div>
            </div>
            <div class="col-md-3 col-sm-6 col-xs-12 bg-starship">
              <div class="project-p1-cont wow fadeInUp  text-center" data-wow-delay="1.2s">
                <i class="fa fa-star  fa-2x"></i>
                <p>Rating<br>
                  <?php echo $photography['overall_rating'];?> / 5</p>
              </div>
            </div>
        </div>
      </div>
    </section>
    <section id="project-p2" class="project-p2">
      <div class="container-fluid">
        <div class="row"> 
            <div class="col-md-12">
              <span>
              </span>
              <br>
            </div>
            <div class="preview col-md-6">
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
              <?php 
                }
                else
                {
                ?>
                <div id="carouselExampleIndicators" class="carousel slide my-4" data-ride="carousel"> 
                 <div class="carousel-inner" role="listbox">
                    <?php if(isset($photography_gallery)){
                      $i = 0;
                      foreach ($photography_gallery as $val) {
                        $i++;
                      ?>
                        <div class="carousel-item <?php if($i==1){ echo 'active'; } ?> " align="center">
                          <img class="d-block img-fluid" src="<?php echo $val['image_url'];?>" alt="First slide">
                        </div>
                         <?php
                      }
                    }
                    ?>
                 </div>
                 <a class="carousel-control-prev" href="#carouselExampleIndicators" role="button" data-slide="prev">
                  <span class="carousel-control-prev-icon bg-dark" aria-hidden="true"></span>
                  <span class="sr-only">Previous</span>
                 </a>
                 <a class="carousel-control-next" href="#carouselExampleIndicators" role="button" data-slide="next">
                  <span class="carousel-control-next-icon bg-dark" aria-hidden="true"></span>
                  <span class="sr-only">Next</span>
                 </a>
               </div>

                <?php
                }
                ?>


<!-- 
                <div class="preview-pic tab-content">
              <?php if(isset($photography_gallery)){
              $i = 0;
              foreach ($photography_gallery as $val) {
                $i++;
              ?>
                 <div class="tab-pane <?php if($i==1){ echo 'active'; } ?>" id="pic-<?php echo $i;?>"><img src="<?php echo $val['image_url'];?>" /></div>
               
                <?php
              }
            }
            ?>
              </div>
                <ul class="preview-thumbnail nav nav-tabs">
                  <?php if(isset($photography_gallery)){
              $i = 0;
              foreach ($photography_gallery as $val) {
                $i++;
              ?>
                  <li <?php if($i==1){ echo 'active'; } ?> onclick="photo_gallery('<?php echo $i;?>');"><a data-target="#pic-<?php echo $i;?>" data-toggle="tab"><img src="<?php echo $val['image_url'];?>" /></a></li>
                  <?php
            }
          }
          ?>
                </ul>
              </div> -->
          </div>
           <div class="details col-md-6">
                <div class="service-item">
                    <div class="result-item-icon"> 
                        <img src="https://www.seemore.in/assets/img/seemore_images/photography.png" class="responsive" alt="Photography">
                    </div>
                    <div class="service-item-title">
                        <h3><?php echo $category_title;?></h3>
                    </div>
                    <div class="service-item-desc">
                        <h6><?php echo $category_city_name;?></h6>
                        <p class="product-description">
                        <?php if( $photography['address'] != ''){ ?><?php echo $photography['address'];?><br><?php } ?>
                        <?php if( $photography['area_name'] != ''){ ?><?php echo $photography['area_name'];?><br><?php } ?>
                        <?php if( $photography['city_name'] != ''){ ?><?php echo $photography['city_name'];?><br><?php } ?>
                        <?php if( $photography['pincode'] != ''){ ?><?php echo $photography['pincode'];?><br><?php } ?>
                        </p>


                        <input type="hidden" id="category_title" value="<?php echo $category_title;?>">
                        <input type="hidden" id="category_address" value="<?php echo $category_address;?>">
                        <input type="hidden" id="category_contact" value="<?php echo $category_contact;?>">
                        <input type="hidden" id="category_city_name" value="<?php echo $category_city_name;?>">
                        
                        <div class="rating">
                          <div class="stars">
                            <?php $overall_rating = round($photography['overall_rating']);?>
                            <?php
                            for($j=1;$j < 6;$j++)
                            {
                              if($overall_rating != 0)
                              {
                                  if($j <= $overall_rating)
                                  {
                                    echo '<span class="fa fa-star checked"></span>';
                                  }
                                  else
                                  {
                                     echo '<span class="fa fa-star"></span>';
                                  }
                              }
                              else
                              {
                                  echo '<span class="fa fa-star"></span>';
                              }
                            }
                            ?>
                          </div>
                          <span class="review-no"><?php echo $overall_rating;?> reviews</span>
                        </div>


                          <?php
                          if($category_noted == 1)
                          {
                            ?>
                            <button class="btn btn-md btn-dark float-center"><i class="fa fa-check"></i> Noted</button>
                            <?php
                          }
                          else
                          {
                            ?>
                            <button class="custom-btn btn-11 float-center" id="<?php echo $category_notes_name;?>_notes_<?php echo $category_view_id;?>" onclick="storeNotes('<?php echo $category_notes_name;?>','<?php echo $category_view_id;?>');" style="background: #0aa1b9;"><b>Save Contact</b></button>
                            <br>
                            <?php
                          }
                        ?>
                        <div class="content-title-underline-light"></div> 
                    </div>
                     <h6 class="bg-success p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#category-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>"> Share Via WhatsApp</strong></h6> 
                </div>
               
                <h4 class="price">Budeget Price (min): <span>₹ <?php if( $photography['average_budget'] != '-1'){ ?><?php echo $photography['average_budget'];?><?php } ?></span></h4>
                <p class="vote">
                <?php echo $photography['photographer_name'];?> , we're more than just wedding photographers – we're storytellers. We believe that every couple's love story is unique, and we're honored to be a part of it. With a keen eye for detail and a passion for capturing life's most precious moments, we create unforgettable wedding photography that leaves you with a lifetime of memories.
                        We're all about capturing the joy, laughter, and love that fills your special day. Our photography style is a blend of classic elegance and modern flair, with an emphasis on natural light, candid moments, and vibrant colors. From the first glance to the last dance, we'll be there to capture every nuance of your wedding day.
                  <br><br>
                  <?php echo $photography['photographer_name'];?> vision is to improve the wedding experience of couples wherever with creative administrations and steady conveyance in an expert manner. Your wedding is an uncommon achievement in your life and in the life of everyone around you. Why not make it significantly all the more energizing by getting the absolute best wedding picture takers in India to catch these enchanted minutes.
                </p>
                <h6 class="sizes">Contact No:
                  <span class="size" data-toggle="tooltip" title="small"><?php if( $photography['mobile_no'] != '-1'){ ?><?php echo $photography['mobile_no'];?><?php } ?></span>
                </h6>
                <div class="form-group">
                  <script src='https://maps.googleapis.com/maps/api/js?key=AIzaSyAnyjyaf3e7G-BPVn3u2VatgIGLfsxJZaA&callback=myMap'></script><div style='overflow:hidden;height:360px;width:360px;'><div id='gmap_canvas' style='height:360px;width:360px;'></div><div><small><a href="http://embedgooglemaps.com">                 embed google maps             </a></small></div><div><small><a href="https://privacypolicygenerator.info">privacy policy generator</a></small></div><style>#gmap_canvas img{max-width:none!important;background:none!important}</style></div><script type='text/javascript'>function init_map(){var myOptions = {zoom:12,center:new google.maps.LatLng(<?php echo $photography['latitude'];?>, <?php echo $photography['longitude'];?>),mapTypeId: google.maps.MapTypeId.ROADMAP};map = new google.maps.Map(document.getElementById('gmap_canvas'), myOptions);marker = new google.maps.Marker({map: map,position: new google.maps.LatLng(<?php echo $photography['latitude'];?>, <?php echo $photography['longitude'];?>)});infowindow = new google.maps.InfoWindow({content:'<strong><?php echo $photography['photographer_name'];?></strong><br><?php echo $photography['address'];?><br><?php echo $photography['city_name'];?><br>'});google.maps.event.addListener(marker, 'click', function(){infowindow.open(map,marker);});infowindow.open(map,marker);}google.maps.event.addDomListener(window, 'load', init_map);</script>
                </div>
              </div>
          </div> 
      </div>
    </section>
    
      <div class="container">
        <div class="row">
            <div class="col-md-12">
                <?php if($category == 'photography'){
                  ?>
                  <section id="photography_section">
                      <table  class="display" style="width:100%">
                           <?php if(count($city_photography) > 0){
                           ?>
                            <div class="row">
                               <div class="row ml-2 mr-2">
                                   <h3>Other <?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                                    <p>We have the list of <?php echo $sub_category;?> each and every city wise.And also we have the information about the <?php echo $sub_category;?> and the Address, Phone No and etc. Thease are all the <?php echo $sub_category;?> in <?php echo $category_city_name;?></p>
                               </div>
                            </div>
                          <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $sub_category;?> in <?php echo $category_city_name;?></h3>
                           <?php
                                $i = 0;
                                foreach ($city_photography as $val6) {
                                  if($i < 5){ 
                                  ?>   
                                         <tr>
                                          <td>  
                                            <div class="toggle">
                                                <a href="<?php base_url();?><?php echo $val6['photograph_id'];?>-<?php echo $val6['alias'];?>-photography-in-<?php echo $val6['city_alias'];?>">
                                              <div class="toggle-title ">
                                                <h3>
                                                <span class="title-name"><?php echo $val6['photographer_name'];?></span>
                                                </h3>
                                              </div>
                                              </a>
                                            </div> 
                                            
                                        </td>
                                      </tr>
                                      <?php
                                        }
                                      $i++;
                                    }
                                  }
                                  ?>
                          </tbody>
                      </table>
                      <?php if(count($city_photography) > 9){
                       ?>
                      <a href="<?php echo base_url();?>photography-list-in-<?php echo $category_city_alias;?>"><h6 class="bg-info text-center card-header" style="color:#fff;">Click Here For More <?php echo $sub_category;?> in <?php echo $category_city_name;?></h6></a>
                      <br>
                      <?php } ?>
                  </section>
                  <?php } ?>
            </div>
              
            </div>  
        
        </div>
      </div>
  </body>

</html>
