@include('egresados::partials._pagination_styles')

<script>
    (function() {
        const pageSize = 10;
        const paginators = new Map();
        const svgNamespace = 'http://www.w3.org/2000/svg';

        function createButton(label, disabled, active, onClick, ariaLabel) {
            const button = document.createElement('button');
            button.type = 'button';
            button.textContent = label;
            button.disabled = disabled || active;
            button.setAttribute('aria-label', ariaLabel || label);
            if (active) button.setAttribute('aria-current', 'page');
            button.className = 'sena-page-btn' +
                (active ? ' sena-page-active' : '') +
                (disabled ? ' sena-page-disabled' : '');
            if (!disabled && !active) button.addEventListener('click', onClick);
            return button;
        }

        function createArrowButton(previous, disabled, onClick) {
            const button = document.createElement('button');
            button.type = 'button';
            button.disabled = disabled;
            button.className = 'sena-page-btn' + (disabled ? ' sena-page-disabled' : '');
            button.setAttribute('aria-label', previous ? 'Página anterior' : 'Página siguiente');
            button.title = previous ? 'Página anterior' : 'Página siguiente';

            const icon = document.createElementNS(svgNamespace, 'svg');
            icon.setAttribute('class', 'w-4 h-4');
            icon.setAttribute('fill', 'none');
            icon.setAttribute('stroke', 'currentColor');
            icon.setAttribute('viewBox', '0 0 24 24');

            const path = document.createElementNS(svgNamespace, 'path');
            path.setAttribute('stroke-linecap', 'round');
            path.setAttribute('stroke-linejoin', 'round');
            path.setAttribute('stroke-width', '2.5');
            path.setAttribute('d', previous ? 'M15 19l-7-7 7-7' : 'M9 5l7 7-7 7');
            icon.appendChild(path);
            button.appendChild(icon);

            if (!disabled) button.addEventListener('click', onClick);
            return button;
        }

        function createPaginator(container, items, showItem) {
            if (!items.length) return null;
            const key = container.id;
            if (paginators.has(key)) return paginators.get(key);

            items.forEach(function(item) {
                item.dataset.recordFilterMatch = 'true';
            });
            const controls = document.createElement('div');
            controls.className = 'sena-pagination-wrap';
            const wrapper = container.matches('table')
                ? (container.closest('.overflow-x-auto') || container)
                : container;
            wrapper.insertAdjacentElement('afterend', controls);

            let currentPage = 1;
            const paginator = {
                filter: function(predicate) {
                    items.forEach(function(item) {
                        item.dataset.recordFilterMatch = predicate(item) ? 'true' : 'false';
                    });
                    currentPage = 1;
                    return render();
                }
            };

            function render() {
                const matchingItems = items.filter(function(item) {
                    return item.dataset.recordFilterMatch !== 'false';
                });
                const pageCount = Math.max(1, Math.ceil(matchingItems.length / pageSize));
                currentPage = Math.min(currentPage, pageCount);
                const startIndex = (currentPage - 1) * pageSize;
                const visibleItems = matchingItems.slice(startIndex, startIndex + pageSize);
                const visibleSet = new Set(visibleItems);

                items.forEach(function(item) {
                    showItem(item, visibleSet.has(item));
                });

                controls.replaceChildren();
                if (pageCount <= 1) {
                    controls.hidden = true;
                    return matchingItems;
                }
                controls.hidden = false;

                const layout = document.createElement('nav');
                layout.className = 'sena-pagination-container';
                layout.setAttribute('role', 'navigation');
                layout.setAttribute('aria-label', 'Navegación de páginas');

                const info = document.createElement('span');
                info.className = 'sena-pagination-info';
                if (matchingItems.length) {
                    function addInfoValue(value) {
                        const badge = document.createElement('span');
                        badge.className = 'sena-count-highlight';
                        badge.textContent = new Intl.NumberFormat('es-CO').format(value);
                        info.appendChild(badge);
                    }

                    const showing = document.createElement('span');
                    showing.textContent = 'Mostrando del';
                    info.appendChild(showing);
                    addInfoValue(startIndex + 1);
                    const to = document.createElement('span');
                    to.textContent = 'al';
                    info.appendChild(to);
                    addInfoValue(Math.min(startIndex + pageSize, matchingItems.length));
                    const of = document.createElement('span');
                    of.textContent = 'de';
                    info.appendChild(of);
                    addInfoValue(matchingItems.length);
                    const records = document.createElement('span');
                    records.textContent = 'registros';
                    info.appendChild(records);
                } else {
                    info.textContent = 'No se encontraron registros';
                }

                const nav = document.createElement('div');
                nav.className = 'sena-pagination-nav';
                nav.appendChild(createArrowButton(true, currentPage === 1, function() {
                    currentPage--;
                    render();
                }));

                let pages;
                if (pageCount <= 7) {
                    pages = Array.from({ length: pageCount }, function(_, index) { return index + 1; });
                } else {
                    let start = Math.max(2, currentPage - 1);
                    let end = Math.min(pageCount - 1, currentPage + 1);

                    if (currentPage <= 3) {
                        start = 2;
                        end = 4;
                    } else if (currentPage >= pageCount - 2) {
                        start = pageCount - 3;
                        end = pageCount - 1;
                    }

                    pages = [1];
                    if (start > 2) pages.push('...');
                    for (let page = start; page <= end; page++) pages.push(page);
                    if (end < pageCount - 1) pages.push('...');
                    pages.push(pageCount);
                }

                pages.forEach(function(page) {
                    if (page === '...') {
                        const dots = document.createElement('span');
                        dots.className = 'sena-page-dots';
                        dots.textContent = '…';
                        nav.appendChild(dots);
                    } else {
                        nav.appendChild(createButton(String(page), false, page === currentPage, function() {
                            currentPage = page;
                            render();
                        }, 'Página ' + page));
                    }
                });

                nav.appendChild(createArrowButton(false, currentPage === pageCount, function() {
                    currentPage++;
                    render();
                }));

                layout.appendChild(info);
                layout.appendChild(nav);
                controls.appendChild(layout);
                return matchingItems;
            }

            paginators.set(key, paginator);
            render();
            return paginator;
        }

        function initializeTable(table) {
            const rowSelector = table.dataset.recordPagination;
            const rows = Array.from(table.querySelectorAll('tbody tr.' + rowSelector));
            return createPaginator(table, rows, function(row, visible) {
                row.style.display = visible ? '' : 'none';
            });
        }

        function initializeList(container) {
            const items = Array.from(container.querySelectorAll('[data-record-pagination-item]'));
            items.forEach(function(item) {
                if (!Object.prototype.hasOwnProperty.call(item.dataset, 'recordPaginationDisplay')) {
                    item.dataset.recordPaginationDisplay = item.style.display;
                }
            });
            return createPaginator(container, items, function(item, visible) {
                item.style.display = visible ? (item.dataset.recordPaginationDisplay || '') : 'none';
            });
        }

        window.filterRecordTable = function(tableId, predicate) {
            const table = document.getElementById(tableId);
            const paginator = table && initializeTable(table);
            return paginator ? paginator.filter(predicate) : [];
        };

        window.filterRecordList = function(containerId, predicate) {
            const container = document.getElementById(containerId);
            const paginator = container && initializeList(container);
            return paginator ? paginator.filter(predicate) : [];
        };

        document.addEventListener('DOMContentLoaded', function() {
            document.querySelectorAll('table[data-record-pagination]').forEach(initializeTable);
            document.querySelectorAll('[data-record-pagination-list]').forEach(initializeList);
        });
    })();
</script>
