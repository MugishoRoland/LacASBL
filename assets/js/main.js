// LACasbl - Script JS commun

document.addEventListener('DOMContentLoaded', function () {
    // Confirmation avant toute suppression
    document.querySelectorAll('.confirm-suppression').forEach(function (el) {
        el.addEventListener('click', function (e) {
            const message = el.dataset.message || 'Confirmez-vous cette suppression ? Cette action est irréversible.';
            if (!confirm(message)) {
                e.preventDefault();
            }
        });
    });

    // Fermeture automatique des alertes après 5 secondes
    document.querySelectorAll('.alert').forEach(function (alertEl) {
        setTimeout(function () {
            const alert = bootstrap.Alert.getOrCreateInstance(alertEl);
            alert.close();
        }, 5000);
    });
});
