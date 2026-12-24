<?php
/** Shared by the installer, cached snippet and both mail services. */
final class ModxCommentsChunks
{
    public const FRONTEND = [
        'shell' => 'ModxCommentsShell',
        'form' => 'ModxCommentsForm',
        'toolbar' => 'ModxCommentsToolbar',
        'emoji' => 'ModxCommentsEmoji',
        'notice' => 'ModxCommentsNotice',
        'empty' => 'ModxCommentsEmpty',
        'comment' => 'ModxCommentsComment',
        'header' => 'ModxCommentsHeader',
        'time' => 'ModxCommentsTime',
        'quote' => 'ModxCommentsQuote',
        'footer' => 'ModxCommentsFooter',
        'edit' => 'ModxCommentsEdit',
        'delete' => 'ModxCommentsDelete',
        'deleted' => 'ModxCommentsDeleted',
        'pagination' => 'ModxCommentsPagination',
    ];

    public const EMAIL = [
        'email_admin_subject' => 'ModxCommentsEmailAdminSubject',
        'email_admin_body' => 'ModxCommentsEmailAdminBody',
        'email_reply_subject' => 'ModxCommentsEmailReplySubject',
        'email_reply_body' => 'ModxCommentsEmailReplyBody',
    ];

    public static function source($key)
    {
        $file = isset(self::FRONTEND[$key]) ? 'frontend.' . $key : str_replace('_', '.', $key);
        return file_get_contents(__DIR__ . '/chunks/' . $file . '.tpl');
    }

    private static function candidates($modx, $key, $default)
    {
        $custom = trim((string) $modx->getOption('modxcomments.tpl_' . $key, null, ''));
        return $custom !== '' && $custom !== $default ? [$custom, $default] : [$default];
    }

    public static function frontend($modx)
    {
        $templates = [];
        foreach (self::FRONTEND as $key => $default) {
            foreach (self::candidates($modx, $key, $default) as $name) {
                $output = trim((string) $modx->getChunk($name));
                if ($output !== '') {
                    $templates[$key] = $output;
                    break;
                }
            }
            if (!isset($templates[$key])) {
                $templates[$key] = trim(self::source($key));
            }
        }
        return $templates;
    }

    public static function email($modx, $key, array $placeholders, $fallback)
    {
        foreach ($placeholders as $field => $value) {
            if (is_scalar($value) || $value === null) {
                $placeholders[$field] = str_replace(['[[', ']]'], ['[ [', '] ]'], (string) $value);
            }
        }
        foreach (self::candidates($modx, $key, self::EMAIL[$key]) as $name) {
            $rendered = (string) $modx->getChunk($name, $placeholders);
            if (trim($rendered) !== '') return $rendered;
        }
        return $fallback;
    }
}
