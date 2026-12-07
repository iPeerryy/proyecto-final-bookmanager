        </main>

        <footer class="footer bg-white border-top py-3 px-4 small text-secondary d-flex justify-content-between flex-wrap gap-2">
            <span>&copy; <?= date('Y') ?> BookManager · Sistema de Gestión de Librería</span>
            <span>PHP <?= e(PHP_MAJOR_VERSION . '.' . PHP_MINOR_VERSION) ?> · PDO · Bootstrap 5</span>
        </footer>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="<?= e($base) ?>assets/js/app.js"></script>
</body>
</html>
