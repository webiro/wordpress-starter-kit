/**
 * Webiro admin UI: media picker, color sync, report copy.
 *
 * Vanilla JavaScript; loaded only on Webiro admin screens.
 */
(() => {
  'use strict';

  const config = window.webiroCore || {};
  const i18n = config.i18n || {};

  /* ------------------------------------------------------------ media fields */
  document.querySelectorAll('[data-webiro-image-field],[data-webiro-font-field]').forEach((field) => {
    const isFontField = field.hasAttribute('data-webiro-font-field');
    const input = field.querySelector('input[type="url"]');
    const selectButton = field.querySelector('[data-webiro-media-select]');
    const clearButton = field.querySelector('[data-webiro-media-clear]');
    if (!input || !selectButton) return;

    const renderPreview = (url) => {
      if (isFontField) return;
      let img = field.querySelector('img');
      if (!url) {
        if (img) img.remove();
        return;
      }
      if (!img) {
        img = document.createElement('img');
        img.alt = '';
        input.parentNode.insertBefore(img, input);
      }
      img.src = url;
    };

    let frame = null;

    selectButton.addEventListener('click', () => {
      if (!window.wp || !window.wp.media) return;

      if (!frame) {
        frame = window.wp.media({
          title: isFontField ? i18n.chooseFont || 'Select font file' : i18n.chooseImage || 'Choose image',
          button: { text: isFontField ? i18n.useFont || 'Use this font' : i18n.useImage || 'Use this image' },
          library: isFontField ? {} : { type: 'image' },
          multiple: false,
        });
        frame.on('select', () => {
          const attachment = frame.state().get('selection').first();
          if (!attachment) return;
          const data = attachment.toJSON();
          input.value = data.url || '';
          renderPreview(input.value);
        });
      }

      frame.open();
    });

    if (clearButton) {
      clearButton.addEventListener('click', () => {
        input.value = '';
        renderPreview('');
      });
    }
  });

  /* ------------------------------------------------------------ color fields */
  document.querySelectorAll('.webiro-color-wrap').forEach((wrap) => {
    const input = wrap.querySelector('input[type="color"]');
    const code = wrap.querySelector('code');
    if (!input || !code) return;
    input.addEventListener('input', () => {
      code.textContent = input.value;
    });
  });

  /* ------------------------------------------------------------ report copy */
  document.querySelectorAll('[data-webiro-copy-target]').forEach((button) => {
    button.addEventListener('click', async () => {
      const target = document.querySelector(button.getAttribute('data-webiro-copy-target'));
      if (!target) return;

      const text = target.innerText;
      let ok = false;

      try {
        await navigator.clipboard.writeText(text);
        ok = true;
      } catch (error) {
        const area = document.createElement('textarea');
        area.value = text;
        area.setAttribute('readonly', '');
        area.style.position = 'fixed';
        area.style.opacity = '0';
        document.body.appendChild(area);
        area.select();
        try {
          ok = document.execCommand('copy');
        } catch (fallbackError) {
          ok = false;
        }
        area.remove();
      }

      const original = button.textContent;
      button.textContent = ok ? i18n.copied || 'Copied' : i18n.copyFailed || 'Copy failed';
      window.setTimeout(() => {
        button.textContent = original;
      }, 2200);
    });
  });

  /* ------------------------------------------------------------ code editors */
  const codeEditorSettings = config.codeEditor;

  document.querySelectorAll('textarea[data-webiro-code-editor]').forEach((textarea) => {
    if (!window.wp || !window.wp.codeEditor || !codeEditorSettings) return;

    const rows = Number(textarea.getAttribute('data-webiro-code-rows')) || 8;
    const lineHeight = 20;

    try {
      const instance = window.wp.codeEditor.initialize(textarea, codeEditorSettings);
      const wrapper = instance && instance.codemirror && instance.codemirror.getWrapperElement();

      if (wrapper) {
        wrapper.classList.add('webiro-code-editor');
        instance.codemirror.setSize(null, rows * lineHeight);
      }
    } catch (error) {
      // Leave the plain textarea usable if CodeMirror cannot start.
    }
  });
})();
