<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des Élèves - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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

        <!-- MAIN CONTENT -->
        <main class="flex-1 flex flex-col h-full overflow-y-auto bg-gray-50/50">

            <!-- Topbar -->
            <header class="h-16 bg-white border-b border-gray-200 flex items-center justify-between px-8 shrink-0">
                <div class="flex items-center space-x-2">
                    <span class="inline-block w-2 h-2 rounded-full bg-emerald-500 animate-pulse"></span>
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE RESPONSABLE — CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <!-- Contenu de la page -->
            <div class="p-6 lg:p-8 max-w-[1600px] mx-auto w-full space-y-6">

                <div class="flex items-center justify-between gap-4">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Gestion des élèves</h2>
                        <p class="text-sm text-gray-500 mt-1">Gérez les dossiers et inscriptions des élèves rattachés à votre centre.</p>
                    </div>
                    <a href="<?= site_url('responsable/eleves/create') ?>" class="px-5 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition inline-flex items-center gap-2 shrink-0">
                        <i class="fa-solid fa-user-plus"></i> Nouvel élève
                    </a>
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
                    <div class="flash-message p-3.5 bg-rose-50 border border-rose-200 text-rose-700 text-sm rounded-xl flex items-center justify-between shadow-sm transition-opacity duration-500">
                        <div class="flex items-center gap-2">
                            <i class="fa-solid fa-circle-exclamation text-rose-600 text-base"></i>
                            <span><?= esc(session()->getFlashdata('error')) ?></span>
                        </div>
                        <button type="button" onclick="dismissFlash(this)" class="text-rose-500 hover:text-rose-700"><i class="fa-solid fa-xmark"></i></button>
                    </div>
                <?php endif; ?>

                <!-- BARRE DE RECHERCHE & FILTRE PAR SECTION -->
                <div class="bg-white p-3.5 rounded-2xl border border-gray-200/80 shadow-sm">
                    <form id="filterForm" action="<?= site_url('responsable/eleves') ?>" method="GET" class="flex flex-col md:flex-row gap-3 items-stretch md:items-center">
                        <div class="relative flex-1">
                            <i class="fa-solid fa-magnifying-glass absolute left-3.5 top-3 text-gray-400 text-xs pointer-events-none"></i>
                            <input type="text" id="searchInput" name="search" value="<?= esc($search ?? '') ?>" placeholder="Rechercher par matricule, nom, prénom, CIN, téléphone, classe ou section..." autocomplete="off" class="w-full pl-9 pr-3 py-2 rounded-xl border border-gray-200 text-xs bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 font-medium text-gray-700 placeholder-gray-400 transition">
                        </div>
                        <div class="w-full md:w-64 shrink-0">
                            <select id="sectionFilter" name="section" class="w-full h-9 px-3 rounded-xl border border-gray-200 text-xs bg-gray-50/50 focus:bg-white focus:outline-none focus:ring-2 focus:ring-emerald-500/30 focus:border-emerald-500 font-medium text-gray-700 transition">
                                <option value="">Toutes les sections</option>
                                <?php foreach (($sections ?? []) as $sec): ?>
                                    <option value="<?= esc($sec['CODESECTION']) ?>" <?= (($sectionFilter ?? '') === (string) $sec['CODESECTION']) ? 'selected' : '' ?>>
                                        <?= esc($sec['NOMSECTION'] ?? $sec['CODESECTION']) ?>
                                    </option>
                                <?php endforeach; ?>
                            </select>
                        </div>
                        <a href="<?= site_url('responsable/eleves') ?>" class="p-2 h-9 w-9 bg-gray-100 hover:bg-gray-200 text-gray-600 rounded-xl transition flex items-center justify-center shrink-0" title="Réinitialiser">
                            <i class="fa-solid fa-rotate-right text-xs"></i>
                        </a>
                    </form>
                </div>

                <!-- Tableau complet des élèves -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Liste complète des élèves inscrits</h3>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total : <?= count($eleves) ?> élève(s)
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full min-w-[1320px] text-left border-collapse">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-4 whitespace-nowrap">Matricule</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Élève &amp; CIN</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Naissance &amp; Sexe</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Nationalité &amp; Bac</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Contact &amp; Adresse</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Classe &amp; Section</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap">Statuts (Compte · Examen · Résultat)</th>
                                    <th class="py-3.5 px-4 whitespace-nowrap text-center">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($eleves)): ?>
                                    <?php foreach ($eleves as $u): ?>
                                        <?php
                                        $cinDigits    = preg_replace('/\D+/', '', (string) ($u['NUMCINELEVE'] ?? ''));
                                        $cinFormatte  = trim(chunk_split($cinDigits, 3, ' '));
                                        $dateNaisFmt  = !empty($u['DATENAISSANCE'])
                                            ? date('d/m/Y', strtotime((string) $u['DATENAISSANCE']))
                                            : 'Non renseignée';

                                        $rawActif = $u['ACTIF'] ?? null;
                                        if ($rawActif !== null && $rawActif !== '') {
                                            $estActif = ((int) $rawActif) === 1;
                                        } else {
                                            $estActif = (($u['STATUTEXAMEN'] ?? 'Autorisé') !== 'Disqualifié');
                                        }

                                        $statutExamenRaw = trim((string) ($u['STATUTEXAMEN'] ?? 'Autorisé'));
                                        if ($statutExamenRaw === '1' || strcasecmp($statutExamenRaw, 'Autorisé') === 0) {
                                            $libelleExamen    = 'Autorisé';
                                            $estExamenAutorise = true;
                                        } elseif ($statutExamenRaw === '0' || strcasecmp($statutExamenRaw, 'Disqualifié') === 0) {
                                            $libelleExamen    = 'Disqualifié';
                                            $estExamenAutorise = false;
                                        } else {
                                            $libelleExamen    = $statutExamenRaw !== '' ? $statutExamenRaw : 'Non défini';
                                            $estExamenAutorise = false;
                                        }

                                        $statutFinalRaw = trim((string) ($u['STATUTFINAL'] ?? 'En cours'));
                                        $mapFinal = [
                                            '0'         => 'En cours',
                                            '1'         => 'Admis',
                                            '2'         => 'Non Admis',
                                            'En cours'  => 'En cours',
                                            'Admis'     => 'Admis',
                                            'Non Admis' => 'Non Admis',
                                        ];
                                        $libelleFinal = $mapFinal[$statutFinalRaw] ?? ($statutFinalRaw !== '' ? $statutFinalRaw : 'En cours');
                                        ?>
                                        <tr class="hover:bg-gray-50/50 transition <?= !$estActif ? 'bg-gray-50/70 opacity-75' : '' ?>">
                                            <td class="py-4 px-4 font-mono font-semibold text-emerald-700 whitespace-nowrap">
                                                <?= esc($u['MATRICULEELEVE']) ?>
                                            </td>
                                            <td class="py-4 px-4 whitespace-nowrap">
                                                <div class="font-bold text-gray-900">
                                                    <?= esc(trim(($u['NOMELEVE'] ?? '') . ' ' . ($u['PRENOMELEVE'] ?? ''))) ?>
                                                </div>
                                                <div class="text-[11px] font-mono text-gray-500 mt-0.5">
                                                    CIN : <?= esc($cinFormatte !== '' ? $cinFormatte : 'Non renseigné') ?>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700 whitespace-nowrap">
                                                <div><?= esc($dateNaisFmt) ?></div>
                                                <div class="text-[11px] text-gray-500 mt-0.5">
                                                    <?= esc(!empty($u['LIEUNAISSANCE']) ? $u['LIEUNAISSANCE'] : 'Lieu N/A') ?>
                                                    <?php if (!empty($u['SEXE'])): ?>
                                                        · <span class="font-semibold"><?= esc($u['SEXE'] === 'M' ? 'Masculin' : ($u['SEXE'] === 'F' ? 'Féminin' : $u['SEXE'])) ?></span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700 whitespace-nowrap">
                                                <div><?= esc($u['NATIONALITE'] ?? 'Malagasy') ?></div>
                                                <div class="mt-0.5">
                                                    <?php if (!empty($u['EST_BACHELIER'])): ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 rounded-full">Bachelier : Oui</span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium bg-gray-100 text-gray-600 rounded-full">Bachelier : Non</span>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700 whitespace-nowrap">
                                                <div class="font-medium"><?= esc($u['TELEPHONEELEVE'] ?: 'Non renseigné') ?></div>
                                                <div class="text-[11px] text-gray-500 mt-0.5"><?= esc($u['ADRESSEELEVE'] ?: 'Adresse N/A') ?></div>
                                            </td>
                                            <td class="py-4 px-4 text-gray-700 whitespace-nowrap">
                                                <div class="font-bold text-gray-900"><?= esc($u['NOMCLASSE'] ?? $u['CODECLASSE'] ?? 'N/A') ?></div>
                                                <div class="text-[11px] font-semibold text-emerald-700 mt-0.5">
                                                    Section : <?= esc($u['NOMSECTION'] ?? 'Non définie') ?>
                                                </div>
                                            </td>
                                            <td class="py-4 px-4 whitespace-nowrap">
                                                <div class="flex items-center gap-1.5">
                                                    <?php if ($estActif): ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold bg-emerald-50 text-emerald-700 rounded-full" title="Statut du dossier élève">Compte : Actif</span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-semibold bg-rose-50 text-rose-700 rounded-full" title="Statut du dossier élève">Compte : Désactivé</span>
                                                    <?php endif; ?>

                                                    <?php if ($estExamenAutorise): ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium bg-blue-50 text-blue-700 rounded-full" title="Accès aux épreuves d'examen">Examen : <?= esc($libelleExamen) ?></span>
                                                    <?php else: ?>
                                                        <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium bg-amber-50 text-amber-700 rounded-full" title="Accès aux épreuves d'examen">Examen : <?= esc($libelleExamen) ?></span>
                                                    <?php endif; ?>

                                                    <span class="inline-flex items-center px-2 py-0.5 text-[10px] font-medium bg-gray-100 text-gray-700 rounded-full" title="Résultat final de formation">Résultat : <?= esc($libelleFinal) ?></span>
                                                </div>
                                            </td>
                                            <td class="py-3 px-4 text-center align-middle whitespace-nowrap">
                                                <div class="inline-flex items-center justify-center gap-2">
                                                    <a href="<?= site_url('responsable/eleves/edit/' . urlencode($u['MATRICULEELEVE'])) ?>" class="h-7 px-3 text-[11px] font-semibold rounded-lg border border-gray-200 bg-white hover:bg-gray-50 text-gray-700 transition inline-flex items-center justify-center gap-1" title="Modifier l'élève-maître">
                                                        <i class="fa-solid fa-pen-to-square text-[10px]"></i>
                                                        <span>Modifier</span>
                                                    </a>

                                                    <?php if ($estActif): ?>
                                                        <a href="<?= site_url('responsable/eleves/toggle/' . urlencode($u['MATRICULEELEVE'])) ?>" onclick="return confirm('Voulez-vous vraiment désactiver cet élève-maître ?');" class="w-24 h-7 text-[11px] font-semibold rounded-lg border border-rose-200 bg-rose-50/50 hover:bg-rose-100 text-rose-700 transition inline-flex items-center justify-center shadow-2xs" title="Désactiver l'élève-maître">
                                                            Désactiver
                                                        </a>
                                                    <?php else: ?>
                                                        <a href="<?= site_url('responsable/eleves/toggle/' . urlencode($u['MATRICULEELEVE'])) ?>" onclick="return confirm('Voulez-vous activer cet élève-maître ?');" class="w-24 h-7 text-[11px] font-semibold rounded-lg border border-emerald-200 bg-emerald-50/50 hover:bg-emerald-100 text-emerald-700 transition inline-flex items-center justify-center shadow-2xs" title="Activer l'élève-maître">
                                                            Activer
                                                        </a>
                                                    <?php endif; ?>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="8" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun élève trouvé avec ces critères.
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
        let debounceTimer;
        const filterForm    = document.getElementById('filterForm');
        const searchInput   = document.getElementById('searchInput');
        const sectionFilter = document.getElementById('sectionFilter');

        if (searchInput && filterForm) {
            searchInput.addEventListener('input', function() {
                clearTimeout(debounceTimer);
                debounceTimer = setTimeout(() => {
                    filterForm.submit();
                }, 350);
            });
            const val = searchInput.value;
            searchInput.value = '';
            searchInput.value = val;
            if (val.length > 0) searchInput.focus();
        }

        if (sectionFilter && filterForm) {
            sectionFilter.addEventListener('change', () => filterForm.submit());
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