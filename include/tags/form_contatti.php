<section class="container my-5">
  <div class="row justify-content-center">
    <div class="col-lg-8">

      <h3 class="mb-4 text-center txt-primary">
        Scrivici un messaggio qui<br>Ti risponderemo via mail
      </h3>

      <form action="action/contatti_action.php" method="post" novalidate>
        
        <!-- Messaggio -->
        <div class="mb-3">
          <label for="messaggio" class="form-label fw-semibold">Messaggio</label>
          <textarea class="form-control" id="messaggio" name="messaggio" rows="5" placeholder="Scrivi qui il tuo messaggio..." required></textarea>
        </div>

        <!-- Captcha -->
        <div class="mb-3">
          <label for="captcha" class="form-label fw-semibold">Codice di verifica:</label>
          <div class="d-flex align-items-center">
            <input type="text" id="captcha" name="captcha" class="form-control me-2" placeholder="Inserisci il codice" required>
            <span class="fw-bold fs-5 px-3 bg-light border rounded">
              <?php echo htmlspecialchars($_SESSION['captcha_code'] ?? '', ENT_QUOTES, 'UTF-8'); ?>
            </span>
          </div>
          <small class="form-text text-muted">
            Non leggibile? <a href="" onclick="location.reload(); return false;">Ricarica il codice</a>
          </small>
        </div>

        <!-- Pulsante invio -->
        <button type="submit" class="btn btn-primary w-100">Invia</button>
      </form>

    </div>
  </div>
</section>
