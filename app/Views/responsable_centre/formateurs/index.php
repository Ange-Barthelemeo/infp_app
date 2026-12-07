<?php
$currentUri = $currentUri ?? preg_replace('#^index\.php/#', '', uri_string());
$respImBrut = preg_replace('/\D/', '', (string) ($immutilisateur ?? ''));
$respImFmt  = strlen($respImBrut) === 6
    ? substr($respImBrut, 0, 3) . ' ' . substr($respImBrut, 3, 3)
    : (string) ($immutilisateur ?? '');
?>
<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Liste des Formateurs - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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
        <!-- SIDEBAR RESPONSABLE DE CENTRE -->
        <aside class="w-64 bg-white border-r border-gray-200 flex flex-col justify-between shrink-0">
            <div>
                <!-- En-tête / Logo -->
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

                <!-- Profil Responsable -->
                <div class="p-4 m-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow-sm shrink-0">
                        <?= strtoupper(substr($prenoms ?? 'R', 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-gray-900 truncate"><?= esc(($prenoms ?? '') . ' ' . ($nom ?? 'Responsable')) ?></p>
                        <p class="text-[10px] font-mono text-gray-500 truncate"><?= esc($respImFmt) ?></p>
                    </div>
                </div>

                <!-- Navigation Responsable de Centre -->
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

            <!-- Déconnexion -->
            <div class="p-4 border-t border-gray-100 shrink-0">
                <a href="<?= site_url('logout') ?>" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm font-medium transition">
                    <i class="fa-solid fa-right-from-bracket w-5"></i>
                    <span>Déconnexion</span>
                </a>
            </div>
        </aside>

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">
            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE RESPONSABLE DE CENTRE - CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <!-- Contenu de la page -->
            <div class="p-8 max-w-7xl mx-auto w-full space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Liste des formateurs du centre</h2>
                        <p class="text-sm text-gray-500 mt-1">Consultation des formateurs affectés à votre centre (mode lecture seule).</p>
                    </div>
                </div>

                <!-- Messages Flash Unifiés -->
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

                <!-- BARRE DE RECHERCHE -->
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200/80 shadow-sm">
                    <form id="filterForm" onsubmit="return false;" class="flex gap-3 items-center">
                        <div class="relative flex-1">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" id="searchInput" name="search" value="<?= esc($search ?? '') ?>" placeholder="Rechercher par N° CIN, matricule/code, nom, prénom, contact ou centre..." autocomplete="off" class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 text-xs bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 font-medium text-gray-700 placeholder-gray-400 transition">
                        </div>
                        <button type="button" id="resetSearchBtn" class="p-2 h-9 w-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center shrink-0" title="Réinitialiser">
                            <i class="fa-solid fa-rotate-right text-xs"></i>
                        </button>
                    </form>
                </div>

                <!-- Tableau des formateurs -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Formateurs affectés</h3>
                        <span id="formateurCountBadge" class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total: <?= count($formateurs ?? []) ?> formateur(s)
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse table-auto">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4 whitespace-nowrap">N° CIN Formateur</th>
                                    <th class="py-3.5 px-4">Matricule/Code Vacataire</th>
                                    <th class="py-3.5 px-4">Formateur</th>
                                    <th class="py-3.5 px-4">Contact</th>
                                    <th class="py-3.5 px-4">Centre</th>
                                    <th class="py-3.5 px-4">Statut</th>
                                </tr>
                            </thead>
                            <tbody id="formateursTableBody" class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($formateurs)): ?>
                                    <?php foreach ($formateurs as $u): ?>
                                        <?php
                                            $cinBrut = preg_replace('/\D/', '', (string) ($u['NUMCINFORM'] ?? ''));
                                            if (strlen($cinBrut) === 12) {
                                                $cinFmt = trim(chunk_split($cinBrut, 3, ' '));
                                            } else {
                                                $cinFmt = (string) ($u['NUMCINFORM'] ?? '');
                                            }
                                            $nomComplet = trim((string) (($u['NOMFORMATEUR'] ?? '') . ' ' . ($u['PRENOMFORMATEUR'] ?? '')));
                                            $codeOrIm = !empty($u['IMMFORMATEUR']) ? $u['IMMFORMATEUR'] : (!empty($u['CODEVAC']) ? $u['CODEVAC'] : '');
                                            $contactText = (string) ($u['CONTACTFORMATEUR'] ?? '');
                                            $centreText = (string) ($u['NOMCENTRE'] ?? ($centre['NOMCENTRE'] ?? 'Mon Centre'));
                                        ?>
                                        <tr class="formateur-row hover:bg-gray-50/50 transition"
                                            data-search="<?= esc(mb_strtolower($cinFmt . ' ' . $cinBrut . ' ' . $codeOrIm . ' ' . $nomComplet . ' ' . $contactText . ' ' . $centreText)) ?>"
                                            data-digits="<?= esc(preg_replace('/\D/', '', $cinBrut . ' ' . $contactText)) ?>">
                                            <td class="py-4 px-4 font-mono font-semibold text-emerald-700 whitespace-nowrap"><?= esc($cinFmt) ?></td>
                                            <td class="py-4 px-4 font-mono font-semibold text-emerald-700 whitespace-nowrap">
                                                <?php if (!empty($u['IMMFORMATEUR'])): ?>
                                                    <span class="text-emerald-700" title="Permanent"><?= esc($u['IMMFORMATEUR']) ?></span>
                                                <?php elseif (!empty($u['CODEVAC'])): ?>
                                                    <span class="text-blue-700" title="Vacataire"><?= esc($u['CODEVAC']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-gray-400 italic">N/A</span>
                                                <?php endif; ?>
                                            </td>
                                            <td class="py-4 px-4 font-bold text-gray-900">
                                                <?= esc($nomComplet) ?>
                                            </td>
                                            <td class="py-4 px-4 text-gray-600 truncate max-w-[180px]" title="<?= esc($contactText) ?>">
                                                <?= esc($contactText) ?>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700 font-medium">
                                                <?= esc($centreText) ?>
                                            </td>
                                            <td class="py-4 px-4">
                                                <?php if (!isset($u['EST_ACTIF']) || (int) $u['EST_ACTIF'] === 1): ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Actif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 text-[11px] font-medium bg-rose-50 text-rose-700 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Inactif
                                                    </span>
                                                <?php endif; ?>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                    <tr id="noMatchRow" class="hidden">
                                        <td colspan="6" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun formateur trouvé pour ce centre avec ces critères.
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun formateur trouvé pour ce centre avec ces critères.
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
        const searchInput = document.getElementById('searchInput');
        const resetSearchBtn = document.getElementById('resetSearchBtn');
        const rows = Array.from(document.querySelectorAll('.formateur-row'));
        const noMatchRow = document.getElementById('noMatchRow');
        const countBadge = document.getElementById('formateurCountBadge');

        function filtrerFormateurs() {
            const rawQuery = (searchInput ? searchInput.value : '').trim().toLowerCase();
            const queryDigits = rawQuery.replace(/\D/g, '');
            let visibleCount = 0;

            rows.forEach(row => {
                const haystack = row.getAttribute('data-search') || '';
                const digitsHaystack = row.getAttribute('data-digits') || '';

                const matchText = rawQuery === '' || haystack.includes(rawQuery);
                const matchDigits = queryDigits.length > 0 && digitsHaystack.includes(queryDigits);

                const isVisible = matchText || matchDigits;
                row.classList.toggle('hidden', !isVisible);
                if (isVisible) {
                    visibleCount++;
                }
            });

            if (countBadge) {
                countBadge.textContent = `Total: ${visibleCount} formateur(s)`;
            }

            if (noMatchRow && rows.length > 0) {
                noMatchRow.classList.toggle('hidden', visibleCount > 0);
            }
        }

        if (searchInput) {
            searchInput.addEventListener('input', filtrerFormateurs);
            if (searchInput.value.trim() !== '') {
                filtrerFormateurs();
            }
        }

        if (resetSearchBtn && searchInput) {
            resetSearchBtn.addEventListener('click', () => {
                searchInput.value = '';
                filtrerFormateurs();
                searchInput.focus();
            });
        }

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