// Case « Afficher le mot de passe » : passe les champs de type password en texte, et inversement
const caseAfficher = document.querySelector('#afficher-mdp');
const champsMotDePasse = document.querySelectorAll('input[type="password"]');

caseAfficher.addEventListener('change', () => {
  champsMotDePasse.forEach((champ) => {
    champ.type = caseAfficher.checked ? 'text' : 'password';
  });
});
