'use strict';
const questionForm = document.querySelector('[data-question-form]');
if (questionForm) {
    const title = questionForm.elements.title;
    const body = questionForm.elements.body;
    const image = questionForm.elements.image;
    const counter = document.querySelector('#counter');
    const update = () => {
        const titleLength = Array.from(title.value.trim()).length;
        const bodyLength = Array.from(body.value.trim()).length;
        title.setCustomValidity(titleLength >= 8 && titleLength <= 180 ? '' : 'Başlık 8–180 karakter olmalı.');
        body.setCustomValidity(bodyLength >= 15 && bodyLength <= 10000 ? '' : 'Soru 15–10.000 karakter olmalı.');
        counter.textContent = bodyLength.toLocaleString('tr-TR') + ' / 10.000 karakter';
        const file = image.files[0];
        image.setCustomValidity(file && file.size > 1048576 ? 'Dosya en fazla 1 MB olabilir.' : '');
    };
    questionForm.addEventListener('input', update);
    image.addEventListener('change', update);
    questionForm.addEventListener('submit', event => {
        update();
        if (!questionForm.reportValidity()) event.preventDefault();
    });
    update();
}
document.querySelectorAll('[data-confirm]').forEach(form =>
    form.addEventListener('submit', event => {
        if (!window.confirm(form.dataset.confirm)) event.preventDefault();
    })
);
