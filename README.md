
# SSRollerShutter

Plugin to manage Roller Shutter [MySensors](https://www.mysensors.org/) Node  on [LaraHome](https://github.com/tchoblond59/LaraHome)
[This node was used  ](https://www.openhardware.io/view/22/Roller-Shutter-Node)


## Installation

`composer require tchoblond59/ssrollershutter:dev-master`

`php artisan db:seed --class="Tchoblond59\\SSRollerShutter\\Seeders\\RollerShutterStateSeeder"`

## LaraHome sous Laravel 13

Cette version accompagne LaraHome à partir du commit `9313e00`. Le serveur fournit les données et le tableau Vue 3 affiche les widgets et les réglages via Inertia. Les anciennes vues et ressources jQuery ont été retirées. Conserver la version historique pour un hôte Blade.

Pour les tests, installer LaraHome et ses dépendances dans le dossier voisin puis construire son image Docker PHP 8.5. Exécuter `bash tools/test` depuis ce dépôt. La suite charge les classes de ce dépôt et utilise SQLite en mémoire par défaut. La variable `LARAHOME_PATH` permet de choisir un autre dossier hôte.
