<?php
// Model the Manager rendering order when Smarty still holds the 1.1.0 shell.
define('MODX_CORE_PATH', dirname(__DIR__) . '/core/');
class modExtraManagerController
{
    public function getTemplateFile()
    {
        return '';
    }

    public function process(array $scriptProperties = [])
    {
    }
}

require MODX_CORE_PATH . 'components/modxcomments/controllers/index.class.php';
$controller = new ModxcommentsIndexManagerController();
$content = $controller->process();
if ($controller->getTemplateFile() !== '') {
    // A nonempty template path makes MODX replace the process() result.
    $content = '<div id="modxcomments-panel-home-div"></div>';
}
$shell = file_get_contents(MODX_CORE_PATH . 'components/modxcomments/elements/templates/home.tpl');
if ($content !== $shell || strpos($content, 'class="mcm-list"') === false) {
    throw new RuntimeException('The comments page must render the full workspace independently of the Smarty cache.');
}
echo "Manager shell renders without the old compiled template.\n";
