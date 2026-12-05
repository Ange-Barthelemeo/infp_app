<?php

namespace App\Controllers\Centre;

use App\Controllers\BaseController;

class FormateursController extends BaseController
{
    public function index()
    {
        $session = session();

        if (! $session->get('logged_in')) {
            return redirect()->to('/login');
        }

        $codeCentre = $session->get('codecentre');
        $db = \Config\Database::connect();

        // Récupération des infos du centre
        $centre = null;
        if (! empty($codeCentre)) {
            $centre = $db->table('centre')
                ->where('CODECENTRE', $codeCentre)
                ->get()
                ->getRowArray();
        }

        // Récupération des formateurs affectés au centre (lecture seule)
        $builder = $db->table('formateur f')
            ->select('f.*, c.NOMCENTRE')
            ->join('centre c', 'c.CODECENTRE = f.CODECENTRE', 'left');

        if (! empty($codeCentre)) {
            $builder->where('f.CODECENTRE', $codeCentre);
        }

        $formateurs = $builder
            ->orderBy('f.NOMFORMATEUR', 'ASC')
            ->orderBy('f.PRENOMFORMATEUR', 'ASC')
            ->get()
            ->getResultArray();

        return view('responsable_centre/formateurs/index', [
            'nom'            => $session->get('nom') ?? '',
            'prenoms'        => $session->get('prenoms') ?? '',
            'immutilisateur' => $session->get('immutilisateur') ?? '',
            'centre'         => $centre,
            'formateurs'     => $formateurs,
            'search'         => (string) ($this->request->getGet('search') ?? ''),
        ]);
    }
}