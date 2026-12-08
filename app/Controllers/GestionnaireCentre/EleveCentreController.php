<?php

namespace App\Controllers\GestionnaireCentre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class EleveCentreController extends BaseController
{
    /**
     * Noms de colonne possibles pour la capacité maximale dans la table CLASSE.
     * Adapte cette liste si ta colonne porte un autre nom.
     */
    private const COLONNES_CAPACITE = ['CAPACITEMAX', 'CAPACITE_MAX', 'CAPACITE', 'EFFECTIFMAX', 'NBPLACES'];

    // =====================================================================
    //  LISTE
    // =====================================================================
    public function index()
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $search = trim((string) ($this->request->getGet('search') ?? ''));
        $sectionFilter = trim((string) ($this->request->getGet('section') ?? ''));

        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        if ($sectionFilter !== '') {
            $builder->where('CLASSE.CODESECTION', $sectionFilter);
        }

        if ($search !== '') {
            $cleanSearch = preg_replace('/\s+/', '', $search);
            $builder->groupStart()
                ->like('ELEVEMAITRE.MATRICULEELEVE', $search)
                ->orLike('ELEVEMAITRE.NOMELEVE', $search)
                ->orLike('ELEVEMAITRE.PRENOMELEVE', $search)
                ->orLike('ELEVEMAITRE.NUMCINELEVE', $cleanSearch)
                ->orLike('ELEVEMAITRE.TELEPHONEELEVE', $search)
                ->orLike('ELEVEMAITRE.ADRESSEELEVE', $search)
                ->orLike('ELEVEMAITRE.LIEUNAISSANCE', $search)
                ->orLike('CLASSE.NOMCLASSE', $search)
                ->orLike('SECTION.NOMSECTION', $search)
                ->orLike("CONCAT(ELEVEMAITRE.NOMELEVE, ' ', ELEVEMAITRE.PRENOMELEVE)", $search)
                ->orLike("CONCAT(ELEVEMAITRE.PRENOMELEVE, ' ', ELEVEMAITRE.NOMELEVE)", $search)
                ->groupEnd();
        }

        $builder->orderBy('ELEVEMAITRE.MATRICULEELEVE', 'DESC');
        $eleves = $builder->get()->getResultArray();

        $sections = $db->table('SECTION')->orderBy('NOMSECTION', 'ASC')->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('gestionnaire/gestionnaire_centre/eleves/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'eleves'         => $eleves,
            'sections'       => $sections,
            'sectionFilter'  => $sectionFilter,
            'centre'         => $centre,
            'search'         => $search,
        ]);
    }

    // =====================================================================
    //  NOTES
    // =====================================================================
    public function notes($matricule)
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);

        $eleve = $this->getEleveDuCentre($db, $matDecoded, $codeCentre);
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève-maître introuvable dans votre centre.');
        }

        $res = $this->calculerResultats($db, $eleve, $matDecoded);

        return view('gestionnaire/gestionnaire_centre/eleves/notes', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom'),
            'prenoms'         => $session->get('prenoms'),
            'centre'          => [
                'NOMCENTRE' => $eleve['NOMCENTRE'] ?? ($currentUser['NOMCENTRE'] ?? 'Mon Centre'),
            ],
            'eleve'           => $eleve,
            'lignesResultats' => $res['lignesResultats'],
            'nbTotalEc'       => $res['nbTotalEc'],
            'nbNotesSaisies'  => $res['nbNotesSaisies'],
            'toutesSaisies'   => $res['toutesSaisies'],
            'sommeCoeffs'     => $res['sommeCoeffs'],
            'moyenneGenerale' => $res['moyenneGenerale'],
            'statutResultat'  => $res['statutResultat'],
        ]);
    }

    // =====================================================================
    //  PDF
    // =====================================================================
    public function pdf($matricule)
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);

        $eleve = $this->getEleveDuCentre($db, $matDecoded, $codeCentre);
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève-maître introuvable dans votre centre.');
        }

        $res = $this->calculerResultats($db, $eleve, $matDecoded);

        $html = view('gestionnaire/gestionnaire_centre/eleves/releve_pdf', [
            'centre'          => [
                'NOMCENTRE' => $eleve['NOMCENTRE'] ?? ($currentUser['NOMCENTRE'] ?? 'Mon Centre'),
            ],
            'eleve'           => $eleve,
            'lignesResultats' => $res['lignesResultats'],
            'nbTotalEc'       => $res['nbTotalEc'],
            'nbNotesSaisies'  => $res['nbNotesSaisies'],
            'sommeCoeffs'     => $res['sommeCoeffs'],
            'sommePonderee'   => round($res['sommePonderee'], 2),
            'moyenneGenerale' => $res['moyenneGenerale'],
            'statutResultat'  => $res['statutResultat'],
        ]);

        $options = new \Dompdf\Options();
        $options->set('isRemoteEnabled', false);
        $options->set('defaultFont', 'DejaVu Sans');

        $dompdf = new \Dompdf\Dompdf($options);
        $dompdf->loadHtml($html, 'UTF-8');
        $dompdf->setPaper('A4', 'portrait');
        $dompdf->render();

        $safeMat = preg_replace('/[^A-Za-z0-9_-]+/', '_', $matDecoded);
        $filename = 'releve_notes_' . $safeMat . '_' . date('Ymd') . '.pdf';

        return $this->response
            ->setHeader('Content-Type', 'application/pdf')
            ->setHeader('Content-Disposition', 'attachment; filename="' . $filename . '"')
            ->setBody($dompdf->output());
    }

    // =====================================================================
    //  CRÉATION
    // =====================================================================
    public function create()
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        // Chaque classe contient EFFECTIF, CAPACITE_MAX et EST_PLEINE (utile pour griser les classes pleines dans la vue)
        $classes = $this->getClassesAvecSection($db, $codeCentre);
        $matriculeGenere = $this->genererMatriculeEleve($db);

        return view('gestionnaire/gestionnaire_centre/eleves/create', [
            'immutilisateur'  => $session->get('immutilisateur'),
            'nom'             => $session->get('nom'),
            'prenoms'         => $session->get('prenoms'),
            'centre'          => $centre,
            'classes'         => $classes,
            'matriculeGenere' => $matriculeGenere,
        ]);
    }

    public function store()
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $matricule   = trim((string) ($this->request->getPost('matriculeeleve') ?? ''));
        $codeClasse  = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $numCin      = preg_replace('/\D+/', '', (string) ($this->request->getPost('numcineleve') ?? ''));
        $nom         = trim((string) ($this->request->getPost('nomeleve') ?? ''));
        $prenoms     = trim((string) ($this->request->getPost('prenomeleve') ?? ''));
        $dateNais    = trim((string) ($this->request->getPost('datenaissance') ?? ''));
        $lieuNais    = trim((string) ($this->request->getPost('lieunaissance') ?? ''));
        $sexe        = trim((string) ($this->request->getPost('sexe') ?? ''));
        $nationalite = trim((string) ($this->request->getPost('nationalite') ?? ''));
        $bachelier   = $this->request->getPost('est_bachelier') ? 1 : 0;
        $adresse     = trim((string) ($this->request->getPost('adresseeleve') ?? ''));
        $telephone   = trim((string) ($this->request->getPost('telephoneeleve') ?? ''));

        $champsManquants = [];
        if ($codeClasse === '')  $champsManquants[] = "Classe d'affectation";
        if ($nom === '')         $champsManquants[] = 'Nom';
        if ($prenoms === '')     $champsManquants[] = 'Prénoms';
        if ($numCin === '')      $champsManquants[] = 'N° CIN';
        if ($dateNais === '')    $champsManquants[] = 'Date de naissance';
        if ($lieuNais === '')    $champsManquants[] = 'Lieu de naissance';
        if ($sexe === '')        $champsManquants[] = 'Sexe';
        if ($nationalite === '') $champsManquants[] = 'Nationalité';
        if ($adresse === '')     $champsManquants[] = 'Adresse';
        if ($telephone === '')   $champsManquants[] = 'Téléphone';

        if (!empty($champsManquants)) {
            return redirect()->back()->withInput()->with(
                'error',
                'Veuillez renseigner tous les champs obligatoires. Informations manquantes : ' . implode(', ', $champsManquants) . '.'
            );
        }

        $erreurAge = $this->verifierMajorite($dateNais);
        if ($erreurAge !== null) {
            return redirect()->back()->withInput()->with('error', $erreurAge);
        }

        if (strlen($numCin) !== 12) {
            return redirect()->back()->withInput()->with('error', 'Le numéro CIN doit comporter exactement 12 chiffres.');
        }

        if ($this->cinExisteDeja($db, $numCin)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro CIN est déjà attribué à une personne enregistrée.');
        }

        if ($this->telephoneExisteDeja($db, $telephone)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro de téléphone est déjà attribué à une autre personne.');
        }

        // ---- Transaction : verrouillage de la classe + contrôle de capacité + insertion ----
        // Le verrou (FOR UPDATE) empêche deux inscriptions simultanées de dépasser la capacité.
        $db->transStart();

        $erreurCapacite = $this->verifierCapaciteClasse($db, $codeClasse, $codeCentre);

        if ($erreurCapacite === null) {
            if (
                $matricule === '' ||
                strlen($matricule) > 10 ||
                $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matricule)->countAllResults() > 0
            ) {
                $matricule = $this->genererMatriculeEleve($db);
            }

            $data = [
                'MATRICULEELEVE' => $matricule,
                'CODECLASSE'     => $codeClasse,
                'NUMCINELEVE'    => $numCin,
                'NOMELEVE'       => $nom,
                'PRENOMELEVE'    => $prenoms,
                'DATENAISSANCE'  => $dateNais,
                'LIEUNAISSANCE'  => $lieuNais,
                'SEXE'           => $sexe,
                'NATIONALITE'    => $nationalite,
                'EST_BACHELIER'  => $bachelier,
                'ADRESSEELEVE'   => $adresse,
                'TELEPHONEELEVE' => $telephone,
                'STATUTEXAMEN'   => 'Autorisé',
                'STATUTFINAL'    => 'En cours',
                'CUMULABSENCE'   => 0.00,
            ];

            if ($db->fieldExists('ACTIF', 'ELEVEMAITRE')) {
                $data['ACTIF'] = 1;
            }

            $db->table('ELEVEMAITRE')->insert($data);
        }

        $db->transComplete();

        if ($erreurCapacite !== null) {
            return redirect()->back()->withInput()->with('error', $erreurCapacite);
        }

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', "Une erreur est survenue lors de l'enregistrement de l'élève.");
        }

        $this->enregistrerLog(
            $db,
            $actorIm,
            "Création de l'élève-maître : {$matricule} ({$nom} {$prenoms}) - CIN : {$numCin} - Classe : {$codeClasse}"
        );

        return redirect()->to('/centre/eleves')->with('success', 'Élève enregistré avec succès.');
    }

    // =====================================================================
    //  MODIFICATION
    // =====================================================================
    public function edit($matricule)
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        $matDecoded = urldecode((string) $matricule);

        // Filtré par centre : impossible d'ouvrir un élève d'un autre centre
        $eleve = $this->getEleveDuCentre($db, $matDecoded, $codeCentre);
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève introuvable dans votre centre.');
        }

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        $classes = $this->getClassesAvecSection($db, $codeCentre);

        return view('gestionnaire/gestionnaire_centre/eleves/edit', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom'),
            'prenoms'        => $session->get('prenoms'),
            'eleve'          => $eleve,
            'centre'         => $centre,
            'classes'        => $classes,
        ]);
    }

    public function update($matricule)
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;
        $matDecoded = urldecode((string) $matricule);

        // Filtré par centre : impossible de modifier un élève d'un autre centre
        $ancien = $this->getEleveDuCentre($db, $matDecoded, $codeCentre);
        if (!$ancien) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève introuvable dans votre centre.');
        }

        $codeClasse  = trim((string) ($this->request->getPost('codeclasse') ?? ''));
        $numCin      = preg_replace('/\D+/', '', (string) ($this->request->getPost('numcineleve') ?? ''));
        $nom         = trim((string) ($this->request->getPost('nomeleve') ?? ''));
        $prenoms     = trim((string) ($this->request->getPost('prenomeleve') ?? ''));
        $dateNais    = trim((string) ($this->request->getPost('datenaissance') ?? ''));
        $lieuNais    = trim((string) ($this->request->getPost('lieunaissance') ?? ''));
        $sexe        = trim((string) ($this->request->getPost('sexe') ?? ''));
        $nationalite = trim((string) ($this->request->getPost('nationalite') ?: 'Malagasy'));
        $bachelier   = $this->request->getPost('est_bachelier') ? 1 : 0;
        $adresse     = trim((string) ($this->request->getPost('adresseeleve') ?? ''));
        $telephone   = trim((string) ($this->request->getPost('telephoneeleve') ?? ''));
        $statutEx    = trim((string) ($this->request->getPost('statutexamen') ?? 'Autorisé'));
        $statutFin   = trim((string) ($this->request->getPost('statutfinal') ?? 'En cours'));

        if ($codeClasse === '' || $nom === '' || $prenoms === '') {
            return redirect()->back()->withInput()->with('error', 'La classe, le nom et les prénoms sont obligatoires.');
        }

        if ($dateNais !== '') {
            $erreurAge = $this->verifierMajorite($dateNais);
            if ($erreurAge !== null) {
                return redirect()->back()->withInput()->with('error', $erreurAge);
            }
        }

        if ($numCin === '' || strlen($numCin) !== 12) {
            return redirect()->back()->withInput()->with('error', 'Le numéro CIN doit comporter exactement 12 chiffres.');
        }

        if ($this->cinExisteDeja($db, $numCin, $matDecoded)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro CIN est déjà attribué à une autre personne.');
        }

        if ($telephone !== '' && $this->telephoneExisteDeja($db, $telephone, $matDecoded)) {
            return redirect()->back()->withInput()->with('error', 'Ce numéro de téléphone est déjà attribué à une autre personne.');
        }

        $data = [
            'CODECLASSE'     => $codeClasse,
            'NUMCINELEVE'    => $numCin,
            'NOMELEVE'       => $nom,
            'PRENOMELEVE'    => $prenoms,
            'DATENAISSANCE'  => $dateNais ?: null,
            'LIEUNAISSANCE'  => $lieuNais,
            'SEXE'           => $sexe,
            'NATIONALITE'    => $nationalite,
            'EST_BACHELIER'  => $bachelier,
            'ADRESSEELEVE'   => $adresse,
            'TELEPHONEELEVE' => $telephone,
            'STATUTEXAMEN'   => $statutEx,
            'STATUTFINAL'    => $statutFin,
        ];

        $changementClasse = ((string) ($ancien['CODECLASSE'] ?? '')) !== $codeClasse;
        $erreurCapacite = null;

        $db->transStart();

        // On ne contrôle la capacité que si l'élève change de classe
        // (sinon on bloquerait la modification d'élèves déjà dans une classe pleine).
        if ($changementClasse) {
            $erreurCapacite = $this->verifierCapaciteClasse($db, $codeClasse, $codeCentre, $matDecoded);
        }

        if ($erreurCapacite === null) {
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update($data);
        }

        $db->transComplete();

        if ($erreurCapacite !== null) {
            return redirect()->back()->withInput()->with('error', $erreurCapacite);
        }

        if ($db->transStatus() === false) {
            return redirect()->back()->withInput()->with('error', 'Une erreur est survenue lors de la mise à jour.');
        }

        $this->enregistrerLog($db, $actorIm, "Modification de l'élève-maître : {$matDecoded} ({$nom} {$prenoms})");

        return redirect()->to('/centre/eleves')->with('success', 'Informations de l\'élève mises à jour avec succès.');
    }

    // =====================================================================
    //  ACTIVATION / DÉSACTIVATION
    // =====================================================================
    public function toggleStatus($matricule)
    {
        if (!$this->estConnecte()) {
            return redirect()->to('/login');
        }

        $session = session();
        $db = \Config\Database::connect();
        $actorIm = (string) ($session->get('immutilisateur') ?? '');
        $currentUser = $this->getCurrentUser();
        $codeCentre = $currentUser['CODECENTRE'] ?? null;
        $matDecoded = urldecode((string) $matricule);

        // Filtré par centre
        $eleve = $this->getEleveDuCentre($db, $matDecoded, $codeCentre);
        if (!$eleve) {
            return redirect()->to('/centre/eleves')->with('error', 'Élève introuvable dans votre centre.');
        }

        $nomComplet = trim(($eleve['NOMELEVE'] ?? '') . ' ' . ($eleve['PRENOMELEVE'] ?? ''));

        if ($db->fieldExists('ACTIF', 'ELEVEMAITRE')) {
            $nouvelEtat = ((int) ($eleve['ACTIF'] ?? 1)) === 1 ? 0 : 1;
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update(['ACTIF' => $nouvelEtat]);
            $libelleAction = $nouvelEtat === 1 ? 'Activation' : 'Désactivation';
            $messageFlash  = $nouvelEtat === 1
                ? "L'élève {$nomComplet} ({$matDecoded}) a été activé."
                : "L'élève {$nomComplet} ({$matDecoded}) a été désactivé.";
        } else {
            $estActif = ($eleve['STATUTEXAMEN'] ?? 'Autorisé') !== 'Disqualifié';
            $nouveauStatut = $estActif ? 'Disqualifié' : 'Autorisé';
            $db->table('ELEVEMAITRE')->where('MATRICULEELEVE', $matDecoded)->update(['STATUTEXAMEN' => $nouveauStatut]);
            $libelleAction = $estActif ? 'Désactivation' : 'Activation';
            $messageFlash  = $estActif
                ? "L'élève {$nomComplet} ({$matDecoded}) a été désactivé."
                : "L'élève {$nomComplet} ({$matDecoded}) a été activé.";
        }

        $this->enregistrerLog(
            $db,
            $actorIm,
            "{$libelleAction} de l'élève-maître : {$matDecoded} ({$nomComplet})"
        );

        return redirect()->to('/centre/eleves')->with('success', $messageFlash);
    }

    // =====================================================================
    //  MÉTHODES PRIVÉES
    // =====================================================================

    private function estConnecte(): bool
    {
        return (bool) session()->get('logged_in');
    }

    private function getCurrentUser(): array
    {
        $userModel = new UtilisateurModel();
        return $userModel->find(session()->get('immutilisateur')) ?? [];
    }

    /**
     * Récupère un élève (avec classe, section, centre) en s'assurant qu'il appartient au centre du gestionnaire.
     */
    private function getEleveDuCentre($db, string $matricule, $codeCentre): ?array
    {
        $builder = $db->table('ELEVEMAITRE');
        $builder->select('ELEVEMAITRE.*, CLASSE.NOMCLASSE, CLASSE.CODESECTION, SECTION.NOMSECTION, CENTRE.NOMCENTRE');
        $builder->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE', 'left');
        $builder->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = CLASSE.CODECENTRE', 'left');
        $builder->where('ELEVEMAITRE.MATRICULEELEVE', $matricule);

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        return $builder->get()->getRowArray() ?: null;
    }

    /**
     * Calcule les lignes de résultats, la moyenne et le statut d'un élève.
     * (Auparavant dupliqué dans notes() et pdf().)
     */
    private function calculerResultats($db, array $eleve, string $matricule): array
    {
        $codeSection = $eleve['CODESECTION'] ?? null;
        $ecs = [];
        if (!empty($codeSection)) {
            $ecs = $db->table('ELEMCONST')
                ->select('ELEMCONST.*')
                ->join('SUIVRE', 'SUIVRE.CODEEC = ELEMCONST.CODEEC', 'inner')
                ->where('SUIVRE.CODESECTION', $codeSection)
                ->orderBy('ELEMCONST.NOMEC', 'ASC')
                ->get()
                ->getResultArray();
        }

        $notesRows = $db->table('AVOIRNOTE')
            ->select('CODEEC, VALEURNOTE')
            ->where('MATRICULEELEVE', $matricule)
            ->get()
            ->getResultArray();

        $notesParEc = [];
        foreach ($notesRows as $nr) {
            $notesParEc[(string) $nr['CODEEC']] = $nr['VALEURNOTE'];
        }

        $lignesResultats = [];
        $toutesNotesSaisies = !empty($ecs);
        $sommePonderee = 0.0;
        $sommeCoeffs = 0.0;
        $nbNotesSaisies = 0;

        foreach ($ecs as $ec) {
            $codeEc = (string) ($ec['CODEEC'] ?? '');
            $nomEc = (string) ($ec['NOMEC'] ?? $codeEc);

            $coeff = 1.0;
            foreach (['COEFFICIENT', 'COEFF', 'COEF', 'POIDS'] as $colCoeff) {
                if (isset($ec[$colCoeff]) && is_numeric($ec[$colCoeff]) && (float) $ec[$colCoeff] > 0) {
                    $coeff = (float) $ec[$colCoeff];
                    break;
                }
            }

            $hasNote = isset($notesParEc[$codeEc]) && $notesParEc[$codeEc] !== null && $notesParEc[$codeEc] !== '';
            $noteVal = $hasNote ? round((float) $notesParEc[$codeEc], 2) : null;

            if ($hasNote) {
                $nbNotesSaisies++;
                $sommePonderee += ($noteVal * $coeff);
                $sommeCoeffs += $coeff;
            } else {
                $toutesNotesSaisies = false;
            }

            $lignesResultats[] = [
                'codeec'        => $codeEc,
                'nomec'         => $nomEc,
                'coefficient'   => $coeff,
                'note'          => $noteVal,
                'note_ponderee' => $hasNote ? round($noteVal * $coeff, 2) : null,
            ];
        }

        $moyenneGenerale = ($toutesNotesSaisies && $sommeCoeffs > 0)
            ? round($sommePonderee / $sommeCoeffs, 2)
            : null;

        $statutResultat = 'En cours';
        if ($toutesNotesSaisies && $moyenneGenerale !== null) {
            $statutResultat = $moyenneGenerale >= 10.0 ? 'Admis' : 'Non Admis';
        }

        return [
            'lignesResultats' => $lignesResultats,
            'nbTotalEc'       => count($ecs),
            'nbNotesSaisies'  => $nbNotesSaisies,
            'toutesSaisies'   => $toutesNotesSaisies,
            'sommeCoeffs'     => $sommeCoeffs,
            'sommePonderee'   => $sommePonderee,
            'moyenneGenerale' => $moyenneGenerale,
            'statutResultat'  => $statutResultat,
        ];
    }

    /**
     * Vérifie que la personne a au moins 18 ans. Retourne un message d'erreur ou null.
     */
    private function verifierMajorite(string $dateNaissance): ?string
    {
        try {
            $birthDate = new \DateTime($dateNaissance);
        } catch (\Exception $e) {
            return 'La date de naissance est invalide.';
        }

        $today = new \DateTime('today');
        if ($birthDate > $today) {
            return 'La date de naissance ne peut pas être dans le futur.';
        }

        if ($birthDate->diff($today)->y < 18) {
            return "L'élève doit avoir au moins 18 ans pour être enregistré.";
        }

        return null;
    }

    /**
     * Retourne la capacité maximale d'une classe (0 = aucune limite définie).
     */
    private function getCapaciteMax(array $classe): int
    {
        foreach (self::COLONNES_CAPACITE as $col) {
            if (isset($classe[$col]) && is_numeric($classe[$col])) {
                return (int) $classe[$col];
            }
        }
        return 0;
    }

    /**
     * Vérifie qu'une classe existe dans le centre et qu'elle n'est pas pleine.
     * Retourne un message d'erreur, ou null si l'affectation est possible.
     *
     * IMPORTANT : à appeler à l'intérieur d'une transaction ($db->transStart()),
     * car la ligne de la classe est verrouillée (FOR UPDATE) pour éviter qu'deux inscriptions
     * simultanées ne dépassent la capacité.
     *
     * @param string|null $excludeMatricule élève à ne pas compter (cas d'une modification)
     */
    private function verifierCapaciteClasse($db, string $codeClasse, $codeCentre, ?string $excludeMatricule = null): ?string
    {
        // Verrouille la ligne de la classe jusqu'à la fin de la transaction
        $db->query('SELECT CODECLASSE FROM CLASSE WHERE CODECLASSE = ? FOR UPDATE', [$codeClasse]);

        $builder = $db->table('CLASSE')->where('CODECLASSE', $codeClasse);
        if ($codeCentre) {
            // Empêche aussi d'affecter un élève à une classe d'un autre centre
            $builder->where('CODECENTRE', $codeCentre);
        }
        $classe = $builder->get()->getRowArray();

        if (!$classe) {
            return 'Classe introuvable dans votre centre.';
        }

        $capaciteMax = $this->getCapaciteMax($classe);
        if ($capaciteMax <= 0) {
            return null; // aucune limite définie pour cette classe
        }

        $q = $db->table('ELEVEMAITRE')->where('CODECLASSE', $codeClasse);
        if ($excludeMatricule !== null) {
            $q->where('MATRICULEELEVE !=', $excludeMatricule);
        }
        $effectif = $q->countAllResults();

        if ($effectif >= $capaciteMax) {
            $nomClasse = $classe['NOMCLASSE'] ?? $codeClasse;
            return "La classe {$nomClasse} a atteint sa capacité maximale ({$effectif}/{$capaciteMax}). Impossible d'y affecter un élève supplémentaire.";
        }

        return null;
    }

    private function genererMatriculeEleve($db): string
    {
        $prefixe = 'E' . date('y');

        $existants = $db->table('ELEVEMAITRE')
            ->select('MATRICULEELEVE')
            ->like('MATRICULEELEVE', $prefixe, 'after')
            ->get()
            ->getResultArray();

        $maxNum = 0;
        foreach ($existants as $row) {
            $mat = (string) ($row['MATRICULEELEVE'] ?? '');
            if (str_starts_with($mat, $prefixe)) {
                $suffixe = substr($mat, strlen($prefixe));
                if (ctype_digit($suffixe)) {
                    $num = (int) $suffixe;
                    if ($num > $maxNum) {
                        $maxNum = $num;
                    }
                }
            }
        }

        do {
            $maxNum++;
            $candidat = substr($prefixe . str_pad((string) $maxNum, 4, '0', STR_PAD_LEFT), 0, 10);
            $existe = $db->table('ELEVEMAITRE')
                ->where('MATRICULEELEVE', $candidat)
                ->countAllResults() > 0;
        } while ($existe);

        return $candidat;
    }

    /**
     * Liste des classes du centre, avec le nom de section, l'effectif actuel,
     * la capacité maximale et un indicateur EST_PLEINE (pour la vue).
     */
    private function getClassesAvecSection($db, $codeCentre): array
    {
        $builder = $db->table('CLASSE')
            ->select('CLASSE.*, SECTION.NOMSECTION, '
                . '(SELECT COUNT(*) FROM ELEVEMAITRE EM WHERE EM.CODECLASSE = CLASSE.CODECLASSE) AS EFFECTIF')
            ->join('SECTION', 'SECTION.CODESECTION = CLASSE.CODESECTION', 'left');

        if ($codeCentre) {
            $builder->where('CLASSE.CODECENTRE', $codeCentre);
        }

        $classes = $builder->orderBy('CLASSE.NOMCLASSE', 'ASC')->get()->getResultArray();

        foreach ($classes as &$classe) {
            $capacite = $this->getCapaciteMax($classe);
            $classe['CAPACITE_MAX'] = $capacite;
            $classe['EST_PLEINE']   = $capacite > 0 && (int) $classe['EFFECTIF'] >= $capacite;
        }
        unset($classe);

        return $classes;
    }

    private function cinExisteDeja($db, string $numCin, ?string $excludeMatricule = null): bool
    {
        $cleanCin = preg_replace('/\D+/', '', $numCin);
        if ($cleanCin === '') {
            return false;
        }

        $builderEleve = $db->table('ELEVEMAITRE')
            ->where("REPLACE(NUMCINELEVE, ' ', '')", $cleanCin);
        if ($excludeMatricule !== null) {
            $builderEleve->where('MATRICULEELEVE !=', $excludeMatricule);
        }
        if ($builderEleve->countAllResults() > 0) {
            return true;
        }

        if ($db->tableExists('FORMATEUR') && $db->fieldExists('NUMCINFORM', 'FORMATEUR')) {
            $existeForm = $db->table('FORMATEUR')
                ->where("REPLACE(NUMCINFORM, ' ', '')", $cleanCin)
                ->countAllResults() > 0;
            if ($existeForm) {
                return true;
            }
        }

        return false;
    }

    private function telephoneExisteDeja($db, string $telephone, ?string $excludeMatricule = null): bool
    {
        $cleanTel = preg_replace('/[\s\.\-\(\)]+/', '', trim($telephone));
        if ($cleanTel === '') {
            return false;
        }

        $builderEleve = $db->table('ELEVEMAITRE')
            ->where("REPLACE(REPLACE(REPLACE(TELEPHONEELEVE, ' ', ''), '-', ''), '.', '')", $cleanTel);
        if ($excludeMatricule !== null) {
            $builderEleve->where('MATRICULEELEVE !=', $excludeMatricule);
        }
        if ($builderEleve->countAllResults() > 0) {
            return true;
        }

        if ($db->tableExists('FORMATEUR') && $db->fieldExists('TELEPHONEFORM', 'FORMATEUR')) {
            $existeForm = $db->table('FORMATEUR')
                ->where("REPLACE(REPLACE(REPLACE(TELEPHONEFORM, ' ', ''), '-', ''), '.', '')", $cleanTel)
                ->countAllResults() > 0;
            if ($existeForm) {
                return true;
            }
        }

        return false;
    }

    private function enregistrerLog($db, string $immUtilisateur, string $action): void
    {
        if ($immUtilisateur === '' || trim($action) === '') {
            return;
        }

        if (function_exists('enregistrer_log')) {
            enregistrer_log($immUtilisateur, trim($action));
            return;
        }

        if (function_exists('log_audit')) {
            log_audit(trim($action), $immUtilisateur);
            return;
        }

        if ($db->tableExists('AUDIT_LOG')) {
            $db->table('AUDIT_LOG')->insert([
                'IMMUTILISATEUR' => $immUtilisateur,
                'ACTION'         => trim($action),
                'DATEACTION'     => date('Y-m-d H:i:s'),
            ]);
        }
    }
}