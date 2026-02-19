//cekaj da se html ucita prije pokretanja js-a

//funkcija za pretragu svih tablica koje su na stranici
//sjeti se @FXML, slicno je
//dohvati sve sto ima table-search atribut, tolower
//dohvati tablicu kojoj saljem podatak, puni po redovima
document.addEventListener("DOMContentLoaded", function() {
    
    const searchInputs = document.querySelectorAll('.table-search');

    searchInputs.forEach(input => {
        
        input.addEventListener("keyup", function() {
            
            const filter = this.value.toLowerCase();
            const targetId = this.getAttribute('data-target'); 

            const table = document.querySelector(targetId);        
            const rows = table.querySelector("tbody").rows;

            for (let i = 0; i < rows.length; i++) {
                
                const rowText = rows[i].textContent.toLowerCase();
                
                if (rowText.includes(filter)) {
                    rows[i].style.display = "";
                } else {
                    rows[i].style.display = "none";
                }
            }
        });
    });
});

//funkcija za promjenu teme, spremam u localstorage
//native kod adminlte-a
document.addEventListener("DOMContentLoaded", function() {
    
    
    const themeToggle = document.getElementById("theme-toggle");
    const themeIcon = document.getElementById("theme-icon");
    const htmlElement = document.documentElement;

    const applyTheme = (theme) => {
        htmlElement.setAttribute("data-bs-theme", theme);
        if (themeIcon) {
            themeIcon.className = theme === "dark" ? "bi bi-moon-stars-fill" : "bi bi-sun-fill";
        }
        localStorage.setItem("theme", theme);
    };

    if (themeToggle) {
        themeToggle.addEventListener("click", () => {
            const currentTheme = htmlElement.getAttribute("data-bs-theme");
            const newTheme = currentTheme === "dark" ? "light" : "dark";
            applyTheme(newTheme);
        });
    }

    const savedTheme = localStorage.getItem("theme") || "light";
    applyTheme(savedTheme);

});

//uvoz sweetalert-a
document.addEventListener("DOMContentLoaded", function() {
    const urlParams = new URLSearchParams(window.location.search);

    if (urlParams.has('success')) {
        Swal.fire({
            icon: 'success',
            title: 'Uspjeh',
            text: "Podatak je uspješno spremljen!",
            confirmButtonText: 'OK',
            color: '#3085d6',
            background: '#f0f0f0',
            timer: 3000,
            timerProgressBar: true,
            confirmButtonColor: '#3085d6'
        }).then (() => {
            window.history.replaceState({}, document.title, window.location.pathname);
        });
    }
});