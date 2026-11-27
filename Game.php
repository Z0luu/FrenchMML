<?php
	class Game {
		private int $id;
		private string $name;
		private string $url;
		private string $description;
		private array  $creators;
		
		private array  $modes;
		
		public function __construct(
			int $id,
			string $name,
			string $url,
			string $description,
			array $creators
		) {
			$this->id          = $id;
			$this->name        = $name;
			$this->url         = $url;
			$this->description = $description;
			$this->creators    = $creators;
		}
		
		public function getId(): int {
			return $this->id;
		}
		
		public function getName(): string {
			return $this->name;
		}
		
		public function getUrl(): string {
			return $this->url;
		}
		
		public function getDescription(): int {
			return $this->description;
		}
		
		public function getCreators(): array {
			return $this->creators;
		}
		
		public function getModes(): array {
			return $this->modes;
		}
		
		public function AddMode(Mode $mode): void {
			$this->mode[] = $mode;
		}
}