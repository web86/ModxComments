# ModxComments API — 1.2.1-pl

Base URL: `/assets/components/modxcomments/connector.php`

All routes are same-origin and return the standard MODX processor envelope.

## Resource binding

The cached `[[ModxComments]]` snippet renders a `resource_token` HMAC bound to:

```text
resource_id | context_key
```

The browser sends that token on all comment list/count/create/update/delete/vote requests. Requests with a missing or invalid token are rejected.

The private signing key is stored in `modxcomments.resource_signing_key` and is never returned by the API.

The public connector will not initialize the `mgr` context.

## GET web/init

Returns:

- component CSRF token;
- current frontend user identity;
- public settings;
- CAPTCHA configuration;
- frontend lexicon map.

The signing secret is never included.

## GET web/comment/getlist

Parameters:

- `resource`
- `context`
- `resource_token`
- `page` — root-thread page, default 1
- `per_page` — optional override, maximum 100
- `target` — optional public comment ID from a permalink. Its thread determines the page if visible.

The resource must be published, accessible and not deleted. Only published comments and deleted placeholders appear in the public thread.

Returns:

- `total` — published comment count including replies;
- `totalThreads`;
- `comments`;
- `pagination.page/pages/perPage/totalThreads`.

Public comment objects do not expose author email addresses.

## GET web/comment/count

Requires `resource`, `context` and `resource_token`.

Returns the published comment count for that resource.

## POST web/comment/create

Requires:

- `X-ModxComments-CSRF`;
- valid `resource_token`;
- resource/context rendered by the snippet.

Guests require `author_name` and `author_email`. The hidden `website` field is a honeypot.

Guest comment ownership uses a long random HttpOnly, SameSite=Lax cookie. Only a derived hash is stored with the comment.

## POST web/comment/update

Requires CSRF, a valid signed resource token and comment ownership. Editing is limited by `modxcomments.edit_time`.

Authenticated owners are matched by MODX user ID. Guest owners are matched by the ownership-cookie hash.

## POST web/comment/delete

Same CSRF, resource-token, ownership and edit-window requirements as update. Deletion is soft and descendants remain.

## POST web/comment/vote

Requires CSRF and a valid signed resource token.

`value=1` is 👍 and `value=-1` is 👎. Repeating the current vote removes it; voting the opposite value switches it.

Guest votes are browser-identity based. Clearing the browser identity cookie can create a new voting identity; this is an abuse-control limitation rather than an authorization mechanism.

## Manager API

The manager connector is separate from the public connector.

It requires:

- an authenticated `mgr` session;
- sudo or Administrator-group membership;
- a valid MODX `HTTP_MODAUTH` token.

Use `/assets/components/modxcomments/mgr-connector.php` with an `action` from the following table. Use POST for all mutations.

| Action | Method | Parameters and response |
| --- | --- | --- |
| `mgr/comment/getlist` | GET or POST | `query`, `status`, `start`, `limit` up to 100. Returns top-level `results`, `total`, `counts`, `start`, `today`, `yesterday`. |
| `mgr/comment/thread` | GET or POST | `id` and optional zero-based `page`. Defaults to the page containing the target. Up to 30 full messages per page. |
| `mgr/comment/reply` | POST | Published parent `id` and `content`. Returns the published reply ID. |
| `mgr/comment/status` | POST | `ids` and `status` of published, pending or spam. Deleted items stay deleted. |
| `mgr/comment/remove` | POST | `ids`. Erases text and leaves a placeholder. |
| `mgr/comment/hardremove` | POST | Send `ids` to preview `object.affected`. After explicit user confirmation, repeat with the same IDs and `confirm` from the preview. If the set changes, request a new preview. |

The resource editor includes the optional positive integer `resource` in every manager request. It scopes results and counts and restricts target IDs for threads, replies, status changes and both deletion modes. Omitting it opens the global administrator view.

For these actions `ids` is a comma-separated list of up to 100 positive integers. A single `id` also works. Thread and mutation results are under `object`.

## Content security

Comment input is treated as plaintext. Arbitrary user HTML is escaped.

Only:

- plain `http://` / `https://` URLs; and
- `[label](https://example.com)`

are converted to links.

Email notification Chunk placeholders neutralize MODX `[[...]]` delimiters from untrusted values before Chunk processing.

## Lifecycle events

- `ModxCommentsBeforeCommentCreate`
- `ModxCommentsOnCommentCreate`
- `ModxCommentsOnCommentUpdate`
- `ModxCommentsOnCommentDelete`
- `ModxCommentsOnCommentPublish`
- `ModxCommentsOnCommentVote`
