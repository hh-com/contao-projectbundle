/**
 * Grid Selector
 */
function initGridSelector() {
    /**
     * Grid Selector at each content element (edit form)
     */
    let cssField = document.getElementById('ctrl_grid_css');

    if (cssField) {

        let fields = [
            {'id':'mobile', 'selector':document.getElementById('select_mobile')},
            {'id':'tablet', 'selector':document.getElementById('select_tablet')},
            {'id':'desktop', 'selector':document.getElementById('select_desktop')},

            {'id':'mobile_leftoffset', 'selector':document.getElementById('select_mobile_leftoffset')},
            {'id':'tablet_leftoffset', 'selector':document.getElementById('select_tablet_leftoffset')},
            {'id':'desktop_leftoffset', 'selector':document.getElementById('select_desktop_leftoffset')},

            {'id':'mobile_rightoffset', 'selector':document.getElementById('select_mobile_rightoffset')},
            {'id':'tablet_rightoffset', 'selector':document.getElementById('select_tablet_rightoffset')},
            {'id':'desktop_rightoffset', 'selector':document.getElementById('select_desktop_rightoffset')},
        ];

        onLoadCte(fields);

        for (let i = 0; i < fields.length; i++) {
            fields[i].selector.onchange = function() {
                updateGridCSS(fields);
            };
        }
    }

    function updateGridCSS(fields) {
        let string = '';
        for (let i = 0; i < fields.length; i++) {
            string = string + ' ' + fields[i].selector.options[fields[i].selector.selectedIndex].value;
        }
        cssField.value = string.trim();
    }

    function onLoadCte(fields) {
        let cssClasses = cssField.value.split(' ');
        for (let a = 0; a < fields.length; a++) {
            let selectElement = fields[a].selector;
            for (let i = 0; i < selectElement.options.length; i++) {
                if (selectElement.options[i].value == cssClasses.find(c => c === selectElement.options[i].value)) {
                    selectElement.options[i].selected = true;
                }
            } 
        }
    }

    /**
     * Content Element List View - Grid Layout
     *
     * Two cases, detected via el.closest('.cte_preview') === directParent:
     *
     * TRUE  → helper is a direct child of cte_preview (own CE helper)
     *         → outer layout: add .row to parent ul, add grid classes to li
     *
     * FALSE → helper is nested inside a group container within cte_preview
     *         (content-element-group, handorgel__content__inner, or any future type)
     *         → inner layout: add .row to the group container, add grid classes
     *           to the content div (previousElementSibling)
     *
     * Generic: no group class names are hardcoded. Any container that renders
     * child CEs will work automatically.
     */
    const helpers = document.querySelectorAll('.begridhelper');

    if (helpers.length === 0) return;

    let container = document.querySelector('.tl_listing_container');
    if (container) {
        container.classList.add('contentList');
    }

    helpers.forEach(el => {
        const col = el.getAttribute('data-gridstyle');
        const linebreak = el.getAttribute('data-linebreak');
        const directParent = el.parentElement;
        const ctePreview = el.closest('.cte_preview');

        if (ctePreview && ctePreview === directParent) {
            // Own CE helper: apply grid to the outer li so the CE tile is sized correctly
            const li = ctePreview.closest('li');
            if (li) {
                const ul = li.parentElement;
                if (ul && !ul.classList.contains('row')) {
                    ul.classList.add('row');
                }
                if (col) {
                    li.className += ' ' + col.trim();
                }
                if (linebreak === 'true') {
                    const breaker = document.createElement('li');
                    breaker.classList.add('col-12', 'linebreak');
                    li.before(breaker);
                }
            }
        } else {
            // Nested group container: make it a flex row and size the content child
            directParent.classList.add('contentList', 'row');
            if (col) {
                const target = el.previousElementSibling;
                if (target && !target.classList.contains('begridhelper')) {
                    target.className += ' ' + col.trim();
                }
            }
            if (linebreak === 'true') {
                const breaker = document.createElement('div');
                breaker.classList.add('col-12', 'linebreak');
                const target = el.previousElementSibling;
                if (target) {
                    target.before(breaker);
                }
            }
        }
    });
}

// Check if Turbo.js is available
if (typeof Turbo !== 'undefined') {
    document.addEventListener('turbo:load', function(event) {
        initGridSelector();
    });
} else {
    document.addEventListener('DOMContentLoaded', function(event) {
        initGridSelector();
    });
}
