<?php
namespace Erick\Biblioteca;

class Book {
    private string $title;
    private Author $author;
    private Category $category;
    private bool $available;

    public function __construct(string $title, Author $author, Category $category) {
        $this->title = $title;
        $this->author = $author;
        $this->category = $category;
        $this->available = true;
    }

    public function getTitle(): string {
        return $this->title;
    }

    public function getAuthor(): Author {
        return $this->author;
    }

    public function getCategory(): Category {
        return $this->category;
    }

    public function isAvailable(): bool {
        return $this->available;
    }

    public function setAvailable(bool $available): void {
        $this->available = $available;
    }
}