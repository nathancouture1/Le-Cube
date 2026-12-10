<?php
require_once 'application/core/database.php';

/**
 * prochainSpectacle
 * 
 *   liste les spectacles à venir, classés par leur prochaine date de diffusion
 * 
 * Paramètre
 *   $limit nombre de lignes attendues
 * 
 * Résultat
 *   un tableau de $limit lignes, Les champs suivant :
 *     spectacle (tous les champs)
 *     la date de la prochaine représentation du spectacle (alias date)
 * 
 * Utilisation
 *   page index
 */
function prochainSpectacle($limit) {
    $pdo = get_pdo();
    $sql = 'SELECT spectacle.*, MIN(representation.date) AS date FROM spectacle
            JOIN representation ON spectacle.id = representation.idSpectacle
            WHERE representation.date >= CURDATE()
            GROUP BY spectacle.id
            ORDER BY date ASC
            LIMIT ?';
    $query = $pdo->prepare($sql);
    $query->bindValue(1,$limit,PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll();
}
        



/**
 * obtenirRepresentation
 * 
 *   Les informations sur une représentation
 * 
 * Paramètre
 *   $idRepresentation
 * 
 * Résultats
 *   Les champs des tables
 *     spectacle (tous)
 *     representation (date, duree et id (alias idRepresentation))
 * 
 * Utilisation
 *   page billet
 */
require_once 'application/helpers/queries/billet.php';

function obtenirRepresentation($idRepresentation){
    $pdo = get_pdo();
    $sql = 'SELECT spectacle.*, representation.date, representation.duree, representation.id AS idRepresentation FROM spectacle
            JOIN representation ON spectacle.id = representation.idSpectacle
            WHERE representation.id = ?';
    $query = $pdo->prepare($sql);
    $query->execute([$idRepresentation]);
    $representation = $query->fetch();
    return $representation;
}

/**
 * listeRepresentations
 * 
 *   Donne les informations des n prochaines représentations,
 *   par ordre chronologique
 * 
 * Paramètre
 *   $nb
 * 
 * Résultat
 *   Les champs des tables
 *      spectacle,
 *      representation
 *      le nombre de billets pour chaque representation (alias reservations)
 *      le nombre de billets validés (alias entrées)
 * 
 * Utilisation
 *   page admin
 */
function listeRepresentations($nb = 5){
    $pdo = get_pdo();
    $sql = 'SELECT spectacle.*, representation.*, COUNT(billet.id) AS reservations, COUNT(billet.validation) AS entrées FROM spectacle 
            JOIN representation ON spectacle.id = representation.idSpectacle
            JOIN billet ON representation.id = billet.idRepresentation
            GROUP BY representation.id
            ORDER BY representation.date
            LIMIT ?';
    $query = $pdo->prepare($sql);
    $query->bindValue(1, $nb, PDO::PARAM_INT);
    $query->execute();
    return $query->fetchAll();
}

/**
 * listeRepresentationParDate
 * 
 *   Donne la liste des représentations entre deux dates, par ordre chronologique
 * 
 * Paramètres
 *   $start
 *   $end
 * 
 * Résultat
 *   Les champs des tables
 *     spectacle (tous)
 *     representation (date, duree et id (alias idRepresentation))
 * 
 * Utilisation
 *   page agenda
 */

function listeRepresentationParDate($start, $end){
}

/**
 * listeSpectacles
 * 
 *   Liste de tous les spectacles à venir, par ordre chronologique
 * 
 * Résultat
 *   Les champs des tables
 *     spectacle (tous)
 *     representation (date, duree et id (alias idRepresentation))
 *   Le résultat est un tableau de spectacles, avec une clé supplémentaire
 *   'date' associée à un tableau de représentations
 * 
 * Utilisation
 *   page programmation
 */
function listeSpectacles() {
    return [
        1 => [
            'id' => 1,
            'titrePrincipal' => "BOODER",
            'titreSecondaire' => "Ah l'école !",
            'description' => "Après l'énorme succès de « Booder is back », booder a repris son cahier et son crayon quatre couleurs pour nous écrire un spectacle drôle et touchant sur l’école. De l’école de son enfance à celle de son fils aujourd’hui, il nous brosse avec humour le portrait du système scolaire. Un système scolaire en péril qui pourtant est la base du bien être de nos enfants. Tout y passe. Ses copains, le harcèlement scolaire, la récrée, ses profs. Connu pour les cours particuliers hilarants donnés à son fils,  Il revient avec, dans son cartable, un spectacle pour toute la famille.",    
            'img_url' => "img/test/booder.jpg",
            'date' => "2026-04-04 20:00:00",
            'duree' => "01:30:00", 
            'idRepresentation' => 1,
            'dates' => [
                    ['date' => "2026-04-04 20:00:00", 'idRepresentation' => 1, 'duree' => "01:30:00"],
                    ['date' => "2026-04-05 16:00:00", 'idRepresentation' => 2, 'duree' => "01:30:00"]
                ]
        ],


        2 => [ 
            'id' => 2,
            'titrePrincipal' => "STEF SANSEVERINO",
            'titreSecondaire' => "",
            'description' => "À l’heure où j’écris ce petit descriptif de mon nouveau projet sur scène, il n’a pas encore de titre. L’album dont la fin de l’enregistrement date d’hier, n’est lui non plus ni mixé, ni titré,
c’est pas sérieux… Par contre, ça joue sérieux ! Les influences viennent un peu de l’Afrique, du blues des années 70 mais aussi du funk de la Nouvelle-Orléans. Au niveau des textes, j’avoue avoir totalement oublié de me censurer...",
            'img_url' => "img/test/sanseverino.jpg",
            'date' => "2026-04-10 20:00:00",
            'duree' => "01:30:00",
            'idRepresentation' => 3,
            'dates' => [
                ['date' => "2026-04-10 20:00:00", 'idRepresentation' => 3, 'duree' => "01:30:00"],
                ['date' => "2026-04-24 20:00:00", 'idRepresentation' => 4, 'duree' => "01:30:00"]
            ]
        ],


        3 => [ 
            'id' => 3,
            'titrePrincipal' => "J'AVAIS MA PETITE ROBE A FLEURS",
            'titreSecondaire' => "",
            'description' => "Une société de production de télévision demande à Blanche Baillard de témoigner. Elle a trois jours pour raconter son histoire, seule chez elle, face à une caméra. Si elle est « convaincante » et « pertinente », elle pourra participer au direct et, devant des millions de téléspectateurs, raconter le pire événement de sa vie.
Blanche Baillard croit que raconter va l'aider à oublier...",
            'img_url' => "img/test/javaismapetiterobeafleurs.jpg",
            'date' => "2026-04-22 20:00:00",
            'duree' => "02:00:00",
            'idRepresentation' => 5,
            'dates' => [
                ['date' => "2026-04-22 20:00:00", 'idRepresentation' => 5, 'duree' => "02:00:00"]
            ]
        ],

        
        4 => [ 
            'id' => 4,
            'titrePrincipal' => "PINK : THE TRIBUTE BY SO WHAT",
            'titreSecondaire' => "",
            'description' => "Plongez au coeur de l'énergie électrisante et rebelle de P!nk avec \"P!nk: The Tribute by So What\". Ce spectacle époustouflant rend hommage à l'icône pop-rock à travers une performance captivante, reprenant ses plus grands succès avec une passion et une précision extraordinaires.
Sous les feux de la rampe, So What incarne non seulement la puissance vocale distinctive de P!nk, mais aussi son esprit intrépide et son attitude provocante. De \"Get the Party Started\" à \"Just Like a Pill\", en passant par \"So What\" et bien plus encore, chaque chanson est interprétée avec une énergie explosive, transportant le public dans cet univers unique",
            'img_url' => "img/test/pink.jpg",
            'date' => "2026-05-09 19:00:00",
            'duree' => "01:45:00",
            'idRepresentation' => 6,
            'dates' => [
                ['date' => "2026-05-09 19:00:00", 'idRepresentation' => 6, 'duree' => "01:45:00"]
            ]
        ],


        5 => [ 
            'id' => 5,
            'titrePrincipal' => "JEFF PANACLOC",
            'titreSecondaire' => "The Jeff Panacloc Company",
            'description' => "Préparez-vous à franchir les portes du bureau secret de Jeff Panacloc et à plonger dans un univers où l'humour flirte avec l'absurde. Dans « The Jeff Panacloc Company », chaque personnage détraqué vous promet une soirée délirante et inoubliable. Rejoignez cette troupe fantastique et vivez une expérience immersive unique qui vous laissera transformé et léger.",
            'img_url' => "img/test/panacloc.jpg",
            'date' => "2026-08-21 20:00:00",
            'duree' => "02:00:00",
            'idRepresentation' => 7,
            'dates' => [
                ['date' => "2026-08-21 20:00:00", 'idRepresentation' => 7, 'duree' => "02:00:00"]
            ]
        ],


        6 => [ 
            'id' => 6,
            'titrePrincipal' => "IBRAHIM MAALOUF",
            'titreSecondaire' => "KALTHOUM – LA TOURNÉE ANNIVERSAIRE",
            'description' => "Ibrahim Maalouf présente KALTHOUM, une tournée hommage célébrant les 10 ans de l'album du même nom.
Après une tournée mondiale triomphale en 2016, KALTHOUM revient pour une série exclusive de 30 concerts en France et en Europe.
L'album certifié disque d'or est une ambitieuse réécriture de l’un des chefs-d’oeuvre les plus emblématiques de la diva égyptienne : \"Alf Leila Wa Leila\" (Les Mille et Une Nuits). Entouré
d’un quintet de jazz virtuose, Ibrahim réinterprète cette oeuvre mythique en y insufflant une profondeur et une modernité imprégnées de sa propre sensibilité artistique.
Avec KALTHOUM, Ibrahim honorait non seulement une icône musicale, mais également une figure féministe et politique majeure dont l’héritage continue de résonner aujourd’hui.",
            'img_url' => "img/test/maalouf.jpg",
            'date' => "2026-10-09 20:00:00",
            'duree' => "01:30:00",
            'idRepresentation' => 8,
            'dates' => [
                ['date' => "2026-10-09 20:00:00", 'idRepresentation' => 8, 'duree' => "01:30:00"],
                ['date' => "2026-10-10 16:30:00", 'idRepresentation' => 9, 'duree' => "01:30:00"]
            ]
        ],

    ];
}
/** Exemple de résultat de la fonction listeSpectaclesn affiché avec print_r
Array
(
    [1] => Array
        (
            [id] => 1
            [titrePrincipal] => BOODER
            [titreSecondaire] => Ah l'école !
            [description] => Après l’énorme succès de « Booder is back », booder a repris son cahier et son crayon quatre couleurs pour nous écrire un spectacle drôle et touchant sur l’école. De l’école de son enfance à celle de son fils aujourd’hui, il nous brosse avec humour le portrait du système scolaire. Un système scolaire en péril qui pourtant est la base du bien être de nos enfants. Tout y passe. Ses copains, le harcèlement scolaire, la récrée, ses profs. Connu pour les cours particuliers hilarants donnés à son fils,  Il revient avec, dans son cartable, un spectacle pour toute la famille.
            [img_url] => img/test/booder.jpg
            [date] => 2026-04-04 20:00:00
            [duree] => 01:30:00
            [idRepresentation] => 1
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-04-04 20:00:00
                            [idRepresentation] => 1
                            [duree] => 01:30:00
                        )

                    [1] => Array
                        (
                            [date] => 2026-04-05 16:00:00
                            [idRepresentation] => 2
                            [duree] => 01:30:00
                        )

                )

        )

    [2] => Array
        (
            [id] => 2
            [titrePrincipal] => STEF SANSEVERINO
            [titreSecondaire] => 
            [description] => À l’heure où j’écris ce petit descriptif de mon nouveau projet sur scène, il n’a pas encore de titre. L’album dont la fin de l’enregistrement date d’hier, n’est lui non plus ni mixé, ni titré,
c’est pas sérieux… Par contre, ça joue sérieux ! Les influences viennent un peu de l’Afrique, du blues des années 70 mais aussi du funk de la Nouvelle-Orléans. Au niveau des textes, j’avoue avoir totalement oublié de me censurer...
            [img_url] => img/test/sanseverino.jpg
            [date] => 2026-04-10 20:00:00
            [duree] => 01:30:00
            [idRepresentation] => 3
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-04-10 20:00:00
                            [idRepresentation] => 3
                            [duree] => 01:30:00
                        )

                    [1] => Array
                        (
                            [date] => 2026-04-24 20:00:00
                            [idRepresentation] => 4
                            [duree] => 01:30:00
                        )

                )

        )

    [3] => Array
        (
            [id] => 3
            [titrePrincipal] => J'AVAIS MA PETITE ROBE A FLEURS
            [titreSecondaire] => 
            [description] => Une société de production de télévision demande à Blanche Baillard de témoigner. Elle a trois jours pour raconter son histoire, seule chez elle, face à une caméra. Si elle est « convaincante » et « pertinente », elle pourra participer au direct et, devant des millions de téléspectateurs, raconter le pire événement de sa vie.
Blanche Baillard croit que raconter va l'aider à oublier...
            [img_url] => img/test/javaismapetiterobeafleurs.jpg
            [date] => 2026-04-22 20:00:00
            [duree] => 02:00:00
            [idRepresentation] => 5
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-04-22 20:00:00
                            [idRepresentation] => 5
                            [duree] => 02:00:00
                        )

                )

        )

    [4] => Array
        (
            [id] => 4
            [titrePrincipal] => PINK : THE TRIBUTE BY SO WHAT
            [titreSecondaire] => 
            [description] => Plongez au coeur de l'énergie électrisante et rebelle de P!nk avec "P!nk: The Tribute by So What". Ce spectacle époustouflant rend hommage à l'icône pop-rock à travers une performance captivante, reprenant ses plus grands succès avec une passion et une précision extraordinaires.
Sous les feux de la rampe, So What incarne non seulement la puissance vocale distinctive de P!nk, mais aussi son esprit intrépide et son attitude provocante. De "Get the Party Started" à "Just Like a Pill", en passant par "So What" et bien plus encore, chaque chanson est interprétée avec une énergie explosive, transportant le public dans cet univers unique
            [img_url] => img/test/pink.jpg
            [date] => 2026-05-09 19:00:00
            [duree] => 01:45:00
            [idRepresentation] => 6
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-05-09 19:00:00
                            [idRepresentation] => 6
                            [duree] => 01:45:00
                        )

                )

        )

    [5] => Array
        (
            [id] => 5
            [titrePrincipal] => JEFF PANACLOC
            [titreSecondaire] => The Jeff Panacloc Company
            [description] => Préparez-vous à franchir les portes du bureau secret de Jeff Panacloc et à plonger dans un univers où l'humour flirte avec l'absurde. Dans « The Jeff Panacloc Company », chaque personnage détraqué vous promet une soirée délirante et inoubliable. Rejoignez cette troupe fantastique et vivez une expérience immersive unique qui vous laissera transformé et léger.
            [img_url] => img/test/panacloc.jpg
            [date] => 2026-08-21 20:00:00
            [duree] => 02:00:00
            [idRepresentation] => 7
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-08-21 20:00:00
                            [idRepresentation] => 7
                            [duree] => 02:00:00
                        )

                )

        )

    [6] => Array
        (
            [id] => 6
            [titrePrincipal] => IBRAHIM MAALOUF
            [titreSecondaire] => KALTHOUM – LA TOURNÉE ANNIVERSAIRE
            [description] => Ibrahim Maalouf présente KALTHOUM, une tournée hommage célébrant les 10 ans de l'album du même nom.
Après une tournée mondiale triomphale en 2016, KALTHOUM revient pour une série exclusive de 30 concerts en France et en Europe.
L'album certifié disque d'or est une ambitieuse réécriture de l’un des chefs-d’oeuvre les plus emblématiques de la diva égyptienne : "Alf Leila Wa Leila" (Les Mille et Une Nuits). Entouré
d’un quintet de jazz virtuose, Ibrahim réinterprète cette oeuvre mythique en y insufflant une profondeur et une modernité imprégnées de sa propre sensibilité artistique.
Avec KALTHOUM, Ibrahim honorait non seulement une icône musicale, mais également une figure féministe et politique majeure dont l’héritage continue de résonner aujourd’hui.
            [img_url] => img/test/maalouf.jpg
            [date] => 2026-10-09 20:00:00
            [duree] => 01:30:00
            [idRepresentation] => 8
            [dates] => Array
                (
                    [0] => Array
                        (
                            [date] => 2026-10-09 20:00:00
                            [idRepresentation] => 8
                            [duree] => 01:30:00
                        )

                    [1] => Array
                        (
                            [date] => 2026-10-10 16:30:00
                            [idRepresentation] => 9
                            [duree] => 01:30:00
                        )

                )

        )

)
 */







