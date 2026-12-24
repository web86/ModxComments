# ModxComments 1.2.1-pl

One transport package for **MODX Revolution 2.8.x and MODX 3.0–3.2**.

[Download the universal installer](distr/modxcomments-1.2.1-pl.transport.zip) · [Модерация и вкладка ресурса](docs/MANAGER.ru.md) · [Как изменить оформление и письма](docs/CHUNKS.ru.md) · [Перенос на другой домен](docs/MIGRATION.ru.md)

ModxComments is a cache-safe, AJAX-first threaded comments Extra with a shared frontend and separate compatibility layers for xPDO 2 and xPDO 3.

## Upgrading to 1.2.1-pl

Install the [transport ZIP](distr/modxcomments-1.2.1-pl.transport.zip) over your existing package and reload the Manager. Keep the existing `[[ModxComments]]` call. This update fixes a blank Comments page after upgrades and refreshes the resource tab registration. See the [installation guide](docs/INSTALL.md) and [changelog](CHANGELOG.md).

## Highlights

- threaded comments with materialized paths;
- guests and authenticated users;
- manager-session recognition for sudo/Administrator users on the frontend;
- frontend Admin badge with the current profile full name;
- guest ownership token for edit/delete;
- moderation statuses;
- votes;
- safe plaintext + HTTP(S) links;
- emoji toolbar;
- reply quotes;
- pluggable CAPTCHA providers: Cloudflare Turnstile, hCaptcha, Google reCAPTCHA v2/v3 and Yandex SmartCaptcha;
- admin/reply email notifications via editable Chunks;
- root-thread pagination and comment count API;
- EN/RU frontend lexicon;
- relative timestamps for the first seven days, then the full date and time;
- autoscroll/highlight after posting;
- lifecycle events;
- responsive moderation with a thread inspector, administrator replies and bulk actions in English and Russian.

## Moderation in the Manager

Open **Extras → Comments** as a sudo user or a member of Administrator. Search by name, email or comment text. Status counts reflect the search across all pages. The browser remembers the active status, page size and density.

The **Comments** tab on a saved resource loads only that resource's comments when you open it. Counts, search and bulk actions use the same scope. Replies and moderation are applied immediately and independently of the resource's Save button. The tab uses the same administrator permissions as Extras → Comments.

Click a message to open its discussion. Use the row buttons or the three-dot menu for moderation. Press `/` within the workspace to focus search and `Esc` to close the menu or discussion. On a narrow workspace the discussion fills the list area. Click an email address to copy it.

Manager replies to published comments go live immediately under your account. The usual length, depth and rate limits apply. The public CAPTCHA is skipped for this authenticated manager action.

The header checkbox selects the current page. **Delete** erases the text and keeps the replies. **Delete permanently** removes the selected comments, descendants on every page and their votes. Review the combined count before confirming. A change to the set of affected comments requires a new confirmation.

## Supported MODX lines

```text
MODX Revolution 2.8.x
MODX Revolution 3.0–3.2
```

The runtime chooses the correct layer automatically:

```text
MODX 2 -> legacy flat processors + xPDO 2 model
MODX 3 -> FQCN processors + xPDO 3 namespaced model
```

The same database tables are used on both versions:

```text
modxcomments_comments
modxcomments_votes
```

## Universal package build

Run the build from the 1.2.1-pl source directory with a local `config.core.php` pointing to a **MODX 2.8.x installation**.

```bash
php _build/build.transport.php
```

The resulting package is:

```text
core/packages/modxcomments-1.2.1-pl.transport.zip
```

Install that same transport ZIP on either MODX 2.8 or MODX 3.0–3.2.

The universal build intentionally uses a MODX 2-shaped transport vehicle while shipping both runtime layers. This avoids putting MODX 3.0–3.2-only class names into a package that must also install on MODX 2.

## Usage

Use the cached snippet call:

```modx
[[ModxComments]]
```

Comments themselves are loaded over the public AJAX connector, so the resource may remain cached.

Comment dates use the MODX culture and the visitor's local time zone. Hover over a recent timestamp to see the full date and time. No additional Extra is required.

## Admin identity on the frontend

Normal web-context authentication has priority.

If the browser is not logged into the frontend but has a valid `mgr` session, ModxComments also recognizes the manager user when that account is:

- `sudo`; or
- a member of the `Administrator` group.

Admin-authored comments expose the current MODX profile full name and render with a frontend `★ Admin` badge.

## Widget Chunks

Open **Elements → Chunks → ModxComments → Frontend**. Duplicate `ModxCommentsComment` as `SiteComment` in a site category. Set `modxcomments.tpl_comment` to `SiteComment` in System Settings, then clear the MODX cache. The snippet call stays the same.

For example, add the `review` class alongside `mc-comment` in your copy and put this rule in your site's stylesheet. It adds a green stripe to each card.

```css
.modx-comments .review {
  border-inline-start: 4px solid #096b58;
}
```

Keep the original data attributes and `{{html.*}}` placeholders so the reply, vote and moderation controls still work. Leave a setting blank to use the default again. The 15 frontend blocks and four email templates can be configured independently. The [Russian guide](docs/CHUNKS.ru.md) includes complete examples, all setting names and upgrade behavior.

## Email Chunks

```text
ModxCommentsEmailAdminSubject
ModxCommentsEmailAdminBody
ModxCommentsEmailReplySubject
ModxCommentsEmailReplyBody
```

Existing edited Chunks are preserved during upgrades.

## Events

```text
ModxCommentsBeforeCommentCreate
ModxCommentsOnCommentCreate
ModxCommentsOnCommentUpdate
ModxCommentsOnCommentDelete
ModxCommentsOnCommentPublish
ModxCommentsOnCommentVote
```

## Branches

- `unified` — primary development and release branch for the universal MODX 2.8 + MODX 3 package.
- `main` — legacy MODX 2 reference line.
- `modx3` — legacy MODX 3.0–3.2 reference line.

The [distribution directory](distr/README.md) contains the installer and its SHA-256 checksum.


### MODX 3.3 note

This stable release targets MODX 3.0–3.2. MODX currently loads deprecated global class aliases by default on that line, while their automatic loading is planned to stop in 3.3. The runtime itself already uses the MODX 3 namespaced model/processors; the universal transport vehicle should be revalidated before claiming MODX 3.3 support.


## Security model

- Public write actions require a same-session CSRF token.
- Every public comments request is bound to the rendered resource/context with an HMAC `resource_token`.
- The signing secret is generated automatically in `modxcomments.resource_signing_key`; do not expose it.
- Public access is rejected for manager context and unpublished/deleted/non-viewable resources.
- Guest edit ownership and guest voting use long random HttpOnly cookies with SameSite=Lax; only derived hashes are stored.
- Comment content is escaped server-side; only safe HTTP(S) links and limited labeled-link syntax are rendered.
- Email placeholder values have MODX tag delimiters neutralized before Chunk processing.
- Manager CMP and manager processors are restricted to sudo/Administrator users and validate MODX `HTTP_MODAUTH`.
- Moderation mutations use POST only.
- Unexpected public exceptions are logged server-side and exposed only as `server_error`.

For public sites, consider `guest_status=pending` and enabling Turnstile when abuse risk warrants it.
