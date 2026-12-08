<h2 class="title">Mes réservations (<?= count($reservations) ?>)</h2>

<?php if (count($reservations) === 0): ?>
    <p>Vous n'avez pas encore de réservation.</p>
<?php else: ?>
    <div class="table-wrap">
        <table class="table">
            <thead>
                <tr>
                    <th>N°</th>
                    <th>Vélo</th>
                    <th>Demandée le</th>
                    <th>Période</th>
                    <th>Statut</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($reservations as $reservation): ?>
                    <tr>
                        <td><?= $reservation->getResNum() ?></td>
                        <td><?= htmlspecialchars($reservation->getRegistrationNumber()) ?></td>
                        <td><?= date('d/m/Y H:i', strtotime($reservation->getResDate())) ?></td>
                        <td>Du <?= date('d/m/Y', strtotime($reservation->getStartDate())) ?> au <?= date('d/m/Y', strtotime($reservation->getEndDate())) ?></td>
                        <td><span class="badge badge--<?= $reservation->getStatus() ?>"><?= $reservation->getStatusLabel() ?></span></td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
<?php endif; ?>

<a href="?url=velos">← Retour aux vélos</a>
