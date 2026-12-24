<article id="comment-{{id}}" class="mc-comment is-editing" data-comment-id="{{id}}" style="--mc-depth:{{depth}}">
  {{html.header}}
  {{html.quote}}
  <div class="mc-inline-panel">
    <label>
      <span class="mc-visually-hidden">{{t.edit_comment}}</span>
      <textarea rows="4" maxlength="{{maxLength}}" data-mc-edit-text>{{content}}</textarea>
    </label>
    <div class="mc-inline-actions">
      <button type="button" class="mc-btn mc-btn-primary mc-btn-small" data-mc-action="save-edit" data-id="{{id}}">{{t.save}}</button>
      <button type="button" class="mc-btn mc-btn-secondary mc-btn-small" data-mc-action="cancel-edit" data-id="{{id}}">{{t.cancel}}</button>
    </div>
  </div>
</article>
