document.addEventListener('DOMContentLoaded', function () {

    var hamburger = document.querySelector('.hamburger');
    var navLinks = document.querySelector('.nav-links');

    if (hamburger && navLinks) {
        hamburger.addEventListener('click', function () {
            navLinks.classList.toggle('acik');
        });
    }

    var filtreBtnler = document.querySelectorAll('.filtre-btn');
    var podcastKartlar = document.querySelectorAll('.podcast-kart[data-kategori]');

    if (filtreBtnler.length > 0) {
        filtreBtnler.forEach(function (btn) {
            btn.addEventListener('click', function () {
                filtreBtnler.forEach(function (b) { b.classList.remove('aktif'); });
                btn.classList.add('aktif');

                var secili = btn.getAttribute('data-filtre');

                podcastKartlar.forEach(function (kart) {
                    if (secili === 'tumu') {
                        kart.style.display = 'block';
                    } else {
                        var kategori = kart.getAttribute('data-kategori');
                        kart.style.display = (kategori === secili) ? 'block' : 'none';
                    }
                });
            });
        });
    }

    document.querySelectorAll('.like-btn').forEach(function (btn) {
        btn.addEventListener('click', function () {
            var podcastId = btn.getAttribute('data-id');

            fetch('/like.php', {
                method: 'POST',
                headers: { 'Content-Type': 'application/x-www-form-urlencoded' },
                body: 'podcast_id=' + encodeURIComponent(podcastId)
            })
            .then(function (res) { return res.json(); })
            .then(function (data) {
                if (data.error === 'not_logged_in') {
                    window.location.href = '/login.php?redirect=' + encodeURIComponent(window.location.pathname + window.location.search);
                    return;
                }

                if (data.error) return;

                btn.classList.toggle('liked', data.liked);

                var countEl = btn.querySelector('.like-count');
                if (countEl) countEl.textContent = data.count;

                var labelEl = btn.querySelector('.like-label');
                if (labelEl) labelEl.textContent = data.liked ? 'Beğenildi' : 'Beğen';
            })
            .catch(function () {});
        });
    });

    var silButonlari = document.querySelectorAll('.sil-onay');
    silButonlari.forEach(function (btn) {
        btn.addEventListener('click', function (e) {
            var onay = confirm('Bu podcast\'i silmek istediğinize emin misiniz?');
            if (!onay) {
                e.preventDefault();
            }
        });
    });

    var mesajlar = document.querySelectorAll('.basari-mesaj, .hata-mesaj');
    mesajlar.forEach(function (mesaj) {
        setTimeout(function () {
            mesaj.style.transition = 'opacity 0.5s';
            mesaj.style.opacity = '0';
            setTimeout(function () { mesaj.style.display = 'none'; }, 500);
        }, 4000);
    });

});
