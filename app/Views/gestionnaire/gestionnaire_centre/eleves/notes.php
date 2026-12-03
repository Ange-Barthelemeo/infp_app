<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Résultats de <?= esc(trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''))) ?> - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
    <script src="<?= base_url('assets/js/tailwind.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
</head>
<body class="bg-gray-50 font-sans antialiased flex flex-col h-screen overflow-hidden">
    <div class="h-1.5 w-full flex shrink-0">
        <div class="w-1/3 bg-red-600"></div>
        <div class="w-1/3 bg-white"></div>
        <div class="w-1/3 bg-emerald-600"></div>
    </div>

    <div class="flex flex-1 overflow-hidden">
        <?= view('gestionnaire/sidebar', ['user' => ['NOM' => $nom ?? '', 'PRENOMS' => $prenoms ?? ''], 'immutilisateur' => $immutilisateur]) ?>

        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE GESTIONNAIRE DE CENTRE - CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-6 lg:p-8 max-w-[1440px] mx-auto w-full space-y-6">
                <?php
                    $nomComplet = trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''));
                    $matricule = (string) ($eleve['MATRICULEELEVE'] ?? '');
                    $codeClasse = (string) ($eleve['CODECLASSE'] ?? '');

                    $nbTresBien = 0;
                    $nbValides = 0;
                    $nbInsuffisants = 0;
                    $nbEnAttente = 0;
                    foreach ($lignesResultats as $lr) {
                        if ($lr['note'] === null) {
                            $nbEnAttente++;
                        } elseif ((float) $lr['note'] >= 14) {
                            $nbTresBien++;
                        } elseif ((float) $lr['note'] >= 10) {
                            $nbValides++;
                        } else {
                            $nbInsuffisants++;
                        }
                    }
                    $totalValidesEtBien = $nbTresBien + $nbValides;
                ?>

                <!-- En-tête & Actions -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <div class="flex items-center gap-2.5 flex-wrap">
                            <h2 class="text-2xl font-bold text-gray-900"><?= esc($nomComplet) ?></h2>
                            <span class="px-2.5 py-0.5 text-xs font-mono font-semibold rounded-full bg-emerald-50 text-emerald-700 border border-emerald-200">
                                <?= esc($matricule) ?>
                            </span>
                        </div>
                        <p class="text-sm text-gray-500 mt-1">
                            Classe : <strong class="text-gray-800"><?= esc($eleve['NOMCLASSE'] ?? $codeClasse) ?></strong>
                            <?php if (!empty($eleve['NOMSECTION'])): ?>
                                — Section : <strong class="text-emerald-700"><?= esc($eleve['NOMSECTION']) ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex items-center gap-2.5">
                        <a href="<?= site_url('centre/classes/eleves/' . urlencode($codeClasse)) ?>" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs rounded-xl transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Retour à la classe
                        </a>
                        <a href="<?= site_url('centre/eleves/notes/' . urlencode($matricule) . '/pdf') ?>" class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-download"></i> Télécharger
                        </a>
                    </div>
                </div>

                <!-- Cartes de synthèse (KPI) -->
                <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4">
                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm">
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Moyenne générale pondérée</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <?php if ($moyenneGenerale !== null): ?>
                                <span class="text-3xl font-extrabold font-mono <?= $moyenneGenerale >= 10 ? 'text-emerald-700' : 'text-rose-600' ?>">
                                    <?= number_format((float) $moyenneGenerale, 2) ?>
                                </span>
                                <span class="text-xs font-semibold text-gray-400">/ 20</span>
                            <?php else: ?>
                                <span class="text-2xl font-bold text-gray-400">—</span>
                                <span class="text-xs text-amber-600 font-medium">Notes incomplètes</span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm">
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Statut du résultat</div>
                        <div class="mt-3">
                            <?php if ($statutResultat === 'Admis'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-emerald-100 text-emerald-800">
                                    <i class="fa-solid fa-circle-check"></i> Admis
                                </span>
                            <?php elseif ($statutResultat === 'Non Admis'): ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-rose-100 text-rose-700">
                                    <i class="fa-solid fa-circle-xmark"></i> Non Admis
                                </span>
                            <?php else: ?>
                                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-xs font-bold bg-amber-100 text-amber-800">
                                    <i class="fa-solid fa-hourglass-half"></i> En attente (<?= $nbNotesSaisies ?>/<?= $nbTotalEc ?> EC)
                                </span>
                            <?php endif; ?>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm">
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Matières / EC évalués</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold font-mono text-gray-900"><?= $nbNotesSaisies ?></span>
                            <span class="text-xs font-semibold text-gray-400">/ <?= $nbTotalEc ?> EC</span>
                        </div>
                    </div>

                    <div class="bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm">
                        <div class="text-[11px] font-bold text-gray-400 uppercase tracking-wider">Total des coefficients</div>
                        <div class="mt-2 flex items-baseline gap-2">
                            <span class="text-3xl font-extrabold font-mono text-gray-900"><?= esc($sommeCoeffs) ?></span>
                            <span class="text-xs font-semibold text-gray-400">pts coeff</span>
                        </div>
                    </div>
                </div>

                <!-- Graphique Donut & Synthèse -->
                <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-stretch">
                    <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex flex-col justify-between">
                        <div class="mb-3">
                            <h3 class="text-sm font-bold text-gray-900">Répartition des EC par niveau</h3>
                            <p class="text-xs text-gray-500">Format compact à taille fixe, quel que soit le nombre de matières</p>
                        </div>
                        <div class="relative mx-auto w-full max-w-[260px]" style="height: 230px;">
                            <canvas id="repartitionDonutChart"></canvas>
                        </div>
                    </div>

                    <div class="lg:col-span-6 bg-white p-5 rounded-2xl border border-gray-200/80 shadow-sm flex flex-col justify-between space-y-4">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Synthèse des performances</h3>
                            <p class="text-xs text-gray-500">Vue globale sur l'ensemble des EC de la section</p>
                        </div>

                        <div class="grid grid-cols-2 gap-3 text-xs">
                            <div class="p-3 rounded-xl bg-emerald-50/70 border border-emerald-100">
                                <div class="text-[11px] font-semibold text-emerald-800">Très bien (≥ 14/20)</div>
                                <div class="text-lg font-mono font-extrabold text-emerald-700 mt-0.5"><?= $nbTresBien ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-blue-50/70 border border-blue-100">
                                <div class="text-[11px] font-semibold text-blue-800">Validés (10 – 13,99)</div>
                                <div class="text-lg font-mono font-extrabold text-blue-700 mt-0.5"><?= $nbValides ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-rose-50/70 border border-rose-100">
                                <div class="text-[11px] font-semibold text-rose-800">Insuffisants (&lt; 10/20)</div>
                                <div class="text-lg font-mono font-extrabold text-rose-700 mt-0.5"><?= $nbInsuffisants ?></div>
                            </div>
                            <div class="p-3 rounded-xl bg-gray-50 border border-gray-200/70">
                                <div class="text-[11px] font-semibold text-gray-700">En attente</div>
                                <div class="text-lg font-mono font-extrabold text-gray-800 mt-0.5"><?= $nbEnAttente ?></div>
                            </div>
                        </div>

                        <div class="pt-2 border-t border-gray-100">
                            <div class="flex items-center justify-between text-[11px] font-semibold text-gray-500 mb-1.5">
                                <span>Complétude des notes saisies</span>
                                <span><?= $nbTotalEc > 0 ? round(($nbNotesSaisies / $nbTotalEc) * 100) : 0 ?>%</span>
                            </div>
                            <div class="w-full h-2 bg-gray-100 rounded-full overflow-hidden">
                                <div class="h-full bg-emerald-600 rounded-full transition-all" style="width: <?= $nbTotalEc > 0 ? round(($nbNotesSaisies / $nbTotalEc) * 100) : 0 ?>%"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Tableau détaillé des notes par EC -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-5 border-b border-gray-100 flex items-center justify-between">
                        <div>
                            <h3 class="text-base font-bold text-gray-900">Détail des notes par Élément Constitutif (EC)</h3>
                            <p class="text-xs text-gray-500">Répartition complète pour la section <?= esc($eleve['NOMSECTION'] ?? $eleve['CODESECTION'] ?? '') ?></p>
                        </div>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            <?= count($lignesResultats) ?> EC
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/70 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4">Code EC</th>
                                    <th class="py-3.5 px-4">Matière / Élément Constitutif</th>
                                    <th class="py-3.5 px-4 text-center">Coefficient</th>
                                    <th class="py-3.5 px-4 text-center">Note / 20</th>
                                    <th class="py-3.5 px-4 text-center">Note pondérée</th>
                                    <th class="py-3.5 px-4 text-center">Appréciation</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($lignesResultats)): ?>
                                    <?php foreach ($lignesResultats as $ligne): ?>
                                        <?php
                                            $n = $ligne['note'];
                                            $np = $ligne['note_ponderee'];
                                        ?>
                                        <tr class="hover:bg-gray-50/60 transition">
                                            <td class="py-3.5 px-4 font-mono font-semibold text-emerald-700"><?= esc($ligne['codeec']) ?></td>
                                            <td class="py-3.5 px-4 font-bold text-gray-900"><?= esc($ligne['nomec']) ?></td>
                                            <td class="py-3.5 px-4 text-center font-mono font-semibold text-gray-700"><?= esc($ligne['coefficient']) ?></td>
                                            <td class="py-3.5 px-4 text-center font-mono font-bold">
                                                <?php if ($n !== null): ?>
                                                    <span class="<?= $n >= 10 ? 'text-emerald-700' : 'text-rose-600' ?>">
                                                        <?= number_format((float) $n, 2) ?> / 20
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-gray-400 italic">Non saisie</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-center font-mono font-semibold text-gray-800">
                                                <?= $np !== null ? number_format((float) $np, 2) : '—' ?>
                                            </td>
                                            <td class="py-3.5 px-4 text-center">
                                                <?php if ($n === null): ?>
                                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-gray-100 text-gray-500">En attente</span>
                                                <?php elseif ($n >= 14): ?>
                                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-emerald-100 text-emerald-800">Très bien</span>
                                                <?php elseif ($n >= 10): ?>
                                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-blue-100 text-blue-800">Validé</span>
                                                <?php else: ?>
                                                    <span class="px-2.5 py-0.5 text-[10px] font-semibold rounded-full bg-rose-100 text-rose-700">Insuffisant</span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-10 text-center text-gray-400 italic">Aucun EC configuré pour cette section.</td>
                                    </tr>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <script>
        const donutCanvas = document.getElementById('repartitionDonutChart');
        if (donutCanvas) {
            const valeursDonut = [
                <?= (int) $nbTresBien ?>,
                <?= (int) $nbValides ?>,
                <?= (int) $nbInsuffisants ?>,
                <?= (int) $nbEnAttente ?>
            ];
            const totalDonut = valeursDonut.reduce((acc, v) => acc + v, 0);

            new Chart(donutCanvas, {
                type: 'doughnut',
                data: {
                    labels: [
                        'Très bien (≥ 14/20)',
                        'Validés (10 – 13,99)',
                        'Insuffisants (< 10/20)',
                        'En attente'
                    ],
                    datasets: [{
                        data: totalDonut > 0 ? valeursDonut : [0, 0, 0, 1],
                        backgroundColor: totalDonut > 0
                            ? [
                                'rgba(5, 150, 105, 0.88)',
                                'rgba(37, 99, 235, 0.85)',
                                'rgba(225, 29, 72, 0.85)',
                                'rgba(156, 163, 175, 0.45)'
                            ]
                            : ['rgba(229, 231, 235, 0.6)'],
                        borderColor: '#ffffff',
                        borderWidth: 2,
                        hoverOffset: 4
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    cutout: '66%',
                    plugins: {
                        legend: {
                            position: 'bottom',
                            labels: {
                                boxWidth: 10,
                                padding: 10,
                                font: { size: 10 }
                            }
                        },
                        tooltip: {
                            callbacks: {
                                label: function(ctx) {
                                    if (totalDonut === 0) return 'Aucune donnée';
                                    const val = Number(ctx.parsed);
                                    const pct = ((val / totalDonut) * 100).toFixed(0);
                                    return ` ${ctx.label} : ${val} EC (${pct}%)`;
                                }
                            }
                        }
                    }
                }
            });
        }
    </script>
</body>
</html>