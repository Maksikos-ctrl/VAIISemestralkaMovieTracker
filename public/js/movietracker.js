/**
 * MovieTracker – klientská logika (JavaScript).
 * Čiastočne vygenerované pomocou AI (Claude), upravené.
 *
 * Obsahuje tri nezávislé triedy:
 *  - MovieList      – živé vyhľadávanie a triedenie filmov na stránke „Môj zoznam“ bez načítania stránky,
 *  - ConfirmButtons – potvrdenie nebezpečných akcií (mazanie) pomocou atribútu data-confirm,
 *  - MovieForm      – náhľad hviezdičiek hodnotenia a počítadlo znakov vo formulári filmu.
 * Každá trieda sa inicializuje len vtedy, keď sa na stránke nachádzajú jej prvky.
 */

/** Živé filtrovanie a triedenie zoznamu filmov. */
class MovieList {
    constructor(list) {
        this.list = list;
        this.items = Array.from(list.querySelectorAll('.movie'));
        this.originalOrder = [...this.items];
        this.search = document.getElementById('search');
        this.sort = document.getElementById('sort');
        this.counter = document.getElementById('movie-count');
        this.empty = document.getElementById('no-results');
        this.bindEvents();
        this.update();
    }

    bindEvents() {
        // Vyhľadávanie reaguje na každé stlačenie klávesu
        this.search.addEventListener('input', () => this.update());
        this.sort.addEventListener('change', () => this.update());
        // Escape v poli vyhľadávania vymaže text
        this.search.addEventListener('keydown', (event) => {
            if (event.key === 'Escape') {
                this.search.value = '';
                this.update();
            }
        });
    }

    /** Zistí, či film zodpovedá hľadanému výrazu (názov, žánre alebo poznámka). */
    matches(item, query) {
        const text = `${item.dataset.title} ${item.dataset.genres} ${item.dataset.note}`;
        return text.toLowerCase().includes(query);
    }

    /** Porovnávacia funkcia podľa zvoleného kritéria triedenia. */
    comparator() {
        switch (this.sort.value) {
            case 'title':
                return (a, b) => a.dataset.title.localeCompare(b.dataset.title, 'sk');
            case 'year':
                return (a, b) => Number(b.dataset.year) - Number(a.dataset.year);
            case 'rating':
                return (a, b) => Number(b.dataset.rating) - Number(a.dataset.rating);
            default:
                return null;
        }
    }

    /** Prekreslí zoznam podľa aktuálneho hľadania a triedenia. */
    update() {
        const query = this.search.value.trim().toLowerCase();
        const compare = this.comparator();
        const ordered = compare ? [...this.items].sort(compare) : this.originalOrder;

        let visible = 0;
        ordered.forEach((item) => {
            const show = this.matches(item, query);
            item.hidden = !show;
            if (show) {
                visible++;
            }
            this.list.appendChild(item); // presunie prvok na správne miesto
        });

        this.counter.textContent = `Zobrazené ${visible} z ${this.items.length}`;
        this.empty.hidden = visible > 0;
    }
}

/** Žiada o potvrdenie pri odoslaní formulára s atribútom data-confirm. */
class ConfirmButtons {
    constructor(forms) {
        forms.forEach((form) => {
            form.addEventListener('submit', (event) => {
                if (!window.confirm(form.dataset.confirm)) {
                    event.preventDefault();
                }
            });
        });
    }
}

/** Pomôcky vo formulári filmu: náhľad hviezdičiek a počítadlo znakov poznámky. */
class MovieForm {
    constructor(form) {
        this.rating = form.querySelector('#rating');
        this.note = form.querySelector('#note');
        this.preview = form.querySelector('#rating-preview');
        this.noteCounter = form.querySelector('#note-counter');
        this.rating.addEventListener('change', () => this.showStars());
        this.note.addEventListener('input', () => this.showLength());
        this.showStars();
        this.showLength();
    }

    showStars() {
        const value = Number(this.rating.value) || 0;
        this.preview.textContent = value ? '★'.repeat(value) + '☆'.repeat(5 - value) : 'Bez hodnotenia';
    }

    showLength() {
        const max = Number(this.note.maxLength);
        const left = max - this.note.value.length;
        this.noteCounter.textContent = `Zostáva ${left} znakov`;
        this.noteCounter.classList.toggle('warn', left < 20);
    }
}

// Inicializácia po načítaní stránky
document.addEventListener('DOMContentLoaded', () => {
    const list = document.querySelector('.movie-list');
    if (list && document.getElementById('search')) {
        new MovieList(list);
    }
    new ConfirmButtons(document.querySelectorAll('form[data-confirm]'));
    const form = document.querySelector('.movie-form[data-movie-form]');
    if (form) {
        new MovieForm(form);
    }
});
