<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Formateurs - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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

        <!-- SIDEBAR GESTIONNAIRE CENTRAL -->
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
                        <p class="text-[11px] text-gray-500">Gestion Centrale</p>
                    </div>
                </div>

                <!-- Profil Gestionnaire Convivial -->
                <div class="p-4 m-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow-sm shrink-0">
                        <?= strtoupper(substr($prenoms ?? 'G', 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-gray-900 truncate"><?= esc(($prenoms ?? '') . ' ' . ($nom ?? 'Gestionnaire')) ?></p>
                        <p class="text-[10px] font-mono text-gray-500">
                            <?php
                                $gesImBrut = preg_replace('/\D/', '', (string) ($immutilisateur ?? ''));
                                echo (strlen($gesImBrut) === 6)
                                    ? substr($gesImBrut, 0, 3) . ' ' . substr($gesImBrut, 3, 3)
                                    : esc($immutilisateur ?? '');
                            ?>
                        </p>
                    </div>
                </div>

                <!-- Navigation unifiée et synchronisée pour le Gestionnaire Central -->
                <nav class="px-4 space-y-1 overflow-y-auto max-h-[calc(100vh-280px)] pb-4">
                    <?php
                        $currentUri = uri_string();
                        $currentUri = preg_replace('#^index\.php/#', '', $currentUri);
                    ?>
                    <a href="<?= base_url('gestionnaire/dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= ($currentUri == 'gestionnaire/dashboard' || $currentUri == 'gestionnaire') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="<?= base_url('gestionnaire/centres') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/centres') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-building-columns w-5"></i>
                        <span>Centres régionaux</span>
                    </a>
                    <a href="<?= base_url('gestionnaire/formateurs') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/formateurs') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chalkboard-user w-5"></i>
                        <span>Formateurs</span>
                    </a>
                    <a href="<?= base_url('gestionnaire/utilisateurs') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/utilisateurs') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-users-gear w-5"></i>
                        <span>Comptes Centres</span>
                    </a>
                    <a href="<?= base_url('gestionnaire/profile') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/profile') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">SYSTÈME OPÉRATIONNEL — ESPACE GESTIONNAIRE CENTRAL</span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <!-- Contenu de la page -->
            <div class="p-8 max-w-7xl mx-auto w-full space-y-6">

                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Gestion des Formateurs</h2>
                        <p class="text-sm text-gray-500 mt-1">Supervision nationale des formateurs permanents et vacataires affectés aux centres actifs.</p>
                    </div>
                    <a href="<?= site_url('gestionnaire/formateurs/create') ?>" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center gap-2">
                        <i class="fa-solid fa-user-plus"></i> Nouveau formateur
                    </a>
                </div>

                <!-- Messages Flash -->
                <?php if (session()->getFlashdata('success')): ?>
                    <div id="flash-message" class="p-3.5 bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-check text-emerald-600 text-base"></i>
                            <span><?= esc(session()->getFlashdata('success')) ?></span>
                        </div>
                        <button type="button" onclick="dismissFlash()" class="text-emerald-500 hover:text-emerald-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div id="flash-error" class="p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                            <span><?= esc(session()->getFlashdata('error')) ?></span>
                        </div>
                        <button type="button" onclick="document.getElementById('flash-error').remove()" class="text-rose-500 hover:text-rose-700">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                <?php endif; ?>

                <!-- BARRE DE FILTRES -->
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200/80 shadow-sm">
                    <form id="filterForm" action="<?= site_url('gestionnaire/formateurs') ?>" method="GET" class="flex flex-wrap md:flex-nowrap gap-3 items-center">
                        <div class="relative flex-1 min-w-[220px]">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" id="searchInput" name="search" value="<?= esc($search ?? '') ?>" placeholder="Rechercher par IM, nom, prénom, CIN, téléphone..." autocomplete="off" class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 text-xs bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 font-medium text-gray-700 placeholder-gray-400 transition">
                        </div>

                        <div class="flex items-center gap-2 shrink-0">
                            <span class="px-3 py-2 bg-emerald-50 text-emerald-700 border border-emerald-200 text-xs font-bold rounded-xl">
                                <?= esc($totalPermanents ?? 0) ?> Permanent(s)
                            </span>
                            <span class="px-3 py-2 bg-amber-50 text-amber-700 border border-amber-200 text-xs font-bold rounded-xl">
                                <?= esc($totalVacataires ?? 0) ?> Vacataire(s)
                            </span>
                        </div>

                        <a href="<?= site_url('gestionnaire/formateurs') ?>" class="p-2 h-9 w-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center shrink-0" title="Réinitialiser la recherche">
                            <i class="fa-solid fa-rotate-right text-xs"></i>
                        </a>
                    </form>
                </div>

                <!-- Tableau complet des formateurs -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Liste globale du corps enseignant</h3>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total : <?= count($formateurs) ?> formateur(s)
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse table-auto">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4 whitespace-nowrap">IM / Identifiant</th>
                                    <th class="py-3.5 px-4">Nom et Prénoms</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">N° CIN</th>
                                    <th class="py-3.5 px-4">Centre de Rattachement</th>
                                    <th class="py-3.5 px-4">Contact & Adresse</th>
                                    <th class="py-3.5 px-4 text-center">Statut RH</th>
                                    <th class="py-3.5 px-4 text-center">État Accès</th>
                                    <th class="py-3.5 px-4 text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($formateurs)): ?>
                                    <?php foreach ($formateurs as $f): ?>
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <!-- IM / Code Vacataire -->
                                            <td class="py-4 px-4 font-mono font-semibold text-emerald-700 whitespace-nowrap align-middle">
                                                <?php if (!empty($f['IMMFORMATEUR'])): ?>
                                                    <?php
                                                        $imFormBrut = preg_replace('/\D/', '', (string) $f['IMMFORMATEUR']);
                                                        $imFormFmt = (strlen($imFormBrut) === 6)
                                                            ? substr($imFormBrut, 0, 3) . ' ' . substr($imFormBrut, 3, 3)
                                                            : esc($f['IMMFORMATEUR']);
                                                    ?>
                                                    <span title="Immatriculation unique (Permanent)">IM : <?= $imFormFmt ?></span>
                                                <?php elseif (!empty($f['CODEVAC'])): ?>
                                                    <span class="text-amber-600" title="Code Vacataire">Vac : <?= esc($f['CODEVAC']) ?></span>
                                                <?php else: ?>
                                                    <span class="text-gray-400">-</span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Nom et Prénoms -->
                                            <td class="py-4 px-4 font-bold text-gray-900 align-middle">
                                                <?= esc(trim(($f['NOMFORMATEUR'] ?? '') . ' ' . ($f['PRENOMFORMATEUR'] ?? ''))) ?>
                                            </td>

                                            <!-- CIN formaté XXX XXX XXX XXX -->
                                            <td class="py-4 px-4 font-mono text-gray-700 whitespace-nowrap align-middle">
                                                <?php
                                                    $cinBrut = preg_replace('/\D/', '', (string) ($f['NUMCINFORM'] ?? ''));
                                                    if (strlen($cinBrut) === 12) {
                                                        echo esc(implode(' ', str_split($cinBrut, 3)));
                                                    } else {
                                                        echo esc($f['NUMCINFORM'] ?? '');
                                                    }
                                                ?>
                                            </td>

                                            <!-- Centre -->
                                            <td class="py-4 px-4 font-semibold text-gray-800 align-middle">
                                                <div><?= esc($f['NOMCENTRE'] ?? '') ?></div>
                                                <?php if (!empty($f['LOCALISATION'])): ?>
                                                    <div class="text-[10px] font-normal text-gray-400"><?= esc($f['LOCALISATION']) ?></div>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Contact & Adresse -->
                                            <td class="py-4 px-4 text-gray-600 align-middle">
                                                <div class="font-mono text-gray-800 whitespace-nowrap">
                                                    <i class="fa-solid fa-phone mr-1 text-gray-400"></i>
                                                    <?= !empty($f['CONTACTFORMATEUR']) ? esc($f['CONTACTFORMATEUR']) : '<span class="italic text-gray-400">Non renseigné</span>' ?>
                                                </div>
                                                <div class="text-[11px] text-gray-500 mt-0.5">
                                                    <i class="fa-solid fa-location-dot mr-1 text-gray-400"></i>
                                                    <?= !empty($f['ADRESSEFORMATEUR']) ? esc($f['ADRESSEFORMATEUR']) : '<span class="italic text-gray-400">Adresse non renseignée</span>' ?>
                                                </div>
                                            </td>

                                            <!-- Statut RH -->
                                            <td class="py-4 px-4 text-center align-middle whitespace-nowrap">
                                                <?php if (!empty($f['IMMFORMATEUR'])): ?>
                                                    <span class="inline-block px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">
                                                        Permanent
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-block px-2.5 py-1 text-[11px] font-semibold bg-amber-50 text-amber-700 rounded-full border border-amber-200">
                                                        Vacataire
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- État Accès -->
                                            <td class="py-4 px-4 text-center align-middle whitespace-nowrap">
                                                <?php if (($f['EST_ACTIF'] ?? 1) == 1): ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 text-[11px] font-medium bg-emerald-50 text-emerald-700 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-emerald-500"></span> Actif
                                                    </span>
                                                <?php else: ?>
                                                    <span class="inline-flex items-center gap-1.5 px-2 py-0.5 text-[11px] font-medium bg-rose-50 text-rose-700 rounded-full">
                                                        <span class="w-1.5 h-1.5 rounded-full bg-rose-500"></span> Suspendu
                                                    </span>
                                                <?php endif; ?>
                                            </td>

                                            <!-- Actions -->
                                            <td class="py-3 px-4 text-center align-middle whitespace-nowrap">
                                                <div class="inline-flex items-center justify-center gap-2">
                                                    <a href="<?= site_url('gestionnaire/formateurs/edit/' . esc($f['NUMCINFORM'])) ?>" class="h-7 px-3 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 transition inline-flex items-center justify-center gap-1" title="Modifier le formateur">
                                                        <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                                        <span>Modifier</span>
                                                    </a>

                                                    <form action="<?= site_url('gestionnaire/formateurs/toggle/' . esc($f['NUMCINFORM'])) ?>" method="POST" class="inline">
                                                        <?= csrf_field() ?>
                                                        <?php if (($f['EST_ACTIF'] ?? 1) == 1): ?>
                                                            <button type="submit" onclick="return confirm('Voulez-vous vraiment désactiver ce formateur ?');" class="w-24 h-7 text-[11px] font-semibold rounded-lg border border-rose-200 bg-rose-50/50 hover:bg-rose-100 text-rose-700 transition inline-flex items-center justify-center shadow-2xs">
                                                                Désactiver
                                                            </button>
                                                        <?php else: ?>
                                                            <button type="submit" onclick="return confirm('Voulez-vous activer ce formateur ?');" class="w-24 h-7 text-[11px] font-semibold rounded-lg border border-emerald-200 bg-emerald-50/50 hover:bg-emerald-100 text-emerald-700 transition inline-flex items-center justify-center shadow-2xs">
                                                                Activer
                                                            </button>
                                                        <?php endif; ?>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun formateur enregistré dans les centres actifs pour le moment.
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

    <!-- Script de Recherche Dynamique (Debounce 350ms) -->
    <script>
        let debounceTimer;
        const searchInput = document.getElementById('searchInput');
        if (searchInput) {
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    document.getElementById('filterForm').submit();
                }, 350);
            });

            const val = searchInput.value;
            searchInput.value = '';
            searchInput.value = val;
            if (val.length > 0) {
                searchInput.focus();
            }
        }

        function dismissFlash() {
            const msg = document.getElementById('flash-message');
            if (msg) {
                msg.style.opacity = '0';
                setTimeout(() => msg.remove(), 500);
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const msg = document.getElementById('flash-message');
            if (msg) {
                setTimeout(() => dismissFlash(), 5000);
            }
        });
    </script>
</body>
</html>