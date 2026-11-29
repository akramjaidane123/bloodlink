# Sessions et sécurité PHP (workshop UP WEB 2026-2027)

| Exigence | Où dans BloodLink |
|---|---|
| Table `users` (username, email, password, role ENUM) | `database/bloodlink.sql` (rôles `user`, `centre`, `admin`) |
| Connexion PDO Singleton, `ERRMODE_EXCEPTION`, vraies requêtes préparées | `config.php` |
| MVC : logique dans les contrôleurs, HTML dans les vues | `Controllers/`, `Models/`, `Views/` |
| Inscription : validation serveur, `password_hash()`, rôle forcé à `user` | `AuthC::register()` |
| Connexion : `password_verify()`, message générique, `session_regenerate_id(true)` | `AuthC::login()` |
| Déconnexion : vider `$_SESSION`, supprimer le cookie, `session_destroy()` | `AuthC::logout()` (appelée par POST + CSRF) |
| `requireAuth()` / `requireRole()` → 403 sur chaque page sensible | gardiens `AuthC::require*()` en tête de chaque vue protégée |
| Cookie `HttpOnly` + `SameSite=Lax`, expiration après 30 min | `init.php` |
| Injection SQL | requêtes préparées partout (`prepare` / `execute`) |
| XSS | `e()` (htmlspecialchars) sur toute valeur affichée ; JS : `textContent` |
| CSRF | `csrf_field()` + `AuthC::validCsrf()` (`hash_equals`) sur tous les formulaires POST |
| En-têtes `X-Frame-Options`, `nosniff`, `Referrer-Policy`, CSP | `init.php` |
| `session.cookie_secure` | à activer en HTTPS (ligne commentée dans `init.php`) |
| Dossiers `Controllers`, `Models`, `database` | `.htaccess` « Require all denied » (Apache) |

## Tests à faire chez vous

1. Connexion `donneur@bloodlink.tn` / `Donneur@1234` → `Views/front/mon_compte.php`.
2. Connexion `admin@bloodlink.tn` / `Admin@1234` → `Views/back/tableau_de_bord.php`.
3. Connecté en donneur, ouvrir `Views/back/tableau_de_bord.php` → **403**. Déconnecté → redirection vers la connexion.
4. Compte `centre` : `Views/back/centres/liste_centres.php` → **403** (réservé à l'admin) ; ses besoins, campagnes et réservations sont limités à son centre.
5. Connexion avec `' OR '1'='1` dans l'e-mail → échec (requête préparée).
6. Supprimer le champ caché `csrf_token` (F12) puis envoyer un formulaire → « Jeton de sécurité invalide ».
7. Poster un commentaire `<script>alert(1)</script>` → affiché en texte brut, sans popup.
