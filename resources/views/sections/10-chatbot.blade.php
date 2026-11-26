<div id="chatbot" class="chatbot" data-endpoint="{{ route('chatbot.message', [], false) }}">
    <div id="chat-panel" class="chat-panel" hidden>
        <div class="chat-head">
            <span class="chat-dot"></span>
            <strong>Sabibu Assistant</strong>
            <button type="button" id="chat-close" aria-label="Close chat">&times;</button>
        </div>
        <div id="chat-log" class="chat-log" role="log" aria-live="polite" aria-label="Chat messages"></div>
        <div id="chat-suggestions" class="chat-suggestions"></div>
    </div>
    <form id="chat-form" class="chat-composer" autocomplete="off">
        <label class="sr-only" for="chat-input">Chat message</label>
        <input id="chat-input" name="message" type="text" maxlength="500" placeholder="" aria-label="Chat message">
        <button id="chat-send" type="submit" aria-label="Send message">&#10148;</button>
    </form>
</div>
