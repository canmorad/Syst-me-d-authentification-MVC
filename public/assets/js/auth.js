const loginForm = document.querySelector('#loginForm');
const formRegister = document.querySelector('#formRegister');

if (formRegister) {
    formRegister.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(formRegister);
        formData.append('register', '1');

        fetch('../../route/Web.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                showAlert(data.message, data.type);

                if (data.type === 'success' && data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);
                }
            })
            .catch(err => {
                showAlert('Erreur serveur', 'error');
                console.error("Erreur fetch:", err);
            });
    });
}


if (loginForm) {
    loginForm.addEventListener("submit", function (e) {
        e.preventDefault();
        const formData = new FormData(loginForm);
        formData.append('login', '1');

        fetch('../../route/Web.php', {
            method: 'POST',
            body: formData
        })
            .then(res => res.json())
            .then(data => {
                showAlert(data.message, data.type);

                if (data.type === 'success' && data.redirect) {
                    setTimeout(() => {
                        window.location.href = data.redirect;
                    }, 800);
                }
            })
            .catch(err => {
                showAlert('Erreur serveur', 'error');
                console.error("Erreur fetch:", err);
            });
    });
}

function showAlert(message, type) {
    const oldAlert = document.querySelector('.alert');
    if (oldAlert) oldAlert.remove();

    const alertDiv = document.createElement('div');
    alertDiv.className = `alert alert-${type}`;
    alertDiv.textContent = message;
    document.body.prepend(alertDiv);

    setTimeout(() => {
        alertDiv.style.opacity = '0';
        setTimeout(() => alertDiv.remove(), 500);
    }, 3000);
}