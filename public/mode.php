<?php
declare(strict_types=1);

$modeId = filter_var(
	$_GET['id'] ?? null,
	FILTER_VALIDATE_INT,
	['options' => ['min_range' => 1]]
);
$mode = null;
$records = [];
$loadFailed = false;

if ($modeId === false || $modeId === null) {
	http_response_code(400);
} else {
	$host = getenv('DB_HOST') ?: 'localhost';
	$database = getenv('DB_NAME') ?: 'fmml';
	$username = getenv('DB_USER') ?: 'root';
	$password = getenv('DB_PASSWORD') ?: '';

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

		$modeQuery = $pdo->prepare(
			'SELECT m.id, m.name, g.name AS game_name
			FROM modes m
			JOIN games g ON g.id = m.game_id
			WHERE m.id = :id'
		);
		$modeQuery->execute(['id' => $modeId]);
		$mode = $modeQuery->fetch();

		if ($mode === false) {
			$mode = null;
			http_response_code(404);
		} else {
			$recordQuery = $pdo->prepare(
				'SELECT r.id, r.`time`, r.power_left, r.url, r.`date`, r.comment,
					p.id AS player_id, p.name AS player_name
				FROM records r
				JOIN players p ON p.id = r.player_id
				WHERE r.mode_id = :mode_id
				ORDER BY r.`time`, r.`date`, p.name'
			);
			$recordQuery->execute(['mode_id' => $modeId]);
			$records = $recordQuery->fetchAll();
		}
	} catch (PDOException $exception) {
		error_log('Unable to load mode victors: ' . $exception->getMessage());
		http_response_code(500);
		$loadFailed = true;
	}
}

function escapeHtml(string $value): string {
	return htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function getSafeExternalUrl(string $url): ?string {
	if (filter_var($url, FILTER_VALIDATE_URL) === false) {
		return null;
	}

	$scheme = strtolower((string) parse_url($url, PHP_URL_SCHEME));
	return in_array($scheme, ['http', 'https'], true) ? $url : null;
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1">
	<title><?= $mode ? escapeHtml($mode['name']) . ' - Victors' : 'Mode victors' ?></title>
	<style>
		body { font-family: system-ui, sans-serif; margin: 2rem auto; max-width: 900px; padding: 0 1rem; }
		table { border-collapse: collapse; width: 100%; }
		th, td { border-bottom: 1px solid #ddd; padding: 0.75rem; text-align: left; }
		th { background: #f5f5f5; }
	</style>
</head>
<body>
	<main>
		<p><a href="leaderboard.php">Leaderboard</a></p>
		<?php if ($loadFailed): ?>
			<p>Mode victors are temporarily unavailable.</p>
		<?php elseif ($modeId === false || $modeId === null): ?>
			<p>A valid mode ID is required.</p>
		<?php elseif ($mode === null): ?>
			<p>Mode not found.</p>
		<?php else: ?>
			<h1><?= escapeHtml($mode['name']) ?></h1>
			<p><?= escapeHtml($mode['game_name']) ?></p>
			<h2>Victors</h2>
			<?php if ($records === []): ?>
				<p>No completions have been recorded for this mode yet.</p>
			<?php else: ?>
				<table>
					<thead>
						<tr>
							<th scope="col">Rank</th>
							<th scope="col">Player</th>
							<th scope="col">Time (ms)</th>
							<th scope="col">Date</th>
							<th scope="col">Proof</th>
						</tr>
					</thead>
					<tbody>
						<?php $rank = 0; ?>
						<?php foreach ($records as $record): ?>
							<tr>
								<td><?= ++$rank ?></td>
								<td><a href="player.php?id=<?= (int) $record['player_id'] ?>"><?= escapeHtml($record['player_name']) ?></a></td>
								<td><?= number_format((int) $record['time']) ?></td>
								<td><?= escapeHtml($record['date']) ?></td>
								<td>
									<?php $proofUrl = getSafeExternalUrl($record['url']); ?>
									<?php if ($proofUrl !== null): ?>
										<a href="<?= escapeHtml($proofUrl) ?>" rel="noopener noreferrer">View</a>
									<?php else: ?>
										Unavailable
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			<?php endif; ?>
		<?php endif; ?>
	</main>
</body>
</html>
