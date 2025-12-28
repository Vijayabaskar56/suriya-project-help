<?php if( $settings['media_image']['url'] ): ?>
    <div class="feature-icon">
        <?php echo construz_img_tag( array(
            'url'	=> esc_url( $settings['media_image']['url'] ),
            'alt'   => 'icon',
        ) );
        ?>
    </div>
<?php endif; ?>
<?php if( !empty(  $settings[ 'title' ] ) ): ?>
    <h3 class="feature-title h5">
        <?php echo esc_html( $settings[ 'title' ] );  ?>
    </h3>
<?php endif; ?>
<?php if( !empty( $settings[ 'discription' ] ) ): ?>
    <p class="feature-text">
        <?php echo esc_html( $settings[ 'discription' ] );  ?>
    </p>
<?php endif; ?>