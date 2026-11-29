<?php
	class Maxmode {
		private array $records = [];

		public function __construct(
			private int    $id,
			private string $name,
			private string $description,
			private Record $verificationRecord,
			private int    $MLRanking,
			private int    $ULRanking,
			private int    $length,
			private Game   $game
		) {}
		
		public function getId(): int {
			return $this->id;
		}
		
		public function getName(): string {
			return $this->name;
		}
		
		public function getLength(): int {
			return $this->length;
		}
		
		public function getVerifier(): Player {
			return $this->verificationRecord->getPlayer();
		}

		public function getMLRanking(): int {
			return $this->MLRanking;
		}

		public function getULRanking(): int {
			return $this->ULRanking;
		}
		
		public function getRecords(): array {
			return $this->records;
		}

		public function addRecord(Record $record): void {
			$this->records[] = $record;
		}

		public function getMLPoints(): float {
			return self::getPointsForRank($this->MLRanking);
		}

		public function getULPoints(): float {
			return self::getPointsForRank($this->ULRanking);
		}

		public static function getPointsFromRank(int $rank): float {
			if ($rank < 1 || $rank > 150) {
				return 0.0;
			}
			return max(0.0, round(500 - 50 * (log($rank) ** 1.42), 1));
		}
	}