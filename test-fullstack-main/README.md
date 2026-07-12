# Test Kalitics fullstack

## Prérequis
* Installer le CLI de symfony
* Préparer une base de donnée SQl (le projet a été créé avec mariaDB)

## Commandes à exécuter
```shell
# Adapter DATABASE_URL dans .env pour votre database SQL
symfony composer install
symfony console doctrine:migrations:migrate

# Pour démarrer le serveur local
symfony serve
```

## CHANGEMENTS EFFECTUES

## PROBLEME : un pointage = 1 collaborateur + 1 chantier + 1 date + 1 durée, en une seule ligne rigide. ça forçait à remplir le formulaire plusieurs fois pour des cas simples.

J'ai séparé le pointage en deux parties 

L'en-tête :  le collaborateur + la date

Les lignes : le chantier + la durée

Un pointage peut maintenant avoir plusieurs lignes. Comme ça, un collaborateur remplit son nom et la date une seule fois, puis ajoute autant de lignes chantier/durée qu'il veut.

## Côté base de données: 

J'ai fait une migration qui garde toutes les anciennes données comme ça on perd rien

## Côté interface :  
Vue.js ajouter via CDN donc create.html.twig (le cdn a ete utilisé juste pour le test mais pour la prod je trouve que ce n'est pas idéal)