            </main>
        </div>
    </div> <!-- End Container/Row -->

    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <script>
        // Inject Base URL to window object for JS
        window.BASE_URL = "<?= base_url() ?>";
    </script>
    <!-- Custom JS -->
    <script src="<?= base_url('assets/js/main.js') ?>"></script>
    
    <?php clear_old(); ?>
</body>
</html>
