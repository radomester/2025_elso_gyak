<?php
require 'db.php';
$db = getDb("hirekk");

$cikkek = $db->query("SELECT * FROM cikkek order by megjelenes DESC");
?>

<!DOCTYPE html>
<html lang="hu">

<head>
	<meta charset="utf-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">
	<title>ZH</title>
	<link rel="stylesheet" type="text/css" href="style.css">
</head>

<body>
	<div id="keret">
		<header>
			<h1>Hírek</h1>
			<p>Radványi Bence, C1185S</p>
		</header>
		<main>
			<?php while ($cikk = $cikkek->fetchObject()): ?>
				<article class="cikk">
					<h2 id="cim"><?= $cikk->cim ?></h2>
					<div class="datum"><?= $cikk->megjelenes ?></div>
					<p><?= $cikk->szoveg ?></p>

					<?php
					$kommentek = $db->query(
						"SELECT hozzaszolo, szöveg FROM hozzaszolas WHERE hir_id = $cikk->id"
					);
					if ($kommentek->rowCount() > 0):
						?>
						<h3><?= $kommentek->rowCount() ?> hozzászólás</h3>
						<ul>
							<?php while ($komment = $kommentek->fetchObject()): ?>
								<li><?= $komment->hozzaszolo ?>: <?= $komment->szöveg ?></li>
							<?php endwhile; ?>
						</ul>
					<?php else: ?>
						<h3>Nincs hozzászólás</h3>
					<?php endif; ?>

					<form action="comment.php" method="post">
						<input type="text" name="nev" />
						<textarea name="szoveg"></textarea>
						<input type="hidden" name="id" value="<?= $cikk->id ?>" />
						<input type="submit" value="Küldés" />
					</form>
				</article>
			<?php endwhile; ?>
		</main>
	</div>
</body>

</html>