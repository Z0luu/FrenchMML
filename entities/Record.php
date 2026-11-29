<?php
	class Record {
		public function __construct(
			private Maxmode  $mode,
			private ?User    $user,
			private int      $time,
			private int      $power_left,
			private string   $url,
			private DateTime $date,
			private string   $comment
		) {}
		
		public function getMode(): Maxmode {
			return $this->mode;
		}
		
		public function getUser(): ?User {
			return $this->user;
		}
		
		public function getTime(): int {
			return $this->time;
		}
		
		public function getPowerLeft(): int {
			return $this->power_left;
		}
		
		public function getUrl(): string {
			return $this->url;
		}
		
		public function getDate(): DateTime {
			return $this->date;
		}
		
		public function getComment(): string {
			return $this->comment;
		}
	}