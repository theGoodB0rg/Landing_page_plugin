(function () {
    const linksContainer = document.querySelector('[data-cadw-links]');
    const addButton = document.querySelector('[data-cadw-add-link]');
    const template = document.getElementById('cadw-link-template');

    if (!linksContainer || !addButton || !template) {
        return;
    }

    let linkIndex = linksContainer.querySelectorAll('[data-cadw-link-row]').length;

    function replaceIndex(markup, index) {
        return markup.replace(/__index__/g, index);
    }

    function createLinkRow(index) {
        const html = replaceIndex(template.innerHTML.trim(), index);
        const fragment = document.createElement('template');
        fragment.innerHTML = html;
        return fragment.content.firstElementChild;
    }

    function addLink() {
        const row = createLinkRow(linkIndex++);
        linksContainer.appendChild(row);
    }

    linksContainer.addEventListener('click', function (event) {
        const removeBtn = event.target.closest('[data-cadw-remove-link]');

        if (!removeBtn) {
            return;
        }

        event.preventDefault();
        const row = removeBtn.closest('[data-cadw-link-row]');

        if (row) {
            row.remove();
        }
    });

    addButton.addEventListener('click', function (event) {
        event.preventDefault();
        addLink();
    });
})();
