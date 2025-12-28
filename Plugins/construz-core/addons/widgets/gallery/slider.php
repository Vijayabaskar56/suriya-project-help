<div class="gallery-style1 <?php echo esc_attr( $singlelogo[ 'custom_class' ] ); ?>">
    <?php if( $singlelogo['gallery_image']['url'] ): ?>
        <div class="gallery-img">
            <?php echo construz_img_tag( array(
                'url'	=> esc_url( $singlelogo['gallery_image']['url'] ),
                'alt'   => 'gallery',
            ) );
            ?>
            <a href="<?php echo esc_url( $singlelogo['gallery_image']['url'] ); ?>" class="gallery-btn popup-image">
                <i class="far fa-plus"></i>
            </a>
        </div>
    <?php endif; ?>
</div>