# Changelog

## 1.2.1-pl — Manager upgrade fix
- Render the shared moderation workspace directly on MODX 2 and 3. A previously opened Comments page could otherwise stay blank after upgrading from 1.1.0-pl because Smarty reused its compiled empty template.
- Refresh the Manager event map when installing or removing the resource editor tab.
- Report an incomplete workspace template in the Manager. No global cache deletion or data migration is required.

## 1.2.0-pl — Manager moderation
- Moderate a single resource from the Comments tab of its editor. Load data only when the tab opens.
- Search as you type and filter by status with live counts. Remember the status, density and page size in the browser.
- Open a thread alongside the list, inspect votes and reply to published comments as the signed-in administrator. On narrow screens the thread uses the full workspace.
- Moderate individual comments or a selection. Preview the total number of comments before permanent deletion and reject stale confirmations.
- Resolve public comment links to the correct thread page after loading the AJAX widget.
- Share the English and Russian workspace across MODX 2 and 3. Keep existing Chunks, moderation settings, comments and votes on upgrade.

## 1.1.0-pl — Configurable Chunks
- Choose a Chunk for each of 15 frontend blocks and four email templates in the modxcomments system settings.
- Preserve custom selections and edited Chunks on upgrade. Only unchanged managed templates and empty managed categories are removed on uninstall.
- Keep the cached snippet call, AJAX endpoints and existing comment and vote tables.

## 1.0.2-pl — Comment timestamps
- Show the localized date and time once a comment is seven days old. Use the same local time in the tooltip and expose the exact timestamp in the HTML `datetime` attribute.
- Version the frontend script URL so browsers load the updated formatter after an upgrade.
- Keep package metadata compatible with three-byte UTF-8 databases.

## 1.0.1-pl — Stable unified release
- Promote the unified MODX 2.8 + MODX 3.0–3.2 package to stable.
- Includes threaded AJAX comments, moderation, guest/authenticated posting, admin identity, edit/delete windows, voting, pagination, email notifications, permanent manager deletion, and pluggable CAPTCHA providers.
- Preserve the shared security model with CSRF protection, HMAC resource binding, rate limiting, safe guest identity cookies, manager token validation, and server-side CAPTCHA verification.
- Keep one transport package for both supported MODX generations.

## 1.0.0-rc6 — Pluggable CAPTCHA providers
- Add a generic CAPTCHA provider layer shared by MODX 2 and MODX 3.
- Support Cloudflare Turnstile, hCaptcha, Google reCAPTCHA v2/v3, Yandex SmartCaptcha, and an explicit none provider.
- Add generic CAPTCHA enable/provider/guests-only settings and provider-specific credentials.
- Verify every CAPTCHA token server-side over TLS using the provider's official verification endpoint.
- Validate Google reCAPTCHA v3 action and configurable minimum score; request v3 tokens at submit time.
- Migrate existing Turnstile enable/guests-only settings to the new generic settings and remove the obsolete duplicate toggles.
- Keep the `[[ModxComments]]` call unchanged.
- Use a new transport signature so older MODX installations cannot reuse an unpacked rc5 package.

## 1.0.0-rc5 — Permanent admin deletion
- Add a manager-only permanent delete action for comments.
- Permanently deleting a comment also removes all descendant replies and related votes to avoid orphaned records.
- Keep the existing soft-delete action unchanged for normal moderation.
- Add MODX 2 and MODX 3 hard-delete processors and localized confirmation messages.
- Use a new transport signature so older MODX installations cannot reuse an unpacked rc4 package.

## 1.0.0-rc4 — MODX 2 manager routing fix
- Detect MODX 2/3 from the installed version in the manager connector instead of autoloaded class availability.
- Apply the same deterministic version routing to the namespace bootstrap.
- Add a clear MODX 2 processor-path diagnostic when the manager connector cannot dispatch a processor.
- Use a new transport signature so MODX 2 cannot reuse an unpacked rc3 package.

## 1.0.0-rc3 — Legacy MODX 2 upgrade repair
- Detect MODX 2/3 from `core/docs/version.inc.php` instead of autoloaded class availability.
- Remove the install resolver's silent class-mismatch exit so legacy MODX 2 installs cannot skip settings/menu creation.
- Use deterministic version routing in the runtime service, snippet fallback, and manager controller.
- Log successful completion of the install resolver with the detected MODX version.
- Use a new transport signature so MODX 2 cannot reuse an unpacked rc2 package.

## 1.0.0-rc2 — Upgrade reliability
- Use a new transport signature so MODX 2 cannot reuse an unpacked `1.0.0-rc1` package after the ZIP has changed.
- Register both namespace core and assets paths in the transport.
- Fail installation when required namespace, settings, manager menu, or events cannot be persisted.
- Verify the generated resource-signing key and manager menu after installation.
- Repair a missing resource-signing key from the snippet and fail closed if it cannot be persisted.
- Initialize frontend localization before protected comment-list requests.

## 1.0.0-rc1 — Security hardening
- Restrict the manager CMP and moderation processors to sudo/Administrator users.
- Validate MODX manager `HTTP_MODAUTH` in the custom manager connector.
- Require POST for manager status/delete mutations.
- Add a generated HMAC resource-signing key and bind public comment operations to resources where the snippet is rendered.
- Reject the public `mgr` context and unpublished/deleted/non-viewable resources.
- Add a 64 KiB JSON request-body limit.
- Add HttpOnly + SameSite=Lax to guest ownership/vote cookies and Secure when HTTPS is active.
- Neutralize untrusted MODX tag delimiters before processing email notification Chunks.
- Strip CR/LF from notification subject and From-name header values.
- Hide unexpected public exception details behind `server_error` while logging details server-side.
- Escape resource titles in the manager grid.
- Add PHP 7.4 and JavaScript syntax CI plus manual workflow dispatch.
- Validate signed resource routing before `ModxCommentsBeforeCommentCreate` and prevent hooks from redirecting resource/context.
- Explicitly validate notification recipient addresses and Turnstile TLS certificates.
- Add SECURITY.md and update the public API security contract.

## 1.0.0-beta2 — Unified MODX 2.8 + MODX 3.0–3.2
- Restore the entire legacy flat processor layer from the tested MODX 2 branch.
- Fix MODX 2 manager CMP error caused by MODX 3 processor base classes leaking into `core/components/modxcomments/processors/`.
- Keep MODX 3 namespaced processors isolated under `src/Processors/`.
- Public and manager connectors continue selecting the appropriate processor layer at runtime.

## 1.0.0-beta1 — Unified MODX 2.8 + MODX 3.0–3.2
- Combine the tested MODX 2 and MODX 3.0–3.2 runtime lines into one transport package.
- Add runtime service routing between MODX 2 and MODX 3 implementations.
- Add dual public connector dispatch for flat MODX 2 processors and FQCN MODX 3 processors.
- Add dual manager connector dispatch while keeping one manager JavaScript bundle.
- Add a runtime-compatible manager controller base.
- Commit both xPDO 2 and xPDO 3 model metadata so normal package builds do not generate runtime model PHP.
- Add a version-neutral installer resolver for namespace, settings, menu, tables, migrations and events.
- Recognize valid manager sudo/Administrator sessions on the frontend for both MODX 2 and MODX 3.
- Mark admin-authored frontend comments with a `★ Admin` badge.
- Resolve the displayed admin author name from the current MODX profile fullname, falling back to username.
- Keep the same comment/vote tables across both MODX versions.
- Universal transport is built on MODX 2.8 and installed unchanged on either supported MODX line.

## 0.3.0-beta8 — MODX 3
- Recognize an authenticated MODX manager administrator on the frontend when there is no separate web-context login.
- Use the valid `mgr` session only for sudo users or members of the Administrator group.
- Preserve normal web-context authentication as the first priority.
- Expose the authentication source internally so frontend/admin identity remains explicit.

## 0.3.0-beta7 — MODX 3
- Fix manager grid response format.
- Avoid double-encoding JSON returned by GetListProcessor::outputArray().
- Pass pre-encoded list responses through unchanged; encode array responses normally.

## 0.3.0-beta6 — MODX 3
- Fix manager connector response serialization for MODX 3.
- Replace removed ProcessorResponse::toJSON() with getResponse() + json_encode().
- Confirms manager processor dispatch and xPDO model loading now reach successful processor execution.

## 0.3.0-beta5 — MODX 3
- Commit the xPDO 3 model classes and metadata into the repository instead of generating them during normal transport builds.
- Remove parseSchema() from the regular transport build path.
- Add exact PHP file and line information to manager connector fatal diagnostics.
- Keep direct manager processor dispatch from beta4.

## 0.3.0-beta4 — MODX 3
- Replace manager connector request handling with a direct, explicit processor dispatcher.
- Whitelist manager actions and map them to concrete processor files/classes.
- Explicitly register and verify the MODX 3 model before processor execution.
- Catch all PHP Throwables in the manager connector and return/log the exact error instead of a silent HTTP 500.
- Keep compatibility aliases for both legacy manager action names and FQCN actions.

## 0.3.0-beta3 — MODX 3
- Move MODX 3 runtime processors to namespaced classes under `src/Processors`.
- Make the manager grid call processor FQCNs, matching the standard MODX 3 Extra pattern.
- Map the public `web/comment/*` API actions internally to FQCN processors.
- Register the ModxComments namespace package in both public and manager connectors before processor dispatch.
- Clean up the manager grid configuration and restore `viewConfig` to the correct level.
- Keep the corrected xPDO 3 schema from beta2.

## 0.3.0-beta2 — MODX 3
- Fix xPDO 3 schema namespaces to use XML single backslashes, matching MODX 3/xPDO 3 conventions.
- Regenerate the MODX 3 model under the correct `ModxComments\Model` namespace.
- Add manager-grid diagnostics when the generated `Comment` model cannot be loaded.

## 0.3.0-beta1 — MODX 3
- Create a dedicated MODX 3 branch from the MODX 2 beta14 feature set.
- Bootstrap through MODX 3 vendor autoload and `MODX\Revolution\modX::getInstance()`.
- Convert the xPDO schema to xPDO 3 namespaced model classes.
- Generate `ModxComments\Model\Comment` and `Vote` under `src/`.
- Convert public and manager processors to MODX 3 namespaced processor bases.
- Convert the manager controller and installer resolver to MODX 3 class names.
- Add namespace bootstrap for the xPDO 3 model.
- Build a separate `modxcomments-0.3.0-beta1` transport requiring MODX 3.
- Remove the MODX 2 deprecated manager fallback from this branch.
- Keep beta14 autoscroll and localized relative timestamps.

## 0.2.0-beta14
- Smooth-scroll to a newly submitted comment after the list refreshes.
- Briefly highlight the submitted comment after autoscroll.
- Render comment timestamps as localized relative time using Intl.RelativeTimeFormat.
- Keep the exact server timestamp in the time element tooltip/datetime attribute.

## 0.2.0-beta13
- Localize the entire frontend through the `modxcomments:frontend` lexicon (EN/RU).
- Add guest ownership via a long-lived HttpOnly browser token; only its hash is stored with new guest comments.
- Allow new guest comments to be edited/deleted within `modxcomments.edit_time`.
- Add root-thread pagination with configurable `modxcomments.threads_per_page`.
- Add live published-comment count to the frontend heading and `GET web/comment/count`.
- Add editable MODX Chunks for administrator and reply email subjects/bodies.
- Preserve user-edited email Chunks on package upgrades.
- Add `ModxCommentsBeforeCommentCreate`, `ModxCommentsOnCommentPublish` and `ModxCommentsOnCommentVote` events.
- Emit publish events only when a comment actually transitions to published.
- Preserve current-tab pending previews across frontend rerenders.

## 0.2.0-beta12
- Fix the transport file-resolver targets for clean installs.
- Core source now resolves into `MODX_CORE_PATH/components/`, avoiding an accidental nested `modxcomments/modxcomments/` directory.
- Assets source now resolves into `MODX_ASSETS_PATH/components/` for the same reason.
- Add installer diagnostics for missing controller/model/frontend paths after extraction.

## 0.2.0-beta11
- Add a manager controller under controllers/default/index.class.php, which MODX 2.8 checks before controllers/index.class.php.
- Add a legacy index.php compatibility fallback for installations that unexpectedly use modManagerControllerDeprecated.
- Keep namespace routing (namespace=modxcomments, action=index) as the primary manager route.

## 0.2.0-beta10
- Fix clean-install warning when the xPDO model directory is not yet available during the PHP resolver.
- Create and migrate ModxComments tables directly in the installer resolver.
- Keep xPDO model loading for normal runtime after package files are installed.

## 0.2.0-beta8
- Fix transport package metadata so Instructions/Readme, License and Changelog can never become boolean false.
- Add embedded fallback text when metadata files are missing or unreadable during build.
- Structure the manager comments grid as visible reply threads.
- Indent replies by nesting depth and show the parent author + excerpt.
- Visually separate root comments from replies.
- Detect administrator-authored comments using MODX sudo or Administrator group membership.
- Highlight administrator replies with a badge and row styling.

## 0.2.0-beta7
- Fill MODX transport-package Instructions/Readme, License and Changelog metadata.
- Add a dedicated installation/upgrade instruction document.
- Show a newly submitted pending comment as a translucent, current-tab-only preview.
- Add optional administrator email notifications for all new comments.
- Add optional reply notifications when a reply becomes published.
- Delay reply notification until moderation publishes a pending reply.
- Track reply notification delivery to avoid duplicate emails.
- Add localized system-setting names/descriptions for notification options.

## 0.2.0-beta6
- Add localized names and clear descriptions for every ModxComments system setting.
- Document and clarify `guest_status=pending` / `user_status=pending` moderation defaults.
- Add visible comment numbers and permalinks such as `#comment-123`.
- Highlight a comment when opened by its permalink.
- Migrate ModxComments tables and public API connection to `utf8mb4` for 4-byte emoji.
- Expand the link toolbar to separate link text and URL fields.
- Add safe labeled-link syntax `[text](https://url)` while keeping arbitrary HTML escaped.

## 0.2.0-beta5
- Require guest email on both frontend and server.
- Add a hidden honeypot anti-spam field.
- Add reversible upvotes and downvotes with per-user/browser identity.
- Add editor toolbar with URL insertion and emoji picker.
- Add reply quote previews in the composer and rendered reply cards.
- Add a vote table created automatically during package upgrade.
- Clarify that edit_time applies only to authenticated comment owners.

## 0.2.0-beta4
- Replace browser prompt/confirm flows with inline edit and delete states.
- Add loading, busy, empty, success/error, reply and character-count states on the frontend.
- Add a neutral responsive frontend skin based on CSS variables.
- Improve manager grid readability with status badges, email links, clear search and status feedback.
- Improve EN/RU manager copy and action discoverability.

## 0.2.0-beta3
- Load manager lexicon through `getLanguageTopics()`, so ExtJS `_()` labels are populated.
- Add Email column to the manager comments grid.
- Add explicit English and Russian labels for toolbar filters and row actions.
- Explicitly strip PHP opening/closing tags from snippet source during transport build.
- Keep the beta2 routing/category fixes.

## 0.2.0-beta2
- Fix transport category key: `modCategory.category` instead of invalid `category_name`.
- Replace deprecated manager `modAction` routing with namespace + action-name routing.
- Repair the existing Comments menu entry when installing over the first beta.
- Initialize manager JS namespaces before defining grid/panel classes.
- Generate xPDO model classes automatically while building the transport package.

## 0.2.0-beta
- Authenticated author edit within a configurable time window.
- Soft delete without breaking reply trees.
- Optional Cloudflare Turnstile integration.
- Basic manager moderation CMP.
- Transport-package build and installer resolver.
- MODX system settings and custom create/update/delete events.
- Preserves the AJAX/cache-independent architecture from v0.1.

## 0.1.0
- Initial AJAX-first MODX 2.x scaffold.
- Threaded comments, guest/user posting, CSRF, plain-text rendering and rate limiting.
