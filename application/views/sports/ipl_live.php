
<!DOCTYPE html>
<html lang="en">

  <head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="Title" content="Seemore - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta name="description" content="Seemore - Today Gold & Silver Price in Tamil Nadu. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information.">
    <meta name="keywords" content="Seemore, common search, local search, healthcare, hospitals, medicals, lab centers, wedding, beauty parlours, cabs , catering services,covering jwellery shops, marriage decorators, marriage halls,matiromony services,photography,construction,building material suppliers,electricians,painters,plumbers,political information, search services, local businesses, city yellow pages, indian search engine, online yellow pages" />
    <meta name="author" content="">
    <title>Seemore - Live Cricket Score IPL T20 - 2023 <?php echo date('d-m-Y');?> - Common Search Latest News, Healthcare, Wedding, Construction, Politics Information</title>
    <meta property="og:title" content="Seemore - Live Cricket Score IPL T20 - 2023 <?php echo date('d-m-Y');?> - Common Search News, Healthcare, Wedding, Construction, Politics Information" />
    <meta property="og:type" content="Website" />
    <meta property="og:url" content="https://www.seemore.in/" />
    <meta property="og:image" content="<?php echo base_url();?>assets/img/favicon.ico" />
    <meta property="og:description" content="Seemore - Live Cricket Score IPL T20 - 2023. Common Search News, Healthcare, Wedding, Construction, Politics Information. You can search latest news,wedding related information,construction oriented information,healthcare information." />
    <meta property="al:ios:url" content="seemore://" />
    <link rel="shortcut icon" href="<?php echo base_url();?>assets/img/favicon.ico" >
    <link rel=icon type="image/ico" href="<?php echo base_url();?>assets/img/favicon.ico" />
    <link rel="canonical" href="https://www.seemore.in/<?php echo strtolower($type);?>-rate-in-tamilnadu" />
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


    <div id="home-p" class="home-p finance_banner text-center">
      <div class="container">
        <h1>IPL Live Score Update</h1>
      </div>
    </div> 

    <section id="" class="team-p2">
      <div class="container">
          
          <?php if(isset($ipl_matches))
          {
              $today_count = 0;
            foreach ($ipl_matches as $key => $value) {
                
                $isToday = date('Ymd') == date('Ymd', strtotime($value['start_date_time']));
              
                if($isToday == 1)
                {
                    $today_count++;
                ?>
                
                <?php
                }
            }
          }
          
          if($today_count == 1)
          {
              $live_time = 19;
          }
          else if($today_count == 2)
          {
             $live_time = 15; 
          }
         
            ?>
          
          <?php
          if($live_time == 15 || $live_time == 19 )
          {
              if(date('Hi') < 2359){
              ?>
                 <!--<br><br>-->
                 <!--    <div class="row">-->
                 <!--        <div class="col-12">-->
                 <!--              <h2>LIVE</h2>-->
                 <!--             <iframe src="https://www.jiocinema.com/sports/rcb-vs-csk/<?php echo TODAY_MATCH_JIO_ID;?>" title="LIVE IPL T20" width="100%" height="400" frameborder="0" allowfullscreen>></iframe>-->
                 <!--        </div>-->
                 <!--    </div>-->
                     
              <?php
              }
          }
          ?>
          
         <!-- <div class="row">-->
         <!--    <div class="col-12">-->
         <!--          <h2>LIVE</h2>-->
         <!--         <iframe src="https://www.jiocinema.com/sports/cricket/rajasthan-royals-vs-lucknow-super-giants/3929732" title="LIVE IPL T20" width="100%" height="400" frameborder="0" allowfullscreen>></iframe>-->
         <!--    </div>-->
         <!--</div>-->
        
         
         
        
        <div class="row text-center">  
          <div class="col-md-8 col-sm-8 text-center">
            <div class="row text-center">
              <div class="col-md-12 col-sm-12  desc-comp-offer text-center">
                <h2>Today IPL Match</h2>
              </div>
              <br>
            </div>  
            <div class="team-p2-cont wow fadeInUp" data-wow-delay="0.2s">
              <div class="row">
                  
                   <div class="mt-3 col-md-4 col-sm-4 text-center">
                        <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_1_img;?>" class="img-fluid" alt="...">
                         <!--<p><?php echo $live_score_data->team_1;?></p>-->
                    </div>
                    <div class="mt-3 col-md-4 col-sm-4 text-center">
                        <?php if($live_score_data->team_1_score){
                            if($live_score_data->team_1_wickets)
                            {
                                 $team_1_wkts = $live_score_data->team_1_wickets;
                            }
                            else
                            {
                                 $team_1_wkts = 0;
                            }
                           ?> 
                            <h6><?php echo $live_score_data->team_1_score.'/'.$team_1_wkts;?></h6>
                        <?php } ?>
                        <?php if($live_score_data->team_2_score){ 
                          if($live_score_data->team_2_wickets)
                            {
                                 $team_2_wkts = $live_score_data->team_2_wickets;
                            }
                            else
                            {
                                 $team_2_wkts = 0;
                            }
                            ?>  
                          <h6><?php echo $live_score_data->team_2_score.'/'.$team_2_wkts;?></h6>
                        <?php } ?>
                          
                    </div>
                    <div class="mt-3 col-md-4 col-sm-4 text-center">
                        <img src="<?php echo base_url();?>assets/img/ipl/<?php echo $live_score_data->team_2_img;?>" class="img-fluid" alt="...">
                         <!--<p><?php echo $live_score_data->team_2;?></p>-->
                    </div>
               </div>
               <?php
               if (strpos($live_score_data->comment, 'win by') !== false) {
                   ?>
                    <h6 class="text-center"><?php echo $live_score_data->comment;?></h6>
                   <?php
               }
               else
               {
                   ?>
                    <h6 class="text-center">Last Ball :  <?php echo $live_score_data->ball_by_ball.'  Score  :  '.$live_score_data->summary;?></h6>
                   <?php
               }
               ?>
              
            </div>
            <br>
            <br>
          </div>
        </div>
        <div class="row text-center">
                <div class="row text-center">
                  <div class="col-md-12 col-sm-12  desc-comp-offer text-center">
                    <h2>Ball BY Ball Summary</h2>
                  </div>
                  <br>
                </div>  
                <div style="overflow-x:auto;width:100%;">
                <table class="table table-striped table_wrapper">
                    <?php if(isset($bat_summary_result))
                      {
                       //   echo '<pre>';
                        //  print_r($bat_summary_result);
                        ?>
                        <thead>
                        <th>
                            <tr>
                        <?php
                            for($a = 1; $a <= 10; $a++) 
                            {
                            ?>
                                 <td> <strong style="font-size:18px;"><?php echo $bat_summary_result[$a]['ball_by_ball'];?></strong></td>
                            <?php
                            }
                          ?>
                          </tr>
                          </th>
                          </thead>
                           <tbody>
                          <tr>
                            <?php
                                for($b = 1; $b <= 10; $b++) 
                                {
                               
                                ?>
                                     <td> <?php 
                                     $live_score_value = $bat_summary_result[$b]['summary'];
                                     
                                        if($live_score_value == 6){
                                          ?>
                                            <img src="<?php echo base_url();?>assets/img/ipl/six.jpg" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75"> 
                                          <?php
                                        }
                                        else if($live_score_value == 1)
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/1.png" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 2)
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/2.png" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 3)
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/3.jpg" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 4)
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/four.png" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 'wd')
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/wide.jpg" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 'nb')
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/noball.jpg" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == 'w' || $live_score_value == 'W')
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/out.jpg" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75">
                                          <?php
                                        }
                                        else if($live_score_value == '0')
                                        {
                                          ?>
                                          <img src="<?php echo base_url();?>assets/img/ipl/dot_ball.png" class="img-responsive" alt="IPL T20 Live Score" height="75" width="75" style="margin-top:10px;">
                                          <?php
                                        }
                                        else
                                        {
                                          echo $live_score_value;
                                        }
                                
                                     ?></td>
                                <?php
                                }
                              ?>
                              </tr>
                               </tbody>
                          <?php
                      }
                      ?>
                       
                </table>
                </div>
            </div>
            



          <div class="row">
            
                <?php if(isset($bat_score_card))
                      {
                        for($x = 0; $x < count($bat_score_card); $x++) {
                        ?>
                        <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                          <h3><?php echo str_replace(' 1ST','',$bat_score_card[$x][$x]['team']);?> Batting Scorecard</h3>
                          <br>
                          <table class="table table-striped">
                              <thead>
                                  <th>Batters</th>
                                  <th>R</th>
                                  <th>B</th>
                                  <th>4S</th>
                                  <th>6S</th>
                                  <th>S/R</th>
                              </thead>
                              <tbody>
                                <?php if(isset($bat_score_card[$x]))
                                  {
                                    foreach ($bat_score_card[$x] as $key => $value) {
                                        ?>
                                  <tr <?php if($value['status'] == 'not out'){ ?> class="bg-info"  style="color:white;" <?php } ?>>
                                     <td> <?php echo ucfirst($value['batter']);?></td>
                                     <td> <?php echo $value['R'];?></td>
                                     <td> <?php echo $value['B'];?></td>
                                     <td> <?php echo $value['4S'];?></td>
                                     <td> <?php echo $value['6S'];?></td>
                                     <td> <?php echo $value['S/R'];?></td>
            
                                  </tr>
                                    <?php
                                      }
                                  }
                                  ?>
                                  
                              </tbody>
                          </table>
                         </div>
                <?php
                  }
                }
              ?>
        </div>

        <div class="row">
            <?php if(isset($bowl_score_card))
              {
                        for($y = 0; $y < count($bowl_score_card); $y++) {
                            ?>
                             <div class="col-lg-6 col-md-6 col-sm-6 col-xs-6">
                              <h3><?php echo str_replace(' 1ST','',$bowl_score_card[$y][$y]['team']);?> Bowling Scorecard</h3>
                              <br>
                              <table class="table table-striped">
                                  <thead>
                                      <th>Batters</th>
                                      <th>O</th>
                                      <th>M</th>
                                      <th>R</th>
                                      <th>W</th>
                                      <th>NB</th>
                                      <th>WD</th>
                                      <th>E/R</th>
                                  </thead>
                                  <tbody>
                                    <?php if(isset($bowl_score_card[$y]))
                                      {
                                        foreach ($bowl_score_card[$y] as $key => $value) {
                                            ?>
                                      <tr>
                                         <td> <?php echo ucfirst($value['bowler']);?></td>
                                         <td> <?php echo $value['O'];?></td>
                                         <td> <?php echo $value['M'];?></td>
                                         <td> <?php echo $value['R'];?></td>
                                         <td> <?php echo $value['W'];?></td>
                                         <td> <?php echo $value['NB'];?></td>
                                         <td> <?php echo $value['WD'];?></td>
                                         <td> <?php echo $value['E/R'];?></td>
                
                                      </tr>
                                        <?php
                                          }
                                      }
                                      ?>
                                      
                                  </tbody>
                              </table>
                            </div>
                  
                <?php
                    }
              }
            ?>
        </div>

     
      
      </div>
    </section>

    <!--
    <div class="fixed-bottom iplScoreLive text-center">
      <div class="row">
        <div class="ml-4">
            <img src="<?php echo base_url();?>assets/img/ipl/ipl-2023.png" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
        </div>
        <div class="ml-5">
            <img src="<?php echo base_url();?>assets/img/ipl/csk.png" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
        </div>
        <h6><?php echo $live_score_data->team_1_score.'/'.$live_score_data->team_1_wickets;?></h6>
        <div class="ml-5">
            <img src="<?php echo base_url();?>assets/img/ipl/dc.png" class="img-fluid" alt="IPL T20 Live Score" height="50" width="50">
        </div>
        <h6><?php echo $live_score_data->team_2_score.'/'.$live_score_data->team_2_wickets;?></h6>
        <h4 class="ml-5 mt-4 text-center">Last Ball :  <?php echo $live_score_data->ball_by_ball.'  Score  : ';?>
          
          <?php echo $live_score = $live_score_data->summary;?>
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
          ?>
          
          </h4>
      </div>
    </div>
    -->
    
  </body>

</html>
