<div class="about-grid-wrap <?php echo $settings['enable_filter'] === 'yes' ? 'filter-enabled' : ''; ?>">
    <div class="icon">
        <img src="<?php echo esc_url($settings['image']['url']) ?>" alt="img">
    </div>

    <div class="about-grid-details">
        

        <?php if (!empty($title_url)) : ?>
            <h4>
                <a href="<?php echo esc_url($title_url); ?>" <?php echo $nofollow; ?><?php echo $target; ?>>
                    <?php echo esc_html($settings['title']); ?>
                </a>
            </h4>
        <?php else : ?>
            <h4>
                <?php echo esc_html($settings['title']); ?>
            </h4>
        <?php endif; ?>

        <?php if(!empty(  $settings['description'] )): ?>
            <p><?php echo esc_html($settings['description']); ?></p>
        <?php endif; ?>
    </div>

    
</div>