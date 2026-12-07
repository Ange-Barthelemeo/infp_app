<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Délivrance de Certificats - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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
        <?php
        $rawIm = preg_replace('/\D+/', '', (string) ($immutilisateur ?? ''));
        $imFormate = strlen($rawIm) === 6
            ? substr($rawIm, 0, 3) . ' ' . substr($rawIm, 3, 3)
            : (string) ($immutilisateur ?? '');

        $currentUri = uri_string();
        $currentUri = preg_replace('#^index\.php/#', '', $currentUri);
        $mentionsOptions = $mentionsList ?? ['Passable', 'Assez bien', 'Bien', 'Très bien', 'Honorable'];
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
                    <a href="<?= base_url('responsable/dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= ($currentUri === 'responsable/dashboard' || $currentUri === 'responsable') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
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

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <?= esc($centre['NOMCENTRE'] ?? 'CENTRE RÉGIONAL') ?> — DÉLIVRANCE DE CERTIFICATS
                    </span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-8 max-w-7xl mx-auto w-full space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Délivrance de certificats</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Filtrez par promotion, classe ou section et sélectionnez tous les élèves admis éligibles pour une délivrance groupée ou individuelle.
                    </p>
                </div>

                <?php if (session()->getFlashdata('success')): ?>
                    <div class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-circle-check text-emerald-600"></i>
                        <span><?= esc(session()->getFlashdata('success')) ?></span>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <!-- Filtres Promotion, Classe, Section & Recherche -->
                <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm grid grid-cols-1 md:grid-cols-12 gap-3 items-end">
                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Promotion</label>
                        <select id="promotionFilter" class="w-full h-9 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                            <option value="">Toutes les promotions</option>
                            <?php foreach ($promotions ?? [] as $promo): ?>
                                <option value="<?= esc($promo) ?>" <?= ($filtrePromotion ?? '') === $promo ? 'selected' : '' ?>>
                                    <?= esc($promo) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Classe</label>
                        <select id="classeFilter" class="w-full h-9 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                            <option value="">Toutes les classes</option>
                            <?php foreach ($classes ?? [] as $cl): ?>
                                <option value="<?= esc($cl) ?>" <?= ($filtreClasse ?? '') === $cl ? 'selected' : '' ?>>
                                    <?= esc($cl) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Section</label>
                        <select id="sectionFilter" class="w-full h-9 px-3 rounded-xl border border-gray-200 text-xs font-semibold text-gray-800 bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                            <option value="">Toutes les sections</option>
                            <?php foreach ($sections ?? [] as $sec): ?>
                                <option value="<?= esc($sec) ?>" <?= ($filtreSection ?? '') === $sec ? 'selected' : '' ?>>
                                    <?= esc($sec) ?>
                                </option>
                            <?php endforeach; ?>
                        </select>
                    </div>

                    <div class="md:col-span-3">
                        <label class="block text-[10px] font-bold text-gray-400 uppercase tracking-wider mb-1">Recherche rapide</label>
                        <div class="relative">
                            <i class="fa-solid fa-magnifying-glass absolute left-3 top-2.5 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" id="searchCertInput" value="<?= esc($search ?? '') ?>" placeholder="Matricule, nom ou prénom..." class="w-full h-9 pl-8 pr-3 rounded-xl border border-gray-200 text-xs bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 font-medium text-gray-700">
                        </div>
                    </div>
                </div>

                <!-- Formulaire de délivrance groupée -->
                <form id="bulkCertForm" action="<?= site_url('responsable/certificats/delivrer-lot') ?>" method="POST" class="bg-emerald-50/60 border border-emerald-200 rounded-2xl p-4 flex flex-wrap items-center justify-between gap-4">
                    <?= csrf_field() ?>
                    <input type="hidden" name="filtre_promotion" id="bulkPromotionHidden" value="<?= esc($filtrePromotion ?? '') ?>">

                    <div class="flex items-center gap-3 flex-wrap">
                        <label class="inline-flex items-center gap-2 cursor-pointer select-none bg-white px-3 py-2 rounded-xl border border-emerald-200 text-xs font-bold text-gray-800">
                            <input type="checkbox" id="selectAllFilteredCheckbox" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                            <span id="selectAllFilteredLabel">Tout sélectionner (filtre actif)</span>
                        </label>
                        <button type="button" id="resetFiltersBtn" class="px-3 py-2 rounded-xl bg-white hover:bg-gray-100 border border-gray-200 text-xs font-semibold text-gray-600 transition">
                            Réinitialiser filtres
                        </button>
                        <span id="selectedCountBadge" class="text-xs font-semibold text-emerald-800 bg-white px-3 py-1.5 rounded-full border border-emerald-200">
                            0 élève(s) sélectionné(s)
                        </span>
                    </div>

                    <div class="flex items-center gap-2.5 flex-wrap">
                        <label class="text-xs font-semibold text-gray-700">Date groupée :</label>
                        <input type="date" name="datedelivrance_lot" value="<?= date('Y-m-d') ?>" required class="px-2.5 py-1.5 rounded-xl border border-gray-300 text-xs bg-white">
                        <button type="submit" id="bulkSubmitBtn" disabled class="px-4 py-2 rounded-xl bg-emerald-600 hover:bg-emerald-700 disabled:bg-gray-300 disabled:cursor-not-allowed text-white font-semibold text-xs transition inline-flex items-center gap-2">
                            <i class="fa-solid fa-certificate"></i>
                            <span>Délivrer la sélection</span>
                        </button>
                    </div>
                </form>

                <!-- Tableau des élèves -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Élèves-maîtres du centre</h3>
                        <span id="visibleCountBadge" class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total: <?= count($eleves ?? []) ?> élève(s)
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse table-auto">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4 w-10 text-center">
                                        <!-- <input type="checkbox" id="tableSelectAllCheckbox" title="Tout sélectionner (éligibles visibles)" class="rounded border-gray-300 text-emerald-600 focus:ring-emerald-500"> -->
                                    </th>
                                    <th class="py-3.5 px-4">Matricule</th>
                                    <th class="py-3.5 px-4">Élève-Maître</th>
                                    <th class="py-3.5 px-4">Promotion / Classe / Section</th>
                                    <th class="py-3.5 px-4 text-center">Moyenne / 20</th>
                                    <th class="py-3.5 px-4">Admission</th>
                                    <th class="py-3.5 px-4">Certificat</th>
                                    <th class="py-3.5 px-4 text-right">Action individuelle</th>
                                </tr>
                            </thead>
                            <tbody id="certificatsTableBody" class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($eleves)): ?>
                                    <?php foreach ($eleves as $el): ?>
                                        <?php
                                        $mat          = (string) ($el['MATRICULEELEVE'] ?? '');
                                        $nomEleve     = trim((string) (($el['NOMELEVE'] ?? $el['NOM'] ?? '') . ' ' . ($el['PRENOMELEVE'] ?? $el['PRENOMS'] ?? '')));
                                        $promoLabel   = (string) ($el['promotion_label'] ?? '');
                                        $classeLabel  = (string) ($el['classe_label'] ?? $el['NOMCLASSE'] ?? $el['CODECLASSE'] ?? '—');
                                        $sectionLabel = (string) ($el['section_label'] ?? $el['NOMSECTION'] ?? $el['CODESECTION'] ?? '—');
                                        $moyenneGen   = $el['moyenne_generale'] ?? null;
                                        $mentionAuto  = (string) ($el['mention_auto'] ?? 'Passable');
                                        $estAdmis     = ! empty($el['est_admis']);
                                        $estDelivre   = ! empty($el['est_delivre']);
                                        $peutDelivrer = $estAdmis && ! $estDelivre;
                                        ?>
                                        <tr class="cert-row hover:bg-gray-50/50"
                                            data-promotion="<?= esc($promoLabel) ?>"
                                            data-classe="<?= esc($classeLabel) ?>"
                                            data-section="<?= esc($sectionLabel) ?>"
                                            data-search="<?= esc(mb_strtolower($mat . ' ' . $nomEleve . ' ' . $promoLabel . ' ' . $classeLabel . ' ' . $sectionLabel)) ?>">
                                            <td class="py-4 px-4 text-center">
                                                <?php if ($peutDelivrer): ?>
                                                    <input type="checkbox"
                                                           name="matricules[]"
                                                           value="<?= esc($mat) ?>"
                                                           form="bulkCertForm"
                                                           class="eleve-cert-checkbox rounded border-gray-300 text-emerald-600 focus:ring-emerald-500">
                                                <?php else: ?>
                                                    <input type="checkbox" disabled class="rounded border-gray-200 bg-gray-100 cursor-not-allowed">
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-4 font-mono font-semibold text-gray-800"><?= esc($mat) ?></td>
                                            <td class="py-4 px-4 font-bold text-gray-900"><?= esc($nomEleve !== '' ? $nomEleve : $mat) ?></td>
                                            <td class="py-4 px-4 text-gray-700">
                                                <div class="font-semibold text-gray-900"><?= esc($classeLabel) ?></div>
                                                <div class="text-[11px] text-gray-500">
                                                    Section : <?= esc($sectionLabel) ?>
                                                    <?php if ($promoLabel !== '' && $promoLabel !== $classeLabel): ?>
                                                        — Promo : <?= esc($promoLabel) ?>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-center font-mono font-bold">
                                                <?php if ($moyenneGen !== null): ?>
                                                    <span class="px-2.5 py-1 rounded-full <?= $moyenneGen >= 10 ? 'bg-emerald-50 text-emerald-700' : 'bg-rose-50 text-rose-700' ?>">
                                                        <?= number_format((float) $moyenneGen, 2) ?>
                                                    </span>
                                                <?php else: ?>
                                                    <span class="text-gray-400">—</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-4">
                                                <?php if ($estAdmis): ?>
                                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-emerald-50 text-emerald-700">Admis</span>
                                                <?php else: ?>
                                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-amber-50 text-amber-700">Non admis</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-4">
                                                <?php if ($estDelivre): ?>
                                                    <div class="text-emerald-700 font-semibold">
                                                        Délivré (N° <?= esc($el['NUMCERTIFICAT']) ?>)
                                                    </div>
                                                    <div class="text-[11px] text-gray-500">
                                                        Date : <?= esc($el['DATEDELIVRANCE'] ?? '—') ?>
                                                        <?php if (! empty($el['MENTION'])): ?>
                                                            — Mention : <strong><?= esc($el['MENTION']) ?></strong>
                                                        <?php endif; ?>
                                                    </div>
                                                <?php else: ?>
                                                    <span class="px-2.5 py-1 rounded-full text-[11px] font-semibold bg-gray-100 text-gray-600">Non délivré</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-4 text-right">
                                                <?php if ($estDelivre): ?>
                                                    <span class="text-[11px] text-emerald-700 font-semibold"><i class="fa-solid fa-check mr-1"></i> Validé</span>
                                                <?php elseif (! $estAdmis): ?>
                                                    <span class="text-[11px] text-gray-400 italic">Admission requise</span>
                                                <?php else: ?>
                                                    <form action="<?= site_url('responsable/certificats/delivrer') ?>" method="POST" class="inline-flex items-center gap-2 justify-end flex-wrap">
                                                        <?= csrf_field() ?>
                                                        <input type="hidden" name="matriculeeleve" value="<?= esc($mat) ?>">
                                                        <input type="date" name="datedelivrance" value="<?= date('Y-m-d') ?>" required class="px-2 py-1.5 rounded-lg border border-gray-300 text-xs bg-white">
                                                        <select name="mention"
                                                                data-student-mention="<?= esc($mat) ?>"
                                                                required
                                                                class="mention-select px-2.5 py-1.5 rounded-lg border border-gray-300 text-xs font-medium text-gray-800 bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500">
                                                            <?php foreach ($mentionsOptions as $optMention): ?>
                                                                <option value="<?= esc($optMention) ?>" <?= $optMention === $mentionAuto ? 'selected' : '' ?>>
                                                                    <?= esc($optMention) ?>
                                                                </option>
                                                            <?php endforeach; ?>
                                                        </select>
                                                        <input type="hidden" name="mentions[<?= esc($mat) ?>]" value="<?= esc($mentionAuto) ?>" form="bulkCertForm" class="bulk-mention-hidden" data-bulk-mention-for="<?= esc($mat) ?>">
                                                        <button type="submit" class="px-3 py-1.5 rounded-lg bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs transition">
                                                            Délivrer
                                                        </button>
                                                    </form>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun élève-maître trouvé pour ce centre.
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
        const promotionFilter = document.getElementById('promotionFilter');
        const classeFilter = document.getElementById('classeFilter');
        const sectionFilter = document.getElementById('sectionFilter');
        const searchCertInput = document.getElementById('searchCertInput');
        const resetFiltersBtn = document.getElementById('resetFiltersBtn');
        const certRows = Array.from(document.querySelectorAll('.cert-row'));
        const selectAllFilteredCheckbox = document.getElementById('selectAllFilteredCheckbox');
        const selectAllFilteredLabel = document.getElementById('selectAllFilteredLabel');
        const tableSelectAllCheckbox = document.getElementById('tableSelectAllCheckbox');
        const selectedCountBadge = document.getElementById('selectedCountBadge');
        const visibleCountBadge = document.getElementById('visibleCountBadge');
        const bulkSubmitBtn = document.getElementById('bulkSubmitBtn');
        const bulkPromotionHidden = document.getElementById('bulkPromotionHidden');

        function getVisibleEligibleCheckboxes() {
            return certRows
                .filter(row => !row.classList.contains('hidden'))
                .map(row => row.querySelector('.eleve-cert-checkbox'))
                .filter(cb => cb !== null);
        }

        function updateSelectionState() {
            const allChecked = Array.from(document.querySelectorAll('.eleve-cert-checkbox:checked'));
            const visibleCheckboxes = getVisibleEligibleCheckboxes();
            const visibleChecked = visibleCheckboxes.filter(cb => cb.checked);

            if (selectedCountBadge) {
                selectedCountBadge.textContent = `${allChecked.length} élève(s) sélectionné(s)`;
            }
            if (bulkSubmitBtn) {
                bulkSubmitBtn.disabled = allChecked.length === 0;
            }

            const allVisibleSelected = visibleCheckboxes.length > 0 && visibleChecked.length === visibleCheckboxes.length;
            if (selectAllFilteredCheckbox) {
                selectAllFilteredCheckbox.checked = allVisibleSelected;
                selectAllFilteredCheckbox.indeterminate = visibleChecked.length > 0 && !allVisibleSelected;
            }
            if (tableSelectAllCheckbox) {
                tableSelectAllCheckbox.checked = allVisibleSelected;
                tableSelectAllCheckbox.indeterminate = visibleChecked.length > 0 && !allVisibleSelected;
            }
        }

        function applyFilters() {
            const promoVal = (promotionFilter ? promotionFilter.value : '').trim();
            const classeVal = (classeFilter ? classeFilter.value : '').trim();
            const sectionVal = (sectionFilter ? sectionFilter.value : '').trim();
            const q = (searchCertInput ? searchCertInput.value : '').trim().toLowerCase();
            let visibleRows = 0;

            if (bulkPromotionHidden) {
                bulkPromotionHidden.value = promoVal || classeVal || sectionVal;
            }

            if (selectAllFilteredLabel) {
                if (classeVal) {
                    selectAllFilteredLabel.textContent = `Tout sélectionner (Classe : ${classeVal})`;
                } else if (sectionVal) {
                    selectAllFilteredLabel.textContent = `Tout sélectionner (Section : ${sectionVal})`;
                } else if (promoVal) {
                    selectAllFilteredLabel.textContent = `Tout sélectionner (Promo : ${promoVal})`;
                } else {
                    selectAllFilteredLabel.textContent = 'Tout sélectionner (filtre actif)';
                }
            }

            certRows.forEach(row => {
                const rowPromo = (row.getAttribute('data-promotion') || '').trim();
                const rowClasse = (row.getAttribute('data-classe') || '').trim();
                const rowSection = (row.getAttribute('data-section') || '').trim();
                const hay = row.getAttribute('data-search') || '';

                const matchPromo = promoVal === '' || rowPromo === promoVal;
                const matchClasse = classeVal === '' || rowClasse === classeVal;
                const matchSection = sectionVal === '' || rowSection === sectionVal;
                const matchQuery = q === '' || hay.includes(q);
                const show = matchPromo && matchClasse && matchSection && matchQuery;

                row.classList.toggle('hidden', !show);
                if (!show) {
                    const cb = row.querySelector('.eleve-cert-checkbox');
                    if (cb) cb.checked = false;
                } else {
                    visibleRows++;
                }
            });

            if (visibleCountBadge) {
                visibleCountBadge.textContent = `Total: ${visibleRows} élève(s)`;
            }

            updateSelectionState();
        }

        function toggleAllVisible(checked) {
            getVisibleEligibleCheckboxes().forEach(cb => {
                cb.checked = checked;
            });
            updateSelectionState();
        }

        if (promotionFilter) promotionFilter.addEventListener('change', applyFilters);
        if (classeFilter) classeFilter.addEventListener('change', applyFilters);
        if (sectionFilter) sectionFilter.addEventListener('change', applyFilters);
        if (searchCertInput) searchCertInput.addEventListener('input', applyFilters);

        if (resetFiltersBtn) {
            resetFiltersBtn.addEventListener('click', () => {
                if (promotionFilter) promotionFilter.value = '';
                if (classeFilter) classeFilter.value = '';
                if (sectionFilter) sectionFilter.value = '';
                if (searchCertInput) searchCertInput.value = '';
                applyFilters();
            });
        }

        if (selectAllFilteredCheckbox) {
            selectAllFilteredCheckbox.addEventListener('change', function () {
                toggleAllVisible(this.checked);
            });
        }
        if (tableSelectAllCheckbox) {
            tableSelectAllCheckbox.addEventListener('change', function () {
                toggleAllVisible(this.checked);
            });
        }

        document.querySelectorAll('.eleve-cert-checkbox').forEach(cb => {
            cb.addEventListener('change', updateSelectionState);
        });

        document.querySelectorAll('.mention-select').forEach(sel => {
            sel.addEventListener('change', function () {
                const mat = this.getAttribute('data-student-mention');
                const hidden = document.querySelector(`.bulk-mention-hidden[data-bulk-mention-for="${CSS.escape(mat)}"]`);
                if (hidden) {
                    hidden.value = this.value;
                }
            });
        });

        applyFilters();
    </script>
</body>
</html>