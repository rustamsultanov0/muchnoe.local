// Ждем, пока загрузится весь HTML
document.addEventListener("DOMContentLoaded", function() {
    
    // Находим все кнопки "В корзину"
    const addToCartButtons = document.querySelectorAll('.btn--card');

    // Для каждой кнопки добавляем событие клика
    addToCartButtons.forEach(button => {
        button.addEventListener('click', function() {
            // Меняем текст кнопки на время
            const originalText = this.innerText;
            this.innerText = 'Добавлено!';
            this.style.backgroundColor = '#F39746';
            this.style.color = '#FFFCF5';

            // Возвращаем все обратно через 1.5 секунды
            setTimeout(() => {
                this.innerText = originalText;
                this.style.backgroundColor = '#FFFCF5';
                this.style.color = '#3E2723';
            }, 1500);
        });
    });
});