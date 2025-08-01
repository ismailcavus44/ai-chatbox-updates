<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div class="wrap">
    <h1><?php _e('AI Chatbox Settings', 'ai-chatbox'); ?></h1>
    
    <form method="post" action="">
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="language"><?php _e('Language', 'ai-chatbox'); ?></label>
                </th>
                <td>
                    <select id="language" name="language">
                        <option value="tr_TR" <?php selected($settings['language'], 'tr_TR'); ?>><?php _e('Turkish', 'ai-chatbox'); ?></option>
                        <option value="en_US" <?php selected($settings['language'], 'en_US'); ?>><?php _e('English', 'ai-chatbox'); ?></option>
                        <option value="de_DE" <?php selected($settings['language'], 'de_DE'); ?>><?php _e('German', 'ai-chatbox'); ?></option>
                        <option value="fr_FR" <?php selected($settings['language'], 'fr_FR'); ?>><?php _e('French', 'ai-chatbox'); ?></option>
                        <option value="es_ES" <?php selected($settings['language'], 'es_ES'); ?>><?php _e('Spanish', 'ai-chatbox'); ?></option>
                    </select>
                    <p class="description"><?php _e('Select the language for the admin panel and chatbox.', 'ai-chatbox'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="enabled"><?php _e('Enable Plugin', 'ai-chatbox'); ?></label>
                </th>
                <td>
                    <input type="checkbox" id="enabled" name="enabled" value="1" <?php checked($settings['enabled'], true); ?>>
                    <p class="description"><?php _e('Enable the chatbox on your website.', 'ai-chatbox'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="ai_provider"><?php _e('AI Provider', 'ai-chatbox'); ?></label>
                </th>
                <td>
                    <select id="ai_provider" name="ai_provider">
                        <option value="openai" <?php selected($settings['ai_provider'], 'openai'); ?>><?php _e('OpenAI', 'ai-chatbox'); ?> (GPT)</option>
                        <option value="anthropic" <?php selected($settings['ai_provider'], 'anthropic'); ?>><?php _e('Anthropic', 'ai-chatbox'); ?> (Claude)</option>
                        <option value="google" <?php selected($settings['ai_provider'], 'google'); ?>><?php _e('Google', 'ai-chatbox'); ?> (Gemini)</option>
                        <option value="huggingface" <?php selected($settings['ai_provider'], 'huggingface'); ?>><?php _e('Hugging Face', 'ai-chatbox'); ?> (Ücretsiz)</option>
                    </select>
                    <p class="description"><?php _e('Select which AI provider you want to use.', 'ai-chatbox'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="api_key"><?php _e('API Key', 'ai-chatbox'); ?></label>
                </th>
                <td>
                    <input type="password" id="api_key" name="api_key" value="<?php echo esc_attr($settings['api_key']); ?>" class="regular-text">
                    <p class="description"><?php _e('Enter the API key for your selected AI provider.', 'ai-chatbox'); ?></p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="custom_prompt">Özel Prompt</label>
                </th>
                <td>
                    <textarea id="custom_prompt" name="custom_prompt" rows="5" cols="50" class="large-text"><?php echo esc_textarea($settings['custom_prompt']); ?></textarea>
                    <p class="description">AI'nın nasıl davranması gerektiğini belirleyen özel prompt. Sektörünüze uygun şekilde özelleştirin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="chatbox_title">Chatbox Başlığı</label>
                </th>
                <td>
                    <input type="text" id="chatbox_title" name="chatbox_title" value="<?php echo esc_attr($settings['chatbox_title']); ?>" class="regular-text">
                    <p class="description">Chatbox'ın başlığını belirleyin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="chatbox_position">Chatbox Konumu</label>
                </th>
                <td>
                    <select id="chatbox_position" name="chatbox_position">
                        <option value="right" <?php selected($settings['chatbox_position'], 'right'); ?>>Sağ Alt</option>
                        <option value="left" <?php selected($settings['chatbox_position'], 'left'); ?>>Sol Alt</option>
                    </select>
                    <p class="description">Chatbox'ın sayfada nerede görüneceğini seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="chatbox_color">Chatbox Rengi</label>
                </th>
                <td>
                    <input type="color" id="chatbox_color" name="chatbox_color" value="<?php echo esc_attr($settings['chatbox_color']); ?>">
                    <p class="description">Chatbox'ın ana rengini seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="chatbox_bottom_position">Chatbox Alt Pozisyonu</label>
                </th>
                <td>
                    <input type="text" id="chatbox_bottom_position" name="chatbox_bottom_position" value="<?php echo esc_attr($settings['chatbox_bottom_position']); ?>" class="regular-text">
                    <p class="description">Chatbox'ın alt kenardan uzaklığını belirleyin (örn: 20px, 50px, 100px).</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="welcome_message">Karşılama Mesajı</label>
                </th>
                <td>
                    <textarea id="welcome_message" name="welcome_message" rows="3" cols="50" class="large-text"><?php echo esc_textarea($settings['welcome_message']); ?></textarea>
                    <p class="description">Chatbox açıldığında görünecek ilk mesajı yazın.</p>
                </td>
            </tr>
        </table>
        
        <h2>Profil Fotoğrafları</h2>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="ai_avatar">AI Asistan Profil Fotoğrafı</label>
                </th>
                <td>
                    <input type="url" id="ai_avatar" name="ai_avatar" value="<?php echo esc_url($settings['ai_avatar']); ?>" class="regular-text">
                    <button type="button" class="button" id="ai_avatar_button">Fotoğraf Seç</button>
                    <p class="description">AI asistanın profil fotoğrafının URL'sini girin veya fotoğraf seçin.</p>
                    <?php if (!empty($settings['ai_avatar'])): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo esc_url($settings['ai_avatar']); ?>" alt="AI Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="user_avatar">Kullanıcı Profil Fotoğrafı</label>
                </th>
                <td>
                    <input type="url" id="user_avatar" name="user_avatar" value="<?php echo esc_url($settings['user_avatar']); ?>" class="regular-text">
                    <button type="button" class="button" id="user_avatar_button">Fotoğraf Seç</button>
                    <p class="description">Kullanıcının profil fotoğrafının URL'sini girin veya fotoğraf seçin.</p>
                    <?php if (!empty($settings['user_avatar'])): ?>
                        <div style="margin-top: 10px;">
                            <img src="<?php echo esc_url($settings['user_avatar']); ?>" alt="User Avatar" style="width: 50px; height: 50px; border-radius: 50%; object-fit: cover;">
                        </div>
                    <?php endif; ?>
                </td>
            </tr>
        </table>
        
        <h2>Buton Tasarım Ayarları</h2>
        <table class="form-table">
            <tr>
                <th scope="row">
                    <label for="button_icon">Buton İkonu</label>
                </th>
                <td>
                    <select id="button_icon" name="button_icon">
                        <option value="chat" <?php selected($settings['button_icon'], 'chat'); ?>>💬 Chat</option>
                        <option value="message" <?php selected($settings['button_icon'], 'message'); ?>>📝 Mesaj</option>
                        <option value="support" <?php selected($settings['button_icon'], 'support'); ?>>🛟 Destek</option>
                        <option value="help" <?php selected($settings['button_icon'], 'help'); ?>>❓ Yardım</option>
                        <option value="robot" <?php selected($settings['button_icon'], 'robot'); ?>>🤖 Robot</option>
                        <option value="brain" <?php selected($settings['button_icon'], 'brain'); ?>>🧠 AI</option>
                        <option value="none" <?php selected($settings['button_icon'], 'none'); ?>>İkon Yok</option>
                    </select>
                    <p class="description">Buton üzerinde görünecek ikonu seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="button_bg_color">Buton Arka Plan Rengi</label>
                </th>
                <td>
                    <input type="color" id="button_bg_color" name="button_bg_color" value="<?php echo esc_attr($settings['button_bg_color']); ?>">
                    <p class="description">Butonun arka plan rengini seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="button_text_color">Buton Yazı Rengi</label>
                </th>
                <td>
                    <input type="color" id="button_text_color" name="button_text_color" value="<?php echo esc_attr($settings['button_text_color']); ?>">
                    <p class="description">Buton yazısının rengini seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="button_hover_color">Hover Rengi</label>
                </th>
                <td>
                    <input type="color" id="button_hover_color" name="button_hover_color" value="<?php echo esc_attr($settings['button_hover_color']); ?>">
                    <p class="description">Buton üzerine gelindiğinde görünecek rengi seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="button_size">Buton Boyutu</label>
                </th>
                <td>
                    <select id="button_size" name="button_size">
                        <option value="small" <?php selected($settings['button_size'], 'small'); ?>>Küçük</option>
                        <option value="medium" <?php selected($settings['button_size'], 'medium'); ?>>Orta</option>
                        <option value="large" <?php selected($settings['button_size'], 'large'); ?>>Büyük</option>
                    </select>
                    <p class="description">Butonun boyutunu seçin.</p>
                </td>
            </tr>
            
            <tr>
                <th scope="row">
                    <label for="button_shape">Buton Şekli</label>
                </th>
                <td>
                    <select id="button_shape" name="button_shape">
                        <option value="rounded" <?php selected($settings['button_shape'], 'rounded'); ?>>Yuvarlak</option>
                        <option value="square" <?php selected($settings['button_shape'], 'square'); ?>>Kare</option>
                        <option value="pill" <?php selected($settings['button_shape'], 'pill'); ?>>Hap</option>
                    </select>
                    <p class="description">Butonun şeklini seçin.</p>
                </td>
            </tr>
        </table>
        
        <?php submit_button(__('Save Settings', 'ai-chatbox')); ?>
    </form>
    
    <script>
    jQuery(document).ready(function($) {
        // AI Avatar button
        $('#ai_avatar_button').click(function(e) {
            e.preventDefault();
            var image = wp.media({
                title: 'AI Asistan Profil Fotoğrafı Seç',
                multiple: false
            }).open().on('select', function() {
                var uploaded_image = image.state().get('selection').first();
                var image_url = uploaded_image.toJSON().url;
                $('#ai_avatar').val(image_url);
            });
        });
        
        // User Avatar button
        $('#user_avatar_button').click(function(e) {
            e.preventDefault();
            var image = wp.media({
                title: 'Kullanıcı Profil Fotoğrafı Seç',
                multiple: false
            }).open().on('select', function() {
                var uploaded_image = image.state().get('selection').first();
                var image_url = uploaded_image.toJSON().url;
                $('#user_avatar').val(image_url);
            });
        });
    });
    </script>
    
    <div class="card" style="max-width: 600px; margin-top: 20px;">
        <h2>Kullanım Talimatları</h2>
        <ol>
            <li><strong>AI Sağlayıcısı Seçin:</strong> OpenAI, Anthropic veya Google'dan birini seçin.</li>
            <li><strong>API Anahtarı Alın:</strong> Seçtiğiniz sağlayıcının web sitesinden API anahtarı alın.</li>
            <li><strong>API Anahtarını Girin:</strong> Yukarıdaki alana API anahtarınızı girin.</li>
            <li><strong>Özel Prompt Yazın:</strong> AI'nın sektörünüze uygun şekilde yanıt vermesi için özel prompt yazın.</li>
            <li><strong>Ayarları Kaydedin:</strong> Tüm ayarları yaptıktan sonra "Ayarları Kaydet" butonuna tıklayın.</li>
        </ol>
        
        <h3>API Anahtarı Alma Linkleri:</h3>
        <ul>
            <li><a href="https://platform.openai.com/api-keys" target="_blank">OpenAI API Anahtarı</a></li>
            <li><a href="https://console.anthropic.com/" target="_blank">Anthropic API Anahtarı</a></li>
            <li><a href="https://makersuite.google.com/app/apikey" target="_blank">Google AI API Anahtarı</a></li>
        </ul>
    </div>
</div> 