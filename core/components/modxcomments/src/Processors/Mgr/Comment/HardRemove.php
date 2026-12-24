<?php
namespace ModxComments\Processors\Mgr\Comment;

use MODX\Revolution\Processors\Processor;
use ModxComments\Model\Comment;
use ModxComments\Model\Vote;

require_once dirname(__DIR__, 4) . '/model/modxcomments/manager.class.php';

class HardRemove extends Processor
{
    use \ModxCommentsManagerActions;

    private const MC_CORE = 'MODX\\Revolution\\';
    private const MC_COMMENT = Comment::class;
    private const MC_VOTE = Vote::class;
    private const MC_OPERATION = 'hardremove';
}
