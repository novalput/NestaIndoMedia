<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Customer Management</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.x.x/dist/cdn.min.js"></script>
    <style>
        [x-cloak] { display: none !important; }
    </style>
</head>
<body class="bg-slate-50 text-slate-900 antialiased min-h-screen">
    <div
        x-data="customerDashboard()"
        x-init="fetchCustomers()"
        class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8"
    >
        <div
            x-show="toast.visible"
            x-cloak
            x-transition:enter="transition ease-out duration-200"
            x-transition:enter-start="opacity-0 translate-y-2"
            x-transition:enter-end="opacity-100 translate-y-0"
            x-transition:leave="transition ease-in duration-150"
            x-transition:leave-start="opacity-100 translate-y-0"
            x-transition:leave-end="opacity-0 translate-y-2"
            class="fixed top-5 right-5 z-50 max-w-sm w-full rounded-xl shadow-lg border px-4 py-3 flex items-center justify-between gap-3"
            :class="toast.type === 'error' ? 'bg-red-50 border-red-200 text-red-800' : 'bg-emerald-50 border-emerald-200 text-emerald-800'"
        >
            <div class="flex items-center gap-2.5 text-sm font-medium">
                <span
                    class="inline-flex h-2.5 w-2.5 rounded-full shrink-0"
                    :class="toast.type === 'error' ? 'bg-red-500' : 'bg-emerald-500'"
                ></span>
                <span x-text="toast.message"></span>
            </div>
            <button
                type="button"
                @click="toast.visible = false"
                class="text-xs font-semibold opacity-70 hover:opacity-100"
            >
                Dismiss
            </button>
        </div>

        <header class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-6">
            <div>
                <h1 class="text-2xl font-bold tracking-tight text-slate-900">Customer Management</h1>
                <p class="text-sm text-slate-500 mt-1">Manage customer records via RESTful API</p>
            </div>
            <button
                type="button"
                @click="openCreateModal()"
                class="inline-flex items-center justify-center gap-2 rounded-lg bg-indigo-600 px-4 py-2.5 text-sm font-semibold text-white shadow-sm hover:bg-indigo-500 focus:outline-none focus:ring-2 focus:ring-indigo-600 focus:ring-offset-2 transition cursor-pointer"
            >
                + Add Customer
            </button>
        </header>

        <section class="bg-white rounded-xl shadow-sm border border-slate-200 overflow-hidden">
            <div class="p-4 border-b border-slate-200 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3 bg-slate-50/50">
                <div class="relative w-full sm:max-w-sm">
                    <input
                        type="text"
                        x-model="search"
                        @input.debounce.350ms="handleSearch()"
                        placeholder="Search by name or email..."
                        class="w-full rounded-lg border border-slate-300 bg-white pl-3.5 pr-9 py-2 text-sm text-slate-900 placeholder:text-slate-400 focus:border-indigo-500 focus:outline-none focus:ring-1 focus:ring-indigo-500"
                    >
                    <button
                        type="button"
                        x-show="search.length > 0"
                        x-cloak
                        @click="clearSearch()"
                        class="absolute inset-y-0 right-2.5 flex items-center text-xs text-slate-400 hover:text-slate-600"
                    >
                        Clear
                    </button>
                </div>
                <div class="flex items-center gap-2 text-sm text-slate-600">
                    <span>Per page:</span>
                    <select
                        x-model.number="perPage"
                        @change="changePerPage()"
                        class="rounded-lg border border-slate-300 bg-white px-2.5 py-1.5 text-sm text-slate-700 focus:border-indigo-500 focus:outline-none"
                    >
                        <option value="10">10</option>
                        <option value="25">25</option>
                        <option value="50">50</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="min-w-full divide-y divide-slate-200">
                    <thead class="bg-slate-50">
                        <tr>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">ID</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Name</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Email</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Phone Number</th>
                            <th scope="col" class="px-4 py-3 text-left text-xs font-semibold uppercase tracking-wider text-slate-500">Address</th>
                            <th scope="col" class="px-4 py-3 text-right text-xs font-semibold uppercase tracking-wider text-slate-500">Actions</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-200 bg-white">
                        <template x-if="loading">
                            <template x-for="skeleton in 5" :key="skeleton">
                                <tr class="animate-pulse">
                                    <td class="px-4 py-3.5"><div class="h-4 w-8 bg-slate-200 rounded"></div></td>
                                    <td class="px-4 py-3.5"><div class="h-4 w-32 bg-slate-200 rounded"></div></td>
                                    <td class="px-4 py-3.5"><div class="h-4 w-44 bg-slate-200 rounded"></div></td>
                                    <td class="px-4 py-3.5"><div class="h-4 w-28 bg-slate-200 rounded"></div></td>
                                    <td class="px-4 py-3.5"><div class="h-4 w-48 bg-slate-200 rounded"></div></td>
                                    <td class="px-4 py-3.5 text-right"><div class="h-4 w-24 bg-slate-200 rounded ml-auto"></div></td>
                                </tr>
                            </template>
                        </template>

                        <template x-if="!loading && customers.length === 0">
                            <tr>
                                <td colspan="6" class="px-4 py-12 text-center">
                                    <p class="text-sm font-medium text-slate-700">No customers found</p>
                                    <p class="text-xs text-slate-500 mt-1">Try adjusting your search or add a new customer.</p>
                                </td>
                            </tr>
                        </template>

                        <template x-if="!loading && customers.length > 0">
                            <template x-for="customer in customers" :key="customer.id">
                                <tr class="hover:bg-slate-50/80 transition-colors">
                                    <td class="px-4 py-3.5 text-sm font-medium text-slate-700 whitespace-nowrap" x-text="customer.id"></td>
                                    <td class="px-4 py-3.5 text-sm font-semibold text-slate-900 whitespace-nowrap" x-text="customer.name"></td>
                                    <td class="px-4 py-3.5 text-sm text-slate-600 whitespace-nowrap" x-text="customer.email"></td>
                                    <td class="px-4 py-3.5 text-sm text-slate-600 whitespace-nowrap" x-text="customer.phone_number"></td>
                                    <td class="px-4 py-3.5 text-sm text-slate-600 max-w-xs truncate" x-text="customer.address || '-'"></td>
                                    <td class="px-4 py-3.5 text-sm text-right whitespace-nowrap space-x-2">
                                        <button
                                            type="button"
                                            @click="openEditModal(customer.id)"
                                            class="inline-flex items-center rounded-md bg-amber-50 px-2.5 py-1.5 text-xs font-semibold text-amber-700 ring-1 ring-inset ring-amber-600/20 hover:bg-amber-100 transition cursor-pointer"
                                        >
                                            Edit
                                        </button>
                                        <button
                                            type="button"
                                            @click="openDeleteModal(customer)"
                                            class="inline-flex items-center rounded-md bg-red-50 px-2.5 py-1.5 text-xs font-semibold text-red-700 ring-1 ring-inset ring-red-600/20 hover:bg-red-100 transition cursor-pointer"
                                        >
                                            Delete
                                        </button>
                                    </td>
                                </tr>
                            </template>
                        </template>
                    </tbody>
                </table>
            </div>

            <div class="px-4 py-3.5 border-t border-slate-200 bg-slate-50/50 flex flex-col sm:flex-row sm:items-center sm:justify-between gap-3">
                <p class="text-sm text-slate-600">
                    Showing page <span class="font-semibold text-slate-900" x-text="pagination.current_page"></span>
                    of <span class="font-semibold text-slate-900" x-text="pagination.last_page"></span>
                    (<span class="font-semibold text-slate-900" x-text="pagination.total"></span> total customers)
                </p>

                <nav class="inline-flex items-center gap-1" aria-label="Pagination">
                    <button
                        type="button"
                        @click="goToPage(pagination.current_page - 1)"
                        :disabled="pagination.current_page <= 1 || loading"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Previous
                    </button>

                    <template x-for="page in pageNumbers()" :key="page">
                        <button
                            type="button"
                            @click="goToPage(page)"
                            :disabled="loading"
                            class="rounded-lg px-3 py-1.5 text-xs font-semibold transition cursor-pointer"
                            :class="page === pagination.current_page
                                ? 'bg-indigo-600 text-white border border-indigo-600'
                                : 'bg-white text-slate-700 border border-slate-300 hover:bg-slate-50'"
                            x-text="page"
                        ></button>
                    </template>

                    <button
                        type="button"
                        @click="goToPage(pagination.current_page + 1)"
                        :disabled="pagination.current_page >= pagination.last_page || loading"
                        class="rounded-lg border border-slate-300 bg-white px-3 py-1.5 text-xs font-semibold text-slate-700 hover:bg-slate-50 disabled:opacity-40 disabled:cursor-not-allowed cursor-pointer"
                    >
                        Next
                    </button>
                </nav>
            </div>
        </section>

        <div
            x-show="formModal.open"
            x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4"
        >
            <div
                @click.outside="closeFormModal()"
                class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-lg w-full overflow-hidden"
            >
                <div class="px-6 py-4 border-b border-slate-200 flex items-center justify-between">
                    <h2 class="text-lg font-semibold text-slate-900" x-text="formModal.mode === 'create' ? 'Add Customer' : 'Edit Customer'"></h2>
                    <button
                        type="button"
                        @click="closeFormModal()"
                        class="text-slate-400 hover:text-slate-600 text-sm font-medium"
                    >
                        Close
                    </button>
                </div>

                <div x-show="formModal.loadingDetail" class="p-8 text-center text-sm text-slate-500">
                    Loading customer details...
                </div>

                <form x-show="!formModal.loadingDetail" @submit.prevent="submitForm()" class="p-6 space-y-4">
                    <div>
                        <label for="customer-name" class="block text-sm font-medium text-slate-700 mb-1">
                            Name <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="customer-name"
                            type="text"
                            x-model="form.name"
                            required
                            class="w-full rounded-lg border px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            :class="errors.name ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'"
                        >
                        <template x-if="errors.name">
                            <p class="mt-1 text-xs text-red-600" x-text="errors.name[0]"></p>
                        </template>
                    </div>

                    <div>
                        <label for="customer-email" class="block text-sm font-medium text-slate-700 mb-1">
                            Email <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="customer-email"
                            type="email"
                            x-model="form.email"
                            required
                            class="w-full rounded-lg border px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            :class="errors.email ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'"
                        >
                        <template x-if="errors.email">
                            <p class="mt-1 text-xs text-red-600" x-text="errors.email[0]"></p>
                        </template>
                    </div>

                    <div>
                        <label for="customer-phone" class="block text-sm font-medium text-slate-700 mb-1">
                            Phone Number <span class="text-red-500">*</span>
                        </label>
                        <input
                            id="customer-phone"
                            type="tel"
                            x-model="form.phone_number"
                            required
                            class="w-full rounded-lg border px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            :class="errors.phone_number ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'"
                        >
                        <template x-if="errors.phone_number">
                            <p class="mt-1 text-xs text-red-600" x-text="errors.phone_number[0]"></p>
                        </template>
                    </div>

                    <div>
                        <label for="customer-address" class="block text-sm font-medium text-slate-700 mb-1">
                            Address
                        </label>
                        <textarea
                            id="customer-address"
                            rows="3"
                            x-model="form.address"
                            class="w-full rounded-lg border px-3 py-2 text-sm text-slate-900 focus:outline-none focus:ring-2"
                            :class="errors.address ? 'border-red-400 focus:ring-red-500' : 'border-slate-300 focus:ring-indigo-500'"
                        ></textarea>
                        <template x-if="errors.address">
                            <p class="mt-1 text-xs text-red-600" x-text="errors.address[0]"></p>
                        </template>
                    </div>

                    <div class="pt-3 flex items-center justify-end gap-3 border-t border-slate-100">
                        <button
                            type="button"
                            @click="closeFormModal()"
                            class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer"
                        >
                            Cancel
                        </button>
                        <button
                            type="submit"
                            :disabled="formModal.submitting"
                            class="rounded-lg bg-indigo-600 px-4 py-2 text-sm font-semibold text-white hover:bg-indigo-500 disabled:opacity-50 cursor-pointer"
                        >
                            <span x-text="formModal.submitting ? 'Saving...' : 'Save'"></span>
                        </button>
                    </div>
                </form>
            </div>
        </div>

        <div
            x-show="deleteModal.open"
            x-cloak
            class="fixed inset-0 z-40 flex items-center justify-center bg-slate-900/50 backdrop-blur-xs p-4"
        >
            <div
                @click.outside="closeDeleteModal()"
                class="bg-white rounded-2xl shadow-xl border border-slate-200 max-w-md w-full p-6"
            >
                <h2 class="text-lg font-semibold text-slate-900">Delete Customer</h2>
                <p class="mt-2 text-sm text-slate-600">
                    Apakah Anda yakin ingin menghapus data customer
                    <span class="font-semibold text-slate-900" x-text="deleteModal.customer?.name"></span>?
                </p>

                <div class="mt-6 flex items-center justify-end gap-3">
                    <button
                        type="button"
                        @click="closeDeleteModal()"
                        class="rounded-lg border border-slate-300 bg-white px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50 cursor-pointer"
                    >
                        Cancel
                    </button>
                    <button
                        type="button"
                        @click="confirmDelete()"
                        :disabled="deleteModal.submitting"
                        class="rounded-lg bg-red-600 px-4 py-2 text-sm font-semibold text-white hover:bg-red-500 disabled:opacity-50 cursor-pointer"
                    >
                        <span x-text="deleteModal.submitting ? 'Deleting...' : 'Confirm'"></span>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        function customerDashboard() {
            return {
                customers: [],
                loading: true,
                search: '',
                perPage: 10,
                pagination: {
                    current_page: 1,
                    last_page: 1,
                    total: 0,
                },
                formModal: {
                    open: false,
                    mode: 'create',
                    customerId: null,
                    loadingDetail: false,
                    submitting: false,
                },
                deleteModal: {
                    open: false,
                    customer: null,
                    submitting: false,
                },
                form: {
                    name: '',
                    email: '',
                    phone_number: '',
                    address: '',
                },
                errors: {},
                toast: {
                    visible: false,
                    message: '',
                    type: 'success',
                    timeoutId: null,
                },

                async fetchCustomers(page = 1) {
                    this.loading = true;
                    const params = new URLSearchParams({
                        page: String(page),
                        per_page: String(this.perPage),
                    });

                    if (this.search.trim() !== '') {
                        params.set('search', this.search.trim());
                    }

                    try {
                        const response = await fetch(`/api/customers?${params.toString()}`, {
                            headers: {
                                'Accept': 'application/json',
                            },
                        });
                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            this.showToast(result.message || 'Failed to load customers.', 'error');
                            return;
                        }

                        this.customers = result.data.data;
                        this.pagination = {
                            current_page: result.data.current_page,
                            last_page: result.data.last_page,
                            total: result.data.total,
                        };
                    } catch {
                        this.showToast('Network error while fetching customers.', 'error');
                    } finally {
                        this.loading = false;
                    }
                },

                handleSearch() {
                    this.fetchCustomers(1);
                },

                clearSearch() {
                    this.search = '';
                    this.fetchCustomers(1);
                },

                changePerPage() {
                    this.fetchCustomers(1);
                },

                goToPage(page) {
                    if (page < 1 || page > this.pagination.last_page || page === this.pagination.current_page) {
                        return;
                    }
                    this.fetchCustomers(page);
                },

                pageNumbers() {
                    const total = this.pagination.last_page;
                    const current = this.pagination.current_page;
                    const pages = [];
                    const start = Math.max(1, current - 2);
                    const end = Math.min(total, current + 2);

                    for (let i = start; i <= end; i++) {
                        pages.push(i);
                    }
                    return pages;
                },

                resetForm() {
                    this.form = {
                        name: '',
                        email: '',
                        phone_number: '',
                        address: '',
                    };
                    this.errors = {};
                },

                openCreateModal() {
                    this.resetForm();
                    this.formModal = {
                        open: true,
                        mode: 'create',
                        customerId: null,
                        loadingDetail: false,
                        submitting: false,
                    };
                },

                async openEditModal(customerId) {
                    this.resetForm();
                    this.formModal = {
                        open: true,
                        mode: 'edit',
                        customerId,
                        loadingDetail: true,
                        submitting: false,
                    };

                    try {
                        const response = await fetch(`/api/customers/${customerId}`, {
                            headers: {
                                'Accept': 'application/json',
                            },
                        });
                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            this.showToast(result.message || 'Customer not found.', 'error');
                            this.closeFormModal();
                            return;
                        }

                        this.form = {
                            name: result.data.name || '',
                            email: result.data.email || '',
                            phone_number: result.data.phone_number || '',
                            address: result.data.address || '',
                        };
                    } catch {
                        this.showToast('Failed to load customer details.', 'error');
                        this.closeFormModal();
                    } finally {
                        this.formModal.loadingDetail = false;
                    }
                },

                closeFormModal() {
                    this.formModal.open = false;
                    this.errors = {};
                },

                async submitForm() {
                    this.formModal.submitting = true;
                    this.errors = {};

                    const isCreate = this.formModal.mode === 'create';
                    const url = isCreate
                        ? '/api/customers'
                        : `/api/customers/${this.formModal.customerId}`;
                    const method = isCreate ? 'POST' : 'PUT';

                    try {
                        const response = await fetch(url, {
                            method,
                            headers: {
                                'Content-Type': 'application/json',
                                'Accept': 'application/json',
                            },
                            body: JSON.stringify(this.form),
                        });
                        const result = await response.json();

                        if (response.status === 422) {
                            this.errors = result.errors || {};
                            return;
                        }

                        if (!response.ok || !result.success) {
                            this.showToast(result.message || 'Failed to save customer.', 'error');
                            return;
                        }

                        this.closeFormModal();
                        this.showToast(result.message, 'success');
                        const targetPage = isCreate ? 1 : this.pagination.current_page;
                        await this.fetchCustomers(targetPage);
                    } catch {
                        this.showToast('Network error while saving customer.', 'error');
                    } finally {
                        this.formModal.submitting = false;
                    }
                },

                openDeleteModal(customer) {
                    this.deleteModal = {
                        open: true,
                        customer,
                        submitting: false,
                    };
                },

                closeDeleteModal() {
                    this.deleteModal.open = false;
                    this.deleteModal.customer = null;
                },

                async confirmDelete() {
                    if (!this.deleteModal.customer) {
                        return;
                    }

                    this.deleteModal.submitting = true;

                    try {
                        const response = await fetch(`/api/customers/${this.deleteModal.customer.id}`, {
                            method: 'DELETE',
                            headers: {
                                'Accept': 'application/json',
                            },
                        });
                        const result = await response.json();

                        if (!response.ok || !result.success) {
                            this.showToast(result.message || 'Failed to delete customer.', 'error');
                            return;
                        }

                        this.closeDeleteModal();
                        this.showToast(result.message, 'success');

                        const nextPage = this.customers.length === 1 && this.pagination.current_page > 1
                            ? this.pagination.current_page - 1
                            : this.pagination.current_page;
                        await this.fetchCustomers(nextPage);
                    } catch {
                        this.showToast('Network error while deleting customer.', 'error');
                    } finally {
                        this.deleteModal.submitting = false;
                    }
                },

                showToast(message, type = 'success') {
                    if (this.toast.timeoutId) {
                        clearTimeout(this.toast.timeoutId);
                    }

                    this.toast = {
                        visible: true,
                        message,
                        type,
                        timeoutId: setTimeout(() => {
                            this.toast.visible = false;
                        }, 3500),
                    };
                },
            };
        }
    </script>
</body>
</html>
