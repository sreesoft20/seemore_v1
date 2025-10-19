<!--<div class="content <?php if($is_paid == 1){ echo 'bg-starship'; } ?>">-->
<!--  <div class="row">-->
<!--    <div class="col-md-3 text-center">-->
<!--      <div <?php if($profile_image == ''){ ?> class="service-item-icon" <?php } ?>> -->
<!--        <?php if($profile_image == ''){ ?>-->
<!--          <i class="fa <?php echo $category_list_logo;?> fa-3x"></i>-->
<!--        <?php }else{?>-->
<!--          <div class="service-item-icon"> -->
<!--            <img src="<?php echo $profile_image;?>" height="50" width="50" class="responsive" alt="<?php echo $category_result_title;?>">-->
<!--          </div>-->
<!--        <?php } ?>-->
<!--      </div>-->
<!--    </div>-->
<!--    <div class="p-3 col-md-6">-->
<!--      <h4><?php echo $category_result_title;?></h4>-->
<!--      <h6><?php echo $category_result_city;?></h6>-->
     
<!--    </div>-->
<!--    <div class="p-3 col-md-3 text-center">-->
<!--      <br>-->
<!--      <a href="<?php echo $category_view_url;?>">-->
<!--         <button class="custom-btn btn-11 float-center" id="contact" style="background: #0aa1b9;"><b> Contact Details</b></button>-->
<!--       </a>-->
<!--    </div>-->
<!--  </div> -->
<!--</div> -->



<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 content <?php if($is_paid == 1){ echo 'bg-starship'; } ?>">
    <div class="col-12 p-2 row">
      <!--<div class="col-4 text-center">-->
      <!--  <div <?php if($profile_image == ''){ ?> class="" <?php } ?>> -->
      <!--    <?php if($profile_image == ''){ ?>-->
      <!--     <img src="https://www.seemore.in/assets/img/seemore_images/hospitals.png"  class="responsive" alt="WEDDING">-->
      <!--    <?php }else{?>-->
      <!--      <div class="service-item-icon"> -->
      <!--        <img src="<?php echo $profile_image;?>" height="50" width="50" class="responsive" alt="WEDDING">-->
      <!--      </div>-->
      <!--    <?php } ?>-->
      <!--  </div>-->
      <!--</div>-->
      <div class="col-12 text-center">
        <h5><?php echo $category_result_title;?></h5>
        <h6><?php echo $category_result_city;?></h6>
        <a href="<?php echo $category_view_url;?>">
           <button class="btn btn-info float-center" id="contact" style="background: #0aa1b9;"><b> Contact Details</b></button>
         </a>
      </div>
    </div>
</div> 
