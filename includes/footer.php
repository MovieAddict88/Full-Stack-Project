    </main>
    <footer class="py-4 mt-5 border-top bg-white">
      <div class="container d-flex flex-column flex-sm-row justify-content-between align-items-center gap-2">
        <div class="text-muted small">&copy; <?= date('Y') ?> <?= Helpers::e(APP_NAME) ?>. All rights reserved.</div>
        <div class="small"><a class="text-decoration-none" href="#">Privacy</a> · <a class="text-decoration-none" href="#">Terms</a></div>
      </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-YvpcrYf0tY3lHB60NNkmXc5s9fDVZLESaAA55NDzOxhy9GkcIdslK1eN7N6jIeHz" crossorigin="anonymous"></script>
    <script src="<?= Helpers::asset('js/app.js') ?>"></script>
  </body>
</html>
