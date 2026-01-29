# To-do App (Laravel)

Een eenvoudige To-do app met CRUD-functionaliteit (Create, Read, Update, Delete), opgebouwd met Laravel MVC en migraties.

## Functionaliteiten
- Taak aanmaken
- Takenlijst bekijken
- Taak bewerken
- Taak verwijderen
- Validatie op invoer

## Lokale setup
1. Kopieer .env.example naar .env (als dit nog niet bestaat).
2. Genereer een app key.
3. Draai migraties.
4. Start de ontwikkelserver.

## Belangrijkste bestanden
- Model: app/Models/Task.php
- Controller: app/Http/Controllers/TaskController.php
- Routes: routes/web.php
- Views: resources/views/tasks
- Migratie: database/migrations/*_create_tasks_table.php
