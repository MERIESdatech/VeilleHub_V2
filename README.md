# VeilleHub — POO

Refonte de VeilleHub en PHP 8 orientée objet, en conservant les fonctionnalités, la base de données et le frontend existants.

## Architecture

- `src/Entity/` — entités métier et règles simples.
- `src/Repository/` — accès aux données et requêtes SQL préparées.
- `config/` — connexion PDO.
- `includes/` — en-tête et pied de page.
- `docs/` — documentation et diagrammes UML.

## Diagramme de classes

<p align="center">
  <img src="docs/class-diagram.svg" alt="Diagramme UML des classes VeilleHub" width="760">
</p>

## Lancer le projet

```bash
php -S localhost:8000
```

Ouvrir ensuite `http://localhost:8000`.

> Prérequis : PHP 8 et une base MySQL initialisée avec `database/schema.sql` et `database/seed.sql`.
