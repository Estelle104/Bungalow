<?php

declare(strict_types=1);

namespace Bungalows\Models;

use Bungalows\Dates;

final class TarifModel
{
    public const HAUTE = 150;
    public const MOYENNE = 120;
    public const BASSE = 100;
    public const TAXE_PAR_ADULTE_NUIT = 2000;

    /** R5 : coefficient de saison d'une nuit. On compare "MM-JJ" comme des textes. */
    public static function coefSaison(string $nuit): int
    {
        $md = substr($nuit, 5);

        if (($md >= '07-15' && $md <= '09-15') || $md >= '12-15' || $md <= '01-05') {
            return self::HAUTE;
        }
        if (($md >= '05-01' && $md <= '07-14') || ($md >= '09-16' && $md <= '11-30')) {
            return self::MOYENNE;
        }
        return self::BASSE;
    }

    public static function estHauteSaison(string $nuit): bool
    {
        return self::coefSaison($nuit) === self::HAUTE;
    }

    /** Au moins une nuit  de haute saison  */
    public static function aUneNuitHauteSaison(array $nuits): bool
    {
        foreach ($nuits as $nuit) {
            if (self::estHauteSaison($nuit)) {
                return true;
            }
        }
        return false;
    }

    /** R6 : vendredi (5) et samedi (6) majorés de 20 %. */
    public static function coefWeekend(string $nuit): int
    {
        $jour = (int) Dates::lire($nuit)->format('N');
        return ($jour === 5 || $jour === 6) ? 120 : 100;
    }

    /** R6 : base × saison% × week-end% / 10 000, arrondi à l'ariary (0,5 vers le haut). */
    public static function prixNuit(int $prixBase, string $nuit): int
    {
        $produit = $prixBase * self::coefSaison($nuit) * self::coefWeekend($nuit);
        return intdiv($produit + 5000, 10000);
    }

    /** Détail pour la page : liste de paires [nuit, prix]. */
    public static function detailNuits(int $prixBase, array $nuits): array
    {
        $detail = [];
        foreach ($nuits as $nuit) {
            $detail[] = [$nuit, self::prixNuit($prixBase, $nuit)];
        }
        return $detail;
    }

    public static function sousTotal(int $prixBase, array $nuits): int
    {
        $somme = 0;
        foreach ($nuits as $nuit) {
            $somme += self::prixNuit($prixBase, $nuit);
        }
        return $somme;
    }

    /** R7 : 5 nuits si une nuit du 24/12 au 01/01, sinon 3 si haute saison, sinon 1. */
    public static function sejourMinimal(array $nuits): int
    {
        foreach ($nuits as $nuit) {
            $md = substr($nuit, 5);
            if ($md >= '12-24' || $md <= '01-01') {
                return 5;
            }
        }
        return self::aUneNuitHauteSaison($nuits) ? 3 : 1;
    }

    /** Texte de refus, ou null si le séjour est assez long. */
    public static function refusSejourMinimal(array $nuits): ?string
    {
        $min = self::sejourMinimal($nuits);
        if (count($nuits) < $min) {
            return "Séjour minimal : $min nuits (vous en demandez " . count($nuits) . ').';
        }
        return null;
    }

    /** R11 : taxe de séjour sur les 7 premières nuits uniquement. */
    public static function calculerTaxeSejour(int $adultes, int $nombreNuits): int
    {
        $nuitsTaxees = min(max($nombreNuits, 0), 7);

        return self::TAXE_PAR_ADULTE_NUIT * max($adultes, 0) * $nuitsTaxees;
    }

    /** R12 : acompte de 30 %, arrondi au millier supérieur. */
    public static function calculerAcompte(
        int $net,
        string $arrivee,
        string $jour
    ): int {
        $net = max($net, 0);
        $joursAvantArrivee = Dates::ecartJours($jour, $arrivee);

        if ($joursAvantArrivee < 7) {
            return $net;
        }

        return intdiv($net * 3 + 9999, 10000) * 1000;
    }

    public static function pourcentagePenalite(int $joursAvant, bool $hauteSaison): int
    {
        $facteur = $hauteSaison ? 2 : 1;

        if ($joursAvant >= 14 * $facteur) {
            return 0;
        }
        if ($joursAvant >= 7 * $facteur) {
            return 30;
        }
        if ($joursAvant >= 2 * $facteur) {
            return 70;
        }
        return 100;
    }

    /** R13 : pénalité = net × pourcentage / 100, arrondie à l'ariary (0,5 vers le haut). */
    public static function penalite(int $net, int $pourcentage): int
    {
        return intdiv($net * $pourcentage + 50, 100);
    }

    /** R13 : ce qu'on rend au client et ce qu'il doit encore. */
    public static function soldeAnnulation(int $penalite, int $verse): array
    {
        return [
            'remboursement' => max(0, $verse - $penalite),
            'reste_du' => max(0, $penalite - $verse),
        ];
    }
}
