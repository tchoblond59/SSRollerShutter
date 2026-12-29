# SSRollerShutter

[Shutter](src/Shutter.php) expose le type `tchoblond59/ssrollershutter:shutter` et le widget `shutter`. La roue dentée ouvre `/SSRollerShutter/config/{id}`. L’activation initialise les états de référence manquants sans effacer les réglages existants.

- `open`, `close` et `stop` publient V_UP, V_DOWN et V_STOP. Ces actions ne prennent aucun paramètre.
- `position` publie V_PERCENTAGE. Passer un entier `value` de 0 (ouvert) à 100 (fermé). Le curseur représente le pourcentage de fermeture. La consigne envoyée ne remplace pas le dernier pourcentage reçu dans `roller_shutter_configs`.
- Les réglages lisent la puissance et la température dans `sensor_states`. Le calibrage et la fin de course restent des commandes matérielles séparées. Vérifier la zone de mouvement avant toute intervention. Ces commandes sont bloquées en aperçu.

Tester les quatre actions et la réception de position avec les doubles MQTT de la suite.

## Installation et mise à jour

Utiliser LaraHome avec les actions natives du dashboard, Laravel 13 et [larahome/contracts ^0.4](https://github.com/tchoblond59/LaraHome-Contracts/tree/v0.4.0). Après installation du paquet par Composer, appliquer les migrations puis lancer `php artisan larahome:plugins:discover`. Activer le plugin dans **Plugins**. Le registre utilise le type stable stocké dans `sensors.device_type`.

Les cartes partagent une lecture groupée des configurations. Les événements PHP sont internes. Les rafraîchissements passent par les canaux privés du dashboard. L’aperçu simule les commandes du widget sans envoi matériel.

## Tests

Depuis le dépôt du plugin, exécuter `bash tools/test`. Le script utilise SQLite en mémoire et l’image Docker PHP 8.5 de LaraHome. Installer les dépendances de LaraHome dans le dossier voisin ou indiquer son chemin dans `LARAHOME_PATH`.


## Version 2.0

Installer depuis le verrou Composer de [LaraHome](https://github.com/tchoblond59/LaraHome) avec Laravel 13 et `larahome/contracts ^0.4`. Sauvegarder la base avant la migration. Pour tester ce dépôt, définir `LARAHOME_PATH` vers la racine de l’hôte installé et lancer `php "$LARAHOME_PATH/vendor/bin/phpunit" -c phpunit.xml` avec PHP 8.5. Le bootstrap donne priorité aux classes de ce dépôt.

## Interface Vue 3 et Inertia

Le [point d’entrée](resources/js/index.ts) exporte le [widget](resources/js/Widgets/) et la [page de réglages](resources/js/Pages/Settings.vue). Le contrôleur demande `tchoblond59/ssrollershutter::Settings`. L’hôte fournit Vue, Inertia, le SDK et la connexion temps réel.

Après installation ou mise à jour dans LaraHome, lancer `npm ci` et `npm run build` à la racine de l’hôte. Vérifier la page et les commandes en aperçu avant d’activer le matériel. Voir le [guide des plugins](https://github.com/tchoblond59/LaraHome/blob/master/docs/plugins.md) pour le développement local et les tests.

## Descriptions dans Messages

Le contrat facultatif `ProvidesMessageDescriptions` interprète les trames SET du capteur associé pour les données suivantes — position (3), montée, descente et arrêt (29 à 31). Les valeurs brutes restent disponibles dans l’historique et en direct. La description ne déclenche aucune action.
