<?php
/*
Plugin Name: Plan Apthow Widget
Plugin URI: https://plan.apthow.com/widget/
Description: 최저가, 평생할인, 데이터 무제한 등 알뜰폰 요금제 TOP 정보를 워드프레스에 쉽게 표시할 수 있습니다.
Version: 1.0.0
Author: Plan Apthow
Author URI: https://plan.apthow.com/
License: GPLv2 or later
Text Domain: plan-apthow-widget
*/

if (!defined('ABSPATH')) {
    exit;
}

/**
 * 기본 옵션
 */
function plan_apthow_default_options() {
    return [
        'type' => 'lowest',
        'network' => 'all',
        'limit' => '5',
        'theme' => 'light',
        'width' => '100%',
        'height' => '380',
    ];
}

/**
 * 관리자 메뉴 추가
 */
function plan_apthow_add_admin_menu() {
    add_options_page(
        '플랜앱트하우 위젯 설정', // 페이지 제목
        '플랜앱트하우 위젯',     // 설정 메뉴 이름
        'manage_options',
        'plan-apthow-widget',
        'plan_apthow_settings_page'
    );
}
add_action('admin_menu', 'plan_apthow_add_admin_menu');


function plan_apthow_register_block() {

    wp_register_script(
        'plan-apthow-block',
        plugin_dir_url(__FILE__) . 'block.js',
        ['wp-blocks', 'wp-element', 'wp-block-editor', 'wp-components'],
        '1.0.0',
        true
    );

    register_block_type(
        'plan-apthow/widget',
        [
            'editor_script' => 'plan-apthow-block',
            'render_callback' => 'plan_apthow_render_block',
            'attributes' => [
                'type' => [
                    'type' => 'string',
                    'default' => 'lowest',
                ],
                'network' => [
                    'type' => 'string',
                    'default' => 'all',
                ],
                'limit' => [
                    'type' => 'string',
                    'default' => '5',
                ],
                'theme' => [
                    'type' => 'string',
                    'default' => 'light',
                ],
                'width' => [
                    'type' => 'string',
                    'default' => '100%',
                ],
                'height' => [
                    'type' => 'string',
                    'default' => '380',
                ],
            ],
        ]
    );
}
add_action('init', 'plan_apthow_register_block');

function plan_apthow_render_block($attributes) {
    $defaults = plan_apthow_default_options();
    $atts = shortcode_atts($defaults, $attributes);

    return plan_apthow_widget_shortcode($atts);
}


/**
 * 설정 등록
 */
function plan_apthow_register_settings() {
    register_setting('plan_apthow_settings_group', 'plan_apthow_options');
}
add_action('admin_init', 'plan_apthow_register_settings');

/**
 * 설정 페이지 화면
 */
function plan_apthow_settings_page() {
    $options = get_option('plan_apthow_options', plan_apthow_default_options());
    $options = array_merge(plan_apthow_default_options(), $options);
    ?>

    <div class="wrap">
        <h1>플랜앱트하우(플하) Widget 설정</h1>

        <h2>위젯 기본 설정</h2>

        <form method="post" action="options.php">
            <?php settings_fields('plan_apthow_settings_group'); ?>

            <table class="form-table">
                <tr>
                    <th>위젯 종류</th>
                    <td>
                        <select name="plan_apthow_options[type]">

                            <option value="lowest"
                                <?php selected($options['type'], 'lowest'); ?>>
                                최저가 TOP
                            </option>

                            <option value="lifetime"
                                <?php selected($options['type'], 'lifetime'); ?>>
                                평생할인 TOP
                            </option>

                            <option value="zero"
                                <?php selected($options['type'], 'zero'); ?>>
                                100원 이하 요금제 TOP
                            </option>

                            <option value="unlimited"
                                <?php selected($options['type'], 'unlimited'); ?>>
                                데이터무제한 TOP
                            </option>

                            <option value="data_10gb"
                                <?php selected($options['type'], 'data_10gb'); ?>>
                                10GB 이상 TOP
                            </option>

                            <option value="parents"
                                <?php selected($options['type'], 'parents'); ?>>
                                부모님 추천 TOP
                            </option>

                            <option value="students"
                                <?php selected($options['type'], 'students'); ?>>
                                학생 추천 TOP
                            </option>

                            <option value="lifetime_qos"
                                <?php selected($options['type'], 'lifetime_qos'); ?>>
                                평생요금제 + QoS
                            </option>

                        </select>
                    </td>
                </tr>

                <tr>
                    <th>망 선택</th>
                    <td>
                        <select name="plan_apthow_options[network]">
                            <option value="all" <?php selected($options['network'], 'all'); ?>>전체</option>
                            <option value="skt" <?php selected($options['network'], 'skt'); ?>>SKT망</option>
                            <option value="kt" <?php selected($options['network'], 'kt'); ?>>KT망</option>
                            <option value="lgu" <?php selected($options['network'], 'lgu'); ?>>LGU+망</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th>표시 개수</th>
                    <td>
                        <select name="plan_apthow_options[limit]">
                            <option value="3" <?php selected($options['limit'], '3'); ?>>3개</option>
                            <option value="5" <?php selected($options['limit'], '5'); ?>>5개</option>
                            <option value="10" <?php selected($options['limit'], '10'); ?>>10개</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th>테마</th>
                    <td>
                        <select name="plan_apthow_options[theme]">
                            <option value="light" <?php selected($options['theme'], 'light'); ?>>라이트</option>
                            <option value="dark" <?php selected($options['theme'], 'dark'); ?>>다크</option>
                        </select>
                    </td>
                </tr>

                <tr>
                    <th>가로폭</th>
                    <td>
                        <select name="plan_apthow_options[width]">

                            <option value="100%"
                                <?php selected($options['width'], '100%'); ?>>
                                반응형 100%
                            </option>

                            <option value="320"
                                <?php selected($options['width'], '320'); ?>>
                                좁은형 320px
                            </option>

                            <option value="360"
                                <?php selected($options['width'], '360'); ?>>
                                모바일형 360px
                            </option>

                            <option value="480"
                                <?php selected($options['width'], '480'); ?>>
                                기본형 480px
                            </option>

                            <option value="640"
                                <?php selected($options['width'], '640'); ?>>
                                넓은형 640px
                            </option>

                        </select>
                    </td>
                </tr>
                <tr>
                    <th>세로 높이</th>
                    <td>
                        <select name="plan_apthow_options[height]">
                            <option value="320">320px</option>
                            <option value="380">380px</option>
                            <option value="500" selected>500px</option>
                            <option value="600">600px</option>
                        </select>
                    </td>
                </tr>
            </table>

            <?php submit_button('저장'); ?>
        </form>

        <hr>

        <h2>사용 방법</h2>
        <p>글이나 페이지에 아래 숏코드를 넣으면 됩니다.</p>

        <input type="text" readonly value="[plan_apthow_widget]" style="width:300px;font-size:16px;" onclick="this.select();">

        <h2>미리보기</h2>
        <?php echo plan_apthow_widget_shortcode([]); ?>
    </div>

    <?php
}

/**
 * 숏코드 출력
 */
function plan_apthow_widget_shortcode($atts) {
    $options = get_option('plan_apthow_options', plan_apthow_default_options());
    $options = array_merge(plan_apthow_default_options(), $options);

    $atts = shortcode_atts($options, $atts);

    $src = 'https://plan.apthow.com/widget/lowest-price/?' . http_build_query([
        'type' => $atts['type'],
        'network' => $atts['network'],
        'limit' => $atts['limit'],
        'theme' => $atts['theme'],
    ]);

    return sprintf(
        '<iframe
            src="%s"
            width="%s"
            height="%s"
            style="border:0;border-radius:8px;"
            loading="lazy"
            title="알뜰폰 요금제 위젯">
        </iframe>',
        esc_url($src),
        esc_attr($atts['width']),
        esc_attr($atts['height'])
    );
}
add_shortcode('plan_apthow_widget', 'plan_apthow_widget_shortcode');

/**
 * 사이드바 위젯 지원
 */
class Plan_Apthow_Widget extends WP_Widget {

    public function __construct() {
        parent::__construct(
            'plan_apthow_sidebar_widget',
            '플랜앱트하우 위젯',
            [
                'description' => '알뜰폰 요금제 TOP 위젯을 사이드바에 표시합니다.'
            ]
        );
    }

    public function widget($args, $instance) {
        echo $args['before_widget'];

        if (!empty($instance['title'])) {
            echo $args['before_title'] . esc_html($instance['title']) . $args['after_title'];
        }

        echo plan_apthow_widget_shortcode([
            'type' => $instance['type'] ?? 'lowest',
            'network' => $instance['network'] ?? 'all',
            'limit' => $instance['limit'] ?? '5',
            'theme' => $instance['theme'] ?? 'light',
            'width' => $instance['width'] ?? '100%',
            'height' => $instance['height'] ?? '380',
        ]);

        echo $args['after_widget'];
    }

    public function form($instance) {
        $title = $instance['title'] ?? '알뜰폰 요금제 TOP';
        $type = $instance['type'] ?? 'lowest';
        $network = $instance['network'] ?? 'all';
        $limit = $instance['limit'] ?? '5';
        $theme = $instance['theme'] ?? 'light';
        $width = $instance['width'] ?? '100%';
        $height = $instance['height'] ?? '380';
        ?>

        <p>
            <label>제목</label>
            <input class="widefat"
                   name="<?php echo esc_attr($this->get_field_name('title')); ?>"
                   type="text"
                   value="<?php echo esc_attr($title); ?>">
        </p>

        <p>
            <label>위젯 종류</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('type')); ?>">
                <option value="lowest" <?php selected($type, 'lowest'); ?>>최저가 TOP</option>
                <option value="lifetime" <?php selected($type, 'lifetime'); ?>>평생할인 TOP</option>
                <option value="zero" <?php selected($type, 'zero'); ?>>100원 이하 요금제 TOP</option>
                <option value="unlimited" <?php selected($type, 'unlimited'); ?>>데이터무제한 TOP</option>
                <option value="data_10gb" <?php selected($type, 'data_10gb'); ?>>10GB 이상 TOP</option>
                <option value="parents" <?php selected($type, 'parents'); ?>>부모님 추천 TOP</option>
                <option value="students" <?php selected($type, 'students'); ?>>학생 추천 TOP</option>
                <option value="lifetime_qos" <?php selected($type, 'lifetime_qos'); ?>>평생요금제 + QoS</option>
            </select>
        </p>

        <p>
            <label>망 선택</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('network')); ?>">
                <option value="all" <?php selected($network, 'all'); ?>>전체</option>
                <option value="skt" <?php selected($network, 'skt'); ?>>SKT망</option>
                <option value="kt" <?php selected($network, 'kt'); ?>>KT망</option>
                <option value="lgu" <?php selected($network, 'lgu'); ?>>LGU+망</option>
            </select>
        </p>

        <p>
            <label>표시 개수</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('limit')); ?>">
                <option value="3" <?php selected($limit, '3'); ?>>3개</option>
                <option value="5" <?php selected($limit, '5'); ?>>5개</option>
                <option value="10" <?php selected($limit, '10'); ?>>10개</option>
            </select>
        </p>

        <p>
            <label>테마</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('theme')); ?>">
                <option value="light" <?php selected($theme, 'light'); ?>>라이트</option>
                <option value="dark" <?php selected($theme, 'dark'); ?>>다크</option>
            </select>
        </p>

        <p>
            <label>가로폭</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('width')); ?>">
                <option value="100%" <?php selected($width, '100%'); ?>>반응형 100%</option>
                <option value="320" <?php selected($width, '320'); ?>>좁은형 320px</option>
                <option value="360" <?php selected($width, '360'); ?>>모바일형 360px</option>
                <option value="480" <?php selected($width, '480'); ?>>기본형 480px</option>
                <option value="640" <?php selected($width, '640'); ?>>넓은형 640px</option>
            </select>
        </p>

        <p>
            <label>세로높이</label>
            <select class="widefat" name="<?php echo esc_attr($this->get_field_name('height')); ?>">
                <option value="320" <?php selected($height, '320'); ?>>320px</option>
                <option value="380" <?php selected($height, '380'); ?>>380px</option>
                <option value="500" <?php selected($height, '500'); ?>>500px</option>
                <option value="600" <?php selected($height, '600'); ?>>600px</option>
            </select>
        </p>

        <?php
    }

    public function update($new_instance, $old_instance) {
        return [
            'title' => sanitize_text_field($new_instance['title'] ?? ''),
            'type' => sanitize_text_field($new_instance['type'] ?? 'lowest'),
            'network' => sanitize_text_field($new_instance['network'] ?? 'all'),
            'limit' => sanitize_text_field($new_instance['limit'] ?? '5'),
            'theme' => sanitize_text_field($new_instance['theme'] ?? 'light'),
            'width' => sanitize_text_field($new_instance['width'] ?? '100%'),
            'height' => sanitize_text_field($new_instance['height'] ?? '380'),
        ];
    }
}

function plan_apthow_register_sidebar_widget() {
    register_widget('Plan_Apthow_Widget');
}
add_action('widgets_init', 'plan_apthow_register_sidebar_widget');

/**
 * 플러그인 목록에 설정 링크 추가
 */
add_filter(
    'plugin_action_links_' . plugin_basename(__FILE__),
    function ($links) {

        $settings_link =
            '<a href="' .
            admin_url('options-general.php?page=plan-apthow-widget') .
            '">설정</a>';

        array_unshift($links, $settings_link);

        return $links;
    }
);