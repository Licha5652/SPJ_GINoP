document.addEventListener('DOMContentLoaded', function () {
    const btnCloseAlert = document.getElementById('btnCloseAlert');
    const alertBox = document.querySelector('.home-alert-box');

    if (btnCloseAlert && alertBox) {
        btnCloseAlert.addEventListener('click', function () {
            alertBox.style.transition = 'all .3s ease';
            alertBox.style.opacity = '0';
            alertBox.style.transform = 'translateY(-8px)';
            setTimeout(() => {
                alertBox.style.display = 'none';
            }, 300);
        });
    }

    // Toggle sidebar responsive
    const appMenuToggle = document.getElementById('appMenuToggle');
    const appSidebar = document.getElementById('appSidebar');

    if (appMenuToggle && appSidebar) {
        appMenuToggle.addEventListener('click', function () {
            appSidebar.classList.toggle('is-open');
        });

        document.addEventListener('click', function (e) {
            const isMobile = window.innerWidth <= 992;
            if (!isMobile) return;

            const clickedInsideSidebar = appSidebar.contains(e.target);
            const clickedToggle = appMenuToggle.contains(e.target);

            if (!clickedInsideSidebar && !clickedToggle) {
                appSidebar.classList.remove('is-open');
            }
        });
    }

    // Preparado para AJAX
    const ajaxCards = document.querySelectorAll('.ajax-card');

    ajaxCards.forEach(card => {
        card.addEventListener('click', function (e) {
            const url = this.dataset.url;
            const targetSelector = this.dataset.target || '#dynamicContent';
            const target = document.querySelector(targetSelector);

            if (!url || url.trim() === '') {
                e.preventDefault();

                if (target) {
                    target.classList.remove('d-none');
                    target.innerHTML = `
                        <div class="ajax-info-box">
                            <strong>Vista dinámica preparada.</strong><br>
                            Aquí podrás cargar contenido por AJAX cuando definas la ruta real.
                        </div>
                    `;
                }
                return;
            }

            e.preventDefault();

            if (!target) return;

            target.classList.remove('d-none');
            target.innerHTML = `
                <div class="text-center py-4">
                    <i class="fas fa-spinner fa-spin mr-2"></i> Cargando...
                </div>
            `;

            fetch(url, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest',
                    'Accept': 'text/html'
                }
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Error al cargar el contenido.');
                }
                return response.text();
            })
            .then(html => {
                target.innerHTML = html;
            })
            .catch(error => {
                target.innerHTML = `
                    <div class="ajax-error-box">
                        ${error.message}
                    </div>
                `;
            });
        });
    });
});