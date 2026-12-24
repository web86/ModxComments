<form class="mc-form" data-mc-form>
  <div class="mc-form-title">{{t.leave_comment}}</div>

  <div class="mc-replying" data-mc-replying hidden>
    <div class="mc-reply-preview">
      <strong data-mc-reply-label></strong>
      <span data-mc-reply-excerpt></span>
    </div>
    <button type="button" class="mc-link-button" data-mc-cancel-reply>{{t.cancel}}</button>
  </div>

  {{#guest}}
    <div class="mc-guest-fields">
      <label>
        <span>{{t.name}}</span>
        <input name="author_name" maxlength="190" autocomplete="name" required>
      </label>
      <label>
        <span>{{t.email}}</span>
        <input name="author_email" type="email" maxlength="254" autocomplete="email" required>
      </label>
    </div>
  {{/guest}}

  <div class="mc-honeypot" aria-hidden="true">
    <label>
      <span>{{t.website}}</span>
      <input name="website" type="text" tabindex="-1" autocomplete="off">
    </label>
  </div>

  <div class="mc-editor">
    {{html.toolbar}}

    <label class="mc-comment-field">
      <span class="mc-visually-hidden">{{t.comment}}</span>
      <textarea name="content" rows="5" maxlength="{{maxLength}}" placeholder="{{t.write_comment}}" required></textarea>
    </label>
  </div>

  <div class="mc-form-meta">
    <span class="mc-counter" data-mc-counter>0 / {{maxLength}}</span>
  </div>

  <div class="mc-captcha" data-mc-captcha></div>

  <div class="mc-actions">
    <button type="submit" class="mc-btn mc-btn-primary">{{t.post_comment}}</button>
  </div>
</form>
