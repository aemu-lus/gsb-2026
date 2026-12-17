<?php

namespace App\Models;

use CodeIgniter\Model;
use App\Libraries\Gsb_lib;
use DateTime;

class GsbModel extends Model
{
    /** Préfixe ajouté au libellé d'un frais hors forfait refusé par le comptable */
    public const PREFIXE_REFUS = 'REFUSÉ : ';

    /** Taille maximale du champ libelle de la table lignefraishorsforfait */
    public const TAILLE_MAX_LIBELLE = 30;

    /** Retourne les informations d'un utilisateur 
     * 
     * @param string $login Le login de l'utilisateur
     * @param string $mdp Le mot de passe de l'utilisateur
     * 
     * @return array|null Les informations de l'utilisateur ou null si non trouvé
    */
    public function get_infos_utilisateur(string $login, string $mdp)
    {
        return $this->db->table('utilisateur')
            ->select('utilisateur.idUtilisateur, utilisateur.nom, utilisateur.prenom, utilisateur.login, utilisateur.dateModifMdp, role.idRole, role.libelle')
            ->join('role', 'utilisateur.idRole = role.idRole')
            ->where('login', $login)
            ->where('mdp', $mdp)
            ->get()
            ->getRowArray();
    }

    /** Retourne les détails d'un utilisateur 
     * 
     * @param string $id L'identifiant de l'utilisateur
     * 
     * @return array|null Les détails de l'utilisateur ou null si non trouvé
    */
    public function get_detail_utilisateur(string $id)
    {
        return $this->db->table('utilisateur')
            ->select('idUtilisateur, nom, prenom, login, mdp')
            ->where('idUtilisateur', $id)
            ->get()
            ->getRowArray();
    }

    /** Mois disponibles pour un visiteur 
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * 
     * @return array Les mois disponibles
    */
    public function get_les_mois_disponibles(string $idVisiteur)
    {
        return $this->db->table('fichefrais')
            ->select('CONCAT(annee,mois) AS "anneemois", annee, mois')
            ->where('idVisiteur', $idVisiteur)
            ->orderBy('annee', 'DESC')
            ->orderBy('mois', 'DESC')
            ->get()
            ->getResultArray();
    }

    /** Id fiche de frais pour une année et un mois 
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * @param float $annee L'année
     * @param float $mois Le mois
     * 
     * @return array|null Les informations de la fiche de frais ou null si non trouvé
    */
    public function get_id_ficheFrais(string $idVisiteur, float $annee, float $mois)
    {
        return $this->db->table('fichefrais')
            ->select('fichefrais.idFiche, fichefrais.idEtat')
            ->where('fichefrais.idVisiteur', $idVisiteur)
            ->where('fichefrais.annee', $annee)
            ->where('fichefrais.mois', $mois)
            ->get()
            ->getRowArray();
    }
    /** Infos fiche de frais pour un mois 
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * 
     * @return array|null Les informations de la fiche de frais ou null si non trouvé
    */
    public function get_les_infos_ficheFrais(int $idFiche)
    {
        return $this->db->table('fichefrais')
            ->select('fichefrais.idFiche, fichefrais.idVisiteur, fichefrais.annee, fichefrais.mois, fichefrais.idEtat, fichefrais.dateModif, fichefrais.nbJustificatifs, fichefrais.montantValide, etatfrais.libelle')
            ->join('etatfrais', 'fichefrais.idEtat = etatfrais.idetat')
            ->where('fichefrais.idFiche', $idFiche)
            ->get()
            ->getRowArray();
    }
    
    /** Retourne les informations des fiches de frais selon leur état 
     * 
     * @param string $idEtat L'identifiant de l'état des fiches de frais
     * 
     * @return array Les informations des fiches de frais correspondant à l'état donné
    */
    public function get_les_infos_by_etat(string $idEtat): array
    {
        return $this->db->table('fichefrais')
            ->select([
                'fichefrais.idFiche',
                'fichefrais.idEtat',
                'fichefrais.mois',
                'fichefrais.annee',
                'fichefrais.montantValide',
                'fichefrais.dateModif',
                'utilisateur.idUtilisateur',
                'utilisateur.nom',
                'utilisateur.prenom',
                'CONCAT(utilisateur.prenom, " ", utilisateur.nom) AS nomComplet',
            ])
            ->join('utilisateur', 'fichefrais.idVisiteur = utilisateur.idUtilisateur')
            ->where('fichefrais.idEtat', $idEtat)
            ->orderBy('fichefrais.annee', 'ASC')
            ->orderBy('fichefrais.mois', 'ASC')
            ->orderBy('utilisateur.nom', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Frais forfait pour un mois
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * 
     * @return array Les informations des frais forfait pour le mois donné
     */
    public function get_les_frais_forfait(int $idFiche)
    {
        return $this->db->table('lignefraisforfait')
            ->select('fraisforfait.idfraisforfait, fraisforfait.libelle, lignefraisforfait.quantite')
            ->join('fraisforfait', 'fraisforfait.idfraisforfait = lignefraisforfait.idFraisForfait')
            ->where('lignefraisforfait.idFiche', $idFiche)
            ->orderBy('lignefraisforfait.idFraisForfait', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Frais hors forfait pour un mois 
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * 
     * @return array Les informations des frais hors forfait pour le mois donné
    */
    public function get_les_frais_hors_forfait(int $idFiche)
    {
        return $this->db->table('lignefraishorsforfait')
            ->where('idFiche', $idFiche)
            ->get()
            ->getResultArray();
    }

    /** Vérifie si premier frais du mois 
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * @param float $annee L'année
     * @param float $mois Le mois
     * 
     * @return bool True si c'est le premier frais du mois, false sinon
    */
    public function est_premier_frais_mois(string $idVisiteur, float $annee, float $mois)
    {
        $row = $this->db->table('fichefrais')
            ->select('count(*) AS nblignesfrais')
            ->where('idVisiteur', $idVisiteur)
            ->where('annee', $annee)
            ->where('mois', $mois)
            ->get()
            ->getRowArray();
        return (int) $row['nblignesfrais'] === 0;
    }

    /** Dernier mois saisi 
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * 
     * @return string Le dernier mois saisi au format "YYYYMM"
    */
    public function dernier_mois_saisi(string $idVisiteur)
    {
        $row = $this->db->table('fichefrais')
            ->select('max(CONCAT(annee,mois)) AS dernierAnneeMois')
            ->where('idVisiteur', $idVisiteur)
            ->get()
            ->getRowArray();
        return $row['dernierAnneeMois'];
    }

    /** Tous les id de frais forfait 
     * 
     * @return array Les identifiants des frais forfait
    */
    public function get_les_id_frais_forfait()
    {
        return $this->db->table('fraisforfait')
            ->select('idfraisforfait')
            ->orderBy('idfraisforfait')
            ->get()
            ->getResultArray();
    }

    /** Crée nouvelles lignes de frais
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * @param float $annee L'année
     * @param float $mois Le mois
     * 
     * @return bool True si les lignes ont été créées avec succès, false sinon
     */
    public function cree_nouvelles_lignes_frais(string $idVisiteur, float $annee, float $mois)
    {
        $dernierMois = $this->dernier_mois_saisi($idVisiteur);
        $gsb_lib = new Gsb_lib();
        $num_annee = $gsb_lib->get_annee_from_anneemois($dernierMois);
        $num_mois = $gsb_lib->get_mois_from_anneemois($dernierMois);

        $laDerniereFiche = $this->get_id_ficheFrais($idVisiteur, $num_annee, $num_mois);

        if ($laDerniereFiche != null && $laDerniereFiche['idEtat'] == 'CR') {
            $idDerniereFiche = $laDerniereFiche['idFiche'];
            $this->maj_etat_fiche_frais($idDerniereFiche, 'CL');
        }

        $resultat = $this->db->table('fichefrais')->insert([
            'idVisiteur' => $idVisiteur,
            'annee' => $annee,
            'mois' => $mois,
            'nbJustificatifs' => 0,
            'montantValide' => 0,
            'dateModif' => date('Y-m-d'),
            'idEtat' => 'CR'
        ]);

        $insertionsOK = true;
        if ($resultat) {
            // On récupère l'id de la fiche qui vient d'être créée
            $nouvelleFiche = $this->get_id_ficheFrais($idVisiteur, $annee, $mois);
            $idNouvelleFiche = $nouvelleFiche['idFiche'];
            foreach ($this->get_les_id_frais_forfait() as $unIdFraisForfait) {
                $res = $this->db->table('lignefraisforfait')->insert([
                    'idFiche' => $idNouvelleFiche,
                    'idFraisForfait' => $unIdFraisForfait['idfraisforfait'],
                    'quantite' => 0
                ]);
                if (!$res) {
                    $insertionsOK = false;
                    break;
                }
            }
        } else {
            return false;
        }
        return $insertionsOK;
    }

    /** Met à jour l'état d'une fiche
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * @param string $etat Le nouvel état de la fiche de frais
     * 
     * @return void
     */
    public function maj_etat_fiche_frais($idFiche, $etat)
    {
        $this->db->table('fichefrais')->update(
            ['idEtat' => $etat, 'dateModif' => date('Y-m-d')],
            ['idFiche' => $idFiche]
        );
    }

    /** Met à jour les frais forfait
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * @param array $lesFrais Un tableau associatif contenant les identifiants des frais forfait et leurs quantités
     * 
     * @return bool True si la mise à jour a réussi, false sinon
     */
    public function maj_frais_forfait($idFiche, array $lesFrais)
    {
        $majOK = true;
        foreach (array_keys($lesFrais) as $idFrais) {
            $res = $this->db->table('lignefraisforfait')->update(
                ['quantite' => $lesFrais[$idFrais]],
                ['idFiche' => $idFiche, 'idFraisForfait' => $idFrais]
            );
            if (!$res) {
                $majOK = false;
                break;
            }
        }
        return $majOK;
    }

    /** Supprime un frais hors forfait 
     * 
     * @param string $idFrais L'identifiant du frais hors forfait à supprimer
     * 
     * @return bool True si la suppression a réussi, false sinon
    */
    public function supprimer_frais_hors_forfait(string $idFrais)
    {
        return $this->db->table('lignefraishorsforfait')->delete(['idLigneFHF' => $idFrais]);
    }

    /** Crée un nouveau frais hors forfait 
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * @param string $libelle Le libellé du frais hors forfait
     * @param DateTime $date La date du frais hors forfait
     * @param float $montant Le montant du frais hors forfait
     * 
     * @return bool True si la création a réussi, false sinon
    */
    public function creer_nouveau_frais_hors_forfait(int $idFiche, string $libelle, DateTime $date, float $montant)
    {
        $resultat = $this->db->table('lignefraishorsforfait')->insert([
            'idFiche' => $idFiche,
            'libelle' => $libelle,
            'dateFrais' => $date,
            'montant' => $montant
        ]);
        return $resultat;
    }

    /** Met à jour le mot de passe d'un utilisateur
     * 
     * @param int $idUtilisateur L'identifiant de l'utilisateur
     * @param string $nouveauMdp Le nouveau mot de passe
     * 
     * @return bool True si la mise à jour a réussi, false sinon
     */
    public function maj_mot_de_passe_utilisateur($idUtilisateur, $nouveauMdp)
    {
        return $this->db->table('utilisateur')
            ->where('idUtilisateur', $idUtilisateur)
            ->update(['mdp' => $nouveauMdp, 'dateModifMdp' => date('Y-m-d')]);
    }

    /** Visiteurs ayant au moins une fiche de frais dans un état donné
     * 
     * @param string $idEtat L'identifiant de l'état des fiches de frais
     * 
     * @return array Les visiteurs (idUtilisateur, nomComplet) triés par nom
    */
    public function get_les_visiteurs_by_etat(string $idEtat): array
    {
        return $this->db->table('fichefrais')
            ->select('utilisateur.idUtilisateur, CONCAT(utilisateur.nom, " ", utilisateur.prenom) AS nomComplet')
            ->distinct()
            ->join('utilisateur', 'fichefrais.idVisiteur = utilisateur.idUtilisateur')
            ->where('fichefrais.idEtat', $idEtat)
            ->orderBy('nomComplet', 'ASC')
            ->get()
            ->getResultArray();
    }

    /** Fiches d'un visiteur dans un état donné (du mois le plus récent au plus ancien)
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * @param string $idEtat L'identifiant de l'état des fiches de frais
     * 
     * @return array Les fiches (idFiche, annee, mois)
    */
    public function get_les_fiches_by_visiteur_etat(string $idVisiteur, string $idEtat): array
    {
        return $this->db->table('fichefrais')
            ->select('idFiche, annee, mois')
            ->where('idVisiteur', $idVisiteur)
            ->where('idEtat', $idEtat)
            ->orderBy('annee', 'DESC')
            ->orderBy('mois', 'DESC')
            ->get()
            ->getResultArray();
    }

    /** Retourne une ligne de frais hors forfait
     * 
     * @param int $idLigne L'identifiant de la ligne de frais hors forfait
     * 
     * @return array|null La ligne ou null si non trouvée
    */
    public function get_ligne_frais_hors_forfait(int $idLigne)
    {
        return $this->db->table('lignefraishorsforfait')
            ->where('idLigneFHF', $idLigne)
            ->get()
            ->getRowArray();
    }

    /** Indique si un libellé de frais hors forfait correspond à un frais refusé
     * 
     * @param string|null $libelle Le libellé du frais hors forfait
     * 
     * @return bool True si le libellé commence par le préfixe de refus
    */
    public function est_frais_refuse(?string $libelle): bool
    {
        return str_starts_with((string) $libelle, self::PREFIXE_REFUS);
    }

    /** Refuse un frais hors forfait : ajoute "REFUSÉ : " au début du libellé
     * (texte tronqué à la taille maximale du champ libelle)
     * 
     * @param int $idLigne L'identifiant de la ligne de frais hors forfait
     * 
     * @return bool True si la mise à jour a réussi, false sinon
    */
    public function refuser_frais_hors_forfait(int $idLigne): bool
    {
        $ligne = $this->get_ligne_frais_hors_forfait($idLigne);
        if ($ligne === null || $this->est_frais_refuse($ligne['libelle'])) {
            return false;
        }
        $libelle = mb_substr(self::PREFIXE_REFUS . $ligne['libelle'], 0, self::TAILLE_MAX_LIBELLE, 'UTF-8');
        return $this->db->table('lignefraishorsforfait')
            ->update(['libelle' => $libelle], ['idLigneFHF' => $idLigne]);
    }

    /** Crée une fiche de frais "Saisie en cours" (CR) avec toutes les quantités forfaitisées à 0
     * 
     * @param string $idVisiteur L'identifiant du visiteur
     * @param int $annee L'année
     * @param int $mois Le mois
     * 
     * @return int L'identifiant de la fiche créée (0 en cas d'échec)
    */
    public function creer_fiche_vide(string $idVisiteur, int $annee, int $mois): int
    {
        $this->db->transStart();
        $this->db->table('fichefrais')->insert([
            'idVisiteur' => $idVisiteur,
            'annee' => $annee,
            'mois' => $mois,
            'nbJustificatifs' => 0,
            'montantValide' => 0,
            'dateModif' => date('Y-m-d'),
            'idEtat' => 'CR'
        ]);
        $idFiche = (int) $this->db->insertID();
        foreach ($this->get_les_id_frais_forfait() as $unIdFraisForfait) {
            $this->db->table('lignefraisforfait')->insert([
                'idFiche' => $idFiche,
                'idFraisForfait' => $unIdFraisForfait['idfraisforfait'],
                'quantite' => 0
            ]);
        }
        $this->db->transComplete();
        return $this->db->transStatus() ? $idFiche : 0;
    }

    /** Reporte un frais hors forfait sur la fiche du mois indiqué : la ligne quitte la fiche courante.
     * Si la fiche du mois n'existe pas, elle est créée (état CR, quantités à 0).
     * 
     * @param int $idLigne L'identifiant de la ligne de frais hors forfait
     * @param string $idVisiteur L'identifiant du visiteur
     * @param int $annee L'année de la fiche de destination
     * @param int $mois Le mois de la fiche de destination
     * 
     * @return bool True si le report a réussi, false sinon
    */
    public function reporter_frais_hors_forfait(int $idLigne, string $idVisiteur, int $annee, int $mois): bool
    {
        $this->db->transStart();
        $ficheSuivante = $this->get_id_ficheFrais($idVisiteur, $annee, $mois);
        $idFicheSuivante = $ficheSuivante !== null
            ? (int) $ficheSuivante['idFiche']
            : $this->creer_fiche_vide($idVisiteur, $annee, $mois);
        if ($idFicheSuivante > 0) {
            $this->db->table('lignefraishorsforfait')
                ->update(['idFiche' => $idFicheSuivante], ['idLigneFHF' => $idLigne]);
        }
        $this->db->transComplete();
        return $this->db->transStatus() && $idFicheSuivante > 0;
    }

    /** Calcule le montant à rembourser : frais forfaitisés + frais hors forfait non refusés
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * 
     * @return float Le montant validé
    */
    public function calculer_montant_valide(int $idFiche): float
    {
        $forfait = $this->db->table('lignefraisforfait')
            ->select('COALESCE(SUM(lignefraisforfait.quantite * fraisforfait.montant), 0) AS total')
            ->join('fraisforfait', 'fraisforfait.idfraisforfait = lignefraisforfait.idFraisForfait')
            ->where('lignefraisforfait.idFiche', $idFiche)
            ->get()
            ->getRowArray();
        $total = (float) $forfait['total'];

        foreach ($this->get_les_frais_hors_forfait($idFiche) as $ligne) {
            if (!$this->est_frais_refuse($ligne['libelle'])) {
                $total += (float) $ligne['montant'];
            }
        }
        return round($total, 2);
    }

    /** Valide une fiche clôturée : calcule le montant validé, passe l'état à VA et met à jour la date de modification
     * 
     * @param int $idFiche L'identifiant de la fiche de frais
     * 
     * @return bool True si la validation a réussi, false sinon
    */
    public function valider_fiche_frais(int $idFiche): bool
    {
        $montant = $this->calculer_montant_valide($idFiche);
        $this->db->transStart();
        $this->db->table('fichefrais')->update(
            ['montantValide' => $montant, 'idEtat' => 'VA', 'dateModif' => date('Y-m-d')],
            ['idFiche' => $idFiche, 'idEtat' => 'CL']
        );
        $this->db->transComplete();
        return $this->db->transStatus();
    }
}
