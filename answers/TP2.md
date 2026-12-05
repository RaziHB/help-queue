
Exercice1:
1.Non, les noms ne sont pas les mêmes. migrate:fresh supprime toutes les tables et les recrée, puis le seeder relance Ticket::factory(8)->create(). La factory utilise fake() (Faker) qui génère des valeurs aléatoires à chaque exécution, donc on obtient 8 nouveaux tickets avec d'autres noms, sujets et descriptions.
