<?php
	class Maxmode {
		private Game         $game;
		private string       $name;
		
		private int          $length;

		private Verification $verification;
		private array        $records;
		
		public function __construct(
			int $id,
			string $name,
			int $length,
			Game $game
		) {
			$this->id     = $id;
			$this->name   = $name;
			$this->length = $length;
			$this->game   = $game;
		}
		
		public function getId(): int {
			return $this->id;
		}
		
		public function getName(): string {
			return $this->name;
		}
		
		public function getLength(): int {
			return $this->length;
		}
		
		public function getVerifier(): User {
			return $this->verification.getVerifier();
		}
		
		public function getRecords(): array {
			return $this->records;
		}
	}