(function () {
    'use strict';

    const paths = {
        'volume-2': '<path d="M11 5 6 9H2v6h4l5 4V5Z"/><path d="M19.07 4.93a10 10 0 0 1 0 14.14M15.54 8.46a5 5 0 0 1 0 7.07"/>',
        'volume-x': '<path d="M11 5 6 9H2v6h4l5 4V5Z"/><path d="m23 9-6 6m0-6 6 6"/>',
        moon: '<path d="M21 12.79A9 9 0 1 1 11.21 3 7 7 0 0 0 21 12.79Z"/>',
        sun: '<circle cx="12" cy="12" r="4"/><path d="M12 2v2m0 16v2M4.93 4.93l1.41 1.41m11.32 11.32 1.41 1.41M2 12h2m16 0h2M4.93 19.07l1.41-1.41M17.91 6.34l1.41-1.41"/>',
        house: '<path d="m3 10 9-7 9 7v10a1 1 0 0 1-1 1H4a1 1 0 0 1-1-1V10Z"/><path d="M9 21v-6h6v6"/>',
        trophy: '<path d="M8 21h8M12 17v4M7 4h10v5a5 5 0 0 1-10 0V4Z"/><path d="M7 6H3v2a4 4 0 0 0 4 4m10-6h4v2a4 4 0 0 1-4 4M9 4V2h6v2"/>',
        settings: '<path d="M12 15.5A3.5 3.5 0 1 0 12 8a3.5 3.5 0 0 0 0 7.5Z"/><path d="m19.4 15 .1 2.1-2 1.2-1.8-1a7.7 7.7 0 0 1-1.5.9L14 20.3h-4l-.3-2.1a7.7 7.7 0 0 1-1.5-.9l-1.8 1-2-1.2.1-2.1a7.6 7.6 0 0 1-.7-1.5L2 12l1.8-1.5c.1-.5.3-1 .5-1.5L4.2 7l2-1.2 1.8 1a7.7 7.7 0 0 1 1.5-.9L10 3.7h4l.3 2.1a7.7 7.7 0 0 1 1.5.9l1.8-1 2 1.2-.1 2.1c.3.5.5 1 .7 1.5L22 12l-1.8 1.5c-.2.5-.5 1-.8 1.5Z"/>',
        users: '<path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2M9 11a4 4 0 1 0 0-8 4 4 0 0 0 0 8ZM22 21v-2a4 4 0 0 0-3-3.87M16 3.13a4 4 0 0 1 0 7.75"/>',
        'circle-help': '<circle cx="12" cy="12" r="10"/><path d="M9.1 9a3 3 0 1 1 5.8 1c0 2-3 2-3 4M12 17h.01"/>',
        pencil: '<path d="m4 20 4.5-1L19 8.5a2.1 2.1 0 0 0-3-3L5.5 16 4 20Z"/><path d="m14.5 6.5 3 3"/>',
        plus: '<path d="M12 5v14M5 12h14"/>',
        'trash-2': '<path d="M3 6h18M8 6V4h8v2m-9 0 1 15h8l1-15M10 11v6m4-6v6"/>',
        x: '<path d="m6 6 12 12M18 6 6 18"/>',
        'arrow-left': '<path d="m15 18-6-6 6-6M9 12h12"/>',
        'check-circle': '<circle cx="12" cy="12" r="10"/><path d="m8 12 2.5 2.5L16 9"/>',
        'circle-alert': '<circle cx="12" cy="12" r="10"/><path d="M12 8v4m0 4h.01"/>',
        'triangle-alert': '<path d="m10.3 3.6-8 14A2 2 0 0 0 4 20.5h16a2 2 0 0 0 1.7-2.9l-8-14a2 2 0 0 0-3.4 0Z"/><path d="M12 9v4m0 4h.01"/>',
        sparkles: '<path d="m12 3-1.2 4.8L6 9l4.8 1.2L12 15l1.2-4.8L18 9l-4.8-1.2L12 3ZM19 15l-.7 2.3L16 18l2.3.7L19 21l.7-2.3L22 18l-2.3-.7L19 15Z"/>',
        medal: '<circle cx="12" cy="15" r="5"/><path d="m8.5 11-2-8h4l1.5 5 1.5-5h4l-2 8M12 13v4m-2-2h4"/>',
        menu: '<path d="M4 6h16M4 12h16M4 18h16"/>',
        'medal-1': '<circle cx="12" cy="15" r="5"/><path d="m8.5 11-2-8h4l1.5 5 1.5-5h4l-2 8M12 13v4m-2-2h4"/>',
        'medal-2': '<circle cx="12" cy="15" r="5"/><path d="m8.5 11-2-8h4l1.5 5 1.5-5h4l-2 8M12 13v4m-2-2h4"/>',
        'medal-3': '<circle cx="12" cy="15" r="5"/><path d="m8.5 11-2-8h4l1.5 5 1.5-5h4l-2 8M12 13v4m-2-2h4"/>',
        gamepad: '<path d="M6 11h12a4 4 0 0 1 3.9 4.9l-.6 2.6a2 2 0 0 1-3.7.7L16 17H8l-1.6 2.2a2 2 0 0 1-3.7-.7l-.6-2.6A4 4 0 0 1 6 11Z"/><path d="M8 14v4m-2-2h4m8-1h.01m2 2h.01"/>',
        target: '<circle cx="12" cy="12" r="9"/><circle cx="12" cy="12" r="5"/><circle cx="12" cy="12" r="1"/>',
        chart: '<path d="M4 19V5m0 14h16"/><path d="m7 15 3-4 3 2 5-6"/>',
        fire: '<path d="M12 22a7 7 0 0 0 7-7c0-4-3-6-4-10-2 2-3 4-3 6-2-1-3-3-3-5-2 2-4 5-4 9a7 7 0 0 0 7 7Z"/>',
        star: '<path d="m12 3 2.8 5.7 6.2.9-4.5 4.4 1.1 6.2-5.6-2.9-5.6 2.9 1.1-6.2L3 9.6l6.2-.9L12 3Z"/>',
        door: '<path d="M5 21h14M7 21V4a1 1 0 0 1 1-1h8a1 1 0 0 1 1 1v17M11 12h.01"/>',
        mail: '<rect x="3" y="5" width="18" height="14" rx="2"/><path d="m3 7 9 6 9-6"/>',
        lock: '<rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3"/>',
        key: '<circle cx="8" cy="15" r="3"/><path d="m10.5 12.5 8.5-8.5m-3 3 2 2m-5 1 2 2"/>',
        rocket: '<path d="M14 6 18 2l4 4-4 4M18 2c-5 0-9 3-11 8l-3 3 5 1 1 5 3-3c5-2 8-6 8-11Z"/><path d="M6 18c-1 2-2 3-4 3 0-2 1-3 3-4"/>',
        globe: '<circle cx="12" cy="12" r="9"/><path d="M3 12h18M12 3a14 14 0 0 1 0 18M12 3a14 14 0 0 0 0 18"/>',
        palette: '<circle cx="12" cy="12" r="9"/><path d="M8 15h.01M9 9h.01M14 7h.01M17 11h.01M12 21c-1.7 0-2.5-1-2.5-2s.8-2 2.5-2h1a2 2 0 0 0 0-4H9a6 6 0 1 1 3 8Z"/>',
        link: '<path d="M10 13a5 5 0 0 0 7.5.5l2-2a5 5 0 0 0-7-7L11 6"/><path d="M14 11a5 5 0 0 0-7.5-.5l-2 2a5 5 0 0 0 7 7L13 18"/>',
        brain: '<path d="M9 4.5A3.5 3.5 0 0 0 5.5 8c0 .4 0 .7.1 1A3.5 3.5 0 0 0 4 12a3.5 3.5 0 0 0 2 3.2A3.5 3.5 0 0 0 9 19v-1m6-13.5A3.5 3.5 0 0 1 18.5 8c0 .4 0 .7-.1 1A3.5 3.5 0 0 1 20 12a3.5 3.5 0 0 1-2 3.2A3.5 3.5 0 0 1 15 19v-1M9 4.5v15m6-15v15M9 9h3m3 3h-3m-3 3h3"/>',
        book: '<path d="M4 19.5A2.5 2.5 0 0 1 6.5 17H20"/><path d="M6.5 2H20v20H6.5A2.5 2.5 0 0 1 4 19.5v-15A2.5 2.5 0 0 1 6.5 2Z"/>',
        refresh: '<path d="M20 11a8 8 0 0 0-14.5-4L3 10m0-4v4h4M4 13a8 8 0 0 0 14.5 4L21 14m0 4v-4h-4"/>',
        party: '<path d="m5 16 3-9 9-3-3 9-9 3Z"/><path d="m8 13 3 3m-6 3 2-2m11-11 2-2m-1 5h3M16 2v3"/>'
    };

    const interfaceEmoji = {
        '⭐': 'medal', 'â­': 'medal',
        '🎮': 'circle-help', '🏠': 'house', '🏆': 'trophy', '🏅': 'medal', '👥': 'users',
        '👤': 'users', '❓': 'circle-help', '⚙️': 'settings', '⚙': 'settings', '🗑': 'trash-2',
        '✏️': 'pencil', '✏': 'pencil', '🤖': 'sparkles', '🌙': 'moon', '☀️': 'sun', '☀': 'sun',
        '✅': 'check-circle', '❌': 'circle-alert', '⚠️': 'triangle-alert', '⚠': 'triangle-alert',
        '💡': 'sparkles', '🔒': 'settings', '🔑': 'settings', '✉️': 'circle-help', '🚪': 'arrow-left',
        '🔄': 'arrow-left', '🚀': 'sparkles', '🎉': 'sparkles', '🎯': 'circle-help', '📈': 'trophy',
        '🔥': 'sparkles', '📊': 'circle-help', '📚': 'circle-help', '📭': 'circle-help', '✕': 'x',
        '➕': 'plus', '🟢': 'check-circle', '🟡': 'triangle-alert', '🔴': 'circle-alert',
        '🌐': 'circle-help', '🎨': 'circle-help', '⚡': 'sparkles', '🔗': 'circle-help', '🧠': 'circle-help',
        '📖': 'circle-help', '💀': 'circle-alert', '👍': 'check-circle', '👨‍💻': 'users'
    };

    // Correct the mojibake keys used by older UTF-8 templates while keeping
    // their original emoji meanings.
    Object.keys(interfaceEmoji).forEach(function (key) {
        if (key.indexOf('\u017d\u00ae') !== -1) interfaceEmoji[key] = 'gamepad';
        if (key.indexOf('\u017d\u00af') !== -1) interfaceEmoji[key] = 'target';
        if (key.indexOf('\u201c') !== -1) interfaceEmoji[key] = 'chart';
        if (key.indexOf('\u2014') !== -1) interfaceEmoji[key] = 'fire';
        if (key.indexOf('\u017d\u2030') !== -1) interfaceEmoji[key] = 'party';
    });

    const emojiForIcon = {
        'volume-2': '\u{1F50A}', 'volume-x': '\u{1F507}', moon: '\u{1F319}', sun: '\u2600\uFE0F', house: '\u{1F3E0}',
        trophy: '\u{1F3C6}', settings: '\u2699\uFE0F', users: '\u{1F465}', 'circle-help': '\u2753', pencil: '\u270F\uFE0F',
        plus: '\u2795', 'trash-2': '\u{1F5D1}\uFE0F', x: '\u2715', 'arrow-left': '\u2B05\uFE0F',
        'check-circle': '\u2705', 'circle-alert': '\u274C', 'triangle-alert': '\u26A0\uFE0F', sparkles: '\u2728', medal: '\u{1F3C5}', 'medal-1': '\u{1F947}', 'medal-2': '\u{1F948}', 'medal-3': '\u{1F949}', menu: '\u2630',
        gamepad: '\u{1F3AE}', target: '\u{1F3AF}', chart: '\u{1F4C8}', fire: '\u{1F525}', star: '\u2B50', door: '\u{1F6AA}', mail: '\u2709\uFE0F', lock: '\u{1F512}', key: '\u{1F511}', rocket: '\u{1F680}', globe: '\u{1F310}', palette: '\u{1F3A8}', link: '\u{1F517}', brain: '\u{1F9E0}', book: '\u{1F4DA}', refresh: '\u{1F504}', party: '\u{1F389}'
    };

    Object.assign(interfaceEmoji, {
        '\u{1F3AE}': 'gamepad', '\u{1F3E0}': 'house', '\u{1F3C6}': 'trophy', '\u{1F3C5}': 'medal',
        '\u{1F465}': 'users', '\u{1F464}': 'users', '\u2753': 'circle-help', '\u2699\uFE0F': 'settings',
        '\u{1F5D1}\uFE0F': 'trash-2', '\u270F\uFE0F': 'pencil', '\u{1F916}': 'sparkles',
        '\u{1F319}': 'moon', '\u2600\uFE0F': 'sun', '\u2705': 'check-circle', '\u274C': 'circle-alert',
        '\u26A0\uFE0F': 'triangle-alert', '\u{1F4A1}': 'sparkles', '\u{1F512}': 'lock',
        '\u{1F511}': 'key', '\u2709\uFE0F': 'mail', '\u{1F6AA}': 'door', '\u{1F504}': 'refresh',
        '\u{1F680}': 'rocket', '\u{1F389}': 'party', '\u{1F3AF}': 'target', '\u{1F4C8}': 'chart',
        '\u{1F525}': 'fire', '\u{1F4CA}': 'chart', '\u{1F4DA}': 'book', '\u{1F4ED}': 'mail',
        '\u2795': 'plus', '\u{1F7E2}': 'check-circle', '\u{1F7E1}': 'triangle-alert',
        '\u{1F534}': 'circle-alert', '\u{1F310}': 'globe', '\u{1F3A8}': 'palette',
        '\u{1F517}': 'link', '\u{1F9E0}': 'brain', '\u{1F4D6}': 'book', '\u{1F480}': 'circle-alert',
        '\u{1F44D}': 'check-circle', '\u{1F468}\u200D\u{1F4BB}': 'users', '\u2B50': 'star'
    });

    Object.assign(emojiForIcon, { gamepad: '🎮', target: '🎯', chart: '📈', fire: '🔥', star: '⭐', door: '🚪', mail: '✉️', lock: '🔒', key: '🔑', rocket: '🚀', globe: '🌐', palette: '🎨', link: '🔗', brain: '🧠', book: '📚', refresh: '🔄', party: '🎉' });

    function svg(name) {
        const el = document.createElementNS('http://www.w3.org/2000/svg', 'svg');
        el.setAttribute('viewBox', '0 0 24 24');
        el.setAttribute('fill', 'none');
        el.setAttribute('stroke', 'currentColor');
        el.setAttribute('stroke-width', '2');
        el.setAttribute('stroke-linecap', 'round');
        el.setAttribute('stroke-linejoin', 'round');
        el.setAttribute('width', '1.25rem');
        el.setAttribute('height', '1.25rem');
        el.style.display = 'inline-block';
        el.style.verticalAlign = 'middle';
        el.style.flexShrink = '0';
        el.style.width = '1.25rem';
        el.style.height = '1.25rem';
        el.setAttribute('aria-hidden', 'true');
        el.innerHTML = paths[name] || paths['circle-help'];
        return el;
    }

    const legacyEmojiForIcon = {
        'volume-2': '🔊', 'volume-x': '🔇', moon: '🌙', sun: '☀️', house: '🏠',
        trophy: '🏆', settings: '⚙️', users: '👥', 'circle-help': '❓', pencil: '✏️',
        plus: '➕', 'trash-2': '🗑️', x: '✕', 'arrow-left': '⬅️',
        'check-circle': '✅', 'circle-alert': '❌', 'triangle-alert': '⚠️',
        sparkles: '✨', medal: '🏅', menu: '☰', gamepad: '🎮', target: '🎯', chart: '📈', fire: '🔥', star: '⭐', door: '🚪', mail: '✉️', lock: '🔒', key: '🔑', rocket: '🚀', globe: '🌐', palette: '🎨', link: '🔗', brain: '🧠', book: '📚', refresh: '🔄', party: '🎉'
    };

    function setIcon(element, name) {
        if (!element) return;
        element.replaceChildren(svg(name));
        element.dataset.icon = name;
    }

    function replaceAll(root) {
        (root || document).querySelectorAll('[data-icon]').forEach(function (el) {
            setIcon(el, el.dataset.icon);
        });
        const allowed = 'button,a,h1,h2,h3,h4,.nav-icon,.stat-icon,.card-icon,.empty-icon,.user-avatar,.result-icon,.launch-icon,.diff-icon,.cat-icon,.input-icon,.admin-badge,.tab-btn,.modal-close,.bc-close,.lb-empty-icon';
        (root || document).querySelectorAll(allowed).forEach(function (el) {
            if (el.closest('.question-text,.choice-btn,.feedback-trivia,input,textarea')) return;
            const walker = document.createTreeWalker(el, NodeFilter.SHOW_TEXT);
            const nodes = [];
            while (walker.nextNode()) nodes.push(walker.currentNode);
            nodes.forEach(function (node) {
                Object.keys(interfaceEmoji).forEach(function (emoji) {
                    if (node.nodeValue.indexOf(emoji) === -1) return;
                    const parts = node.nodeValue.split(emoji);
                    const fragment = document.createDocumentFragment();
                    parts.forEach(function (part, i) {
                        if (part) fragment.appendChild(document.createTextNode(part));
                        if (i < parts.length - 1) {
                            fragment.appendChild(svg(interfaceEmoji[emoji]));
                        }
                    });
                    node.parentNode.replaceChild(fragment, node);
                    node = document.createTextNode('');
                });
            });
        });
    }

    window.TechTriviaIcons = { svg, setIcon, replaceAll };
    document.addEventListener('DOMContentLoaded', function () { replaceAll(document); });
})();
