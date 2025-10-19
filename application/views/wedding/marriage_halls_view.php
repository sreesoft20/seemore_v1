
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Best Marriage Halls for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, Best Marriage Halls for Wedding & Special Occasions. common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore -  Best Marriage Halls for Wedding & Special Occasions. Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Best Marriage Halls for Wedding & Special Occasions. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <?php $hall_alias = preg_replace('/[^\p{L}\p{N}\s]/u', '', trim($marriage_halls['marriage_hall']));?>
    <link rel="canonical" href="https://www.seemore.in/<?php echo $marriage_halls['mh_id'];?>-<?php echo strtolower(str_replace(' ','-',$hall_alias));?>-marriage-halls-in-<?php echo $marriage_halls['city_alias'];?>" />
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
    <div id="home-p" class="home-p marriage_halls_banner text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $marriage_halls['marriage_hall'];?></h1>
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
                    <h3><?php echo $marriage_halls['marriage_hall'];?></h3>
                    <ul class="list-inline">
                      <li><?php echo $marriage_halls['city_name'];?></li>
                      <?php 
                          $noted_marriage_halls = ltrim($this->session->userdata('marriage_halls'), ','); 
                        ?>
                    </ul>
                  </div>
                  <div class="col-md-4">
                   <?php
                      if(strpos($noted_marriage_halls, $marriage_halls['mh_id']) !== false)
                      {
                        ?>
                        <button class="btn btn-md btn-dark mb-2 float-right"><i class="fa fa-check"></i> Noted</button>
                        <?php
                      }
                      else
                      {
                        ?>
                        <button class="custom-btn btn-11 float-right" id="marriage_halls_notes_<?php echo $marriage_halls['mh_id'];?>" onclick="storeNotes('marriage_halls','<?php echo $marriage_halls['mh_id'];?>');"><b>Save </b>Contact as <b>Notes</b></button>
                        <?php if(isset($is_owner_available))
                        { ?> 
                         <button type="button" class="btn btn-primary" data-toggle="modal" data-target="#bookingModal">Book Now</button>
                        <?php
                        }
                      }
                    ?>
                  </div>  
                </div>
                <hr>
                <div class="bg-light-gray">
                  <p style="font-size: 20px;">
                    <span><?php echo $marriage_halls['marriage_hall'];?></span><br>
                    <span><?php echo $marriage_halls['hall_address'];?></span><br>
                    <span><?php echo $marriage_halls['hall_contact_no'];?></span><br>
                      <span><?php echo $marriage_halls['city_name'];?></span>
                  </p> 
                </div> 
              </div>
            </div>
             <div class="row">
                <div class="career-p1-desc">
                  <h4>Other Marriage halls in <?php echo $marriage_halls['city_name'];?></h4>
                  <div class="heading-border-light"></div>
                  <p>We have the list of Marriage halls each and every city wise.And also we have the information about the Marriage halls and the Address, Phone No and etc. Thease are all the marriage_halls in <?php echo $marriage_halls['city_name'];?></p>
                  </div>
             </div>
          </div>
           <div class="col-md-4 mt-2">
              <div class="row" id="booking_section">
                <div class="ui container">
                  <div class="ui grid">
                    <div class="ui sixteen column">
                      <div id="calendar"></div>
                    </div>
                  </div>
                </div>
              </div>
          </div>
          <?php if(isset($is_owner_available))
              { ?> 
          <div class="container">
              <h3>Hall Details</h3>
              <div class="row col-md-12">

                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Hall Capacity</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Hall Seating Nos</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">200</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Hall Floating Nos</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">300</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>

                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Rooms</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">No of Rooms</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">2</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">No of Ac Rooms</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">2</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Airconditioning</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Hall Ac</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Dining Ac</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr class="border">
                         <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Common Area Ac</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Generator Backup</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">No</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Dining Capacity</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Dining  Seating Nos</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">80</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Dining Hall Level</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Ground</td>
                        </tr>
                         <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Lift Access To Dining Hall</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">No</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Food & Service</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Outdoor Catering Allowed</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Non-veg Cooking Allowed</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                         <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Buffet Crockery Available</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Cooking Fuel Provided</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">No</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
                  <div class="col-md-6">
                    <table id="cart" class="table table-hover table-condensed">
                      <thead>
                        <tr>
                          <th style="width: 75%;">Parking</th>
                          <th></th>
                        </tr>
                      </thead>
                      <tbody>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Car Parking</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                        <tr class="border">
                          <td data-th="Product">
                            <div class="row">
                              <div class="col-sm-10 prod-desc">
                                <h6 class="nomargin">Bike Parking</h6>
                              </div>
                            </div>
                          </td>
                          <td data-th="Price">Yes</td>
                        </tr>
                      </tbody>
                    </table>
                  </div>
              </div>
            </div>
          <?php } ?>
          <div class="row">
          <div>
            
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
                 <?php if(count($marriage_decorators) > 0){ ?>
                <input id="tab4" type="radio" name="tabs">
                <label for="tab4">Marriage Decorators</label>
                <?php } ?>
                 <?php if(count($city_marriage_halls) > 0){ ?>
                 <input id="tab5" type="radio" name="tabs" checked>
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
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Catering Services in <?php echo $marriage_halls['city_name'];?></h3>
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
                         <h3 class="bg-info text-center card-header" style="color:#fff;">Beauty Parlors in <?php echo $marriage_halls['city_name'];?></h3>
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
                       <h3 class="bg-info text-center card-header" style="color:#fff;">Covering Jwellery Shops in <?php echo $marriage_halls['city_name'];?></h3>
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
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Marriage Decorators in <?php echo $marriage_halls['city_name'];?></h3>
                       <?php if(isset($marriage_decorators)){
                            foreach ($marriage_decorators as $val5) {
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
                      <h3 class="bg-info text-center card-header" style="color:#fff;">Marriage Halls in <?php echo $marriage_halls['city_name'];?></h3>
                       <?php if(isset($city_marriage_halls)){
                            foreach ($city_marriage_halls as $val6) {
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
                       <h3 class="bg-info text-center card-header" style="color:#fff;">Matrimony Services in <?php echo $marriage_halls['city_name'];?></h3>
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
        
    <!-- Modal -->
    <div class="modal fade" id="bookingModal" tabindex="-1" role="dialog" aria-labelledby="bookingModalLabel" aria-hidden="true">
      <div class="modal-dialog" role="document">
        <div class="modal-content">
          <div class="modal-header">
            <h5 class="modal-title" id="exampleModalLabel">Add Booking Details</h5>
            <button type="button" class="close" data-dismiss="modal" aria-label="Close">
              <span aria-hidden="true">&times;</span>
            </button>
          </div>
          <div class="modal-body">
            <div class="form-group">
                <label for="date"><strong>Date</strong></label>
                <div class="form-group">
                  <input type="date"  class="form-control" name="book_date" id="book_date" placeholder="Book Date">
                </div>
            </div>
            <div class="form-group">
                <label for="name"><strong>Name</strong></label>
                <div class="form-group">
                  <input type="text" class="form-control" name="person_name" id="person_name" placeholder="Name" required>
                </div>
            </div>
            <div class="form-group">
                <label for="mobile"><strong>Mobile No</strong></label>
                <div class="form-group">
                  <input type="number" max=10 class="form-control" name="person_mobile_no" id="person_mobile_no" placeholder="Mobile No">
                </div>
            </div>
          </div>
          <div class="modal-footer">
            <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
            <button type="button" class="btn btn-primary" onclick="add_booking();">Book</button>
          </div>
        </div>
      </div>
    </div>
    <input type="hidden" name="category_id" id="category_id" value="<?php echo $category_id;?>">
    <input type="hidden" name="category_type_val" id="category_type_val" value="<?php echo $category_type;?>">

  </body>

</html>

<script type="text/javascript">
    function add_booking()
    {
      var id = $('#category_id').val();
      var type = $('#category_type_val').val();
      
      var book_date = $('#book_date').val();
      console.log(book_date);
      var person_name = $('#person_name').val();
      var person_mobile_no = $('#person_mobile_no').val();
      var filter = /^\d*(?:\.\d{1,2})?$/;

    

      if(book_date != '' && person_name != '' && person_mobile_no != '')
      {
        if (filter.test(person_mobile_no)) {
          if(person_mobile_no.length==10){
              $.ajax({
              type: "POST",
              url: '<?php echo base_url();?>home/add_booking', 
              data: {id:id,type:type,book_date:book_date,person_name:person_name,person_mobile_no:person_mobile_no},
              success : function(result){
                if(result == 1)
                {
                   $('#bookingModal').modal('hide');
                    location.reload();
                }
                else
                {
                  alert('Already This Date was Booked, Try to Find Other Date if Available');
                }
               
              }
            });
          }
          else
          {
            alert('Please Enter Valid 10 Digit Mobile No');
          }
        }
        else
        {
          alert('Please Enter Valid Numeric Mobile No');
        }
      }
      else
      {
        alert('Please Enter Valid Details');
      }
     
      
    }

</script>
