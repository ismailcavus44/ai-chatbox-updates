jQuery(document).ready(function($) {
    'use strict';
    
    // Chatbox elements
    const chatbox = $('#ai-chatbox');
    const toggle = $('#ai-chatbox-toggle');
    const container = $('#ai-chatbox-container');
    const closeBtn = $('#ai-chatbox-close');
    const messages = $('#ai-chatbox-messages');
    const form = $('#ai-chatbox-form');
    const input = $('#ai-chatbox-input');
    const sendBtn = $('#ai-chatbox-send');
    const typing = $('#ai-chatbox-typing');
    
    let isOpen = false;
    let isTyping = false;
    
    // Toggle chatbox
    toggle.on('click', function(e) {
        e.preventDefault();
        e.stopPropagation();
        
        if (isOpen) {
            closeChatbox();
        } else {
            openChatbox();
        }
    });
    
    // Close chatbox
    closeBtn.on('click', function() {
        closeChatbox();
    });
    
    // Close on escape key
    $(document).on('keydown', function(e) {
        if (e.key === 'Escape' && isOpen) {
            closeChatbox();
        }
    });
    
    // Auto-resize textarea
    input.on('input', function() {
        autoResizeTextarea(this);
    });
    
    // Handle form submission
    form.on('submit', function(e) {
        e.preventDefault();
        sendMessage();
    });
    
    // Send button click
    sendBtn.on('click', function(e) {
        e.preventDefault();
        sendMessage();
    });
    
    // Enter key to send (Shift+Enter for new line)
    input.on('keydown', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            sendMessage();
        }
    });
    
    function openChatbox() {
        isOpen = true;
        container.addClass('active');
        toggle.addClass('active');
        input.focus();
        scrollToBottom();
    }
    
    function closeChatbox() {
        isOpen = false;
        container.removeClass('active');
        toggle.removeClass('active');
        input.blur();
    }
    
    function sendMessage() {
        const message = input.val().trim();
        
        if (!message || isTyping) {
            return;
        }
        
        // Add user message
        addMessage(message, 'user');
        input.val('');
        autoResizeTextarea(input[0]);
        
        // Show typing indicator
        showTyping();
        
        // Send to server
        $.ajax({
            url: ai_chatbox_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'ai_chatbox_send',
                message: message,
                nonce: ai_chatbox_ajax.nonce
            },
            success: function(response) {
                hideTyping();
                
                if (response.success) {
                    addMessage(response.data.response, 'ai');
                } else {
                    addMessage('Üzgünüm, bir hata oluştu. Lütfen tekrar deneyin.', 'ai');
                }
            },
            error: function() {
                hideTyping();
                addMessage('Bağlantı hatası. Lütfen internet bağlantınızı kontrol edin.', 'ai');
            }
        });
    }
    
    function addMessage(text, sender) {
        const messageDiv = $('<div>').addClass('ai-chatbox-message ai-chatbox-message-' + sender);
        
        const avatar = $('<div>').addClass('ai-chatbox-message-avatar');
        const content = $('<div>').addClass('ai-chatbox-message-content');
        const paragraph = $('<p>').text(text);
        
        // Add avatar image or default icon
        if (sender === 'ai' && ai_chatbox_ajax.settings.ai_avatar) {
            const avatarImg = $('<img>').attr('src', ai_chatbox_ajax.settings.ai_avatar).attr('alt', 'AI Assistant').addClass('ai-chatbox-avatar-image');
            avatar.append(avatarImg);
        } else if (sender === 'user' && ai_chatbox_ajax.settings.user_avatar) {
            const avatarImg = $('<img>').attr('src', ai_chatbox_ajax.settings.user_avatar).attr('alt', 'User').addClass('ai-chatbox-avatar-image');
            avatar.append(avatarImg);
        } else {
            // Default icon
            const defaultIcon = $('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M12 2C6.48 2 2 6.48 2 12C2 17.52 6.48 22 12 22C17.52 22 22 17.52 22 12C22 6.48 17.52 2 12 2ZM13 17H11V15H13V17ZM13 13H11V7H13V13Z" fill="currentColor"/></svg>');
            avatar.append(defaultIcon);
        }
        
        content.append(paragraph);
        messageDiv.append(avatar, content);
        
        messages.append(messageDiv);
        scrollToBottom();
        
        // Add animation
        messageDiv.hide().fadeIn(300);
    }
    
    function showTyping() {
        isTyping = true;
        typing.show();
        scrollToBottom();
    }
    
    function hideTyping() {
        isTyping = false;
        typing.hide();
    }
    
    function scrollToBottom() {
        setTimeout(function() {
            messages.scrollTop(messages[0].scrollHeight);
        }, 100);
    }
    
    function autoResizeTextarea(textarea) {
        textarea.style.height = 'auto';
        textarea.style.height = Math.min(textarea.scrollHeight, 100) + 'px';
    }
    
    // Initialize
    if (typeof ai_chatbox_ajax !== 'undefined') {
        // Chatbox is loaded
    }
    

    
    // Add smooth scrolling to messages
    messages.on('scroll', function() {
        // Smooth scroll behavior
    });
    
    // Prevent form submission on enter in textarea
    input.on('keypress', function(e) {
        if (e.key === 'Enter' && !e.shiftKey) {
            e.preventDefault();
            return false;
        }
    });
    
    // Add loading state to send button
    function setSendButtonLoading(loading) {
        if (loading) {
            sendBtn.prop('disabled', true);
            sendBtn.html('<svg width="16" height="16" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><circle cx="12" cy="12" r="10" stroke="currentColor" stroke-width="2" fill="none"/><path d="M12 6V12L16 14" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>');
        } else {
            sendBtn.prop('disabled', false);
            sendBtn.html('<svg width="20" height="20" viewBox="0 0 24 24" fill="none" xmlns="http://www.w3.org/2000/svg"><path d="M2.01 21L23 12L2.01 3L2 10L17 12L2 14L2.01 21Z" fill="currentColor"/></svg>');
        }
    }
    
    // Update sendMessage function to use loading state
    const originalSendMessage = sendMessage;
    window.sendMessage = function() {
        const message = input.val().trim();
        
        if (!message || isTyping) {
            return;
        }
        
        addMessage(message, 'user');
        input.val('');
        autoResizeTextarea(input[0]);
        
        showTyping();
        setSendButtonLoading(true);
        
        $.ajax({
            url: ai_chatbox_ajax.ajax_url,
            type: 'POST',
            data: {
                action: 'ai_chatbox_send',
                message: message,
                nonce: ai_chatbox_ajax.nonce
            },
            success: function(response) {
                hideTyping();
                setSendButtonLoading(false);
                
                if (response.success) {
                    addMessage(response.data.response, 'ai');
                } else {
                    addMessage('Üzgünüm, bir hata oluştu. Lütfen tekrar deneyin.', 'ai');
                }
            },
            error: function() {
                hideTyping();
                setSendButtonLoading(false);
                addMessage('Bağlantı hatası. Lütfen internet bağlantınızı kontrol edin.', 'ai');
            }
        });
    };
}); 