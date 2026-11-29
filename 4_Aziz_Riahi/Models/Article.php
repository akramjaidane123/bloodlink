<?php

class Article
{
    private $id;
    private $title;
    private $categoryId;
    private $content;
    private $authorId;
    private $createdAt;

    public function __construct($title = '', $categoryId = null, $content = '', $authorId = null, $id = null)
    {
        $this->id = $id;
        $this->title = $title;
        $this->categoryId = $categoryId;
        $this->content = $content;
        $this->authorId = $authorId;
        $this->createdAt = '';
    }

    public function getId() { return $this->id; }
    public function getTitle() { return $this->title; }
    public function getCategoryId() { return $this->categoryId; }
    public function getContent() { return $this->content; }
    public function getAuthorId() { return $this->authorId; }
    public function getCreatedAt() { return $this->createdAt; }

    public function setId($id) { $this->id = $id; }
    public function setTitle($title) { $this->title = $title; }
    public function setCategoryId($categoryId) { $this->categoryId = $categoryId; }
    public function setContent($content) { $this->content = $content; }
    public function setAuthorId($authorId) { $this->authorId = $authorId; }
    public function setCreatedAt($createdAt) { $this->createdAt = $createdAt; }

    public static function fromArray(array $d)
    {
        $objet = new self();
        $objet->setId(isset($d['id']) && $d['id'] !== '' ? (int) $d['id'] : null);
        $objet->setTitle(trim((string) ($d['title'] ?? '')));
        $objet->setCategoryId(isset($d['category_id']) && $d['category_id'] !== '' ? (int) $d['category_id'] : null);
        $objet->setContent(trim((string) ($d['content'] ?? '')));
        $objet->setAuthorId(isset($d['author_id']) && $d['author_id'] !== '' ? (int) $d['author_id'] : null);
        $objet->setCreatedAt((string) ($d['created_at'] ?? ''));
        return $objet;
    }

    public function toArray()
    {
        return [
            'id' => $this->id,
            'title' => $this->title,
            'category_id' => $this->categoryId,
            'content' => $this->content,
            'author_id' => $this->authorId,
            'created_at' => $this->createdAt,
        ];
    }
}
