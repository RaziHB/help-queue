
Exercice1:
1.Aucun message n'est affiché : la page du ticket se recharge simplement et le statut reste "waiting". Le serveur a bien refusé la valeur sleeping, car la règle Rule::in(Ticket::STATUSES) n'accepte que waiting, helping et done. Validate() prépare l'erreur "The selected status is invalid." et redirige vers la page précédente, mais la vue show.blade.php n'a pas de bloc @error('status') et n'affiche pas $errors, donc l'utilisateur ne voit rien. Le champ caché reste modifiable depuis le navigateur, c'est donc la validation côté serveur qui protège la base.


Exercice2:
2.Ticket::waiting()->toSql() donne : select * from "tickets" where "status" = ? order by "id" asc
Le scope waiting ajoute à la requête la condition where status = 'waiting' (la valeur est remplacée par le ? et envoyée séparément à la base) puis un tri par id croissant, donc les tickets en attente sont renvoyés dans l'ordre d'arrivée.


Exercice3:
3.Il y a 8 personnes devant moi (la page affiche "8 people ahead of you."). En comptant la section Waiting de la file, mon ticket est en 9e position sur 9 tickets en attente, donc 8 tickets passent avant le mien : le nombre est correct. Il vient de Ticket::waiting()->where('id', '<', $ticket->id)->count() : on compte les tickets en attente dont l'id est plus petit que le mien.


Exercice4:
4.Les badges ne contiennent plus un nom de sujet mais du JSON, par exemple {"id":2,"name":"Laravel","created_at":"...","updated_at":"..."}. La colonne topic n'existe plus : $ticket->topic ne renvoie plus un texte mais la relation topic() définie dans le modèle, c'est-à-dire un objet Topic. Quand on affiche cet objet avec {{ }}, Laravel le convertit en chaîne et un modèle Eloquent se convertit en JSON. Pour afficher seulement le nom, il faut écrire $ticket->topic->name (exercice 5).


Exercice5:
5.On obtient le message "The selected topic id is invalid." C'est la règle 'exists:topics,id' de la méthode store() qui l'a produit : elle vérifie que la valeur envoyée (99) existe bien dans la colonne id de la table topics, et comme aucun sujet n'a l'id 99, la validation échoue et aucun ticket n'est créé.


Exercice6:
6.En cliquant sur le badge Laravel, la page /topics/2 affiche "4 tickets" : Vergie, Cordelia, Denis et Audrey, ce qui correspond aux quatre badges Laravel de la file. Ce nombre vient de $topic->tickets(), la relation hasMany du modèle Topic, qui renvoie tous les tickets dont le topic_id vaut l'id du sujet. Il dépend des données tirées au hasard par le seeder.


Exercice7:
7.La liste contient 8 éléments (les 8 tickets en attente, triés par id). L'objet topic de chaque élément contient les champs id, name, created_at et updated_at. Un programme autre qu'un navigateur pourrait utiliser ces données, par exemple une application mobile, un script Python qui lit l'URL avec la bibliothèque requests, un outil comme curl ou Postman, ou un écran d'affichage dans la salle qui montre la file d'attente en direct.


Exercice8:
8.En suivant le README sur la machine d'un voisin, le projet doit fonctionner du premier coup : composer install et npm install téléchargent les dépendances, la copie de .env.example crée le fichier .env, key:generate crée la clé d'application, migrate --seed crée les tables (après avoir répondu yes pour créer le fichier SQLite, absent de Git) et remplit la base avec 5 sujets et 8 tickets, puis composer run dev lance le site sur http://localhost:8000 avec la file d'attente visible. Les seuls blocages possibles viennent d'un environnement incomplet : PHP, Composer ou Node.js non installés, ou la réponse no à la création du fichier SQLite.


Questions de fin de TP:

1.Ticket::waiting() est un scope local : il ajoute à la requête la condition where('status', 'waiting') et le tri par id croissant, donc il renvoie les tickets en attente dans l'ordre d'arrivée. C'est mieux que répéter le where partout, parce que la règle est écrite à un seul endroit (si elle change, on ne modifie que le modèle), le code des contrôleurs est plus lisible, on évite les fautes de frappe dans le nom du statut, et on peut enchaîner le scope avec d'autres méthodes comme with('topic') ou where('id', '<', ...).

2.C'est la table tickets qui contient la colonne topic_id. La relation est de type un-à-plusieurs : un sujet a plusieurs tickets, et un ticket appartient à un seul sujet. La clé étrangère se place toujours du côté "plusieurs", car chaque ticket n'a qu'une seule valeur de sujet à stocker, alors qu'un sujet devrait stocker une liste de tickets, ce qu'une colonne ne peut pas faire.

3.Le format JSON est lisible par n'importe quel programme, pas seulement par un navigateur. Par exemple une application mobile, un script Python ou Node.js, un outil comme curl ou Postman, un écran d'affichage dans la salle qui montre la file en direct, ou un autre service qui veut afficher ou analyser la file (un bot Discord ou Slack par exemple).


Bonus:
- Message d'erreur : dans store(), validate() reçoit maintenant un troisième argument ['topic_id' => 'topic'] (le deuxième, les messages personnalisés, est un tableau vide). Le message devient "The selected topic is invalid." au lieu de "The selected topic id is invalid."
- Nombre de tickets par sujet : create() charge les sujets avec Topic::withCount('tickets'), ce qui ajoute à chaque sujet un attribut tickets_count. Le formulaire affiche donc "Blade (2)", "Database (0)", "Git (1)", "Laravel (4)", "Setup (1)". withCount fait le comptage en une seule requête SQL, au lieu d'une requête par sujet.
