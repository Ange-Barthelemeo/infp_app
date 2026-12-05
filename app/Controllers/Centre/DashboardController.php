<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class DashboardController extends BaseController
{
    public function index()
    {
        $session = session();
        if (!$session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? null;

        $db = \Config\Database::connect();
        
        // 1. Récupérer les informations du centre
        $centre = $codeCentre ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray() : null;

        $totalEleves = 0;
        $totalClasses = 0;
        $totalAdmis = 0;
        $totalNonAdmis = 0;
        $totalFormateurs=0;
        $repartitionClasses = [];

        if ($codeCentre) {
            // 2. Total des classes du centre
            $totalClasses = $db->table('CLASSE')->where('CODECENTRE', $codeCentre)->countAllResults();

            // 3. Total des élèves-maîtres du centre (via jointure avec CLASSE)
            $totalEleves = $db->table('ELEVEMAITRE')
                ->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE')
                ->where('CLASSE.CODECENTRE', $codeCentre)
                ->countAllResults();

            // 4. Total des élèves admis (STATUTFINAL = 'Admis')
            $totalAdmis = $db->table('ELEVEMAITRE')
                ->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE')
                ->where('CLASSE.CODECENTRE', $codeCentre)
                ->where('ELEVEMAITRE.STATUTFINAL', 'Admis')
                ->countAllResults();

            $totalFormateurs = $db->table('FORMATEUR')
                ->where('CODECENTRE', $codeCentre)
                ->countAllResults();

            $totalNonAdmis = $totalEleves - $totalAdmis;

            // 5. Répartition des élèves par classe pour ce centre
            $repartitionClasses = $db->table('ELEVEMAITRE')
                ->select('CLASSE.NOMCLASSE, COUNT(ELEVEMAITRE.MATRICULEELEVE) as total')
                ->join('CLASSE', 'CLASSE.CODECLASSE = ELEVEMAITRE.CODECLASSE')
                ->where('CLASSE.CODECENTRE', $codeCentre)
                ->groupBy('ELEVEMAITRE.CODECLASSE')
                ->get()
                ->getResultArray();
        }

        $data = [
            'immutilisateur'     => $session->get('immutilisateur'),
            'nom'                => $session->get('nom'),
            'prenoms'            => $session->get('prenoms'),
            'centre'             => $centre,
            'totalEleves'        => $totalEleves,
            'totalFormateurs'    => $totalFormateurs,
            'totalClasses'       => $totalClasses,
            'totalAdmis'         => $totalAdmis,
            'totalNonAdmis'      => $totalNonAdmis,
            'repartitionClasses' => $repartitionClasses
        ];

        return view('responsable_centre/dashboard', $data);
    }
}