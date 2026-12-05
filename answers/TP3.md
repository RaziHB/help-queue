
Exercice1:
1.Aucun message n'est affiché : la page du ticket se recharge simplement et le statut reste "waiting". Le serveur a bien refusé la valeur sleeping, car la règle Rule::in(Ticket::STATUSES) n'accepte que waiting, helping et done. Validate() prépare l'erreur "The selected status is invalid." et redirige vers la page précédente, mais la vue show.blade.php n'a pas de bloc @error('status') et n'affiche pas $errors, donc l'utilisateur ne voit rien. Le champ caché reste modifiable depuis le navigateur, c'est donc la validation côté serveur qui protège la base.
