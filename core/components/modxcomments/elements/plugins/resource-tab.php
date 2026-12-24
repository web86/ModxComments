<?php
// Loaded by the OnDocFormPrerender plugin for an existing resource only.
if (empty($resource) || empty($id) || (int) $resource->get('id') !== (int) $id) return;
$user = $modx->getAuthenticatedUser('mgr');
if (!$user || (!$user->get('sudo') && !$user->isMember('Administrator'))) return;

$markup = file_get_contents(dirname(__DIR__) . '/templates/home.tpl');
if (!$markup) return;
$assets = $modx->getOption('modxcomments.assets_url', null, MODX_ASSETS_URL . 'components/modxcomments/');
$modx->controller->addLexiconTopic('modxcomments:default');
$modx->controller->addCss($assets . 'mgr/css/mgr.css?v=1.2.1-pl');
$modx->controller->addHtml('<script>window.ModxCommentsTab=' . json_encode([
    'resource' => (int) $id, 'html' => $markup,
], JSON_HEX_TAG | JSON_HEX_AMP) . ';</script>');
$modx->controller->addLastJavascript($assets . 'mgr/js/mgr.js?v=1.2.1-pl');
