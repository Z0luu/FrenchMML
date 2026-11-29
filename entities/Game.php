<?php
	class Game {
		private array  $modes;
		
		public function __construct(
			private int    $id,
			private string $name,
			private string $url,
			private array  $creators
		) {}
		
		public function getId(): int {
			return $this->id;
		}
		
		public function getName(): string {
			return $this->name;
		}
		
		public function getUrl(): string {
			return $this->url;
		}
		
		public function getCreators(): array {
			return $this->creators;
		}
		
		public function getModes(): array {
			return $this->modes;
		}
		
		public function addMode(Mode $mode): void {
			$this->mode[] = $mode;
		}
}

?>