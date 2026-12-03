<!DOCTYPE html>
<html lang="fr">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Modifier Élève - <?= esc(get_setting('app_name', 'INFP Madagascar')) ?></title>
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
                    <a href="<?= base_url('responsable/notes') ?>" class="flex items-center space-x-3 px-4 py-2.5 rounded-lg <?= str_contains($currentUri, 'responsable/notes') ? 'bg-emerald-600 text-white shadow-sm' : 'text-gray-600 hover:bg-gray-50 hover:text-gray-900' ?> text-sm font-medium transition">
                        <i class="fa-solid fa-clipboard-check w-5"></i>
                        <span>Notes et Admis</span>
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
                    <span class="text-xs font-semibold text-gray-600 uppercase tracking-wider">ESPACE RESPONSABLE — CENTRE : <?= esc($centre['NOMCENTRE'] ?? 'Mon Centre') ?></span>
                </div>
                <div class="text-xs font-medium text-gray-500 bg-gray-100 px-3 py-1 rounded-full">
                    <i class="fa-regular fa-calendar-days mr-1.5 text-gray-400"></i> <?= date('d / m / Y') ?>
                </div>
            </header>

            <div class="p-8 max-w-4xl mx-auto w-full space-y-6">
                <div>
                    <h2 class="text-2xl font-bold text-gray-900">Modifier le dossier de l'élève</h2>
                    <p class="text-sm text-gray-500 mt-1">Matricule : <span class="font-mono font-bold text-emerald-700"><?= esc($eleve['MATRICULEELEVE']) ?></span></p>
                </div>

                <?php if (session()->getFlashdata('error')): ?>
                    <div class="p-3.5 bg-red-50 border border-red-200 text-red-700 text-sm rounded-xl flex items-start gap-2.5 shadow-sm">
                        <i class="fa-solid fa-circle-exclamation text-red-600 text-base mt-0.5 shrink-0"></i>
                        <span><?= esc(session()->getFlashdata('error')) ?></span>
                    </div>
                <?php endif; ?>

                <div class="bg-white rounded-2xl border border-gray-200/80 shadow-sm overflow-hidden">
                    <div class="bg-emerald-700 px-6 py-4 text-white flex items-center justify-between">
                        <div class="flex items-center space-x-3">
                            <div class="w-10 h-10 rounded-xl bg-white/10 flex items-center justify-center text-white text-lg font-bold border border-white/20">
                                <i class="fa-solid fa-user-pen"></i>
                            </div>
                            <div>
                                <h3 class="text-base font-bold leading-tight">Mise à jour Dossier Élève</h3>
                                <p class="text-xs text-emerald-100 font-mono">Édition des informations et statuts</p>
                            </div>
                        </div>
                    </div>

                    <form action="<?= site_url('responsable/eleves/update/' . urlencode($eleve['MATRICULEELEVE'])) ?>" method="POST" class="p-6 space-y-5">
                        <?= csrf_field() ?>

                        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Classe d'affectation *</label>
                                <select id="classeSelectEdit" name="codeclasse" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm bg-white font-medium text-gray-800">
                                    <?php foreach ($classes as $classe): ?>
                                        <option value="<?= esc($classe['CODECLASSE']) ?>" data-section="<?= esc($classe['NOMSECTION'] ?? '') ?>" <?= ($eleve['CODECLASSE'] == $classe['CODECLASSE']) ? 'selected' : '' ?>>
                                            <?= esc($classe['NOMCLASSE'] ?? $classe['CODECLASSE']) ?>
                                        </option>
                                    <?php endforeach; ?>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Section (Automatique)</label>
                                <input type="text" id="sectionAffichageEdit" readonly class="w-full h-11 px-4 rounded-xl border border-gray-200 bg-gray-50 text-gray-700 focus:outline-none text-sm font-semibold">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">N° CIN *</label>
                                <input type="text" id="cinInputEdit" name="numcineleve" inputmode="numeric" placeholder="XXX XXX XXX XXX" value="<?= esc($eleve['NUMCINELEVE']) ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm font-mono tracking-wider">
                                <p class="text-[11px] text-gray-400 mt-1">12 chiffres (format XXX XXX XXX XXX).</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nom *</label>
                                <input type="text" name="nomeleve" value="<?= esc($eleve['NOMELEVE']) ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Prénoms *</label>
                                <input type="text" name="prenomeleve" value="<?= esc($eleve['PRENOMELEVE']) ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Date de naissance *</label>
                                <input type="date" name="datenaissance" max="<?= date('Y-m-d', strtotime('-18 years')) ?>" value="<?= old('datenaissance', $eleve['DATENAISSANCE'] ?? '') ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                                <p class="text-[11px] text-gray-400 mt-1">L'élève doit être âgé d'au moins 18 ans.</p>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Lieu de naissance *</label>
                                <input type="text" name="lieunaissance" value="<?= esc($eleve['LIEUNAISSANCE']) ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Sexe *</label>
                                <select name="sexe" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm bg-white">
                                    <option value="M" <?= ($eleve['SEXE'] == 'M') ? 'selected' : '' ?>>Masculin</option>
                                    <option value="F" <?= ($eleve['SEXE'] == 'F') ? 'selected' : '' ?>>Féminin</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-3 gap-5">
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Nationalité *</label>
                                <input type="text" name="nationalite" value="<?= esc($eleve['NATIONALITE'] ?? 'Malagasy') ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Statut Examen</label>
                                <select name="statutexamen" class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm bg-white">
                                    <option value="Autorisé" <?= ($eleve['STATUTEXAMEN'] == 'Autorisé') ? 'selected' : '' ?>>Autorisé</option>
                                    <option value="Disqualifié" <?= ($eleve['STATUTEXAMEN'] == 'Disqualifié') ? 'selected' : '' ?>>Disqualifié</option>
                                </select>
                            </div>
                            <div>
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Statut Final</label>
                                <select name="statutfinal" class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm bg-white">
                                    <option value="En cours" <?= ($eleve['STATUTFINAL'] == 'En cours') ? 'selected' : '' ?>>En cours</option>
                                    <option value="Admis" <?= ($eleve['STATUTFINAL'] == 'Admis') ? 'selected' : '' ?>>Admis</option>
                                    <option value="Non Admis" <?= ($eleve['STATUTFINAL'] == 'Non Admis') ? 'selected' : '' ?>>Non Admis</option>
                                </select>
                            </div>
                        </div>

                        <div class="grid grid-cols-1 md:grid-cols-12 gap-5 items-start">
                            <div class="md:col-span-4">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Adresse *</label>
                                <input type="text" name="adresseeleve" value="<?= esc($eleve['ADRESSEELEVE']) ?>" required class="w-full h-11 px-4 rounded-xl border border-gray-300 focus:outline-none focus:ring-2 focus:ring-emerald-500 text-sm">
                            </div>

                            <div class="md:col-span-6">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Numéro de Téléphone (+261) *</label>
                                <div class="flex items-center h-11 rounded-xl border border-gray-300 overflow-hidden bg-white focus-within:ring-2 focus-within:ring-emerald-500">
                                    <select id="operatorSelectEdit" onchange="updatePrefixEdit()" class="h-full shrink-0 whitespace-nowrap bg-gray-50 border-r border-gray-200 px-2.5 text-xs font-semibold text-gray-700 focus:outline-none">
                                        <option value="34">034 (Telma)</option>
                                        <option value="33">033 (Airtel)</option>
                                        <option value="38">038 (Telma)</option>
                                        <option value="32">032 (Orange)</option>
                                        <option value="37">037 (Orange)</option>
                                    </select>
                                    <span id="prefixDisplayEdit" class="h-full shrink-0 whitespace-nowrap flex items-center px-2.5 text-xs font-mono font-bold text-gray-500 bg-gray-50/50 border-r border-gray-200">+261 34</span>
                                    <input type="hidden" name="telephoneeleve" id="fullContactEdit" value="<?= esc(old('telephoneeleve', $eleve['TELEPHONEELEVE'] ?? '')) ?>">
                                    <input type="text" id="phoneInputEdit" maxlength="9" inputmode="numeric" placeholder="XX XXX XX" required oninput="formatPhoneEdit(this)" class="flex-1 min-w-0 h-full px-3 text-sm font-mono focus:outline-none">
                                </div>
                                <p class="text-[11px] text-gray-400 mt-1">Format international malgache (+261 XX XX XXX XX).</p>
                            </div>

                            <div class="md:col-span-2">
                                <label class="block text-xs font-bold text-gray-700 uppercase tracking-wider mb-1.5">Statut Bachelier</label>
                                <div class="flex items-center h-11 gap-3">
                                    <label class="flex items-center gap-2 text-sm font-medium text-gray-700 cursor-pointer whitespace-nowrap">
                                        <input type="checkbox" name="est_bachelier" value="1" <?= $eleve['EST_BACHELIER'] ? 'checked' : '' ?> class="w-4 h-4 text-emerald-600 rounded border-gray-300 focus:ring-emerald-500"> Oui
                                    </label>
                                </div>
                            </div>
                        </div>

                        <div class="flex items-center justify-end space-x-3 pt-4 border-t border-gray-100">
                            <a href="<?= site_url('responsable/eleves') ?>" class="px-5 py-2.5 bg-gray-100 hover:bg-gray-200 text-gray-700 font-semibold text-xs rounded-xl transition flex items-center gap-2">
                                <i class="fa-solid fa-xmark"></i> Annuler
                            </a>
                            <button type="submit" class="px-6 py-2.5 bg-emerald-600 hover:bg-emerald-700 text-white font-semibold text-xs rounded-xl shadow-sm transition flex items-center gap-2">
                                <i class="fa-solid fa-floppy-disk"></i> Mettre à jour
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </main>
    </div>

    <script>
        function updatePrefixEdit() {
            const op = document.getElementById('operatorSelectEdit').value;
            document.getElementById('prefixDisplayEdit').innerText = '+261 ' + op;
            updateFullContactEdit();
        }

        function formatPhoneEdit(input) {
            const cleaned = input.value.replace(/\D/g, '').substring(0, 7);
            let formatted = '';
            if (cleaned.length > 0) {
                formatted = cleaned.substring(0, 2);
                if (cleaned.length > 2) {
                    formatted += ' ' + cleaned.substring(2, 5);
                    if (cleaned.length > 5) {
                        formatted += ' ' + cleaned.substring(5, 7);
                    }
                }
            }
            input.value = formatted;
            updateFullContactEdit();
        }

        function updateFullContactEdit() {
            const op = document.getElementById('operatorSelectEdit').value;
            const phoneVal = document.getElementById('phoneInputEdit').value.trim();
            const hiddenField = document.getElementById('fullContactEdit');
            if (!hiddenField) return;
            hiddenField.value = phoneVal !== '' ? ('+261 ' + op + ' ' + phoneVal) : '';
        }

        function restoreContactEdit() {
            const hiddenField = document.getElementById('fullContactEdit');
            const opSelect = document.getElementById('operatorSelectEdit');
            const phoneInput = document.getElementById('phoneInputEdit');
            if (!hiddenField || !hiddenField.value) return;
            const digits = hiddenField.value.replace(/\D/g, '');
            const match = digits.match(/^(?:261)?(32|33|34|37|38)(\d{7})$/);
            if (match) {
                opSelect.value = match[1];
                phoneInput.value = match[2];
                formatPhoneEdit(phoneInput);
                document.getElementById('prefixDisplayEdit').innerText = '+261 ' + match[1];
            } else if (digits.length > 0) {
                phoneInput.value = digits.slice(-7);
                formatPhoneEdit(phoneInput);
            }
        }

        (function() {
            const classeSelect = document.getElementById('classeSelectEdit');
            const sectionAffichage = document.getElementById('sectionAffichageEdit');

            function mettreAJourSection() {
                if (!classeSelect || !sectionAffichage) return;
                const opt = classeSelect.options[classeSelect.selectedIndex];
                sectionAffichage.value = opt ? (opt.getAttribute('data-section') || '') : '';
            }

            if (classeSelect) {
                classeSelect.addEventListener('change', mettreAJourSection);
                mettreAJourSection();
            }

            const cinInput = document.getElementById('cinInputEdit');
            function formaterCin(valeur) {
                const chiffres = valeur.replace(/\D+/g, '').slice(0, 12);
                const groupes = chiffres.match(/.{1,3}/g) || [];
                return groupes.join(' ');
            }

            if (cinInput) {
                cinInput.value = formaterCin(cinInput.value);
                cinInput.addEventListener('keydown', function(e) {
                    if (e.ctrlKey || e.metaKey || e.altKey) return;
                    if (e.key.length === 1 && /\d/.test(e.key)) {
                        const digitsCount = this.value.replace(/\D+/g, '').length;
                        const selectionLen = (this.selectionEnd || 0) - (this.selectionStart || 0);
                        if (digitsCount - selectionLen >= 12) {
                            e.preventDefault();
                        }
                    }
                });
                cinInput.addEventListener('input', function() {
                    this.value = formaterCin(this.value);
                });
            }

            restoreContactEdit();
            updatePrefixEdit();
        })();
    </script>
</body>
</html>