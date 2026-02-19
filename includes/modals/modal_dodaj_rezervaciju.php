<div class="modal fade" id="addReservationModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form method="POST">
        <div class="modal-header">
          <h5 class="modal-title">Dodaj novu rezervaciju</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>
        <div class="modal-body">
          <div class="mb-3">
            <label class="form-label">Korisnik</label>
            <select name="id_korisnika" class="form-select" required>
              <option value="" disabled selected>Odaberi korisnika</option>
              <?php foreach ($mockKorisnici as $kor): ?>
                <option value="<?= $kor['ID_KORISNIKA'] ?>">
                  <?= $kor['IME'] . " " . $kor['PREZIME'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
            <label class="form-label">Vozilo</label>
            <select name="id_vozila" class="form-select" required>
              <option value="" disabled selected>Odaberi vozilo</option>
              <?php foreach ($mockVozila as $voz): ?>
                <option value="<?= $voz['ID_VOZILA'] ?>">
                  <?= $voz['MARKA'] . " " . $voz['MODEL'] ?>
                </option>
              <?php endforeach; ?>
            </select>
          </div>
          <div class="mb-3">
              <label class="form-label">Datum preuzimanja</label>
              <input type="date" name="datum_preuzimanja" class="form-control" required>
          </div>
          <div class="mb-3">
              <label class="form-label">Datum povratka</label>
              <input type="date" name="datum_povratka" class="form-control" required>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Otkaži</button>
          <button type="submit" name="dodaj_rezervaciju" class="btn btn-primary">Dodaj rezervaciju</button>
        </div>
      </form>
    </div>
  </div>
</div>

</body>
</html>