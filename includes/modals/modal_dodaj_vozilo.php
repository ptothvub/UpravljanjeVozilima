<div class="modal fade" id="addVehicleModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Dodaj novo vozilo</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Marka</label>
            <input type="text" name="marka" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Model</label>
            <input type="text" name="model" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Registracija</label>
            <input type="text" name="registracija" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Kilometraža</label>
            <input type="number" step="0.01" name="kilometraza" class="form-control" required>
          </div>

          <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select">
              <option value="DOSTUPAN">Dostupan</option>
              <option value="NA PUTU">Na putu</option>
              <option value="NA SERVISU">Na servisu</option>
            </select>
          </div>

        </div>

        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Odustani</button>
          <button type="submit" name="dodaj_vozilo" class="btn btn-success btn-sm">
            <i class="bi bi-check-circle me-1"></i> Spremi
          </button>
        </div>

      </form>

    </div>
  </div>
</div>
