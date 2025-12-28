    <!--==============================
     Search
    ==============================-->
    <div class="popup-search-box">
        <button class="searchClose"><i class="ri-close-line"></i></button>
        <form action="<?php echo esc_url( home_url( '/' ) ); ?>" method="get">
            <input type="text" name="s" placeholder="<?php echo esc_attr__( 'Search Here...', 'construz' ); ?>">
            <button type="submit"><i class="ri-search-line"></i></button>
        </form>
    </div>


    <!--==============================
     SideMenu
    ==============================-->
    <div class="sidemenu-wrapper">
        <div class="sidemenu-content">
            <button class="closeButton sideMenuCls"><i class="ri-close-line"></i></button>
            <div class="widget widget-about footer-widget">
                <?php  $elementor = \Elementor\Plugin::instance();
                    echo $elementor->frontend->get_builder_content_for_display($settings['construz_Offcanvas_builder']); 
                ?>
            </div>
        </div>
    </div>

     <!--==============================
    Mobile Menu
    ============================== -->
    <div class="mobile-menu-wrapper">
        <div class="mobile-menu-area">
            <div class="mobile-logo">
                <a href="<?php echo esc_url( home_url('/') ); ?>">
                    <img src="<?php echo esc_url( $settings[ 'mobile_menu_logo' ]['url'] ); ?>" alt="<?php echo esc_attr__('Construz', 'construz'); ?>">
                </a>
                <button class="menu-toggles">
                    <i class="ri-close-line"></i>
                </button>
            </div>
            <div class="mobile-menu">
                <?php wp_nav_menu( $args );?>
            </div>
        </div>
    </div>
    
    <!--==============================
	Header Area
    ==============================-->
    <header class="nav-header header-layout1">
        <div class="header-top">
            <div class="container">
                <div class="row justify-content-center justify-content-lg-between align-items-center gy-2">
                    <div class="col-auto d-none d-lg-block">
                        <div class="header-top-left">
                            <div class="header-links">
                                <ul>
                                    <li>
                                        <div class="social-links">
                                            <a href="<?php echo esc_url( $settings['icon01_url']['url'] ); ?>">
                                                <i class="ri-<?php echo esc_html( $settings[ 'icon01_select' ] ); ?>"></i>
                                            </a>
                                            <a href="<?php echo esc_url( $settings['icon02_url']['url'] ); ?>">
                                                <i class="ri-<?php echo esc_html( $settings[ 'icon02_select' ] ); ?>"></i>
                                            </a>
                                            <a href="<?php echo esc_url( $settings['icon03_url']['url'] ); ?>">
                                                <i class="ri-<?php echo esc_html( $settings[ 'icon03_select' ] ); ?>"></i>
                                            </a>
                                            <a href="<?php echo esc_url( $settings['icon04_url']['url'] ); ?>">
                                                <i class="ri-<?php echo esc_html( $settings[ 'icon04_select' ] ); ?>"></i>
                                            </a>
                                        </div>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                    <div class="col-auto">
                        <div class="header-top-right">
                            <div class="header-links ps-0">
                                <ul>
                                    <li>
                                        <i class="ri-time-line"></i>
                                        <?php echo esc_html( $settings['time_text'] ); ?>
                                    </li>
                                    <li>
                                        <i class="ri-map-pin-line"></i>
                                        <a href="<?php echo esc_url( $settings['address_url']['url'] ); ?>">
                                            <?php echo esc_html( $settings['address_text'] ); ?>
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="sticky-wrapper">
            <!-- Main Menu Area -->
            <div class="menu-area">
                <div class="header-navbar-logo">
                    <a href="<?php echo esc_url( home_url('/') ); ?>">
                        <?php
                            if ( 'custom' == $settings['logo_type'] && $settings['image']['url']) {
                                echo Group_Control_Image_Size::get_attachment_image_html($settings, 'thumbnail', 'image');
                            } else {
                                echo $this->construz_get_site_logo( $settings['logo_type'] );
                            }
                        ?>
                    </a>
                </div>
                <div class="logo-bg"></div>
                <div class="container">
                    <div class="row align-items-center justify-content-lg-start justify-content-between">
                        <div class="col-auto d-xxl-none d-block">
                            <div class="header-logo">
                                <a href="<?php echo esc_url( home_url('/') ); ?>">
                                    <?php
                                        if ( 'custom' == $settings['logo_type'] && $settings['image']['url']) {
                                            echo Group_Control_Image_Size::get_attachment_image_html($settings, 'thumbnail', 'image');
                                        } else {
                                            echo $this->construz_get_site_logo( $settings['logo_type'] );
                                        }
                                    ?>
                                </a>
                            </div>
                        </div>
                        <div class="col-auto ms-auto ms-xxl-0">
                            <nav class="main-menu d-none d-lg-inline-block">
                                <?php wp_nav_menu( $args );?>
                            </nav>
                            <div class="navbar-right d-inline-flex d-lg-none">
                                <button type="button" class="menu-toggles icon-btn">
                                    <i class="ri-menu-line"></i>
                                </button>
                            </div>
                        </div>
                        <div class="col-auto ms-auto d-xl-block d-none">
                            <div class="header-button">
                                <a href="<?php echo esc_url($settings['btn_url']['url']) ?>" class="btn">
                                    <?php echo esc_html($settings['btn_text']); ?>
                                    <?php \Elementor\Icons_Manager::render_icon($settings["btn_icon"], ['aria-hidden' => 'true']); ?>
                                </a>
                                <button type="button" class="search-btn searchBoxToggler simple-icon">
                                    <i class="ri-search-line"></i>
                                </button>
                                <button type="button" class="sidebar-btn sideMenuToggler simple-icon">
                                    <i class="ri-grid-fill"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>                
                <div class="navbar-right-desc d-xxl-flex d-none" style="background-image: url('<?php echo esc_url($settings['iconbox_bg']['url']); ?>');">
                    <div class="icon-btn">
                        <i class="ri-phone-fill"></i>
                    </div>
                    <div class="navbar-right-desc-details">
                        <h6 class="title"><?php echo esc_html($settings['icon_text']); ?></h6>
                        <a class="link" href="<?php echo esc_url($settings['nmbr_url']['url']) ?>">
                            <?php echo esc_html($settings['icon_nmbr']); ?>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </header>