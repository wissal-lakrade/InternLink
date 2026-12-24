(() => {
    const form = document.getElementById('signup-form');
    if (!form) return;

    const groups = form.querySelectorAll('.il-extra');
    const password = document.getElementById('mot_de_passe');
    const confirmation = document.getElementById('confirmation');

    // Affiche les champs du rôle choisi et désactive les autres
    function updateFields() {
        const role = form.querySelector('input[name="id_role"]:checked')?.value;
        groups.forEach(group => {
            const active = group.dataset.role === role;
            group.hidden = !active;
            group.disabled = !active; // un champ désactivé n'est pas envoyé
            group.querySelectorAll('[data-required]').forEach(field => field.required = active);
        });
    }

    // Vérifie avant l'envoi que les deux mots de passe sont identiques
    function checkPasswords() {
        const different = confirmation.value !== '' && confirmation.value !== password.value;
        confirmation.setCustomValidity(different ? 'Les deux mots de passe sont différents.' : '');
    }

    form.querySelectorAll('.il-eye').forEach(button => {
        button.hidden = false;
        button.addEventListener('click', () => {
            const input = document.getElementById(button.dataset.target);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Masquer' : 'Afficher';
            button.setAttribute('aria-pressed', String(show));
        });
    });

    form.addEventListener('change', event => {
        if (event.target.name === 'id_role') updateFields();
    });
    password.addEventListener('input', checkPasswords);
    confirmation.addEventListener('input', checkPasswords);
    window.addEventListener('pageshow', updateFields); // retour arrière du navigateur
    updateFields();
})();