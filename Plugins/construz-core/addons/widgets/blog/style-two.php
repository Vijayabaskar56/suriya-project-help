<section class="blog-area-4">
    <div class="container">
        <div class="row justify-content-lg-between justify-content-center align-items-center">
            <div class="col-lg-6">
                <div class="title-area text-lg-start text-center">
                    <span class="sub-title text-theme">
                        <?php echo esc_html($settings['section_subtitle']); ?>
                        <?php \Elementor\Icons_Manager::render_icon($settings["section_title_icon"], ['aria-hidden' => 'true']); ?>
                    </span>
                    <h2 class="sec-title">
                        <?php echo esc_html($settings['section_title']); ?>
                    </h2>
                </div>
            </div>
            <div class="col-md-auto">
                <div class="sec-btn">
                    <div class="icon-box">
                        <button data-slick-prev=".blog-slider" class="slick-arrow default style2"><i class="ri-arrow-left-line"></i></button>
                        <button data-slick-next=".blog-slider" class="slick-arrow default style2"><i class="ri-arrow-right-line"></i></button>
                    </div>
                </div>
            </div>
        </div>
        
        <div <?php echo $this->get_render_attribute_string('blog_version'); ?> >
            <?php if ($the_query->have_posts()) {
                while ($the_query->have_posts()) {
                    $the_query->the_post();
            ?>
                <div <?php echo $this->get_render_attribute_string('blog_gride_classes'); ?> >
                    <div class="blog-card">
                        <div class="blog-img">
                            <?php if( has_post_thumbnail() ): ?>
                                <?php the_post_thumbnail('full');?>
                            <?php endif; ?>

                            <?php if( $settings['show_date'] == 'yes' ): ?>
                                <div class="blog-date">
                                    <a href="<?php the_permalink(); ?>">
                                        <span><?php echo get_the_date('d'); ?></span>
                                        <?php echo strtoupper(get_the_date('M')); ?>
                                    </a>

                                    <?php if( $settings['date_year'] == 'yes' ): ?>
                                        <div class="year"><?php echo get_the_date('Y'); ?></div>
                                    <?php endif; ?>
                                </div>
                            <?php endif; ?>

                        </div>
                        <div class="blog-content">
                            <div class="blog-meta">
                                <a href="<?php the_permalink(); ?>"><?php the_author(); ?></a>
                                <?php
                                    $categories = get_the_category();
                                    if (!empty($categories)) {
                                        $category = $categories[0]; // Get the first category
                                        echo '<a href="' . esc_url(get_category_link($category->term_id)) . '">' . esc_html($category->name) . '</a>';
                                    }
                                ?>
                            </div>
                            <h3 class="blog-title">
                                <a href="<?php the_permalink(); ?>">
                                    <?php the_title(); ?>
                                </a>
                            </h3>

                            <?php if( $settings['show_excerpt'] == 'yes' ): ?>
                                <?php the_excerpt(); ?>
                            <?php endif; ?>

                            <?php if( $settings['show_btn'] == 'yes' ): ?>
                                <a href="<?php the_permalink(); ?>" class="btn">
                                    <?php echo esc_html($settings['button_text']); ?>
                                    <?php \Elementor\Icons_Manager::render_icon($settings["btn_icon"], ['aria-hidden' => 'true']); ?>
                                </a>
                            <?php endif; ?>

                        </div>
                    </div>
                </div>
                <?php
                
                }
                // Restore original Post Data.
                wp_reset_postdata();
            }
            ?>
        </div>

    </div>
</section> 