<?php if( $settings['feature_image']['url'] ): ?>
    <div class="feature-img">
        <div class="vs-circle"></div>
        <?php echo construz_img_tag( array(
            'url'	=> esc_url( $settings['feature_image']['url'] ),
            'alt'   => 'icon',
        ) );
        ?>
    </div>
<?php endif; ?>
<?php if( !empty(  $settings[ 'title' ] ) ): ?>
    <h3 class="feature-title h5">
        <a href="" class="text-inherit">
            <?php echo esc_html( $settings[ 'title' ] );  ?>
        </a>
    </h3>
<?php endif; ?>
<?php if( !empty( $settings[ 'discription' ] ) ): ?>
    <p class="feature-text">
        <?php echo esc_html( $settings[ 'discription' ] );  ?>
    </p>
<?php endif; ?>
