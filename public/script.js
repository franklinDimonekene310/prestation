
document.addEventListener('DOMContentLoaded', function() {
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
});

