<?php
namespace Erick\Biblioteca;

class Author {
	private string $name;

	public function __construct(string $name) {
		$this->name = $name;
	}

	public function getName(): string {
		return $this->name;
	}
}