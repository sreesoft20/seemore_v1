
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Best Marriage Decorators for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, Best Marriage Decorators for Wedding & Special Occasions. common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Best Marriage Decorators for Wedding & Special Occasions. Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Best Marriage Decorators for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Best Marriage Decorators for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <?php $decorator_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($marriage_decorators['decorator_name']));?>
    <link rel="canonical" href="https://www.seemore.in/<?php echo $marriage_decorators['md_id'];?>-<?php echo strtolower(str_replace(' ','-',$decorator_alias));?>-marriage-decorators-in-<?php echo $marriage_decorators['city_alias'];?>" />
    <script async src="https://www.googletagmanager.com/gtag/js?id=UA-86333015-3"></script>
    <script>
      window.dataLayer = window.dataLayer || [];
      function gtag(){dataLayer.push(arguments);}
      gtag('js', new Date());
    
      gtag('config', 'UA-86333015-3');
    </script>
     <style type="text/css">
     #tsum-tabs label[for*='1']:before { content: '\f118'; }
#tsum-tabs label[for*='2']:before { content: '\f0f5'; }
#tsum-tabs label[for*='3']:before { content: '\f219'; }
#tsum-tabs label[for*='4']:before { content: '\f06b'; }
#tsum-tabs label[for*='5']:before { content: '\f0f7'; }
#tsum-tabs label[for*='6']:before { content: '\f1e7'; }

#tsum-tabs #tab1:checked ~ #parlours_section,
#tsum-tabs #tab2:checked ~ #caterings_section,
#tsum-tabs #tab3:checked ~ #jwellery_section,
#tsum-tabs #tab4:checked ~ #decorators_section,
#tsum-tabs #tab5:checked ~ #halls_section,
#tsum-tabs #tab6:checked ~ #matrinmony_section,
#tsum-tabs #tab7:checked ~ #content7 {
  display: block;
}
  </style>
  </head>
<?php $this->load->view('header');?>
  <body id="page-top">
   <div id="home-p" class="home-p decorator_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $marriage_decorators['decorator_name'];?></h1>
        <p>See more</p>
      </div>
    </div> 
    <section id="single-news-p1" class="single-news-p1">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>
        <div class="row">
          <div class="col-md-8">
            <div class="single-news-p1-cont" style="margin-bottom: 30px; box-shadow: 1px 1px 1px rgba(0,0,0,0.1);">
              <div class="single-news-desc m-0 pt-1 pb-0 px-0">
                <div class="row">
                  <div class="col-md-8">
                    <h3><?php echo $marriage_decorators['decorator_name'];?></h3>
                    <ul class="list-inline">
                      <li><?php echo $marriage_decorators['city_name'];?></li>
                       <?php 
                          $noted_marriage_decorators = ltrim($this->session->userdata('marriage_decorators'), ','); 
                        ?>
                    </ul>
                  </div>
                  <div class="col-md-4">
                    <?php
                      if(strpos($noted_marriage_decorators, $marriage_decorators['md_id']) !== false)
                      {
                        ?>
                        <button class="btn btn-md btn-dark mb-2 float-right"><i class="fa fa-check"></i> Noted</button>
                        <?php
                      }
                      else
                      {
                        ?>
                        <button class="custom-btn btn-11 float-right" id="marriage_decorators_notes_<?php echo $marriage_decorators['md_id'];?>" onclick="storeNotes('marriage_decorators','<?php echo $marriage_decorators['md_id'];?>');"><b>Save </b>Contact as <b>Notes</b></button>
                        <?php
                      }
                    ?>
                  </div>  
                </div>
                <hr>
                <div class="bg-light-gray">
                  <p style="font-size: 20px;">
                    <span><?php echo $marriage_decorators['decorator_name'];?></span><br>
                    <span><?php echo $marriage_decorators['decorator_address'];?></span><br>
                    <span><?php echo $marriage_decorators['decorator_contact_no'];?></span><br>
                      <span><?php echo $marriage_decorators['city_name'];?></span>
                  </p> 
                </div> 
              </div>
            </div>
          </div>
          <div class="col-md-4 mt-2">
              <div>
                  <div class="project-p1-cont wow text-center photography_side_banner">
                    <a href="<?php echo base_url();?>photography">
                      <p class="mt-3"><b><br><br><br><br><br><br><br></b></p>
                    </a>
                  </div>
              </div>
              <br>
              <div>
                  <div class="project-p1-cont wow text-center cabs_side_banner">
                    <a href="<?php echo base_url();?>cabs">
                      <p class="mt-3"><b><br><br><br><br><br><br><br></b></p>
                    </a>
                  </div>
              </div>
          </div>
             <div class="row">
                <div class="career-p1-desc">
                  <h4>Other Marriage Decorators in <?php echo $marriage_decorators['city_name'];?></h4>
                  <div class="heading-border-light"></div>
                  <p>We have the list of Marriage Decorators each and every city wise.And also we have the information about the Marriage Decorators and the Address, Phone No and etc. Thease are all the marriage_decorators in <?php echo $marriage_decorators['city_name'];?></p>
                 
                </div>
             </div>
          </div>
        </div>
      </div>
    </section>
    <div class="container"> 
        <div class="row">
          <div id="tsum-tabs">
              <!-- <main> -->
                <?php if(count($beauty_parlours) > 0){ ?>
                  <input id="tab1" type="radio" name="tabs">
                  <label for="tab1">Beauty Parlors</label>
                 <?php } ?>
                 <?php if(count($catering_services) > 0){ ?>
                <input id="tab2" type="radio" name="tabs">
                <label for="tab2">Catering Services</label>
                  <?php } ?>
                 <?php if(count($covering_jewellery_shops) > 0){ ?>
                <input id="tab3" type="radio" name="tabs">
                <label for="tab3">Covering jwellery</label>
                  <?php } ?>
                 <?php if(count($city_marriage_decorators) > 0){ ?>
                <input id="tab4" type="radio" name="tabs" checked>
                <label for="tab4">Marriage Decorators</label>
                <?php } ?>
                 <?php if(count($marriage_halls) > 0){ ?>
                 <input id="tab5" type="radio" name="tabs">
                <label for="tab5">Marriage Halls</label>
                <?php } ?>
                 <?php if(count($matiromony_services) > 0){ ?>
                 <input id="tab6" type="radio" name="tabs">
                <label for="tab6">Matrimony Services</label>
                  <?php } ?>

                <section id="caterings_section">
                  <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                       <h3 class="bg-info text-center card-header" style="color:#fff;">Catering Services in <?php echo $marriage_decorators['city_name'];?></h3>
                      <?php if(isset($catering_services)){
                          foreach ($catering_services as $val3) {
                          ?>   
                                 <tr>
                                  <td>  
                                    <div class="toggle">
                                      <?php $catering_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val3['caterer_name']));?>
                                     <a href="<?php base_url();?><?php echo $val3['cs_id'];?>-<?php echo strtolower(str_replace(' ','-',$catering_alias));?>-catering-services-in-<?php echo $val3['city_alias'];?>">
                                      <div class="toggle-title ">
                                        <h3>
                                        <i class="fa fa-search"></i>
                                        <span class="title-name"><?php echo $val3['caterer_name'];?></span>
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

                  <section id="parlours_section">
                    <div class="container">
                     <table class="myTable" class="display" style="width:100%">
                      <thead>
                          <tr>
                              <th></th>
                          </tr>
                      </thead>
                      <tbody>
                        <h3 class="bg-info text-center card-header" style="color:#fff;">Beauty Parlors in <?php echo $marriage_decorators['city_name'];?></h3>
                        <?php if(isset($beauty_parlours)){
                            foreach ($beauty_parlours as $val2) {
                            ?>   
                                   <tr>
                                    <td>  
                                      <div class="toggle">
                                           <?php $parlour_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val2['parlor_name']));?>
                                          <a href="<?php base_url();?><?php echo $val2['bp_id'];?>-<?php echo strtolower(str_replace(' ','-',$parlour_alias));?>-beauty-parlour-in-<?php echo $val2['city_alias'];?>">
                                        <div class="toggle-title ">
                                          <h3>
                                          <i class="fa fa-search"></i>
                                          <span class="title-name"><?php echo $val2['parlor_name'];?></span>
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

                  
                
                  
                <section id="jwellery_section">
                  <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Covering Jwellery Shops in <?php echo $marriage_decorators['city_name'];?></h3>
                      <?php if(isset($covering_jewellery_shops)){
                          foreach ($covering_jewellery_shops as $val4) {
                          ?>   
                                 <tr>
                                  <td>  
                                    <div class="toggle">
                                       <?php $covering_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val4['shop_name']));?>
                                       <a href="<?php base_url();?><?php echo $val4['cjs_id'];?>-<?php echo strtolower(str_replace(' ','-',$covering_alias));?>-covering-jewellery-shops-in-<?php echo $val4['city_alias'];?>">
                                      <div class="toggle-title ">
                                        <h3>
                                        <i class="fa fa-search"></i>
                                        <span class="title-name"><?php echo $val4['shop_name'];?></span>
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

              <section id="decorators_section">
                  <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Marriage Decorators in <?php echo $marriage_decorators['city_name'];?></h3>
                       <?php if(isset($city_marriage_decorators)){
                            foreach ($city_marriage_decorators as $val5) {
                            ?>   
                                   <tr>
                                    <td>  
                                      <div class="toggle">
                                         <?php $decorator_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val5['decorator_name']));?>
                                         <a href="<?php base_url();?><?php echo $val5['md_id'];?>-<?php echo strtolower(str_replace(' ','-',$decorator_alias));?>-marriage-decorators-in-<?php echo $val5['city_alias'];?>">
                                        <div class="toggle-title ">
                                          <h3>
                                          <i class="fa fa-search"></i>
                                          <span class="title-name"><?php echo $val5['decorator_name'];?></span>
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
              

              <section id="halls_section">
                  <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                       <h3 class="bg-info text-center card-header" style="color:#fff;">Marriage Halls in <?php echo $marriage_decorators['city_name'];?></h3>
                       <?php if(isset($marriage_halls)){
                            foreach ($marriage_halls as $val6) {
                            ?>   
                                   <tr>
                                    <td>  
                                      <div class="toggle">
                                          <?php $hall_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val6['marriage_hall']));?>
                                         <a href="<?php base_url();?><?php echo $val6['mh_id'];?>-<?php echo strtolower(str_replace(' ','-',$hall_alias));?>-marriage-halls-in-<?php echo $val6['city_alias'];?>">
                                        <div class="toggle-title ">
                                          <h3>
                                          <i class="fa fa-search"></i>
                                          <span class="title-name"><?php echo $val6['marriage_hall'];?></span>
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


              <section id="matrinmony_section">
                  <table class="myTable" class="display" style="width:100%">
                    <thead>
                        <tr>
                            <th></th>
                        </tr>
                    </thead>
                    <tbody>
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Matrimony Services in <?php echo $marriage_decorators['city_name'];?></h3>
                       <?php if(isset($matiromony_services)){
                            foreach ($matiromony_services as $val7) {
                            ?>   
                                   <tr>
                                    <td>  
                                      <div class="toggle">
                                         <?php $matrimony_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($val7['matrimonial_name']));?>
                                        <a href="<?php base_url();?><?php echo $val7['mat_id'];?>-<?php echo strtolower(str_replace(' ','-',$matrimony_alias));?>-matiromony-services-in-<?php echo $val7['city_alias'];?>">
                                        <div class="toggle-title ">
                                          <h3>
                                          <i class="fa fa-search"></i>
                                          <span class="title-name"><?php echo $val7['matrimonial_name'];?></span>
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
        </div>
  </body>

</html>
