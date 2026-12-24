<article id="comment-{{id}}" class="mc-comment {{#pending}}is-pending-preview{{/pending}}" data-comment-id="{{id}}" style="--mc-depth:{{depth}}">
  {{html.header}}
  {{html.quote}}
  <div class="mc-content">{{html.content}}</div>
  {{#pending}}<div class="mc-pending-note">{{t.awaiting_moderation}}</div>{{/pending}}
  {{html.footer}}
  {{html.deletePanel}}
</article>
