<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;
use App\Models\UtilisateurModel;

class FormateursController extends BaseController
{
    public function index()
    {
        $session = session();
        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $userModel = new UtilisateurModel();
        $currentUser = $userModel->find($session->get('immutilisateur'));
        $codeCentre = $currentUser['CODECENTRE'] ?? $session->get('codecentre') ?? null;

        $db = \Config\Database::connect();
        $search = trim((string) ($this->request->getGet('search') ?? ''));

        $builder = $db->table('FORMATEUR');
        $builder->select('FORMATEUR.*, CENTRE.NOMCENTRE, PERMANENT.IMMFORMATEUR, VACATAIRE.CODEVAC');
        $builder->join('CENTRE', 'CENTRE.CODECENTRE = FORMATEUR.CODECENTRE', 'left');
        $builder->join('PERMANENT', 'PERMANENT.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left');
        $builder->join('VACATAIRE', 'VACATAIRE.NUMCINFORM = FORMATEUR.NUMCINFORM', 'left');

        // Restriction stricte au centre du responsable connecté
        if ($codeCentre) {
            $builder->where('FORMATEUR.CODECENTRE', $codeCentre);
        }

        // Recherche multicritère
        if (! empty($search)) {
            $builder->groupStart()
                ->like('FORMATEUR.NUMCINFORM', $search)
                ->orLike('FORMATEUR.NOMFORMATEUR', $search)
                ->orLike('FORMATEUR.PRENOMFORMATEUR', $search)
                ->orLike('FORMATEUR.CONTACTFORMATEUR', $search)
                ->orLike('PERMANENT.IMMFORMATEUR', $search)
                ->orLike('VACATAIRE.CODEVAC', $search)
                ->orLike("CONCAT(FORMATEUR.NOMFORMATEUR, ' ', FORMATEUR.PRENOMFORMATEUR)", $search)
                ->orLike("CONCAT(FORMATEUR.PRENOMFORMATEUR, ' ', FORMATEUR.NOMFORMATEUR)", $search)
                ->groupEnd();
        }

        $builder->orderBy('FORMATEUR.NUMCINFORM', 'DESC');
        $formateurs = $builder->get()->getResultArray();

        $centre = $codeCentre
            ? $db->table('CENTRE')->where('CODECENTRE', $codeCentre)->get()->getRowArray()
            : null;

        return view('responsable_centre/formateurs/index', [
            'immutilisateur' => $session->get('immutilisateur'),
            'nom'            => $session->get('nom') ?? '',
            'prenoms'        => $session->get('prenoms') ?? '',
            'formateurs'     => $formateurs,
            'centre'         => $centre,
            'search'         => $search,
        ]);
    }
}