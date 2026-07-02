</div><!-- End main-content -->

<!-- Bootstrap JS and Popper JS -->
<script src="/assets/bootstrap/js/bootstrap.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
<?php
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}
$alertData = null;
if (!empty($alert)) {
    $alertData = $alert;
} elseif (!empty($_SESSION['alert'])) {
    $alertData = $_SESSION['alert'];
    unset($_SESSION['alert']);
}
if (!empty($alertData)):
    $icon = htmlspecialchars($alertData['type'] === 'success' ? 'success' : 'error');
    $title = htmlspecialchars($alertData['title'] ?? 'Thông báo');
    $text = htmlspecialchars($alertData['text'] ?? '');
?>
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            Swal.fire({
                icon: '<?php echo $icon; ?>',
                title: '<?php echo $title; ?>',
                text: '<?php echo $text; ?>',
                confirmButtonText: 'OK'
            });
        });
    </script>
<?php endif; ?>
</body>

</html>