<?php
/**
 * Template part for displaying posts
 *
 * @package Car Auto Parts
 * @subpackage car_auto_parts
 */

?>
<?php
  $car_auto_parts_content = apply_filters( 'the_content', get_the_content() );
  $audio = false;

  // Only get audio from the content if a playlist isn't present.
  if ( false === strpos( $car_auto_parts_content, 'wp-playlist-script' ) ) {
    $audio = get_media_embedded_in_content( $car_auto_parts_content, array( 'audio' ) );
  }
?>
<?php $car_auto_parts_column_layout = get_theme_mod( 'car_auto_parts_sidebar_post_layout');
if($car_auto_parts_column_layout == 'four-column' || $car_auto_parts_column_layout == 'three-column' ){ ?>
  <div id="category-post">
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <div class="page-box">
        <?php
          if ( ! is_single() ) {
            // If not a single post, highlight the audio file.
            if ( ! empty( $audio ) ) {
              foreach ( $audio as $audio_html ) {
                echo '<div class="entry-audio">';
                  echo $audio_html;
                echo '</div><!-- .entry-audio -->';
              }
            };
          };
        ?>
        <div class="box-content mt-2 text-center">
            <h4><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php the_title_attribute(); ?>"><?php the_title();?></a></h4>
          <div class="box-info">
            <?php $car_auto_parts_blog_archive_ordering = get_theme_mod('blog_meta_order', array('date', 'author', 'comment', 'category'));
            foreach ($car_auto_parts_blog_archive_ordering as $car_auto_parts_blog_data_order) : 
              if ('date' === $car_auto_parts_blog_data_order) : ?>
                <i class="far fa-calendar-alt mb-1"></i><span class="entry-date"><?php echo get_the_date('j F, Y'); ?></span>
              <?php elseif ('author' === $car_auto_parts_blog_data_order) : ?>
                <i class="fas fa-user mb-1"></i><span class="entry-author"><?php the_author(); ?></span>
              <?php elseif ('comment' === $car_auto_parts_blog_data_order) : ?>
                <i class="fas fa-comments mb-1"></i><span class="entry-comments"><?php comments_number(__('0 Comments', 'car-auto-parts'), __('0 Comments', 'car-auto-parts'), __('% Comments', 'car-auto-parts')); ?></span>
              <?php elseif ('category' === $car_auto_parts_blog_data_order) :?>
                <i class="fas fa-list mb-1"></i><span class="entry-category"><?php car_auto_parts_display_post_category_count(); ?></span>
              <?php endif;
            endforeach; ?>
          </div>
          <p><?php echo wp_trim_words(get_the_content(), get_theme_mod('car_auto_parts_excerpt_count',35) );?></p>
          <?php if(get_theme_mod('car_auto_parts_remove_read_button',true) != ''){ ?>
            <div class="readmore-btn">
              <a href="<?php echo esc_url( get_permalink() );?>" class="blogbutton-small" title="<?php esc_attr_e( 'Read More', 'car-auto-parts' ); ?>"><?php echo esc_html(get_theme_mod('car_auto_parts_read_more_text',__('Read More','car-auto-parts')));?></a>
            </div>
          <?php }?>
        </div>
        <div class="clearfix"></div>
      </div>
    </article>
  </div>
<?php } else{ ?>
  <div id="category-post">
    <article id="post-<?php the_ID(); ?>" <?php post_class(); ?>>
      <div class="page-box row">
        <div class="col-lg-6 col-md-12 align-self-center">
          <?php
            if ( ! is_single() ) {
              // If not a single post, highlight the audio file.
              if ( ! empty( $audio ) ) {
                foreach ( $audio as $audio_html ) {
                  echo '<div class="entry-audio">';
                    echo $audio_html;
                  echo '</div><!-- .entry-audio -->';
                }
              };
            };
          ?>
        </div>
        <div class="box-content col-lg-6 col-md-12">
          <h4><a href="<?php echo esc_url( get_permalink() ); ?>" title="<?php the_title_attribute(); ?>"><?php the_title();?></a></h4>
          <div class="box-info">
            <?php $car_auto_parts_blog_archive_ordering = get_theme_mod('blog_meta_order', array('date', 'author', 'comment', 'category'));
            foreach ($car_auto_parts_blog_archive_ordering as $car_auto_parts_blog_data_order) : 
              if ('date' === $car_auto_parts_blog_data_order) : ?>
                <i class="far fa-calendar-alt mb-1"></i><span class="entry-date"><?php echo get_the_date('j F, Y'); ?></span>
              <?php elseif ('author' === $car_auto_parts_blog_data_order) : ?>
                <i class="fas fa-user mb-1"></i><span class="entry-author"><?php the_author(); ?></span>
              <?php elseif ('comment' === $car_auto_parts_blog_data_order) : ?>
                <i class="fas fa-comments mb-1"></i><span class="entry-comments"><?php comments_number(__('0 Comments', 'car-auto-parts'), __('0 Comments', 'car-auto-parts'), __('% Comments', 'car-auto-parts')); ?></span>
              <?php elseif ('category' === $car_auto_parts_blog_data_order) :?>
                <i class="fas fa-list mb-1"></i><span class="entry-category"><?php car_auto_parts_display_post_category_count(); ?></span>
              <?php endif;
            endforeach; ?>
          </div>
          <p><?php echo wp_trim_words(get_the_content(), get_theme_mod('car_auto_parts_excerpt_count',35) );?></p>
          <?php if(get_theme_mod('car_auto_parts_remove_read_button',true) != ''){ ?>
            <div class="readmore-btn">
              <a href="<?php echo esc_url( get_permalink() );?>" class="blogbutton-small" title="<?php esc_attr_e( 'Read More', 'car-auto-parts' ); ?>"><?php echo esc_html(get_theme_mod('car_auto_parts_read_more_text',__('Read More','car-auto-parts')));?></a>
            </div>
          <?php }?>
        </div>
        <div class="clearfix"></div>
      </div>
    </article>
  </div>
<?php } ?>