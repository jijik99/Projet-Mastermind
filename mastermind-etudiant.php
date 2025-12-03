<?php
$plateau = [];
// ===================================================================================
// 1. BLOC DE CONFIGURATION ET D'INITIALISATION
// ===================================================================================

// Définition des constantes pour la configuration du jeu
const LONGUEUR_CODE = 4;
const MAX_TENTATIVES = 12;

// Tableaux indexés des couleurs disponibles
// NOTE: Les deux tableaux doivent avoir le même ordre pour maintenir la correspondance !
$initialesCouleurs = ['R', 'V', 'B', 'J', 'P', 'N']; // Les initiales que le joueur saisit
$emojisCouleurs = ['🔴', '🟢', '🔵', '🟡', '🟣', '⚫']; // Les emojis pour l'affichage

// Emojis pour les indices
const CLE_BIEN_PLACE = '🔑';
const PION_MAL_PLACE = '⚪';

echo "
================================================================
           MASTERMIND EN CONSOLE PHP (BTS SIO 1)
================================================================
Objectif : Deviner la combinaison secrète de " . LONGUEUR_CODE . " pions en " . MAX_TENTATIVES . " tentatives maximum.
Couleurs disponibles : ";

// Affichage des options de couleur pour le joueur

// VOTRE CODE ICI


for ($i = 0; $i <= count($initialesCouleurs) - 1; $i++){
    echo $emojisCouleurs[$i]." (" . $initialesCouleurs[$i] .")";
}

echo "
================================================================\n";


// ===================================================================================
// 2. GÉNÉRATION DE LA COMBINAISON SECRÈTE
// ===================================================================================

// VOTRE CODE ICI

// Initialisation du tableau vide
$combinaisonSecrete = [];

// Génération aléatoire de LONGUEUR_CODE pions
for ($i = 0; $i <= LONGUEUR_CODE - 1; $i++){

    $indexAleatoire = rand(0, count($initialesCouleurs) - 1);
    $combinaisonSecrete[] = $initialesCouleurs[$indexAleatoire];
}

// ===================================================================================
// 3. BOUCLE PRINCIPALE DU JEU
// ===================================================================================

$victoire = false;

// La boucle tourne tant que le joueur n'a pas gagné ET que le nombre max de tentatives n'est pas atteint
for ($tentative = 1; $tentative <= MAX_TENTATIVES; $tentative++) {
    echo "\n--- Tentative $tentative / " . MAX_TENTATIVES . " ---\n";

    // ========================================================
    // 3.1 Saisie et Validation
    // ========================================================

    // VOTRE CODE ICI
    $proposition = [];
    $valide = false;

    while ($valide == false){
        // Lecture de la saisie
        echo "Entrez votre proposition (". LONGUEUR_CODE . " initiales, ex: RVBJ) : ";
        $saisie = readline();
        // Nettoyage : majuscules et suppression des espaces
        $saisie = trim(strtoupper($saisie));
        // Validation de la longueur
        if (strlen($saisie) != LONGUEUR_CODE){
            echo "Erreur : La proposition doit contenir exactement " . LONGUEUR_CODE . " caractères.\n";
            continue;
        }
    
    // Validation des caractères
    $caracteresValides = true;
    $proposition = str_split($saisie);

    foreach ($proposition as $caractere){
        if (!in_array($caractere, $initialesCouleurs)){
            echo "Erreur : Le caractère '" . $caractere . "' n'est pas une initiale de couleur valide.\n";
            $caracteresValides = false;
        }
    }
    if ($caracteresValides == true){
        $valide = true;
    }
}
    // -------------------------------------------------------------------------------
    // 3.2. BLOC D'ANALYSE (ALGORITHME MASTERMIND)
    // -------------------------------------------------------------------------------

    $bienPlace = 0;
    $malPlace = 0;
    // Création de copies pour le marquage (règle du compte unique)
    // On sauvegarde la proposition pour l'affichage (elle sera modifiée pendant les calculs)
    $propositionAffichage = $proposition;

    // On fait une copie de la combinaison secrète pour pouvoir marquer (mettre à null) les pions
    // qui ont déjà été utilisés sans modifier l'original, ce qui permet de respecter
    // la règle du compte unique de Mastermind.
    // NOTE: $proposition peut être modifiée directement car elle est réinitialisée à chaque tentative.
    $secreteTravail = $combinaisonSecrete;

    // ÉTAPE 1 : CALCUL DES BIEN PLACÉ (Clés Noires 🔑)
    // On utilise un simple "for" pour comparer position par position.

    // VOTRE CODE ICI
    for ($i = 0; $i <= LONGUEUR_CODE - 1; $i++){
        if ($proposition[$i] == $secreteTravail[$i]){
            $bienPlace++;
            // Marquage pour éviter de compter deux fois
            $secreteTravail[$i] = null;
            $proposition[$i] = null;
        }
    }

    // ÉTAPE 2 : CALCUL DES MAL PLACÉ (Pions Blancs ⚪)
    // On compare les éléments non NULL restants.

    // VOTRE CODE ICI
    foreach ($proposition as $couleurProp){
        if ($couleurProp != null){
            $indexTrouve = array_search($couleurProp, $secreteTravail, true);
            if ($indexTrouve != false){
                $malPlace ++;
                // Marquage pour éviter de compter deux fois
                $secreteTravail[$indexTrouve] = null;
            }
        }
    }
    // -------------------------------------------------------------------------------
    // 3.3. BLOC D'AFFICHAGE ET GESTION DE LA FIN DE PARTIE
    // -------------------------------------------------------------------------------

    // Affichage de la proposition du joueur en emojis

    // VOTRE CODE ICI
    // Conversion de la proposition en emojis
    $affichageProposition = "";
    foreach ($propositionAffichage as $initiale){
        $index = array_search($initiale, $initialesCouleurs);
        $affichageProposition = $affichageProposition . $emojisCouleurs[$index]." ";
    }

    // Préparation des indices
    $affichageIndices = "";
    for ($i = 1; $i <= $bienPlace; $i++){
        $affichageIndices = $affichageIndices . CLE_BIEN_PLACE." ";
    }
    for ($i = 1; $i <= $malPlace; $i++){
        $affichageIndices = $affichageIndices . PION_MAL_PLACE." ";
    }


   

    $plateau[] = $tentative . ". " . $affichageProposition . "| " . $affichageIndices;

    // Affichage du plateau complet
    echo "\n--- Plateau de jeu ---\n";
    echo "------------------------------\n";
    foreach ($plateau as $indiceeee) {
        echo $indiceeee . "\n";
    }
    echo "------------------------------\n";

    
    // Affichage des indices
    

    // VOTRE CODE ICI
    // Vérification de la victoire
    if ($bienPlace == LONGUEUR_CODE){
        $victoire = true;
        break;
    }

    //
} // Fin de la boucle principale

// ===================================================================================
// 4. BLOC DE RÉSULTAT FINAL
// ===================================================================================
// Conversion de la combinaison secrète en emojis
$affichageSecrete = "";
foreach ($combinaisonSecrete as $initiale){
    $index = array_search($initiale, $initialesCouleurs);
    $affichageSecrete = $affichageSecrete . $emojisCouleurs[$index]." ";
}
// Affichage de la combinaison secrète à la fin (Victoire ou Défaite)
echo "
===============================================================\n";
// VOTRE CODE ICI

if ($victoire == true){
    echo  "🎉 FÉLICITATIONS ! Vous avez trouvé la combinaison secrète en " . $tentative . " tentatives !\n";
} else {
    echo "😭 DOMMAGE ! Vous avez atteint la limite de " . MAX_TENTATIVES . " tentatives.\n";
}
echo "La combinaison secrète était : " . $affichageSecrete . "\n";
echo "
================================================================\n";


//Joblin Aymeric ♥ - Chapuis--Voisain Kenji ♥









