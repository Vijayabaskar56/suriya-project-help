
<?php foreach( $settings[ 'class_boxes' ] as $box ): ?>
    <div class="col-xl-3">
        <div class="class-style2">
            <?php if( !empty( $box[ 'class_title' ] ) ):  ?>
                <h3 class="class-title h5">
                    <a class="text-inherit" href="<?php echo esc_url( $box[ 'class_link' ] ); ?>">
                        <?php echo esc_html( $box[ 'class_title' ] ); ?>
                    </a>
                </h3>
            <?php endif; ?>

            <?php if( !empty( $box[ 'class_image' ][ 'url' ] ) ): ?>
                <div class="class-img">
                    <div class="img">
                        <a href="<?php echo esc_html( $box[ 'class_link' ] ); ?>">
                            <?php echo construz_img_tag( array(
                                    'url'	=> esc_url( $box[ 'class_image' ][ 'url' ] ),
                                    'alt'   => 'class',
                                ) );
                            ?>
                        </a>
                    </div>
                    <span class="class-number">02</span>
                </div>
            <?php endif; ?>

            <?php if( !empty( $box[ 'class_label' ] ) ):  ?>
                <p class="class-info"><?php echo esc_html( $box[ 'class_label' ] ); ?>
                    <span class="info">
                        <?php echo esc_html( $box[ 'class_info' ] ); ?>
                    </span>
                </p>
            <?php endif; ?>

            <?php if( !empty( $box[ 'lbael_two' ] ) ):  ?>
                <p class="class-info"><?php echo esc_html( $box[ 'lbael_two' ] ); ?>
                <span class="info">
                    <?php echo esc_html( $box[ 'class_info_two' ] ); ?>
                </span>
                </p>
            <?php endif; ?>

            <?php if( !empty( $box[ 'class_price' ] ) ): ?>
                <p class="class-price">
                    <?php echo esc_html( $box[ 'class_price' ] ); ?>
                    <span class="duration">
                        <?php echo esc_html( $box[ 'class_duration' ] );?>
                    </span>
                </p>
            <?php endif; ?>

        </div>
    </div>
<?php endforeach; ?>