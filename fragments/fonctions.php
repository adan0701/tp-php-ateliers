<?php

function calculerPlacesRestantes($capacite, $inscrits)
{
    return $capacite - $inscrits;
}

function obtenirStatut($placesRestantes)
{
    if ($placesRestantes === 0) {
        return 'Complet';
    } elseif ($placesRestantes === 1 || $placesRestantes === 2) {
        return 'Dernières places';
    } else {
        return 'Disponible';
    }
}

function rechercherAtelier($ateliers, $identifiant)
{
    foreach ($ateliers as $atelier) {
        if ($atelier['id'] === $identifiant) {
            return $atelier;
        }
    }

    return null;
}
