<?php

require_once __DIR__ . '/User.php';

class Comment
{
    private int $id;
    private string $content;
    private User $author;

    public function __construct(int $id, string $content, User $author)
    {
        if (trim($content) === '') {
            throw new InvalidArgumentException(
                'Le commentaire ne peut pas etre vide.'
            );
        }

        $this->id = $id;
        $this->content = $content;
        $this->author = $author;
    }

    public function getId(): int
    {
        return $this->id;
    }
    public function getContent(): string
    {
        return $this->content;
    }
    public function getAuthor(): User
    {
        return $this->author;
    }
}
