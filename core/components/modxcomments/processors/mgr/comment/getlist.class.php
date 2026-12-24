<?php
require_once dirname(__DIR__, 3) . '/model/modxcomments/manager.class.php';

class ModxCommentsMgrCommentGetListProcessor extends modProcessor
{
    use ModxCommentsManagerActions;

    private const MC_CORE = '';
    private const MC_COMMENT = 'ModxCommentsComment';
    private const MC_VOTE = 'ModxCommentsVote';
    private const MC_OPERATION = 'getlist';
}
return 'ModxCommentsMgrCommentGetListProcessor';
