# Padel API + Contacte

Aquest workspace conté dos projectes:

- **padel-api**: API REST en Laravel per gestionar Clubs (CRUD) i documentació Swagger.
- **contact-app**: Aplicació Express + EJS per validar un formulari de contacte.

## Executar tots dos a la vegada (des de la carpeta arrel)
- `npm run dev`

## 1) Padel API (Laravel)

### Què es pot fer
- Crear, llegir, actualitzar i eliminar Clubs.
- Consultar la documentació Swagger amb exemples.

### Executar
1. Configura la base de dades a `padel-api/.env` (per defecte usa SQLite local).
2. Executa migracions:
   - `php artisan migrate`
3. Arrenca el servidor:
   - `php artisan serve --host=localhost --port=8000 --quiet`

### Endpoints CRUD
- `GET /api/clubs` (findAll)
- `GET /api/clubs/{id}` (findById)
- `POST /api/clubs`
- `PUT /api/clubs/{id}`
- `DELETE /api/clubs/{id}`

### Swagger
1. Genera la documentació:
   - `php artisan l5-swagger:generate`
2. Obre:
   - `http://localhost:8000/api/documentation`

### Autenticació (research)
No s’ha implementat autenticació. En Laravel, una opció recomanada és **Sanctum**, que ja està integrat amb **Breeze**. El flux habitual seria:
- Afegir middleware d’autenticació a les rutes API.
- Autenticar usuaris via token (SPA o mobile) o cookies (session).
- Emissió i revocació de tokens amb Sanctum.
- Protegir rutes amb `auth:sanctum` i controlar permisos/roles si cal.

## 2) Contact App (Express + EJS)

### Què és i com funciona
- Mostra un formulari de contacte amb validacions.
- En enviar el formulari correctament, mostra una pàgina d’èxit i imprimeix els valors a la terminal.

### Executar
1. Executar a /API:
   - `npm install`
2. Arrancar-
   - `npm start`
3. Obrir:
   - `http://localhost:3000`

### Validacions
- Nom i Cognoms: només lletres.
- Telèfon: només números, longitud 9.
- Descripció: màxim 250 caràcters.
