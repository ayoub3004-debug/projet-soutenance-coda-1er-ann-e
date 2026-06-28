document.addEventListener('DOMContentLoaded', function() {

    // Modal toggle
    window.toggleModal = function(id) {
        const modal = document.getElementById(id);
        if (!modal) return;
        modal.style.display = modal.style.display === 'none' ? 'flex' : 'none';
    };

    document.querySelectorAll('.modal-overlay').forEach(function(overlay) {
        overlay.addEventListener('click', function(e) {
            if (e.target === overlay) overlay.style.display = 'none';
        });
    });

    // Edit place
    window.editPlace = function(place) {
        document.getElementById('edit-id').value = place.id;
        document.getElementById('edit-numero').value = place.numero;
        document.getElementById('edit-type').value = place.type;
        document.getElementById('edit-tarif_heure').value = place.tarif_heure;
        document.getElementById('edit-tarif_nuit').value = place.tarif_nuit;
        document.getElementById('edit-tarif_weekend').value = place.tarif_weekend;
        document.getElementById('edit-description').value = place.description || '';
        toggleModal('modal-modifier');
    };

    // Select place from grid
    window.selectPlace = function(placeId) {
        const select = document.getElementById('place_id');
        if (select) {
            select.value = placeId;
            document.querySelectorAll('.place-card').forEach(function(c) { c.classList.remove('selected'); });
            event.currentTarget.classList.add('selected');
            checkDisponibilite();
        }
    };

    // Disponibilite check
    function checkDisponibilite() {
        const placeId = document.getElementById('place_id') ? document.getElementById('place_id').value : null;
        const debut = document.getElementById('date_debut') ? document.getElementById('date_debut').value : null;
        const fin = document.getElementById('date_fin') ? document.getElementById('date_fin').value : null;
        const box = document.getElementById('estimation');

        if (!placeId || !debut || !fin || !box) return;
        if (new Date(debut) >= new Date(fin)) return;

        const BASE_URL = document.querySelector('meta[name="base_url"]') ? document.querySelector('meta[name="base_url"]').content : '/parking/public/';

        fetch(BASE_URL + 'index.php?page=disponibilite&place_id=' + placeId + '&debut=' + encodeURIComponent(debut) + '&fin=' + encodeURIComponent(fin))
            .then(function(r) { return r.json(); })
            .then(function(data) {
                box.style.display = 'block';
                const dureeMs = new Date(fin) - new Date(debut);
                const heures = Math.floor(dureeMs / 3600000);
                const minutes = Math.floor((dureeMs % 3600000) / 60000);
                document.getElementById('duree-text').textContent = heures + 'h' + (minutes > 0 ? minutes + 'min' : '');
                document.getElementById('montant-text').textContent = data.disponible ? data.montant.toFixed(2) + '€' : '—';
                const dispoEl = document.getElementById('dispo-text');
                if (data.disponible) {
                    dispoEl.innerHTML = '<span style="color:#22c55e">✅ Place disponible</span>';
                } else {
                    dispoEl.innerHTML = '<span style="color:#ef4444">❌ Place non disponible pour ces dates</span>';
                }
            })
            .catch(function() {});
    }

    const dateDebut = document.getElementById('date_debut');
    const dateFin = document.getElementById('date_fin');
    const placeSelect = document.getElementById('place_id');

    if (dateDebut) dateDebut.addEventListener('change', checkDisponibilite);
    if (dateFin) dateFin.addEventListener('change', checkDisponibilite);
    if (placeSelect) placeSelect.addEventListener('change', checkDisponibilite);

    // Paiement methode toggle
    document.querySelectorAll('input[name="methode"]').forEach(function(radio) {
        radio.addEventListener('change', function() {
            const carteFields = document.getElementById('carte-fields');
            if (carteFields) {
                carteFields.style.display = this.value === 'carte' ? 'block' : 'none';
            }
        });
    });

    // Format carte number
    const carteNumero = document.getElementById('carte-numero');
    if (carteNumero) {
        carteNumero.addEventListener('input', function() {
            let val = this.value.replace(/\D/g, '').substring(0, 16);
            this.value = val.replace(/(.{4})/g, '$1 ').trim();
        });
    }

    // Table filter
    window.filterTable = function() {
        const search = document.getElementById('search-res') ? document.getElementById('search-res').value.toLowerCase() : '';
        const statut = document.getElementById('filter-statut') ? document.getElementById('filter-statut').value : '';
        const rows = document.querySelectorAll('#table-reservations tbody tr');
        rows.forEach(function(row) {
            const text = row.textContent.toLowerCase();
            const rowStatut = row.getAttribute('data-statut') || '';
            const matchSearch = !search || text.includes(search);
            const matchStatut = !statut || rowStatut === statut;
            row.style.display = matchSearch && matchStatut ? '' : 'none';
        });
    };

    // Auto-hide alerts
    document.querySelectorAll('.alert').forEach(function(alert) {
        setTimeout(function() {
            alert.style.opacity = '0';
            alert.style.transition = 'opacity 0.5s';
            setTimeout(function() { alert.style.display = 'none'; }, 500);
        }, 4000);
    });

});
