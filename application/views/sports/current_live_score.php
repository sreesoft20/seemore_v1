<?php 
   $match_id = TODAY_MATCH_ID;
   $live_score_cond = "iss.match_id IN (".$match_id.")";
   $live_score_data = $this->library->get_ipl_live_score($live_score_cond);
  ?>

  <nav class="nav-horizontal-scroll about-content-box mobile_view fixed-bottom">
      <ul>
          <li data-page="one" class="" style="background: white;box-shadow: inset 0px 0px 0px 0px rgb(40 44 47);">
            <span>
              <a href="#" class="bloc-icon">
                  <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_1_img;?>" class="img-fluid" alt="">
                  <p><?php echo $live_score_data->team_1_score.'/'.$live_score_data->team_1_wickets;?></p>
              </a>
            </span>
          </li>
        <li data-page="one" class="nav-active bg-chathams" style="background: white;box-shadow: inset 0px 0px 3px 3px rgb(40 44 47);">
          <span>
            <a href="#" class="bloc-icon">
                  <p><?php echo $live_score_data->ball_by_ball;?></p>
                  <?php $live_score = $live_score_data->summary;?>
                  <?php if($live_score == 6){
                    ?>
                      <img src="<?php echo base_url();?>assets/img/ipl/six.jpg" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50"> 
                    <?php
                  }
                  else if($live_score == 4)
                  {
                    ?>
                    <img src="<?php echo base_url();?>assets/img/ipl/four.png" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
                    <?php
                  }
                  else if($live_score == 'wd')
                  {
                    ?>
                    <img src="<?php echo base_url();?>assets/img/ipl/wide.jpg" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
                    <?php
                  }
                  else if($live_score == 'nb')
                  {
                    ?>
                    <img src="<?php echo base_url();?>assets/img/ipl/noball.jpg" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
                    <?php
                  }
                  else if($live_score == 'w')
                  {
                    ?>
                    <img src="<?php echo base_url();?>assets/img/ipl/out.jpg" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
                    <?php
                  }
                  else
                  {
                    echo $live_score;
                  }
                  ?>                   
            </a>
          </span>
        </li>
        <li data-page="one" class="nav-active bg-chathams" style="background: white;box-shadow: inset 0px 0px 0px 0px rgb(40 44 47);">
          <span>
            <a href="#" class="bloc-icon">
                <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_2_img;?>" class="img-fluid" alt="">
                <p><?php echo $live_score_data->team_2_score.'/'.$live_score_data->team_2_wickets;?></p>
            </a>
          </span>
        </li>
      </ul>
    </nav>
