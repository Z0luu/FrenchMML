<?php
	class User {
		public function __construct(
			private int     $id,
			private string  $username,
			private string  $passwordHash,
			private ?string $avatarFile = null,
			private array   $records = []
		) {
			if (trim($this->username) === '') {
				throw new InvalidArgumentException('Username cannot be empty.');
			}
		}

		public function getId(): int {
			return $this->id;
		}

		public function getUsername(): string {
			return $this->username;
		}

		public function getPasswordHash(): string {
			return $this->passwordHash;
		}

		public function getAvatarFile(): ?string {
			return $this->avatarFile;
		}

		public function getRecords(): array {
			return $this->records;
		}

		public function addRecord(Record $record): void {
			$this->records = $record;
		}

		public static function withPassword(
			int $id,
			string $username,
			string $password,
			?string $avatarFile = null
		): self {
			return new self(
				$id,
				$username,
				self::hashPassword($password),
				$avatarFile
			);
		}

		private static function hashPassword(string $password): string {
			if ($password === '') {
				throw new InvalidArgumentException('Password cannot be empty.');
			}

			return password_hash($password, PASSWORD_DEFAULT);
		}
	}
