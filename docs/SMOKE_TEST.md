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
