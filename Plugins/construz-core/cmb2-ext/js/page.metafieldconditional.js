(function ($) {
    "use strict";

    let $construz_page_breadcrumb_area = $("#_construz_page_breadcrumb_area");
    let $construz_page_settings = $("#_construz_page_breadcrumb_settings");
    let $construz_page_breadcrumb_image = $("#_construz_breadcumb_image");
    let $construz_page_title = $("#_construz_page_title");
    let $construz_page_title_settings = $("#_construz_page_title_settings");

    if ($construz_page_breadcrumb_area.val() == '1') {
        $(".cmb2-id--construz-page-breadcrumb-settings").show();
        if ($construz_page_settings.val() == 'global') {
            $(".cmb2-id--construz-breadcumb-image").hide();
            $(".cmb2-id--construz-page-title").hide();
            $(".cmb2-id--construz-page-title-settings").hide();
            $(".cmb2-id--construz-custom-page-title").hide();
            $(".cmb2-id--construz-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--construz-breadcumb-image").show();
            $(".cmb2-id--construz-page-title").show();
            $(".cmb2-id--construz-page-breadcrumb-trigger").show();

            if ($construz_page_title.val() == '1') {
                $(".cmb2-id--construz-page-title-settings").show();
                if ($construz_page_title_settings.val() == 'default') {
                    $(".cmb2-id--construz-custom-page-title").hide();
                } else {
                    $(".cmb2-id--construz-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--construz-page-title-settings").hide();
                $(".cmb2-id--construz-custom-page-title").hide();

            }
        }
    } else {
        $construz_page_breadcrumb_area.parents('.cmb2-id--construz-page-breadcrumb-area').siblings().hide();
    }


    // breadcrumb area
    $construz_page_breadcrumb_area.on("change", function () {
        if ($(this).val() == '1') {
            $(".cmb2-id--construz-page-breadcrumb-settings").show();
            if ($construz_page_settings.val() == 'global') {
                $(".cmb2-id--construz-breadcumb-image").hide();
                $(".cmb2-id--construz-page-title").hide();
                $(".cmb2-id--construz-page-title-settings").hide();
                $(".cmb2-id--construz-custom-page-title").hide();
                $(".cmb2-id--construz-page-breadcrumb-trigger").hide();
            } else {
                $(".cmb2-id--construz-breadcumb-image").show();
                $(".cmb2-id--construz-page-title").show();
                $(".cmb2-id--construz-page-breadcrumb-trigger").show();

                if ($construz_page_title.val() == '1') {
                    $(".cmb2-id--construz-page-title-settings").show();
                    if ($construz_page_title_settings.val() == 'default') {
                        $(".cmb2-id--construz-custom-page-title").hide();
                    } else {
                        $(".cmb2-id--construz-custom-page-title").show();
                    }
                } else {
                    $(".cmb2-id--construz-page-title-settings").hide();
                    $(".cmb2-id--construz-custom-page-title").hide();

                }
            }
        } else {
            $(this).parents('.cmb2-id--construz-page-breadcrumb-area').siblings().hide();
        }
    });

    // page title
    $construz_page_title.on("change", function () {
        if ($(this).val() == '1') {
            $(".cmb2-id--construz-page-title-settings").show();
            if ($construz_page_title_settings.val() == 'default') {
                $(".cmb2-id--construz-custom-page-title").hide();
            } else {
                $(".cmb2-id--construz-custom-page-title").show();
            }
        } else {
            $(".cmb2-id--construz-page-title-settings").hide();
            $(".cmb2-id--construz-custom-page-title").hide();

        }
    });

    //page settings
    $construz_page_settings.on("change", function () {
        if ($(this).val() == 'global') {
            $(".cmb2-id--construz-breadcumb-image").hide();
            $(".cmb2-id--construz-page-title").hide();
            $(".cmb2-id--construz-page-title-settings").hide();
            $(".cmb2-id--construz-custom-page-title").hide();
            $(".cmb2-id--construz-page-breadcrumb-trigger").hide();
        } else {
            $(".cmb2-id--construz-breadcumb-image").show();
            $(".cmb2-id--construz-page-title").show();
            $(".cmb2-id--construz-page-breadcrumb-trigger").show();

            if ($construz_page_title.val() == '1') {
                $(".cmb2-id--construz-page-title-settings").show();
                if ($construz_page_title_settings.val() == 'default') {
                    $(".cmb2-id--construz-custom-page-title").hide();
                } else {
                    $(".cmb2-id--construz-custom-page-title").show();
                }
            } else {
                $(".cmb2-id--construz-page-title-settings").hide();
                $(".cmb2-id--construz-custom-page-title").hide();

            }
        }
    });

    // page title settings
    $construz_page_title_settings.on("change", function () {
        if ($(this).val() == 'default') {
            $(".cmb2-id--construz-custom-page-title").hide();
        } else {
            $(".cmb2-id--construz-custom-page-title").show();
        }
    });

})(jQuery);