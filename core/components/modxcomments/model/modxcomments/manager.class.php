<?php
/**
 * Shared manager operations. Each MODX processor supplies its own model names
 * and a fixed operation. The public connector never loads this trait.
 */
trait ModxCommentsManagerActions
{
    private $mcService;
    private $mcResource;
    private $mcTable;
    private $mcVotes;
    private $mcResources = [];
    private $mcAdmins = [];

    public function process()
    {
        $admin = $this->modx->getAuthenticatedUser('mgr');
        if (!$admin || (!$admin->get('sudo') && !$admin->isMember('Administrator'))) {
            return $this->failure('access_denied');
        }
        require_once __DIR__ . '/modxcomments.class.php';
        $scope = $this->getProperty('resource', null);
        if ($scope !== null && (!is_scalar($scope) || !preg_match('/^[1-9][0-9]{0,9}$/D', (string) $scope))) {
            return $this->failure('resource_not_found');
        }
        $this->mcResource = (int) $scope;
        $this->mcService = new ModxComments($this->modx);
        $this->mcTable = $this->modx->getTableName(self::MC_COMMENT);
        $this->mcVotes = $this->modx->getTableName(self::MC_VOTE);
        $this->modx->exec('SET NAMES utf8mb4 COLLATE utf8mb4_unicode_ci');

        try {
            switch (self::MC_OPERATION) {
                case 'getlist':
                    // Keep the existing ExtJS envelope, including top-level total.
                    return json_encode(['success' => true] + $this->mcList(), JSON_INVALID_UTF8_SUBSTITUTE);
                case 'thread':
                    return $this->success('', $this->mcThread());
                case 'reply':
                    return $this->success('', $this->mcReply($admin));
                case 'hardremove':
                    return $this->success('', $this->mcHardRemove($this->mcIds()));
                case 'remove':
                case 'status':
                    return $this->success('', $this->mcModerate($this->mcIds()));
            }
        } catch (InvalidArgumentException $e) {
            return $this->failure($e->getMessage());
        }
        return $this->failure('invalid_action');
    }

    private function mcQuery($sql, array $params = [])
    {
        $statement = $this->modx->prepare($sql);
        if (!$statement || !$statement->execute($params)) {
            throw new RuntimeException('Manager query failed');
        }
        return $statement;
    }

    private function mcList()
    {
        $limit = max(1, min(100, (int) $this->getProperty('limit', 20)));
        $start = max(0, (int) $this->getProperty('start', 0));
        $query = trim((string) $this->getProperty('query', ''));
        $status = (string) $this->getProperty('status', '');
        $counts = ['published' => 0, 'pending' => 0, 'spam' => 0, 'deleted' => 0];
        if ($status !== '' && !isset($counts[$status])) {
            throw new InvalidArgumentException('invalid_status');
        }

        $where = '1=1';
        $params = [];
        if ($query !== '') {
            $where = '(c.author_name LIKE ? OR c.author_email LIKE ? OR c.content LIKE ?)';
            $params = array_fill(0, 3, '%' . addcslashes($query, '%_\\') . '%');
        }
        if ($this->mcResource) {
            $where .= ' AND c.resource_id=?';
            $params[] = $this->mcResource;
        }
        $grouped = $this->mcQuery("SELECT c.status, COUNT(*) FROM {$this->mcTable} c WHERE $where GROUP BY c.status", $params);
        foreach ($grouped->fetchAll(PDO::FETCH_NUM) as $pair) {
            $counts[$pair[0]] = (int) $pair[1];
        }
        $counts['all'] = array_sum($counts);
        $total = $counts[$status ?: 'all'];
        if ($status !== '') {
            $where .= ' AND c.status=?';
            $params[] = $status;
        }
        if ($start >= $total) $start = intdiv(max(0, $total - 1), $limit) * $limit;
        $results = $this->mcRows($where, $params, 'c.thread_id DESC, c.path ASC, c.id ASC', $limit, $start, false);
        return compact('results', 'total', 'counts', 'start') + ['today' => date('Y-m-d'), 'yesterday' => date('Y-m-d', strtotime('yesterday'))];
    }

    private function mcTarget()
    {
        $id = (int) $this->getProperty('id', 0);
        $target = $id > 0 ? $this->modx->getObject(self::MC_COMMENT, $id) : null;
        if (!$target || ($this->mcResource && (int) $target->get('resource_id') !== $this->mcResource)) throw new InvalidArgumentException('comment_not_found');
        return $target;
    }

    private function mcThread()
    {
        $target = $this->mcTarget();
        $where = 'c.thread_id=? AND c.resource_id=? AND c.context_key=?';
        $params = [$target->get('thread_id'), $target->get('resource_id'), $target->get('context_key')];
        if (!$params[0]) {
            $where = 'c.id=?';
            $params = [$target->get('id')];
        }
        $limit = 30;
        $count = $this->mcQuery("SELECT COUNT(*), SUM(c.path < ?) FROM {$this->mcTable} c WHERE $where",
            array_merge([$target->get('path')], $params))->fetch(PDO::FETCH_NUM);
        $total = (int) $count[0];
        $page = max(0, min((int) $this->getProperty('page', intdiv((int) $count[1], $limit)), intdiv(max(0, $total - 1), $limit)));
        $results = $this->mcRows($where, $params, 'c.path ASC, c.id ASC', $limit, $page * $limit, true);
        return compact('results', 'total', 'page', 'limit') + [
            'maxDepth' => (int) $this->mcService->config['maxDepth'],
            'maxLength' => (int) $this->mcService->config['maxLength'],
        ];
    }

    private function mcRows($where, $params, $order, $limit, $start, $detail)
    {
        // Never serialize ownership tokens, IP hashes or private vote records.
        $content = $detail ? 'c.content' : 'LEFT(c.content, 320)';
        $votes = $detail ? ", (SELECT COUNT(*) FROM {$this->mcVotes} v WHERE v.comment_id=c.id AND v.value=1) AS upvotes,
            (SELECT COUNT(*) FROM {$this->mcVotes} v WHERE v.comment_id=c.id AND v.value=-1) AS downvotes" : '';
        $rows = $this->mcQuery("SELECT c.id,c.resource_id,c.context_key,c.user_id,c.parent_id,c.thread_id,c.depth,c.path,
            c.author_name,c.author_email,c.status,c.createdon,c.editedon,$content AS content,
            p.author_name AS parent_author,LEFT(p.content,120) AS parent_excerpt $votes
            FROM {$this->mcTable} c LEFT JOIN {$this->mcTable} p ON p.id=c.parent_id AND p.resource_id=c.resource_id AND p.context_key=c.context_key
            WHERE $where ORDER BY $order LIMIT $limit OFFSET $start", $params)->fetchAll(PDO::FETCH_ASSOC);

        foreach ($rows as &$row) {
            $rid = (int) $row['resource_id'];
            $uid = (int) $row['user_id'];
            if (!isset($this->mcResources[$rid])) {
                $resource = $this->modx->getObject(self::MC_CORE . 'modResource', $rid);
                $this->mcResources[$rid] = [
                    'resource_title' => $resource ? $resource->get('pagetitle') : '#'.$rid,
                    'resource_url' => $resource ? $this->modx->makeUrl($rid, $resource->get('context_key'), '', 'full') : '',
                ];
            }
            if (!isset($this->mcAdmins[$uid])) {
                $user = $uid ? $this->modx->getObject(self::MC_CORE . 'modUser', $uid) : null;
                $this->mcAdmins[$uid] = $user && ($user->get('sudo') || $user->isMember('Administrator'));
            }
            $row += $this->mcResources[$rid];
            $row['is_admin'] = $this->mcAdmins[$uid];
        }
        return $rows;
    }

    private function mcReply($admin)
    {
        $parent = $this->mcTarget();
        if ($parent->get('status') !== 'published') throw new InvalidArgumentException('parent_not_found');
        $resource = (int) $parent->get('resource_id');
        $context = (string) $parent->get('context_key');
        $service = $this->mcService;
        $user = $service->getCurrentUser();
        if (!$user['authenticated'] || $user['id'] !== (int) $admin->get('id')) {
            throw new InvalidArgumentException('access_denied');
        }
        // The authenticated manager publishes directly. Keep the ordinary create
        // checks, text rendering, events and reply notifications for this request.
        $service->config['captchaEnabled'] = false;
        $service->config['userStatus'] = 'published';
        try {
            $reply = $service->createComment([
                'resource' => $resource, 'context' => $context, 'parent' => (int) $parent->get('id'),
                'resource_token' => hash_hmac('sha256', $resource.'|'.$context, $service->config['resourceSigningKey']),
                'content' => (string) $this->getProperty('content', ''),
            ]);
        } catch (RuntimeException $e) {
            if (!in_array($e->getMessage(), ['rate_limit_exceeded','comment_create_cancelled','resource_not_found'], true)) throw $e;
            throw new InvalidArgumentException($e->getMessage());
        }
        return ['id' => (int) $reply['id']];
    }

    private function mcIds()
    {
        $raw = $this->getProperty('ids', $this->getProperty('id', ''));
        if (!is_scalar($raw) || !preg_match('/^[1-9][0-9]{0,9}(?:,[1-9][0-9]{0,9}){0,99}$/D', (string) $raw)) {
            throw new InvalidArgumentException('invalid_selection');
        }
        return array_unique(array_map('intval', explode(',', (string) $raw)));
    }

    private function mcModerate($ids)
    {
        $remove = self::MC_OPERATION === 'remove';
        $status = $remove ? 'deleted' : (string) $this->getProperty('status', '');
        if (!$remove && !in_array($status, ['published','pending','spam'], true)) {
            throw new InvalidArgumentException('invalid_status');
        }
        $criteria = ['id:IN' => $ids];
        if ($this->mcResource) $criteria['resource_id'] = $this->mcResource;
        $items = $this->modx->getCollection(self::MC_COMMENT, $criteria);
        if (count($items) !== count($ids)) throw new InvalidArgumentException('comment_not_found');
        $changed = 0;
        foreach ($items as $comment) {
            $old = $comment->get('status');
            // The text is erased on soft deletion and cannot be republished.
            if ($old === 'deleted' || $old === $status) continue;
            $comment->set('status', $status);
            if ($remove) {
                $comment->set('deletedon', date('Y-m-d H:i:s'));
                foreach (['content','content_html','content_hash'] as $field) $comment->set($field, '');
            }
            if (!$comment->save()) throw new InvalidArgumentException('comment_save_failed');
            $changed++;
            if ($status === 'published') {
                $this->mcService->notifyReplyAuthor($comment);
                $this->modx->invokeEvent('ModxCommentsOnCommentPublish', ['comment'=>$comment,'service'=>$this->mcService]);
            }
        }
        return ['changed'=>$changed];
    }

    private function mcHardRemove($roots)
    {
        // Recompute the entire union, including off-page descendants, on confirm.
        $confirm = (string) $this->getProperty('confirm', '');
        $lock = $confirm !== '' ? ' FOR UPDATE' : '';
        if ($lock) $this->mcQuery('START TRANSACTION');
        try {
            $scope = $this->mcResource ? ' AND resource_id=' . $this->mcResource : '';
            $selected = implode(',', $roots);
            $found = $this->mcQuery("SELECT id FROM {$this->mcTable} WHERE id IN ($selected)$scope$lock")->fetchAll(PDO::FETCH_COLUMN);
            if (count($found) !== count($roots)) throw new InvalidArgumentException('comment_not_found');
            $seen = array_fill_keys($roots, true);
            $pending = $roots;
            while ($pending) {
                $ids = implode(',', $pending);
                $children = $this->mcQuery("SELECT id FROM {$this->mcTable} WHERE parent_id IN ($ids)$scope$lock")->fetchAll(PDO::FETCH_COLUMN);
                $pending = [];
                foreach ($children as $child) {
                    if (!isset($seen[$child])) {
                        $seen[$child] = true;
                        $pending[] = (int) $child;
                    }
                }
            }
            ksort($seen, SORT_NUMERIC);
            $ids = implode(',', array_keys($seen));
            $stamp = hash('sha256', $ids);
            if (!$lock) return ['affected'=>count($seen), 'confirm'=>$stamp];
            if (!hash_equals($stamp, $confirm)) throw new InvalidArgumentException('selection_changed');
            $this->mcQuery("DELETE FROM {$this->mcVotes} WHERE comment_id IN ($ids)");
            $deleted = $this->mcQuery("DELETE FROM {$this->mcTable} WHERE id IN ($ids)")->rowCount();
            if ($deleted !== count($seen)) throw new InvalidArgumentException('selection_changed');
            $this->mcQuery('COMMIT');
            return ['deleted'=>$deleted];
        } catch (Throwable $e) {
            if ($lock) $this->modx->exec('ROLLBACK');
            throw $e;
        }
    }
}
