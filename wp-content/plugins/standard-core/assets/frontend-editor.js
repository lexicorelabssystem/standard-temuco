(function ($) {
    'use strict';
    var config = window.standardFrontendEditor;
    if (!config) return;

    function getPostId(article) {
        var explicit = parseInt(article.getAttribute('data-standard-post-id'), 10);
        if (explicit > 0) return explicit;
        var match = (article.id || '').match(/^post-(\d+)$/);
        return match ? parseInt(match[1], 10) : 0;
    }
    function getPostType(article) {
        var explicit = article.getAttribute('data-standard-post-type');
        if (explicit) return explicit;
        var classes = Array.from(article.classList);
        var typeClass = classes.find(function (name) { return name.indexOf('type-') === 0; });
        return typeClass ? typeClass.substring(5) : '';
    }
    function makeButton(className, label) {
        var element = document.createElement('button');
        element.type = 'button'; element.className = 'standard-card-action ' + className; element.textContent = label;
        return element;
    }
    function addControls(article) {
        var postId = getPostId(article), postType = getPostType(article);
        if (!postId || article.querySelector(':scope > .standard-card-actions')) return;
        article.classList.add('standard-editable-content');
        var controls = document.createElement('div');
        controls.className = 'standard-card-actions'; controls.setAttribute('aria-label', config.labels.edit);

        var edit = document.createElement('a');
        edit.className = 'standard-card-action standard-card-action--edit'; edit.href = config.editUrl + postId; edit.textContent = '✎ ' + config.labels.edit;
        controls.appendChild(edit);
        if (article.querySelector('img')) {
            var image = makeButton('standard-card-action--image', '▧ ' + config.labels.editImage);
            image.addEventListener('click', function (event) { event.preventDefault(); event.stopPropagation(); chooseImage(article, postId, image); }); controls.appendChild(image);
        }
        if (postType && config.typeLabels[postType]) {
            var add = document.createElement('a');
            add.className = 'standard-card-action standard-card-action--add'; add.href = config.newUrl + encodeURIComponent(postType);
            add.textContent = '＋ ' + config.labels.add + ' ' + config.typeLabels[postType]; controls.appendChild(add);
        }
        var removalMode = article.getAttribute('data-standard-remove-mode');
        var isCardRemoval = removalMode === 'card' || removalMode === 'extra-card';
        var removeLabel = isCardRemoval ? config.labels.hideCard : config.labels.delete;
        var remove = makeButton('standard-card-action--delete', '× ' + removeLabel);
        remove.addEventListener('click', function (event) {
            event.preventDefault();
            event.stopPropagation();
            if (removalMode === 'extra-card') removeHomeCard(article, postId, remove);
            else if (isCardRemoval) hideCard(article, remove);
            else trash(article, postId, remove);
        }); controls.appendChild(remove);
        article.insertBefore(controls, article.firstChild);
    }
    function chooseImage(article, postId, trigger) {
        var frame = wp.media({ title: config.labels.selectImage, button: { text: config.labels.useImage }, library: { type: 'image' }, multiple: false });
        frame.on('select', function () {
            var selected = frame.state().get('selection').first().toJSON(); setBusy(trigger, config.labels.saving, true);
            $.post(config.ajaxUrl, { action: 'standard_frontend_thumbnail', nonce: config.nonce, post_id: postId, attachment_id: selected.id })
                .done(function (response) {
                    if (!response.success) return showResponseError(response);
                    var current = article.querySelector('img');
                    if (current && response.data.url) { current.src = response.data.url; current.removeAttribute('srcset'); } else window.location.reload();
                }).fail(showAjaxError).always(function () { setBusy(trigger, '▧ ' + config.labels.editImage, false); });
        }); frame.open();
    }
    function trash(article, postId, trigger) {
        if (!window.confirm(config.labels.confirmDelete)) return;
        setBusy(trigger, config.labels.saving, true);
        $.post(config.ajaxUrl, { action: 'standard_frontend_trash', nonce: config.nonce, post_id: postId })
            .done(function (response) { if (!response.success) return showResponseError(response); article.remove(); })
            .fail(showAjaxError).always(function () { setBusy(trigger, '× ' + config.labels.delete, false); });
    }
    function hideCard(article, trigger) {
        if (!window.confirm(config.labels.confirmHideCard)) return;
        setBusy(trigger, config.labels.saving, true);
        $.post(config.ajaxUrl, {
            action: 'standard_frontend_hide_card', nonce: config.nonce,
            option_prefix: article.getAttribute('data-standard-option-prefix') || ''
        }).done(function (response) {
            if (!response.success) return showResponseError(response);
            article.remove();
        }).fail(showAjaxError).always(function () { setBusy(trigger, '× ' + config.labels.hideCard, false); });
    }
    function setBusy(button, label, busy) { button.disabled = busy; button.textContent = label; }
    function removeHomeCard(article, postId, trigger) {
        if (!window.confirm(config.labels.confirmHideCard)) return;
        setBusy(trigger, config.labels.saving, true);
        $.post(config.ajaxUrl, { action: 'standard_frontend_remove_home_card', nonce: config.nonce, post_id: postId, section: article.getAttribute('data-standard-home-section') || '' })
            .done(function (response) { if (!response.success) return showResponseError(response); article.remove(); })
            .fail(showAjaxError).always(function () { setBusy(trigger, '× ' + config.labels.hideCard, false); });
    }
    function addHomeCard(trigger) {
        setBusy(trigger, config.labels.saving, true);
        $.post(config.ajaxUrl, { action: 'standard_frontend_add_home_card', nonce: config.nonce, section: trigger.getAttribute('data-standard-add-home-card') || '' })
            .done(function (response) { if (!response.success) return showResponseError(response); window.location.href = response.data.editUrl; })
            .fail(showAjaxError).always(function () { setBusy(trigger, '+ ' + config.labels.addCard, false); });
    }
    function showResponseError(response) { window.alert((response.data && response.data.message) || config.labels.error); }
    function showAjaxError(xhr) { var message = xhr.responseJSON && xhr.responseJSON.data && xhr.responseJSON.data.message; window.alert(message || config.labels.error); }

    document.querySelectorAll('article[id^="post-"], [data-standard-post-id]').forEach(addControls);
    document.querySelectorAll('[data-standard-add-home-card]').forEach(function (button) { button.addEventListener('click', function () { addHomeCard(button); }); });
    function addSliderControls(slider) {
        if (slider.querySelector(':scope > .standard-slider-actions')) return;
        slider.classList.add('standard-editable-slider');
        var controls = document.createElement('div');
        controls.className = 'standard-slider-actions';
        controls.setAttribute('aria-label', config.labels.manageSlides);
        var add = document.createElement('a');
        add.className = 'standard-slider-action standard-slider-action--add';
        add.href = config.newSlideUrl;
        add.textContent = '＋ ' + config.labels.addSlide;
        controls.appendChild(add);
        var manage = document.createElement('a');
        manage.className = 'standard-slider-action';
        manage.href = config.manageSlidesUrl;
        manage.textContent = '▧ ' + config.labels.manageSlides;
        controls.appendChild(manage);
        slider.insertBefore(controls, slider.firstChild);
    }
    document.querySelectorAll('[data-standard-slider], .standard-slider, .hero-slider, .carousel, .swiper, .slick-slider').forEach(addSliderControls);
    var open = document.querySelector('.standard-editor-add');
    var panel = document.querySelector('.standard-add-panel');
    var close = panel && panel.querySelector('.standard-add-panel__close');
    function setPanel(visible) { if (!panel || !open) return; panel.hidden = !visible; open.setAttribute('aria-expanded', visible ? 'true' : 'false'); if (visible) panel.querySelector('h2').focus({preventScroll:true}); }
    if (open) open.addEventListener('click', function () { setPanel(panel.hidden); });
    if (close) close.addEventListener('click', function () { setPanel(false); open.focus(); });
    document.addEventListener('keydown', function (event) { if (event.key === 'Escape' && panel && !panel.hidden) { setPanel(false); open.focus(); } });
})(jQuery);
