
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
