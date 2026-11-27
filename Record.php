<?php
	class Record {
		private Mode     $mode;
		private User     $user;
		
		private int      $time;
		private int      $power_left;
		private string   $url;
		private DateTime $date;
		private string   $comment;
		
		public function __construct(
			Mode     $mode,
			User     $user,
			int      $time,
			int      $power_left,
			string   $url,
			DateTime $date,
			string   $comment
		) {
			$this->mode       = $mode;
			$this->user       = $user;
			$this->time       = $time;
			$this->power_left = $power_left;
			$this->url        = $url;
			$this->date       = $date;
			$this->comment    = $comment;
		}
		
		public function getMode(): Mode {
			return $this->mode;
		}
		
		public function getUser(): User {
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