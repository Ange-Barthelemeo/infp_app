<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Notes - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
    <script src="<?= base_url('assets/js/tailwind.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
</head>
<body class="bg-gray-50 font-sans antialiased flex flex-col h-screen overflow-hidden">
    <!-- BANDE TRICOLORE -->
    <div class="h-1.5 w-full flex shrink-0">
        <div class="w-1/3 bg-red-600"></div>
        <div class="w-1/3 bg-white"></div>
        <div class="w-1/3 bg-emerald-600"></div>
    </div>

    <div class="flex flex-1 overflow-hidden">
        <?php
        $rawIm = preg_replace('/\D+/', '', (string) ($immutilisateur ?? ''));
        $imFormate = strlen($rawIm) === 6
            ? substr($rawIm, 0, 3) . ' ' . substr($rawIm, 3, 3)
            : (string) ($immutilisateur ?? '');

        $currentUri = uri_string();
        $currentUri = preg_replace('#^index\.php/#', '', $currentUri);
        ?>

        <!-- SIDEBAR RESPONSABLE DE CENTRE -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between shrink-0">
            <div>
                <div class="p-6 border-b border-gray-100 flex items-center space-x-3">
                    <div class="w-9 h-6 rounded overflow-hidden shadow-sm flex border border-gray-200 shrink-0">
                        <div class="w-1/3 h-full bg-white"></div>
                        <div class="w-2/3 h-full flex flex-col">
                            <div class="h-1/2 w-full bg-red-600"></div>
                            <div class="h-1/2 w-full bg-emerald-600"></div>
                        </div>
                    </div>
                    <div>
                        <h1 class="text-sm font-bold text-gray-800"><?= esc(get_setting('app_name', 'INFP Madagascar')) ?></h1>
                        <p class="text-[11px] text-gray-500">Responsable de Centre</p>
                    </div>
                </div>

                <div class="p-4 m-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow-sm shrink-0">
                        <?= strtoupper(substr($prenoms ?? 'R', 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-gray-900 truncate"><?= esc(($prenoms ?? '') . ' ' . ($nom ?? 'Responsable')) ?></p>
                        <p class="text-[10px] font-mono text-gray-500"><?= esc($imFormate) ?></p>
                    </div>
                </div>

                <nav class="px-4 space-y-1 overflow-y-auto max-h-[calc(100vh-280px)] pb-4">
                    <a href="<?= base_url('responsable/dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= ($currentUri == 'responsable/dashboard' || $currentUri == 'responsable') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Tableau de bord</span>
                    </a>

                    <a href="<?= base_url('responsable/eleves') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/eleves') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-user-graduate w-5"></i>
                        <span>Élèves-Maîtres</span>
                    </a>

                    <a href="<?= base_url('responsable/formateurs') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/formateurs') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chalkboard-user w-5"></i>
                        <span>Formateurs</span>
                    </a>

                    <a href="<?= base_url('responsable/notes') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/notes') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-clipboard-check w-5"></i>
                        <span>Notes et Admis</span>
                    </a>

                    <a href="<?= base_url('responsable/certificats') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/certificats') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-certificate w-5"></i>
                        <span>Certificats</span>
                    </a>

                    <a href="<?= base_url('responsable/profile') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/profile') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-user-gear w-5"></i>
                        <span>Mon Profil</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <a href="<?= base_url('logout') ?>" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm font-medium transition">
                    <i class="fa-solid fa-right-from-bracket w-5"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </aside>

        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE RESPONSABLE DE CENTRE - CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-6 lg:p-8 max-w-[1600px] mx-auto w-full space-y-6">
                <!-- En-tête -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Notes & Délibérations</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Saisie réservée aux élèves actifs et autorisés à l'examen, tant qu'aucun certificat n'est délivré.
                            <?php if (!empty($classeSelectionnee)): ?>
                                — Classe : <strong class="text-emerald-700"><?= esc($classeSelectionnee['NOMCLASSE'] ?? $classeSelectionnee['CODECLASSE']) ?></strong>
                                (Section : <strong><?= esc($classeSelectionnee['NOMSECTION'] ?? $classeSelectionnee['CODESECTION']) ?></strong>)
                            <?php endif; ?>
                        </p>
                    </div>
                </div>

                <!-- ONGLETS DE NAVIGATION -->
                <div class="flex border-b border-gray-200 gap-4 text-xs font-semibold">
                    <a href="<?= site_url('responsable/notes') ?>" class="pb-3 border-b-2 border-emerald-600 text-emerald-700 flex items-center gap-2">
                        <i class="fa-solid fa-table-cells"></i> Grille de saisie des notes
                    </a>
                </div>

                <!-- Messages Flash (disparition automatique après 5s) -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div class="flash-message p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                            <span><?= esc(session()->getFlashdata('success')) ?></span>
                        </div>
                        <button type="button" onclick="dismissFlash(this)" class="text-emerald-500 hover:text-emerald-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="flash-message p-3.5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-red-600 text-base"></i>
                            <span><?= esc(session()->getFlashdata('error')) ?></span>
                        </div>
                        <button type="button" onclick="dismissFlash(this)" class="text-red-500 hover:text-red-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <!-- Barre de sélection de Classe & Recherche Élève -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm">
                    <form id="filterForm" action="<?= site_url('responsable/notes') ?>" method="GET" class="grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                        <div class="md:col-span-5">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Classe (Section automatique)</label>
                            <select name="classe" onchange="this.form.submit()" class="w-full h-10 px-3.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                <?php foreach ($classes as $c): ?>
                                    <option value="<?= esc($c['CODECLASSE']) ?>" <?= ($filtreClasse === (string) $c['CODECLASSE']) ? 'selected' : '' ?>>
                                        <?= esc($c['NOMCLASSE'] ?? $c['CODECLASSE']) ?> — <?= esc($c['NOMSECTION'] ?? $c['CODESECTION']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>

                        <div class="md:col-span-6">
                            <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Filtrer un élève</label>
                            <div class="relative">
                                <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs"></i>
                                <input type="text" id="searchInput" name="search" value="<?= esc($search ?? '') ?>" placeholder="Matricule, nom ou prénom..." class="w-full h-10 pl-9 pr-3 rounded-xl border border-gray-200 text-xs bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="md:col-span-1 flex gap-1.5">
                            <button type="submit" class="w-full h-10 bg-gray-900 hover:bg-gray-800 text-white rounded-xl transition flex items-center justify-center text-xs font-semibold" title="Filtrer">
                                <i class="fa-solid fa-filter"></i>
                            </button>
                            <a href="<?= site_url('responsable/notes?classe=' . urlencode($filtreClasse)) ?>" class="w-full h-10 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center" title="Réinitialiser la recherche">
                                <i class="fa-solid fa-rotate-right text-xs"></i>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- GRILLE INTERACTIVE DE SAISIE DES NOTES -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-3">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Grille de saisie des notes (/ 20)</h3>
                            <p class="text-xs text-gray-500">Cliquez directement dans une case active. Appuyez sur <kbd class="px-1.5 py-0.5 bg-gray-100 border rounded text-[10px]">Entrée</kbd> pour descendre d'une ligne.</p>
                        </div>
                        <div class="flex items-center gap-2 text-xs">
                            <span class="font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                                <?= count($eleves) ?> élève(s)
                            </span>
                            <span class="font-medium text-gray-600 bg-gray-100 px-3 py-1 rounded-full">
                                <?= count($elemconsts) ?> EC
                            </span>
                        </div>
                    </div>

                    <?php if (empty($eleves)): ?>
                        <div class="py-14 text-center text-gray-400 text-sm italic">
                            Aucun élève trouvé pour cette classe.
                        </div>
                    <?php elseif (empty($elemconsts)): ?>
                        <div class="py-14 text-center text-amber-600 text-sm">
                            Aucun élément constitutif (EC) associé à la section de cette classe dans la table <strong>SUIVRE</strong>.
                        </div>
                    <?php else: ?>
                        <form id="notesGridForm" action="<?= site_url('responsable/notes/save-grid') ?>" method="POST">
                            <?= csrf_field() ?>
                            <input type="hidden" name="codeclasse" value="<?= esc($filtreClasse) ?>">
                            <input type="hidden" name="search" value="<?= esc($search) ?>">

                            <div class="w-full overflow-x-auto">
                                <table class="w-full text-left border-collapse">
                                    <thead>
                                        <tr class="bg-gray-50/80 text-[11px] font-bold text-gray-500 uppercase tracking-wider border-b border-gray-200">
                                            <th class="py-3.5 px-4 sticky left-0 bg-gray-50 z-10 border-r border-gray-200 min-w-[260px]">
                                                Élève-maître &amp; Éligibilité
                                            </th>
                                            <?php foreach ($elemconsts as $colIdx => $ec): ?>
                                                <?php
                                                    $coeff = isset($ec['COEFFICIENT']) && is_numeric($ec['COEFFICIENT']) && (float) $ec['COEFFICIENT'] > 0
                                                        ? (float) $ec['COEFFICIENT']
                                                        : (isset($ec['COEFF']) && is_numeric($ec['COEFF']) && (float) $ec['COEFF'] > 0 ? (float) $ec['COEFF'] : 1);
                                                ?>
                                                <th class="py-3.5 px-3 text-center border-r border-gray-100 min-w-[145px]">
                                                    <div class="text-gray-800 font-bold normal-case text-xs leading-tight">
                                                        <?= esc($ec['NOMEC'] ?? $ec['CODEEC']) ?>
                                                    </div>
                                                    <div class="text-[10px] font-mono text-emerald-700 mt-0.5">
                                                        <?= esc($ec['CODEEC']) ?> (Coeff. <?= esc($coeff) ?>)
                                                    </div>
                                                </th>
                                            <?php endforeach; ?>
                                            <th class="py-3.5 px-4 text-center min-w-[120px] bg-emerald-50/40 text-emerald-800">
                                                Moyenne / 20
                                            </th>
                                            <th class="py-3.5 px-4 text-center min-w-[130px]">
                                                Statut Résultat
                                            </th>
                                        </tr>
                                    </thead>
                                    <tbody class="divide-y divide-gray-100 text-xs">
                                        <?php foreach ($eleves as $rowIdx => $eleve): ?>
                                            <?php
                                                $mat = (string) $eleve['MATRICULEELEVE'];
                                                $matKey = strtoupper(trim($mat));
                                                $nomComplet = trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''));
                                                $aCertificat = !empty($certificatsDelivres[$mat]) || !empty($certificatsDelivres[$matKey]);
                                                $eligible = !$aCertificat && ($eligibiliteEleves[$mat] ?? ($eligibiliteEleves[$matKey] ?? false));
                                                $complet = $completudeEleves[$mat] ?? ($completudeEleves[$matKey] ?? false);
                                                $moy = ($complet && isset($moyennesEleves[$mat])) ? $moyennesEleves[$mat] : (($complet && isset($moyennesEleves[$matKey])) ? $moyennesEleves[$matKey] : null);
                                                $statutAffichage = $statutsAffichage[$mat] ?? ($statutsAffichage[$matKey] ?? ($complet ? ($moy >= 10 ? 'Admis' : 'Non Admis') : 'En attente'));
                                            ?>
                                            <tr class="hover:bg-emerald-50/20 transition <?= !$eligible ? 'bg-gray-50/80' : '' ?>" data-student-row="<?= esc($mat) ?>">
                                                <td class="py-2.5 px-4 sticky left-0 <?= !$eligible ? 'bg-gray-50' : 'bg-white' ?> z-10 border-r border-gray-200">
                                                    <div class="font-bold text-gray-900"><?= esc($nomComplet) ?></div>
                                                    <div class="flex items-center gap-1.5 mt-0.5 flex-wrap">
                                                        <span class="text-[10px] font-mono text-emerald-700"><?= esc($mat) ?></span>
                                                        <?php if ($aCertificat): ?>
                                                            <span class="px-1.5 py-0.2 text-[9px] font-semibold rounded-full bg-amber-100 text-amber-800" title="Certificat délivré : saisie et modification bloquées">
                                                                Certificat délivré (Verrouillé)
                                                            </span>
                                                        <?php elseif ($eligible): ?>
                                                            <span class="px-1.5 py-0.2 text-[9px] font-semibold rounded-full bg-emerald-100 text-emerald-800">
                                                                Autorisé &amp; Actif
                                                            </span>
                                                        <?php else: ?>
                                                            <span class="px-1.5 py-0.2 text-[9px] font-semibold rounded-full bg-rose-100 text-rose-700" title="Saisie bloquée : compte inactif ou examen non autorisé">
                                                                Saisie bloquée
                                                            </span>
                                                        <?php endif; ?>
                                                    </div>
                                                </td>

                                                <?php foreach ($elemconsts as $colIdx => $ec): ?>
                                                    <?php
                                                        $codeEc = (string) $ec['CODEEC'];
                                                        $val = $notesMap[$matKey][$codeEc] ?? ($notesMap[$mat][$codeEc] ?? '');
                                                        $coeff = isset($ec['COEFFICIENT']) && is_numeric($ec['COEFFICIENT']) && (float) $ec['COEFFICIENT'] > 0
                                                            ? (float) $ec['COEFFICIENT']
                                                            : (isset($ec['COEFF']) && is_numeric($ec['COEFF']) && (float) $ec['COEFF'] > 0 ? (float) $ec['COEFF'] : 1);
                                                    ?>
                                                    <td class="p-1.5 text-center border-r border-gray-100">
                                                        <input
                                                            type="number"
                                                            step="0.01"
                                                            min="0"
                                                            max="20"
                                                            name="notes[<?= esc($mat) ?>][<?= esc($codeEc) ?>]"
                                                            value="<?= $val !== '' && $val !== null ? esc($val) : '' ?>"
                                                            data-row="<?= $rowIdx ?>"
                                                            data-col="<?= $colIdx ?>"
                                                            data-student="<?= esc($mat) ?>"
                                                            data-coeff="<?= esc($coeff) ?>"
                                                            data-locked="<?= $aCertificat ? '1' : '0' ?>"
                                                            <?= !$eligible ? 'disabled readonly' : '' ?>
                                                            placeholder="<?= $aCertificat ? 'Verrouillé' : ($eligible ? '—' : 'Bloqué') ?>"
                                                            class="note-cell w-24 h-10 text-center font-mono font-bold text-xs rounded-lg border <?= $eligible ? 'border-gray-200 bg-gray-50/70 text-gray-900 focus:bg-white focus:border-emerald-500 focus:ring-2 focus:ring-emerald-500/30 focus:outline-none' : ($aCertificat ? 'border-amber-200 bg-amber-50/70 text-amber-800 cursor-not-allowed' : 'border-gray-200 bg-gray-200/70 text-gray-400 cursor-not-allowed') ?> transition"
                                                        >
                                                    </td>
                                                <?php endforeach; ?>

                                                <td class="py-2.5 px-4 text-center font-mono font-bold bg-emerald-50/20">
                                                    <span class="student-avg px-2.5 py-1 rounded-full <?= $moy !== null ? ($moy >= 10 ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700') : 'bg-gray-100 text-gray-400' ?>" data-avg-for="<?= esc($mat) ?>">
                                                        <?= $moy !== null ? number_format((float) $moy, 2) : '—' ?>
                                                    </span>
                                                </td>

                                                <td class="py-2.5 px-4 text-center">
                                                    <span class="student-status px-2.5 py-1 rounded-full text-[10px] font-semibold <?= $complet ? ($statutAffichage === 'Admis' ? 'bg-emerald-100 text-emerald-800' : 'bg-rose-100 text-rose-700') : 'bg-gray-100 text-gray-500' ?>" data-status-for="<?= esc($mat) ?>">
                                                        <?= esc($statutAffichage) ?>
                                                    </span>
                                                </td>
                                            </tr>
                                        <?php endforeach; ?>
                                    </tbody>
                                </table>
                            </div>

                            <div class="p-4 bg-gray-50/70 border-t border-gray-200 flex items-center justify-between">
                                <span class="text-xs text-gray-500">
                                    Le statut de résultat n'est attribué qu'une fois toutes les notes de l'élève saisies, et les notes sont verrouillées dès qu'un certificat est délivré.
                                </span>
                                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Enregistrer toutes les notes
                                </button>
                            </div>
                        </form>
                    <?php endif; ?>
                </div>
            </div>
        </main>
    </div>

    <script>
        function dismissFlash(btn) {
            const msg = btn.closest('.flash-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 400);
            }
        }

        document.addEventListener('DOMContentLoaded', function() {
            setTimeout(() => {
                document.querySelectorAll('.flash-message').forEach(msg => {
                    msg.style.opacity = '0';
                    setTimeout(() => msg.remove(), 400);
                });
            }, 5000);

            function recalculerLigne(matricule) {
                const inputs = Array.from(document.querySelectorAll(`.note-cell[data-student="${CSS.escape(matricule)}"]`));
                const badgeAvg = document.querySelector(`.student-avg[data-avg-for="${CSS.escape(matricule)}"]`);
                const badgeStatus = document.querySelector(`.student-status[data-status-for="${CSS.escape(matricule)}"]`);
                if (!badgeAvg || !badgeStatus || inputs.length === 0) return;

                if (inputs.some(inp => inp.dataset.locked === '1' || inp.disabled || inp.readOnly)) {
                    return;
                }

                let sommePonderee = 0;
                let sommeCoeffs = 0;
                let toutesRenseignees = true;

                inputs.forEach(inp => {
                    const raw = inp.value.trim().replace(',', '.');
                    const coeff = parseFloat(inp.dataset.coeff || '1') || 1;
                    if (raw === '' || Number.isNaN(parseFloat(raw))) {
                        toutesRenseignees = false;
                        return;
                    }
                    const v = parseFloat(raw);
                    if (v < 0 || v > 20) {
                        toutesRenseignees = false;
                        return;
                    }
                    sommePonderee += (v * coeff);
                    sommeCoeffs += coeff;
                });

                badgeAvg.className = 'student-avg px-2.5 py-1 rounded-full';
                badgeStatus.className = 'student-status px-2.5 py-1 rounded-full text-[10px] font-semibold';

                if (!toutesRenseignees || sommeCoeffs === 0) {
                    badgeAvg.textContent = '—';
                    badgeAvg.classList.add('bg-gray-100', 'text-gray-400');

                    badgeStatus.textContent = 'En attente';
                    badgeStatus.classList.add('bg-gray-100', 'text-gray-500');
                } else {
                    const moy = (sommePonderee / sommeCoeffs).toFixed(2);
                    const moyNum = parseFloat(moy);
                    badgeAvg.textContent = moy;

                    if (moyNum >= 10) {
                        badgeAvg.classList.add('bg-emerald-100', 'text-emerald-800');
                        badgeStatus.textContent = 'Admis';
                        badgeStatus.classList.add('bg-emerald-100', 'text-emerald-800');
                    } else {
                        badgeAvg.classList.add('bg-rose-100', 'text-rose-700');
                        badgeStatus.textContent = 'Non Admis';
                        badgeStatus.classList.add('bg-rose-100', 'text-rose-700');
                    }
                }
            }

            document.querySelectorAll('.note-cell:not(:disabled):not([readonly])').forEach(input => {
                input.addEventListener('input', function() {
                    recalculerLigne(this.dataset.student);
                });

                input.addEventListener('keydown', function(e) {
                    const row = parseInt(this.dataset.row, 10);
                    const col = parseInt(this.dataset.col, 10);

                    if (e.key === 'Enter' || e.key === 'ArrowDown') {
                        e.preventDefault();
                        for (let r = row + 1; ; r++) {
                            const next = document.querySelector(`.note-cell[data-row="${r}"][data-col="${col}"]:not(:disabled):not([readonly])`);
                            if (next) {
                                next.focus();
                                next.select();
                                break;
                            }
                            if (!document.querySelector(`.note-cell[data-row="${r}"][data-col="${col}"]`)) {
                                break;
                            }
                        }
                    } else if (e.key === 'ArrowUp') {
                        e.preventDefault();
                        for (let r = row - 1; r >= 0; r--) {
                            const prev = document.querySelector(`.note-cell[data-row="${r}"][data-col="${col}"]:not(:disabled):not([readonly])`);
                            if (prev) {
                                prev.focus();
                                prev.select();
                                break;
                            }
                        }
                    }
                });
            });
        });
    </script>
</body>
</html>