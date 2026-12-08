document.addEventListener('DOMContentLoaded', () => {
    const selectTerrain = document.getElementById('terrain');
    const selectFormule = document.getElementById('formule');
    const affichageTotal = document.getElementById('prix-total');

    if (selectTerrain && selectFormule && affichageTotal) {
        function calculerTotal() {
            const prixTerrain = parseFloat(selectTerrain.options[selectTerrain.selectedIndex].dataset.prix) || 0;
            const prixFormule = parseFloat(selectFormule.options[selectFormule.selectedIndex].dataset.prix) || 0;
            affichageTotal.textContent = (prixTerrain + prixFormule).toFixed(2).replace('.00', '');
        }

        selectTerrain.addEventListener('change', calculerTotal);
        selectFormule.addEventListener('change', calculerTotal);
        calculerTotal();
    }
});
