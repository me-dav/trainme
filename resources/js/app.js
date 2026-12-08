import hljs from 'highlight.js/lib/core';
import bash from 'highlight.js/lib/languages/bash';
import dockerfile from 'highlight.js/lib/languages/dockerfile';
import ini from 'highlight.js/lib/languages/ini';
import json from 'highlight.js/lib/languages/json';
import yaml from 'highlight.js/lib/languages/yaml';

hljs.registerLanguage('bash', bash);
hljs.registerLanguage('shell', bash);
hljs.registerLanguage('sh', bash);
hljs.registerLanguage('dockerfile', dockerfile);
hljs.registerLanguage('ini', ini);
hljs.registerLanguage('json', json);
hljs.registerLanguage('yaml', yaml);

/**
 * Highlights fenced code blocks that declare a known language.
 */
function highlightCode(root) {
    root.querySelectorAll('pre code[class*="language-"]').forEach((block) => {
        const language = [...block.classList].find((name) => name.startsWith('language-'))?.slice(9);

        if (language && language !== 'mermaid' && hljs.getLanguage(language)) {
            hljs.highlightElement(block);
        }
    });
}

function currentTheme() {
    return document.documentElement.dataset.theme === 'light' ? 'light' : 'dark';
}

function mermaidConfig(theme) {
    const light = theme === 'light';

    return {
        startOnLoad: false,
        securityLevel: 'strict',
        theme: light ? 'base' : 'dark',
        themeVariables: {
            fontFamily: 'Instrument Sans, ui-sans-serif, system-ui, sans-serif',
            primaryColor: light ? '#f1ecfe' : '#18181b',
            primaryTextColor: light ? '#2e2a3d' : '#e4e4e7',
            primaryBorderColor: light ? '#8b5cf6' : '#10b981',
            lineColor: light ? '#9a94aa' : '#71717a',
            background: light ? '#fcfbfe' : '#18181b',
        },
    };
}

/**
 * Turns ```mermaid fences into diagrams. Mermaid is loaded only on pages that need it. The source stays
 * on the container, so the diagrams can be drawn again in the other theme's colours.
 */
async function renderMermaid(root) {
    const blocks = [...root.querySelectorAll('pre code.language-mermaid')];

    if (blocks.length === 0) {
        return;
    }

    const { default: mermaid } = await import('mermaid');

    mermaid.initialize(mermaidConfig(currentTheme()));

    const nodes = blocks.map((block) => {
        const container = document.createElement('div');
        container.className = 'mermaid-diagram';
        container.dataset.source = block.textContent;
        container.textContent = block.textContent;
        block.parentElement.replaceWith(container);

        return container;
    });

    await mermaid.run({ nodes });
}

async function redrawMermaid() {
    const nodes = [...document.querySelectorAll('.mermaid-diagram[data-source]')];

    if (nodes.length === 0) {
        return;
    }

    const { default: mermaid } = await import('mermaid');

    mermaid.initialize(mermaidConfig(currentTheme()));
    nodes.forEach((node) => {
        node.removeAttribute('data-processed');
        node.textContent = node.dataset.source;
    });

    await mermaid.run({ nodes });
}

/**
 * Light/dark theme. Without a saved choice the device setting decides (and is followed when it changes).
 * Choosing the theme the device already uses forgets the choice, so the page follows the device again.
 */
function bindThemeToggle(root) {
    const media = window.matchMedia('(prefers-color-scheme: light)');
    const systemTheme = () => (media.matches ? 'light' : 'dark');

    const apply = (theme) => {
        if (theme === currentTheme()) {
            return;
        }

        document.documentElement.dataset.theme = theme;
        redrawMermaid();
    };

    root.querySelectorAll('[data-theme-toggle]').forEach((button) => {
        button.addEventListener('click', () => {
            const next = currentTheme() === 'light' ? 'dark' : 'light';

            if (next === systemTheme()) {
                localStorage.removeItem('theme');
            } else {
                localStorage.setItem('theme', next);
            }

            apply(next);
        });
    });

    media.addEventListener('change', () => {
        if (localStorage.getItem('theme') === null) {
            apply(systemTheme());
        }
    });
}

/**
 * Ctrl/Cmd+Enter submits multi-line answers; Enter submits single-line ones natively.
 */
function bindAnswerShortcuts(root) {
    root.querySelectorAll('textarea[data-submit-shortcut]').forEach((textarea) => {
        textarea.addEventListener('keydown', (event) => {
            if (event.key === 'Enter' && (event.ctrlKey || event.metaKey)) {
                event.preventDefault();
                textarea.form?.requestSubmit();
            }
        });
    });
}

/**
 * Multiple choice: pressing a letter key (A–E) picks that option; Enter then submits natively.
 */
function bindChoiceShortcuts(root) {
    const group = root.querySelector('[data-choice-options]');

    if (!group) {
        return;
    }

    document.addEventListener('keydown', (event) => {
        if (event.ctrlKey || event.metaKey || event.altKey || event.target.matches('input[type=text], textarea')) {
            return;
        }

        const radio = group.querySelector(`input[type=radio][value="${event.key.toUpperCase()}"]`);

        if (radio && /^[a-e]$/i.test(event.key)) {
            event.preventDefault();
            radio.checked = true;
            radio.focus();
        }
    });
}

/**
 * Multi-line terminal input: one `$` in the gutter per line of the answer, scrolled with the text.
 */
function bindTerminalGutters(root) {
    root.querySelectorAll('textarea[data-terminal-lines]').forEach((textarea) => {
        const gutter = textarea.closest('.term-multiline')?.querySelector('[data-terminal-gutter]');

        if (!gutter) {
            return;
        }

        const update = () => {
            const lines = Math.max(1, textarea.value.split('\n').length);
            gutter.textContent = Array(lines).fill('$').join('\n');
            gutter.scrollTop = textarea.scrollTop;
        };

        textarea.addEventListener('input', update);
        textarea.addEventListener('scroll', () => {
            gutter.scrollTop = textarea.scrollTop;
        });
        update();
    });
}

/**
 * Native <dialog> modals: [data-dialog-open="id"] opens one, [data-dialog-close] or a click on the
 * backdrop closes it, and [data-open-on-load] reopens it after a failed submit.
 */
function bindDialogs(root) {
    root.querySelectorAll('[data-dialog-open]').forEach((button) => {
        button.addEventListener('click', () => document.getElementById(button.dataset.dialogOpen)?.showModal());
    });

    root.querySelectorAll('dialog').forEach((dialog) => {
        dialog.querySelectorAll('[data-dialog-close]').forEach((button) => {
            button.addEventListener('click', () => dialog.close());
        });

        dialog.addEventListener('click', (event) => {
            if (event.target === dialog) {
                dialog.close();
            }
        });

        if (dialog.hasAttribute('data-open-on-load')) {
            dialog.showModal();
        }
    });
}

/**
 * The Clipboard API needs a secure context (https or localhost); fall back to execCommand elsewhere.
 */
async function copyText(text) {
    try {
        await navigator.clipboard.writeText(text);
    } catch {
        const scratch = document.createElement('textarea');
        scratch.value = text;
        scratch.setAttribute('readonly', '');
        scratch.style.position = 'fixed';
        scratch.style.opacity = '0';
        document.body.append(scratch);
        scratch.select();
        document.execCommand('copy');
        scratch.remove();
    }
}

/**
 * [data-copy="id"] copies the value (or text) of the element with that id.
 */
function bindCopyButtons(root) {
    root.querySelectorAll('[data-copy]').forEach((button) => {
        const label = button.textContent;

        button.addEventListener('click', async () => {
            const source = document.getElementById(button.dataset.copy);

            if (!source) {
                return;
            }

            await copyText(source.value ?? source.textContent);
            button.textContent = 'Tersalin ✓';
            setTimeout(() => {
                button.textContent = label;
            }, 1500);
        });
    });
}

/**
 * Forms with [data-confirm="message"] ask before submitting.
 */
function bindConfirmations(root) {
    root.querySelectorAll('form[data-confirm]').forEach((form) => {
        form.addEventListener('submit', (event) => {
            if (!window.confirm(form.dataset.confirm)) {
                event.preventDefault();
            }
        });
    });
}

document.addEventListener('DOMContentLoaded', () => {
    highlightCode(document);
    renderMermaid(document);
    bindAnswerShortcuts(document);
    bindChoiceShortcuts(document);
    bindTerminalGutters(document);
    bindDialogs(document);
    bindCopyButtons(document);
    bindConfirmations(document);
    bindThemeToggle(document);
});
