<?php
require_once 'application/core/database.php';
/**
 * obtenirBillet
 * 
 *   Récupère les informations sur un billet
 * 
 * Paramètres
 *   $idRepresentation
 *   $idUtilisateur
 * 
 * Résultat
 *   Une ligne avec tous les champs de la table billet
 *   
 * Utilisation
 *   action annulation
 *   action reservation
 *   page billet
 */
function obtenirBillet($idRepresentation, $idUtilisateur) {
    $pdo = get_pdo();
    $sql = 'SELECT * FROM billet WHERE idRepresentation = ? AND idUtilisateur = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$idRepresentation, $idUtilisateur]);
    return $query->fetch();
}

/**
 * creerBillet
 * 
 *   Crée un nouveau billet
 * 
 * Paramètres
 *   $idRepresentation
 *   $idUtilisateur
 * 
 * Résultat
 *   id du billet créé
 * 
 * Utilisation
 *   action reservation
 */
function creerBillet($idRepresentation,$idUtilisateur){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("INSERT INTO billet (idRepresentation, idUtilisateur) VALUES (?, ?)");
    $stmt->execute([$idRepresentation, $idUtilisateur]);
    return $pdo->lastInsertId();
}


/**
 * annulerBillet
 * 
 *   Annule un billet. Seul un billet non validé peut être annulé
 * 
 * Paramètres
 *   $idRepresentation
 *   $idUtilisateur
 * 
 * Résultat
 *   aucun
 * 
 * Utilisation
 *   action annulation
 */
function annulerBillet($idRepresentation,$idUtilisateur){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("DELETE FROM billet WHERE idRepresentation = ? AND idUtilisateur = ? AND validation IS NULL");
    $stmt->execute([$idRepresentation, $idUtilisateur]);
}


/**
 * obtenirBilletParId
 * 
 *   Donne les informations complètes sur un billet
 * 
 * Paramètre
 *   $idBillet
 * 
 * Résultat
 *   Une ligne avec tous les champs des tables
 *     billet avec l'id sous l'alias idBillet,
 *     representation,
 *     spectable,
 *     utilisateur
 * 
 * Utilisation
 *   page validation
 */
function obtenirBilletParId($idBillet){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("
        SELECT b.id AS idBillet, b.idRepresentation, b.idUtilisateur, b.creation, b.validation,
               r.date, r.duree, r.idSpectacle, r.commentaire,
               s.titrePrincipal, s.titreSecondaire, s.description, s.img_url,
               u.email, u.admin
        FROM billet b
        JOIN representation r ON r.id = b.idRepresentation
        JOIN spectacle s      ON s.id = r.idSpectacle
        JOIN utilisateur u    ON u.id = b.idUtilisateur
        WHERE b.id = ?
    ");
    $stmt->execute([$idBillet]);
    return $stmt->fetch();
}

/**
 * validerBillet
 * 
 *   Valide un billet en mettant sa date de validation
 * 
 * Paramètre
 *   $idBillet
 * 
 * Utilisation
 *   action validation
 */
function validerBillet($idBillet){
    $pdo = get_pdo();
    $stmt = $pdo->prepare("UPDATE billet SET validation = NOW() WHERE id = ?");
    $stmt->execute([$idBillet]);
}

/**
 * listeBillets
 * 
 *   Liste des billets à venir pour un utilisateur, triés par date
 * 
 * Paramètre
 *   $idUtilisateur
 * 
 * Résultat
 *   Tous les champs des tables 
 *     billet, 
 *     representation et 
 *     spectacle,
 *   dans un tableau associatif avec les id des représentations en clé
 * 
 * Utilisation
 *   page agenda
 *   page home
 *   page programmation
 */
function listeBillets($idUtilisateur){

    $pdo = get_pdo();
    $stmt = $pdo->prepare("
        SELECT b.*, r.date, r.duree, r.idSpectacle, r.commentaire,
               s.titrePrincipal, s.titreSecondaire, s.description, s.img_url
        FROM billet b
        JOIN representation r ON r.id = b.idRepresentation
        JOIN spectacle s      ON s.id = r.idSpectacle
        WHERE b.idUtilisateur = ?
          AND r.date > NOW()
        ORDER BY r.date ASC
    ");
    $stmt->execute([$idUtilisateur]);
    $rows = $stmt->fetchAll();
 
    $billets = [];
    foreach ($rows as $row) {
        $billets[$row['idRepresentation']] = $row;
    }
    return $billets;
}
/**
 * Exemple de tableau retourné par listeBillet (produit avec print_r):
 * Array
(
    [1] => Array
        (
            [id] => 1
            [idRepresentation] => 1
            [idUtilisateur] => 2
            [creation] => 2026-03-30 22:12:45
            [validation] => 
            [date] => 2026-04-04 20:00:00
            [duree] => 01:30:00
            [idSpectacle] => 1
            [commentaire] => 
            [titrePrincipal] => BOODER
            [titreSecondaire] => Ah l'école !
            [description] => Après l’énorme succès de « Booder is back », booder a repris son cahier et son crayon quatre couleurs pour nous écrire un spectacle drôle et touchant sur l’école. De l’école de son enfance à celle de son fils aujourd’hui, il nous brosse avec humour le portrait du système scolaire. Un système scolaire en péril qui pourtant est la base du bien être de nos enfants. Tout y passe. Ses copains, le harcèlement scolaire, la récrée, ses profs. Connu pour les cours particuliers hilarants donnés à son fils,  Il revient avec, dans son cartable, un spectacle pour toute la famille.
            [img_url] => img/test/booder.jpg
        )

    [5] => Array
        (
            [id] => 3
            [idRepresentation] => 5
            [idUtilisateur] => 2
            [creation] => 2026-03-31 07:03:54
            [validation] => 
            [date] => 2026-04-22 20:00:00
            [duree] => 02:00:00
            [idSpectacle] => 3
            [commentaire] => 
            [titrePrincipal] => J'AVAIS MA PETITE ROBE A FLEURS
            [titreSecondaire] => 
            [description] => Une société de production de télévision demande à Blanche Baillard de témoigner. Elle a trois jours pour raconter son histoire, seule chez elle, face à une caméra. Si elle est « convaincante » et « pertinente », elle pourra participer au direct et, devant des millions de téléspectateurs, raconter le pire événement de sa vie.
Blanche Baillard croit que raconter va l'aider à oublier...
            [img_url] => img/test/javaismapetiterobeafleurs.jpg
        )

    [6] => Array
        (
            [id] => 4
            [idRepresentation] => 6
            [idUtilisateur] => 2
            [creation] => 2026-03-31 07:02:24
            [validation] => 
            [date] => 2026-05-09 19:00:00
            [duree] => 01:45:00
            [idSpectacle] => 4
            [commentaire] => 
            [titrePrincipal] => PINK : THE TRIBUTE BY SO WHAT
            [titreSecondaire] => 
            [description] => Plongez au coeur de l'énergie électrisante et rebelle de P!nk avec "P!nk: The Tribute by So What". Ce spectacle époustouflant rend hommage à l'icône pop-rock à travers une performance captivante, reprenant ses plus grands succès avec une passion et une précision extraordinaires.
Sous les feux de la rampe, So What incarne non seulement la puissance vocale distinctive de P!nk, mais aussi son esprit intrépide et son attitude provocante. De "Get the Party Started" à "Just Like a Pill", en passant par "So What" et bien plus encore, chaque chanson est interprétée avec une énergie explosive, transportant le public dans cet univers unique
            [img_url] => img/test/pink.jpg
        )

    [9] => Array
        (
            [id] => 6
            [idRepresentation] => 9
            [idUtilisateur] => 2
            [creation] => 2026-03-31 07:02:34
            [validation] => 
            [date] => 2026-10-10 16:30:00
            [duree] => 01:30:00
            [idSpectacle] => 6
            [commentaire] => 
            [titrePrincipal] => IBRAHIM MAALOUF
            [titreSecondaire] => KALTHOUM – LA TOURNÉE ANNIVERSAIRE
            [description] => Ibrahim Maalouf présente KALTHOUM, une tournée hommage célébrant les 10 ans de l'album du même nom.
Après une tournée mondiale triomphale en 2016, KALTHOUM revient pour une série exclusive de 30 concerts en France et en Europe.
L'album certifié disque d'or est une ambitieuse réécriture de l’un des chefs-d’oeuvre les plus emblématiques de la diva égyptienne : "Alf Leila Wa Leila" (Les Mille et Une Nuits). Entouré
d’un quintet de jazz virtuose, Ibrahim réinterprète cette oeuvre mythique en y insufflant une profondeur et une modernité imprégnées de sa propre sensibilité artistique.
Avec KALTHOUM, Ibrahim honorait non seulement une icône musicale, mais également une figure féministe et politique majeure dont l’héritage continue de résonner aujourd’hui.
            [img_url] => img/test/maalouf.jpg
        )

)
 */