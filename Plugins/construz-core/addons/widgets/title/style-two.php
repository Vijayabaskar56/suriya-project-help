<div class="title-area">
    <span class="sub-title">
        <?php echo esc_html($settings['subtitle']); ?>

        <?php if(!empty(  $settings['icon'] )): ?>
            <?php \Elementor\Icons_Manager::render_icon($settings["icon"], ['aria-hidden' => 'true']); ?>
        <?php endif; ?>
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
