<div class="process-grid">
    <div class="process-grid-number">
        <?php echo esc_html($settings['icon_number']); ?>
    </div>
    <div class="process-grid-details">
        <?php if (!empty($title_url)) : ?>
            <h3 class="process-grid-title">
                <a href="<?php echo esc_url($title_url); ?>" <?php echo $nofollow; ?><?php echo $target; ?>>
                    <?php echo esc_html($settings['title']); ?>
                </a>
            </h3>
        <?php else : ?>
            <h3 class="process-grid-title">
                <?php echo esc_html($settings['title']); ?>
            </h3>
        <?php endif; ?>
        
        <?php if(!empty(  $settings['description'] )): ?>
            <p class="process-grid-text"><?php echo esc_html($settings['description']); ?></p>
        <?php endif; ?>

    </div>
</div>