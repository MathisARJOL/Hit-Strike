document.addEventListener('DOMContentLoaded', () => {
    const selectTerrain = document.getElementById('terrain');
    const selectFormule = document.getElementById('formule');
    const checkboxesSupp = document.querySelectorAll('.option-supp');
    const affichageTotal = document.getElementById('prix-total');

    if (selectTerrain && selectFormule && affichageTotal) {
        function calculerTotal() {
            const prixTerrain = parseFloat(selectTerrain.options[selectTerrain.selectedIndex].dataset.prix) || 0;
            const prixFormule = parseFloat(selectFormule.options[selectFormule.selectedIndex].dataset.prix) || 0;
            
            let prixSupp = 0;
            checkboxesSupp.forEach((cb) => {
                if (cb.checked) {
                    prixSupp += parseFloat(cb.dataset.prix) || 0;
                }
            });

            const total = prixTerrain + prixFormule + prixSupp;
            affichageTotal.textContent = total.toFixed(2).replace('.00', '');
        }

        selectTerrain.addEventListener('change', calculerTotal);
        selectFormule.addEventListener('change', calculerTotal);
        checkboxesSupp.forEach((cb) => cb.addEventListener('change', calculerTotal));
        
        calculerTotal();
    }
});
