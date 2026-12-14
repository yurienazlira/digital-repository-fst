<script>
document.addEventListener('DOMContentLoaded', function () {

    const container = document.getElementById('authors-container');
    const addButton = document.getElementById('add-author');
    const template = document.getElementById('author-template');

    if (!container || !addButton || !template) {
        return;
    }

    function getCards() {
        return Array.from(
            container.querySelectorAll('.document-author-card')
        );
    }

    function updateAuthors() {

        const cards = getCards();

        cards.forEach((card, index) => {

            const number = card.querySelector('.author-number');

            number.textContent = 'Penulis ' + (index + 1);

            // Menjaga nomor indeks tetap berurutan.
            card.querySelectorAll('[name]').forEach((field) => {

                field.name = field.name.replace(
                    /authors\[\d+\]/,
                    'authors[' + index + ']'
                );

            });

            const removeButton = card.querySelector('.remove-author');

            removeButton.disabled = cards.length <= 1;

        });

        addButton.disabled = cards.length >= 20;
    }

    // Menambahkan penulis.
    addButton.addEventListener('click', function () {

        const cards = getCards();

        if (cards.length >= 20) {
            return;
        }

        const index = cards.length;

        const html = template.innerHTML.replace(
            /__INDEX__/g,
            index
        );

        const wrapper = document.createElement('div');

        wrapper.innerHTML = html.trim();

        const newCard = wrapper.firstElementChild;

        container.appendChild(newCard);

        updateAuthors();

    });

    // Menghapus penulis.
    container.addEventListener('click', function (event) {

        const button = event.target.closest('.remove-author');

        if (!button) {
            return;
        }

        const cards = getCards();

        if (cards.length <= 1) {
            return;
        }

        const card = button.closest('.document-author-card');

        card.remove();

        updateAuthors();

    });

    // Inisialisasi formulir.
    updateAuthors();

});
</script>
