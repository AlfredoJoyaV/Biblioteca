<?php
namespace Erick\Biblioteca;

class Library {
	private array $books = [];
	private array $loans = [];

	public function addBook(string $title, string $authorName, string $categoryName): void {
		$author = new Author($authorName);
		$category = new Category($categoryName);
		$book = new Book($title, $author, $category);
		$this->books[] = $book;
	}

	public function searchBooks(string $query): array {
		$results = [];
		foreach ($this->books as $book) {
			if (stripos($book->getTitle(), $query) !== false ||
				stripos($book->getAuthor()->getName(), $query) !== false ||
				stripos($book->getCategory()->getName(), $query) !== false) {
				$results[] = $book;
			}
		}
		return $results;
	}

	public function loanBook(string $title): bool {
		foreach ($this->books as $book) {
			if ($book->getTitle() === $title && $book->isAvailable()) {
				$book->setAvailable(false);
				$this->loans[] = new Loan($book);
				return true;
			}
		}
		return false;
	}
}