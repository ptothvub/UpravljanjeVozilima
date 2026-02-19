<div class="modal fade" id="userModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">

      <form method="POST">

        <div class="modal-header">
          <h5 class="modal-title">Dodaj novog korisnika</h5>
          <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
        </div>

        <div class="modal-body">

          <div class="mb-3">
            <label class="form-label">Ime</label>
            <input type="text" name="ime" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Prezime</label>
            <input type="text" name="prezime" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control" required>
        </div>
        <div class="mb-3">
            <label class="form-label">Uloga</label>
            <select name="uloga" class="form-select" required>
                <option value="">Odaberi ulogu</option>
                <option value="admin">Admin</option>
                <option value="korisnik">Korisnik</option>
            </select>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary btn-sm" data-bs-dismiss="modal">Odustani</button>
          <button type="submit" name="dodaj_korisnika" class="btn btn-success btn-sm">
            <i class="bi bi-check-circle me-1"></i> Spremi
          </button>
        </div>
        </form>
    </div>
    </div>
</div>