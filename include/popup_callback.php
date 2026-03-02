<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="popup-overlay" id="callbackPopup">
    <div class="popup-container">
        <div class="popup-header">
            <h3>Заказать звонок</h3>
            <button class="popup-close">&times;</button>
        </div>
        <div class="popup-body">
            <form class="callback-form" id="callbackForm">
                <input type="text" name="name" placeholder="Ваше имя" required>
                <input type="tel" name="phone" placeholder="Ваш телефон" required>
                <button type="submit" class="submit-btn">Отправить</button>
            </form>
            <div class="form-message"></div>
        </div>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const popup = document.getElementById('callbackPopup');
    const callButtons = document.querySelectorAll('.call');
    const closeBtn = popup.querySelector('.popup-close');
    const form = document.getElementById('callbackForm');
    const formMessage = document.querySelector('.form-message');

    callButtons.forEach(button => {
        button.addEventListener('click', function(e) {
            e.preventDefault();
            popup.classList.add('active');
            document.body.style.overflow = 'hidden';
            if (form) form.reset();
            if (formMessage) formMessage.innerHTML = '';
        });
    });

    function closePopup() {
        popup.classList.remove('active');
        document.body.style.overflow = '';
    }

    if (closeBtn) closeBtn.addEventListener('click', closePopup);

    popup.addEventListener('click', function(e) {
        if (e.target === popup) {
            closePopup();
        }
    });

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && popup.classList.contains('active')) {
            closePopup();
        }
    });

    if (form) {
        form.addEventListener('submit', function(e) {
            e.preventDefault();

            const formData = new FormData(form);
            formData.append('ajax', 'Y');

            fetch('/ajax/send_callback.php', {
                method: 'POST',
                body: formData
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    formMessage.innerHTML = '<div class="success">Спасибо! Мы перезвоним вам в ближайшее время.</div>';
                    form.reset();
                    setTimeout(closePopup, 3000);
                } else {
                    formMessage.innerHTML = '<div class="error">Ошибка. Пожалуйста, попробуйте позже.</div>';
                }
            })
            .catch(error => {
                formMessage.innerHTML = '<div class="error">Произошла ошибка. Попробуйте снова.</div>';
            });
        });
    }
});
</script>
