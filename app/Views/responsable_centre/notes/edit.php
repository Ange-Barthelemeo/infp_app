<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier une Note - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
    <script src="<?= base_url('assets/js/tailwind.js') ?>"></script>
    <link rel="stylesheet" href="<?= base_url('assets/css/all.min.css') ?>">
</head>
<body class="bg-gray-50 font-sans antialiased flex flex-col h-screen overflow-hidden">
    <?php
    $matNote       = trim((string) ($note['MATRICULEELEVE'] ?? ($eleve['MATRICULEELEVE'] ?? '')));
    $ecNote        = trim((string) ($note['CODEEC'] ?? ($ec['CODEEC'] ?? '')));
    $estVerrouille = ! empty($certificatDelivre) || ! empty($estCertifie);

    if (! $estVerrouille && $matNote !== '') {
        $dbCert = \Config\Database::connect();
        if ($dbCert->tableExists('CERTIFICAT')) {
            $estVerrouille = $dbCert->table('CERTIFICAT')
                ->where("UPPER(TRIM(MATRICULEELEVE)) = " . $dbCert->escape(strtoupper($matNote)), null, false)
                ->countAllResults() > 0;
        }
    }
    ?>

    <!-- BANDE TRICOLORE -->
    <div class="h-1.5 w-full flex shrink-0">
        <div class="w-1/3 bg-red-600"></div>
        <div class="w-1/3 bg-white"></div>
        <div class="w-1/3 bg-emerald-600"></div>
    </div>

    <div class="flex flex-1 overflow-hidden">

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
                        <p class="text-[10px] font-mono text-gray-500"><?= esc($immutilisateur ?? '') ?></p>
                    </div>
                </div>

                <nav class="px-4 space-y-1 overflow-y-auto max-h-[calc(100vh-280px)] pb-4">
                    <a href="<?= base_url('responsable/dashboard') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 text-sm font-medium transition">
                        <i class="fa-solid fa-chart-pie w-5 text-emerald-600"></i>
                        <span>Tableau de bord</span>
                    </a>
                    <a href="<?= base_url('responsable/eleves') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 text-sm font-medium transition">
                        <i class="fa-solid fa-user-graduate w-5 text-emerald-600"></i>
                        <span>Élèves-Maîtres</span>
                    </a>
                    <a href="<?= base_url('responsable/notes') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg bg-emerald-600 text-white shadow-sm text-sm font-medium transition">
                        <i class="fa-solid fa-clipboard-check w-5 text-white"></i>
                        <span>Notes et Admis</span>
                    </a>
                    <a href="<?= base_url('responsable/certificats') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 text-sm font-medium transition">
                        <i class="fa-solid fa-certificate w-5 text-emerald-600"></i>
                        <span>Certificats</span>
                    </a>
                    <a href="<?= base_url('responsable/profile') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg text-gray-600 hover:bg-gray-50 hover:text-gray-900 text-sm font-medium transition">
                        <i class="fa-solid fa-user-gear w-5 text-emerald-600"></i>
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE RESPONSABLE — CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
            </header>

            <div class="p-8 max-w-3xl mx-auto w-full space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Modifier la note</h2>
                    <p class="text-sm text-gray-500 mt-1">
                        Élève : <strong><?= esc(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? '')) ?></strong>
                        <?php if ($matNote !== ''): ?>
                            (<span class="font-mono"><?= esc($matNote) ?></span>)
                        <?php endif; ?>
                        | Matière : <strong><?= esc($ec['NOMEC'] ?? $ecNote) ?></strong>
                    </p>
                </div>

                <?php if ($estVerrouille): ?>
                    <div class="p-3.5 bg-amber-50 border border-amber-200 text-amber-800 text-sm rounded-xl flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-lock text-amber-600"></i>
                        <span>Certificat déjà délivré pour cet élève : la note et le statut d'admission sont verrouillés et ne peuvent plus être modifiés.</span>
                    </div>
                <?php endif; ?>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-center gap-2 shadow-sm">
                        <i class="fa-solid fa-circle-exclamation text-red-600"></i>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl border border-gray-200 shadow-sm overflow-hidden">
                    <div class="bg-emerald-700 px-6 py-4 text-white flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white text-lg font-bold border border-white/20">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold leading-tight">Mise à jour de la note</h3>
                                <p class="text-xs text-emerald-100 font-mono">
                                    <?= $estVerrouille ? 'Verrouillé (Certificat délivré)' : 'Valeur comprise entre 0 et 20' ?>
                                </p>
                            </div>
                        </div>
                    </div>

                    <form action="<?= site_url('responsable/notes/update/' . urlencode($matNote) . '/' . urlencode($ecNote)) ?>" method="POST" class="p-6 space-y-5">
                        <?= csrf_field() ?>
                        <div>
                            <label class="block text-xs font-bold text-gray-700 uppercase mb-1.5">Note (/20)</label>
                            <input
                                type="number"
                                step="0.01"
                                min="0"
                                max="20"
                                name="valeurnote"
                                value="<?= esc($note['VALEURNOTE'] ?? '') ?>"
                                <?= $estVerrouille ? 'disabled readonly' : 'required' ?>
                                class="w-full h-11 px-4 rounded-xl border text-sm font-mono <?= $estVerrouille ? 'border-amber-200 bg-amber-50/70 text-amber-800 cursor-not-allowed' : 'border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500' ?>"
                            >
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                            <a href="<?= site_url('responsable/notes') ?>" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 text-xs font-semibold rounded-xl transition flex items-center gap-2">
                                <i class="fa-solid fa-xmark"></i> <?= $estVerrouille ? 'Retour' : 'Annuler' ?>
                            </a>
                            <?php if (! $estVerrouille): ?>
                                <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white text-xs font-semibold rounded-xl shadow-sm transition flex items-center gap-2">
                                    <i class="fa-solid fa-floppy-disk"></i> Mettre à jour
                                </button>
                            <?php endif; ?>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>
</body>
</html>