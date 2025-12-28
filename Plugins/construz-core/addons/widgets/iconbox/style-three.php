<div class="service-card style5">
    <div class="service-card-number">
        <?php echo esc_html($settings['icon_number']); ?>
    </div>
    <div class="service-card_content">
        <div class="service-card_icon">
            <img src="<?php echo esc_url($settings['image']['url']) ?>" alt="img">
        </div>

        <?php if (!empty($title_url)) : ?>
            <h4 class="service-card_title">
                <a href="<?php echo esc_url($title_url); ?>" <?php echo $nofollow; ?><?php echo $target; ?>>
                    <?php echo esc_html($settings['title']); ?>
                </a>
            </h4>
        <?php else : ?>
            <h4 class="service-card_title">
                <?php echo esc_html($settings['title']); ?>
            </h4>
        <?php endif; ?>
        <?php if(!empty(  $settings['description'] )): ?>
            <p class="service-card_text"><?php echo esc_html($settings['description']); ?></p>
        <?php endif; ?>
        
    </div>
</div>