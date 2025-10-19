<style>
  .title{
    width: 100%;
    background-image: linear-gradient(43deg, #4158D0 0%, #C850C0 46%, #FFCC70 100%);
    margin: 10px auto;
    padding: 10px 0;
    font-size: 20px;
    font-weight: 600;
    color: #fff;
    text-transform: uppercase;
    position: relative;
    z-index: 1;
  }
</style>
<section>
      <div class="container-fluid mt-3">
        <div class="text-center">
           <!-- <a href="#customer_request_section">
            <iframe width="100%" height="315" src="<?php echo base_url();?>assets/img/banners/seemore_join_banner.jpg" frameborder="0"></iframe></a> --> 
            <!-- <a href="#customer_request_section"><img src="<?php echo base_url();?>assets/img/banners/seemore_join_banner.jpg" class="responsive" onClick="customer_request();"></a> -->
             <a href="#customer_request_section" onclick="customer_request();"><img src="<?php base_url();?>assets/img/free_ad_2.jpeg" width="100%" class="img-responsive" alt="Add Your Business with Us - Seemore.in">
        
            <!--<a href="#customer_request_section" onclick="customer_request();"><img src="<?php echo base_url();?>assets/img/click.jpg" height="100" width="auto" alt="Add Your Business with Us - Seemore.in">-->
            <h3 class="title">Add Your <?php echo $sub_category;?> <?php if($city_name){ echo ' in '.$city_name; } ?></h3></a>
        </div> 
        <div class="container-fluid" id="customer_request_section" style="display: none;">
            <div class="row justify-content-md-center">
              <div class="col-md-6">
                <div class="contact-h-cont">
                  <!-- <h3 class="cl-white">Add Your Details For <span style="color:#0b385d;"><?php echo $sub_category;?> <?php if($city_name){ echo ' in '.$city_name; } ?> </span></h3><br> -->
                  <form>
                    <div class="form-group cl-white">
                      <label for="name">Name</label>
                      <input type="text" class="form-control" id="cust_name_<?php echo $cat_id;?>" name="cust_name_<?php echo $cat_id;?>" aria-describedby="nameHelp" placeholder="Enter name"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="exampleInputEmail1">Email address</label>
                      <input type="email" class="form-control" id="cust_email_<?php echo $cat_id;?>" name="cust_email_<?php echo $cat_id;?>" aria-describedby="emailHelp" placeholder="Enter email"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="subject">Mobile No</label>
                      <input type="number" class="form-control" id="cust_mob_no_<?php echo $cat_id;?>" name="cust_mob_no_<?php echo $cat_id;?>" aria-describedby="subjectHelp" placeholder="Enter Mobile No"> 
                    </div>  
                    <div class="form-group cl-white">
                      <label for="message">Address</label>
                      <textarea class="form-control" id="cust_address_<?php echo $cat_id;?>" name="cust_address_<?php echo $cat_id;?>" rows="3" placeholder="Enter Address"></textarea>
                    </div>  
                    <div class="form-group cl-white">
                      <label for="message">Message</label>
                      <textarea class="form-control" id="enquiry_desc_<?php echo $cat_id;?>" name="enquiry_desc_<?php echo $cat_id;?>" rows="3" placeholder="Enquiry Description"></textarea>
                    </div>  
                    <div class="row">
                      <div class="form-group cl-white col-md-12">
                        <button class="btn btn-general btn-white" role="button" onclick="customer_request_add();" style="width:100%;"><i fa fa-right-arrow></i>SUBMIT</button>
                      </div>
                      <!-- <div class="form-group cl-white col-md-2 pull-right">
                        <button class="btn btn-general btn-white" role="button" onclick="closeDetails();"><i fa fa-right-arrow></i>CLOSE</button>
                      </div> -->
                    </div>
                    <input type="hidden" id="cust_category_id" name="cust_category_id" value="<?php echo $cat_id;?>">
                    <input type="hidden" id="cust_city_name" name="cust_city_name" value="<?php echo $city_name;?>">
                    <input type="hidden" id="cust_city_alias" name="cust_city_alias" value="<?php echo $city_alias;?>">
                    <input type="hidden" id="last_ad" value="">
                  </form>
                </div>
              </div>
              <div class="col-md-8">
              </div>
            </div>
          </div>  
          
          
          <div id="ad_section" style="display:none;">
            <h3 class="text-center mt-5">Choose Your Favourite Design</h3>
            <div class="row mt-3">
              <div class="team-p2-cont text-center mt-3 col-md-6 ad_banner_view_1" onclick="chooseAd(1);">
                <h3 class="bussiness_name"><?php echo $category_title;?></h3>
                <h4 class="cat_city"><?php echo $city_name;?></h4>
                <p>
                  <span  class="bussiness_address text-muted bold"></span><br>
                  <span  class="bussiness_contact_no text-muted bold"></span><br>
                  <span  class="bussiness_email text-muted bold"></span><br>
                  <span  class="bussiness_desc text-muted bold"></span><br><br>
                  <button class="btn btn-info"><strong>Choose This Template</strong></button>
                </p> 
              </div>
              <div class="team-p2-cont text-center mt-3 col-md-6 ad_banner_view_3" onclick="chooseAd(3);">
                <h3 class="bussiness_name"><?php echo $category_title;?></h3>
                <h4 class="cat_city"><?php echo $city_name;?></h4>
                <p>
                  <span  class="bussiness_address text-muted bold"></span><br>
                  <span  class="bussiness_contact_no text-muted bold"></span><br>
                  <span  class="bussiness_email text-muted bold"></span><br>
                  <span  class="bussiness_desc text-muted bold"></span><br><br>
                  <button class="btn btn-info"><strong>Choose This Template</strong></button>
                </p> 
              </div>
              <div class="team-p2-cont text-center mt-3 col-md-6 ad_banner_view_2" onclick="chooseAd(2);">
                <h3 class="bussiness_name"><?php echo $category_title;?></h3>
                <h4 class="cat_city"><?php echo $city_name;?></h4>
                <p>
                  <span  class="bussiness_address text-muted bold"></span><br>
                  <span  class="bussiness_contact_no text-muted bold"></span><br>
                  <span  class="bussiness_email text-muted bold"></span><br>
                  <span  class="bussiness_desc text-muted bold"></span><br><br>
                  <button class="btn btn-info"><strong>Choose This Template</strong></button>
                </p> 
              </div>
              <div class="team-p2-cont text-center mt-3 col-md-6 ad_banner_view_4" onclick="chooseAd(4);">
                <h3 class="bussiness_name"><?php echo $category_title;?></h3>
                <h4 class="cat_city"><?php echo $city_name;?></h4>
                <p>
                  <span  class="bussiness_address text-muted bold"></span><br>
                  <span  class="bussiness_contact_no text-muted bold"></span><br>
                  <span  class="bussiness_email text-muted bold"></span><br>
                  <span  class="bussiness_desc text-muted bold"></span><br><br>
                  <button class="btn btn-info"><strong>Choose This Template</strong></button>
                </p> 
              </div>
            </div>
          </div>
      
      </div>
    </section>