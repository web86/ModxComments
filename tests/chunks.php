<?php
require dirname(__DIR__) . '/core/components/modxcomments/elements/chunks.php';

function expectChunk($ok, $message)
{
    if (!$ok) throw new RuntimeException($message);
}

$modx = new class {
    public $settings = [
        'modxcomments.tpl_comment' => ' SiteCard ',
        'modxcomments.tpl_header' => 'Missing',
        'modxcomments.tpl_form' => '',
        'modxcomments.tpl_email_reply_body' => 'SiteMail',
    ];

    public function getOption($key, $options, $default)
    {
        return $this->settings[$key] ?? $default;
    }

    public function getChunk($name, $values = [])
    {
        if ($name === 'SiteMail') return 'Reply ' . $values['content'];
        return [
            'SiteCard' => '<aside>{{html.content}}</aside>',
            'ModxCommentsHeader' => 'Stock header',
            'ModxCommentsForm' => 'Stock form',
            'ModxCommentsEmpty' => '   ',
        ][$name] ?? '';
    }
};

$templates = ModxCommentsChunks::frontend($modx);
expectChunk($templates['comment'] === '<aside>{{html.content}}</aside>', 'Site override');
expectChunk($templates['header'] === 'Stock header', 'Missing override');
expectChunk($templates['form'] === 'Stock form', 'Blank setting');
expectChunk(strpos($templates['empty'], 'mc-empty') !== false, 'Bundled fallback');
$mail = ModxCommentsChunks::email($modx, 'email_reply_body', ['content' => '[[++site_name]]'], 'fallback');
expectChunk($mail === 'Reply [ [++site_name] ]', 'Mail placeholder isolation');
expectChunk(ModxCommentsChunks::email($modx, 'email_admin_body', [], 'fallback') === 'fallback', 'Mail fallback');

foreach (['en', 'ru'] as $locale) {
    $_lang = [];
    require dirname(__DIR__) . "/core/components/modxcomments/lexicon/$locale/default.inc.php";
    require dirname(__DIR__) . "/core/components/modxcomments/lexicon/$locale/frontend.inc.php";
    foreach (ModxCommentsChunks::FRONTEND + ModxCommentsChunks::EMAIL as $key => $name) {
        $source = ModxCommentsChunks::source($key);
        expectChunk(trim($source) !== '', $name);
        expectChunk(!preg_match('/[\x{10000}-\x{10FFFF}]/u', $source), "utf8mb3: $name");
        $label = 'setting_modxcomments.tpl_' . $key;
        expectChunk(isset($_lang[$label], $_lang[$label . '_desc']), "$locale $label");
        preg_match_all('/{{t\.(\w+)}}/', $source, $matches);
        foreach ($matches[1] as $term) {
            expectChunk(isset($_lang['mc.' . $term]), "$locale $name $term");
        }
    }
}
echo "Chunk selection, fallbacks, email escaping, encoding and locales passed.\n";
