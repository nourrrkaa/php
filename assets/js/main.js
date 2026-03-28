// ============================================================
// 🌸 Fleurs & Plantes — Main JavaScript
// ============================================================

document.addEventListener('DOMContentLoaded', () => {

    // ----------------------------------------------------------
    // 1. Password visibility toggle
    // ----------------------------------------------------------
    document.querySelectorAll('[id^="toggle-password"]').forEach(btn => {
        btn.addEventListener('click', () => {
            const input = btn.previousElementSibling ?? btn.parentElement.querySelector('input');
            if (!input) return;
            const isHidden = input.type === 'password';
            input.type    = isHidden ? 'text' : 'password';
            btn.textContent = isHidden ? '🙈' : '👁️';
        });
    });

    // ----------------------------------------------------------
    // 2. Password strength meter (inscription page)
    // ----------------------------------------------------------
    const pwdInput    = document.getElementById('mot_de_passe');
    const strengthBar = document.getElementById('strength-fill');
    const strengthTxt = document.getElementById('strength-text');

    if (pwdInput && strengthBar) {
        pwdInput.addEventListener('input', () => {
            const val = pwdInput.value;
            let score = 0;
            if (val.length >= 8)             score++;
            if (/[A-Z]/.test(val))           score++;
            if (/[0-9]/.test(val))           score++;
            if (/[^a-zA-Z0-9]/.test(val))   score++;

            const levels = [
                { pct: '0%',   color: '#e5e5e5', label: '' },
                { pct: '25%',  color: '#e74c3c', label: '🔴 Très faible' },
                { pct: '50%',  color: '#f39c12', label: '🟡 Moyen' },
                { pct: '75%',  color: '#2ecc71', label: '🟢 Fort' },
                { pct: '100%', color: '#27ae60', label: '✅ Très fort' },
            ];

            const lvl = levels[score] ?? levels[0];
            strengthBar.style.width       = lvl.pct;
            strengthBar.style.background  = lvl.color;
            if (strengthTxt) strengthTxt.textContent = lvl.label;
        });
    }

    // ----------------------------------------------------------
    // 3. Password match checker (inscription page)
    // ----------------------------------------------------------
    const confirmInput = document.getElementById('mot_de_passe_confirm');
    const matchMsg     = document.getElementById('match-msg');

    if (confirmInput && matchMsg) {
        const check = () => {
            if (!confirmInput.value) { matchMsg.textContent = ''; return; }
            const match = pwdInput?.value === confirmInput.value;
            matchMsg.textContent = match ? '✅ Les mots de passe correspondent' : '❌ Les mots de passe ne correspondent pas';
            matchMsg.style.color = match ? '#065f46' : '#9b1c1c';
        };
        confirmInput.addEventListener('input', check);
        pwdInput?.addEventListener('input', check);
    }

    // ----------------------------------------------------------
    // 4. Navbar scroll shadow
    // ----------------------------------------------------------
    const navbar = document.getElementById('navbar');
    if (navbar) {
        window.addEventListener('scroll', () => {
            navbar.style.boxShadow = window.scrollY > 10
                ? '0 4px 24px rgba(26,60,52,.12)'
                : '';
        });
    }

    // ----------------------------------------------------------
    // 5. Cart quantity live update (index & catalogue pages)
    // ----------------------------------------------------------
    document.querySelectorAll('form[action="/actions/add_to_cart.php"]').forEach(form => {
        form.addEventListener('submit', async (e) => {
            e.preventDefault();
            const btn = form.querySelector('button[type="submit"]');
            const orig = btn.textContent;
            btn.textContent = '⏳ Ajout…';
            btn.disabled = true;

            try {
                const res  = await fetch(form.action, { method: 'POST', body: new FormData(form) });
                const data = await res.json();

                if (data.success) {
                    btn.textContent = '✅ Ajouté !';
                    // Update cart count badge in navbar
                    const badge = document.getElementById('cart-count');
                    if (badge) {
                        badge.textContent = data.cart_total;
                    } else if (data.cart_total > 0) {
                        const cartLink = document.getElementById('cart-link');
                        if (cartLink) {
                            const span = document.createElement('span');
                            span.id        = 'cart-count';
                            span.className = 'cart-count';
                            span.textContent = data.cart_total;
                            cartLink.appendChild(span);
                        }
                    }
                } else {
                    btn.textContent = '❌ Erreur';
                }
            } catch {
                btn.textContent = '❌ Erreur réseau';
            }

            setTimeout(() => {
                btn.textContent = orig;
                btn.disabled = false;
            }, 2000);
        });
    });

    // ----------------------------------------------------------
    // 6. Auto-dismiss flash alerts
    // ----------------------------------------------------------
    document.querySelectorAll('.alert').forEach(alert => {
        setTimeout(() => {
            alert.style.transition = 'opacity .5s';
            alert.style.opacity    = '0';
            setTimeout(() => alert.remove(), 500);
        }, 4000);
    });

    // ----------------------------------------------------------
    // 7. Scroll-triggered fade-in-up animations
    // ----------------------------------------------------------
    const observer = new IntersectionObserver((entries) => {
        entries.forEach(entry => {
            if (entry.isIntersecting) {
                entry.target.style.opacity    = '1';
                entry.target.style.transform  = 'translateY(0)';
                observer.unobserve(entry.target);
            }
        });
    }, { threshold: 0.1 });

    document.querySelectorAll('.card').forEach(card => {
        card.style.opacity   = '0';
        card.style.transform = 'translateY(20px)';
        card.style.transition = 'opacity .4s ease, transform .4s ease';
        observer.observe(card);
    });

});
