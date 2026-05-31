<?php
// File : app/views/referentiel/index.php
// Vue du référentiel pour la Direction des études

ob_start();
?>

<div class="page-header">
	<div class="page-header-row">
		<div>
			<h1>Référentiel</h1>
			<p>Gérez les filières, les niveaux, les centres et les années académiques.</p>
		</div>
	</div>
</div>

<div class="card-grid">

	<div class="card">
		<div class="card-header">
			<h3>
				<i class="fa-solid fa-sitemap"></i>
				Filières
				<span class="count-badge"><?= count($filieres) ?></span>
			</h3>
		</div>
		<div class="card-body">
			<form action="<?= BASE_URL ?>/de/filieres/creer" method="post">
				<div class="form-row">
					<label>Nom de la filière</label>
					<input type="text" name="nom_filiere" placeholder="Ex. Génie logiciel" required>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary">
						<i class="fa-solid fa-plus"></i>
						Ajouter la filière
					</button>
				</div>
			</form>

			<?php if (empty($filieres)): ?>
				<div class="empty-state">
					<i class="fa-solid fa-folder-open fa-3x"></i>
					<p>Aucune filière n'a encore été ajoutée.</p>
				</div>
			<?php else: ?>
				<div class="table-wrap">
					<table>
						<thead>
							<tr>
								<th>Nom</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($filieres as $f): ?>
								<tr>
									<td><?= htmlspecialchars($f['nom_filiere']) ?></td>
									<td>
										<form action="<?= BASE_URL ?>/de/filieres/supprimer/<?= $f['id_filiere'] ?>" method="post" onsubmit="return confirm('Confirmez-vous la suppression de cette filière ?');">
											<button type="submit" class="btn btn-danger btn-sm">
												<i class="fa-solid fa-trash"></i>
												Supprimer
											</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<h3>
				<i class="fa-solid fa-layer-group"></i>
				Niveaux
				<span class="count-badge"><?= count($niveaux) ?></span>
			</h3>
		</div>
		<div class="card-body">
			<form action="<?= BASE_URL ?>/de/niveaux/creer" method="post">
				<div class="form-row">
					<label>Libellé du niveau</label>
					<input type="text" name="libelle" placeholder="Ex. Licence 3" required>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary">
						<i class="fa-solid fa-plus"></i>
						Ajouter le niveau
					</button>
				</div>
			</form>

			<?php if (empty($niveaux)): ?>
				<div class="empty-state">
					<i class="fa-solid fa-folder-open fa-3x"></i>
					<p>Aucun niveau n'a encore été ajouté.</p>
				</div>
			<?php else: ?>
				<div class="table-wrap">
					<table>
						<thead>
							<tr>
								<th>Libellé</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($niveaux as $n): ?>
								<tr>
									<td><?= htmlspecialchars($n['libelle']) ?></td>
									<td>
										<form action="<?= BASE_URL ?>/de/niveaux/supprimer/<?= $n['id_niveau'] ?>" method="post" onsubmit="return confirm('Confirmez-vous la suppression de ce niveau ?');">
											<button type="submit" class="btn btn-danger btn-sm">
												<i class="fa-solid fa-trash"></i>
												Supprimer
											</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<h3>
				<i class="fa-solid fa-building-columns"></i>
				Centres
				<span class="count-badge"><?= count($centres) ?></span>
			</h3>
		</div>
		<div class="card-body">
			<form action="<?= BASE_URL ?>/de/centres/creer" method="post">
				<div class="form-row">
					<label>Nom du centre</label>
					<input type="text" name="nom_centre" placeholder="Ex. Centre de recherche" required>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary">
						<i class="fa-solid fa-plus"></i>
						Ajouter le centre
					</button>
				</div>
			</form>

			<?php if (empty($centres)): ?>
				<div class="empty-state">
					<i class="fa-solid fa-folder-open fa-3x"></i>
					<p>Aucun centre n'a encore été ajouté.</p>
				</div>
			<?php else: ?>
				<div class="table-wrap">
					<table>
						<thead>
							<tr>
								<th>Nom</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($centres as $c): ?>
								<tr>
									<td><?= htmlspecialchars($c['nom_centre']) ?></td>
									<td>
										<form action="<?= BASE_URL ?>/de/centres/supprimer/<?= $c['id_centre'] ?>" method="post" onsubmit="return confirm('Confirmez-vous la suppression de ce centre ?');">
											<button type="submit" class="btn btn-danger btn-sm">
												<i class="fa-solid fa-trash"></i>
												Supprimer
											</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>

	<div class="card">
		<div class="card-header">
			<h3>
				<i class="fa-solid fa-calendar-alt"></i>
				Années académiques
				<span class="count-badge"><?= count($annees) ?></span>
			</h3>
		</div>
		<div class="card-body">
			<form action="<?= BASE_URL ?>/de/annees/creer" method="post">
				<div class="form-row">
					<label>Libellé de l'année</label>
					<input type="text" name="libelle" placeholder="Ex. 2024/2025" required>
				</div>
				<div class="form-actions">
					<button type="submit" class="btn btn-primary">
						<i class="fa-solid fa-plus"></i>
						Ajouter l'année
					</button>
				</div>
			</form>

			<?php if (empty($annees)): ?>
				<div class="empty-state">
					<i class="fa-solid fa-folder-open fa-3x"></i>
					<p>Aucune année académique n'a encore été ajoutée.</p>
				</div>
			<?php else: ?>
				<div class="table-wrap">
					<table>
						<thead>
							<tr>
								<th>Libellé</th>
								<th>Actions</th>
							</tr>
						</thead>
						<tbody>
							<?php foreach ($annees as $a): ?>
								<tr>
									<td><?= htmlspecialchars($a['libelle']) ?></td>
									<td>
										<form action="<?= BASE_URL ?>/de/annees/supprimer/<?= $a['id_annee_academique'] ?>" method="post" onsubmit="return confirm('Confirmez-vous la suppression de cette année académique ?');">
											<button type="submit" class="btn btn-danger btn-sm">
												<i class="fa-solid fa-trash"></i>
												Supprimer
											</button>
										</form>
									</td>
								</tr>
							<?php endforeach; ?>
						</tbody>
					</table>
				</div>
			<?php endif; ?>
		</div>
	</div>

</div>

<?php
$content = ob_get_clean();
$title   = 'Référentiel';
require_once ROOT_PATH . '/app/views/layouts/main.php';
?>
