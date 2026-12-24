<?php
$versionData=@include MODX_CORE_PATH.'docs/version.inc.php';
$fullVersion=is_array($versionData) && !empty($versionData['full_version'])
    ? (string)$versionData['full_version']
    : (is_array($versionData) && !empty($versionData['version']) ? (string)$versionData['version'] : '2.0.0');
$isModx3=version_compare($fullVersion,'3.0.0','>=');

$baseControllerClass=$isModx3
    ? 'MODX\\Revolution\\modExtraManagerController'
    : 'modExtraManagerController';

if(!class_exists('ModxCommentsManagerControllerBase',false)){
    class_alias($baseControllerClass,'ModxCommentsManagerControllerBase');
}

class ModxcommentsIndexManagerController extends ModxCommentsManagerControllerBase
{
    public function getLanguageTopics()
    {
        return array('modxcomments:default');
    }

    public function checkPermissions()
    {
        if (!$this->modx->user) return false;

        return (bool) $this->modx->user->get('sudo')
            || $this->modx->user->isMember('Administrator');
    }

    public function getPageTitle()
    {
        return $this->modx->lexicon('modxcomments');
    }

    public function loadCustomCssJs()
    {
        $assetsUrl=$this->modx->getOption(
            'modxcomments.assets_url',
            null,
            MODX_ASSETS_URL.'components/modxcomments/'
        );

        $this->addCss($assetsUrl.'mgr/css/mgr.css?v=1.2.1-pl');
        $this->addJavascript($assetsUrl.'mgr/js/mgr.js?v=1.2.1-pl');
    }

    public function process(array $scriptProperties = [])
    {
        // Both Manager versions accept HTML from process(). The shared shell is
        // static. Smarty can otherwise reuse a compiled pre-1.2 empty container
        // when the transport restores an older file timestamp on upgrade.
        $file = dirname(__DIR__) . '/elements/templates/home.tpl';
        $html = is_readable($file) ? file_get_contents($file) : false;
        if (!$html || strpos($html, 'class="mcm"') === false) {
            $this->failure($this->modx->lexicon('modxcomments.manager_markup_error'));
            return '';
        }
        return $html;
    }
}
