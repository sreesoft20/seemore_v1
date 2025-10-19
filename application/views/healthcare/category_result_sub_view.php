<div class="col-xs-12 col-sm-12 col-md-6 col-lg-6 content <?php if($is_paid == 1){ echo 'bg-starship'; } ?>">
  <div class="row">
    <!--<div class="col-md-3 text-center">-->
    <!--  <div <?php if($profile_image == ''){ ?> class="" <?php } ?>> -->
    <!--    <?php if($profile_image == ''){ ?>-->
    <!--     <img src="https://www.seemore.in/assets/img/seemore_images/hospitals.png" height="50" width="50" class="responsive" alt="HEALTHCARE">-->
    <!--    <?php }else{?>-->
    <!--      <div class="service-item-icon"> -->
    <!--        <img src="<?php echo $profile_image;?>" height="50" width="50" class="responsive" alt="<?php echo $category_result_title;?>">-->
    <!--      </div>-->
    <!--    <?php } ?>-->
    <!--  </div>-->
       
    <!--</div>-->
    <div class="col-12 text-center">
      <h4><?php echo $category_result_title;?></h4>
      <h6><?php echo $category_result_city;?></h6>
      <p class="text-muted text-center"><strong><?php echo $category_result_sub_city_address;?></strong></p>
      <a href="<?php echo $category_view_url;?>">
         <button class="btn-info btn-sm float-center" id="contact" style="background: #0aa1b9;"><b> Contact Details</b></button>
       </a>
      <!-- <div class="ml-5 mt-2 rate" id="ratings_<?php echo $i;?>">
          <input type="radio" id="star5_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="5" />
          <label for="star5" title="text">5 stars</label>
          <input type="radio" id="star4_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="4" />
          <label for="star4" title="text">4 stars</label>
          <input type="radio" id="star3_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="3" checked/>
          <label for="star3" title="text">3 stars</label>
          <input type="radio" id="star2_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="2" />
          <label for="star2" title="text">2 stars</label>
          <input type="radio" id="star1_<?php echo $i;?>" name="rate_<?php echo $i;?>" value="1" />
          <label for="star1" title="text">1 star</label>
        </div> -->
    </div>
  </div> 
</div> 
