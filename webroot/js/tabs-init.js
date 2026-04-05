document.addEventListener("DOMContentLoaded", function () {
    // Activate tab from URL hash if it exists
    let hash = window.location.hash;
    if (hash) {
        const tabTrigger = document.querySelector(`a.nav-link[href="${hash}"]`);
        if (tabTrigger) {
            new bootstrap.Tab(tabTrigger).show();
        }
    }

    // Update URL hash when a tab is shown
    document.querySelectorAll('a[data-bs-toggle="tab"]').forEach(tabEl => {
        tabEl.addEventListener("shown.bs.tab", function (event) {
            const newHash = event.target.getAttribute("href");
            if (newHash !== window.location.hash) {
                history.replaceState(null, null, newHash);
            }
        });
    });
});
