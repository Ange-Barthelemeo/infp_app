<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Élèves de la Classe <?= esc($classe['CODECLASSE']) ?> - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
    <script src="<?= base_url('assets/js/tailwind.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
</head>
<body class="bg-gray-50 font-sans antialiased flex flex-col h-screen overflow-hidden">
    <!-- BANDE TRICOLORE INSTITUTIONNELLE -->
    <div class="h-1.5 w-full flex shrink-0">
        <div class="w-1/3 bg-red-600"></div>
        <div class="w-1/3 bg-white"></div>
        <div class="w-1/3 bg-emerald-600"></div>
    </div>

    <div class="flex flex-1 overflow-hidden">
        <!-- APPEL DU SIDEBAR -->
        <?= view('gestionnaire/sidebar', ['user' => ['NOM' => $nom ?? '', 'PRENOMS' => $prenoms ?? ''], 'immutilisateur' => $immutilisateur]) ?>

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE GESTIONNAIRE DE CENTRE - CENTRE : <?= esc($classe['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <!-- Contenu de la page -->
            <div class="p-8 max-w-7xl mx-auto w-full space-y-6">
                <?php
                    $nomProm = $classe['NOMPROM'] ?? ($classe['CODEPROM'] ?? '');
                    $anneeDebut = $classe['ANNEEDEBUT'] ?? '';
                    $anneeFin = $classe['ANNEEFIN'] ?? '';
                    $affichageProm = ($anneeDebut !== '' && $anneeFin !== '')
                        ? "{$nomProm} ({$anneeDebut} - {$anneeFin})"
                        : $nomProm;
                ?>

                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">
                            Élèves de la classe : <span class="text-emerald-700"><?= esc($classe['NOMCLASSE'] ?? $classe['CODECLASSE']) ?></span>
                        </h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Code : <span class="font-mono font-semibold text-gray-700"><?= esc($classe['CODECLASSE']) ?></span>
                            <?php if (!empty($classe['NOMSECTION'])): ?>
                                — Section : <strong><?= esc($classe['NOMSECTION']) ?></strong>
                            <?php endif; ?>
                            <?php if (!empty($affichageProm)): ?>
                                — Promotion : <strong><?= esc($affichageProm) ?></strong>
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex items-center gap-3">
                        <a href="<?= site_url('centre/classes') ?>" class="px-4 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs rounded-xl transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-arrow-left"></i> Retour aux classes
                        </a>
                        <a href="<?= site_url('centre/eleves/create?classe=' . urlencode($classe['CODECLASSE'])) ?>" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-plus"></i> Nouvel élève
                        </a>
                    </div>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="flash-message p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                            <span><?= session()->getFlashdata('success') ?></span>
                        </div>
                        <button onclick="dismissFlash(this)" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="flash-message p-3.5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                            <span><?= session()->getFlashdata('error') ?></span>
                        </div>
                        <button onclick="dismissFlash(this)" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <!-- Tableau des élèves -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Liste des élèves affectés</h3>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total : <?= count($eleves) ?> élève(s)<?php if (!empty($classe['CAPACITEMAX'])): ?> / <?= esc($classe['CAPACITEMAX']) ?> max<?php endif; ?>
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse table-auto">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4 whitespace-nowrap">Matricule</th>
                                    <th class="py-3.5 px-4">Nom &amp; Prénoms</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">N° CIN</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Téléphone</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Statut Examen</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Statut Final</th>
                                    <th class="py-3.5 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($eleves)): ?>
                                    <?php foreach ($eleves as $e): ?>
                                        <?php
                                            $matricule = $e['MATRICULEELEVE'] ?? ($e['MATRICULE'] ?? '');
                                            $nomEleve = $e['NOMELEVE'] ?? ($e['NOM'] ?? '');
                                            $prenomsEleve = $e['PRENOMELEVE'] ?? ($e['PRENOMS'] ?? '');
                                            $cinEleve = $e['NUMCINELEVE'] ?? ($e['NUMCIN'] ?? '-');
                                            $telEleve = $e['TELEPHONEELEVE'] ?? ($e['TELEPHONE'] ?? '-');
                                            $statutExam = $e['STATUTEXAMEN'] ?? '-';
                                            $statutFinal = $e['STATUTFINAL'] ?? 'En cours';
                                        ?>
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="py-4 px-4 font-mono font-semibold text-emerald-700 whitespace-nowrap"><?= esc($matricule) ?></td>
                                            <td class="py-4 px-4 font-bold text-gray-900"><?= esc(trim($nomEleve . ' ' . $prenomsEleve)) ?></td>
                                            <td class="py-4 px-4 font-mono text-gray-700 whitespace-nowrap"><?= esc($cinEleve) ?></td>
                                            <td class="py-4 px-4 font-mono text-gray-700 whitespace-nowrap"><?= esc($telEleve) ?></td>
                                            <td class="py-4 px-4 text-gray-700 whitespace-nowrap"><?= esc($statutExam) ?></td>
                                            <td class="py-4 px-4 whitespace-nowrap">
                                                <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold <?= $statutFinal === 'Admis' ? 'bg-emerald-100 text-emerald-800' : ($statutFinal === 'Non Admis' ? 'bg-rose-100 text-rose-700' : 'bg-gray-100 text-gray-700') ?>">
                                                    <?= esc($statutFinal) ?>
                                                </span>
                                            </td>
                                            <td class="py-3 px-4 text-center align-middle whitespace-nowrap">
                                                <?php if ($matricule !== ''): ?>
                                                    <div class="inline-flex items-center justify-center gap-2">
                                                        <a href="<?= site_url('centre/eleves/notes/' . urlencode($matricule)) ?>" class="px-3 h-7 text-[11px] font-semibold rounded-lg border border-emerald-200 bg-emerald-50/80 hover:bg-emerald-100 text-emerald-700 transition inline-flex items-center justify-center gap-1.5" title="Voir les notes et graphiques de l'élève">
                                                            <i class="fa-solid fa-chart-column"></i>
                                                            <span>Voir les notes</span>
                                                        </a>
                                                        <a href="<?= site_url('centre/eleves/edit/' . urlencode($matricule)) ?>" class="px-3 h-7 text-[11px] font-semibold rounded-lg border border-blue-200 bg-blue-50/70 hover:bg-blue-100 text-blue-700 transition inline-flex items-center justify-center gap-1.5" title="Modifier l'élève">
                                                            <i class="fa-solid fa-pen-to-square"></i>
                                                            <span>Modifier</span>
                                                        </a>
                                                    </div>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="7" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun élève enregistré dans cette classe pour le moment.
                                        </td>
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
        function dismissFlash(btn) {
            const msg = btn.closest('.flash-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }
    </script>
</body>
</html>