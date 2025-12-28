<div class="about-thumb2"> 
    <div class="about-img-1">
        <img src="<?php echo esc_url($settings['main_image']['url']) ?>" alt="img">
    </div>
    <div class="about-counter-wrap style2 jump-reverse">
        <div class="about-counter-wrap-bg">
            <img src="<?php echo esc_url($settings['counter_bg_image']['url']) ?>" alt="img">
        </div>
        <div class="about-counter-icon">
            <img src="<?php echo esc_url($settings['icon_image']['url']) ?>" alt="img">
        </div>
        <h3 class="about-counter-number">
            <span class="counter-number">
                <?php echo esc_html($settings['counter_number']); ?>
            </span>
            <?php echo esc_html($settings['counter_suffix']); ?>
        </h3>
        <p class="about-counter-text">
            <?php echo esc_html($settings['counter_title']); ?>
        </p>
    </div>
</div>

