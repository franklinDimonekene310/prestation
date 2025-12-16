
/* document.addEventListener('DOMContentLoaded', function() {
    const headers = document.querySelectorAll('th');

    headers.forEach(th => {
        const contentWidth = th.scrollWidth;
        const columnWidth = th.clientWidth;

        if (contentWidth > columnWidth) {
            th.classList.add('vertical-text');
        } else {
            th.classList.remove('vertical-text');
        }
    });
}); */



document.addEventListener('DOMContentLoaded', function() {

    function adjustHeaders() {
        const headers = document.querySelectorAll('th');

        headers.forEach(th => {
            // Retirer la rotation temporairement pour mesurer correctement
            th.classList.remove('vertical-text');

            const contentWidth = th.scrollWidth;
            const columnWidth = th.clientWidth;

            if (contentWidth > columnWidth) {
                th.classList.add('vertical-text');
            }
        });
    }

    // Exécuter au chargement
    adjustHeaders();

    // Exécuter à chaque redimensionnement (avec délai pour éviter spam)
    let timeout;
    window.addEventListener('resize', function() {
        clearTimeout(timeout);
        timeout = setTimeout(adjustHeaders, 150);
    });

});


