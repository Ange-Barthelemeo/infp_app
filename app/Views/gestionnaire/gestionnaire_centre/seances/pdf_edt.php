<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <title>Emploi du temps - <?= esc($weekValue) ?></title>
    <style>
        @page { size: A4 landscape; margin: 12mm; }
        * { box-sizing: border-box; }
        body { font-family: DejaVu Sans, Arial, sans-serif; font-size: 10px; color: #111827; margin: 0; background-color: #ffffff; }

        .tricolor-bar { display: flex; width: 100%; height: 4px; margin-bottom: 12px; }
        .tricolor-red { width: 33.33%; background-color: #dc2626; }
        .tricolor-white { width: 33.33%; background-color: #f3f4f6; }
        .tricolor-green { width: 33.34%; background-color: #059669; }

        .top-bar {
            display: flex;
            justify-content: space-between;
            align-items: center;
            gap: 16px;
            border-bottom: 2px solid #047857;
            padding-bottom: 10px;
            margin-bottom: 14px;
        }
        .title { font-size: 15px; font-weight: bold; color: #065f46; margin: 0 0 4px 0; text-transform: uppercase; letter-spacing: 0.4px; }
        .subtitle { font-size: 10px; color: #4b5563; line-height: 1.4; }
        .subtitle strong { color: #111827; }

        .right-panel {
            display: flex;
            align-items: center;
            gap: 14px;
        }
        .week-box {
            text-align: right;
            font-size: 10px;
            color: #374151;
            background-color: #f9fafb;
            border: 1px solid #e5e7eb;
            border-radius: 6px;
            padding: 6px 10px;
            line-height: 1.4;
        }
        .btn-print {
            padding: 8px 14px;
            background-color: #059669;
            color: #ffffff;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-weight: bold;
            font-size: 10.5px;
            white-space: nowrap;
        }
        .btn-print:hover { background-color: #047857; }

        table.edt-grid { width: 100%; border-collapse: collapse; table-layout: fixed; }
        table.edt-grid th {
            background-color: #065f46;
            color: #ffffff;
            border: 1px solid #065f46;
            padding: 7px 6px;
            text-align: center;
            font-size: 10px;
        }
        table.edt-grid th .day-date {
            display: block;
            font-weight: normal;
            font-size: 9px;
            color: #d1fae5;
            margin-top: 2px;
        }
        table.edt-grid td {
            border: 1px solid #d1d5db;
            padding: 6px;
            vertical-align: top;
            height: 330px;
            background-color: #ffffff;
        }

        .seance-card {
            background-color: #ecfdf5;
            border: 1px solid #a7f3d0;
            border-left: 3px solid #059669;
            border-radius: 5px;
            padding: 6px 7px;
            margin-bottom: 7px;
            page-break-inside: avoid;
        }
        .seance-time { font-weight: bold; color: #065f46; font-size: 9px; margin-bottom: 2px; }
        .seance-ec { font-weight: bold; color: #111827; font-size: 10px; margin-bottom: 3px; line-height: 1.3; }
        .seance-meta { color: #374151; font-size: 9px; line-height: 1.35; }
        .empty-day { color: #9ca3af; font-style: italic; text-align: center; margin-top: 28px; font-size: 9px; }

        .footer {
            margin-top: 10px;
            display: flex;
            justify-content: space-between;
            font-size: 8.5px;
            color: #6b7280;
        }

        .no-print { display: inline-block; }
        @media print {
            .no-print { display: none !important; }
            .week-box { background-color: #ffffff; border-color: #d1d5db; }
            body { margin: 0; }
        }
    </style>
</head>
<body>
    <div class="tricolor-bar">
        <div class="tricolor-red"></div>
        <div class="tricolor-white"></div>
        <div class="tricolor-green"></div>
    </div>

    <div class="top-bar">
        <div>
            <h1 class="title">Emploi du temps hebdomadaire</h1>
            <div class="subtitle">
                Centre : <strong><?= esc($centre['NOMCENTRE'] ?? 'INFP') ?></strong>
                <?php if (!empty($classeSelectionnee)): ?>
                    &nbsp;|&nbsp; Classe : <strong><?= esc($classeSelectionnee['NOMCLASSE'] ?? $classeSelectionnee['CODECLASSE']) ?></strong>
                    <?php if (!empty($classeSelectionnee['NOMSECTION']) || !empty($classeSelectionnee['CODESECTION'])): ?>
                        &nbsp;|&nbsp; Section : <strong><?= esc($classeSelectionnee['NOMSECTION'] ?? $classeSelectionnee['CODESECTION']) ?></strong>
                    <?php endif; ?>
                <?php endif; ?>
            </div>
        </div>

        <div class="right-panel">
            <div class="week-box">
                <div>Semaine : <strong><?= esc($weekValue) ?></strong></div>
                <div>Du <strong><?= esc($dateDebutSemaine) ?></strong> au <strong><?= esc($dateFinSemaine) ?></strong></div>
            </div>

            <button type="button" onclick="window.print()" class="btn-print no-print">
                Imprimer / Enregistrer en PDF
            </button>
        </div>
    </div>

    <?php
        $seancesParDate = [];
        foreach ($seances as $s) {
            $seancesParDate[(string) ($s['DATESEANCE'] ?? '')][] = $s;
        }
    ?>

    <table class="edt-grid">
        <thead>
            <tr>
                <?php foreach ($weekDays as $day): ?>
                    <th>
                        <?= esc($day['label']) ?>
                        <span class="day-date"><?= esc($day['display']) ?></span>
                    </th>
                <?php endforeach; ?>
            </tr>
        </thead>
        <tbody>
            <tr>
                <?php foreach ($weekDays as $day): ?>
                    <?php $daySeances = $seancesParDate[$day['date']] ?? []; ?>
                    <td>
                        <?php if (!empty($daySeances)): ?>
                            <?php foreach ($daySeances as $s): ?>
                                <?php
                                    $nomForm = trim(($s['NOMFORMATEUR'] ?? '') . ' ' . ($s['PRENOMFORMATEUR'] ?? ''));
                                    $hd = substr((string) ($s['HEUREDEBUT'] ?? ''), 0, 5);
                                    $hf = substr((string) ($s['HEUREFIN'] ?? ''), 0, 5);
                                ?>
                                <div class="seance-card">
                                    <?php if ($hd !== '' || $hf !== ''): ?>
                                        <div class="seance-time"><?= esc($hd) ?><?= ($hd !== '' && $hf !== '') ? ' - ' : '' ?><?= esc($hf) ?></div>
                                    <?php endif; ?>
                                    <div class="seance-ec"><?= esc($s['NOMEC'] ?? $s['CODEEC']) ?></div>
                                    <div class="seance-meta">
                                        Formateur : <?= esc($nomForm !== '' ? $nomForm : $s['NUMCINFORM']) ?><br>
                                        Classe : <?= esc($s['NOMCLASSE'] ?? $s['CODECLASSE']) ?>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        <?php else: ?>
                            <div class="empty-day">Aucune séance</div>
                        <?php endif; ?>
                    </td>
                <?php endforeach; ?>
            </tr>
        </tbody>
    </table>

    <div class="footer">
        <span><?= esc(get_setting('app_name', 'INFP Madagascar')) ?> — Gestion de Centre</span>
        <span>Édité le <?= date('d/m/Y à H:i') ?></span>
    </div>
</body>
</html>