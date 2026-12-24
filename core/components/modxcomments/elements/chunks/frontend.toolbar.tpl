<div class="mc-toolbar" data-mc-toolbar>
  <div class="mc-toolbar-main">
    <button type="button" class="mc-tool" data-mc-link-toggle title="{{t.insert_link}}" aria-label="{{t.insert_link}}">&#128279;</button>
    {{html.frequentEmoji}}
    <button type="button" class="mc-tool" data-mc-emoji-toggle title="{{t.more_emoji}}" aria-label="{{t.more_emoji}}">＋</button>
  </div>

  <div class="mc-link-panel" data-mc-link-panel hidden>
    <label>
      <span>{{t.link_text}}</span>
      <input type="text" maxlength="200" placeholder="OpenAI" data-mc-link-text>
    </label>
    <label>
      <span>{{t.url}}</span>
      <input type="url" placeholder="https://example.com" data-mc-link-input>
    </label>
    <button type="button" class="mc-btn mc-btn-secondary mc-btn-small" data-mc-link-insert>{{t.insert_link_button}}</button>
  </div>

  <div class="mc-emoji-panel" data-mc-emoji-panel hidden>
    {{html.moreEmoji}}
  </div>
</div>
