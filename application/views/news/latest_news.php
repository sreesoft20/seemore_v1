
<section id="" >
    <div class="container-fluid">
        <div class="row career-p3-title">
          <div class="col-md-12">
           <h2 class="text-center">Latest News</h2>
          </div>
        </div>
        <br><br>
          <div class="row">
            <?php
            $i=0;
            if(isset($news_list)){
              foreach ($news_list as $val) {
                $i++;
                if($i < 19){
              ?>   
            <div class="col-md-6 col-sm-6 desc-comp-offer">
              <div class="desc-comp-offer">
              <?php $split_date = date('M');?>
                <h6 style="font-size: 1.3rem;line-height: 1.5;"><?php 
                    $news_data_title = explode($split_date, $val['news_title']);
                    echo $news_data_title[0];
                    ?>
                </h6>
                <!--<p class="desc"><?php echo $val['news_desc'];?></p>-->
                <p class="ml-2">
                  <!--<a href="<?php echo base_url();?>news-list"><button class="btn btn-general btn-green">See More</button></a>-->
                </p>
              </div>
            </div>
          <?php } }
            } ?>
           
          </div>
          <br><br>
          <div class="row text-center" align="center">
              <div class="col-md-3">
              </div>
               <div class="col-md-6">
                <a href="<?php echo base_url();?>news-list"><button class="btn btn-general btn-green" role="button" align="center">See More News List</button></a>
              </div>
          </div>
           
    </div>
  </section>