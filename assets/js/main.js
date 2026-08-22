/**
 * BCA Digital Forensics Lab - Main JavaScript Engine
 * Theme Controller, Interactive Hash Calculator, UI Micro-tools
 */

document.addEventListener('DOMContentLoaded', () => {
    initTheme();
    initThemeToggle();
    initHashCalculator();
    initGlobalSearchHotkey();
});

// -------------------------------------------------------------------
// 1. Theme Controller (Dark / Light)
// -------------------------------------------------------------------
function initTheme() {
    const savedTheme = localStorage.getItem('bca_autopsy_theme') || 'dark';
    document.documentElement.setAttribute('data-theme', savedTheme);
    updateThemeIcon(savedTheme);
}

function initThemeToggle() {
    const toggleBtns = document.querySelectorAll('.btn-theme-toggle');
    toggleBtns.forEach(btn => {
        btn.addEventListener('click', () => {
            const currentTheme = document.documentElement.getAttribute('data-theme') || 'dark';
            const nextTheme = currentTheme === 'dark' ? 'light' : 'dark';
            document.documentElement.setAttribute('data-theme', nextTheme);
            localStorage.setItem('bca_autopsy_theme', nextTheme);
            updateThemeIcon(nextTheme);
        });
    });
}

function updateThemeIcon(theme) {
    const icons = document.querySelectorAll('.theme-icon');
    icons.forEach(icon => {
        if (theme === 'dark') {
            icon.classList.remove('fa-moon');
            icon.classList.add('fa-sun');
        } else {
            icon.classList.remove('fa-sun');
            icon.classList.add('fa-moon');
        }
    });
}

// -------------------------------------------------------------------
// 2. Interactive Client-Side Cryptographic Hash Calculator
// -------------------------------------------------------------------
function initHashCalculator() {
    const hashInput = document.getElementById('hash-calculator-input');
    const sha256Output = document.getElementById('hash-sha256-output');
    const sha1Output = document.getElementById('hash-sha1-output');

    if (!hashInput || !sha256Output) return;

    const computeHash = async (text) => {
        if (!text) {
            sha256Output.textContent = 'e3b0c44298fc1c149afbf4c8996fb92427ae41e4649b934ca495991b7852b855 (Empty String)';
            if (sha1Output) sha1Output.textContent = 'da39a3ee5e6b4b0d3255bfef95601890afd80709 (Empty String)';
            return;
        }

        const encoder = new TextEncoder();
        const data = encoder.encode(text);

        // Compute SHA-256
        const hashBuffer256 = await crypto.subtle.digest('SHA-256', data);
        const hashArray256 = Array.from(new Uint8Array(hashBuffer256));
        const hashHex256 = hashArray256.map(b => b.toString(16).padStart(2, '0')).join('');
        sha256Output.textContent = hashHex256;

        // Compute SHA-1
        if (sha1Output) {
            const hashBuffer1 = await crypto.subtle.digest('SHA-1', data);
            const hashArray1 = Array.from(new Uint8Array(hashBuffer1));
            const hashHex1 = hashArray1.map(b => b.toString(16).padStart(2, '0')).join('');
            sha1Output.textContent = hashHex1;
        }
    };

    hashInput.addEventListener('input', (e) => computeHash(e.target.value));
}

// -------------------------------------------------------------------
// 3. Global Search Hotkey
// -------------------------------------------------------------------
function initGlobalSearchHotkey() {
    window.addEventListener('keydown', (e) => {
        if ((e.ctrlKey || e.metaKey) && e.key.toLowerCase() === 'k') {
            e.preventDefault();
            const searchInput = document.getElementById('global-search-input');
            if (searchInput) {
                searchInput.focus();
            }
        }
    });
}
