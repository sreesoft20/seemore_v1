<!DOCTYPE html>
<html lang="en">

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
  $logo = $website[0]['logo'];
  $whatsapp_contact = $website[0]['whatsapp_contact'];
  
  ?>

<head>
  <meta charset="utf-8">
  <meta content="width=device-width, initial-scale=1.0" name="viewport">
  <title><?php echo $home_title;?> - Grow Your Business</title>
  <meta name="description" content="Seemore - Grow Your Business - Local Search - See More Information from seemore.in, Healthcare, Wedding, Construction, Finance. Contact information with Details" />
  <meta name="keywords" content="Seemore, common search, local search, construction,building material suppliers,electricians,painters,plumbers, building material suppliers ,tamilnadu photography ,tamilnadu hospiatl address,tamilnadu matrimonial services, marriage hall contact details,medicals near me" />
    
  <!-- Favicons -->
  <link href="<?php echo base_url();?>assets/img/favicon.ico" rel="icon">
  <link href="<?php echo base_url();?>one_page_assets/img/apple-touch-icon.png" rel="apple-touch-icon">

  <!-- Fonts -->
  <link href="https://fonts.googleapis.com" rel="preconnect">
  <link href="https://fonts.gstatic.com" rel="preconnect" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Roboto:ital,wght@0,100;0,300;0,400;0,500;0,700;0,900;1,100;1,300;1,400;1,500;1,700;1,900&family=Poppins:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&family=Raleway:ital,wght@0,100;0,200;0,300;0,400;0,500;0,600;0,700;0,800;0,900;1,100;1,200;1,300;1,400;1,500;1,600;1,700;1,800;1,900&display=swap" rel="stylesheet">

  <!-- Vendor CSS Files -->
  <link href="<?php echo base_url();?>one_page_assets/vendor/bootstrap/css/bootstrap.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>one_page_assets/vendor/bootstrap-icons/bootstrap-icons.css" rel="stylesheet">
  <link href="<?php echo base_url();?>one_page_assets/vendor/aos/aos.css" rel="stylesheet">
  <link href="<?php echo base_url();?>one_page_assets/vendor/glightbox/css/glightbox.min.css" rel="stylesheet">
  <link href="<?php echo base_url();?>one_page_assets/vendor/swiper/swiper-bundle.min.css" rel="stylesheet">

  <!-- Main CSS File -->
  <link href="<?php echo base_url();?>one_page_assets/css/main.css" rel="stylesheet">

<?php
$font_color = '#'.$website_color_pallet[0]['font_color'];
$bg_color = '#'.$website_color_pallet[0]['bg_color'];
$header_color = '#'.$website_color_pallet[0]['header_color'];
$additional_color = '#'.$website_color_pallet[0]['additional_color'];
?>
<style type="text/css">
  .header
  {
    color: <?php echo $font_color;?>;
    background-color: <?php echo $header_color;?>;;
  }
  .navmenu a, h2
  {
    color: <?php echo $font_color;?>;
  }
  .navmenu .active
  {
    background-color: <?php echo $header_color;?>;
    color: var(--contrast-color);
  }
   #services,#team
  {
    color: <?php echo $additional_color;?>;
    background-color:<?php echo $bg_color;?> !important;
  }
  #call-to-action
  {
    background-color:green !important;
  }
  .footer .copyright {
    background-color: <?php echo $header_color;?>;
    color: var(--contrast-color);
  }
  .contact_view i {
    color: var(--contrast-color);:#ffff;
    background: var(--accent-color);
    font-size: 20px;
    width: 44px;
    height: 68px;
    display: flex;
    justify-content: center;
    align-items: center;
    border-radius: 4px;
    transition: all 0.3s ease-in-out;
    margin-right: 15px;
}

.list-unstyled
{
  font-size: medium !important;
}
</style>
</head>

<body class="index-page">


  <header id="header" class="header d-flex align-items-center sticky-top">
    <div class="container-fluid container-xl position-relative d-flex align-items-center">

      <a class="logo d-flex align-items-center me-auto">
        <img src="<?php echo CDN_URL;?>uploads/category/<?php echo $cat_id;?>/<?php echo $profile_id;?>/<?php echo $logo;?>" alt="<?php echo $home_title;?>">
      </a>

      <nav id="navmenu" class="navmenu">
        <ul>
          <li><a href="#home" class="active">Home<br></a></li>
          <li><a href="#about">About</a></li>
          <li><a href="#services">Services</a></li>
          <li><a href="#portfolio">Portfolio</a></li>
          <li><a href="#team">Team</a></li>
          <li><a href="#contact">Contact</a></li>
        </ul>
        <i class="mobile-nav-toggle d-xl-none bi bi-list"></i>
      </nav>

    </div>
  </header>

  <main class="main">

    <section id="home" class="hero section">
     <img src="<?php echo base_url();?>assets/img/banners/<?php echo $cat_image;?>" alt="Seemore" data-aos="fade-in" class="responsive">
      <div class="container">
        <div class="row justify-content-center" data-aos="zoom-out">
          <div class="col-xl-7 col-lg-9 text-center">
            <h1><?php echo $home_title;?></h1>
            <p>Elevate Your Business to Success</p>
          </div>
        </div>
        <div class="row gy-4 mt-5">
          <div class="col-md-6 col-lg-4 text-center justify" data-aos="zoom-out" data-aos-delay="100">
            <div class="icon-box">
              <h3 class="title"><a href="">Our Work</a></h3>
              <p class="description"><?php echo $our_work;?></p>
            </div>
          </div><!--End Icon Box -->

          <div class="col-md-6 col-lg-4 text-center justify" data-aos="zoom-out" data-aos-delay="300">
            <div class="icon-box">
              <h3 class="title"><a href="">Our Vision</a></h3>
              <p class="description"><?php echo $our_vision;?></p>
            </div>
          </div><!--End Icon Box -->

          <div class="col-md-6 col-lg-4 text-center justify" data-aos="zoom-out" data-aos-delay="400">
            <div class="icon-box">
              <h3 class="title"><a href="">Our Mission</a></h3>
              <p class="description"><?php echo $our_mission;?></p>
            </div>
          </div>
        </div>
      </div>

    </section>

    <section id="about" class="about section">
      <div class="container section-title" data-aos="fade-up">
        <h2>About Us<br></h2>
      </div>
      <div class="container">
        <div class="row gy-4">
          <div class="col-lg-6 content" data-aos="fade-up" data-aos-delay="100">
            <p align="justify">
              <?php echo $about_1;?>
            </p>
          </div>
          <div class="col-lg-6" data-aos="fade-up" data-aos-delay="200">
            <p align="justify"><?php echo $about_2;?></p>
          </div>
        </div>
        <input type="hidden" id="whatsapp_contact" value="<?php echo $whatsapp_contact;?>">
        <input type="hidden" id="title_value" value="<?php echo $home_title;?>">
      </div>
    </section>
   
    <section id="services" class="services section light-background">

      <div class="container section-title" data-aos="fade-up">
        <h2>Services</h2>
      </div>
      <div class="container">
        <div class="row gy-4">
          <?php if(isset($website_services)){
            foreach($website_services as $ser)
            {
              ?>
               <div class="col-lg-4 col-md-6" data-aos="fade-up" data-aos-delay="100">
                <div class="service-item item-cyan position-relative">
                  <div class="icon">
                    <svg width="100" height="100" viewBox="0 0 600 600" xmlns="http://www.w3.org/2000/svg">
                      <path stroke="none" stroke-width="0" fill="#f5f5f5" d="M300,503.46388370962813C374.79870501325706,506.71871716319447,464.8034551963731,527.1746412648533,510.4981551193396,467.86667711651364C555.9287308511215,408.9015244558933,512.6030010748507,327.5744911775523,490.211057578863,256.5855673507754C471.097692560561,195.9906835881958,447.69079081568157,138.11976852964426,395.19560036434837,102.3242989838813C329.3053358748298,57.3949838291264,248.02791733380457,8.279543830951368,175.87071277845988,42.242879143198664C103.41431057327972,76.34704239035025,93.79494320519305,170.9812938413882,81.28167332365135,250.07896920659033C70.17666984294237,320.27484674793965,64.84698225790005,396.69656628748305,111.28512138212992,450.4950937839243C156.20124167950087,502.5303643271138,231.32542653798444,500.4755392045468,300,503.46388370962813"></path>
                    </svg>
                    <i class="bi bi-calendar4-week"></i>
                  </div>
                  <a class="stretched-link">
                    <h3><?php echo $ser['service_title'];?></h3>
                  </a>
                  <p><?php echo $ser['service_content'];?></p>
                </div>
              </div>
              <?php
            }
          }
          ?>
        </div>
      </div>
    </section>

    <section id="call-to-action" class="call-to-action section accent-background">
     <div class="container">
        <div class="row justify-content-center" data-aos="zoom-in" data-aos-delay="100">
          <div class="col-xl-10">
            <div class="text-center">
              <h3>Chat With WhatsApp</h3>
              <p>Stay connected with us instantly via WhatsApp. Whether you have questions, need support, or want to inquire about our services, we’re just a message away. Click the chat button and start a conversation now! </p>
              <a target="_blank" class="cta-btn" href="https://wa.me/91<?php echo $whatsapp_contact;?>?text=Hi <?php echo $home_title;?>">Call To Action</a>
            </div>
          </div>
        </div>
      </div>
    </section>

    <section id="portfolio" class="portfolio section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Portfolio</h2>
      </div>
      <div class="container">
        <div class="isotope-layout" data-default-filter="*" data-layout="masonry" data-sort="original-order">

          <div class="row gy-4 isotope-container" data-aos="fade-up" data-aos-delay="200">
            <?php if(isset($website_gallery)){
              foreach($website_gallery as $gal)
              {
                ?>
                <div class="col-lg-4 col-md-6 col-sm-6 col-xs-6 portfolio-item isotope-item filter-app  text-center">
                  <a href="<?php echo CDN_URL;?>uploads/category/<?php echo $cat_id;?>/<?php echo $profile_id;?>/<?php echo $gal['profile_image'];?>" data-gallery="portfolio-gallery-app" class="glightbox preview-link"><img src="<?php echo CDN_URL;?>uploads/category/<?php echo $cat_id;?>/<?php echo $profile_id;?>/<?php echo $gal['profile_image'];?>" class="img-fluid" alt="" height="300" width="300"></a>
                </div>
                <?php
              }
            }
            ?>
          </div>
        </div>
      </div>
    </section>

    <section id="team" class="team section light-background">
      <div class="container section-title" data-aos="fade-up">
        <h2>Team</h2>
        <p>OUR <?php echo $home_title;?> TEAMS</p>
      </div>
      <div class="container">
        <div class="row gy-4 text-center">
          <?php if(isset($website_teams)){
              $men_users = ['user_1','user_2','user_3','user_5','user_7'];
              $women_users = ['user_4','user_6','user_4','user_6'];
              $k = 0;
              foreach($website_teams as $team)
              {
                ?>
                <div class="col-lg-3 col-md-6 col-sm-6 col-xs-6 align-items-stretch" data-aos="fade-up" data-aos-delay="100">
                  <div class="team-member">
                    <div class="member-img">
                      <?php
                      if($team['team_gender'] == 'Male')
                      {
                        $user_img  = $men_users[$k];
                      }
                      else
                      {
                        $user_img  = $women_users[$k];
                      }

                      ?>
                      <img src="<?php echo base_url();?>assets/img/<?php echo $user_img;?>.png" class="img-fluid" alt="">
                     </div>
                    <div class="member-info">
                      <h4><?php echo $team['team_title'];?></h4>
                      <span><?php echo $team['team_content'];?></span>
                    </div>
                  </div>
                </div>
                <?php
                $k++;
              }
            }
            ?>
        </div>
      </div>
    </section>
    
    <section id="contact" class="contact section">
      <div class="container section-title" data-aos="fade-up">
        <h2>Contact</h2>
      </div>
      <div class="container" data-aos="fade-up" data-aos-delay="100">
         <div class="row">
          <div class="row col-lg-12 col-md-12 col-sm-12">
            <div class="col-lg-4 col-md-4 col-sm-12 contact_view mt-2 d-flex">
              <i class="bi bi-geo-alt flex-shrink-0"></i>
              <div>
                <h3>Address</h3>
                <p><?php echo $address;?></p>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 contact_view  mt-2 d-flex">
              <i class="bi bi-telephone flex-shrink-0"></i>
              <div>
                <h3>Call Us</h3>
                <p><?php echo $contact_no;?></p>
              </div>
            </div>

            <div class="col-lg-4 col-md-4 col-sm-12 contact_view  mt-2 d-flex">
              <i class="bi bi-envelope flex-shrink-0"></i>
              <div>
                <h3>Email Us</h3>
                <p><?php echo $email;?></p>
              </div>
            </div>

          </div>
        </div>
        <div class="mb-4" data-aos="fade-up" data-aos-delay="200">
            <iframe  width="100%" height="600" src="//maps.google.com/maps?q=<?php echo $lat;?>,<?php echo $lang;?>&z=15&output=embed" frameborder="0" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
        </div>


          <!-- <div class="col-lg-12">
            <form action="forms/contact.php" method="post" class="php-email-form" data-aos="fade-up" data-aos-delay="200">
              <div class="row gy-4">

                <div class="col-md-6">
                  <input type="text" name="name" class="form-control" placeholder="Your Name" required="">
                </div>

                <div class="col-md-6 ">
                  <input type="email" class="form-control" name="email" placeholder="Your Email" required="">
                </div>

                <div class="col-md-12">
                  <input type="text" class="form-control" name="subject" placeholder="Subject" required="">
                </div>

                <div class="col-md-12">
                  <textarea class="form-control" name="message" rows="6" placeholder="Message" required=""></textarea>
                </div>

                <div class="col-md-12 text-center">
                  <div class="loading">Loading</div>
                  <div class="error-message"></div>
                  <div class="sent-message">Your message has been sent. Thank you!</div>

                  <button type="submit">Send Message</button>
                </div>
              </div>
            </form>
          </div> -->


      </div>

    </section><!-- /Contact Section -->

  </main>

  <footer id="footer" class="footer light-background">

    <div class="container footer-top">
      <div class="row">
          <div class="col-md-4 col-sm-12 ">
            <div><img src="<?php echo base_url();?>assets/img/seemore_logo.jpeg" alt="Seemore, Common Search Portal" class="img-fluid"></div>
            <ul class="list-unstyled comp-desc-f">
               <li><p align="justify">SeeMore is one of the best informative website. We provides Latest News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.</p></li> 
            </ul><br> 
          </div>
       
          <div class="col-md-2 col-sm-12 ">
            <div class="heading-footer"><h4>Healthcare</h4></div>
            <ul class="list-unstyled link-list">
              <li><a href="<?php echo base_url();?>hospitals">Hospitals in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>medicals">Medicals in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>lab_centers">Lab Centers in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
            </ul>
          </div>

          <div class="col-md-3 col-sm-12 ">
            <div class="heading-footer"><h4>Wedding</h4></div>
            <ul class="list-unstyled link-list">
              <li><a href="<?php echo base_url();?>beauty-parlour">Beauty Parlors in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>cabs">Cabs in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>catering-services">Catering Services in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>covering-jewellery-shops">Covering Shops in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>marriage-decorators">Marriage Decorators in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>marriage-halls">Marriage Halls in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>photography">Photographers in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
            </ul>
          </div>

          <div class="col-md-3 col-sm-12 ">
            <div class="heading-footer"><h4>Construction</h4></div>
            <ul class="list-unstyled link-list">
              <li><a href="<?php echo base_url();?>electricians">Electricians in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>building_material_suppliers">Material Suppliers in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>painters">Painters in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
              <li><a href="<?php echo base_url();?>plumbers">Plumbers in Tamilnadu</a><i class="fa fa-angle-right"></i></li> 
            </ul>
          </div>

        </div>
    </div>

    <div class="container copyright text-center mt-4">
      <p>Copyrights &copy; 2025 All Rights Reserved by SeeMore.</p>
    </div>

  </footer>

  <a href="#" id="scroll-top" class="scroll-top d-flex align-items-center justify-content-center"><i class="bi bi-arrow-up-short"></i></a>

  <div id="preloader"></div>

  <script src="<?php echo base_url();?>one_page_assets/vendor/bootstrap/js/bootstrap.bundle.min.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/php-email-form/validate.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/aos/aos.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/purecounter/purecounter_vanilla.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/glightbox/js/glightbox.min.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/swiper/swiper-bundle.min.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/imagesloaded/imagesloaded.pkgd.min.js"></script>
  <script src="<?php echo base_url();?>one_page_assets/vendor/isotope-layout/isotope.pkgd.min.js"></script>

  <!-- Main JS File -->
  <script src="<?php echo base_url();?>one_page_assets/js/main.js"></script>

<script type="text/javascript">
  function whatsAppMessage()
  {
    var mobile_no = document.getElementById('whatsapp_contact').value;
    var title_value = $('#title_value').val();
    if(mobile_no != '')
    {
      if(mobile_no.length == 10)
      {

        var url = "https://wa.me/91 "+mobile_no+"?text="+"Hi "+title_value;

        window.open(url,'_blank').focus();  
      }
    }
  }
</script>
</body>

</html>