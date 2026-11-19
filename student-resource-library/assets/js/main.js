document.addEventListener('DOMContentLoaded', function () {

    var toggle = document.getElementById('navToggle');
    var nav = document.getElementById('mainNav');
    if (toggle && nav) {
        toggle.addEventListener('click', function () {
            var open = nav.classList.toggle('open');
            toggle.setAttribute('aria-expanded', open ? 'true' : 'false');
        });
    }

    document.querySelectorAll('.flash-success').forEach(function (box) {
        setTimeout(function () {
            box.classList.add('fade-out');
            setTimeout(function () { box.remove(); }, 700);
        }, 4500);
    });

    function showError(form, message) {
        var out = form.querySelector('#formError');
        if (out) { out.textContent = message; }
    }
    function isEmail(v) { return /^[^\s@]+@[^\s@]+\.[^\s@]+$/.test(v); }

    var loginForm = document.getElementById('loginForm');
    if (loginForm) {
        loginForm.addEventListener('submit', function (ev) {
            var email = loginForm.email.value.trim();
            if (!isEmail(email)) { ev.preventDefault(); showError(loginForm, 'Enter a valid email address.'); }
            else if (!loginForm.password.value) { ev.preventDefault(); showError(loginForm, 'Enter your password.'); }
        });
    }

    var regForm = document.getElementById('registerForm');
    if (regForm) {
        var pw = document.getElementById('password');
        var meter = document.getElementById('strength');
        pw.addEventListener('input', function () {
            var v = pw.value, score = 0;
            if (v.length >= 6) score++;
            if (v.length >= 10) score++;
            if (/[A-Z]/.test(v) && /[a-z]/.test(v)) score++;
            if (/\d/.test(v)) score++;
            if (/[^A-Za-z0-9]/.test(v)) score++;
            if (!v) { meter.textContent = ''; meter.className = 'strength'; return; }
            var level = score <= 2 ? 'weak' : (score <= 3 ? 'medium' : 'strong');
            meter.textContent = 'Password strength: ' + level;
            meter.className = 'strength ' + level;
        });
        regForm.addEventListener('submit', function (ev) {
            var msg = '';
            if (regForm.name.value.trim().length < 3) msg = 'Enter your full name.';
            else if (!/^[A-Za-z0-9]{8,15}$/.test(regForm.enrollment_no.value.trim())) msg = 'Enter a valid enrollment number, for example 0832CS241049.';
            else if (!isEmail(regForm.email.value.trim())) msg = 'Enter a valid email address.';
            else if (pw.value.length < 6) msg = 'Password must have at least 6 characters.';
            else if (pw.value !== regForm.confirm.value) msg = 'The two passwords do not match.';
            if (msg) { ev.preventDefault(); showError(regForm, msg); }
        });
    }

    var uploadForm = document.getElementById('uploadForm');
    if (uploadForm) {
        var fileInput = document.getElementById('fileInput');
        var info = document.getElementById('fileInfo');
        var allowed = ['pdf', 'doc', 'docx', 'ppt', 'pptx', 'txt', 'zip', 'jpg', 'jpeg', 'png'];
        var maxBytes = 5 * 1024 * 1024;

        function checkFile() {
            if (!fileInput.files.length) { info.textContent = 'No file chosen'; return ''; }
            var f = fileInput.files[0];
            var ext = f.name.split('.').pop().toLowerCase();
            info.textContent = f.name + ' (' + (f.size / 1024).toFixed(1) + ' KB)';
            if (allowed.indexOf(ext) === -1) return 'This file type is not allowed.';
            if (f.size > maxBytes) return 'The file is larger than 5 MB.';
            return '';
        }
        fileInput.addEventListener('change', function () { showError(uploadForm, checkFile()); });

        uploadForm.addEventListener('submit', function (ev) {
            var msg = '';
            if (uploadForm.title.value.trim().length < 5) msg = 'Title must have at least 5 characters.';
            else if (uploadForm.description.value.trim().length < 15) msg = 'Add a description of at least 15 characters.';
            else if (!fileInput.files.length && !uploadForm.link.value.trim()) msg = 'Attach a file or paste a link.';
            else msg = checkFile();
            if (msg) { ev.preventDefault(); showError(uploadForm, msg); }
        });
    }

    var reqForm = document.getElementById('requestForm');
    if (reqForm) {
        reqForm.addEventListener('submit', function (ev) {
            if (reqForm.title.value.trim().length < 5 || reqForm.description.value.trim().length < 10) {
                ev.preventDefault();
                showError(reqForm, 'Add a title (5+ characters) and details (10+ characters).');
            }
        });
    }
    var body = document.getElementById('commentBody');
    var counter = document.getElementById('commentCount');
    if (body && counter) {
        body.addEventListener('input', function () { counter.textContent = body.value.length; });
    }

    var starBox = document.getElementById('starInput');
    if (starBox) {
        starBox.closest('form').addEventListener('submit', function (ev) {
            if (!starBox.querySelector('input:checked')) {
                ev.preventDefault();
                alert('Please choose a star rating first.');
            }
        });
    }

    var live = document.getElementById('liveFilter');
    var grid = document.getElementById('resourceGrid');
    if (live && grid) {
        var cards = grid.querySelectorAll('.resource-card');
        var count = document.getElementById('visibleCount');
        var none = document.getElementById('noLive');
        live.addEventListener('input', function () {
            var term = live.value.trim().toLowerCase(), shown = 0;
            cards.forEach(function (card) {
                var match = card.getAttribute('data-search').indexOf(term) !== -1;
                card.classList.toggle('hidden', !match);
                if (match) shown++;
            });
            count.textContent = shown;
            none.classList.toggle('hidden', shown !== 0);
        });
    }
});
