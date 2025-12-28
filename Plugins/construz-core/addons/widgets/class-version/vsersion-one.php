<?php while ($construz_class->have_posts()) : $construz_class->the_post(); ?>
    <?php 
    $list = construz_meta( 'class_list' );
    $price = construz_meta( 'class_price' );
    $duration = construz_meta( 'class_duration' );
    ?>
    <div class="col-md-6">
        <div class="class-style1">
            <?php if( has_post_thumbnail() ): ?>
                <div class="class-img">
                    <?php the_post_thumbnail('full'); ?>
                </div>
            <?php endif; ?>

            <div class="class-content">
                <h3 class="class-title">
                    <a class="text-inherit" href="<?php the_permalink(); ?>">
                        <?php the_title(); ?>
                    </a>
                </h3>

                <!-- meta info -->
                <?php if( !empty( $list  ) ):  ?>
                    <?php echo construz_get_meta( $list ) ?>
                <?php endif; ?>

                <?php if( !empty( $price ) ): ?>
                    <p class="class-price">
                        <?php echo esc_html( $price ); ?>
                        <span class="duration">
                            <?php echo esc_html( $duration );?>
                        </span>
                    </p>
                <?php endif; ?>
                <?php if( 'yes' == $settings['show_read_more'] ): ?> 
                    <a href="<?php the_permalink(); ?>" class="class-btn">
                        <i class="far fa-plus"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </div>  
<?php endwhile;?>