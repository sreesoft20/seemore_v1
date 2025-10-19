<!DOCTYPE html>
<html lang="en">
  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title><?php echo $building_material_suppliers['build_material_supplier'];?> - Best Building material Suppliers in <?php echo $building_material_suppliers['city_name'];?> Seemore - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
     <?php $building_supplier_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($building_material_suppliers['build_material_supplier']));?>
    <link rel="canonical" href="https://www.seemore.in/<?php echo $building_material_suppliers['build_sup_id'];?>-<?php echo strtolower(str_replace(' ','-',$building_supplier_alias));?>-building-material-suppliers-in-<?php echo $building_material_suppliers['city_alias'];?>" />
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
  </style>
  </head>
 <?php $this->load->view('header');?>
  <body id="page-top">
    <div id="home-p" class="home-p construction_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $building_material_suppliers['build_material_supplier'];?></h1>
        <p>See more</p>
      </div>
    </div> 

    <section id="single-news-p1" class="single-news-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-12">
            <div class="single-news-p1-cont" style="margin-bottom: 30px; box-shadow: 1px 1px 1px rgba(0,0,0,0.1);">
              <div class="single-news-desc m-0 pt-1 pb-0 px-0">
                <div class="row">
                  <div class="col-md-8">
                    <h3><?php echo $building_material_suppliers['build_material_supplier'];?></h3>
                    <ul class="list-inline">
                      <li><?php echo $building_material_suppliers['city_name'];?></li>
                      <?php 
                      $noted_building_suppliers = ltrim($this->session->userdata('building_suppliers'), ','); 
                      ?>
                    </ul>
                  </div>
                  <div class="col-md-4">
                    <?php
                      if(strpos($noted_building_suppliers, $building_material_suppliers['build_sup_id']) !== false)
                      {
                        ?>
                        <button class="btn btn-md btn-dark float-right"><i class="fa fa-check"></i> Noted</button>
                        <?php
                      }
                      else
                      {
                        ?>
                        <button class="custom-btn btn-11 float-right" id="building_suppliers_notes_<?php echo $building_material_suppliers['build_sup_id'];?>" onclick="storeNotes('building_suppliers','<?php echo $building_material_suppliers['build_sup_id'];?>');"><b>Save </b>Contact as <b>Notes</b></button>
                        <?php
                      }
                    ?>
                  </div>  
                </div>
                <hr>
                <div class="bg-light-gray">
                  <p style="font-size: 20px;">
                    <span><?php echo $building_material_suppliers['build_material_supplier'];?><span><br>
                    <span><?php echo $building_material_suppliers['supplier_address'];?><span><br>
                    <span><?php echo $building_material_suppliers['supplier_contact_no'];?><span><br>
                      <span><?php echo $building_material_suppliers['city_name'];?><span>
                  </p> 
                </div> 
              </div>
            </div>
             <div class="row ml-2 mr-2">
                 <h3>Other Building Material Suppliers in <?php echo $building_material_suppliers['city_name'];?></h3>
                  <p>We have the list of Building Material Suppliers each and every city wise.And also we have the information about the Building Material Suppliers and the Address, Phone No and etc. Thease are all the Building Material Suppliers in <?php echo $building_material_suppliers['city_name'];?></p>
             </div>
          </div>
        </div>
      </div>
    </section>
     <div class="container"> 
        <div id="tsum-tabs">
            <!-- <main> -->
              <?php if(count($city_building_material_suppliers) > 0){ ?>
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
               <?php } ?>
                <section id="build_material_section">
                  <div class="container">
                   <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Building Material Suppliers in <?php echo $building_material_suppliers['city_name'];?></h3>
                       <?php if(isset($city_building_material_suppliers)){
                        foreach ($city_building_material_suppliers as $val1) {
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
                            }
                          }
                          ?>
                      </tbody>
                  </table>
                </div>
              </section>

              <section id="electrician_section">
                <table class="myTable" class="display" style="width:100%">
                  <thead>
                      <tr>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                    <h3 class="bg-info text-center card-header" style="color:#fff;">Electricians in <?php echo $building_material_suppliers['city_name'];?></h3>
                    <?php if(isset($electricians)){
                        foreach ($electricians as $val2) {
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
                          }
                          ?>
                    </tbody>
                </table>
              </section>
                
              
                
              <section id="painter_section">
                <table class="myTable" class="display" style="width:100%">
                  <thead>
                      <tr>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                    <h3 class="bg-info text-center card-header" style="color:#fff;">Painters in <?php echo $building_material_suppliers['city_name'];?></h3>
                     <?php if(isset($painters)){
                          foreach ($painters as $val3) {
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
                              }
                            }
                            ?>
                    </tbody>
                </table>
            </section>

            <section id="plumber_section">
                <table class="myTable" class="display" style="width:100%">
                  <thead>
                      <tr>
                          <th></th>
                      </tr>
                  </thead>
                  <tbody>
                    <h3 class="bg-info text-center card-header" style="color:#fff;">Plumbers in <?php echo $building_material_suppliers['city_name'];?></h3>
                     <?php if(isset($plumbers)){
                          foreach ($plumbers as $val4) {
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
                              }
                            }
                            ?>
                    </tbody>
                </table>
            </section>
            
            <!-- </main> -->
          </div>
      </div>
  </body>
</html>
