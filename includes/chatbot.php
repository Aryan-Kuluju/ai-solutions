
<!-- Chatbot -->
<button class="chatbot-toggle" onclick="toggleChatbot()">
    <svg width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M21 15a2 2 0 0 1-2 2H7l-4 4V5a2 2 0 0 1 2-2h14a2 2 0 0 1 2 2z"/></svg>
</button>

<div id="chatbotWindow" class="chatbot-window">
    <div class="chatbot-header">
        <div class="chatbot-avatar">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="16" height="12" x="4" y="8" rx="2"/><path d="M12 8V4H8"/></svg>
        </div>
        <div>
            <h4 style="font-weight:600;margin:0">AI Assistant</h4>
            <p style="font-size:0.8rem;opacity:0.9;margin:0">Always here to help</p>
        </div>
    </div>
    <div id="chatbotMessages" class="chatbot-messages">
        <div class="chat-message bot">
            <div class="message-avatar">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect width="16" height="12" x="4" y="8" rx="2"/></svg>
            </div>
            <div class="message-text">Hello! I'm the AI-Solutions virtual assistant. How can I help you today?</div>
        </div>
    </div>
    <div class="quick-replies">
        <button class="quick-reply" onclick="sendQuickReply('What services do you offer?')">Services?</button>
        <button class="quick-reply" onclick="sendQuickReply('How can I contact you?')">Contact?</button>
        <button class="quick-reply" onclick="sendQuickReply('What is your pricing?')">Pricing?</button>
    </div>
    <div class="chatbot-input">
        <input type="text" id="chatInput" placeholder="Type your message..." onkeypress="handleChatKeypress(event)">
        <button onclick="sendChatMessage()">
            <svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="22" y1="2" x2="11" y2="13"/><polygon points="22 2 15 22 11 13 2 9 22 2"/></svg>
        </button>
    </div>
</div>