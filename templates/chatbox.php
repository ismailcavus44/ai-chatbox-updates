<?php
if (!defined('ABSPATH')) {
    exit;
}
?>

<div id="ai-chatbox" class="ai-chatbox ai-chatbox-<?php echo esc_attr($settings['chatbox_position']); ?>" style="--chatbox-color: <?php echo esc_attr($settings['chatbox_color']); ?>;">
    <button type="button" class="ai-chatbox-toggle ai-chatbox-size-<?php echo esc_attr($settings['button_size']); ?> ai-chatbox-shape-<?php echo esc_attr($settings['button_shape']); ?>" id="ai-chatbox-toggle">
        <div class="ai-chatbox-toggle-icon">
            <?php if ($settings['button_icon'] !== 'none'): ?>
                <?php echo AI_Chatbox::get_button_icon_html($settings['button_icon']); ?>
            <?php endif; ?>
        </div>
        <span class="ai-chatbox-toggle-text"><?php echo esc_html($settings['chatbox_title']); ?></span>
    </button>
    
    <div class="ai-chatbox-container" id="ai-chatbox-container">
        <div class="ai-chatbox-header">
            <div class="ai-chatbox-header-title">
                <div class="ai-chatbox-header-icon">
                    <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                        <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                    </svg>
                </div>
                <span><?php echo esc_html($settings['chatbox_title']); ?></span>
            </div>
            <button class="ai-chatbox-close" id="ai-chatbox-close">
                <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                    <path d="M19 6.41L17.59 5L12 10.59L6.41 5L5 6.41L10.59 12L5 17.59L6.41 19L12 13.41L17.59 19L19 17.59L13.41 12L19 6.41Z" fill="currentColor"/>
                </svg>
            </button>
        </div>
        
        <div class="ai-chatbox-messages" id="ai-chatbox-messages">
            <div class="ai-chatbox-message ai-chatbox-message-ai">
                <div class="ai-chatbox-message-avatar">
                    <?php if (!empty($settings['ai_avatar'])): ?>
                        <img src="<?php echo esc_url($settings['ai_avatar']); ?>" alt="AI Assistant" class="ai-chatbox-avatar-image">
                    <?php else: ?>
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/>
                        </svg>
                    <?php endif; ?>
                </div>
                <div class="ai-chatbox-message-content">
                    <p><?php echo esc_html($settings['welcome_message']); ?></p>
                </div>
            </div>
        </div>
        
        <div class="ai-chatbox-input-container">
            <form id="ai-chatbox-form" class="ai-chatbox-form">
                <div class="ai-chatbox-input-wrapper">
                    <textarea 
                        id="ai-chatbox-input" 
                        class="ai-chatbox-input" 
                        placeholder="Mesajınızı yazın..."
                        rows="1"
                    ></textarea>
                    <button type="submit" class="ai-chatbox-send" id="ai-chatbox-send">
                        <svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg">
                            <path d="M2.01 21L23 12L2.01 3L2 10L17 12L2 14L2.01 21Z" fill="currentColor"/>
                        </svg>
                    </button>
                </div>
            </form>
        </div>
        
        <div class="ai-chatbox-typing" id="ai-chatbox-typing" style="display: none;">
            <div class="ai-chatbox-typing-dots">
                <span></span>
                <span></span>
                <span></span>
            </div>
            <span>Yazıyor...</span>
        </div>
    </div>
</div> 