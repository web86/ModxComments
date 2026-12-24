<?php
$_lang['modxcomments']='Comments';
$_lang['modxcomments.resource']='Resource';
$_lang['modxcomments.author']='Author';
$_lang['modxcomments.email']='Email';
$_lang['modxcomments.comment']='Comment';
$_lang['modxcomments.status']='Status';
$_lang['modxcomments.createdon']='Created';
$_lang['modxcomments.search']='Search comments…';
$_lang['modxcomments.clear']='Clear';
$_lang['modxcomments.all']='All';
$_lang['modxcomments.published']='Published';
$_lang['modxcomments.pending']='Pending';
$_lang['modxcomments.spam']='Spam';
$_lang['modxcomments.publish']='Publish';
$_lang['modxcomments.mark_pending']='Mark pending';
$_lang['modxcomments.mark_spam']='Mark spam';
$_lang['modxcomments.delete']='Delete';
$_lang['modxcomments.delete_confirm']='Soft-delete this comment? Replies will remain.';
$_lang['modxcomments.status_updated']='Comment status updated.';
$_lang['modxcomments.deleted']='Comment deleted.';
$_lang['modxcomments.hard_delete']='Delete permanently';
$_lang['modxcomments.hard_delete_confirm']='Permanently delete this comment? All replies below it and related votes will also be removed.';
$_lang['modxcomments.hard_deleted']='Comment and its replies permanently deleted.';
$_lang['modxcomments.actions']='Actions';

$_lang['area_modxcomments']='ModxComments';

$_lang['setting_modxcomments.allow_guests']='Allow guest comments';
$_lang['setting_modxcomments.allow_guests_desc']='If enabled, visitors who are not authenticated as MODX web users may submit comments. Guest name and email are required.';

$_lang['setting_modxcomments.max_depth']='Maximum reply depth';
$_lang['setting_modxcomments.max_depth_desc']='Maximum nesting level for comment replies. Root comments have depth 0. Default: 5.';

$_lang['setting_modxcomments.max_length']='Maximum comment length';
$_lang['setting_modxcomments.max_length_desc']='Maximum number of characters allowed in a comment. Default: 5000.';

$_lang['setting_modxcomments.edit_time']='Edit/delete window';
$_lang['setting_modxcomments.edit_time_desc']='Number of seconds after posting during which an author may edit or delete their own comment. Authenticated users are matched by user ID; guests are matched by a secure ownership cookie/hash. 900 seconds = 15 minutes.';

$_lang['setting_modxcomments.rate_limit_count']='Rate-limit comment count';
$_lang['setting_modxcomments.rate_limit_count_desc']='Maximum number of comments accepted from the same hashed IP during the rate-limit window. Default: 5.';

$_lang['setting_modxcomments.rate_limit_window']='Rate-limit window';
$_lang['setting_modxcomments.rate_limit_window_desc']='Rate-limit time window in seconds. Default: 60.';

$_lang['setting_modxcomments.guest_status']='Default guest comment status';
$_lang['setting_modxcomments.guest_status_desc']='Status assigned to newly submitted guest comments. Use "published" for immediate publication or "pending" for moderation.';

$_lang['setting_modxcomments.user_status']='Default authenticated-user comment status';
$_lang['setting_modxcomments.user_status_desc']='Status assigned to new comments submitted by authenticated MODX web users. Use "published" or "pending".';

$_lang['setting_modxcomments.captcha_enabled']='Enable CAPTCHA';
$_lang['setting_modxcomments.captcha_enabled_desc']='Protect the comment form with the selected CAPTCHA provider.';
$_lang['setting_modxcomments.captcha_provider']='CAPTCHA provider';
$_lang['setting_modxcomments.captcha_provider_desc']='CAPTCHA provider: none, turnstile, hcaptcha, recaptcha, or yandex.';
$_lang['setting_modxcomments.captcha_guests_only']='CAPTCHA for guests only';
$_lang['setting_modxcomments.captcha_guests_only_desc']='If enabled, CAPTCHA is required only for unauthenticated visitors.';

$_lang['setting_modxcomments.hcaptcha_site_key']='hCaptcha site key';
$_lang['setting_modxcomments.hcaptcha_site_key_desc']='Public hCaptcha site key.';
$_lang['setting_modxcomments.hcaptcha_secret_key']='hCaptcha secret key';
$_lang['setting_modxcomments.hcaptcha_secret_key_desc']='Private hCaptcha secret used for server-side verification.';

$_lang['setting_modxcomments.recaptcha_version']='Google reCAPTCHA version';
$_lang['setting_modxcomments.recaptcha_version_desc']='Use v2 for the visible checkbox widget or v3 for invisible score-based verification.';
$_lang['setting_modxcomments.recaptcha_site_key']='Google reCAPTCHA site key';
$_lang['setting_modxcomments.recaptcha_site_key_desc']='Public Google reCAPTCHA site key.';
$_lang['setting_modxcomments.recaptcha_secret_key']='Google reCAPTCHA secret key';
$_lang['setting_modxcomments.recaptcha_secret_key_desc']='Private Google reCAPTCHA secret used for server-side verification.';
$_lang['setting_modxcomments.recaptcha_min_score']='reCAPTCHA v3 minimum score';
$_lang['setting_modxcomments.recaptcha_min_score_desc']='Minimum accepted reCAPTCHA v3 score from 0 to 1. Default: 0.5.';

$_lang['setting_modxcomments.yandex_client_key']='Yandex SmartCaptcha client key';
$_lang['setting_modxcomments.yandex_client_key_desc']='Client-side key used to render Yandex SmartCaptcha.';
$_lang['setting_modxcomments.yandex_server_key']='Yandex SmartCaptcha server key';
$_lang['setting_modxcomments.yandex_server_key_desc']='Server-side key used to verify Yandex SmartCaptcha tokens.';

$_lang['setting_modxcomments.turnstile_enabled']='Enable Cloudflare Turnstile';
$_lang['setting_modxcomments.turnstile_enabled_desc']='Enable Cloudflare Turnstile verification for comment submission. Site key and secret key must also be configured.';

$_lang['setting_modxcomments.turnstile_site_key']='Turnstile site key';
$_lang['setting_modxcomments.turnstile_site_key_desc']='Public Cloudflare Turnstile site key used by the frontend widget.';

$_lang['setting_modxcomments.turnstile_secret_key']='Turnstile secret key';
$_lang['setting_modxcomments.turnstile_secret_key_desc']='Private Cloudflare Turnstile secret used only for server-side verification. Do not expose this value publicly.';

$_lang['setting_modxcomments.turnstile_guests_only']='Turnstile for guests only';
$_lang['setting_modxcomments.turnstile_guests_only_desc']='If enabled, Turnstile is required only for guests. Authenticated MODX web users can submit without CAPTCHA.';


$_lang['setting_modxcomments.notify_admin']='Notify administrator';
$_lang['setting_modxcomments.notify_admin_desc']='If enabled, send an email notification for every newly submitted comment, including comments that are pending moderation. Uses the standard MODX mail/SMTP configuration.';

$_lang['setting_modxcomments.notify_admin_email']='Administrator notification email';
$_lang['setting_modxcomments.notify_admin_email_desc']='Email address that receives new-comment notifications. If empty, the MODX system setting "emailsender" is used.';

$_lang['setting_modxcomments.notify_replies']='Notify authors about replies';
$_lang['setting_modxcomments.notify_replies_desc']='If enabled, email the author of the parent comment when a reply becomes published. Pending replies are not emailed until a moderator publishes them.';


$_lang['modxcomments.admin']='Admin';
$_lang['modxcomments.admin_reply']='Administrator reply';
$_lang['modxcomments.reply_to']='Reply to';
$_lang['modxcomments.thread_root']='Thread root';


$_lang['setting_modxcomments.threads_per_page']='Root threads per page';
$_lang['setting_modxcomments.threads_per_page_desc']='Number of root comment threads shown on one frontend page. All visible replies belonging to those roots are loaded together, so a reply tree is never split between pages. Default: 20.';

$_lang['setting_modxcomments.resource_signing_key']='Resource signing key';
$_lang['setting_modxcomments.resource_signing_key_desc']='Private HMAC key used to bind the public comments API to resources where the ModxComments snippet is rendered. Generated automatically during installation. Do not expose or change it casually.';

$_lang['area_modxcomments_templates']='Widget and email Chunks';
$_lang['area_modxcomments_internal']='Internal data';
$_lang['setting_modxcomments.installed_elements']='Installed elements';
$_lang['setting_modxcomments.installed_elements_desc']='Used to update and remove stock templates. Leave this value unchanged.';
$_lang['setting_modxcomments.tpl_shell']='Widget layout and list';
$_lang['setting_modxcomments.tpl_shell_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsShell, enter the new name and clear the cache. The default is ModxCommentsShell.';
$_lang['setting_modxcomments.tpl_form']='Comment form';
$_lang['setting_modxcomments.tpl_form_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsForm, enter the new name and clear the cache. The default is ModxCommentsForm.';
$_lang['setting_modxcomments.tpl_toolbar']='Link and emoji toolbar';
$_lang['setting_modxcomments.tpl_toolbar_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsToolbar, enter the new name and clear the cache. The default is ModxCommentsToolbar.';
$_lang['setting_modxcomments.tpl_emoji']='Emoji button';
$_lang['setting_modxcomments.tpl_emoji_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmoji, enter the new name and clear the cache. The default is ModxCommentsEmoji.';
$_lang['setting_modxcomments.tpl_notice']='Sign-in prompt';
$_lang['setting_modxcomments.tpl_notice_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsNotice, enter the new name and clear the cache. The default is ModxCommentsNotice.';
$_lang['setting_modxcomments.tpl_empty']='Empty list';
$_lang['setting_modxcomments.tpl_empty_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmpty, enter the new name and clear the cache. The default is ModxCommentsEmpty.';
$_lang['setting_modxcomments.tpl_comment']='Comment card';
$_lang['setting_modxcomments.tpl_comment_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsComment, enter the new name and clear the cache. The default is ModxCommentsComment.';
$_lang['setting_modxcomments.tpl_header']='Author and comment header';
$_lang['setting_modxcomments.tpl_header_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsHeader, enter the new name and clear the cache. The default is ModxCommentsHeader.';
$_lang['setting_modxcomments.tpl_time']='Date and time';
$_lang['setting_modxcomments.tpl_time_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsTime, enter the new name and clear the cache. The default is ModxCommentsTime.';
$_lang['setting_modxcomments.tpl_quote']='Reply quote';
$_lang['setting_modxcomments.tpl_quote_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsQuote, enter the new name and clear the cache. The default is ModxCommentsQuote.';
$_lang['setting_modxcomments.tpl_footer']='Actions and votes';
$_lang['setting_modxcomments.tpl_footer_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsFooter, enter the new name and clear the cache. The default is ModxCommentsFooter.';
$_lang['setting_modxcomments.tpl_edit']='Comment editor';
$_lang['setting_modxcomments.tpl_edit_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEdit, enter the new name and clear the cache. The default is ModxCommentsEdit.';
$_lang['setting_modxcomments.tpl_delete']='Delete confirmation';
$_lang['setting_modxcomments.tpl_delete_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsDelete, enter the new name and clear the cache. The default is ModxCommentsDelete.';
$_lang['setting_modxcomments.tpl_deleted']='Deleted comment';
$_lang['setting_modxcomments.tpl_deleted_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsDeleted, enter the new name and clear the cache. The default is ModxCommentsDeleted.';
$_lang['setting_modxcomments.tpl_pagination']='Pagination';
$_lang['setting_modxcomments.tpl_pagination_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsPagination, enter the new name and clear the cache. The default is ModxCommentsPagination.';
$_lang['setting_modxcomments.tpl_email_admin_subject']='Admin email subject';
$_lang['setting_modxcomments.tpl_email_admin_subject_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmailAdminSubject, enter the new name and clear the cache. The default is ModxCommentsEmailAdminSubject.';
$_lang['setting_modxcomments.tpl_email_admin_body']='Admin email body';
$_lang['setting_modxcomments.tpl_email_admin_body_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmailAdminBody, enter the new name and clear the cache. The default is ModxCommentsEmailAdminBody.';
$_lang['setting_modxcomments.tpl_email_reply_subject']='Reply email subject';
$_lang['setting_modxcomments.tpl_email_reply_subject_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmailReplySubject, enter the new name and clear the cache. The default is ModxCommentsEmailReplySubject.';
$_lang['setting_modxcomments.tpl_email_reply_body']='Reply email body';
$_lang['setting_modxcomments.tpl_email_reply_body_desc']='Enter a Chunk name without MODX tags. To customize, copy ModxCommentsEmailReplyBody, enter the new name and clear the cache. The default is ModxCommentsEmailReplyBody.';

// Moderation workspace
$_lang['modxcomments.manager_markup_error']='Could not load the ModxComments workspace. Check the package installation and elements/templates/home.tpl.';
$_lang['modxcomments.resource_comments']='Comments on resource';
$_lang['modxcomments.find']='Search name, email or text';
$_lang['modxcomments.date_locale']='en';
$_lang['modxcomments.published_one']='Published';
$_lang['modxcomments.deleted_one']='Deleted';
$_lang['modxcomments.today']='Today';
$_lang['modxcomments.yesterday']='Yesterday';
$_lang['modxcomments.thread']='Discussion';
$_lang['modxcomments.open_thread']='View discussion';
$_lang['modxcomments.message_resource']='Comment and resource';
$_lang['modxcomments.open_site']='View on site';
$_lang['modxcomments.edit_resource']='Edit resource in MODX';
$_lang['modxcomments.copy_link']='Copy link';
$_lang['modxcomments.copy_email']='Copy email';
$_lang['modxcomments.copied']='Copied';
$_lang['modxcomments.copy_failed']='Could not copy';
$_lang['modxcomments.close']='Close';
$_lang['modxcomments.cancel']='Cancel';
$_lang['modxcomments.refresh']='Refresh';
$_lang['modxcomments.compact']='Compact view';
$_lang['modxcomments.regular']='Comfortable view';
$_lang['modxcomments.select_page']='Select page';
$_lang['modxcomments.select']='Select comment';
$_lang['modxcomments.selected']='Selected';
$_lang['modxcomments.updated_count']='Updated';
$_lang['modxcomments.clear_selection']='Deselect';
$_lang['modxcomments.first']='First page';
$_lang['modxcomments.prev']='Previous page';
$_lang['modxcomments.next']='Next page';
$_lang['modxcomments.last']='Last page';
$_lang['modxcomments.per_page']='Per page';
$_lang['modxcomments.of']='of';
$_lang['modxcomments.empty']='No comments yet';
$_lang['modxcomments.no_match']='No matches';
$_lang['modxcomments.reviewed']='All comments reviewed';
$_lang['modxcomments.reset_filters']='Reset filters';
$_lang['modxcomments.loading']='Loading…';
$_lang['modxcomments.retry']='Retry';
$_lang['modxcomments.edited']='Edited';
$_lang['modxcomments.reply']='Reply';
$_lang['modxcomments.reply_text']='Reply text';
$_lang['modxcomments.reply_publish']='Publish reply';
$_lang['modxcomments.reply_sent']='Reply published';
$_lang['modxcomments.reply_limit']='Maximum reply depth reached';
$_lang['modxcomments.votes_up']='Upvotes';
$_lang['modxcomments.votes_down']='Downvotes';
$_lang['modxcomments.soft_confirm']='Selected comments will lose their text permanently. Replies will stay in the discussion.';
$_lang['modxcomments.hard_confirm']='The selected comments, all their replies and associated votes will be permanently removed.';
$_lang['modxcomments.affected']='Total comments including replies';
$_lang['modxcomments.acknowledge']='I understand the threads will be permanently removed';
$_lang['modxcomments.selection_changed']='The thread changed. Please review it again.';
$_lang['modxcomments.confirm_bulk']='Apply this action to all selected comments?';
$_lang['modxcomments.access_denied']='Access denied. Reload the page and check your session.';
$_lang['modxcomments.failed']='Action failed. Check the data and try again.';
$_lang['modxcomments.comment_not_found']='Comment no longer available';
$_lang['modxcomments.resource_not_found']='Resource unavailable for posting';
$_lang['modxcomments.parent_not_found']='You can only reply to a published comment';
$_lang['modxcomments.content_required']='Enter a comment';
$_lang['modxcomments.content_too_long']='Comment too long';
$_lang['modxcomments.rate_limit_exceeded']='Too many replies. Try again later.';
$_lang['modxcomments.comment_create_cancelled']='A site plugin cancelled the reply';
$_lang['modxcomments.max_depth_reached']='Maximum reply depth reached';
$_lang['modxcomments.deleted_tab']='Deleted';
