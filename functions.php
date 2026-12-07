<?php

/**
 * Theme Functions
 */

/* Bootstrap 5 wp_nav_menu walker */
class bootstrap_5_wp_nav_menu_walker extends Walker_Nav_menu
{
    private $current_item;
    private $dropdown_menu_alignment_values = [
        'dropdown-menu-start',
        'dropdown-menu-end',
        'dropdown-menu-sm-start',
        'dropdown-menu-sm-end',
        'dropdown-menu-md-start',
        'dropdown-menu-md-end',
        'dropdown-menu-lg-start',
        'dropdown-menu-lg-end',
        'dropdown-menu-xl-start',
        'dropdown-menu-xl-end',
        'dropdown-menu-xxl-start',
        'dropdown-menu-xxl-end'
    ];

    function start_lvl(&$output, $depth = 0, $args = null)
    {
        $dropdown_menu_class[] = '';
        foreach ($this->current_item->classes as $class) {
            if (in_array($class, $this->dropdown_menu_alignment_values)) {
                $dropdown_menu_class[] = $class;
            }
        }
        $indent = str_repeat("\t", $depth);
        $submenu = ($depth > 0) ? ' sub-menu' : '';
        $output .= "\n$indent<ul class=\"dropdown-menu$submenu " . esc_attr(implode(" ", $dropdown_menu_class)) . " depth_$depth\">\n";
    }

    function start_el(&$output, $item, $depth = 0, $args = null, $id = 0)
    {

        if (is_array($args)) {
            $args = (object) $args;
        }

        $this->current_item = $item;

        $indent = ($depth) ? str_repeat("\t", $depth) : '';

        $li_attributes = '';
        $class_names = $value = '';

        $classes = empty($item->classes) ? array() : (array) $item->classes;

        // Проверяем, что $item->classes является массивом
        $item_classes = is_array($item->classes) ? $item->classes : array();

        $classes[] = ($args->walker->has_children) ? 'dropdown' : '';
        $classes[] = 'nav-item';
        $classes[] = 'nav-item-' . $item->ID;
        if ($depth && $args->walker->has_children) {
            $classes[] = 'dropdown-menu dropdown-menu-end';
        }

        // Объединяем с классами элемента
        $classes = array_merge($classes, $item_classes);

        $class_names = join(' ', apply_filters('nav_menu_css_class', array_filter($classes), $item, $args));
        $class_names = ' class="' . esc_attr($class_names) . '"';

        $id = apply_filters('nav_menu_item_id', 'menu-item-' . $item->ID, $item, $args);
        $id = strlen($id) ? ' id="' . esc_attr($id) . '"' : '';


        $output .= $indent . '<li ' . $id . $value . $class_names . $li_attributes . '>';


        $attributes = !empty($item->attr_title) ? ' title="' . esc_attr($item->attr_title) . '"' : '';
        $attributes .= !empty($item->target) ? ' target="' . esc_attr($item->target) . '"' : '';
        $attributes .= !empty($item->xfn) ? ' rel="' . esc_attr($item->xfn) . '"' : '';
        $attributes .= !empty($item->url) ? ' href="' . esc_attr($item->url) . '"' : '';

        $active_class = ($item->current || $item->current_item_ancestor || in_array("current_page_parent", $item_classes, true) || in_array("current-post-ancestor", $item_classes, true)) ? 'active' : '';
        $nav_link_class = ($depth > 0) ? 'dropdown-item header-link ' : 'nav-link header-link ';
        $attributes .= ($args->walker->has_children) ? ' class="' . $nav_link_class . $active_class . ' dropdown-toggle" data-bs-toggle="dropdown" aria-haspopup="true" aria-expanded="false"' : ' class="' . $nav_link_class . $active_class . '"';

        $item_output = $args->before;
        $item_output .= '<a' . $attributes . '>';
        $item_output .= $args->link_before . apply_filters('the_title', $item->title, $item->ID) . $args->link_after;
        $item_output .= '</a>';
        $item_output .= $args->after;

        $output .= apply_filters('walker_nav_menu_start_el', $item_output, $item, $depth, $args);

        // Показываем точки в меню, первый вариант
        // Показываем точки в меню
        $item_title = $item->title;
        $dropdown = in_array('dropdown', $classes);

        // Проверяем, является ли это меню футера (мобильное или десктопное)
        $is_footer_menu = ($args->theme_location == 'contacts-desktop-menu');

        if ($item_title == 'Контакты') {
            // Для последнего пункта "Контакты" точку не показываем
            $output .= '
        <li class="nav-item d-none">
            <span class="nav-link">
                <img src="' . get_template_directory_uri() . '/img/ico/menu-decoration-point.svg" alt="">
            </span>
        </li>
    ';
        } else if ($dropdown == false and $depth == 0) {
            // Для футера показываем точки всегда, для остальных меню - только на desktop
            $visibility_class = $is_footer_menu ? '' : 'd-none d-xl-inline';
            $output .= '
        <li class="nav-item ' . $visibility_class . '">
            <span class="nav-link">
                <img src="' . get_template_directory_uri() . '/img/ico/menu-decoration-point.svg" alt="">
            </span>
        </li>
    ';
        }
    }
}
/* End Bootstrap 5 wp_nav_menu walker */


/* Register a new menu */
add_action('after_setup_theme', function () {
    register_nav_menus([
        'main-menu' => 'Main menu',
        'mobail-header-collapse' => 'Mobail header collapse',
        'sliding-header-collapse' => 'Sliding header collapse',
        'contacts-desktop-menu' => 'Contacts desktop menu',
        'navbarSupportedContent2' => 'navbarSupportedContent2',
        'footer-menu-1' => 'footer-menu-1',
        'footer-menu-2' => 'footer-menu-2'
    ]);
});
/* End register a new menu */

function mytheme_start_session()
{
    if (!session_id()) {
        session_start();
    }
}
add_action('init', 'mytheme_start_session', 1);

// Инициализация переменных сессии
function mytheme_init_session_vars()
{
    if (!isset($_SESSION['display'])) {
        $_SESSION['display'] = 'none';
    }
    if (!isset($_SESSION['recaptcha'])) {
        $_SESSION['recaptcha'] = '';
    }

    // Проверяем флаг успешной отправки формы
    if (isset($_SESSION['win'])) {
        unset($_SESSION['win']);
        $_SESSION['display'] = 'block';
    }
}
add_action('wp_loaded', 'mytheme_init_session_vars');

// Add theme support
add_theme_support('post-thumbnails');
add_theme_support('title-tag');

// Register Custom Post Types
add_action('init', 'register_custom_post_types');
function register_custom_post_types()
{
    // Подарки (Product Cards)
    register_post_type('product_card', [
        'label' => null,
        'labels' => [
            'name' => 'Подарки',
            'singular_name' => 'Подарок',
            'add_new' => 'Добавить подарок',
            'add_new_item' => 'Добавление подарка',
            'edit_item' => 'Редактирование подарка',
            'new_item' => 'Новый подарок',
            'view_item' => 'Смотреть подарок',
            'search_items' => 'Искать подарок',
            'not_found' => 'Не найдено',
            'not_found_in_trash' => 'Не найдено в корзине',
            'menu_name' => 'Подарки',
        ],
        'public' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-gifts',
        'menu_position' => 20,
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
    ]);

    // Сертификаты (Certificates)
    register_post_type('certificate', [
        'label' => null,
        'labels' => [
            'name' => 'Сертификаты',
            'singular_name' => 'Сертификат',
            'add_new' => 'Добавить сертификат',
            'add_new_item' => 'Добавление сертификата',
            'edit_item' => 'Редактирование сертификата',
            'new_item' => 'Новый сертификат',
            'view_item' => 'Смотреть сертификат',
            'search_items' => 'Искать сертификат',
            'not_found' => 'Не найдено',
            'not_found_in_trash' => 'Не найдено в корзине',
            'menu_name' => 'Сертификаты',
        ],
        'public' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-awards',
        'menu_position' => 21,
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
    ]);

    // Партнеры (Partners)
    register_post_type('partners', [
        'label' => null,
        'labels' => [
            'name' => 'Партнеры',
            'singular_name' => 'Партнер',
            'add_new' => 'Добавить партнера',
            'add_new_item' => 'Добавление партнера',
            'edit_item' => 'Редактирование партнера',
            'new_item' => 'Новый партнер',
            'view_item' => 'Смотреть партнера',
            'search_items' => 'Искать партнера',
            'not_found' => 'Не найдено',
            'not_found_in_trash' => 'Не найдено в корзине',
            'menu_name' => 'Партнеры',
        ],
        'public' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-groups',
        'menu_position' => 22,
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
    ]);

    // Отзывы (reviews)
    register_post_type('reviews', [
        'label' => null,
        'labels' => [
            'name' => 'Отзыв',
            'singular_name' => 'Отзыв',
            'add_new' => 'Добавить отзыв',
            'add_new_item' => 'Добавление отзыва',
            'edit_item' => 'Редактирование отзыва',
            'new_item' => 'Новый отзыв',
            'view_item' => 'Смотреть отзыв',
            'search_items' => 'Искать отзыв',
            'not_found' => 'Не найдено',
            'not_found_in_trash' => 'Не найдено в корзине',
            'menu_name' => 'Отзывы',
        ],
        'public' => true,
        'show_in_menu' => true,
        'menu_icon' => 'dashicons-groups',
        'menu_position' => 20,
        'hierarchical' => false,
        'supports' => ['title', 'editor', 'thumbnail'],
        'has_archive' => false,
        'rewrite' => false,
        'query_var' => false,
    ]);
}


// Добавляем метабокс с полями
add_action('add_meta_boxes', 'reviews_add_fields');
function reviews_add_fields()
{
    add_meta_box('review_fields', 'Информация об отзыве', 'reviews_fields_html', 'reviews', 'normal');
}

// HTML полей
function reviews_fields_html($post)
{
    $date = get_post_meta($post->ID, 'review_date', true) ?: date('d.m.Y');
    $rating = get_post_meta($post->ID, 'review_rating', true) ?: 5;
?>
    <p>
        <label><b>Дата отзыва:</b></label><br>
        <input type="text" name="review_date" value="<?php echo esc_attr($date); ?>" style="width: 300px">
        <span style="color: #666">(например: 24 декабря 2024)</span>
    </p>

    <p>
        <label><b>Количество звезд:</b></label><br>
        <select name="review_rating" style="width: 150px">
            <option value="1" <?php selected($rating, 1); ?>>1 звезда</option>
            <option value="2" <?php selected($rating, 2); ?>>2 звезды</option>
            <option value="3" <?php selected($rating, 3); ?>>3 звезды</option>
            <option value="4" <?php selected($rating, 4); ?>>4 звезды</option>
            <option value="5" <?php selected($rating, 5); ?>>5 звезд</option>
        </select>
    </p>
<?php
}

// Сохранение полей
add_action('save_post_reviews', 'reviews_save_fields');
function reviews_save_fields($post_id)
{
    if (isset($_POST['review_date'])) {
        update_post_meta($post_id, 'review_date', sanitize_text_field($_POST['review_date']));
    }
    if (isset($_POST['review_rating'])) {
        update_post_meta($post_id, 'review_rating', intval($_POST['review_rating']));
    }
}


/*** ДОБАВЛЯЕМ ВОЗМОЖНОСТЬ В НАСТРОЙКАХ ТЕМЫ ДОБАВИТЬ КОНТАКТЫ И КОД СЧЕТЧИКА ***/
function mytheme_customize_register($wp_customize)
{
    // Добавляем секцию
    $wp_customize->add_section('mytheme_analytics', array(
        'title' => 'Аналитика и счетчики',
        'priority' => 200,
    ));

    // Поле для кода счетчика (head)
    $wp_customize->add_setting('mytheme_counter_head', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_counter_head', array(
        'label' => 'Код счетчика (в <head>)',
        'description' => 'Вставьте код, который должен быть в <head> (например, Google Analytics, Meta Pixel)',
        'section' => 'mytheme_analytics',
        'type' => 'textarea',
    ));

    // Поле для кода счетчика (body)
    $wp_customize->add_setting('mytheme_counter_body', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_counter_body', array(
        'label' => 'Код счетчика (перед </body>)',
        'description' => 'Вставьте код, который должен быть перед закрывающим тегом </body> (например, Яндекс.Метрика)',
        'section' => 'mytheme_analytics',
        'type' => 'textarea',
    ));

    /** КОНТАКТЫ **/
    $wp_customize->add_panel('contact_panel', array(
        'title' => 'Контакты',
        'description' => 'Описание контактов',
        'priority' => 205,
    ));

    // Основной номер телефона
    $wp_customize->add_section('mytheme_contacts', array(
        'title' => 'Основной номер телефона',
        'panel' => 'contact_panel',
        'priority' => 5
    ));

    $wp_customize->add_setting('mytheme_main_phone_country_code', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_main_phone_country_code', array(
        'label' => 'Код страны',
        'description' => 'Например: 8 или +7',
        'section' => 'mytheme_contacts',
        'type' => 'text',
    ));

    $wp_customize->add_setting('mytheme_main_phone_region_code', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_main_phone_region_code', array(
        'label' => 'Код региона',
        'description' => 'Например: 800',
        'section' => 'mytheme_contacts',
        'type' => 'text',
    ));

    $wp_customize->add_setting('mytheme_main_phone_number', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_main_phone_number', array(
        'label' => 'Номер телефона',
        'description' => 'Например: 880-80-88',
        'section' => 'mytheme_contacts',
        'type' => 'text',
    ));

    // Email
    $wp_customize->add_section('mytheme_contacts_email', array(
        'title' => 'Email',
        'panel' => 'contact_panel',
        'priority' => 6
    ));

    $wp_customize->add_setting('mytheme_email', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_email', array(
        'label' => 'Email',
        'section' => 'mytheme_contacts_email',
        'type' => 'email',
    ));


    /* ДОПОЛНИТЕЛЬНЫЕ EMAIL (повторитель) */
    $wp_customize->add_section('mytheme_contacts_emails_extra', array(
        'title' => 'Дополнительные почты для приема писем',
        'panel' => 'contact_panel',
        'priority' => 25
    ));

    $wp_customize->add_setting('mytheme_emails_extra_json', array(
        'default' => '',
        'transport' => 'postMessage',
        'sanitize_callback' => 'sanitize_text_field',
    ));

    $wp_customize->add_control(new Mytheme_Email_Repeater_Control(
        $wp_customize,
        'mytheme_emails_extra_json',
        array(
            'label' => 'Дополнительные Email адреса',
            'description' => 'Добавьте дополнительные email адреса для приема почты. Можно добавить несколько.',
            'section' => 'mytheme_contacts_emails_extra',
        )
    ));

    // Telegram
    $wp_customize->add_section('mytheme_contacts_telegram', array(
        'title' => 'Telegram',
        'panel' => 'contact_panel',
        'priority' => 7
    ));

    $wp_customize->add_setting('mytheme_telegram', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_telegram', array(
        'label' => 'Telegram',
        'description' => 'Укажите ссылку на Telegram',
        'section' => 'mytheme_contacts_telegram',
        'type' => 'url',
    ));

    // WhatsApp
    $wp_customize->add_section('mytheme_contacts_whatsapp', array(
        'title' => 'WhatsApp',
        'panel' => 'contact_panel',
        'priority' => 8
    ));

    $wp_customize->add_setting('mytheme_whatsapp', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_whatsapp', array(
        'label' => 'WhatsApp',
        'description' => 'Укажите ссылку на WhatsApp',
        'section' => 'mytheme_contacts_whatsapp',
        'type' => 'url',
    ));

    // Адрес
    $wp_customize->add_section('mytheme_contacts_address', array(
        'title' => 'Адрес',
        'panel' => 'contact_panel',
        'priority' => 9
    ));

    $wp_customize->add_setting('mytheme_address', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_address', array(
        'label' => 'Адрес',
        'description' => 'Укажите адрес организации',
        'section' => 'mytheme_contacts_address',
        'type' => 'text',
    ));

    // Время работы
    $wp_customize->add_section('mytheme_contacts_job_time', array(
        'title' => 'Время работы',
        'panel' => 'contact_panel',
        'priority' => 10
    ));

    $wp_customize->add_setting('mytheme_job_time', array(
        'default' => '',
        'transport' => 'postMessage',
    ));

    $wp_customize->add_control('mytheme_job_time', array(
        'label' => 'Время работы',
        'description' => 'Укажите время работы',
        'section' => 'mytheme_contacts_job_time',
        'type' => 'text',
    ));

    /* SMTP настройки */
    $wp_customize->add_section("mytheme_smtp", [
        "title" => "SMTP (настройки отправки почты)",
        "priority" => 202,
    ]);

    $wp_customize->add_setting("mytheme_smtp_host", [
        "default" => "smtp.yandex.ru",
        "transport" => "postMessage",
        "sanitize_callback" => "sanitize_text_field",
    ]);
    $wp_customize->add_control("mytheme_smtp_host", [
        "label" => "SMTP хост",
        "description" => "Например: smtp.yandex.ru или smtp.gmail.com",
        "section" => "mytheme_smtp",
        "type" => "text",
    ]);

    $wp_customize->add_setting("mytheme_smtp_port", [
        "default" => "465",
        "transport" => "postMessage",
        "sanitize_callback" => "absint",
    ]);
    $wp_customize->add_control("mytheme_smtp_port", [
        "label" => "SMTP порт",
        "description" => "465 — SSL, 587 — TLS",
        "section" => "mytheme_smtp",
        "type" => "text",
    ]);

    $wp_customize->add_setting("mytheme_smtp_username", [
        "default" => "",
        "transport" => "postMessage",
        "sanitize_callback" => "sanitize_email",
    ]);
    $wp_customize->add_control("mytheme_smtp_username", [
        "label" => "SMTP логин (email отправителя)",
        "description" => "С этого адреса будут уходить письма",
        "section" => "mytheme_smtp",
        "type" => "text",
    ]);

    $wp_customize->add_setting("mytheme_smtp_password", [
        "default" => "",
        "transport" => "postMessage",
        "sanitize_callback" => "sanitize_text_field",
    ]);
    $wp_customize->add_control("mytheme_smtp_password", [
        "label" => "SMTP пароль",
        "section" => "mytheme_smtp",
        "type" => "text",
    ]);

    $wp_customize->add_setting("mytheme_smtp_from_name", [
        "default" => "",
        "transport" => "postMessage",
        "sanitize_callback" => "sanitize_text_field",
    ]);
    $wp_customize->add_control("mytheme_smtp_from_name", [
        "label" => "Имя отправителя",
        "description" => "Например: Сайт медовые-подарки.рф",
        "section" => "mytheme_smtp",
        "type" => "text",
    ]);
}
add_action('customize_register', 'mytheme_customize_register');

/**
 * Получить SMTP-конфиг из настроек темы
 */
function mytheme_get_smtp_config()
{
    return [
        "host" => get_theme_mod("mytheme_smtp_host", "smtp.yandex.ru"),
        "port" => (int) get_theme_mod("mytheme_smtp_port", 465),
        "username" => get_theme_mod("mytheme_smtp_username", ""),
        "password" => get_theme_mod("mytheme_smtp_password", ""),
        "from_name" => get_theme_mod(
            "mytheme_smtp_from_name",
            get_bloginfo("name"),
        ),
    ];
}


/**
 * Кастомные контролы - загружаются только в контексте кастомайзера
 */
if (class_exists('WP_Customize_Control')) {

    /**
     * Кастомный контрол для повторителя email
     */
    class Mytheme_Email_Repeater_Control extends WP_Customize_Control
    {
        public $type = 'email_repeater';

        public function render_content()
        {
            $values = json_decode($this->value(), true);
            if (!is_array($values)) {
                $values = array();
            }
        ?>
<label>
	<span class="customize-control-title"><?php echo esc_html($this->label); ?></span>
	<?php if (!empty($this->description)) : ?>
	<span class="description customize-control-description"><?php echo esc_html($this->description); ?></span>
	<?php endif; ?>
</label>

<div class="email-repeater-list">
	<?php foreach ($values as $index => $email) : ?>
	<div class="email-repeater-item" style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">
		<input type="email" placeholder="Email адрес" value="<?php echo esc_attr($email['email']); ?>" class="email-address" style="width: 100%; margin-bottom: 5px;" />
		<button type="button" class="button remove-email" style="color: #a00;">Удалить</button>
	</div>
	<?php endforeach; ?>
</div>

<button type="button" class="button add-email" style="margin-top: 10px;">+ Добавить email</button>

<input type="hidden" <?php $this->link(); ?> value="<?php echo esc_attr($this->value()); ?>" class="email-repeater-value" />

<script type="text/javascript">
                            jQuery(document).ready(function($) {
                                var control = $('#customize-control-<?php echo esc_js($this->id); ?>');

                                function updateValue() {
                                    var emails = [];
                                    control.find('.email-repeater-item').each(function() {
                                        var email = $(this).find('.email-address').val();
                                        if (email) {
                                            emails.push({
                                                email: email
                                            });
                                        }
                                    });
                                    control.find('.email-repeater-value').val(JSON.stringify(emails)).trigger('change');
                                }

                                control.on('click', '.add-email', function() {
                                    var template = '<div class="email-repeater-item" style="margin-bottom: 15px; padding: 10px; border: 1px solid #ddd; border-radius: 4px;">' +
                                        '<input type="email" placeholder="Email адрес" class="email-address" style="width: 100%; margin-bottom: 5px;" />' +
                                        '<button type="button" class="button remove-email" style="color: #a00;">Удалить</button>' +
                                        '</div>';
                                    control.find('.email-repeater-list').append(template);
                                });

                                control.on('click', '.remove-email', function() {
                                    $(this).closest('.email-repeater-item').remove();
                                    updateValue();
                                });

                                control.on('input', '.email-address', function() {
                                    updateValue();
                                });
                            });
                        </script>
<?php
        }
    }
}

/**
 * Получить дополнительные email из повторителя
 */
function mytheme_get_emails_extra() {
    $emails_json = get_theme_mod('mytheme_emails_extra_json', '');
    $emails = json_decode($emails_json, true);
    return is_array($emails) ? $emails : array();
}

// Enqueue styles and scripts
function mytheme_enqueue_assets()
{
    wp_enqueue_style('bootstrap', get_template_directory_uri() . '/css/bootstrap.min.css');
    wp_enqueue_style('theme-style', get_template_directory_uri() . '/css/theme.css');
    wp_enqueue_style('font', get_template_directory_uri() . '/css/font.css');
    wp_enqueue_style('glide', get_template_directory_uri() . '/css/glide.core.min.css');

    wp_enqueue_script('bootstrap', get_template_directory_uri() . '/js/bootstrap.bundle.min.js', array(), null, true);
    wp_enqueue_script('jquery-custom', get_template_directory_uri() . '/js/jquery-1.5.1.min.js', array(), null, true);
    wp_enqueue_script('glide', get_template_directory_uri() . '/js/glide.min.js', array(), null, true);
    wp_enqueue_script('glide-init', get_template_directory_uri() . '/js/about/glide-init.js', array('glide'), null, true);
    wp_enqueue_script('inputmask', get_template_directory_uri() . '/js/inputmask.min.js', array(), null, true);
    wp_enqueue_script('theme-js', get_template_directory_uri() . '/js/theme.js', array(), null, true);
}
add_action('wp_enqueue_scripts', 'mytheme_enqueue_assets');


if (function_exists('acf_add_options_page')) {
    acf_add_options_page(array(
        'page_title'    => 'О нас',
        'menu_title'    => 'О нас',
        'menu_slug'     => 'acf-options-about',
        'capability'    => 'edit_posts',
        'icon_url'      => 'dashicons-groups',
        'position'      => 25,
        'redirect'      => false,
    ));
}


/*** ДЕЛАЕМ ПРАВИЛЬНЫЙ DESCRIPTION ДЛЯ КАЖДОЙ СТРАНИЦЫ ***/
function echo_description()
{
    // Если страница стандартной категории поста
    if (is_category()) {
        echo wp_strip_all_tags(category_description());
    } elseif (is_post_type_archive('portfolio')) {
        echo 'Портфолио';

        // Если страница категорий портфолио
    } elseif (is_tax('portfolio-cat')) {
        $term = get_queried_object(); // Получаем текущий термин
        echo $term->description;
        //echo 'Категория портфолио';

    } else {
        echo get_the_excerpt();
    }
}
/*** END ДЕЛАЕМ ПРАВИЛЬНЫЙ DESCRIPTION ДЛЯ КАЖДОЙ СТРАНИЦЫ ***/


/*** НАСТРОЙКИ ОТПРАВКИ ПОЧТЫ ***/
function mytheme_get_recipients()
{
    $recipients = [];

    $main = get_theme_mod("mytheme_email", "");
    if (!empty($main)) {
        $recipients[] = $main;
    }

    $extra = mytheme_get_emails_extra();
    foreach ($extra as $item) {
        if (!empty($item["email"])) {
            $recipients[] = $item["email"];
        }
    }

    if (empty($recipients)) {
        $recipients[] = get_option("admin_email");
    }

    return $recipients;
}

function mytheme_send_mail($subject, $body_html, $attachments = [], $recipients_override = [])
{
    require_once ABSPATH . WPINC . "/PHPMailer/PHPMailer.php";
    require_once ABSPATH . WPINC . "/PHPMailer/SMTP.php";
    require_once ABSPATH . WPINC . "/PHPMailer/Exception.php";

    $smtp = mytheme_get_smtp_config();

    $mail = new PHPMailer\PHPMailer\PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host = $smtp["host"];
        $mail->Port = $smtp["port"];
        $mail->SMTPSecure = "ssl";
        $mail->SMTPAuth = true;
        $mail->Username = $smtp["username"];
        $mail->Password = $smtp["password"];
        $mail->SMTPOptions = [
            "ssl" => [
                "verify_peer" => false,
                "verify_peer_name" => false,
                "allow_self_signed" => true,
            ],
        ];

        $mail->CharSet = "UTF-8";
        $mail->setFrom($smtp["username"], $smtp["from_name"]);

        $recipients = !empty($recipients_override) ? $recipients_override : mytheme_get_recipients();
        foreach ($recipients as $email) {
            $mail->addAddress($email);
        }

        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body = $body_html;

        // Добавляем вложения если есть
        foreach ($attachments as $attach) {
            $mail->addAttachment($attach["path"], $attach["name"]);
        }

        $mail->send();
        return true;
    } catch (\Exception $e) {
        error_log("mytheme_send_mail: " . $e->getMessage());
        return false;
    }
}
