import './bootstrap';

class FocusTrap {
    constructor(container) {
        this.container = container;
        this.focusableSelectors = [
            'a[href]',
            'button:not([disabled])',
            'textarea:not([disabled])',
            'input:not([type="hidden"]):not([disabled])',
            'select:not([disabled])',
            '[tabindex]:not([tabindex="-1"])'
        ];
        this.handleKeyDown = this.handleKeyDown.bind(this);
    }

    activate() {
        document.addEventListener('keydown', this.handleKeyDown);
    }

    deactivate() {
        document.removeEventListener('keydown', this.handleKeyDown);
    }

    getFocusableElements() {
        return Array.from(
            this.container.querySelectorAll(this.focusableSelectors.join(','))
        ).filter((el) => !el.hasAttribute('disabled') && el.offsetParent !== null);
    }

    handleKeyDown(event) {
        if (event.key !== 'Tab') {
            return;
        }

        const focusableElements = this.getFocusableElements();
        if (!focusableElements.length) {
            event.preventDefault();
            return;
        }

        const first = focusableElements[0];
        const last = focusableElements[focusableElements.length - 1];

        if (event.shiftKey) {
            if (document.activeElement === first) {
                event.preventDefault();
                last.focus();
            }
        } else if (document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }
}

class AdminUserModal {
    constructor(rootElement) {
        this.root = rootElement;
        this.activeModal = null;
        this.focusTrap = null;
        this.bodyScrollPosition = 0;

        this.handleTriggerClick = this.handleTriggerClick.bind(this);
        this.handleBackdropClick = this.handleBackdropClick.bind(this);
        this.handleKeyDown = this.handleKeyDown.bind(this);
    }

    init() {
        const table = document.querySelector('[data-admin-users-table="true"]');
        if (!table) {
            return;
        }

        this.root.innerHTML = '';
        table.addEventListener('click', this.handleTriggerClick);
    }

    async handleTriggerClick(event) {
        const trigger = event.target.closest('[data-action]');
        if (!trigger) {
            return;
        }

        const action = trigger.getAttribute('data-action');
        const userId = trigger.getAttribute('data-user-id');
        const url = trigger.getAttribute('data-url');

        if (!action || !userId || !url) {
            return;
        }

        try {
            const response = await window.axios.get(url, {
                headers: {
                    Accept: 'application/json',
                },
            });

            if (action === 'view') {
                this.openViewModal(response.data.data);
            } else if (action === 'edit') {
                const updateUrl = trigger.getAttribute('data-update-url');
                this.openEditModal(response.data.data, updateUrl);
            }
        } catch (error) {
            console.error('Failed to fetch user data:', error);
            alert('Terjadi kesalahan saat memuat data pengguna.');
        }
    }

    openViewModal(data) {
        const modal = this.renderModal({
            title: 'Detail Pengguna',
            content: this.buildViewContent(data),
            footer: this.buildDefaultFooter(),
            type: 'view',
        });

        this.showModal(modal);
    }

    openEditModal(data, updateUrl) {
        const modal = this.renderModal({
            title: 'Edit Pengguna',
            content: this.buildEditContent(data),
            footer: this.buildEditFooter(updateUrl),
            type: 'edit',
        });

        const form = modal.querySelector('form[data-user-edit-form]');
        form.addEventListener('submit', (event) => this.handleEditSubmit(event, updateUrl));

        this.showModal(modal, () => {
            const firstField = modal.querySelector('input[name="name"]');
            if (firstField) {
                firstField.focus();
            }
        });
    }

    buildViewContent(data) {
        const statistics = data.statistics || {};
        const recentApplications = data.recent_applications || [];

        return `
            <div class="space-y-6">
                <div class="rounded-xl border border-gray-200 bg-gray-50 p-4">
                    <div class="flex items-center gap-4">
                        <div class="h-12 w-12 flex-shrink-0 rounded-full bg-blue-100 text-blue-700 flex items-center justify-center text-lg font-semibold">
                            ${data.name ? data.name.charAt(0).toUpperCase() : '?'}
                        </div>
                        <div>
                            <h4 class="text-lg font-semibold text-gray-900">${data.name}</h4>
                            <p class="text-sm text-gray-600">${data.email}</p>
                        </div>
                    </div>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    ${this.buildInfoCard('Role', data.formatted_role)}
                    ${this.buildInfoCard('Bergabung', data.joined_at)}
                    ${statistics.jobs_count !== undefined ? this.buildInfoCard('Total Lowongan', statistics.jobs_count) : ''}
                    ${statistics.applications_count !== undefined ? this.buildInfoCard('Total Lamaran', statistics.applications_count) : ''}
                    ${statistics.applications_total !== undefined ? this.buildInfoCard('Lamaran Dikirim', statistics.applications_total) : ''}
                    ${statistics.applications_processed !== undefined ? this.buildInfoCard('Sedang Diproses', statistics.applications_processed) : ''}
                    ${statistics.applications_success !== undefined ? this.buildInfoCard('Diterima', statistics.applications_success) : ''}
                    ${statistics.managed_since ? this.buildInfoCard('Aktif Sejak', statistics.managed_since) : ''}
                </div>

                ${data.company ? `
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h5 class="text-sm font-semibold text-gray-700 mb-3">Profil UMKM</h5>
                        <dl class="space-y-2">
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Nama Usaha</dt>
                                <dd class="text-sm text-gray-800">${data.company.name ?? '-'}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Bidang</dt>
                                <dd class="text-sm text-gray-800">${data.company.industry ?? '-'}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Alamat</dt>
                                <dd class="text-sm text-gray-800">${data.company.address ?? '-'}</dd>
                            </div>
                            <div>
                                <dt class="text-xs uppercase text-gray-500">Terdaftar</dt>
                                <dd class="text-sm text-gray-800">${data.company.created_at ?? '-'}</dd>
                            </div>
                        </dl>
                    </div>
                ` : ''}

                ${recentApplications.length ? `
                    <div class="rounded-xl border border-gray-200 p-4">
                        <h5 class="text-sm font-semibold text-gray-700 mb-3">Lamaran Terbaru</h5>
                        <div class="space-y-3">
                            ${recentApplications.map((item) => `
                                <div class="rounded-lg bg-gray-50 p-3">
                                    <p class="text-sm font-semibold text-gray-900">${item.job_title}</p>
                                    <p class="text-xs text-gray-600">${item.company_name}</p>
                                    <p class="mt-1 text-xs text-gray-500">Status: <span class="font-medium">${item.status}</span></p>
                                    <p class="text-xs text-gray-500">Dikirim: ${item.submitted_at}</p>
                                </div>
                            `).join('')}
                        </div>
                    </div>
                ` : ''}
            </div>
        `;
    }

    buildEditContent(data) {
        return `
            <form data-user-edit-form class="space-y-5">
                <div class="grid grid-cols-1 gap-4">
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="user-name">Nama</label>
                        <input id="user-name" name="name" type="text" required value="${data.name ?? ''}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="user-email">Email</label>
                        <input id="user-email" name="email" type="email" required value="${data.email ?? ''}"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="user-role">Role</label>
                        <select id="user-role" name="role" required
                                class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                            <option value="super_admin" ${data.role === 'super_admin' ? 'selected' : ''}>Super Admin</option>
                            <option value="umkm" ${data.role === 'umkm' ? 'selected' : ''}>UMKM</option>
                            <option value="jobseeker" ${data.role === 'jobseeker' ? 'selected' : ''}>Jobseeker</option>
                        </select>
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="user-password">Password Baru</label>
                        <input id="user-password" name="password" type="password"
                               placeholder="Kosongkan jika tidak ingin mengubah"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                    <div>
                        <label class="block text-sm font-semibold text-gray-700 mb-2" for="user-password-confirmation">Konfirmasi Password</label>
                        <input id="user-password-confirmation" name="password_confirmation" type="password"
                               class="w-full rounded-lg border border-gray-300 px-4 py-2 focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
                    </div>
                </div>
                <div data-form-error class="hidden rounded-lg border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-700"></div>
            </form>
        `;
    }

    buildInfoCard(label, value) {
        if (value === undefined || value === null || value === '') {
            return '';
        }

        return `
            <div class="rounded-xl border border-gray-200 bg-white p-4">
                <dt class="text-xs uppercase tracking-wide text-gray-500">${label}</dt>
                <dd class="mt-1 text-sm font-semibold text-gray-800">${value}</dd>
            </div>
        `;
    }

    buildDefaultFooter() {
        return `
            <button type="button" data-modal-close
                    class="inline-flex items-center rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">
                Tutup
            </button>
        `;
    }

    buildEditFooter(updateUrl) {
        return `
            <div class="flex w-full items-center justify-end gap-3">
                <button type="button" data-modal-close
                        class="inline-flex items-center rounded-lg bg-gray-100 px-4 py-2 text-sm font-semibold text-gray-700 hover:bg-gray-200">
                    Batal
                </button>
                <button type="submit" form="" data-modal-submit
                        class="inline-flex items-center rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white hover:bg-blue-700">
                    Simpan Perubahan
                </button>
            </div>
        `;
    }

    renderModal({ title, content, footer, type }) {
        const modalElement = document.createElement('div');
        modalElement.className = 'fixed inset-0 z-50 flex items-center justify-center px-4 py-6 sm:px-0';
        modalElement.setAttribute('role', 'dialog');
        modalElement.setAttribute('aria-modal', 'true');
        modalElement.dataset.modalType = type;

        modalElement.innerHTML = `
            <div class="absolute inset-0 bg-gray-900/80" data-modal-backdrop></div>
            <div class="relative w-full max-w-3xl transform rounded-2xl bg-white shadow-2xl transition-all">
                <div class="flex items-center justify-between border-b border-gray-200 px-6 py-4">
                    <h3 class="text-lg font-semibold text-gray-900">${title}</h3>
                    <button type="button" data-modal-close class="rounded-full p-1 text-gray-400 transition hover:bg-gray-100 hover:text-gray-600">
                        <span class="sr-only">Tutup</span>
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>
                <div class="max-h-[70vh] overflow-y-auto px-6 py-4" data-modal-content>
                    ${content}
                </div>
                <div class="border-t border-gray-200 bg-gray-50 px-6 py-4" data-modal-footer>
                    ${footer}
                </div>
            </div>
        `;

        return modalElement;
    }

    showModal(modalElement, onShown = null) {
        this.closeModal();

        this.root.appendChild(modalElement);
        this.activeModal = modalElement;

        this.bodyScrollPosition = window.scrollY;
        document.body.style.top = `-${this.bodyScrollPosition}px`;
        document.body.classList.add('overflow-hidden');

        const dialog = modalElement.querySelector('[role="dialog"] > div');
        this.focusTrap = new FocusTrap(dialog);
        this.focusTrap.activate();

        modalElement.querySelectorAll('[data-modal-close]').forEach((button) => {
            button.addEventListener('click', () => this.closeModal());
        });

        modalElement.querySelector('[data-modal-backdrop]').addEventListener('click', this.handleBackdropClick);
        document.addEventListener('keydown', this.handleKeyDown);

        const firstFocusable = dialog.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        if (firstFocusable) {
            firstFocusable.focus();
        }

        if (typeof onShown === 'function') {
            onShown();
        }
    }

    async handleEditSubmit(event, updateUrl) {
        event.preventDefault();

        const form = event.target;
        const submitButton = this.activeModal.querySelector('[data-modal-submit]');
        const errorBox = this.activeModal.querySelector('[data-form-error]');

        submitButton.disabled = true;
        submitButton.textContent = 'Menyimpan...';
        errorBox.classList.add('hidden');
        errorBox.textContent = '';

        const formData = new FormData(form);
        formData.append('_method', 'PUT');

        try {
            const response = await window.axios.post(updateUrl, formData, {
                headers: {
                    Accept: 'application/json',
                },
            });

            this.updateRowInTable(response.data.data);
            this.closeModal();
        } catch (error) {
            console.error('Failed to update user:', error);
            const message = error.response?.data?.message || 'Terjadi kesalahan saat menyimpan data.';
            errorBox.textContent = message;
            errorBox.classList.remove('hidden');
        } finally {
            submitButton.disabled = false;
            submitButton.textContent = 'Simpan Perubahan';
        }
    }

    updateRowInTable(data) {
        if (!data || !data.id) {
            return;
        }

        const row = document.querySelector(`[data-user-row="${data.id}"]`);
        if (!row) {
            return;
        }

        const nameElement = row.querySelector('[data-user-name]');
        const emailElement = row.querySelector('[data-user-email]');
        const roleBadge = row.querySelector('[data-user-role-badge]');
        const roleText = row.querySelector('[data-user-role-text]');

        if (nameElement && data.name) {
            nameElement.textContent = data.name;
        }

        if (emailElement && data.email) {
            emailElement.textContent = data.email;
        }

        if (roleBadge && data.role) {
            roleBadge.dataset.role = data.role;
            roleBadge.className = 'inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium';

            switch (data.role) {
                case 'super_admin':
                    roleBadge.classList.add('bg-red-100', 'text-red-800');
                    break;
                case 'umkm':
                    roleBadge.classList.add('bg-green-100', 'text-green-800');
                    break;
                case 'jobseeker':
                    roleBadge.classList.add('bg-blue-100', 'text-blue-800');
                    break;
                default:
                    roleBadge.classList.add('bg-gray-100', 'text-gray-800');
                    break;
            }
        }

        if (roleText && data.formatted_role) {
            roleText.textContent = data.formatted_role;
        }
    }

    handleBackdropClick(event) {
        if (event.target.dataset.modalBackdrop !== undefined) {
            this.closeModal();
        }
    }

    handleKeyDown(event) {
        if (event.key === 'Escape') {
            this.closeModal();
        }
    }

    closeModal() {
        if (!this.activeModal) {
            return;
        }

        this.activeModal.querySelector('[data-modal-backdrop]').removeEventListener('click', this.handleBackdropClick);
        document.removeEventListener('keydown', this.handleKeyDown);

        if (this.focusTrap) {
            this.focusTrap.deactivate();
            this.focusTrap = null;
        }

        this.activeModal.remove();
        this.activeModal = null;

        document.body.classList.remove('overflow-hidden');
        document.body.style.top = '';
        window.scrollTo(0, this.bodyScrollPosition);
    }
}

document.addEventListener('DOMContentLoaded', () => {
    const modalRoot = document.getElementById('user-modal-root');
    if (!modalRoot) {
        return;
    }

    const adminUserModal = new AdminUserModal(modalRoot);
    adminUserModal.init();
});
