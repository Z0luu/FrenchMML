<?php
declare(strict_types=1);

require_once __DIR__ . '/ConnectDataBase.php';
require_once __DIR__ . '/../entities/Maxmode.php';

$modes = null;

try {
	$pdo = getDatabaseConnection();

	$query = $pdo->query(
		'SELECT m.id AS mode_id,
			m.name AS mode_name,
			(
				SELECT GROUP_CONCAT(c.name ORDER BY c.name SEPARATOR \', \')
				FROM game_creator gc
				JOIN creators c ON c.id = gc.creator_id
				WHERE gc.game_id = m.game_id
			) AS creator_names,
			p.name AS verifier_name,
			m.`length` AS duration,
			m.ml_rank AS placement,
			r.url AS verification_url
		FROM modes m
		LEFT JOIN records r ON r.id = m.verification_record_id
		LEFT JOIN players p ON p.id = r.player_id
		ORDER BY m.ml_rank, m.id'
	);

	$modes = $query->fetchAll();
	foreach ($modes as &$mode) {
		$mode['points'] = Maxmode::getPointsFromRank((int) $mode['placement']);
	}
	unset($mode);
} catch (PDOException $exception) {
	error_log('Unable to load Main List: ' . $exception->getMessage());
	http_response_code(500);
	$modes = null;
}

function escapeHtml(mixed $value): string {
	return htmlspecialchars((string) ($value ?? ''), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

function formatDuration(int $milliseconds): string {
	$totalSeconds = intdiv($milliseconds, 1000);
	$minutes = intdiv($totalSeconds, 60);
	$seconds = $totalSeconds % 60;

	return $minutes . ':' . str_pad((string) $seconds, 2, '0', STR_PAD_LEFT);
}

function getSafeExternalUrl(?string $url): ?string {
	if ($url === null || filter_var($url, FILTER_VALIDATE_URL) === false) {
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
	<title>Main List</title>
	<link rel="stylesheet" href="/../css/main.css">
	<link rel="stylesheet" href="../css/leaderboard.css"> <!-- TODO: Create a new CSS -->
</head>
<body>
	<?php require_once __DIR__ . '/../views/header.php'; ?>
	<main class="main">
		<h1>Main List</h1>
		<?php if ($modes === null): ?>
			<p>Unable to load the main list.</p>
		<?php elseif ($modes === []): ?>
			<p>No modes found.</p>
		<?php else: ?>
			<div class="leaderboard-scroll">
				<table class="leaderboard-table">
					<thead>
						<tr>
							<th>Rank</th>
							<th>Name</th>
							<th>Creator(s)</th>
							<th>Verifier</th>
							<th>Length</th>
							<th>Points</th>
							<th>Verification URL</th>
						</tr>
					</thead>
					<tbody>
						<?php foreach ($modes as $mode): ?>
							<tr>
								<td><?= escapeHtml($mode['placement']                       ) ?></td>
								<td><?= escapeHtml($mode['mode_name']                       ) ?></td>
								<td><?= escapeHtml($mode['creator_names']                   ) ?></td>
								<td><?= escapeHtml($mode['verifier_name']                   ) ?></td>
								<td><?= formatDuration((int) $mode['duration']              ) ?></td>
								<td><?= escapeHtml(number_format((float) $mode['points'], 1)) ?></td>
								<td>
									<?php $verificationUrl = getSafeExternalUrl($mode['verification_url']); ?>
									<?php if ($verificationUrl !== null): ?>
										<a href="<?= escapeHtml($verificationUrl) ?>" target="_blank" rel="noopener noreferrer">View Verification</a>
									<?php else: ?>
										Not available
									<?php endif; ?>
								</td>
							</tr>
						<?php endforeach; ?>
					</tbody>
				</table>
			</div>
		<?php endif; ?>
	</main>
</body>
</html>