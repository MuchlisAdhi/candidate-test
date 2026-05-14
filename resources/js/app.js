import './bootstrap';

import Alpine from 'alpinejs';

window.Alpine = Alpine;

Alpine.start();

const renderLucideIcons = () => {
    if (window.lucide) {
        window.lucide.createIcons();
    }
};

const showClientToast = ({ title = 'Update', message = '', type = 'success' } = {}) => {
    let wrap = document.getElementById('client-toast-wrap');
    if (!wrap) {
        wrap = document.createElement('div');
        wrap.id = 'client-toast-wrap';
        wrap.className = 'toast-wrap';
        document.body.appendChild(wrap);
    }

    const card = document.createElement('div');
    card.className = 'toast-card mt-2';
    const icon = type === 'success' ? 'check-circle-2' : 'info';

    card.innerHTML = `
        <div class="toast-icon">
            <i data-lucide="${icon}" class="icon h-5 w-5"></i>
        </div>
        <div class="flex-1">
            <p class="toast-title"></p>
            <p class="toast-message"></p>
        </div>
        <button type="button" class="toast-close" aria-label="Close notification">
            <i data-lucide="x" class="icon"></i>
        </button>
    `;

    const titleEl = card.querySelector('.toast-title');
    const messageEl = card.querySelector('.toast-message');
    const closeBtn = card.querySelector('.toast-close');

    if (titleEl) {
        titleEl.textContent = title;
    }
    if (messageEl) {
        messageEl.textContent = message;
    }

    const removeCard = () => {
        card.remove();
        if (!wrap?.children.length) {
            wrap.remove();
        }
    };

    closeBtn?.addEventListener('click', removeCard);
    wrap.appendChild(card);
    renderLucideIcons();
    setTimeout(removeCard, 3600);
};

document.addEventListener('DOMContentLoaded', renderLucideIcons);
document.addEventListener('alpine:init', renderLucideIcons);

document.addEventListener('DOMContentLoaded', () => {
    const overlay = document.getElementById('confirm-card-overlay');
    const titleEl = document.getElementById('confirm-card-title');
    const messageEl = document.getElementById('confirm-card-message');
    const cancelBtn = document.getElementById('confirm-card-cancel');
    const submitBtn = document.getElementById('confirm-card-submit');

    if (!overlay || !titleEl || !messageEl || !cancelBtn || !submitBtn) {
        return;
    }

    let pendingForm = null;

    const closeDialog = () => {
        overlay.classList.add('hidden');
        overlay.setAttribute('aria-hidden', 'true');
        pendingForm = null;
    };

    document.addEventListener('submit', (event) => {
        const target = event.target;
        if (!(target instanceof HTMLFormElement) || !target.classList.contains('confirmable-action')) {
            return;
        }

        event.preventDefault();
        pendingForm = target;

        const title = target.dataset.confirmTitle || 'Confirm Action';
        const message = target.dataset.confirmMessage || 'Are you sure you want to continue?';
        const buttonText = target.dataset.confirmButton || 'Confirm';

        titleEl.textContent = title;
        messageEl.textContent = message;
        submitBtn.textContent = buttonText;

        overlay.classList.remove('hidden');
        overlay.setAttribute('aria-hidden', 'false');
        renderLucideIcons();
    }, true);

    cancelBtn.addEventListener('click', closeDialog);

    submitBtn.addEventListener('click', () => {
        if (pendingForm) {
            pendingForm.submit();
        }
        closeDialog();
    });

    overlay.addEventListener('click', (event) => {
        if (event.target === overlay) {
            closeDialog();
        }
    });

    document.addEventListener('keydown', (event) => {
        if (event.key === 'Escape' && !overlay.classList.contains('hidden')) {
            closeDialog();
        }
    });
});

document.addEventListener('DOMContentLoaded', () => {
    const sortableBody = document.querySelector('[data-layer-sortable]');

    if (!(sortableBody instanceof HTMLTableSectionElement)) {
        return;
    }

    const reorderUrl = sortableBody.dataset.reorderUrl;
    const csrfToken = document
        .querySelector('meta[name="csrf-token"]')
        ?.getAttribute('content');

    if (!reorderUrl || !csrfToken) {
        return;
    }

    let draggingRow = null;
    let isSaving = false;
    let dragStartOrder = [];

    const getRows = () => Array.from(sortableBody.querySelectorAll('tr[data-layer-id]'));

    const updateOrderLabels = () => {
        getRows().forEach((row, index) => {
            const label = row.querySelector('td:first-child .inline-flex > span:last-child');
            if (label) {
                label.textContent = String(index + 1);
            }
        });
    };

    const getDragAfterElement = (y) => {
        const draggableRows = getRows().filter((row) => row !== draggingRow);

        return draggableRows.reduce(
            (closest, child) => {
                const box = child.getBoundingClientRect();
                const offset = y - box.top - box.height / 2;

                if (offset < 0 && offset > closest.offset) {
                    return { offset, element: child };
                }

                return closest;
            },
            { offset: Number.NEGATIVE_INFINITY, element: null }
        ).element;
    };

    const persistNewOrder = async () => {
        if (isSaving) {
            return;
        }

        isSaving = true;
        const orderedLayerIds = getRows().map((row) => Number(row.dataset.layerId));

        try {
            const response = await fetch(reorderUrl, {
                method: 'PATCH',
                headers: {
                    'Content-Type': 'application/json',
                    'Accept': 'application/json',
                    'X-CSRF-TOKEN': csrfToken,
                    'X-Requested-With': 'XMLHttpRequest',
                },
                body: JSON.stringify({ layers: orderedLayerIds }),
            });

            if (!response.ok) {
                throw new Error('Failed to save layer order');
            }

            showClientToast({
                type: 'success',
                title: 'Layer Order Updated',
                message: 'Layer sequence has been saved.',
            });
        } catch (error) {
            window.location.reload();
        } finally {
            isSaving = false;
        }
    };

    getRows().forEach((row) => {
        const handle = row.querySelector('.layer-drag-handle');

        if (handle) {
            handle.addEventListener('mousedown', () => {
                row.draggable = true;
            });

            handle.addEventListener('mouseup', () => {
                row.draggable = false;
            });

            handle.addEventListener('mouseleave', () => {
                if (!draggingRow) {
                    row.draggable = false;
                }
            });
        }

        row.addEventListener('dragstart', () => {
            dragStartOrder = getRows().map((item) => Number(item.dataset.layerId));
            draggingRow = row;
            row.classList.add('dragging');
        });

        row.addEventListener('dragend', async () => {
            row.classList.remove('dragging');
            row.draggable = false;
            draggingRow = null;
            updateOrderLabels();

            const currentOrder = getRows().map((item) => Number(item.dataset.layerId));
            const hasChanged = JSON.stringify(currentOrder) !== JSON.stringify(dragStartOrder);
            if (hasChanged) {
                await persistNewOrder();
            }
        });
    });

    sortableBody.addEventListener('dragover', (event) => {
        event.preventDefault();

        if (!draggingRow) {
            return;
        }

        const afterElement = getDragAfterElement(event.clientY);
        if (!afterElement) {
            sortableBody.appendChild(draggingRow);
        } else {
            sortableBody.insertBefore(draggingRow, afterElement);
        }
    });
});
