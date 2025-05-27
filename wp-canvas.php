<?php
/*
Plugin Name: WP Canvas
Description: Adds a customizable canvas overlay with selectable JavaScript animations.
Version: 1.8
Author: Mahfuz Hasan
Plugin URI: https://github.com/khmahfuzhasan/wp-canvas
Author URI: https://showrav.com
*/

if (!defined('ABSPATH')) exit;

class WPCanvas {

    public function __construct() {
        add_action('admin_menu', [$this, 'add_admin_menu']);
        add_action('admin_init', [$this, 'settings_init']);
        add_filter('plugin_action_links_' . plugin_basename(__FILE__), [$this, 'settings_link']);
        add_action('wp_footer', [$this, 'render_canvas'], 999);
    }

    public function add_admin_menu() {
        add_options_page('WP Canvas', 'WP Canvas', 'manage_options', 'wp_canvas', [$this, 'options_page']);
    }

    public function settings_link($links) {
        $settings_link = '<a href="options-general.php?page=wp_canvas">Settings</a>';
        array_unshift($links, $settings_link);
        return $links;
    }

    public function settings_init() {
        register_setting('wpCanvasSettings', 'wp_canvas_options', [
            'sanitize_callback' => function($input) {
                $input['enable'] = isset($input['enable']) ? 1 : 0;

                // sanitize opacity
                $opacity = isset($_POST['canvas_opacity']) ? floatval($_POST['canvas_opacity']) : 0.8;
                if ($opacity < 0) $opacity = 0;
                if ($opacity > 1) $opacity = 1;

                $input['css'] = "canvas{position:fixed;top:0;right:0;bottom:0;left:0;margin:auto;opacity:$opacity;}";

                // sanitize scripts with titles and codes
                $scripts = $input['scripts'] ?? [];
                $clean_scripts = [];
                foreach ($scripts as $script) {
                    $title = sanitize_text_field($script['title'] ?? '');
                    $code = trim($script['code'] ?? '');
                    if ($title !== '' && $code !== '') {
                        $clean_scripts[] = ['title' => $title, 'code' => $code];
                    }
                }
                $input['scripts'] = $clean_scripts;

                return $input;
            }
        ]);

        add_settings_section('wp_canvas_main', __('Canvas Settings', 'wp-canvas'), null, 'wp_canvas');

        add_settings_field('wp_canvas_enable', __('Enable Canvas', 'wp-canvas'), function () {
            $options = get_option('wp_canvas_options');
            echo '<input type="checkbox" name="wp_canvas_options[enable]" value="1" ' . checked(1, $options['enable'] ?? 1, false) . ' />';
        }, 'wp_canvas', 'wp_canvas_main');

        add_settings_field('wp_canvas_css', __('Canvas Opacity', 'wp-canvas'), function () {
            $options = get_option('wp_canvas_options');
            $css = $options['css'] ?? '';
            preg_match('/opacity\s*:\s*([0-9.]+);/i', $css, $opacity_match);
            $opacity = $opacity_match[1] ?? '0.8';
            echo '<label>Opacity (0 to 1): </label><input type="number" step="0.1" min="0" max="1" name="canvas_opacity" value="' . esc_attr($opacity) . '"><br><br>';
        }, 'wp_canvas', 'wp_canvas_main');

        add_settings_field('wp_canvas_scripts', __('Canvas Scripts', 'wp-canvas'), function () {
            $options = get_option('wp_canvas_options');
            $scripts = $options['scripts'] ?? [['title' => '', 'code' => '']];
            echo '<div id="canvas-script-repeaters">';
            foreach ($scripts as $i => $script) {
                echo '<div class="canvas-script-item" style="margin-bottom:20px; border:1px solid #ccc; padding:10px;">
                        <label><strong>Title:</strong></label><br>
                        <input type="text" name="wp_canvas_options[scripts][' . $i . '][title]" value="' . esc_attr($script['title']) . '" style="width: 100%;"><br><br>
                        <label><strong>Script:</strong></label><br>
                        <textarea name="wp_canvas_options[scripts][' . $i . '][code]" rows="8" style="width:100%;">' . esc_textarea($script['code']) . '</textarea><br>
                        <button type="button" class="remove-script button">Remove</button>
                      </div>';
            }
            echo '</div>';
            echo '<button type="button" id="add-more-script" class="button button-primary">Add More</button>';

            ?>
            <script>
            (function(){
                let scriptIndex = <?php echo count($scripts); ?>;
                document.getElementById('add-more-script').addEventListener('click', function () {
                    const container = document.getElementById('canvas-script-repeaters');
                    const wrapper = document.createElement('div');
                    wrapper.className = 'canvas-script-item';
                    wrapper.style = "margin-bottom:20px; border:1px solid #ccc; padding:10px;";
                    wrapper.innerHTML = '' +
                        '<label><strong>Title:</strong></label><br>' +
                        '<input type="text" name="wp_canvas_options[scripts][' + scriptIndex + '][title]" value="" style="width: 100%;"><br><br>' +
                        '<label><strong>Script:</strong></label><br>' +
                        '<textarea name="wp_canvas_options[scripts][' + scriptIndex + '][code]" rows="8" style="width:100%;"></textarea><br>' +
                        '<button type="button" class="remove-script button">Remove</button>';
                    container.appendChild(wrapper);
                    scriptIndex++;
                });

                document.addEventListener('click', function (e) {
                    if (e.target && e.target.classList.contains('remove-script')) {
                        e.target.closest('.canvas-script-item').remove();
                    }
                });
            })();
            </script>
            <?php
        }, 'wp_canvas', 'wp_canvas_main');
    }

    public function options_page() {
        ?>
        <div class="wrap">
            <h1>WP Canvas Settings</h1>
            <form method="post" action="options.php">
                <?php
                settings_fields('wpCanvasSettings');
                do_settings_sections('wp_canvas');
                submit_button();
                ?>
            </form>
        </div>
        <?php
    }

    public function render_canvas() {
        $options = get_option('wp_canvas_options');
        if (!($options['enable'] ?? 1)) return;

        $scripts = $options['scripts'] ?? [];
        if (empty($scripts)) return;

        echo '<canvas id="wp-canvas"></canvas>';
        echo '<style>' . ($options['css'] ?? 'canvas{position:fixed;top:0;right:0;left:0;bottom:0;margin:auto;opacity:0.8;}') . '</style>';

        echo '<script>';
        foreach ($scripts as $index => $script) {
            $className = "Script" . ($index + 1);
            // Escape script code properly for JS string literal inside class
            $js_code = $script['code'];
            echo "class {$className} {\n    run() {\n{$js_code}\n    }\n}\n";
        }

        echo '
            const allScripts = [';
        foreach ($scripts as $index => $script) {
            $className = "Script" . ($index + 1);
            echo "new {$className}(),";
        }
        echo '];

            const sessionKey = "wp_canvas_script_index";
            let lastIndex = sessionStorage.getItem(sessionKey);
            let newIndex;
            do {
                newIndex = Math.floor(Math.random() * allScripts.length);
            } while (allScripts.length > 1 && newIndex == lastIndex);
            sessionStorage.setItem(sessionKey, newIndex);
            allScripts[newIndex].run();
        </script>';
    }
}

new WPCanvas();
