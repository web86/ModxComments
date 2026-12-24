<header class="mc-comment-header">
  <span class="mc-avatar" aria-hidden="true">{{initial}}</span>
  {{#admin}}<span class="mc-admin-badge" title="{{t.admin}}">★ {{t.admin}}</span>{{/admin}}
  <span class="mc-author">{{author}}</span>
  <a class="mc-permalink" href="#comment-{{id}}" title="{{permalink}}">#{{id}}</a>
  {{html.time}}
  {{#pending}}<span class="mc-pending-badge">{{t.pending}}</span>{{/pending}}
  {{#edited}}<span class="mc-edited">{{t.edited}}</span>{{/edited}}
</header>
