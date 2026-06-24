/* ハンバーガーメニュー開閉
***************************************************************/
function toggleHeader() {
    document.querySelector('header').classList.toggle('is-open');
}

document.querySelector('.header__toggle').addEventListener('click', function () {
    this.classList.toggle('is-open');
    toggleHeader();
});

document.querySelector('.btn--contact').addEventListener('click', function () {
    this.classList.toggle('is-open');
    toggleHeader();
    document.querySelector('.header__toggle').classList.remove('is-open');
});
