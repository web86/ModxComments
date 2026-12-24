<div class="mc-comment-footer">
  <div class="mc-comment-actions">
    {{#canReply}}<button type="button" class="mc-action" data-mc-action="reply" data-id="{{id}}">{{t.reply}}</button>{{/canReply}}
    {{#canEdit}}<button type="button" class="mc-action" data-mc-action="edit" data-id="{{id}}">{{t.edit}}</button>{{/canEdit}}
    {{#canDelete}}<button type="button" class="mc-action is-danger" data-mc-action="delete" data-id="{{id}}">{{t.delete}}</button>{{/canDelete}}
  </div>
  <div class="mc-votes" aria-label="{{t.comment_rating}}">
    <button type="button" class="mc-vote {{#liked}}is-active{{/liked}}" data-mc-action="vote-up" data-id="{{id}}" title="{{t.like}}">&#128077; <span>{{up}}</span></button>
    <button type="button" class="mc-vote {{#disliked}}is-active{{/disliked}}" data-mc-action="vote-down" data-id="{{id}}" title="{{t.dislike}}">&#128078; <span>{{down}}</span></button>
  </div>
</div>
