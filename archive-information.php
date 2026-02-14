<?php
/*
Template Name:NEWS
*/
?>
<?php get_header(); ?>

	<main class="l-main2">

		<section class="l-section">
			<div class="l-wrapper3">
				<div class="p-news">
			        <?php
			            $paged = (int) get_query_var('paged');
			            $args = array(
			            'posts_per_page' => 5,
			            'paged' => $paged,
			            'orderby' => 'post_date',
			            'order' => 'DESC',
			            'post_type' => 'post',
			            'post_status' => 'publish',
			            );
			            $the_query = new WP_Query($args);
			            if ( $the_query->have_posts() ) :
			            while ( $the_query->have_posts() ) : $the_query->the_post();
			        ?>
				        <a class="p-news__article" href="<?php the_permalink(); ?>">
							<span class="p-news__date">
								<img src="<?php echo get_template_directory_uri();?>/assets/img/common/s-icon.svg" alt="" decoding="async">
								<?php echo esc_html( get_the_date( '20y - m - d') ); ?>
							</span>
							<p class="p-news__title">
								<?php echo esc_html( the_title() ); ?>
							</p>
							<div class="p-news__content">
								<?php echo esc_html( the_content() ); ?>
							</div>
				        </a>

			        <?php endwhile; endif; ?>

				    <div class="p-pagenation">
				        <?php
				            if ($the_query->max_num_pages > 1) {
				              echo paginate_links(array(
				                  'type' => 'list',
				                  'base' => get_pagenum_link(1) . '%_%',
				                  'format' => 'page/%#%/',
				                  'current' => max(1, $paged),
				                  'prev_text'    => '<img src="' . get_template_directory_uri() . '/assets/img/news/arrow-left.svg">',
				                  'next_text'    => '<img src="' . get_template_directory_uri() . '/assets/img/news/arrow-right.svg">',
				                  'mid_size'    => '2',
				                  'total' => $the_query->max_num_pages
				              ));
				            }
				        ?>
				    </div>
			    </div>
		    </div>

		</section>

	</main>