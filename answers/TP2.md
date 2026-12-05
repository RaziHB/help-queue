
Exercice1:
1.Non, les noms ne sont pas les mêmes. migrate:fresh supprime toutes les tables et les recrée, puis le seeder relance Ticket::factory(8)->create(). La factory utilise fake() (Faker) qui génère des valeurs aléatoires à chaque exécution, donc on obtient 8 nouveaux tickets avec d'autres noms, sujets et descriptions.


Exercice2:
2.On obtient la page 404 | Not Found. C'est la liaison automatique des modèles (route model binding) de Laravel qui a cherché le ticket : comme show(Ticket $ticket) a un paramètre typé Ticket et que la route contient {ticket}, Laravel cherche dans la table tickets l'enregistrement dont l'id vaut 999. Il n'existe pas, donc il renvoie une erreur 404 automatiquement, sans que j'écrive de code pour ça.


Exercice3:
3.On obtient 404 | Not Found. Laravel examine les routes de haut en bas et prend la première qui correspond. Comme la route /tickets/{ticket} est placée avant /tickets/create, elle accepte "create" comme valeur de {ticket}. Laravel cherche alors un ticket dont l'id est "create", n'en trouve pas et renvoie 404. La route /tickets/create n'est donc jamais atteinte. En la mettant au-dessus de /tickets/{ticket}, elle est examinée en premier et ça fonctionne.


Exercice4:
4.Sans @csrf on obtient l'erreur 419 | Page Expired. Le jeton CSRF protège contre les attaques de type CSRF (Cross-Site Request Forgery) : un site malveillant pourrait faire envoyer à notre application, par le navigateur d'un utilisateur connecté, une requête POST qu'il n'a pas voulue. Laravel génère un jeton secret par session, @csrf le met dans le formulaire et le serveur refuse toute requête POST qui ne le contient pas, car un site externe ne peut pas le connaître.


Exercice5:
Essai 1 (formulaire vide) : deux messages, "The name field is required." et "The topic field is required." (la description est nullable, donc pas d'erreur pour elle).
Essai 2 (nom rempli, sujet vide) : un seul message, "The topic field is required."
Essai 3 (option modifiée en Cooking) : "The selected topic is invalid."
5.Le nom tapé est conservé et réaffiché dans le champ. C'est la partie value="{{ old('name') }}" de la vue create.blade.php qui en est responsable : en cas d'échec de validation, Laravel renvoie l'utilisateur vers le formulaire en gardant les valeurs envoyées en session, et old('name') les relit.
6.Le formulaire ne propose que les cinq sujets, mais ça ne contrôle que l'interface : avec les outils de développement du navigateur (ou avec un outil comme curl) on peut modifier le HTML ou envoyer n'importe quelle requête POST avec des valeurs inventées. Le serveur ne peut donc jamais faire confiance à ce qu'il reçoit : la règle Rule::in(Ticket::TOPICS) vérifie la valeur côté serveur et refuse Cooking.


Exercice6:
7.Le formulaire de suppression contient deux champs cachés. Le premier est _token : c'est le jeton CSRF généré par @csrf, le serveur vérifie qu'il correspond à la session et refuse la requête sinon (sinon erreur 419). Le deuxième est _method avec la valeur DELETE (généré par @method('DELETE')) : un formulaire HTML ne sait envoyer que GET ou POST, donc le formulaire est envoyé en POST et Laravel lit _method pour traiter la requête comme une requête DELETE et la faire correspondre à la route Route::delete.


Exercice7:
php artisan route:list --path=tickets (avant, avec les cinq routes écrites à la main) :

  GET|HEAD   tickets ........... tickets.index › TicketController@index
  POST       tickets ........... tickets.store › TicketController@store
  GET|HEAD   tickets/create .... tickets.create › TicketController@create
  GET|HEAD   tickets/{ticket} .. tickets.show › TicketController@show
  DELETE     tickets/{ticket} .. tickets.destroy › TicketController@destroy

  Showing [5] routes

php artisan route:list --path=tickets (après, avec Route::resource) :

  GET|HEAD   tickets ........... tickets.index › TicketController@index
  POST       tickets ........... tickets.store › TicketController@store
  GET|HEAD   tickets/create .... tickets.create › TicketController@create
  GET|HEAD   tickets/{ticket} .. tickets.show › TicketController@show
  DELETE     tickets/{ticket} .. tickets.destroy › TicketController@destroy

  Showing [5] routes

8.Rien n'a changé dans le résultat : ce sont les mêmes 5 routes, avec les mêmes URL, les mêmes noms et les mêmes méthodes du contrôleur. Ce qui a changé, c'est le code : cinq lignes dans routes/web.php sont remplacées par un seul Route::resource, avec only() pour garder seulement les routes dont on a besoin. Route::resource fonctionne sans modifier le contrôleur parce qu'il suit des conventions : il génère les noms de routes tickets.index, tickets.create, tickets.store, tickets.show, tickets.destroy et les associe aux méthodes index, create, store, show et destroy, qui sont exactement les noms que j'avais déjà donnés aux méthodes de TicketController. L'ordre est aussi géré : create est placé avant {ticket}, donc plus de problème de 404.


Questions de fin de TP:
1.Avant le déplacement, la route /tickets/{ticket} était placée avant /tickets/create. Laravel examine les routes de haut en bas et prend la première qui correspond : {ticket} accepte n'importe quelle valeur, donc "create" était pris pour l'id d'un ticket. Laravel cherchait alors un ticket d'id "create", ne le trouvait pas et répondait 404. La route create n'était jamais atteinte.
2.@csrf protège contre les attaques CSRF (Cross-Site Request Forgery) : un site malveillant qui fait envoyer par le navigateur d'un utilisateur une requête POST à notre application sans qu'il le veuille. Laravel vérifie que le jeton caché du formulaire correspond à celui de la session, un site externe ne le connaît pas. Sans @csrf, on obtient l'erreur 419 Page Expired.
3.Le formulaire ne limite les choix que dans l'interface du navigateur, et l'utilisateur peut la contourner (outils de développement, curl, requête forgée). Le serveur ne doit donc jamais faire confiance aux données reçues : la validation côté serveur (required, max, Rule::in) est la seule vérification qui ne peut pas être contournée, par exemple pour refuser le sujet Cooking.
