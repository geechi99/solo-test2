<?php

class CategoryTree
{
    private PDO $pdo;

    public function __construct(PDO $pdo)
    {
        $this->pdo = $pdo;
    }

    public function getTree(): array
    {
        $stmt = $this->pdo->query("SELECT * FROM categories");
        $categories = $stmt->fetchAll(PDO::FETCH_ASSOC);

        $tree = [];
        $lookup = [];

        foreach ($categories as $cat) {
            $lookup[$cat['categories_id']] = [
                'id' => $cat['categories_id'],
                'parent_id' => $cat['parent_id'],
                'children' => []
            ];
        }

        foreach ($lookup as $id => $node) {
            if ($node['parent_id'] && isset($lookup[$node['parent_id']])) {
                $lookup[$node['parent_id']]['children'][$id] = &$lookup[$id];
            } else {
                $tree[$id] = &$lookup[$id];
            }
        }

        return $this->formatTree($tree);
    }

    private function formatTree(array $nodes): array
    {
        $result = [];
        foreach ($nodes as $id => $node) {
            if (!empty($node['children'])) {
                $result[$id] = $this->formatTree($node['children']);
            } else {
                $result[$id] = $id;
            }
        }
        return $result;
    }
}
