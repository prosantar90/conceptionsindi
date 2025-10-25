<?php 
/* Template Name: Package Template */
get_header(); 
if ( have_posts() ) {
	while ( have_posts() ) {
		the_post(); ?>
<header class="container">
  <div class="row">
    <div class="col-lg-6 px-5">
      <div class="paragraph padding-x">
      <?php the_content(); ?>
      </div>
    </div>
    <?php
      $images = explode( ',',get_post_meta( $post->ID, 'packages_slider', true));
      if ( ! empty( $images ) ) {
      $i=0;
    ?>
    <div class="col-lg-6 px-5 m-top-50 ">
      <!-- ========== Slider starts ========== -->
      <div class="slider_head padding-x margin-bottom-7" id="top">
        <div id="carouselheader2" class="carousel slide" data-ride="carousel">
          <ol class="carousel-indicators">
            <li
              data-target="#carouselheader2"
              data-slide-to="0"
              class="active"
            ></li>
            <li data-target="#carouselheader2" data-slide-to="1"></li>
            <li data-target="#carouselheader2" data-slide-to="2"></li>
          </ol>
          <div class="carousel-inner fullheight">
          <?php foreach( $images as $id ) { ?>
            <div class="carousel-item <?php if($i == 0){echo 'active';}?>">
              <img
                src="<?php echo wp_get_attachment_image_src( $id, 'custom-thumb' )[0];?>"
                class="d-block w-100"
                alt="..."
              />
            </div>
          <?php $i++; } ?>
          </div>
        </div>
        <!-- ========== slider ends ========== -->
      </div>
    </div>
    <?php 
      }
    ?>
  </div>
</header>

<!-- Dynamic Coding Starts Here -->
<?php
$the_query = new WP_Query( array(
  'post_type' => 'package'
) );
while($the_query->have_posts()): $the_query->the_post(); 
// Table 1 Data
$table_1_package_name = get_post_meta( $post->ID, 'col_1_package_name', true);
$table_1_package_price = get_post_meta( $post->ID, 'col_1_package_price', true);
$table_1_package_list_items = get_post_meta( $post->ID, 'col_1_specification', true);
$table_1_package_terms_condition = get_post_meta( $post->ID, 'col_1_package_terms', true);
$table_1_package_terms_link = get_post_meta( $post->ID, 'col_1_package_terms_link', true);

// Tablec 2 Data
$table_2_package_name = get_post_meta( $post->ID, 'col_2_package_name', true);
$table_2_package_price = get_post_meta( $post->ID, 'col_2_package_price', true);
$table_2_package_list_items = get_post_meta( $post->ID, 'col_2_specification', true);
$table_2_package_terms_condition = get_post_meta( $post->ID, 'col_2_package_terms', true);
$table_2_package_terms_link = get_post_meta( $post->ID, 'col_2_package_terms_link', true);

//Table 3 Data
$table_3_package_name = get_post_meta( $post->ID, 'col_3_package_name', true);
$table_3_package_price = get_post_meta( $post->ID, 'col_3_package_price', true);
$table_3_package_list_items = get_post_meta( $post->ID, 'col_3_specification', true);
$table_3_package_terms_condition = get_post_meta( $post->ID, 'col_3_package_terms', true);
$table_3_package_terms_link = get_post_meta( $post->ID, 'col_3_package_terms_link', true);
?>
<section class="pricing container mb-5 bg-sm-gray-light py-5">
  <div class="row my-5 ">
    <div class="col-12 text-center">
      <h1 class="display-4 py-5 padding-x">
        <?php the_title(); ?> Home Interior design packages
      </h1>
    </div>
  </div>
  <div class="row justify-content-center">
  <?php
    if($table_1_package_name){ ?>
    <div class="col-12 col-md-4 col-lg-4 px-5 mr-5 m-md-0 p-md-0 padding-x-5">
      <div class="card_wrapper text-left border my-4 shadow-sm bg-gray">
        <div class="_header bg-orng-light d-flex justify-content-center flex-column align-items-center px-0">
          <h2 class="m-0 text-white">&nbsp;</h2>
        </div>
        <div class=" table-box1 price_header bg-orng d-flex justify-content-center flex-column align-items-center px-3 py-4">
          <h2 class="m-0 display-4 text-white"><?php echo $table_1_package_name ?></h2>
        </div>
        <div class=" table-box1 price d-flex justify-content-center flex-column align-items-center px-3 py-5 ">
          <h1 class="display-5"><?php echo $table_1_package_price ?></h1>
        </div>
        <?php
        foreach($table_1_package_list_items as $table_1_package_list_item){
          $table_1_list_item_title = $table_1_package_list_item['title'];
          $table_1_list_item_description = $table_1_package_list_item['col_1_value']; ?>
        <div class="container-fluid">
          <div class=" row border-top border-bottom">
            <div class="col-4 py-5 m-0 border-right bg-gray-dark">
              <h4>
                <?php echo $table_1_list_item_title; ?>
              </h4>
            </div>
            <div class="col-8 d-flex justify-content-start align-items-center m-0">
              <h4>
                <?php echo $table_1_list_item_description; ?>
              </h4>
            </div>
          </div>
        </div>
        <?php } ?>
        <div class=" table-box1 buy_button d-flex justify-content-start flex-column align-items-center px-3 py-3 bg-white">
          <a href="<?php echo $table_1_package_terms_link; ?>" class="table-terms">
          <?php echo $table_1_package_terms_condition ?>
          </a>
        </div>
      </div>
    </div>
    <?php } ?>

    <?php
    if($table_2_package_name){ ?>
    <div class="col-12 col-md-4 col-lg-4 px-5 mr-5 m-md-0 p-md-0 padding-x-5">
      <div class="card_wrapper text-left border my-4 shadow-sm bg-gray">
        <div class="_header bg-orng-light d-flex justify-content-center flex-column align-items-center px-0">
          <h2 class="m-0 text-white">&nbsp;</h2>
        </div>
        <div class=" table-box1 price_header bg-orng d-flex justify-content-center flex-column align-items-center px-3 py-4">
          <h2 class="m-0 display-4 text-white"><?php echo $table_2_package_name ?></h2>
        </div>
        <div class=" table-box1 price d-flex justify-content-center flex-column align-items-center px-3 py-5 ">
          <h1 class="display-5"><?php echo $table_2_package_price ?></h1>
        </div>
        <?php
        foreach($table_2_package_list_items as $table_2_package_list_item){
          $table_2_list_item_title = $table_2_package_list_item['title'];
          $table_2_list_item_description = $table_2_package_list_item['col_2_value']; ?>
        <div class="container-fluid">
          <div class=" row border-top border-bottom">
            <div class="col-4 py-5 m-0 border-right bg-gray-dark">
              <h4>
              <?php echo $table_2_list_item_title; ?>
              </h4>
            </div>
            <div class="col-8 d-flex justify-content-start align-items-center m-0">
              <h4>
                <?php echo $table_2_list_item_description; ?>
              </h4>
            </div>
          </div>
        </div>
        <?php } ?>
        <div class=" table-box1 buy_button d-flex justify-content-start flex-column align-items-center px-3 py-3 bg-white">
          <a href="<?php echo $table_2_package_terms_link; ?>" class="table-terms">
          <?php echo $table_2_package_terms_condition ?>
          </a>
        </div>
      </div>
    </div>
    <?php } ?>

    <?php
    if($table_3_package_name){ ?>
    <div class="col-12 col-md-4 col-lg-4 px-5 mr-5 m-md-0 p-md-0 padding-x-5">
      <div class="card_wrapper text-left border my-4 shadow-sm bg-gray">
        <div class="_header bg-orng-light d-flex justify-content-center flex-column align-items-center px-0">
          <h2 class="m-0 text-white">&nbsp;</h2>
        </div>
        <div class=" table-box1 price_header bg-orng d-flex justify-content-center flex-column align-items-center px-3 py-4">
          <h2 class="m-0 display-4 text-white"><?php echo $table_3_package_name ?></h2>
        </div>
        <div class=" table-box1 price d-flex justify-content-center flex-column align-items-center px-3 py-5 ">
          <h1 class="display-5"><?php echo $table_2_package_price ?></h1>
        </div>
        <?php
        foreach($table_3_package_list_items as $table_3_package_list_item){
          $table_3_list_item_title = $table_3_package_list_item['title'];
          $table_3_list_item_description = $table_3_package_list_item['col_3_value']; ?>
        <div class="container-fluid">
          <div class=" row border-top border-bottom">
            <div class="col-4 py-5 m-0 border-right bg-gray-dark">
              <h4>
              <?php echo $table_3_list_item_title; ?>
              </h4>
            </div>
            <div class="col-8 d-flex justify-content-start align-items-center m-0">
              <h4>
                <?php echo $table_3_list_item_description; ?>
              </h4>
            </div>
          </div>
        </div>
        <?php } ?>           
        <div class=" table-box1 buy_button d-flex justify-content-start flex-column align-items-center px-3 py-3 bg-white">
          <a href="<?php echo $table_3_package_terms_link; ?>" class="table-terms">
          <?php echo $table_3_package_terms_condition ?>
          </a>
        </div>
      </div>
    </div>
    <?php } ?>
  </div>
</section>
<?php 
endwhile; 
wp_reset_postdata();
wp_reset_query(); 
?>

<section class="pricing container mb-5 py-5 padding-x">
  <div style=" text-align: center; padding-top: 5px;">
    <div
      class="center circle-circle"
    >
    <span>&nbsp;</span>
      <p style=" margin-bottom: 10px; font-size: 25px;"><?php echo get_post_meta( $post->ID, 'packages_faq_header', true); ?></p>
    </div>
    <br />
  </div>
  <div class="row">
    <div class="large-12 medium-12 small-12  columns padding-x" style="text-align: justify; padding-top:30px">
      <div id="faq">
        <?php
          $list_item = get_post_meta( $post->ID, 'packages_faq_id', true);
          if ( !empty( $list_item ) ) {
          $i=0;
          foreach( $list_item as $name ) {
        ?>
        <label class="question"><?php echo $name['title']; ?></label>
        <span><?php echo $name['packages_faq_desc']; ?></span>
        <?php
            }
          }
        ?>
      </div>
    </div>
  </div>
</section>

<?php 
  }   
} 
get_footer(); 
?>