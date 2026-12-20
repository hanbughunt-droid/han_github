document.addEventListener('DOMContentLoaded', () => {
    // 1. Mobile Menu Toggle
    const mobileToggle = document.getElementById('mobileToggle');
    const navLinks = document.getElementById('navLinks');

    if (mobileToggle && navLinks) {
        mobileToggle.addEventListener('click', () => {
            navLinks.classList.toggle('active');
        });
    }

    // 2. Filter Project Kategori
    const filterBtns = document.querySelectorAll('.filter-btn');
    const projectCards = document.querySelectorAll('.project-card');

    filterBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            filterBtns.forEach(b => b.classList.remove('active'));
            btn.classList.add('active');

            const filterVal = btn.getAttribute('data-filter');

            projectCards.forEach(card => {
                const cardCat = card.getAttribute('data-category');
                if (filterVal === 'all' || cardCat === filterVal) {
                    card.style.display = 'flex';
                } else {
                    card.style.display = 'none';
                }
            });
        });
    });

    // 3. Modal Spec Sheet Project
    const specModal = document.getElementById('specModal');
    const closeModal = document.getElementById('closeModal');
    const specButtons = document.querySelectorAll('.btn-spec');

    specButtons.forEach(btn => {
        btn.addEventListener('click', () => {
            document.getElementById('mTitle').textContent = btn.dataset.title;
            document.getElementById('mCar').textContent = `${btn.dataset.car} (${btn.dataset.year})`;
            document.getElementById('mCat').textContent = btn.dataset.cat;
            document.getElementById('mDesc').textContent = btn.dataset.desc;
            document.getElementById('mImg').src = btn.dataset.img;

            // Pecah string specs berdasarkan tanda '|' menjadi list rapi
            const specsList = document.getElementById('mSpecsList');
            specsList.innerHTML = '';
            const specItems = btn.dataset.specs.split('|');
            specItems.forEach(item => {
                const li = document.createElement('li');
                li.textContent = item.trim();
                specsList.appendChild(li);
            });

            specModal.classList.add('show');
        });
    });

    if (closeModal) {
        closeModal.addEventListener('click', () => {
            specModal.classList.remove('show');
        });
    }

    if (specModal) {
        specModal.addEventListener('click', (e) => {
            if (e.target === specModal) {
                specModal.classList.remove('show');
            }
        });
    }
});
