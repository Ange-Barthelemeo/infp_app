<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Emploi du temps hebdomadaire - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
    <script src="<?= base_url('assets/js/tailwind.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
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

            <div class="p-6 lg:p-8 max-w-[1600px] mx-auto w-full space-y-6">
                <!-- En-tête & Actions -->
                <div class="flex flex-wrap items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Emploi du temps hebdomadaire</h2>
                        <p class="text-sm text-gray-500 mt-1">
                            Semaine du <strong class="text-gray-800"><?= date('d/m/Y', strtotime($dateDebutSemaine)) ?></strong>
                            au <strong class="text-gray-800"><?= date('d/m/Y', strtotime($dateFinSemaine)) ?></strong>
                            <?php if (!empty($classeSelectionnee)): ?>
                                — Classe : <strong class="text-emerald-700"><?= esc($classeSelectionnee['NOMCLASSE'] ?? $classeSelectionnee['CODECLASSE']) ?></strong>
                                (Section : <strong><?= esc($classeSelectionnee['NOMSECTION'] ?? $classeSelectionnee['CODESECTION']) ?></strong>)
                            <?php endif; ?>
                        </p>
                    </div>

                    <div class="flex flex-wrap items-center gap-2.5">
                        <a href="<?= site_url('centre/seances/export-pdf?classe=' . urlencode($filtreClasse) . '&week=' . urlencode($weekValue)) ?>" target="_blank" class="px-4 py-2.5 bg-gray-900 hover:bg-gray-800 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-file-pdf"></i> Télécharger EDT (PDF)
                        </a>
                    </div>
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

                <!-- Barre de sélection Classe & Semaine -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm">
                    <form id="edtFilterForm" action="<?= site_url('centre/seances') ?>" method="GET" class="flex flex-wrap items-center justify-between gap-4">
                        <div class="flex flex-wrap items-center gap-3">
                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Classe</label>
                                <select name="classe" onchange="this.form.submit()" class="h-10 px-3.5 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                                    <?php foreach ($classes as $c): ?>
                                        <option value="<?= esc($c['CODECLASSE']) ?>" <?= ($filtreClasse === (string) $c['CODECLASSE']) ? 'selected' : '' ?>>
                                            <?= esc($c['NOMCLASSE'] ?? $c['CODECLASSE']) ?> — <?= esc($c['NOMSECTION'] ?? $c['CODESECTION']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>

                            <div>
                                <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Semaine</label>
                                <input type="week" name="week" value="<?= esc($weekValue) ?>" onchange="this.form.submit()" class="h-10 px-3.5 rounded-xl border border-gray-200 text-xs font-mono text-gray-800 bg-gray-50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500">
                            </div>
                        </div>

                        <div class="flex items-center gap-2 pt-4 sm:pt-0">
                            <a href="<?= site_url('centre/seances?classe=' . urlencode($filtreClasse) . '&week=' . urlencode($prevWeekValue)) ?>" class="px-3.5 h-10 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 inline-flex items-center gap-1.5">
                                <i class="fa-solid fa-chevron-left text-[10px]"></i> Semaine préc.
                            </a>
                            <a href="<?= site_url('centre/seances?classe=' . urlencode($filtreClasse) . '&week=' . urlencode($currentWeekValue)) ?>" class="px-3.5 h-10 rounded-xl border border-emerald-200 bg-emerald-50 hover:bg-emerald-100 text-xs font-semibold text-emerald-700 inline-flex items-center gap-1.5">
                                Aujourd'hui
                            </a>
                            <a href="<?= site_url('centre/seances?classe=' . urlencode($filtreClasse) . '&week=' . urlencode($nextWeekValue)) ?>" class="px-3.5 h-10 rounded-xl border border-gray-200 bg-white hover:bg-gray-50 text-xs font-semibold text-gray-700 inline-flex items-center gap-1.5">
                                Semaine suiv. <i class="fa-solid fa-chevron-right text-[10px]"></i>
                            </a>
                        </div>
                    </form>
                </div>

                <!-- GRILLE HEBDOMADAIRE ÉPURÉE (LUNDI -> DIMANCHE, CLIC DIRECT SUR LA CASE) -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-4 border-b border-gray-100 flex flex-wrap items-center justify-between gap-2">
                        <div>
                            <h3 class="text-sm font-bold text-gray-900">Grille hebdomadaire</h3>
                            <p class="text-xs text-gray-500">Cliquez directement sur la case d'un jour pour y ajouter une séance.</p>
                        </div>
                        <span class="text-xs font-medium text-emerald-700 bg-emerald-50 border border-emerald-200 px-3 py-1 rounded-full">
                            <?= count($seancesSemaine) ?> séance(s)
                        </span>
                    </div>

                    <div class="overflow-x-auto">
                        <div class="grid grid-cols-7 min-w-[1120px] divide-x divide-gray-200 border-t border-gray-200">
                            <?php foreach ($weekDays as $day): ?>
                                <?php $daySeances = $seancesParJour[$day['date']] ?? []; ?>
                                <div class="flex flex-col min-h-[380px] <?= $day['is_today'] ? 'bg-emerald-50/20' : 'bg-white' ?>">
                                    <!-- En-tête du jour -->
                                    <div class="px-3 py-3 border-b border-gray-200 text-center <?= $day['is_today'] ? 'bg-emerald-50/80' : 'bg-gray-50/70' ?>">
                                        <div class="text-xs font-bold <?= $day['is_today'] ? 'text-emerald-700' : 'text-gray-800' ?>">
                                            <?= esc($day['label']) ?>
                                        </div>
                                        <div class="text-[11px] font-mono <?= $day['is_today'] ? 'text-emerald-600 font-semibold' : 'text-gray-500' ?>">
                                            <?= esc($day['display']) ?>
                                        </div>
                                    </div>

                                    <!-- Case cliquable directement -->
                                    <div
                                        onclick="ouvrirAjoutRapide('<?= esc($day['date']) ?>', '<?= esc($day['label']) ?> <?= esc($day['display']) ?>')"
                                        title="Cliquer pour ajouter une séance le <?= esc($day['display']) ?>"
                                        class="group flex-1 p-2.5 cursor-pointer hover:bg-emerald-50/50 transition flex flex-col justify-between gap-2"
                                    >
                                        <div class="space-y-2">
                                            <?php foreach ($daySeances as $s): ?>
                                                <?php
                                                    $nomForm = trim(($s['NOMFORMATEUR'] ?? '') . ' ' . ($s['PRENOMFORMATEUR'] ?? ''));
                                                    $hd = substr((string) ($s['HEUREDEBUT'] ?? ''), 0, 5);
                                                    $hf = substr((string) ($s['HEUREFIN'] ?? ''), 0, 5);
                                                ?>
                                                <!-- Taille fixe uniforme (h-36) pour chaque carte contenant une matière -->
                                                <div class="h-36 p-2.5 rounded-xl bg-emerald-50/90 border border-emerald-200 text-gray-800 flex flex-col justify-between overflow-hidden">
                                                    <div class="flex items-center justify-between gap-1 shrink-0">
                                                        <span class="font-mono text-[10px] font-bold text-emerald-800 truncate">
                                                            <?= esc($hd) ?> - <?= esc($hf) ?>
                                                        </span>
                                                        <div class="flex items-center gap-1.5 shrink-0" onclick="event.stopPropagation()">
                                                            <button
                                                                type="button"
                                                                onclick='ouvrirEditionRapide(<?= json_encode([
                                                                    "numseance"  => $s["NUMSEANCE"],
                                                                    "codeec"     => $s["CODEEC"],
                                                                    "numcinform" => $s["NUMCINFORM"],
                                                                    "dateseance" => $s["DATESEANCE"],
                                                                    "heuredebut" => $hd,
                                                                    "heurefin"   => $hf,
                                                                    "label"      => $day["label"] . " " . $day["display"],
                                                                ]) ?>)'
                                                                class="text-blue-600 hover:text-blue-800 text-[11px]"
                                                                title="Modifier"
                                                            >
                                                                <i class="fa-solid fa-pen"></i>
                                                            </button>
                                                            <a href="<?= site_url('centre/seances/delete/' . $s['NUMSEANCE']) ?>" onclick="return confirm('Supprimer cette séance ?')" class="text-rose-600 hover:text-rose-800 text-[11px]" title="Supprimer">
                                                                <i class="fa-solid fa-trash"></i>
                                                            </a>
                                                        </div>
                                                    </div>

                                                    <div class="font-bold text-xs text-gray-900 leading-snug line-clamp-2 my-1">
                                                        <?= esc($s['NOMEC'] ?? $s['CODEEC']) ?>
                                                    </div>

                                                    <div class="space-y-0.5 shrink-0">
                                                        <div class="text-[11px] text-gray-600 truncate">
                                                            <i class="fa-solid fa-chalkboard-user mr-1 text-emerald-600"></i>
                                                            <?= esc($nomForm !== '' ? $nomForm : $s['NUMCINFORM']) ?>
                                                        </div>
                                                        <div class="text-[10px] font-mono text-gray-500 truncate">
                                                            <?= esc($s['NOMCLASSE'] ?? $s['CODECLASSE']) ?>
                                                        </div>
                                                    </div>
                                                </div>
                                            <?php endforeach; ?>
                                        </div>

                                        <div class="pt-2 text-center text-[11px] text-gray-400 group-hover:text-emerald-700 transition select-none">
                                            <i class="fa-solid fa-plus mr-1"></i> Cliquer pour ajouter
                                        </div>
                                    </div>
                                </div>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>
            </div>
        </main>
    </div>

    <!-- Formulaire pré-rempli unique (Ajout au clic sur une case / Modification au clic sur le crayon) -->
    <div id="quickAddModal" class="fixed inset-0 bg-black/40 hidden items-center justify-center z-50 p-4">
        <div class="bg-white rounded-2xl border border-gray-200 shadow-xl max-w-lg w-full overflow-hidden">
            <div class="bg-emerald-700 px-6 py-4 text-white flex items-center justify-between">
                <div>
                    <h4 id="quickModalTitle" class="text-sm font-bold">Ajouter une séance</h4>
                    <p id="quickSlotLabel" class="text-xs text-emerald-100 font-mono"></p>
                </div>
                <button type="button" onclick="fermerAjoutRapide()" class="text-white/80 hover:text-white">
                    <i class="fa-solid fa-xmark text-base"></i>
                </button>
            </div>

            <form id="quickSeanceForm" action="<?= site_url('centre/seances/store') ?>" method="POST" class="p-6 space-y-4">
                <?= csrf_field() ?>
                <input type="hidden" name="redirect_to" value="<?= current_url() . '?' . http_build_query($_GET) ?>">
                <input type="hidden" name="codeclasse" value="<?= esc($filtreClasse) ?>">

                <div class="px-3.5 py-2.5 rounded-xl bg-emerald-50/70 border border-emerald-200/80 text-xs text-emerald-900 flex items-center justify-between">
                    <span>
                        Classe : <strong><?= esc($classeSelectionnee['NOMCLASSE'] ?? $filtreClasse) ?></strong>
                    </span>
                    <?php if (!empty($classeSelectionnee['NOMSECTION']) || !empty($classeSelectionnee['CODESECTION'])): ?>
                        <span class="font-semibold text-emerald-700">
                            <?= esc($classeSelectionnee['NOMSECTION'] ?? $classeSelectionnee['CODESECTION']) ?>
                        </span>
                    <?php endif; ?>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Élément Constitutif (EC) *</label>
                    <select id="quickEc" name="codeec" required onchange="majInfoVolumeEc()" class="w-full h-10 px-3.5 rounded-xl border border-gray-300 text-xs font-medium bg-white">
                        <option value="">Sélectionner un EC</option>
                        <?php foreach ($elemconsts as $ec): ?>
                            <?php
                                $codeEcVal = (string) ($ec['CODEEC'] ?? '');
                                $vol = $volumesEcCentre[$codeEcVal] ?? null;
                            ?>
                            <option value="<?= esc($codeEcVal) ?>">
                                <?= esc($ec['NOMEC'] ?? $codeEcVal) ?> (<?= esc($codeEcVal) ?>)<?php if ($vol): ?> — Restant : <?= esc($vol['restant']) ?>h / <?= esc($vol['total']) ?>h<?php endif; ?>
                            </option>
                        <?php endforeach; ?>
                    </select>
                    <p id="quickVolumeInfo" class="text-[11px] text-emerald-700 font-medium mt-1">
                        Sélectionnez un EC pour voir le volume horaire restant de ce centre.
                    </p>
                </div>

                <div>
                    <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Formateur *</label>
                    <select id="quickFormateur" name="numcinform" required class="w-full h-10 px-3.5 rounded-xl border border-gray-300 text-xs font-medium bg-white">
                        <option value="">Sélectionner un formateur</option>
                        <?php foreach ($formateurs as $f): ?>
                            <option value="<?= esc($f['NUMCINFORM']) ?>">
                                <?= esc(trim(($f['NOMFORMATEUR'] ?? '') . ' ' . ($f['PRENOMFORMATEUR'] ?? ''))) ?> (<?= esc($f['NUMCINFORM']) ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                </div>

                <div class="grid grid-cols-3 gap-3">
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Date *</label>
                        <input id="quickDate" type="date" name="dateseance" required class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Début *</label>
                        <input id="quickDebut" type="time" name="heuredebut" value="08:00" required class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1">Fin *</label>
                        <input id="quickFin" type="time" name="heurefin" value="10:00" required class="w-full h-10 px-3 rounded-xl border border-gray-300 text-xs">
                    </div>
                </div>

                <div class="flex items-center justify-end gap-2.5 pt-3 border-t border-gray-100">
                    <button type="button" onclick="fermerAjoutRapide()" class="px-4 py-2 rounded-xl bg-gray-100 hover:bg-gray-200 text-xs font-semibold text-gray-700">
                        Annuler
                    </button>
                    <button id="quickSubmitBtn" type="submit" class="px-5 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 text-xs font-semibold text-white">
                        Enregistrer la séance
                    </button>
                </div>
            </form>
        </div>
    </div>

    <script>
        const storeUrl = <?= json_encode(site_url('centre/seances/store')) ?>;
        const updateBaseUrl = <?= json_encode(site_url('centre/seances/update')) ?>;
        const volumesEcCentre = <?= json_encode($volumesEcCentre ?? []) ?>;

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
        });

        function majInfoVolumeEc() {
            const codeEc = document.getElementById('quickEc').value;
            const infoEl = document.getElementById('quickVolumeInfo');
            if (!codeEc || !volumesEcCentre[codeEc]) {
                infoEl.innerText = 'Sélectionnez un EC pour voir le volume horaire restant de ce centre.';
                return;
            }
            const v = volumesEcCentre[codeEc];
            infoEl.innerText = `Volume restant (ce centre) : ${v.restant}h / ${v.total}h (Consommé : ${v.consomme}h)`;
        }

        function ouvrirAjoutRapide(dateIso, jourLabel) {
            const form = document.getElementById('quickSeanceForm');
            form.action = storeUrl;
            document.getElementById('quickModalTitle').innerText = 'Ajouter une séance';
            document.getElementById('quickSubmitBtn').innerText = 'Enregistrer la séance';
            document.getElementById('quickEc').value = '';
            document.getElementById('quickFormateur').value = '';
            document.getElementById('quickDate').value = dateIso;
            document.getElementById('quickDebut').value = '08:00';
            document.getElementById('quickFin').value = '10:00';
            document.getElementById('quickSlotLabel').innerText = jourLabel;
            majInfoVolumeEc();

            const modal = document.getElementById('quickAddModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function ouvrirEditionRapide(seance) {
            const form = document.getElementById('quickSeanceForm');
            form.action = updateBaseUrl + '/' + encodeURIComponent(seance.numseance);
            document.getElementById('quickModalTitle').innerText = 'Modifier la séance #' + seance.numseance;
            document.getElementById('quickSubmitBtn').innerText = 'Mettre à jour';
            document.getElementById('quickEc').value = seance.codeec || '';
            document.getElementById('quickFormateur').value = seance.numcinform || '';
            document.getElementById('quickDate').value = seance.dateseance || '';
            document.getElementById('quickDebut').value = seance.heuredebut || '08:00';
            document.getElementById('quickFin').value = seance.heurefin || '10:00';
            document.getElementById('quickSlotLabel').innerText = seance.label || '';
            majInfoVolumeEc();

            const modal = document.getElementById('quickAddModal');
            modal.classList.remove('hidden');
            modal.classList.add('flex');
        }

        function fermerAjoutRapide() {
            const modal = document.getElementById('quickAddModal');
            modal.classList.add('hidden');
            modal.classList.remove('flex');
        }
    </script>
</body>
</html>