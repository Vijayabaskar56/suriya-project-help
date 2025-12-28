<div class="about-thumb1"> 
    <div class="about-img-1">
        <img src="<?php echo esc_url($settings['main_image']['url']) ?>" alt="img">
    </div>
    <div class="about-counter-wrap jump">
        <h3 class="about-counter-number">
            <span class="counter-number">
                <?php echo esc_html($settings['counter_number']); ?>
            </span>
            <?php echo esc_html($settings['counter_suffix']); ?>
        </h3>
        <p class="about-counter-text">
            <?php echo esc_html($settings['counter_title']); ?>
        </p>
        <div class="about-counter-shape">
            <img src="<?php echo esc_url($settings['shape_image']['url']) ?>" alt="img">
        </div>
        <div class="client-group-thumb">
            <img src="<?php echo esc_url($settings['icon_image']['url']) ?>" alt="img">
        </div>
        
    </div>
</div>