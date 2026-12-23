document.addEventListener('DOMContentLoaded', () => {
    const guides = window.supportGuides || [];
    const modalElement = document.getElementById('supportGuideModal');
    if (!modalElement || guides.length === 0) {
        return;
    }

    const modal = bootstrap.Modal.getOrCreateInstance(modalElement);
    const titleNumber = document.getElementById('supportModalNumber');
    const titleText = document.getElementById('supportModalTitleText');
    const current = document.getElementById('supportModalCurrent');
    const image = document.getElementById('supportModalImage');
    const modalBody = modalElement.querySelector('.support-modal-body');
    const readButton = document.getElementById('supportModalRead');
    const zoomButton = document.getElementById('supportModalZoom');
    const readCount = document.getElementById('supportReadCount');
    const readKey = 'support-guides-read';
    let activeIndex = 0;

    const getReadGuides = () => {
        try {
            return JSON.parse(localStorage.getItem(readKey) || '[]');
        } catch {
            return [];
        }
    };

    const saveReadGuides = (readGuides) => {
        localStorage.setItem(readKey, JSON.stringify(readGuides));
    };

    const syncReadState = () => {
        const readGuides = getReadGuides();
        const isRead = readGuides.includes(activeIndex);
        readButton.classList.toggle('is-read', isRead);
        readButton.textContent = isRead ? 'Đã đọc' : 'Đánh dấu đã đọc';

        document.querySelectorAll('[data-guide-index]').forEach((card) => {
            const cardIndex = Number(card.dataset.guideIndex);
            const badge = card.querySelector('.support-card-read');
            badge.hidden = !readGuides.includes(cardIndex);
        });

        if (readCount) {
            readCount.textContent = String(readGuides.length);
        }
    };

    const renderGuide = (index) => {
        activeIndex = (index + guides.length) % guides.length;
        const guide = guides[activeIndex];

        titleNumber.textContent = guide.number;
        titleText.textContent = guide.title;
        current.textContent = String(activeIndex + 1);
        image.src = `/img/supports/${guide.image}`;
        image.alt = `Hướng dẫn ${guide.number}: ${guide.title}`;

        modalBody.classList.remove('is-zoomed');
        zoomButton.setAttribute('aria-pressed', 'false');
        zoomButton.textContent = 'Phóng to';
        syncReadState();
    };

    document.querySelectorAll('[data-guide-index]').forEach((card) => {
        card.addEventListener('click', () => {
            renderGuide(Number(card.dataset.guideIndex));
            modal.show();
        });
    });

    document.getElementById('supportModalPrevious').addEventListener('click', () => {
        renderGuide(activeIndex - 1);
    });

    document.getElementById('supportModalNext').addEventListener('click', () => {
        renderGuide(activeIndex + 1);
    });

    zoomButton.addEventListener('click', () => {
        const isZoomed = modalBody.classList.toggle('is-zoomed');
        zoomButton.setAttribute('aria-pressed', String(isZoomed));
        zoomButton.textContent = isZoomed ? 'Thu nhỏ' : 'Phóng to';
    });

    readButton.addEventListener('click', () => {
        const readGuides = getReadGuides();
        if (readGuides.includes(activeIndex)) {
            saveReadGuides(readGuides.filter((index) => index !== activeIndex));
        } else {
            saveReadGuides([...readGuides, activeIndex]);
        }
        syncReadState();
    });

    modalElement.addEventListener('keydown', (event) => {
        if (event.key === 'ArrowLeft') {
            renderGuide(activeIndex - 1);
        }
        if (event.key === 'ArrowRight') {
            renderGuide(activeIndex + 1);
        }
    });

    syncReadState();
});
