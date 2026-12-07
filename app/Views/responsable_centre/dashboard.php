<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tableau de bord - Responsable de Centre - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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
                        <p class="text-[10px] font-mono text-gray-500"><?= esc($imFormate) ?></p>
                    </div>
                </div>

                <!-- Navigation restreinte aux droits du Responsable de Centre -->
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        <?= esc($centre['NOMCENTRE'] ?? 'CENTRE RÉGIONAL') ?> — ESPACE RESPONSABLE
                    </span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <!-- Contenu de la page -->
            <div class="p-8 max-w-7xl mx-auto w-full space-y-8">

                <!-- En-tête de bienvenue -->
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Tableau de bord — <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></h2>
                    <p class="text-sm text-gray-500 mt-1">Suivi pédagogique des élèves-maîtres, gestion des notes et délibérations des admis.</p>
                </div>

               <!-- BLOCS DE CHIFFRES CLÉS (KPIs) -->
                <div class="grid grid-cols-5 gap-4">

                    <!-- Total Élèves-Maîtres -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-indigo-50 text-indigo-600 flex items-center justify-center text-base font-bold shrink-0">
                            <i class="fa-solid fa-user-graduate"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider truncate" title="Élèves-Maîtres">Élèves-Maîtres</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-0.5"><?= $totalEleves ?? 0 ?></p>
                        </div>
                    </div>

                    <!-- Total Formateurs -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-teal-50 text-teal-600 flex items-center justify-center text-base font-bold shrink-0">
                            <i class="fa-solid fa-chalkboard-user"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider truncate" title="Formateurs">Formateurs</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-0.5"><?= $totalFormateurs ?? 0 ?></p>
                        </div>
                    </div>

                    <!-- Classes / Groupes -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-blue-50 text-blue-600 flex items-center justify-center text-base font-bold shrink-0">
                            <i class="fa-solid fa-chalkboard"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider truncate" title="Classes Actives">Classes Actives</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-0.5"><?= $totalClasses ?? 0 ?></p>
                        </div>
                    </div>

                    <!-- Élèves Admis -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-emerald-50 text-emerald-600 flex items-center justify-center text-base font-bold shrink-0">
                            <i class="fa-solid fa-award"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider truncate" title="Élèves Admis">Élèves Admis</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-0.5"><?= $totalAdmis ?? 0 ?></p>
                        </div>
                    </div>

                    <!-- En attente / Non admis -->
                    <div class="bg-white p-4 rounded-2xl border border-gray-200/80 shadow-sm flex items-center space-x-3 min-w-0">
                        <div class="w-10 h-10 rounded-xl bg-amber-50 text-amber-600 flex items-center justify-center text-base font-bold shrink-0">
                            <i class="fa-solid fa-hourglass-half"></i>
                        </div>
                        <div class="min-w-0">
                            <p class="text-[11px] font-bold text-gray-400 uppercase tracking-wider truncate" title="En cours / Non admis">En cours / Non admis</p>
                            <p class="text-xl font-extrabold text-gray-900 mt-0.5"><?= $totalNonAdmis ?? 0 ?></p>
                        </div>
                    </div>

                </div>

                <!-- SECTION SECONDAIRE : ACTIONS RAPIDES & RÉPARTITION PAR CLASSE -->
                <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">

                    <!-- Actions Rapides -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-200/80 shadow-sm space-y-4">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-bolt text-amber-500"></i> Actions rapides
                        </h3>
                        <div class="space-y-2">
                            <a href="<?= base_url('responsable/eleves') ?>" class="w-full flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-bold transition border border-gray-100">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-graduate text-emerald-600"></i> Gérer les élèves-maîtres
                                </span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </a>
                            <a href="<?= base_url('responsable/notes') ?>" class="w-full flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-bold transition border border-gray-100">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-clipboard-check text-emerald-600"></i> Saisir les notes & voir les admis
                                </span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </a>
                            <a href="<?= base_url('responsable/formateurs') ?>" class="w-full flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-bold transition border border-gray-100">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-chalkboard-user w-5 text-emerald-600"></i> Consulter formateurs
                                </span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </a>
                            <a href="<?= base_url('responsable/profile') ?>" class="w-full flex items-center justify-between p-3 rounded-xl bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-bold transition border border-gray-100">
                                <span class="flex items-center gap-2.5">
                                    <i class="fa-solid fa-user-gear text-emerald-600"></i> Modifier mon profil
                                </span>
                                <i class="fa-solid fa-chevron-right text-[10px] text-gray-400"></i>
                            </a>
                        </div>
                    </div>

                    <!-- Répartition des Élèves par Classe -->
                    <div class="bg-white p-6 rounded-2xl border border-gray-200/80 shadow-sm lg:col-span-2 space-y-4">
                        <h3 class="text-sm font-bold text-gray-900 uppercase tracking-wider flex items-center gap-2">
                            <i class="fa-solid fa-layer-group text-emerald-600"></i> Effectifs par classe du centre
                        </h3>
                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-3 max-h-48 overflow-y-auto pr-2">
                            <?php if (!empty($repartitionClasses)): ?>
                                <?php foreach ($repartitionClasses as $classe): ?>
                                    <div class="p-3 rounded-xl bg-gray-50 border border-gray-100 flex items-center justify-between">
                                        <span class="text-xs font-semibold text-gray-700 truncate"><?= esc($classe['NOMCLASSE'] ?? $classe['LIBELLE'] ?? 'Classe') ?></span>
                                        <span class="px-2.5 py-0.5 bg-indigo-100 text-indigo-800 rounded-md text-xs font-bold"><?= $classe['total'] ?> élève(s)</span>
                                    </div>
                                <?php endforeach; ?>
                            <?php else: ?>
                                <p class="text-xs text-gray-400 col-span-full italic">Aucune répartition par classe disponible pour ce centre.</p>
                            <?php endif; ?>
                        </div>
                    </div>

                </div>

            </div>
        </main>

    </div>

</body>
</html>