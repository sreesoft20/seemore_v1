<!DOCTYPE html>
<html lang="en">
  <head>
     <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="Title" content="<?php echo $category_title;?> - List Of Banks in <?php echo $category_city_name;?> - Seemore" />
    <meta name="description" content="<?php echo $category_title;?> -  List Of Banks in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, Clinic Address.">
    <meta name="keywords" content="<?php echo $category_title;?> <?php echo $category_city_name;?>, Contact number, Phone number, Address, Map, <?php echo $category_title;?> <?php echo $category_city_name;?>,List Of Banks near me" />
    <meta name="author" content="">
    <title><?php echo $category_title;?> - List Of Banks in Tamil Nadu -  List Of Banks in <?php echo $category_city_name;?> - Seemore</title>
    <script type="application/ld+json">
        
    {
      "@context": "https://schema.org",
      "@type": "BankOrCreditUnion",
      "name": "<?php echo $category_title;?>",
      "url": "<?php echo $view_page_url;?>",
      "logo": "<?php echo base_url();?>assets/img/banks/<?php echo $bank_img;?>",
      "address": {
        "@type": "PostalAddress",
        "streetAddress": "<?php echo $branch_address;?>",
        "addressLocality": "<?php echo $category_city_name;?>",
        "addressRegion": "Tamil Nadu",
        "addressCountry": "IN"
      },
      "branchCode": "<?php echo $branch_code;?>",
      "identifier": {
        "@type": "PropertyValue",
        "propertyID": "IFSC",
        "value": "<?php echo $ifsc_code;?>"
      }
    }
    </script>
    <meta property="og:title" content="<?php echo $category_title;?> - List Of Banks Tamil Nadu -  List Of Banks in <?php echo $category_city_name;?> - Seemore" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="<?php echo $category_title;?> List Of Banks in <?php echo $category_city_name;?>.  View  Contact Number, Ratings & Reviews, Clinic Address." />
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
      
    .head_title a{
      color: white;
    }

    .nav-horizontal-scroll ul li {
      min-width: 50% !important;
    }

    .service-padding
    {
      background-color: #e9ecef;
    }
    </style>
  </head>
 <?php $this->load->view('header');?>
 <?php
    $this->load->library('library');
    $result = $this->library->calculate_count($category_id,$category_table_name,$cat_ref_id,$category_view_id,$view_page_url);
  ?>
  <body id="page-top">
    <div id="home-p" class="home-p bg-chathams text-center">
      <div class="container">
        <h1 class="wow fadeInUp" data-wow-delay="0.1s"><?php echo $category_title;?> in <?php echo $category_city_name;?> - Seemore</h1>
      </div>
    </div> 
    <section id="comp-offer" class="team-p2">
      <div class="container">
        <?php $this->load->view('home/breadcrumb');?>

        <h3><?php echo $category_title;?></h3>
            
        <div class="row">
            <div class="col-md-4 col-sm-12" style="display:block;">
                <div class="team-p2-cont text-center">
                   <h3 class="bg-info text-center card-header" style="color:#fff;"><?php echo $ifsc_code;?></h3>
                    <!-- <div class="service-item-icon">  -->
                      <img src="<?php echo base_url();?>assets/img/banks/<?php echo $bank_img;?>" height="125" width="125" class="responsive" alt="HEALTHCARE">
                    <!-- </div> -->
                        <div class="mt-2 text-muted"><strong><?php echo $branch;?></strong></div>
                        <div class="mt-2 text-muted"><strong><?php echo $location;?></strong></div>
                        <p class="p3">
                          <div class="p3 text-muted"><strong><?php echo $bank;?></strong></div><br>
                        </p>

                    <h4 class="bg-info text-center card-header" style="color:#fff;"><strong>BRANCH CODE: <?php echo $branch_code;?></strong></h4> 
                    </div>
                   
              </div>
             <div class="col-md-8 col-sm-12 text-center">
                <div class="team-p2-cont text-center">
                  <h3 class="bg-secondary text-center card-header" style="color:#fff;">CONTACT ADDRESS</h3>
                        <div class="form-group">
                          <?php
                          $branch_address_data = explode(',',$branch_address);

                          for($x = 0;$x < count($branch_address_data);$x++)
                          {
                            ?>
                            <div class="mt-4 text-muted"><strong><?php echo $branch_address_data[$x];?></strong></div>
                            <?php
                          }
                          ?>
                          <div class="mt-4 text-muted"><strong><?php echo $city;?></strong></div>
                          
                          <?php if($branch_contact != '+910221800223344' && $branch_contact != '+919999999999' && $branch_contact != '+91' && $branch_contact != '+910000' && $branch_contact != '+919999999999' && $branch_contact != 'NA'){ ?>
                           <div class="mt-4 text-muted">
                               <strong>Contact No : <br><br></strong>
                          <a href="tel:<?php echo $branch_contact;?>"><h3><?php echo $branch_contact;?></h3> </a>
                          </div>
                          <?php } ?>
                        </div>
                          
                        
                    </div>
                    <h6 class="bg-success p-2 text-center" style="color:#fff;margin-top:10px;" data-toggle="modal" data-target="#property-contact-modal"><strong> <img src="<?php echo base_url();?>assets/img/whatsapp.png" height="50" width="50" class="responsive" alt="Seemore WhatsApp"> Share to Your WhatsApp</strong></h6> 
                   <?php if($branch_contact != '+910221800223344' && $branch_contact != '+919999999999' && $branch_contact != '+91' && $branch_contact != '+910000' && $branch_contact != '+919999999999' && $branch_contact != 'NA'){ ?>
                    <a href="tel:<?php echo $branch_contact;?>">
                        <h6 class="bg-info p-2 text-center" style="color:#fff;margin-top:5px;"><strong><img src="<?php echo base_url();?>assets/img/call.webp" height="50" width="50" class="responsive" alt="<?php echo $category_title;?>">    Call Us</strong></h6> 
                    </a>
                    <?php } ?>
              </div>
              <div class="container form-group mt-4 text-muted justify">
                  <h3>ABOUT <?php echo $category_title;?></h3>

                  <div class="story-desc">
                    <p class="descriptions" align="justify" style="font-size: 20px;">
                      <?php echo $about;?>
                    </p>
                  </div>

                  <h4 class="bg-info text-center card-header" style="color:#fff;"><strong>Other <?php echo $bank_name;?> in <?php echo $city_name;?></strong></h4> 

                  <table class="myTable" class="display" style="width:100%">
                  <tbody>
                     <?php 
                      if(count($other_branch_info) > 0){
                     ?>
                     <?php
                        $i = 0;
                          foreach ($other_branch_info as $val3) {
                          ?>   
                              <tr>
                                <td>  
                                    <div class="toggle">
                                         <div class="toggle-title ">
                                        <h3>
                                          <a href="<?php base_url();?><?php echo  $val3['bb_id'].'-'.$val3['branch_alias'];?>-<?php echo $val3['bank_alias'];?>-branch-in-<?php echo $val3['city_alias'];?>">
                                            <span class="title-name"><?php echo $val3['branch_name'];?></span>
                                          </a>
                                        </h3>
                                      </div>
                                    </div> 
                                </td>
                              </tr>
                              <?php
                              $i++;
                          }
                        }
                        ?>
                    </tbody>
                </table>
              </div>
          </div>
        </div>
      </div>
    </section>
    <div class="modal fade" id="property-contact-modal" tabindex="-1" role="dialog" aria-labelledby="myModal1Label" aria-hidden="true" style="display: none;">
          <div class="modal-dialog modal-md">
              <div class="modal-content">
                  <div class="modal-header" align="center">
                  </div>
                  <div id="div-forms">
                     <form id="news-form">
                          <h3 class="text-center">Bank Information</h3>
                          <div class="modal-body">
                            <div class="row">
                               <label class="form_label">Bank</label>
                                <input type="text" name="bank" id="bank" class="form-control" readonly value="<?php echo $bank;?>">
                            </div>
                            <div class="row">
                                <label class="form_label">Branch</label>
                                <input type="text" name="branch" id="branch" class="form-control" readonly value="<?php echo $branch;?>">
                            </div>
                            <div class="row">
                                <label class="form_label">Branch Code</label>
                                <input type="text" name="branch_code" id="branch_code" class="form-control" readonly value="<?php echo $branch_code;?>">
                            </div>
                            <div class="row">
                                <label class="form_label">IFSC Code</label>
                                <input type="text" name="ifsc" id="ifsc" class="form-control" readonly value="<?php echo $ifsc_code;?>">
                            </div>
                            <div class="row">
                                <label class="form_label">Address</label>
                                <input type="text" name="bank_address" id="bank_address" class="form-control" readonly value="<?php echo $branch_address;?>">
                            </div>
                            <div class="row">
                                <label class="form_label">Enter WhatsApp Mobile No</label>
                                <input type="number"  oninput="javascript: if (this.value.length > this.maxLength) this.value = this.value.slice(0, this.maxLength);" name="mobil_no" id="mobile_no" class="form-control" maxlength=10 style="background-color:#ededaf;height:50px;font-size: 22px;font-weight: bold;" placeholder="Please Enter Your WhatsApp Mobile No">
                            </div>
                          </div>
                          <div class="modal-footer text-center">
                              <div>
                                <button type="button" class="btn btn-success" onclick="shareNotes();">Send Message</button>
                               <button type="button" class="btn btn-secondary" data-dismiss="modal">Close</button>
                              </div>
                          </div>
                          <input type="hidden" id="cat_id" value="<?php echo $category_id;?>">
                          <input type="hidden" id="cat_ref_id" value="<?php echo $profile_id;?>">
                          <input type="hidden" id="view_url" value="<?php echo $view_page_url;?>">
                      </form>
                  </div>
              </div>
          </div>
      </div>
  </body>
</html>
