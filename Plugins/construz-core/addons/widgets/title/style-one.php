<div class="title-area">
    <span class="sub-title">
        <?php if(!empty(  $settings['image'] )): ?>
            <img src="<?php echo esc_url($settings['image']['url']) ?>" alt="img">
        <?php endif; ?>
        <?php echo esc_html($settings['subtitle']); ?>
    </span>

    <?php if(!empty(  $settings['title'] )): ?>
        <h2 class="sec-title">
            <?php echo esc_html($settings['title']); ?>
        </h2>
    <?php endif; ?>

    <?php if(!empty(  $settings['description'] )): ?>
        <p class="sec-text"><?php echo esc_html($settings['description']); ?></p>
    <?php endif; ?>
</div>
