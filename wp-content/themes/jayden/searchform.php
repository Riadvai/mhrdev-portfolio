<form class="form-search" role="search" method="get" action="<?php echo esc_url(home_url('/')); ?>">
    <fieldset class="text">
        <input type="text"  placeholder="<?php esc_attr_e( 'Enter Keyword', 'jayden' )?>" name="s" class="form-control" value="<?php the_search_query(); ?>">
    </fieldset>
    <button class="" type="submit">
        <i class="icon-search-solid"></i>
    </button>
</form>