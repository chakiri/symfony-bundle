<?php

namespace YassirChakiri\RechercheEntreprisesBundle\Client;

use YassirChakiri\RechercheEntreprisesBundle\Model\Entreprise;
use YassirChakiri\RechercheEntreprisesBundle\Model\SearchResult;

interface EntrepriseSearchClientInterface
{
    public function search(
        string $query,
        int $page = 1,
        int $perPage = 10,
        array $filters = []
    ): SearchResult;

    public function findBySiren(string $siren): ?Entreprise;

    public function searchByCodePostal(
        string $codePostal,
        int $page = 1,
        int $perPage = 10
    ): SearchResult;
}
