<style type="text/css">
  .breadcrumb_font{
    font-size: 14px;
    font-family: Arial;
    margin-right: 10px; 
    margin-left: 10px; 
  }
</style>
<div class="breadcrumb m-0 mb-4">
    <small itemscope="" itemtype="http://schema.org/BreadcrumbList">
      <div class="float-left" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem">
        <a href="<?php echo base_url();?>" itemprop="item">
          <span itemprop="name" class="breadcrumb_font">Home</span>
        </a>
        <meta itemprop="position" content="1">
      </div>
      <?php 
        if(isset($main_category))
        {
          ?>
          <div class="float-left" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"> » 
              <?php if(isset($sub_category))
               {
                    ?>
                    <a href="<?php echo $main_category_url;?>" itemprop="item">
                      <span itemprop="name" class="breadcrumb_font"><?php echo $main_category;?></span>
                    </a>
                  <?php
                  }
                  else
                  {
                    ?>
                    <span itemprop="name" class="breadcrumb_font"><?php echo $main_category;?></span>
                    <?php
                  }
              ?>
            <meta itemprop="position" content="2">
          </div>
          <?php
        }
        if(isset($sub_category))
        {
          ?>
          <div class="float-left" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"> » 
             <?php if(isset($category_cities))
                  {
                    ?>
                    <a href="<?php echo $sub_category_url;?>" itemprop="item">
                      <span itemprop="name" class="breadcrumb_font"><?php echo $sub_category;?></span>
                    </a>
                    <?php
                  }
                  else
                  {
                    ?>
                    <span itemprop="name" class="breadcrumb_font"><?php echo $sub_category;?></span>
                    <?php
                  }
              ?>
            <meta itemprop="position" content="3">
          </div>
          <?php
        }
        if(isset($category_cities))
        {
          ?>
          <div class="float-left" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"> » 
            <?php if(isset($view_page))
                  {
                    ?>
                     <a href="<?php echo $category_cities_url;?>" itemprop="item">
                      <span itemprop="name" class="breadcrumb_font"><?php echo $category_cities;?></span>
                    </a>
                    <?php
                  }
                  else
                  {
                    ?>
                    <span itemprop="name" class="breadcrumb_font"><?php echo $category_cities;?></span>
                    <?php
                  }
            ?>           
            <meta itemprop="position" content="4">
          </div>
          <?php
        }
        if(isset($view_page))
        {
          ?>
          <div class="float-left" itemprop="itemListElement" itemscope="" itemtype="http://schema.org/ListItem"> » 
              <span itemprop="name" class="breadcrumb_font"><?php echo $view_page;?></span>
              <meta itemprop="position" content="5">
          </div>
          <?php
        }
      ?>
    </small>            
</div>