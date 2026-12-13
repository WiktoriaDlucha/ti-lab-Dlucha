const przycisk = document.querySelector('.menu-przycisk-mob');
const menu = document.querySelector(".menu");

przycisk.addEventListener('click', function () {
    const otwarte = menu.classList.toggle('otwarte');

    przycisk.setAttribute('aria-expanded', otwarte);
});

const statusInfo = document.querySelector('#status');
const tabela = document.querySelector('#tabela-cennika');

async function wczytajUslugi() {
    try {
        const odpowiedz = await fetch('api.php');

        if (!odpowiedz.ok) {
            throw new Error('HTTP ' + odpowiedz.status);
        }

        const uslugi = await odpowiedz.json();

        tabela.textContent = '';

        uslugi.forEach(function (usluga) {
            const wiersz = document.createElement('tr');

            const nazwa = document.createElement('td');
            nazwa.textContent = usluga.nazwa;

            const opis = document.createElement('td');
            opis.textContent = usluga.opis;

            const cena = document.createElement('td');
            cena.textContent = usluga.cena + ' zł';

            wiersz.append(nazwa, opis, cena);
            tabela.append(wiersz);
        });

        statusInfo.textContent = '';
    } catch (blad) {
        statusInfo.textContent = 'Nie udało się wczytać cennika.';
    }
}

wczytajUslugi();
