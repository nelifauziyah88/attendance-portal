<!DOCTYPE html>
<html lang="en" class="h-full">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>Information List</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo.png') }}">
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <style>
        @keyframes rise {
            from {
                opacity: 0;
                transform: translateY(18px)
            }

            to {
                opacity: 1;
                transform: translateY(0)
            }
        }
    </style>
</head>
@php
    $event = ['name' => ''];

    $columns = ['NO.', 'BADGE ID', 'NAME', 'POSITION', 'DEPARTMENT', 'POINTS', 'WHATSAPP', 'ACTION'];

@endphp

<body
    class="bg-white font-normal text-slate-900 antialiased [font-family:'Plus_Jakarta_Sans',ui-sans-serif,system-ui,sans-serif]">
    <div class="group/shell flex min-h-screen flex-col">
        <input type="checkbox" id="sidebar-toggle" class="sr-only">

        <x-admin.navbar />

        <div class="flex flex-1">
            <x-admin.sidebar active="information-list" />

            <main class="cosmic-page min-w-0 flex-1 p-4 sm:p-6 lg:p-8">
                <div class="cosmic-banner rounded-3xl px-6 py-7 [animation:rise_.7s_ease-out_both] sm:px-9 sm:py-9">
                    <p class="text-xs font-semibold uppercase tracking-[.22em] text-white/75">Peserta & Master Attendance</p>
                    <h1 class="mt-2 break-words text-2xl font-bold tracking-tight text-white min-[400px]:text-3xl sm:text-4xl">
                        Information List</h1>
                </div>

                @if (session('success'))
                    <div role="status" class="mt-5 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800">
                        {{ session('success') }}
                    </div>
                @endif

                @if ($errors->any())
                    <div role="alert" class="mt-5 rounded-xl border border-rose-200 bg-rose-50 px-4 py-3 text-sm text-rose-800">
                        <p class="font-semibold">Karyawan belum dapat ditambahkan:</p>
                        <ul class="mt-1 list-inside list-disc">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <details class="cosmic-surface mt-6 rounded-2xl p-4 sm:p-6">
                    <summary class="cursor-pointer text-sm font-semibold text-[#10236f]">Tambah Peserta</summary>
                    <p class="mt-2 text-sm text-slate-500">Tambahkan peserta ke master attendance. Mode normal memerlukan RSVP hadir dan check-in sebelum Spin.</p>
                    <form method="POST" action="{{ route('admin.employee.store') }}" class="mt-4 grid gap-4 sm:grid-cols-2 lg:grid-cols-3">
                        @csrf
                        <label class="text-sm font-medium text-slate-700">Badge ID <span class="text-rose-600">*</span>
                            <input name="badge_id" value="{{ old('badge_id') }}" required maxlength="50" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-medium text-slate-700">Name <span class="text-rose-600">*</span>
                            <input name="name" value="{{ old('name') }}" required maxlength="255" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-medium text-slate-700">Department
                            <input name="department" value="{{ old('department') }}" list="employee-departments" maxlength="255" placeholder="Choose or type a department" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                            <datalist id="employee-departments">
                                @foreach ($departments as $option)
                                    <option value="{{ $option }}"></option>
                                @endforeach
                            </datalist>
                        </label>
                        <label class="text-sm font-medium text-slate-700">WhatsApp number <span class="text-rose-600">*</span>
                            <input name="whatsapp_number" value="{{ old('whatsapp_number') }}" required maxlength="32" inputmode="tel" placeholder="08xxxxxxxxxx" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-medium text-slate-700">Total points <span class="text-rose-600">*</span>
                            <input type="number" name="total_points" value="{{ old('total_points', 30) }}" required min="0" step="1" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                        </label>
                        <label class="text-sm font-medium text-slate-700">Position
                            <input name="position" value="{{ old('position') }}" list="employee-positions" maxlength="255" placeholder="Choose or type a position" class="mt-1 h-11 w-full rounded-xl border border-slate-300 px-3 outline-none focus:border-[#001cff] focus:ring-4 focus:ring-blue-100">
                            <datalist id="employee-positions">
                                @foreach ($positions as $option)
                                    <option value="{{ $option }}"></option>
                                @endforeach
                            </datalist>
                        </label>
                        <label class="flex min-h-11 items-center gap-3 self-end rounded-xl border border-slate-300 px-3 text-sm font-medium text-slate-700">
                            <input type="checkbox" name="is_manager" value="1" @checked(old('is_manager')) class="size-4 rounded border-slate-300 text-[#001cff] focus:ring-blue-200">
                            Is this employee a manager?
                        </label>
                        <div class="sm:col-span-2 lg:col-span-3">
                            <button type="submit" class="cosmic-cta inline-flex h-11 items-center rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#7c9cfc]/50">Save employee</button>
                        </div>
                    </form>
                </details>

                <section
                    class="cosmic-surface mt-6 min-w-0 rounded-2xl p-4 sm:mt-8 sm:p-6 [animation:rise_.7s_.1s_ease-out_both]">
                    <div class="mb-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-end">
                        <select id="confirmation-department-filter" name="department"
                            aria-label="Filter by department"
                            class="h-11 w-full rounded-xl border border-violet-200 bg-violet-50/60 px-4 text-sm outline-none transition focus:border-fuchsia-600 focus:bg-white focus:ring-4 focus:ring-fuchsia-100 sm:w-52">
                            <option value="">All departments</option>
                            @foreach ($departments ?? [] as $department)
                                <option value="{{ $department }}" @selected(request('department') === $department)>{{ $department }}
                                </option>
                            @endforeach
                        </select>
                        <form id="employee-search-form" method="GET" action="{{ url()->current() }}"
                            class="w-full sm:max-w-sm">
                            <input id="employee-search-input" type="search" name="search" value="{{ $search }}"
                                placeholder="Search badge ID or employee..." aria-label="Search badge ID or employee"
                                autocomplete="off"
                                class="h-11 w-full rounded-xl border border-violet-200 bg-violet-50/60 px-4 text-sm outline-none transition placeholder:text-slate-400 focus:border-fuchsia-600 focus:bg-white focus:ring-4 focus:ring-fuchsia-100">
                            <button type="submit" class="sr-only">Search</button>
                        </form>

                        <button type="button" id="employee-export"
                            class="cosmic-cta inline-flex h-11 shrink-0 items-center justify-center gap-2 rounded-xl px-5 text-sm font-semibold focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#7c9cfc]/50 active:scale-[.98]">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true">
                                <path d="M12 3v12" />
                                <path d="m7 10 5 5 5-5" />
                                <path d="M5 21h14" />
                            </svg>
                            Export Excel
                        </button>
                    </div>

                    <div class="-mx-1 overflow-x-auto overscroll-x-contain px-1">
                        <table id="employee-table"
                            class="w-full min-w-[1120px] border-separate border-spacing-0 text-left text-sm">
                            <thead>
                                <tr class="cosmic-table-head text-[11px] font-semibold tracking-widest text-white">
                                    @foreach ($columns as $column)
                                        <th @class([
                                            'whitespace-nowrap px-3 py-4 font-semibold sm:px-5 sm:py-5',
                                            'rounded-l-xl' => $loop->first,
                                            'rounded-r-xl' => $loop->last,
                                        ])>
                                            @if ($column === 'ACTION')
                                                <span class="relative inline-flex items-center gap-1.5">
                                                    {{ $column }}
                                                    <button type="button" data-info-toggle aria-expanded="false"
                                                        aria-controls="action-info" aria-label="About the action column"
                                                        class="grid size-5 place-items-center rounded-full text-slate-400 transition duration-300 hover:text-[#003eff] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100 aria-expanded:text-[#003eff]">
                                                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor"
                                                            stroke-width="2" stroke-linecap="round"
                                                            stroke-linejoin="round" class="size-4" aria-hidden="true">
                                                            <circle cx="12" cy="12" r="9" />
                                                            <path d="M12 11v5" />
                                                            <path d="M12 8h.01" />
                                                        </svg>
                                                    </button>
                                                    <div id="action-info" role="tooltip" hidden
                                                        class="absolute right-0 top-full z-20 mt-3 w-56 whitespace-normal rounded-2xl rounded-tr-sm bg-[#003eff] px-4 py-3 text-left text-xs font-normal normal-case leading-relaxed tracking-normal text-white shadow-xl shadow-blue-200/60">
                                                        <span
                                                            class="absolute -top-1 right-2 size-3 rotate-45 bg-[#003eff]"></span>
                                                        <p class="relative">Tindakan ini digunakan untuk menandai
                                                            karyawan jika mereka adalah seorang manager.</p>
                                                    </div>
                                                </span>
                                            @else
                                                {{ $column }}
                                            @endif
                                        </th>
                                    @endforeach
                                </tr>
                            </thead>

                            <tbody>
                                @forelse ($employees as $employee)
                                    <tr class="transition duration-300 even:bg-slate-50/60 hover:bg-violet-50/60 [animation:rise_.6s_ease-out_both]"
                                        style="animation-delay: {{ 0.2 + $loop->index * 0.06 }}s">
                                        <td
                                            class="whitespace-nowrap border-b border-slate-100 px-3 py-4 text-slate-500 sm:px-5 sm:py-8">
                                            {{ sprintf('%02d', $employees->firstItem() + $loop->index) }}</td>
                                        <td
                                            class="whitespace-nowrap border-b border-slate-100 px-3 py-4 text-slate-500 sm:px-5 sm:py-8">
                                            {{ $employee['badge'] }}</td>
                                        <td
                                            class="border-b border-slate-100 px-3 py-4 font-semibold text-[#10236f] sm:px-5 sm:py-8">
                                            {{ $employee['name'] }}</td>
                                        <td class="border-b border-slate-100 px-3 py-4 text-slate-500 sm:px-5 sm:py-8">
                                            {{ $employee['position'] }}</td>
                                        <td class="border-b border-slate-100 px-3 py-4 text-slate-500 sm:px-5 sm:py-8">
                                            @if ($employee['department'] !== '-')
                                                <span class="cosmic-badge">{{ $employee['department'] }}</span>
                                            @else
                                                -
                                            @endif
                                        </td>
                                        <td class="whitespace-nowrap border-b border-slate-100 px-3 py-4 sm:px-5 sm:py-8">
                                            <span class="cosmic-badge font-semibold">{{ $employee['total_points'] ?? 0 }} pts</span>
                                        </td>
                                        <td class="whitespace-nowrap border-b border-slate-100 px-3 py-4 font-mono text-slate-600 sm:px-5 sm:py-8">
                                            {{ filled($employee['whatsapp_number']) ? $employee['whatsapp_number'] : '-' }}
                                        </td>
                                        <td class="border-b border-slate-100 px-3 py-4 sm:px-5 sm:py-8">
                                            <div class="flex items-center gap-2">
                                                <button type="button" data-manager data-badge="{{ $employee['badge'] }}"
                                                    data-manager-url="{{ route('admin.employee.manager.update', ['badge' => $employee['badge']]) }}"
                                                    data-employee-name="{{ $employee['name'] }}"
                                                    data-manager-state="{{ $employee['is_manager'] ? '1' : '0' }}"
                                                    data-csrf-token="{{ csrf_token() }}"
                                                    aria-pressed="{{ $employee['is_manager'] ? 'true' : 'false' }}"
                                                    aria-label="{{ $employee['is_manager'] ? 'Remove manager status from' : 'Mark as manager' }} {{ $employee['name'] }}"
                                                    title="{{ $employee['is_manager'] ? 'Remove manager status' : 'Mark as manager' }}"
                                                    class="grid size-9 place-items-center rounded-lg border-2 border-slate-200 bg-white text-transparent transition duration-300 hover:border-[#001cff] hover:text-slate-300 focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-blue-100 active:scale-95 aria-pressed:border-emerald-500 aria-pressed:bg-emerald-500 aria-pressed:text-white">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" class="size-5" aria-hidden="true"><path d="M5 12.5l4.5 4.5L19 7.5" /></svg>
                                                </button>
                                                <button type="button" data-edit-employee
                                                    data-update-url="{{ route('admin.employee.update', ['employeeId' => $employee['id']]) }}"
                                                    data-id="{{ $employee['id'] }}" data-name="{{ $employee['name'] }}"
                                                    data-badge="{{ $employee['badge'] }}" data-department="{{ $employee['department'] === '-' ? '' : $employee['department'] }}"
                                                    data-whatsapp="{{ $employee['whatsapp_number'] ?? '' }}" data-points="{{ $employee['total_points'] ?? 0 }}"
                                                    data-manager="{{ $employee['is_manager'] ? '1' : '0' }}" data-csrf-token="{{ csrf_token() }}"
                                                    aria-label="Edit participant {{ $employee['name'] }}" title="Edit participant"
                                                    class="grid size-9 place-items-center rounded-lg border border-[#7c9cfc]/60 bg-[#7c9cfc]/15 text-[#001cff] transition hover:bg-[#7c9cfc]/30 hover:shadow-[0_0_20px_rgba(124,156,252,0.45)] focus-visible:outline-none focus-visible:ring-4 focus-visible:ring-[#7c9cfc]/40">
                                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" class="size-4" aria-hidden="true"><path d="M12 20h9"/><path d="M16.5 3.5a2.12 2.12 0 0 1 3 3L8 18l-4 1 1-4Z"/></svg>
                                                </button>
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="{{ count($columns) }}"
                                            class="px-5 py-12 text-center text-sm text-slate-500">No employees found.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    <div id="employee-pagination" class="mt-5">{{ $employees->links() }}</div>
                </section>
            </main>
        </div>
    </div>

    <dialog id="employee-edit-dialog" aria-labelledby="employee-edit-title"
        class="cosmic-modal m-auto w-[calc(100%-2rem)] max-w-2xl rounded-3xl p-0 backdrop:bg-[#061344]/60 backdrop:backdrop-blur-sm">
        <form id="employee-edit-form" class="overflow-hidden rounded-3xl">
            <header class="cosmic-modal-header flex items-start justify-between gap-4 px-6 py-5 text-white sm:px-8">
                <div>
                    <p class="text-xs font-semibold uppercase tracking-[.2em] text-white/75">Information List</p>
                    <h2 id="employee-edit-title" class="mt-1 text-xl font-semibold sm:text-2xl">Update Data Peserta</h2>
                </div>
                <button type="button" data-close-edit aria-label="Close modal" class="grid size-9 shrink-0 place-items-center rounded-full border border-white/40 text-xl leading-none transition hover:bg-white/15">&times;</button>
            </header>
            <div class="grid gap-4 p-6 sm:grid-cols-2 sm:p-8">
                <label class="text-sm font-medium text-slate-700">Nama lengkap <span class="text-rose-600">*</span>
                    <input name="name" required maxlength="255" class="cosmic-input" autocomplete="name">
                </label>
                <label class="text-sm font-medium text-slate-700">Badge ID / Employee ID <span class="text-rose-600">*</span>
                    <input name="badge_id" required maxlength="50" class="cosmic-input">
                </label>
                <label class="text-sm font-medium text-slate-700">Departemen
                    <input name="department" maxlength="255" class="cosmic-input">
                </label>
                <label class="text-sm font-medium text-slate-700">Nomor WhatsApp
                    <input name="whatsapp_number" type="text" maxlength="32" inputmode="tel" class="cosmic-input" placeholder="08xxxxxxxxxx">
                </label>
                <label class="text-sm font-medium text-slate-700">Total points <span class="text-rose-600">*</span>
                    <input name="total_points" type="number" required min="0" step="1" class="cosmic-input">
                </label>
                <label class="flex min-h-11 items-center gap-3 self-end rounded-xl border border-[#7c9cfc]/50 bg-[#7c9cfc]/10 px-3 text-sm font-medium text-[#10236f]">
                    <input name="is_manager" type="checkbox" class="size-4 rounded border-[#7c9cfc] text-[#001cff] focus:ring-[#7c9cfc]">
                    Status Manager
                </label>
            </div>
            <footer class="flex flex-col-reverse justify-end gap-3 border-t border-[#7c9cfc]/30 bg-white/80 px-6 py-4 sm:flex-row sm:px-8">
                <button type="button" data-cancel-edit class="min-h-11 rounded-xl border border-[#7c9cfc]/60 bg-white px-5 text-sm font-semibold text-[#10236f] transition hover:bg-[#7c9cfc]/10">Batal</button>
                <button type="submit" data-save-edit class="cosmic-cta min-h-11 rounded-xl px-6 text-sm font-semibold text-white">Simpan Perubahan</button>
            </footer>
        </form>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const form = document.getElementById('employee-search-form');
            const input = document.getElementById('employee-search-input');
            const departmentFilter = document.getElementById('confirmation-department-filter');
            const pagination = document.getElementById('employee-pagination');
            const table = document.getElementById('employee-table');
            const exportButton = document.getElementById('employee-export');
            const editDialog = document.getElementById('employee-edit-dialog');
            const editForm = document.getElementById('employee-edit-form');
            const saveEditButton = document.querySelector('[data-save-edit]');
            let debounceTimer;
            let activeRequest;

            async function loadResults(url, historyMode = 'replace') {
                activeRequest?.abort();
                activeRequest = new AbortController();
                table.setAttribute('aria-busy', 'true');

                try {
                    const response = await fetch(url, {
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                        signal: activeRequest.signal,
                    });

                    if (!response.ok) throw new Error('Unable to load employee results.');

                    const page = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const nextBody = page.querySelector('#employee-table tbody');
                    const nextPagination = page.getElementById('employee-pagination');

                    if (!nextBody) throw new Error('Employee table was not returned.');

                    table.tBodies[0].replaceWith(nextBody);
                    pagination.innerHTML = nextPagination?.innerHTML ?? '';

                    if (historyMode === 'push') history.pushState({}, '', url);
                    else if (historyMode === 'replace') history.replaceState({}, '', url);
                    return true;
                } catch (error) {
                    if (error.name !== 'AbortError') console.error(error);
                    return false;
                } finally {
                    table.removeAttribute('aria-busy');
                }
            }

            function syncFilterParams(url) {
                const query = input.value.trim();

                if (query) url.searchParams.set('search', query);
                else url.searchParams.delete('search');

                const department = departmentFilter.value;
                if (department) url.searchParams.set('department', department);
                else url.searchParams.delete('department');
            }

            function search() {
                const url = new URL(window.location.href);
                url.searchParams.delete('page');

                syncFilterParams(url);

                loadResults(url.toString());
            }

            form.addEventListener('submit', event => {
                event.preventDefault();
                search();
            });

            input.addEventListener('input', () => {
                window.clearTimeout(debounceTimer);
                debounceTimer = window.setTimeout(search, 300);
            });

            departmentFilter.addEventListener('change', search);

            pagination.addEventListener('click', event => {
                const link = event.target.closest('a[href]');
                if (!link) return;

                event.preventDefault();
                loadResults(link.href, 'push');
            });

            table.addEventListener('click', async event => {
                const editButton = event.target.closest('[data-edit-employee]');
                if (editButton) {
                    editForm.action = editButton.dataset.updateUrl;
                    editForm.dataset.csrfToken = editButton.dataset.csrfToken;
                    editForm.elements.name.value = editButton.dataset.name;
                    editForm.elements.badge_id.value = editButton.dataset.badge;
                    editForm.elements.department.value = editButton.dataset.department;
                    editForm.elements.whatsapp_number.value = editButton.dataset.whatsapp;
                    editForm.elements.total_points.value = editButton.dataset.points;
                    editForm.elements.is_manager.checked = editButton.dataset.manager === '1';
                    editDialog.showModal();
                    editForm.elements.name.focus();
                    return;
                }

                const button = event.target.closest('[data-manager]');
                if (!button || button.disabled) return;

                const isManager = button.dataset.managerState !== '1';
                const employeeName = button.dataset.employeeName;
                const confirmation = await window.Swal.fire({
                    icon: 'question',
                    title: isManager ? 'Mark as manager?' : 'Remove manager status?',
                    text: isManager ?
                        `Are you sure you want to mark ${employeeName} as a manager?` :
                        `Are you sure you want to remove manager status from ${employeeName}?`,
                    showCancelButton: true,
                    confirmButtonText: isManager ? 'Yes, mark as manager' :
                        'Yes, remove status',
                    cancelButtonText: 'Cancel',
                    confirmButtonColor: '#001cff',
                    cancelButtonColor: '#64748b',
                });

                if (!confirmation.isConfirmed) return;

                button.disabled = true;

                try {
                    const response = await fetch(button.dataset.managerUrl, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': button.dataset.csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify({
                            is_manager: isManager
                        }),
                    });
                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        throw new Error(result.message || 'Unable to update manager status.');
                    }

                    button.dataset.managerState = result.is_manager ? '1' : '0';
                    button.setAttribute('aria-pressed', result.is_manager ? 'true' : 'false');
                    button.title = result.is_manager ? 'Remove manager status' : 'Mark as manager';
                    button.setAttribute('aria-label', `${button.title} ${employeeName}`);
                } catch (error) {
                    await window.Swal.fire({
                        icon: 'error',
                        title: 'Update failed',
                        text: error.message,
                        confirmButtonColor: '#001cff',
                    });
                } finally {
                    button.disabled = false;
                }
            });

            editForm.addEventListener('submit', async event => {
                event.preventDefault();
                saveEditButton.disabled = true;
                saveEditButton.textContent = 'Menyimpan...';

                try {
                    const values = Object.fromEntries(new FormData(editForm).entries());
                    values.is_manager = editForm.elements.is_manager.checked;
                    const response = await fetch(editForm.action, {
                        method: 'PATCH',
                        headers: {
                            'Accept': 'application/json',
                            'Content-Type': 'application/json',
                            'X-CSRF-TOKEN': editForm.dataset.csrfToken,
                            'X-Requested-With': 'XMLHttpRequest',
                        },
                        body: JSON.stringify(values),
                    });
                    const result = await response.json();

                    if (!response.ok || !result.success) {
                        const validationMessage = Object.values(result.errors || {}).flat()[0];
                        throw new Error(validationMessage || result.message || 'Data peserta gagal diperbarui.');
                    }

                    editDialog.close();
                    const refreshed = await loadResults(window.location.href, 'none');
                    if (!refreshed) window.location.reload();
                    await window.Swal.fire({
                        toast: true,
                        position: 'top-end',
                        icon: 'success',
                        title: result.message,
                        showConfirmButton: false,
                        timer: 2600,
                        timerProgressBar: true,
                    });
                } catch (error) {
                    await window.Swal.fire({
                        icon: 'error',
                        title: 'Update gagal',
                        text: error.message,
                        confirmButtonColor: '#001cff',
                    });
                } finally {
                    saveEditButton.disabled = false;
                    saveEditButton.textContent = 'Simpan Perubahan';
                }
            });

            document.querySelector('[data-close-edit]').addEventListener('click', () => editDialog.close());
            document.querySelector('[data-cancel-edit]').addEventListener('click', () => editDialog.close());

            const infoToggle = document.querySelector('[data-info-toggle]');
            const infoBubble = document.getElementById('action-info');

            function setInfo(open) {
                infoBubble.hidden = !open;
                infoToggle.setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            infoToggle.addEventListener('click', event => {
                event.stopPropagation();
                setInfo(infoBubble.hidden);
            });

            document.addEventListener('click', event => {
                if (!infoBubble.contains(event.target)) setInfo(false);
            });

            document.addEventListener('keydown', event => {
                if (event.key === 'Escape') setInfo(false);
            });

            const EXPORT_MAX_PAGES = 500;
            const headers = [...table.tHead.rows[0].cells]
                .slice(0, -1)
                .map((cell) => cell.textContent.trim());

            function buildExportUrl(page) {
                const url = new URL(window.location.href);
                url.search = '';

                syncFilterParams(url);
                url.searchParams.set('page', page);

                return url.toString();
            }

            async function collectRows() {
                const rows = [];
                let previousKey = '';

                for (let page = 1; page <= EXPORT_MAX_PAGES; page++) {
                    const response = await fetch(buildExportUrl(page), {
                        headers: {
                            'Accept': 'text/html',
                            'X-Requested-With': 'XMLHttpRequest'
                        },
                    });

                    if (!response.ok) throw new Error('Unable to load data for export.');

                    const doc = new DOMParser().parseFromString(await response.text(), 'text/html');
                    const pageRows = [...doc.querySelectorAll('#employee-table tbody tr')]
                        .filter((row) => row.cells.length > headers.length)
                        .map((row) => [...row.cells]
                            .slice(0, headers.length)
                            .map((cell) => cell.textContent.trim().replace(/\s+/g, ' ')));

                    if (!pageRows.length) break;

                    const key = pageRows[0].join('|');
                    if (key === previousKey) break;
                    previousKey = key;

                    rows.push(...pageRows);
                }

                return rows;
            }

            function columnWidth(value) {
                return Math.min(Math.max(String(value).length + 3, 10), 45);
            }

            async function buildWorkbook(rows) {
                if (!window.ExcelJS) {
                    throw new Error('ExcelJS is not loaded.');
                }

                const workbook = new window.ExcelJS.Workbook();
                const worksheet = workbook.addWorksheet('Information List');
                const sheetRows = [headers, ...rows.map((row, index) => [
                    String(index + 1).padStart(2, '0'),
                    ...row.slice(1),
                ])];

                worksheet.addRows(sheetRows);

                worksheet.columns = headers.map((_, columnIndex) => ({
                    width: sheetRows.reduce((maxWidth, row) => {
                        return Math.max(maxWidth, columnWidth(row[columnIndex] ?? ''));
                    }, 10),
                }));

                worksheet.getRow(1).eachCell((cell) => {
                    cell.font = {
                        bold: true,
                        color: {
                            argb: 'FFFFFFFF'
                        },
                    };
                    cell.fill = {
                        type: 'pattern',
                        pattern: 'solid',
                        fgColor: {
                            argb: 'FF7A2CC0'
                        },
                    };
                });

                worksheet.eachRow((row) => {
                    row.eachCell((cell) => {
                        cell.numFmt = '@';
                        cell.border = {
                            top: {
                                style: 'thin',
                                color: {
                                    argb: 'FFB7B7B7'
                                },
                            },
                            left: {
                                style: 'thin',
                                color: {
                                    argb: 'FFB7B7B7'
                                },
                            },
                            bottom: {
                                style: 'thin',
                                color: {
                                    argb: 'FFB7B7B7'
                                },
                            },
                            right: {
                                style: 'thin',
                                color: {
                                    argb: 'FFB7B7B7'
                                },
                            },
                        };
                    });
                });

                const buffer = await workbook.xlsx.writeBuffer();

                return new Blob([buffer], {
                    type: 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet'
                });
            }

            function downloadFile(blob, filename) {
                const href = URL.createObjectURL(blob);
                const anchor = document.createElement('a');

                anchor.href = href;
                anchor.download = filename;
                document.body.appendChild(anchor);
                anchor.click();
                anchor.remove();

                window.setTimeout(() => URL.revokeObjectURL(href), 1000);
            }

            exportButton.addEventListener('click', async () => {
                exportButton.disabled = true;
                exportButton.classList.add('opacity-60', 'pointer-events-none');

                try {
                    const rows = await collectRows();

                    if (!rows.length) {
                        window.alert('No data to export.');
                        return;
                    }

                    const date = new Date().toISOString().slice(0, 10);
                    downloadFile(await buildWorkbook(rows), `information-list-${date}.xlsx`);
                } catch (error) {
                    console.error(error);
                    window.alert(`Unable to export the data: ${error.message}`);
                } finally {
                    exportButton.disabled = false;
                    exportButton.classList.remove('opacity-60', 'pointer-events-none');
                }
            });

            window.addEventListener('popstate', () => {
                const params = new URLSearchParams(window.location.search);
                input.value = params.get('search') ?? '';
                departmentFilter.value = params.get('department') ?? '';
                loadResults(window.location.href, 'none');
            });
        });
    </script>
</body>

</html>
