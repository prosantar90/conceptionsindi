<!-- <form method="get" id="searchform" action="<?php bloginfo('url'); ?>">
<div>
<input class="text" type="text" value=" " name="s" id="s" />
<input type="submit" class="submit button" name="submit" value="<?php _e('Search');?>" />
</div>
</form> -->



<form method="get" id="searchform" action="<?php bloginfo('url'); ?>">
    <div class="input-group search">
        <input type="text" class="form-control" value="<?php echo get_search_query() ?>" placeholder="<?php echo esc_attr_x( 'Search blogs', 'placeholder' ) ?>" name="s" id="s">
        <div class="input-group-append">
            <button type="submit" class="btn" style="font-size: 1.8rem;" value="<?php _e('Search');?>" >
              <i class="fa fa-search"></i>
            </button>
        </div>
    </div>
</form>