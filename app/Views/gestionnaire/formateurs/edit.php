<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier un Formateur - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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

            <div class="p-4 border-t border-gray-100 shrink-0">
                <a href="<?= site_url('logout') ?>" class="flex items-center space-x-3 px-4 py-2 rounded-lg text-red-600 hover:bg-red-50 text-sm font-medium transition">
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">SYSTÈME OPÉRATIONNEL — ESPACE GESTIONNAIRE CENTRAL</span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-8 max-w-5xl mx-auto w-full space-y-6">

                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Modification d'un Formateur</h2>
                    <p class="text-sm text-gray-500 mt-1">Mise à jour des informations personnelles, de l'affectation et du statut contractuel.</p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="p-4 bg-red-50 border border-red-200 text-red-800 text-xs font-semibold rounded-xl flex items-center gap-2">
                        <i class="fa-solid fa-triangle-exclamation"></i> <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <?php
                    $cinBrut = preg_replace('/\D/', '', (string) ($formateur['NUMCINFORM'] ?? ''));
                    $cinFormate = (strlen($cinBrut) === 12) ? implode(' ', str_split($cinBrut, 3)) : ($formateur['NUMCINFORM'] ?? '');
                    $estDejaPermanent = !empty($formateur['IMMFORMATEUR']);
                    $typeSelectionne = $estDejaPermanent ? 'permanent' : (old('TYPE_FORMATEUR') ?? 'vacataire');
                    $imActuelBrut = preg_replace('/\D/', '', (string) ($formateur['IMMFORMATEUR'] ?? ''));
                    $imActuelFormate = (strlen($imActuelBrut) === 6)
                        ? substr($imActuelBrut, 0, 3) . ' ' . substr($imActuelBrut, 3, 3)
                        : ($formateur['IMMFORMATEUR'] ?? '');
                    $imValeur = $estDejaPermanent ? $imActuelFormate : (old('IMMFORMATEUR') ?? '');
                ?>

                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">

                    <div class="bg-emerald-700 px-6 py-4 flex items-center justify-between text-white">
                        <div class="flex items-center space-x-3">
                            <div class="w-9 h-9 rounded-lg bg-white/10 flex items-center justify-center text-white">
                                <i class="fa-solid fa-user-pen text-base"></i>
                            </div>
                            <div>
                                <h3 class="text-sm font-bold"><?= esc(trim(($formateur['NOMFORMATEUR'] ?? '') . ' ' . ($formateur['PRENOMFORMATEUR'] ?? ''))) ?></h3>
                                <p class="text-[11px] text-emerald-100 font-mono">CIN : <?= esc($cinFormate) ?></p>
                            </div>
                        </div>
                        <span class="px-3 py-1 bg-white/20 text-white rounded-lg text-xs font-semibold">
                            <?= $estDejaPermanent ? 'Permanent' : 'Vacataire' ?>
                        </span>
                    </div>

                    <form action="<?= site_url('gestionnaire/formateurs/update/' . esc($formateur['NUMCINFORM'])) ?>" method="POST" class="p-8 space-y-6">
                        <?= csrf_field() ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                            <!-- Numéro CIN (verrouillé) -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Numéro CIN (12 chiffres)</label>
                                <input type="text" value="<?= esc($cinFormate) ?>" readonly disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 text-xs font-mono tracking-wider cursor-not-allowed">
                                <p class="text-[10px] text-gray-400">Identifiant principal non modifiable.</p>
                            </div>

                            <!-- Centre de rattachement -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Centre Régional d'Affectation *</label>
                                <?php $centreSel = old('CODECENTRE') ?? ($formateur['CODECENTRE'] ?? ''); ?>
                                <select name="CODECENTRE" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white font-medium">
                                    <option value="">-- Sélectionnez un centre actif --</option>
                                    <?php if (!empty($centres)): ?>
                                        <?php foreach ($centres as $c): ?>
                                            <option value="<?= esc($c['CODECENTRE']) ?>" <?= $centreSel == $c['CODECENTRE'] ? 'selected' : '' ?>>
                                                <?= esc($c['NOMCENTRE']) ?> (<?= esc($c['LOCALISATION']) ?>)
                                            </option>
                                        <?php endforeach; ?>
                                    <?php endif; ?>
                                </select>
                            </div>

                            <!-- Nom -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Nom *</label>
                                <input type="text" name="NOMFORMATEUR" value="<?= esc(old('NOMFORMATEUR') ?? ($formateur['NOMFORMATEUR'] ?? '')) ?>" required class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- Prénoms -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Prénoms</label>
                                <input type="text" name="PRENOMFORMATEUR" value="<?= esc(old('PRENOMFORMATEUR') ?? ($formateur['PRENOMFORMATEUR'] ?? '')) ?>" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                            </div>

                            <!-- Numéro de téléphone -->
                            <div class="space-y-1.5 md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Numéro de Téléphone (+261) *</label>
                                <div class="flex items-center rounded-xl border border-gray-200 overflow-hidden bg-white focus-within:ring-2 focus-within:ring-emerald-500">
                                    <select id="operatorSelect" onchange="updatePrefix()" class="bg-gray-50 border-r border-gray-200 px-3 py-2.5 text-xs font-semibold text-gray-700 focus:outline-none">
                                        <option value="34">034 (Telma)</option>
                                        <option value="33">033 (Airtel)</option>
                                        <option value="38">038 (Telma)</option>
                                        <option value="32">032 (Orange)</option>
                                        <option value="37">037 (Orange)</option>
                                    </select>
                                    <span id="prefixDisplay" class="px-3 text-xs font-mono font-bold text-gray-500 bg-gray-50/50 border-r border-gray-200 py-2.5">+261 34</span>
                                    <input type="hidden" name="CONTACTFORMATEUR" id="fullContact" value="<?= esc(old('CONTACTFORMATEUR') ?? ($formateur['CONTACTFORMATEUR'] ?? '')) ?>">
                                    <input type="text" id="phoneInput" maxlength="9" inputmode="numeric" placeholder="XX XXX XX" oninput="formatPhone(this)" class="flex-1 px-4 py-2.5 text-xs font-mono focus:outline-none">
                                </div>
                            </div>

                            <!-- Statut du formateur -->
                            <div class="space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Statut Contractuel *</label>
                                <?php if ($estDejaPermanent): ?>
                                    <input type="hidden" name="TYPE_FORMATEUR" id="typeFormateur" value="permanent">
                                    <input type="text" value="Permanent" readonly disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 text-xs font-medium cursor-not-allowed">
                                    <p class="text-[10px] text-gray-400">Un formateur permanent ne peut pas repasser vacataire.</p>
                                <?php else: ?>
                                    <select name="TYPE_FORMATEUR" id="typeFormateur" required onchange="toggleImField()" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none bg-white font-medium">
                                        <option value="vacataire" <?= $typeSelectionne == 'vacataire' ? 'selected' : '' ?>>Vacataire</option>
                                        <option value="permanent" <?= $typeSelectionne == 'permanent' ? 'selected' : '' ?>>Permanent (IM requis)</option>
                                    </select>
                                    <p class="text-[10px] text-gray-400">Passage en permanent possible avec attribution d'un IM unique.</p>
                                <?php endif; ?>
                            </div>

                            <!-- Champ IM -->
                            <div id="imContainer" class="<?= $typeSelectionne == 'permanent' ? '' : 'hidden' ?> space-y-1.5">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Numéro d'Immatriculation (IM - 6 chiffres) *</label>
                                <?php if ($estDejaPermanent): ?>
                                    <input type="text" name="IMMFORMATEUR" id="imInput" value="<?= esc($imActuelFormate) ?>" readonly disabled class="w-full px-4 py-2.5 rounded-xl border border-gray-200 bg-gray-100 text-gray-600 text-xs font-mono tracking-widest cursor-not-allowed">
                                    <p class="text-[10px] text-gray-400">L'IM ne peut pas être modifié.</p>
                                <?php else: ?>
                                    <input type="text" name="IMMFORMATEUR" id="imInput" maxlength="7" inputmode="numeric" autocomplete="off" value="<?= esc($imValeur) ?>" oninput="formatIm(this)" placeholder="XXX XXX" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none font-mono tracking-widest">
                                    <p class="text-[10px] text-emerald-600 font-medium">6 chiffres (Format XXX XXX) — unicité vérifiée dans toute la base.</p>
                                <?php endif; ?>
                            </div>

                        </div>

                        <!-- Adresse -->
                        <div class="space-y-1.5">
                            <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider">Adresse Résidentielle</label>
                            <input type="text" name="ADRESSEFORMATEUR" value="<?= esc(old('ADRESSEFORMATEUR') ?? ($formateur['ADRESSEFORMATEUR'] ?? '')) ?>" placeholder="Adresse physique actuelle" class="w-full px-4 py-2.5 rounded-xl border border-gray-200 text-xs focus:ring-2 focus:ring-emerald-500 focus:outline-none">
                        </div>

                        <!-- Boutons d'action -->
                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                            <a href="<?= site_url('gestionnaire/formateurs') ?>" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-bold text-xs rounded-xl transition">
                                <i class="fa-solid fa-xmark mr-1.5"></i> Annuler
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-bold text-xs rounded-xl transition shadow-sm flex items-center gap-2">
                                <i class="fa-solid fa-check"></i> Enregistrer les modifications
                            </button>
                        </div>
                    </form>
                </div>

            </div>
        </main>
    </div>

    <script>
        const estDejaPermanent = <?= $estDejaPermanent ? 'true' : 'false' ?>;

        function toggleImField() {
            const typeEl = document.getElementById('typeFormateur');
            const imContainer = document.getElementById('imContainer');
            const imInput = document.getElementById('imInput');
            if (!typeEl || !imContainer || !imInput) return;

            if (estDejaPermanent) {
                imContainer.classList.remove('hidden');
                return;
            }

            if (typeEl.value === 'permanent') {
                imContainer.classList.remove('hidden');
                imInput.setAttribute('required', 'required');
            } else {
                imContainer.classList.add('hidden');
                imInput.removeAttribute('required');
                imInput.value = '';
            }
        }

        function formatIm(input) {
            if (input.disabled || input.readOnly) return;
            const value = input.value.replace(/\D/g, '').substring(0, 6);
            input.value = value.length > 3
                ? value.substring(0, 3) + ' ' + value.substring(3)
                : value;
        }

        function updatePrefix() {
            const op = document.getElementById('operatorSelect').value;
            document.getElementById('prefixDisplay').innerText = '+261 ' + op;
            updateFullContact();
        }

        function formatPhone(input) {
            const cleaned = input.value.replace(/\D/g, '').substring(0, 7);
            let formatted = '';
            if (cleaned.length > 0) {
                formatted = cleaned.substring(0, 2);
            }
            if (cleaned.length > 2) {
                formatted += ' ' + cleaned.substring(2, 5);
            }
            if (cleaned.length > 5) {
                formatted += ' ' + cleaned.substring(5, 7);
            }
            input.value = formatted;
            updateFullContact();
        }

        function updateFullContact() {
            const op = document.getElementById('operatorSelect').value;
            const phoneVal = document.getElementById('phoneInput').value;
            document.getElementById('fullContact').value = '+261 ' + op + ' ' + phoneVal;
        }

        function restoreContact() {
            const hiddenField = document.getElementById('fullContact');
            const opSelect = document.getElementById('operatorSelect');
            const phoneInput = document.getElementById('phoneInput');
            if (!hiddenField || !hiddenField.value) return;

            const digits = hiddenField.value.replace(/\D/g, '');
            const match = digits.match(/^(?:261)?(32|33|34|37|38)(\d{7})$/);
            if (match) {
                opSelect.value = match[1];
                phoneInput.value = match[2];
                formatPhone(phoneInput);
                document.getElementById('prefixDisplay').innerText = '+261 ' + match[1];
            }
        }

        document.addEventListener('DOMContentLoaded', () => {
            const imInput = document.getElementById('imInput');
            if (imInput && !imInput.disabled && !imInput.readOnly) {
                imInput.addEventListener('keydown', (e) => {
                    if (e.key === ' ' || e.code === 'Space') {
                        e.preventDefault();
                    }
                });
                if (imInput.value) {
                    formatIm(imInput);
                }
            }

            toggleImField();
            restoreContact();
            updatePrefix();
        });
    </script>
</body>
</html>