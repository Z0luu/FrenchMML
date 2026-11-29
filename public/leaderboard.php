<?php
declare(strict_types=1);

$host = getenv('DB_HOST') ?: 'localhost';
$database = getenv('DB_NAME') ?: 'fmml';
$username = getenv('DB_USER') ?: 'root';
$password = getenv('DB_PASSWORD') ?: '';

require_once __DIR__ . '/../entities/Maxmode.php';

try {
	$pdo = new PDO(
		"mysql:host={$host};dbname={$database};charset=utf8mb4",
		$username,
		$password,
		[
			PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
			PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
			PDO::ATTR_EMULATE_PREPARES => false,
		]
	);

	$query = $pdo->query(
		'SELECT p.id AS player_id,
			COALESCE(u.username, p.name) AS username,
			completions.mode_id,
			m.ml_rank,
			m.ul_rank
		FROM players p
		LEFT JOIN users u ON u.id = p.user_id
		LEFT JOIN (
		SELECT player_id, mode_id, MIN(`date`) AS first_beaten
			FROM records
			GROUP BY player_id, mode_id
		) completions ON completions.player_id = p.id
		LEFT JOIN modes m ON m.id = completions.mode_id
		ORDER BY p.id, completions.mode_id'
	);

	$players = [];
	foreach ($query as $row) {
		$playerId = (int) $row['player_id'];
		if (!isset($players[$playerId])) {
			$players[$playerId] = [
				'username' => $row['username'],
				'ml_points' => 0.0,
				'ul_points' => 0.0,
				'ml_modes' => 0,
				'ul_modes' => 0,
				'completion_date' => null,
			];
		}

		if ($row['mode_id'] === null) {
			continue;
		}

		$players[$playerId]['ml_points'] += Maxmode::getPointsFromRank($row['ml_rank']);
		$players[$playerId]['ml_modes']++;
		
		$players[$playerId]['ul_points'] += Maxmode::getPointsFromRank($row['ul_rank']);
		$players[$playerId]['ul_modes']++;

		if (($isMlMode || $isUlMode)
			&& ($players[$playerId]['completion_date'] === null
				|| $row['first_beaten'] > $players[$playerId]['completion_date'])) {
			$players[$playerId]['completion_date'] = $row['first_beaten'];
		}
	}

	foreach ($players as &$player) {
		$player['total_points'] = round($player['ml_points'] + $player['ul_points'], 1);
	}
	unset($player);

	uasort($players, static function (array $left, array $right): int {
		$pointsOrder = $right['total_points'] <=> $left['total_points'];
		if ($pointsOrder !== 0) {
			return $pointsOrder;
		}

		if ($left['completion_date'] === null) {
			return $right['completion_date'] === null
				? strcasecmp($left['username'], $right['username'])
				: 1;
		}
		if ($right['completion_date'] === null) {
			return -1;
		}

		return strcmp($left['completion_date'], $right['completion_date'])
			?: strcasecmp($left['username'], $right['username']);
	});
} catch (PDOException $exception) {
	error_log('Unable to load leaderboard: ' . $exception->getMessage());
	http_response_code(500);
	$players = null;
}

function escapeHtml(string $value): string {
	return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title>leaderboard</title>
	<link rel="stylesheet" href="../css/main.css">
	<link rel="stylesheet" href="../css/leaderboard.css">
</head>
<body>
	<?php require_once __DIR__ . '/../views/header.php'; ?>
	<main class="main">
		<h1>Leaderboard</h1>
		<?php if ($players === null): ?>
			<p>The leaderboard is temporarily unavailable.</p>
		<?php elseif ($players === []): ?>
			<p>No players have been added yet.</p>
		<?php else: ?>
			<div class="leaderboard-scroll">
				<table class="leaderboard-table">
					<thead>
						<tr>
							<th scope="col">Rank</th>
							<th scope="col">Username</th>
							<th class="numeric" scope="col">ML Points</th>
							<th class="numeric" scope="col">UL Points</th>
							<th class="numeric" scope="col">ML Beaten</th>
							<th class="numeric" scope="col">UL Beaten</th>
							<th class="numeric" scope="col">Total Points</th>
						</tr>
					</thead>
					<tbody>
						<?php $position = 0; ?>
						<?php foreach ($players as $player): ?>
							<tr>
								<td><?= ++$position ?></td>
								<td><?= escapeHtml($player['username']) ?></td>
								<td class="numeric"><?= number_format($player['ml_points'], 0) ?></td>
								<td class="numeric"><?= number_format($player['ul_points'], 0) ?></td>
								<td class="numeric"><?= $player['ml_modes'] ?></td>
								<td class="numeric"><?= $player['ul_modes'] ?></td>
								<td class="numeric"><?= number_format($player['total_points'], 0) ?></td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>
