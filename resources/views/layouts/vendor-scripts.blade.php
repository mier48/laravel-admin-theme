<!-- Bootstrap Bundle JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<!-- jQuery (optional, para plugins que lo requieran) -->
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>

<!-- Custom JS -->
<script src="{{ admin_asset('js/app.js') }}"></script>

<script>
    // Fullscreen toggle
    document.querySelector('[data-toggle="fullscreen"]')?.addEventListener('click', function() {
        if (!document.fullscreenElement) {
            document.documentElement.requestFullscreen();
        } else {
            if (document.exitFullscreen) {
                document.exitFullscreen();
            }
        }
    });

    // Auto-hide alerts
    setTimeout(function() {
        var alerts = document.querySelectorAll('.alert');
        alerts.forEach(function(alert) {
            var bsAlert = new bootstrap.Alert(alert);
            bsAlert.close();
        });
    }, 5000);

    // Hamburger menu toggle
    document.getElementById('topnav-hamburger-icon')?.addEventListener('click', function() {
        document.body.classList.toggle('sidebar-enable');
        
        if (window.innerWidth >= 1025) {
            if (document.body.getAttribute('data-sidebar-size') === 'sm') {
                document.body.setAttribute('data-sidebar-size', 'lg');
            } else {
                document.body.setAttribute('data-sidebar-size', 'sm');
            }
        } else {
            document.body.classList.toggle('vertical-sidebar-enable');
        }
    });

    // Close sidebar when clicking overlay
    document.querySelector('.vertical-overlay')?.addEventListener('click', function() {
        document.body.classList.remove('vertical-sidebar-enable');
    });
</script>
