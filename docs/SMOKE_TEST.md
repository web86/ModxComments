# Manual smoke test

After `php _build/build.schema.php` and creating the `ModxComments` snippet:

1. Open a resource containing `[[ModxComments]]`.
2. In browser DevTools → Network confirm two GET requests:
   - `action=web/init`
   - `action=web/comment/getlist`
3. Submit a root comment and confirm a POST to `action=web/comment/create` with `X-ModxComments-CSRF`.
4. Reply to it. Confirm the returned list contains increasing `depth` and sortable tree order.
5. Clear the MODX site cache, load the page once, then reload it from cache and add another comment. The new comment should appear without clearing the page cache.
6. Enter `<script>alert(1)</script> https://example.com 😀`. The script markup must render as text; the HTTP URL may become a safe link; emoji should remain intact.
7. Send more than the configured rate limit from the same client IP within the window and confirm `rate_limit_exceeded`.
8. Open the same resource in a guest session and in an authenticated web-user session; `web/init` should report each session independently even when the resource HTML itself is cached.

## Template lifecycle on MODX 2.8 and 3.0–3.2

Use disposable sites with the same transport ZIP. Run the following checks on each MODX line.

1. Install the package on a clean site. Confirm 15 frontend Chunks in ModxComments → Frontend, four email Chunks under ModxComments and 19 `tpl_*` settings. Render the cached snippet twice and post a guest comment.
2. Uninstall. Check for stale rendered widgets in the resource cache and leftover settings, events, menu, namespace, snippet, component files, stock Chunks or empty categories. The comment and vote tables must remain.
3. On a separate site install 1.0.2-pl. Create a comment and vote, edit an email Chunk and create a Chunk called `ModxCommentsNotice` outside the component category. Record the signing key privately. Upgrade and verify all of these values and the original Chunk IDs.
4. Select copies of the comment and email templates. Test a nonexistent header name and a blank form setting. Modify `ModxCommentsEmpty` directly. Reinstall the new version and verify selections, edited Chunks and fallbacks. Check that the comment copy appears on the page and email placeholders are escaped.
5. Uninstall and verify the custom copies, edited originals, colliding name and their category assignments are unchanged. Confirm unmodified managed Chunks are gone.

## Manager moderation on MODX 2 and 3

Use a clean installation and a separate upgrade from 1.1.0-pl per MODX line. Use test data only. Include a published discussion with votes, a pending reply, a long comment, a second resource with its own discussion and an empty resource.

1. Open Extras → Comments as an administrator. Try 800, 1024, 1280, 1440 and 1920 pixels with the resource tree visible and hidden. Check the status counts, pagination, density setting, search and reset. Verify both English and Russian labels.
2. Open a reply. Check its parent, full text, votes and date. Verify the list returns on Escape at narrow widths. Copy a published comment link and open it on a site with multiple pages of discussions. The correct thread should load and the target should be highlighted.
3. Test publishing, moving back to pending, marking spam and bulk actions. Check that deleting text preserves the children. For permanent deletion select both a parent and a child and check that descendants count once. Add another reply in a different session before confirming. The stale confirmation must leave all messages intact.
4. In the editor, change the resource title without saving and switch to Comments. Confirm the list loads only after activation. Verify counts and search for each resource independently. Reply, change status and go back to the document. The unsaved title must be intact. The site should show the reply only on the intended resource.
5. Check an empty saved resource and a new unsaved resource. The former should show zero counts and the latter should have no tab. Confirm that scoped operations reject an ID from a different resource, including a mixed bulk selection.
6. Uninstall the package. Check the editor still opens and the managed plugin and OnDocFormPrerender binding are gone. Ensure edited Chunks, unrelated plugins, comments and votes are retained.

## Upgrade with an existing Manager template cache

On both MODX generations, install 1.1.0-pl and open Extras → Comments with test comments. Verify the old grid actually renders before upgrading. Keep the manager session and the compiled Smarty template in place. Test both a direct upgrade to 1.2.1-pl and an upgrade through 1.2.0-pl. Without clearing the cache, reload the same URL. Check that the response contains the workspace, that the list request succeeds, and that the rows and resource tab work. Confirm that pre-existing comments, votes and template customizations are still present.
