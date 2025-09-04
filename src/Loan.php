<?php
namespace Erick\Biblioteca;

class Loan {
	private Book $book;
	private \DateTime $date;

	public function __construct(Book $book) {
		$this->book = $book;
		$this->date = new \DateTime();
	}

	public function getBook(): Book {
		return $this->book;
	}

	public function getDate(): \DateTime {
		return $this->date;
	}
}