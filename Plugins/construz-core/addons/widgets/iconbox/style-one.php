<div class="iconbox-style01">
    <div class="iconbox-icon">
        <?php \Elementor\Icons_Manager::render_icon($settings["icon"], ['aria-hidden' => 'true']); ?>
    </div>

    <div class="iconbox-content">
        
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