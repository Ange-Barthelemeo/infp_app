<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Gestion des centres - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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

        <!-- SIDEBAR -->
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
                        <p class="text-[11px] text-gray-500">Gestion Centrale</p>
                    </div>
                </div>

                <div class="p-4 m-4 bg-gray-50 rounded-xl border border-gray-100 flex items-center space-x-3">
                    <div class="w-10 h-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold text-sm shadow-sm">
                        <?= strtoupper(substr($prenoms ?? 'G', 0, 1)) ?>
                    </div>
                    <div class="overflow-hidden">
                        <p class="text-xs font-bold text-gray-900 truncate"><?= esc(($prenoms ?? '') . ' ' . ($nom ?? 'Gestionnaire')) ?></p>
                        <p class="text-[10px] font-mono text-gray-500">
                            <?php
                                $imBrut = preg_replace('/\D/', '', (string) ($immutilisateur ?? ''));
                                echo (strlen($imBrut) === 6)
                                    ? substr($imBrut, 0, 3) . ' ' . substr($imBrut, 3, 3)
                                    : esc($immutilisateur ?? '');
                            ?>
                        </p>
                    </div>
                </div>

                <!-- Navigation unifiée et synchronisée pour le Gestionnaire Central (Corrigée en gestionnaire/) -->
                <nav class="px-4 space-y-1 overflow-y-auto max-h-[calc(100vh-280px)] pb-4">
                    <?php
                        $currentUri = uri_string();
                        $currentUri = preg_replace('#^index\.php/#', '', $currentUri);
                    ?>
                    <!-- Tableau de bord -->
                    <a href="<?= base_url('gestionnaire/dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= ($currentUri == 'gestionnaire/dashboard' || $currentUri == 'gestionnaire') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chart-pie w-5"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <!-- Centres régionaux -->
                    <a href="<?= base_url('gestionnaire/centres') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/centres') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-building-columns w-5"></i>
                        <span>Centres régionaux</span>
                    </a>
                    <!-- Formateurs -->
                    <a href="<?= base_url('gestionnaire/formateurs') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/formateurs') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-chalkboard-user w-5"></i>
                        <span>Formateurs</span>
                    </a>
                    <!-- Comptes Gestionnaires de Centre -->
                    <a href="<?= base_url('gestionnaire/utilisateurs') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/utilisateurs') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-users-gear w-5"></i>
                        <span>Comptes Centres</span>
                    </a>
                    <!-- Mon Profil -->
                    <a href="<?= base_url('gestionnaire/profile') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'gestionnaire/profile') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-user-gear w-5"></i>
                        <span>Mon Profil</span>
                    </a>
                </nav>
            </div>

            <div class="p-4 border-t border-gray-100">
                <a href="/logout" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm font-medium transition">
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">SUPERVISION — CENTRES RÉGIONAUX ACTIFS</span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-8 max-w-7xl mx-auto w-full space-y-6">
                <div class="flex items-center justify-between">
                    <div>
                        <h2 class="text-2xl font-bold text-gray-900">Centres Régionaux de Formation</h2>
                        <p class="text-sm text-gray-500 mt-1">Consultation des structures opérationnelles et suivi des effectifs inscrits.</p>
                    </div>
                </div>

                <!-- TABLEAU DES CENTRES -->
                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="p-6 border-b border-gray-100 flex items-center justify-between">
                        <h3 class="text-base font-bold text-gray-900">Liste des centres actifs</h3>
                        <span class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                            Total : <?= count($centres) ?> centre(s)
                        </span>
                    </div>

                    <div class="w-full overflow-x-auto">
                        <table class="w-full text-left border-collapse table-auto">
                            <thead>
                                <tr class="bg-gray-50/50 text-[11px] font-bold text-gray-400 uppercase tracking-wider border-b border-gray-100">
                                    <th class="py-3.5 px-6 whitespace-nowrap">Code Centre</th>
                                    <th class="py-3.5 px-6">Nom du Centre Régional</th>
                                    <th class="py-3.5 px-6">Localisation</th>
                                    <th class="py-3.5 px-6 text-center">Élèves-Maîtres Inscrits</th>
                                    <th class="py-3.5 px-6 text-center">Statut</th>
                                    <th class="py-3.5 px-6 text-right">Actions</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-gray-100 text-xs">
                                <?php if (!empty($centres)): ?>
                                    <?php foreach ($centres as $c): ?>
                                        <tr class="hover:bg-gray-50/50 transition">
                                            <td class="py-4 px-6 font-mono font-semibold text-emerald-700 whitespace-nowrap align-middle">
                                                <?= esc($c['CODECENTRE']) ?>
                                            </td>
                                            <td class="py-4 px-6 font-bold text-gray-900 align-middle">
                                                <?= esc($c['NOMCENTRE']) ?>
                                            </td>
                                            <td class="py-4 px-6 text-gray-600 align-middle">
                                                <i class="fa-solid fa-location-dot text-gray-400 mr-1.5"></i> <?= esc($c['LOCALISATION'] ?? 'Non spécifiée') ?>
                                            </td>
                                            <td class="py-4 px-6 text-center align-middle">
                                                <span class="px-2.5 py-1 text-xs font-bold bg-indigo-50 text-indigo-700 rounded-full border border-indigo-100">
                                                    <?= esc($c['total_eleves']) ?> élève(s)
                                                </span>
                                            </td>
                                            <td class="py-4 px-6 text-center align-middle">
                                                <span class="px-2.5 py-1 text-[11px] font-semibold bg-emerald-50 text-emerald-700 rounded-full border border-emerald-200">
                                                    Actif
                                                </span>
                                            </td>
                                            <td class="py-4 px-6 text-right align-middle">
                                                <!-- CORRIGÉ : pointe vers gestionnaire/centres/{code} -->
                                                <a href="<?= base_url('gestionnaire/centres/' . esc($c['CODECENTRE'])) ?>" class="inline-flex items-center gap-1.5 px-3 py-1.5 bg-gray-50 hover:bg-emerald-50 hover:text-emerald-700 text-gray-700 text-xs font-bold rounded-lg transition border border-gray-200 shadow-2xs">
                                                    <i class="fa-solid fa-eye"></i> Consulter
                                                </a>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td colspan="6" class="py-12 text-center text-gray-400 text-sm italic">
                                            Aucun centre régional actif enregistré pour le moment.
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

</body>
</html>