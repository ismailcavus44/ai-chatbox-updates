<?php
/**
 * Plugin Name: AI Chatbox
 * Plugin URI: https://example.com/ai-chatbox
 * Description: Yapay zeka destekli modern chatbox eklentisi
 * Version: 1.0.0
 * Author: İsmail Çavuş
 * License: GPL v2 or later
 * Text Domain: ai-chatbox
 * Update URI: https://github.com/kriptobekir/ai-chatbox-updates
 */

// Güvenlik kontrolü
if (!defined('ABSPATH')) {
    exit;
}

// Eklenti sınıfı
class AI_Chatbox {
    
    private $github_repo = 'kriptobekir/ai-chatbox-updates';
    private $plugin_slug = 'ai-chatbox';
    private $current_version = '1.0.0';
    
    public function __construct() {
        add_action('init', array($this, 'init'));
        add_action('wp_enqueue_scripts', array($this, 'enqueue_scripts'));
        add_action('wp_footer', array($this, 'render_chatbox'));

        add_action('admin_menu', array($this, 'admin_menu'));
        add_action('wp_ajax_ai_chatbox_send', array($this, 'handle_chat'));
        add_action('wp_ajax_nopriv_ai_chatbox_send', array($this, 'handle_chat'));
        add_action('plugins_loaded', array($this, 'load_textdomain'));
        register_activation_hook(__FILE__, array($this, 'activate'));
        
        // Otomatik güncelleme sistemi
        add_filter('pre_set_site_transient_update_plugins', array($this, 'check_for_updates'));
        add_filter('plugins_api', array($this, 'plugin_info'), 10, 3);
        add_action('admin_notices', array($this, 'update_notice'));
    }
    
    // Otomatik güncelleme kontrolü
    public function check_for_updates($transient) {
        if (empty($transient->checked)) {
            return $transient;
        }
        
        $plugin_file = plugin_basename(__FILE__);
        $plugin_data = get_plugin_data(__FILE__);
        
        // GitHub'dan güncelleme bilgilerini al
        $update_info = $this->get_github_update_info();
        
        if ($update_info && version_compare($update_info['version'], $this->current_version, '>')) {
            $transient->response[$plugin_file] = (object) array(
                'slug' => $this->plugin_slug,
                'new_version' => $update_info['version'],
                'url' => $update_info['url'],
                'package' => $update_info['download_url'],
                'requires' => '5.0',
                'requires_php' => '7.4',
                'tested' => '6.4',
                'last_updated' => $update_info['last_updated'],
                'sections' => array(
                    'description' => $update_info['description'],
                    'changelog' => $update_info['changelog']
                )
            );
        }
        
        return $transient;
    }
    
    // GitHub'dan güncelleme bilgilerini al
    private function get_github_update_info() {
        $cache_key = 'ai_chatbox_update_info';
        $cached_info = get_transient($cache_key);
        
        if ($cached_info !== false) {
            return $cached_info;
        }
        
        $api_url = "https://api.github.com/repos/{$this->github_repo}/releases/latest";
        
        $response = wp_remote_get($api_url, array(
            'timeout' => 15,
            'headers' => array(
                'User-Agent' => 'WordPress/AI-Chatbox-Plugin'
            )
        ));
        
        if (is_wp_error($response)) {
            return false;
        }
        
        $body = wp_remote_retrieve_body($response);
        $data = json_decode($body, true);
        
        if (!$data || !isset($data['tag_name'])) {
            return false;
        }
        
        $update_info = array(
            'version' => ltrim($data['tag_name'], 'v'),
            'url' => $data['html_url'],
            'download_url' => $data['zipball_url'],
            'last_updated' => $data['published_at'],
            'description' => $data['body'],
            'changelog' => $data['body']
        );
        
        // 6 saat cache'le
        set_transient($cache_key, $update_info, 6 * HOUR_IN_SECONDS);
        
        return $update_info;
    }
    
    // Plugin bilgilerini sağla
    public function plugin_info($result, $action, $args) {
        if ($action !== 'plugin_information') {
            return $result;
        }
        
        if (!isset($args->slug) || $args->slug !== $this->plugin_slug) {
            return $result;
        }
        
        $update_info = $this->get_github_update_info();
        
        if (!$update_info) {
            return $result;
        }
        
        $result = new stdClass();
        $result->name = 'AI Chatbox';
        $result->slug = $this->plugin_slug;
        $result->version = $update_info['version'];
        $result->last_updated = $update_info['last_updated'];
        $result->download_link = $update_info['download_url'];
        $result->sections = array(
            'description' => $update_info['description'],
            'changelog' => $update_info['changelog']
        );
        
        return $result;
    }
    
    // Güncelleme bildirimi
    public function update_notice() {
        $update_info = $this->get_github_update_info();
        
        if ($update_info && version_compare($update_info['version'], $this->current_version, '>')) {
            $plugin_file = plugin_basename(__FILE__);
            $update_url = wp_nonce_url(
                admin_url("update.php?action=upgrade-plugin&plugin={$plugin_file}"),
                "upgrade-plugin_{$plugin_file}"
            );
            
            echo '<div class="notice notice-warning is-dismissible">';
            echo '<p><strong>AI Chatbox</strong> için yeni bir güncelleme mevcut! ';
            echo '<a href="' . esc_url($update_url) . '">Güncelle</a> ';
            echo 'veya <a href="' . admin_url('plugins.php?page=ai-chatbox') . '">ayarları görüntüle</a>.</p>';
            echo '</div>';
        }
    }
    
    public function init() {
        load_plugin_textdomain('ai-chatbox', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    
    public function activate() {
        // Varsayılan ayarları kaydet
        $default_settings = array(
            'language' => 'tr_TR',
            'ai_provider' => 'openai',
            'api_key' => '',
            'custom_prompt' => 'Sen yardımcı bir asistansın. Kullanıcıya nazik ve bilgilendirici cevaplar ver.',
            'chatbox_title' => 'AI Asistan',
            'chatbox_position' => 'right',
            'chatbox_color' => '#3b82f6',
            'button_icon' => 'chat',
            'button_text_color' => '#ffffff',
            'button_bg_color' => '#3b82f6',
            'button_hover_color' => '#2563eb',
            'button_size' => 'medium',
            'button_shape' => 'rounded',
            'chatbox_bottom_position' => '20px',
            'welcome_message' => 'Merhaba! Size nasıl yardımcı olabilirim?',
            'ai_avatar' => '',
            'user_avatar' => '',
            'enabled' => true
        );
        
        add_option('ai_chatbox_settings', $default_settings);
    }
    
    public function admin_menu() {
        add_menu_page(
            'AI Chatbox',
            'AI Chatbox',
            'manage_options',
            'ai-chatbox',
            array($this, 'admin_page'),
            'dashicons-format-chat',
            30
        );
    }
    
    public function admin_page() {
        if (isset($_POST['submit'])) {
            $this->save_settings();
        }
        
        // Enqueue media uploader
        wp_enqueue_media();
        
        $settings = get_option('ai_chatbox_settings');
        include plugin_dir_path(__FILE__) . 'admin/admin-page.php';
    }
    
    private function save_settings() {
        $settings = array(
            'language' => sanitize_text_field($_POST['language']),
            'ai_provider' => sanitize_text_field($_POST['ai_provider']),
            'api_key' => sanitize_text_field($_POST['api_key']),
            'custom_prompt' => sanitize_textarea_field($_POST['custom_prompt']),
            'chatbox_title' => sanitize_text_field($_POST['chatbox_title']),
            'chatbox_position' => sanitize_text_field($_POST['chatbox_position']),
            'chatbox_color' => sanitize_hex_color($_POST['chatbox_color']),
            'button_icon' => sanitize_text_field($_POST['button_icon']),
            'button_text_color' => sanitize_hex_color($_POST['button_text_color']),
            'button_bg_color' => sanitize_hex_color($_POST['button_bg_color']),
            'button_hover_color' => sanitize_hex_color($_POST['button_hover_color']),
            'button_size' => sanitize_text_field($_POST['button_size']),
            'button_shape' => sanitize_text_field($_POST['button_shape']),
            'chatbox_bottom_position' => sanitize_text_field($_POST['chatbox_bottom_position']),
            'welcome_message' => sanitize_textarea_field($_POST['welcome_message']),
            'ai_avatar' => esc_url_raw($_POST['ai_avatar']),
            'user_avatar' => esc_url_raw($_POST['user_avatar']),
            'enabled' => isset($_POST['enabled']) ? true : false
        );
        
        update_option('ai_chatbox_settings', $settings);
        echo '<div class="notice notice-success"><p>Ayarlar kaydedildi!</p></div>';
    }
    
    public function enqueue_scripts() {
        $settings = get_option('ai_chatbox_settings');
        
        if (!$settings['enabled']) {
            return;
        }
        
        wp_enqueue_style('ai-chatbox-style', plugin_dir_url(__FILE__) . 'assets/css/chatbox.css', array(), '1.0.0');
        wp_enqueue_script('ai-chatbox-script', plugin_dir_url(__FILE__) . 'assets/js/chatbox.js', array('jquery'), '1.0.0', true);
        
        wp_localize_script('ai-chatbox-script', 'ai_chatbox_ajax', array(
            'ajax_url' => admin_url('admin-ajax.php'),
            'nonce' => wp_create_nonce('ai_chatbox_nonce'),
            'settings' => $settings
        ));
        
        // Add custom CSS for button styling
        $custom_css = $this->generate_custom_css($settings);
        wp_add_inline_style('ai-chatbox-style', $custom_css);
    }
    
    public function render_chatbox() {
        $settings = get_option('ai_chatbox_settings');
        
        if (!$settings['enabled']) {
            return;
        }
        
        include plugin_dir_path(__FILE__) . 'templates/chatbox.php';
    }
    
    public function handle_chat() {
        check_ajax_referer('ai_chatbox_nonce', 'nonce');
        
        $message = sanitize_textarea_field($_POST['message']);
        $settings = get_option('ai_chatbox_settings');
        
        if (empty($message)) {
            wp_die('Mesaj boş olamaz');
        }
        
        if (empty($settings['api_key'])) {
            wp_send_json_error('API anahtarı yapılandırılmamış');
            return;
        }
        
        $response = $this->get_ai_response($message, $settings);
        
        wp_send_json_success(array(
            'response' => $response,
            'timestamp' => current_time('mysql')
        ));
    }
    
    private function get_ai_response($message, $settings) {
        $api_key = $settings['api_key'];
        $provider = $settings['ai_provider'];
        $custom_prompt = $settings['custom_prompt'];
        
        if (empty($api_key)) {
            return 'API anahtarı yapılandırılmamış. Lütfen admin panelinden ayarları kontrol edin.';
        }
        
        $full_prompt = $custom_prompt . "\n\nKullanıcı: " . $message . "\n\nAsistan:";
        
        switch ($provider) {
            case 'openai':
                return $this->call_openai_api($api_key, $full_prompt);
            case 'anthropic':
                return $this->call_anthropic_api($api_key, $full_prompt);
            case 'google':
                return $this->call_google_api($api_key, $full_prompt);
            case 'huggingface':
                return $this->call_huggingface_api($api_key, $full_prompt);
            default:
                return 'Desteklenmeyen AI sağlayıcısı.';
        }
    }
    
    private function call_openai_api($api_key, $prompt) {
        $url = 'https://api.openai.com/v1/chat/completions';
        
        $body = array(
            'model' => 'gpt-3.5-turbo',
            'messages' => array(
                array('role' => 'system', 'content' => 'Sen yardımcı bir asistansın.'),
                array('role' => 'user', 'content' => $prompt)
            ),
            'max_tokens' => 500,
            'temperature' => 0.7
        );
        
        $response = wp_remote_post($url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($body),
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            return 'API hatası: ' . $response->get_error_message();
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['choices'][0]['message']['content'])) {
            return $body['choices'][0]['message']['content'];
        }
        
        if (isset($body['error'])) {
            return 'API Hatası: ' . $body['error']['message'];
        }
        
        return 'API yanıtı alınamadı.';
    }
    
    private function call_anthropic_api($api_key, $prompt) {
        $url = 'https://api.anthropic.com/v1/messages';
        
        $body = array(
            'model' => 'claude-3-sonnet-20240229',
            'max_tokens' => 500,
            'messages' => array(
                array('role' => 'user', 'content' => $prompt)
            )
        );
        
        $response = wp_remote_post($url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json',
                'anthropic-version' => '2023-06-01'
            ),
            'body' => json_encode($body),
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            return 'API hatası: ' . $response->get_error_message();
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['content'][0]['text'])) {
            return $body['content'][0]['text'];
        }
        
        return 'API yanıtı alınamadı.';
    }
    
    private function call_google_api($api_key, $prompt) {
        $url = 'https://generativelanguage.googleapis.com/v1beta/models/gemini-pro:generateContent?key=' . $api_key;
        
        $body = array(
            'contents' => array(
                array(
                    'parts' => array(
                        array('text' => $prompt)
                    )
                )
            ),
            'generationConfig' => array(
                'maxOutputTokens' => 500,
                'temperature' => 0.7
            )
        );
        
        $response = wp_remote_post($url, array(
            'headers' => array(
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($body),
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            return 'API hatası: ' . $response->get_error_message();
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body['candidates'][0]['content']['parts'][0]['text'])) {
            return $body['candidates'][0]['content']['parts'][0]['text'];
        }
        
        return 'API yanıtı alınamadı.';
    }
    
    private function call_huggingface_api($api_key, $prompt) {
        $url = 'https://api-inference.huggingface.co/models/gpt2';
        
        $body = array(
            'inputs' => $prompt
        );
        
        $response = wp_remote_post($url, array(
            'headers' => array(
                'Authorization' => 'Bearer ' . $api_key,
                'Content-Type' => 'application/json'
            ),
            'body' => json_encode($body),
            'timeout' => 30
        ));
        
        if (is_wp_error($response)) {
            return 'API hatası: ' . $response->get_error_message();
        }
        
        $body = json_decode(wp_remote_retrieve_body($response), true);
        
        if (isset($body[0]['generated_text'])) {
            return $body[0]['generated_text'];
        }
        
        if (isset($body['error'])) {
            return 'API Hatası: ' . $body['error'];
        }
        
        // Debug için response'u kontrol et
        if (is_array($body) && !empty($body)) {
            return 'Debug: ' . json_encode($body);
        }
        
        return 'API yanıtı alınamadı.';
    }
    
    private function generate_custom_css($settings) {
        $css = "
        .ai-chatbox {
            bottom: {$settings['chatbox_bottom_position']} !important;
        }
        
        .ai-chatbox-toggle {
            background: {$settings['button_bg_color']} !important;
            color: {$settings['button_text_color']} !important;
        }
        
        .ai-chatbox-toggle:hover {
            background: {$settings['button_hover_color']} !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-size-small {
            padding: 8px 12px !important;
            font-size: 12px !important;
            min-width: 100px !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-size-medium {
            padding: 12px 16px !important;
            font-size: 14px !important;
            min-width: 140px !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-size-large {
            padding: 16px 20px !important;
            font-size: 16px !important;
            min-width: 180px !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-shape-rounded {
            border-radius: 50px !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-shape-square {
            border-radius: 8px !important;
        }
        
        .ai-chatbox-toggle.ai-chatbox-shape-pill {
            border-radius: 100px !important;
        }
        ";
        
        return $css;
    }
    
    public function get_button_icon($icon_type) {
        $icons = array(
            'chat' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 2H4C2.9 2 2 2.9 2 4V22L6 18H20C21.1 18 22 17.1 22 16V4C22 2.9 21.1 2 20 2ZM20 16H6L4 18V4H20V16Z" fill="currentColor"/>
                <path d="M7 9H17V11H7V9ZM7 12H13V14H7V12Z" fill="currentColor"/>
            </svg>',
            'message' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M20 4H4C2.9 4 2 4.9 2 6V18L6 14H20C21.1 14 22 13.1 22 12V6C22 4.9 21.1 4 20 4ZM20 12H6L4 14V6H20V12Z" fill="currentColor"/>
            </svg>',
            'support' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
            </svg>',
            'help' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 19H11V17H13V19ZM15.07 11.25L14.17 12.17C13.45 12.9 13 13.5 13 15H11V14.5C11 13.4 11.45 12.4 12.17 11.67L13.41 10.41C13.78 10.04 14 9.55 14 9C14 7.9 13.1 7 12 7C10.9 7 10 7.9 10 9H8C8 6.79 9.79 5 12 5C14.21 5 16 6.79 16 9C16 9.88 15.64 10.68 15.07 11.25Z" fill="currentColor"/>
            </svg>',
            'robot' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM16 15H8V13H16V15ZM16 11H8V9H16V11Z" fill="currentColor"/>
            </svg>',
            'brain' => '<svg width="24" height="24" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM12 20C7.59 20 4 16.41 4 12C4 7.59 7.59 4 12 4C16.41 4 20 7.59 20 12C20 16.41 16.41 20 12 20ZM12 6C9.79 6 8 7.79 8 10C8 12.21 9.79 14 12 14C14.21 14 16 12.21 16 10C16 7.79 14.21 6 12 6ZM12 12C10.9 12 10 11.1 10 10C10 8.9 10.9 8 12 8C13.1 8 14 8.9 14 10C14 11.1 13.1 12 12 12Z" fill="currentColor"/>
            </svg>'
        );
        
        return isset($icons[$icon_type]) ? $icons[$icon_type] : $icons['chat'];
    }
    
    // Global function for template access
    public static function get_button_icon_html($icon_type) {
        $instance = new self();
        return $instance->get_button_icon($icon_type);
    }
    
    // Load textdomain for translations
    public function load_textdomain() {
        load_plugin_textdomain('ai-chatbox', false, dirname(plugin_basename(__FILE__)) . '/languages');
    }
    

}

// Eklentiyi başlat
new AI_Chatbox(); 