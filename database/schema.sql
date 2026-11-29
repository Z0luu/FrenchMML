SET FOREIGN_KEY_CHECKS = 0;

DROP TABLE IF EXISTS records;
DROP TABLE IF EXISTS modes;
DROP TABLE IF EXISTS game_creator;
DROP TABLE IF EXISTS creators;
DROP TABLE IF EXISTS games;
DROP TABLE IF EXISTS players;
DROP TABLE IF EXISTS users;

CREATE TABLE users (
	id            INT         UNSIGNED NOT NULL AUTO_INCREMENT,
	username      VARCHAR(50)          NOT NULL,
	password_hash VARCHAR(255)         NOT NULL,
	avatar_file   VARCHAR(255)         NULL,

	PRIMARY KEY                  (id),
	UNIQUE KEY uq_users_username (username)
);

CREATE TABLE players (
	id      INT          UNSIGNED NOT NULL AUTO_INCREMENT,
	name    VARCHAR(100)          NOT NULL,
	user_id INT          UNSIGNED NULL,

	PRIMARY KEY                            (id),
	UNIQUE KEY uq_players_name             (name),
	UNIQUE KEY uq_players_user             (user_id),
	CONSTRAINT fk_players_user FOREIGN KEY (user_id) REFERENCES users (id) ON DELETE SET NULL
);

CREATE TABLE creators (
	id   INT          UNSIGNED NOT NULL AUTO_INCREMENT,
	name VARCHAR(100)          NOT NULL,

	PRIMARY KEY                 (id),
	UNIQUE KEY uq_creators_name (name)
);

CREATE TABLE games (
	id   INT UNSIGNED NOT NULL AUTO_INCREMENT,
	name VARCHAR(150) NOT NULL,
	url  VARCHAR(255) NOT NULL,

	PRIMARY KEY              (id),
	UNIQUE KEY uq_games_name (name)
);

CREATE TABLE game_creator (
	game_id    INT UNSIGNED NOT NULL,
	creator_id INT UNSIGNED NOT NULL,

	PRIMARY KEY (game_id, creator_id),
	CONSTRAINT fk_gc_game    FOREIGN KEY (game_id)    REFERENCES games    (id) ON DELETE CASCADE,
	CONSTRAINT fk_gc_creator FOREIGN KEY (creator_id) REFERENCES creators (id) ON DELETE CASCADE
);

CREATE TABLE modes (
	id                     INT            UNSIGNED NOT NULL AUTO_INCREMENT,
	game_id                INT            UNSIGNED NOT NULL,
	name                   VARCHAR(150)            NOT NULL,
	description            VARCHAR(1000)           NOT NULL DEFAULT '',
	`length`               INT            UNSIGNED NOT NULL,
	verification_record_id INT            UNSIGNED NULL,
	ml_rank                INT            UNSIGNED NOT NULL,
	ul_rank                INT            UNSIGNED NOT NULL,

	PRIMARY KEY                          (id),
	UNIQUE KEY uq_modes_game_name        (game_id, name),
	CONSTRAINT fk_modes_game FOREIGN KEY (game_id) REFERENCES games (id) ON DELETE CASCADE
);

CREATE TABLE records (
	id         INT          UNSIGNED NOT NULL AUTO_INCREMENT,
	mode_id    INT          UNSIGNED NOT NULL,
	player_id  INT          UNSIGNED NOT NULL,
	`time`     INT          UNSIGNED NOT NULL,
	power_left INT          UNSIGNED NOT NULL DEFAULT 0,
	url        VARCHAR(255)          NOT NULL,
	`date`     DATE                  NOT NULL,
	comment    VARCHAR(500)          NOT NULL DEFAULT '',

	PRIMARY KEY (id),
	KEY idx_records_player (player_id),
	CONSTRAINT fk_records_mode FOREIGN KEY (mode_id) REFERENCES modes (id) ON DELETE CASCADE,
	CONSTRAINT fk_records_player FOREIGN KEY (player_id) REFERENCES players (id) ON DELETE RESTRICT
);

ALTER TABLE modes
	ADD CONSTRAINT fk_modes_verification FOREIGN KEY (verification_record_id) REFERENCES records (id) ON DELETE SET NULL;

	SET FOREIGN_KEY_CHECKS = 1;