<?if(!defined("B_PROLOG_INCLUDED") || B_PROLOG_INCLUDED!==true)die();?>

<div class="cookie-notice" id="cookieNotice">
    <div class="cookie-notice__container">
        <div class="cookie-notice__content">
            <p class="cookie-notice__text">
                Мы используем файлы cookie для улучшения работы сайта. Продолжая использовать наш сайт, вы соглашаетесь с
                <a href="/privacy-policy/" class="cookie-notice__link">политикой обработки персональных данных</a>.
            </p>
        </div>
        <div class="cookie-notice__actions">
            <button class="cookie-notice__btn" id="cookieNoticeAccept">Принять</button>
        </div>
        <button class="cookie-notice__close" id="cookieNoticeClose" aria-label="Закрыть">×</button>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function() {
    const cookieNotice = document.getElementById('cookieNotice');
    const acceptBtn = document.getElementById('cookieNoticeAccept');
    const closeBtn = document.getElementById('cookieNoticeClose');

    if (!getCookie('cookie_accepted')) {
        setTimeout(function() {
            cookieNotice.classList.add('show');
        }, 1000);
    }

    function setCookie(name, value, days) {
        const date = new Date();
        date.setTime(date.getTime() + (days * 24 * 60 * 60 * 1000));
        const expires = "; expires=" + date.toUTCString();
        document.cookie = name + "=" + value + expires + "; path=/";
    }

    function getCookie(name) {
        const matches = document.cookie.match(new RegExp(
            "(?:^|; )" + name.replace(/([\.$?*|{}\(\)\[\]\\\/\+^])/g, '\\$1') + "=([^;]*)"
        ));
        return matches ? decodeURIComponent(matches[1]) : undefined;
    }

    function hideNotice() {
        cookieNotice.classList.remove('show');
    }

    acceptBtn.addEventListener('click', hideNotice);
    closeBtn.addEventListener('click', hideNotice);
});
</script>
