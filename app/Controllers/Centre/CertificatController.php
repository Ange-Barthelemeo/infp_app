<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class CertificatController extends BaseController
{
    private const MENTIONS_AUTORISEES = [
        'Passable',
        'Assez bien',
        'Bien',
        'Très bien',
        'Honorable',
    ];

    public function index()
    {
        $session = session();
        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre  = $currentUser['CODECENTRE'] ?? $session->get('codecentre') ?? null;

        if (! $codeCentre) {
            return redirect()->to('/responsable/dashboard')->with('error', 'Aucun centre rattaché à votre compte.');
        }

        $db         = \Config\Database::connect();
        $centre     = $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray();
        $eleves     = $this->getElevesAvecCertificat($db, (string) $codeCentre);
        $promotions = $this->extraireValeursDistinctes($eleves, 'promotion_label');
        $classes    = $this->extraireValeursDistinctes($eleves, 'classe_label');
        $sections   = $this->extraireValeursDistinctes($eleves, 'section_label');

        return view('responsable_centre/certificats/index', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom') ?? '',
            'prenoms'         => $session->get('prenoms') ?? '',
            'centre'          => $centre,
            'eleves'          => $eleves,
            'promotions'      => $promotions,
            'classes'         => $classes,
            'sections'        => $sections,
            'mentionsList'    => self::MENTIONS_AUTORISEES,
            'search'          => trim((string) ($this->request->getGet('search') ?? '')),
            'filtrePromotion' => trim((string) ($this->request->getGet('promotion') ?? '')),
            'filtreClasse'    => trim((string) ($this->request->getGet('classe') ?? '')),
            'filtreSection'   => trim((string) ($this->request->getGet('section') ?? '')),
        ]);
    }

    public function delivrer()
    {
        $session = session();
        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $actorIm     = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $userModel->find($actorIm);
        $codeCentre  = $currentUser['CODECENTRE'] ?? $session->get('codecentre') ?? null;

        if (! $codeCentre) {
            return redirect()->back()->withInput()->with('error', 'Impossible de vérifier votre centre d\'affectation.');
        }

        $matriculeEleve = trim((string) ($this->request->getPost('matriculeeleve') ?? ''));
        $mention        = trim((string) ($this->request->getPost('mention') ?? ''));
        $dateDelivrance = trim((string) ($this->request->getPost('datedelivrance') ?? date('Y-m-d')));

        $db  = \Config\Database::connect();
        $res = $this->enregistrerUnCertificat($db, (string) $codeCentre, $matriculeEleve, $dateDelivrance, $mention);

        if (! $res['ok']) {
            return redirect()->back()->withInput()->with('error', $res['message']);
        }

        if (function_exists('enregistrer_log')) {
            enregistrer_log(
                $actorIm,
                "Délivrance de certificat pour l'élève {$matriculeEleve} (Date : {$dateDelivrance}, Mention : {$res['mention']})"
            );
        }

        return redirect()->to('/responsable/certificats')->with(
            'success',
            "Certificat marqué comme délivré pour l'élève « {$matriculeEleve} » le {$dateDelivrance} avec la mention « {$res['mention']} »."
        );
    }

    public function delivrerLot()
    {
        $session = session();
        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel   = new UtilisateurModel();
        $actorIm     = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $userModel->find($actorIm);
        $codeCentre  = $currentUser['CODECENTRE'] ?? $session->get('codecentre') ?? null;

        if (! $codeCentre) {
            return redirect()->back()->withInput()->with('error', 'Impossible de vérifier votre centre d\'affectation.');
        }

        $matricules     = $this->request->getPost('matricules');
        $mentionsMap    = $this->request->getPost('mentions') ?? [];
        $dateDelivrance = trim((string) ($this->request->getPost('datedelivrance_lot') ?? date('Y-m-d')));
        $filtrePromo    = trim((string) ($this->request->getPost('filtre_promotion') ?? ''));

        if (! is_array($matricules) || empty($matricules)) {
            return redirect()->back()->withInput()->with('error', 'Veuillez sélectionner au moins un élève-maître admis.');
        }

        $dtDate = \DateTime::createFromFormat('Y-m-d', $dateDelivrance);
        if (! $dtDate || $dtDate->format('Y-m-d') !== $dateDelivrance) {
            return redirect()->back()->withInput()->with('error', 'La date de délivrance groupée est invalide (format attendu : AAAA-MM-JJ).');
        }

        $db         = \Config\Database::connect();
        $delivres   = 0;
        $erreurs    = [];
        $matricules = array_values(array_unique(array_map(static fn($m) => trim((string) $m), $matricules)));

        foreach ($matricules as $mat) {
            if ($mat === '') {
                continue;
            }

            $mentionChoisie = is_array($mentionsMap) && isset($mentionsMap[$mat])
                ? trim((string) $mentionsMap[$mat])
                : '';

            $res = $this->enregistrerUnCertificat($db, (string) $codeCentre, $mat, $dateDelivrance, $mentionChoisie);
            if ($res['ok']) {
                $delivres++;
            } else {
                $erreurs[] = $res['message'];
            }
        }

        if (function_exists('enregistrer_log') && $delivres > 0) {
            enregistrer_log(
                $actorIm,
                "Délivrance groupée de {$delivres} certificat(s) le {$dateDelivrance}" . ($filtrePromo !== '' ? " (Filtre : {$filtrePromo})" : '')
            );
        }

        $redirectUrl = '/responsable/certificats';

        if ($delivres === 0) {
            return redirect()->to($redirectUrl)->with('error', implode(' ', $erreurs));
        }

        $msg = "{$delivres} certificat(s) marqué(s) comme délivré(s) le {$dateDelivrance}.";
        if (! empty($erreurs)) {
            $msg .= ' ' . count($erreurs) . ' élève(s) ignoré(s) : ' . implode(' ', $erreurs);
        }

        return redirect()->to($redirectUrl)->with('success', $msg);
    }

    private function enregistrerUnCertificat($db, string $codeCentre, string $matriculeEleve, string $dateDelivrance, string $mention): array
    {
        // 1. Intégrité des champs et formats
        if ($matriculeEleve === '') {
            return ['ok' => false, 'message' => 'Veuillez sélectionner un élève-maître.'];
        }

        if (mb_strlen($matriculeEleve) > 10) {
            return ['ok' => false, 'message' => "Le matricule « {$matriculeEleve} » dépasse la taille autorisée (10 caractères maximum)."];
        }

        $dtDate = \DateTime::createFromFormat('Y-m-d', $dateDelivrance);
        if (! $dtDate || $dtDate->format('Y-m-d') !== $dateDelivrance) {
            return ['ok' => false, 'message' => 'La date de délivrance est invalide (format attendu : AAAA-MM-JJ).'];
        }

        // 2. Existence de l'élève et récupération de son centre + section via CLASSE
        $eleve = $db->table('ELEVEMAITRE e')
            ->select('e.*, c.CODECENTRE AS CLASSE_CODECENTRE, c.CODESECTION')
            ->join('CLASSE c', 'c.CODECLASSE = e.CODECLASSE', 'left')
            ->where('e.MATRICULEELEVE', $matriculeEleve)
            ->get()
            ->getRowArray();

        if (! $eleve) {
            return ['ok' => false, 'message' => "Intégrité impossible : l'élève de matricule « {$matriculeEleve} » n'existe pas."];
        }

        // 3. Intégrité de périmètre : l'élève doit appartenir au centre du responsable
        $centreEleve = (string) ($eleve['CLASSE_CODECENTRE'] ?? $eleve['CODECENTRE'] ?? '');
        if ($centreEleve === '' || $centreEleve !== $codeCentre) {
            return ['ok' => false, 'message' => "Accès refusé : l'élève « {$matriculeEleve} » n'appartient pas à votre centre."];
        }

        // 4. Règle métier : délivrance conditionnée au statut "Admis"
        $statutFinal = trim((string) ($eleve['STATUTFINAL'] ?? ''));
        if (strcasecmp($statutFinal, 'Admis') !== 0) {
            $etatActuel = $statutFinal !== '' ? $statutFinal : 'Non défini';
            return [
                'ok'      => false,
                'message' => "Délivrance refusée pour « {$matriculeEleve} » : statut actuel « {$etatActuel} » (statut « Admis » requis).",
            ];
        }

        // 5. Calcul de la moyenne générale et validation de la mention
        $moyenneEleve = $this->calculerMoyenneGeneraleEleve($db, $matriculeEleve, (string) ($eleve['CODESECTION'] ?? ''));
        $mentionAuto  = $moyenneEleve !== null ? $this->determinerMentionSelonMoyenne($moyenneEleve) : 'Passable';

        if ($mention === '') {
            $mention = $mentionAuto;
        } elseif (! in_array($mention, self::MENTIONS_AUTORISEES, true)) {
            return [
                'ok'      => false,
                'message' => "Mention invalide « {$mention} » pour « {$matriculeEleve} ». Valeurs autorisées : " . implode(', ', self::MENTIONS_AUTORISEES) . ".",
            ];
        }

        if (mb_strlen($mention) > 30) {
            return ['ok' => false, 'message' => "La mention dépasse 30 caractères pour l'élève « {$matriculeEleve} »."];
        }

        // 6. Intégrité d'unicité : un seul certificat par MATRICULEELEVE
        $existant = $db->table('CERTIFICAT')
            ->where('MATRICULEELEVE', $matriculeEleve)
            ->get()
            ->getRowArray();

        if ($existant) {
            $numCert  = $existant['NUMCERTIFICAT'] ?? '—';
            $dateCert = $existant['DATEDELIVRANCE'] ?? '—';
            return [
                'ok'      => false,
                'message' => "Certificat déjà délivré (N° {$numCert} du {$dateCert}) pour l'élève « {$matriculeEleve} ».",
            ];
        }

        // 7. Insertion avec gestion des contraintes SQL
        try {
            $db->table('CERTIFICAT')->insert([
                'MATRICULEELEVE' => $matriculeEleve,
                'MENTION'        => $mention,
                'DATEDELIVRANCE' => $dateDelivrance,
                'CODEQR'         => null,
            ]);
        } catch (\Throwable $e) {
            $msg = $e->getMessage();

            if (str_contains($msg, '1062') || str_contains(strtolower($msg), 'duplicate')) {
                return [
                    'ok'      => false,
                    'message' => "Contrainte d'unicité violée : un certificat est déjà enregistré pour le matricule « {$matriculeEleve} ».",
                ];
            }

            if (str_contains($msg, '1452') || str_contains(strtolower($msg), 'foreign key')) {
                return [
                    'ok'      => false,
                    'message' => "Contrainte de clé étrangère violée : le matricule « {$matriculeEleve} » ne référence aucun élève valide.",
                ];
            }

            return [
                'ok'      => false,
                'message' => "Erreur base de données lors de l'enregistrement du certificat pour « {$matriculeEleve} » : " . $e->getMessage(),
            ];
        }

        return ['ok' => true, 'mention' => $mention];
    }

    private function getElevesAvecCertificat($db, string $codeCentre): array
    {
        $builder = $db->table('ELEVEMAITRE e')
            ->select('e.*, c.NOMCLASSE, c.CODESECTION, s.NOMSECTION, cert.NUMCERTIFICAT, cert.MENTION, cert.DATEDELIVRANCE')
            ->join('CLASSE c', 'c.CODECLASSE = e.CODECLASSE', 'inner')
            ->join('SECTION s', 's.CODESECTION = c.CODESECTION', 'left')
            ->join('CERTIFICAT cert', 'cert.MATRICULEELEVE = e.MATRICULEELEVE', 'left')
            ->where('c.CODECENTRE', $codeCentre);

        foreach (['PROMOTION', 'ANNEEPROMO', 'ANNEE', 'CODEPROMO'] as $colPromo) {
            if ($db->fieldExists($colPromo, 'CLASSE') && ! $db->fieldExists($colPromo, 'ELEVEMAITRE')) {
                $builder->select("c.{$colPromo} AS CLASSE_{$colPromo}");
            }
        }

        if ($db->fieldExists('NOMELEVE', 'ELEVEMAITRE')) {
            $builder->orderBy('e.NOMELEVE', 'ASC');
            if ($db->fieldExists('PRENOMELEVE', 'ELEVEMAITRE')) {
                $builder->orderBy('e.PRENOMELEVE', 'ASC');
            }
        }

        $rows = $builder->get()->getResultArray();

        foreach ($rows as &$row) {
            $mat      = (string) ($row['MATRICULEELEVE'] ?? '');
            $codeSect = (string) ($row['CODESECTION'] ?? '');
            $statut   = trim((string) ($row['STATUTFINAL'] ?? ''));
            $moyenne  = $this->calculerMoyenneGeneraleEleve($db, $mat, $codeSect);

            $promo = '';
            foreach (['PROMOTION', 'ANNEEPROMO', 'ANNEE', 'CODEPROMO', 'CLASSE_PROMOTION', 'CLASSE_ANNEEPROMO', 'CLASSE_ANNEE', 'CLASSE_CODEPROMO'] as $k) {
                if (! empty($row[$k])) {
                    $promo = trim((string) $row[$k]);
                    break;
                }
            }
            if ($promo === '') {
                $promo = trim((string) ($row['NOMCLASSE'] ?? $row['CODECLASSE'] ?? ''));
            }

            $classeLabel  = trim((string) ($row['NOMCLASSE'] ?? $row['CODECLASSE'] ?? ''));
            $sectionLabel = trim((string) ($row['NOMSECTION'] ?? $row['CODESECTION'] ?? ''));

            $row['promotion_label']  = $promo;
            $row['classe_label']     = $classeLabel;
            $row['section_label']    = $sectionLabel;
            $row['moyenne_generale'] = $moyenne;
            $row['mention_auto']     = $moyenne !== null ? $this->determinerMentionSelonMoyenne($moyenne) : 'Passable';
            $row['est_admis']        = strcasecmp($statut, 'Admis') === 0;
            $row['est_delivre']      = ! empty($row['NUMCERTIFICAT']);
        }
        unset($row);

        return $rows;
    }

    private function extraireValeursDistinctes(array $eleves, string $cle): array
    {
        $set = [];
        foreach ($eleves as $el) {
            $val = trim((string) ($el[$cle] ?? ''));
            if ($val !== '') {
                $set[$val] = $val;
            }
        }
        ksort($set);
        return array_values($set);
    }

    private function calculerMoyenneGeneraleEleve($db, string $matriculeEleve, string $codeSection): ?float
    {
        if ($matriculeEleve === '' || $codeSection === '') {
            return null;
        }

        $elemconsts = $db->table('ELEMCONST')
            ->select('ELEMCONST.*')
            ->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
            ->where('SUIVRE.CODESECTION', $codeSection)
            ->get()
            ->getResultArray();

        if (empty($elemconsts)) {
            return null;
        }

        $codeEcs = array_column($elemconsts, 'CODEEC');
        $notesRows = $db->table('AVOIRNOTE')
            ->select('CODEEC, VALEURNOTE')
            ->where('MATRICULEELEVE', $matriculeEleve)
            ->whereIn('CODEEC', $codeEcs)
            ->get()
            ->getResultArray();

        $notesByEc = [];
        foreach ($notesRows as $nr) {
            $notesByEc[(string) $nr['CODEEC']] = $nr['VALEURNOTE'];
        }

        $sommePonderee = 0.0;
        $sommeCoeffs   = 0.0;

        foreach ($elemconsts as $ec) {
            $codeEc = (string) ($ec['CODEEC'] ?? '');
            if ($codeEc === '' || ! isset($notesByEc[$codeEc]) || $notesByEc[$codeEc] === null || $notesByEc[$codeEc] === '') {
                return null;
            }

            $note  = (float) $notesByEc[$codeEc];
            $coeff = $this->getCoefficientEc($ec);

            $sommePonderee += ($note * $coeff);
            $sommeCoeffs   += $coeff;
        }

        return $sommeCoeffs > 0 ? round($sommePonderee / $sommeCoeffs, 2) : null;
    }

    private function getCoefficientEc(array $ec): float
    {
        foreach (['COEFFICIENT', 'COEFF', 'COEF', 'POIDS'] as $col) {
            if (isset($ec[$col]) && is_numeric($ec[$col]) && (float) $ec[$col] > 0) {
                return (float) $ec[$col];
            }
        }
        return 1.0;
    }

    private function determinerMentionSelonMoyenne(float $moyenne): string
    {
        if ($moyenne >= 19.0) {
            return 'Honorable';
        }
        if ($moyenne >= 16.0) {
            return 'Très bien';
        }
        if ($moyenne >= 14.0) {
            return 'Bien';
        }
        if ($moyenne >= 12.0) {
            return 'Assez bien';
        }
        return 'Passable';
    }
}