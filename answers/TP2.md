
Exercice1:
1.Non, les noms ne sont pas les mêmes. migrate:fresh supprime toutes les tables et les recrée, puis le seeder relance Ticket::factory(8)->create(). La factory utilise fake() (Faker) qui génère des valeurs aléatoires à chaque exécution, donc on obtient 8 nouveaux tickets avec d'autres noms, sujets et descriptions.


Exercice2:
2.On obtient la page 404 | Not Found. C'est la liaison automatique des modèles (route model binding) de Laravel qui a cherché le ticket : comme show(Ticket $ticket) a un paramètre typé Ticket et que la route contient {ticket}, Laravel cherche dans la table tickets l'enregistrement dont l'id vaut 999. Il n'existe pas, donc il renvoie une erreur 404 automatiquement, sans que j'écrive de code pour ça.
