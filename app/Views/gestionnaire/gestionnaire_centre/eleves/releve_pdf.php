<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Relevé de notes - <?= esc($eleve['MATRICULEELEVE'] ?? '') ?></title>
    <style>
        @page {
            margin: 22mm 16mm 20mm 16mm;
        }
        body {
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 10.5px;
            color: #1f2937;
            line-height: 1.45;
            margin: 0;
            padding: 0;
        }
        .tricolor {
            width: 100%;
            height: 5px;
            border-collapse: collapse;
            margin-bottom: 14px;
        }
        .tricolor td.red { background: #dc2626; width: 33.33%; }
        .tricolor td.white { background: #ffffff; border-top: 1px solid #e5e7eb; border-bottom: 1px solid #e5e7eb; width: 33.33%; }
        .tricolor td.green { background: #059669; width: 33.34%; }

        .header-box {
            border-bottom: 2px solid #059669;
            padding-bottom: 10px;
            margin-bottom: 16px;
        }
        .inst-title {
            font-size: 11px;
            font-weight: 700;
            text-transform: uppercase;
            color: #065f46;
            letter-spacing: 0.5px;
        }
        .doc-title {
            font-size: 17px;
            font-weight: 700;
            color: #111827;
            margin: 4px 0 2px 0;
        }
        .doc-subtitle {
            font-size: 9.5px;
            color: #6b7280;
        }

        .info-grid {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 16px;
            background: #f9fafb;
            border: 1px solid #e5e7eb;
        }
        .info-grid td {
            padding: 7px 10px;
            font-size: 10px;
            vertical-align: top;
        }
        .info-label {
            font-weight: 700;
            color: #4b5563;
            width: 18%;
        }
        .info-val {
            color: #111827;
            width: 32%;
        }

        .summary-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 8px 0;
            margin: 0 -8px 18px -8px;
        }
        .summary-card {
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 9px 10px;
            background: #ffffff;
            text-align: center;
            width: 25%;
        }
        .summary-label {
            font-size: 8.5px;
            text-transform: uppercase;
            color: #6b7280;
            font-weight: 700;
        }
        .summary-value {
            font-size: 14px;
            font-weight: 700;
            margin-top: 4px;
            color: #111827;
        }
        .badge-admis {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #d1fae5;
            color: #065f46;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-ajourne {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #ffe4e6;
            color: #9f1239;
            font-size: 10px;
            font-weight: 700;
        }
        .badge-encours {
            display: inline-block;
            padding: 2px 8px;
            border-radius: 999px;
            background: #fef3c7;
            color: #92400e;
            font-size: 10px;
            font-weight: 700;
        }

        table.notes-table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 18px;
        }
        table.notes-table thead th {
            background: #065f46;
            color: #ffffff;
            font-size: 9.5px;
            text-transform: uppercase;
            padding: 8px 8px;
            border: 1px solid #065f46;
            text-align: left;
        }
        table.notes-table thead th.center {
            text-align: center;
        }
        table.notes-table tbody td {
            padding: 7px 8px;
            border: 1px solid #e5e7eb;
            font-size: 9.8px;
        }
        table.notes-table tbody tr:nth-child(even) {
            background: #f9fafb;
        }
        table.notes-table tfoot td {
            padding: 8px;
            border: 1px solid #d1d5db;
            background: #f3f4f6;
            font-weight: 700;
            font-size: 10px;
        }
        .center { text-align: center; }
        .mono { font-family: 'DejaVu Sans Mono', monospace; }
        .ok { color: #047857; font-weight: 700; }
        .ko { color: #be123c; font-weight: 700; }

        .footer-sig {
            width: 100%;
            border-collapse: collapse;
            margin-top: 24px;
        }
        .footer-sig td {
            width: 50%;
            vertical-align: top;
            font-size: 9.5px;
            color: #4b5563;
        }
        .sig-box {
            border-top: 1px solid #9ca3af;
            width: 75%;
            margin-top: 42px;
            padding-top: 4px;
            text-align: center;
            font-size: 9px;
            color: #6b7280;
        }
    </style>
</head>
<body>
    <?php
        $nomComplet = trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''));
        $matricule = (string) ($eleve['MATRICULEELEVE'] ?? '');
        $codeClasse = (string) ($eleve['CODECLASSE'] ?? '');
        $nomClasse = (string) ($eleve['NOMCLASSE'] ?? $codeClasse);
        $nomSection = (string) ($eleve['NOMSECTION'] ?? ($eleve['CODESECTION'] ?? '—'));
        $nomCentre = (string) ($centre['NOMCENTRE'] ?? 'Mon Centre');
    ?>

    <table class="tricolor">
        <tr>
            <td class="red"></td>
            <td class="white"></td>
            <td class="green"></td>
        </tr>
    </table>

    <div class="header-box">
        <div class="inst-title"><?= esc(get_setting('app_name', 'INFP Madagascar')) ?> — Centre : <?= esc($nomCentre) ?></div>
        <div class="doc-title">RELEVÉ INDIVIDUEL DE NOTES ET RÉSULTATS</div>
        <div class="doc-subtitle">Document généré le <?= date('d/m/Y à H:i') ?></div>
    </div>

    <table class="info-grid">
        <tr>
            <td class="info-label">Élève-maître :</td>
            <td class="info-val"><strong><?= esc($nomComplet) ?></strong></td>
            <td class="info-label">Matricule :</td>
            <td class="info-val mono"><strong><?= esc($matricule) ?></strong></td>
        </tr>
        <tr>
            <td class="info-label">Classe :</td>
            <td class="info-val"><?= esc($nomClasse) ?></td>
            <td class="info-label">Section :</td>
            <td class="info-val"><?= esc($nomSection) ?></td>
        </tr>
        <tr>
            <td class="info-label">N° CIN :</td>
            <td class="info-val mono"><?= esc($eleve['NUMCINELEVE'] ?? '—') ?></td>
            <td class="info-label">Statut examen :</td>
            <td class="info-val"><?= esc($eleve['STATUTEXAMEN'] ?? '—') ?></td>
        </tr>
    </table>

    <table class="summary-table">
        <tr>
            <td class="summary-card">
                <div class="summary-label">Moyenne générale</div>
                <div class="summary-value mono">
                    <?= $moyenneGenerale !== null ? number_format((float) $moyenneGenerale, 2) . ' / 20' : '—' ?>
                </div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Statut du résultat</div>
                <div class="summary-value">
                    <?php if ($statutResultat === 'Admis'): ?>
                        <span class="badge-admis">Admis</span>
                    <?php elseif ($statutResultat === 'Non Admis'): ?>
                        <span class="badge-ajourne">Non Admis</span>
                    <?php else: ?>
                        <span class="badge-encours">En cours</span>
                    <?php endif; ?>
                </div>
            </td>
            <td class="summary-card">
                <div class="summary-label">EC évalués</div>
                <div class="summary-value mono"><?= (int) $nbNotesSaisies ?> / <?= (int) $nbTotalEc ?></div>
            </td>
            <td class="summary-card">
                <div class="summary-label">Total coefficients</div>
                <div class="summary-value mono"><?= esc($sommeCoeffs) ?></div>
            </td>
        </tr>
    </table>

    <table class="notes-table">
        <thead>
            <tr>
                <th style="width: 14%;">Code EC</th>
                <th style="width: 36%;">Matière / Élément Constitutif</th>
                <th class="center" style="width: 12%;">Coefficient</th>
                <th class="center" style="width: 14%;">Note / 20</th>
                <th class="center" style="width: 12%;">Note pond.</th>
                <th class="center" style="width: 12%;">Appréciation</th>
            </tr>
        </thead>
        <tbody>
            <?php if (!empty($lignesResultats)): ?>
                <?php foreach ($lignesResultats as $lr): ?>
                    <?php
                        $n = $lr['note'];
                        $np = $lr['note_ponderee'];
                    ?>
                    <tr>
                        <td class="mono"><?= esc($lr['codeec']) ?></td>
                        <td><strong><?= esc($lr['nomec']) ?></strong></td>
                        <td class="center mono"><?= esc($lr['coefficient']) ?></td>
                        <td class="center mono">
                            <?php if ($n !== null): ?>
                                <span class="<?= $n >= 10 ? 'ok' : 'ko' ?>"><?= number_format((float) $n, 2) ?></span>
                            <?php else: ?>
                                —
                            <?php endif; ?>
                        </td>
                        <td class="center mono"><?= $np !== null ? number_format((float) $np, 2) : '—' ?></td>
                        <td class="center">
                            <?php if ($n === null): ?>
                                En attente
                            <?php elseif ($n >= 14): ?>
                                Très bien
                            <?php elseif ($n >= 10): ?>
                                Validé
                            <?php else: ?>
                                Insuffisant
                            <?php endif; ?>
                        </td>
                    </tr>
                <?php endforeach; ?>
            <?php else: ?>
                <tr>
                    <td colspan="6" class="center" style="padding: 14px; color: #6b7280;">Aucun élément constitutif trouvé pour cette section.</td>
                </tr>
            <?php endif; ?>
        </tbody>
        <tfoot>
            <tr>
                <td colspan="2">Total / Moyenne générale</td>
                <td class="center mono"><?= esc($sommeCoeffs) ?></td>
                <td class="center mono">
                    <?= $moyenneGenerale !== null ? number_format((float) $moyenneGenerale, 2) . ' / 20' : 'En attente' ?>
                </td>
                <td class="center mono"><?= number_format((float) $sommePonderee, 2) ?></td>
                <td class="center"><?= esc($statutResultat) ?></td>
            </tr>
        </tfoot>
    </table>

    <table class="footer-sig">
        <tr>
            <td>
                Ce relevé est établi à titre de suivi pédagogique pour la classe <strong><?= esc($nomClasse) ?></strong>.
            </td>
            <td align="right">
                <div style="display: inline-block; width: 75%; text-align: left;">
                    Fait au centre <strong><?= esc($nomCentre) ?></strong>, le <?= date('d/m/Y') ?>
                    <div class="sig-box" style="margin-left: auto; margin-right: 0;">Cachet et signature du Responsable</div>
                </div>
            </td>
        </tr>
    </table>
</body>
</html>