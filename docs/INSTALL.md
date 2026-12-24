# ModxComments 1.2.1-pl — installation

## Compatibility

The same transport package supports:

- MODX Revolution 2.8.x
- MODX Revolution 3.0–3.2

[Download the installer](../distr/modxcomments-1.2.1-pl.transport.zip) · [SHA-256 checksum](../distr/README.md) · [Перенос на другой домен](MIGRATION.ru.md)

If the Comments page is blank after upgrading to 1.2.0-pl, install 1.2.1-pl over the existing package. Reopen **Extras → Comments**. The new controller loads the workspace even if the old compiled Smarty template is still cached.

## Building the universal transport

Build from the 1.2.1-pl source directory. The local `config.core.php` must point to a MODX 2.8.x installation.

```bash
php _build/build.transport.php
```

Output:

```text
core/packages/modxcomments-1.2.1-pl.transport.zip
```

Use the **same ZIP** on MODX 2 or MODX 3.0–3.2.

## Install / upgrade

1. Install the transport through Package Management.
2. Clear the MODX cache.
3. Add the cached snippet call:

```modx
[[ModxComments]]
```

Existing `modxcomments_comments` and `modxcomments_votes` data are preserved during upgrades.

### Important for local upgrade testing

Do not replace a transport ZIP with another build that has the same MODX package signature. MODX 2 caches the unpacked transport under `core/packages/<signature>/` and may continue installing the previously unpacked build even when the ZIP contents changed.

Every distributable build must use a new release/signature. The current stable release is `modxcomments-1.2.1-pl`.

## Runtime compatibility

The package ships both models:

```text
MODX 2:
core/components/modxcomments/model/modxcomments/

MODX 3:
core/components/modxcomments/src/Model/
```

And both processor styles:

```text
MODX 2:
core/components/modxcomments/processors/

MODX 3:
core/components/modxcomments/src/Processors/
```

The public and manager connectors choose the correct implementation automatically.

## Moderation in the Manager

Open **Extras → Comments** as a sudo user or a member of Administrator. Search by name, email or comment text. Status counts reflect the search across all pages. The browser remembers the active status, page size and density.

The **Comments** tab on a saved resource loads only that resource's comments when you open it. Counts, search and bulk actions use the same scope. Replies and moderation are applied immediately and independently of the resource's Save button. The tab uses the same administrator permissions as Extras → Comments.

Click a message to open its discussion. Use the row buttons or the three-dot menu for moderation. Press `/` within the workspace to focus search and `Esc` to close the menu or discussion. On a narrow workspace the discussion fills the list area. Click an email address to copy it.

Manager replies to published comments go live immediately under your account. The usual length, depth and rate limits apply. The public CAPTCHA is skipped for this authenticated manager action.

The header checkbox selects the current page. **Delete** erases the text and keeps the replies. **Delete permanently** removes the selected comments, descendants on every page and their votes. Review the combined count before confirming. A change to the set of affected comments requires a new confirmation.

## Manager login on the frontend

When no normal web-context login exists, a valid manager session is accepted for frontend commenting only when the manager user is sudo or belongs to Administrator.

The comment is saved with that MODX user ID and current profile information.

## Frontend Admin badge

Comments belonging to a current sudo/Administrator user are rendered with:

```text
★ Admin  Full Name
```

The displayed name comes from the user's current profile fullname, falling back to username.

## Settings

```text
modxcomments.allow_guests = 1
modxcomments.max_depth = 5
modxcomments.max_length = 5000
modxcomments.edit_time = 900
modxcomments.rate_limit_count = 5
modxcomments.rate_limit_window = 60
modxcomments.guest_status = published
modxcomments.user_status = published
modxcomments.threads_per_page = 20
modxcomments.captcha_enabled = 0
modxcomments.captcha_provider = turnstile
modxcomments.captcha_guests_only = 1
modxcomments.notify_admin = 0
modxcomments.notify_replies = 0
```

## CAPTCHA providers

The comment form supports four providers without changing the `[[ModxComments]]` call:

- `none` — no CAPTCHA
- `turnstile` — Cloudflare Turnstile
- `hcaptcha` — hCaptcha
- `recaptcha` — Google reCAPTCHA v2 or v3
- `yandex` — Yandex SmartCaptcha

Enable CAPTCHA with `modxcomments.captcha_enabled=1`, choose the provider in `modxcomments.captcha_provider`, and configure that provider's keys.

For Google reCAPTCHA, set `modxcomments.recaptcha_version` to `v2` or `v3`. With v3, `modxcomments.recaptcha_min_score` controls the minimum accepted score and defaults to `0.5`.

`modxcomments.captcha_guests_only=1` requires CAPTCHA only for unauthenticated visitors.

Existing installations that used the old Turnstile enable/guests-only switches are migrated automatically to the generic CAPTCHA settings during upgrade.

## Widget templates

1. Open Elements → Chunks → ModxComments → Frontend.
2. Duplicate a Chunk, for example `ModxCommentsComment` as `SiteComment`. Store the copy in a site category.
3. In System Settings, filter by the `modxcomments` namespace. Set `modxcomments.tpl_comment` to `SiteComment` without tags.
4. Keep the field names, data attributes and placeholders in the copy. Clear the MODX cache and reload the page.

The same procedure works for the other `tpl_*` fields and for emails. A blank setting or a missing or empty Chunk falls back to the default. Frontend Chunks are public, cacheable markup. Use only trusted templates without private data. MODX processes them before the browser substitutes comment fields.

## Email templates

Editable Chunks:

- `ModxCommentsEmailAdminSubject`
- `ModxCommentsEmailAdminBody`
- `ModxCommentsEmailReplySubject`
- `ModxCommentsEmailReplyBody`

User changes to these Chunks are preserved during upgrades.

## Uninstall

Uninstall removes the component files, snippet, menu, settings, namespace, events, unchanged managed Chunks and empty managed categories. Custom copies and edited templates stay in MODX along with the comments and votes. Save your selected names before uninstalling if you plan to reinstall. Store custom static files outside the component directories.


## Security notes

`modxcomments.resource_signing_key` is generated automatically and is used only to sign the resource/context rendered by the snippet. Do not publish or routinely rotate it; changing it invalidates cached comment widgets until those pages are regenerated.

The manager comments CMP is intentionally limited to sudo users and members of the Administrator group in this release.

After upgrading from an earlier beta, clear the MODX resource cache so pages contain the new signed resource token.
