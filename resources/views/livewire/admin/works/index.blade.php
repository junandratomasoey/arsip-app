<?php

use App\Models\AuditLog;
use App\Models\OrganizationalUnit;
use App\Models\Work;
use App\Models\WorkStatus;
use Livewire\Attributes\Layout;
use Livewire\Attributes\Url;
use Livewire\Volt\Component;
use Livewire\WithPagination;

new #[Layout('layouts.app')] class extends Component
{
    use WithPagination;

    public string $search = '';
    public ?int $filterSatkerId = null;
    public ?int $filterStatusId = null;
    public ?int $filterFiscalYear = null;

    // '' = semua, 'softfile' = ada dokumen tanpa softfile,
    // 'hardcopy' = ada dokumen tanpa hardcopy, 'kosong' = belum ada dokumen.
    // Lewat URL supaya kartu di Dashboard bisa menaut langsung ke sini.
    #[Url(as: 'kelengkapan')]
    public string $filterCompleteness = '';

    public array $satkerOptions = [];
    public array $statusOptions = [];
    public array $fiscalYearOptions = [];

    public ?string $confirmingDeleteId = null;
    public string $deleteError = '';

    public function mount(): void
    {
        $this->satkerOptions = OrganizationalUnit::where('type', 'satker')->orderBy('name')->get()
            ->map(fn ($u) => ['id' => $u->id, 'name' => $u->name])->all();

        $this->statusOptions = WorkStatus::orderBy('order_column')->get()
            ->map(fn ($s) => ['id' => $s->id, 'name' => $s->name])->all();

        $this->fiscalYearOptions = Work::query()->whereNotNull('fiscal_year')
            ->distinct()->orderByDesc('fiscal_year')->pluck('fiscal_year')->all();
    }

    public function updatingSearch(): void
    {
        $this->resetPage();
    }

    public function updatingFilterCompleteness(): void
    {
        $this->resetPage();
    }

    public function updatingFilterSatkerId(): void
    {
        $this->resetPage();
    }

    public function updatingFilterStatusId(): void
    {
        $this->resetPage();
    }

    public function updatingFilterFiscalYear(): void
    {
        $this->resetPage();
    }

    public function with(): array
    {
        $works = Work::query()
            ->with(['workType', 'workStatus', 'satkerUnit', 'ppkUnit'])
            ->withCount([
                'documents',
                'documents as softfile_count' => fn ($d) => $d->withSoftfile(),
                'documents as hardcopy_count' => fn ($d) => $d->withHardcopy(),
            ])
            ->when($this->search, fn ($q) => $q->where(fn ($q2) => $q2
                ->where('code', 'like', "%{$this->search}%")
                ->orWhere('name', 'like', "%{$this->search}%")))
            ->when($this->filterSatkerId, fn ($q) => $q->where('satker_unit_id', $this->filterSatkerId))
            ->when($this->filterStatusId, fn ($q) => $q->where('work_status_id', $this->filterStatusId))
            ->when($this->filterFiscalYear, fn ($q) => $q->where('fiscal_year', $this->filterFiscalYear))
            ->when($this->filterCompleteness === 'softfile', fn ($q) => $q->whereHas('documents', fn ($d) => $d->withoutSoftfile()))
            ->when($this->filterCompleteness === 'hardcopy', fn ($q) => $q->whereHas('documents', fn ($d) => $d->withoutHardcopy()))
            ->when($this->filterCompleteness === 'kosong', fn ($q) => $q->doesntHave('documents'))
            ->orderByDesc('created_at')
            ->paginate(15);

        return ['works' => $works];
    }

    public function confirmDelete(string $id): void
    {
        abort_unless(auth()->user()->can('work.delete'), 403);
        $this->confirmingDeleteId = $id;
        $this->deleteError = '';
    }

    public function cancelDelete(): void
    {
        $this->confirmingDeleteId = null;
        $this->deleteError = '';
    }

    public function delete(): void
    {
        abort_unless(auth()->user()->can('work.delete'), 403);

        $work = Work::findOrFail($this->confirmingDeleteId);

        if ($work->documents()->exists()) {
            $this->deleteError = 'Tidak bisa menghapus pekerjaan yang masih memiliki dokumen.';

            return;
        }

        AuditLog::record('work.deleted', $work, 'Hapus pekerjaan: ' . $work->code . ' - ' . $work->name);

        $work->delete();
        $this->confirmingDeleteId = null;
    }
}; ?>

<x-slot name="header">
    <div class="flex items-center justify-between">
        <h2 class="font-semibold text-xl text-gray-800 leading-tight">Pekerjaan</h2>
        @can('work.create')
            <div class="flex items-center gap-2">
                <a href="{{ route('admin.works.import') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Impor Excel
                </a>
                <a href="{{ route('admin.works.create') }}" wire:navigate class="inline-flex items-center px-4 py-2 bg-pu-navy border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-pu-navy-700">
                    + Tambah Pekerjaan
                </a>
            </div>
        @endcan
    </div>
</x-slot>

<div>
<div class="py-12">
    <div class="max-w-7xl mx-auto sm:px-6 lg:px-8 space-y-4">

        @if (session('status'))
            <div class="bg-emerald-50 border border-emerald-200 text-emerald-700 text-sm rounded-md px-4 py-3">
                {{ session('status') }}
            </div>
        @endif

        <div class="bg-white shadow-sm sm:rounded-lg p-4 grid grid-cols-1 sm:grid-cols-4 gap-4">
            <div class="sm:col-span-2">
                <x-input-label for="search" value="Cari kode / nama pekerjaan" />
                <x-text-input wire:model.live.debounce.400ms="search" id="search" type="text" class="mt-1 block w-full" placeholder="Ketik untuk mencari..." />
            </div>

            <div>
                <x-input-label for="filterSatkerId" value="Satker" />
                <x-select-input wire:model.live="filterSatkerId" id="filterSatkerId" class="mt-1 block w-full">
                    <option value="">Semua Satker</option>
                    @foreach ($satkerOptions as $opt)
                        <option value="{{ $opt['id'] }}">{{ $opt['name'] }}</option>
                    @endforeach
                </x-select-input>
            </div>

            <div>
                <x-input-label for="filterStatusId" value="Status" />
                <x-select-input wire:model.live="filterStatusId" id="filterStatusId" class="mt-1 block w-full">
                    <option value="">Semua Status</option>
                    @foreach ($statusOptions as $opt)
                        <option value="{{ $opt['id'] }}">{{ $opt['name'] }}</option>
                    @endforeach
                </x-select-input>
            </div>

            <div>
                <x-input-label for="filterFiscalYear" value="Tahun Anggaran" />
                <x-select-input wire:model.live="filterFiscalYear" id="filterFiscalYear" class="mt-1 block w-full">
                    <option value="">Semua Tahun</option>
                    @foreach ($fiscalYearOptions as $year)
                        <option value="{{ $year }}">{{ $year }}</option>
                    @endforeach
                </x-select-input>
            </div>

            <div>
                <x-input-label for="filterCompleteness" value="Kelengkapan Arsip" />
                <x-select-input wire:model.live="filterCompleteness" id="filterCompleteness" class="mt-1 block w-full">
                    <option value="">Semua</option>
                    <option value="softfile">Ada dokumen tanpa softfile</option>
                    <option value="hardcopy">Ada dokumen tanpa hardcopy</option>
                    <option value="kosong">Belum ada dokumen</option>
                </x-select-input>
            </div>
        </div>

        {{--
            Tabel dibuat ringkas: kode, jenis & tahun digabung di kolom
            Pekerjaan; Satker & PPK digabung jadi satu kolom; aksi berupa
            ikon dengan tooltip. Kolom Aksi menempel di kanan (sticky), jadi
            tetap terlihat walaupun tabel harus digulir ke samping.
        --}}
        <div class="bg-white shadow-sm sm:rounded-lg overflow-x-auto">
            <table class="min-w-full text-sm">
                <thead class="bg-gray-50 border-b border-gray-200">
                    <tr class="text-left text-[11px] font-semibold uppercase tracking-wider text-gray-500">
                        <th class="px-4 py-3">Pekerjaan</th>
                        <th class="px-4 py-3 hidden md:table-cell">Satker / PPK</th>
                        <th class="px-4 py-3">Kelengkapan</th>
                        <th class="px-4 py-3 hidden lg:table-cell">Status</th>
                        <th class="px-4 py-3 text-right sticky right-0 bg-gray-50 shadow-[-8px_0_8px_-8px_rgba(0,0,0,0.12)]">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100">
                    @forelse ($works as $work)
                        <tr wire:key="work-row-{{ $work->id }}" class="group hover:bg-pu-navy-50/40">
                            <td class="px-4 py-3 min-w-[18rem]">
                                <div class="flex items-start gap-3">
                                    @if ($work->coverUrl())
                                        <img src="{{ $work->coverUrl() }}" alt="" loading="lazy" class="h-14 w-11 shrink-0 rounded-md object-cover ring-1 ring-gray-200">
                                    @else
                                        <div class="h-14 w-11 shrink-0 rounded-md bg-gray-100 ring-1 ring-gray-200 flex items-center justify-center" title="Belum ada cover">
                                            <img src="{{ asset('images/logo-pu-mark-192.png') }}" alt="" class="h-5 w-5 opacity-30">
                                        </div>
                                    @endif
                                    <div class="min-w-0">
                                        <p class="text-[11px] text-gray-400 whitespace-nowrap">
                                            {{ $work->code }}
                                            @if ($work->isPublic())
                                                <span class="ml-1 align-middle text-[10px] font-semibold uppercase tracking-wide rounded px-1.5 py-0.5 bg-emerald-100 text-emerald-700" title="Tampil di Perpustakaan Publik">Publik</span>
                                            @endif
                                        </p>
                                        <a href="{{ route('admin.works.edit', $work) }}" wire:navigate class="block font-semibold text-gray-900 leading-snug hover:text-pu-navy-600 line-clamp-2" title="{{ $work->name }}">{{ $work->name }}</a>
                                        <p class="mt-0.5 text-xs text-gray-500">
                                            {{ collect([$work->workType?->name, $work->fiscal_year ? 'TA ' . $work->fiscal_year : null])->filter()->implode(' · ') ?: '-' }}
                                        </p>
                                        {{-- Di layar kecil Satker/PPK & Status ikut di sini karena kolomnya disembunyikan --}}
                                        <p class="mt-0.5 text-xs text-gray-400 md:hidden">{{ $work->satkerUnit?->name ?? '-' }}</p>
                                        @if ($work->workStatus)
                                            <span class="lg:hidden mt-1 inline-block text-[10px] font-semibold uppercase tracking-wide rounded px-1.5 py-0.5 bg-pu-navy-100 text-pu-navy-700">{{ $work->workStatus->name }}</span>
                                        @endif
                                    </div>
                                </div>
                            </td>
                            <td class="px-4 py-3 hidden md:table-cell min-w-[11rem] max-w-[15rem]">
                                <p class="text-gray-700 leading-snug line-clamp-2" title="{{ $work->satkerUnit?->name }}">{{ $work->satkerUnit?->name ?? '-' }}</p>
                                <p class="text-xs text-gray-400 truncate" title="{{ $work->ppkUnit?->name }}">{{ $work->ppkUnit?->name ?? '-' }}</p>
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap">
                                @if ($work->documents_count === 0)
                                    <span class="text-xs text-gray-400 italic">Belum ada dokumen</span>
                                @else
                                    <div class="flex flex-col gap-1">
                                        @foreach (['Softfile' => $work->softfile_count, 'Hardcopy' => $work->hardcopy_count] as $label => $have)
                                            <span
                                                @class([
                                                    'inline-flex w-fit items-center gap-1 text-[11px] font-medium rounded px-1.5 py-0.5',
                                                    'bg-emerald-100 text-emerald-700' => $have === $work->documents_count,
                                                    'bg-amber-100 text-amber-700' => $have > 0 && $have < $work->documents_count,
                                                    'bg-red-100 text-red-700' => $have === 0,
                                                ])
                                                title="{{ $have }} dari {{ $work->documents_count }} dokumen punya {{ strtolower($label) }}"
                                            >
                                                {{ $label }} {{ $have }}/{{ $work->documents_count }}
                                            </span>
                                        @endforeach
                                    </div>
                                @endif
                            </td>
                            <td class="px-4 py-3 whitespace-nowrap hidden lg:table-cell">
                                @if ($work->workStatus)
                                    <span class="text-[10px] font-semibold uppercase tracking-wide rounded px-1.5 py-0.5 bg-pu-navy-100 text-pu-navy-700">
                                        {{ $work->workStatus->name }}
                                    </span>
                                @else
                                    <span class="text-gray-400">-</span>
                                @endif
                            </td>
                            <td class="px-3 py-3 sticky right-0 bg-white group-hover:bg-[#f7f8fc] shadow-[-8px_0_8px_-8px_rgba(0,0,0,0.12)]">
                                <div class="flex items-center justify-end gap-1">
                                    @can('document.view')
                                        <a href="{{ route('admin.works.documents', $work) }}" wire:navigate title="Dokumen" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-pu-navy-600 hover:bg-pu-navy-100">
                                            <span class="sr-only">Dokumen</span>
                                            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M6 3h8l5 5v13H6zM14 3v5h5M9 13h7M9 17h5"/></svg>
                                        </a>
                                    @endcan
                                    <a href="{{ route('admin.works.locations', $work) }}" wire:navigate title="Lokasi / peta" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-pu-navy-600 hover:bg-pu-navy-100">
                                        <span class="sr-only">Lokasi</span>
                                        <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M12 21s-7-6.2-7-11.5A7 7 0 0 1 19 9.5C19 14.8 12 21 12 21z"/><circle cx="12" cy="9.5" r="2.5"/></svg>
                                    </a>
                                    @can('work.update')
                                        <a href="{{ route('admin.works.edit', $work) }}" wire:navigate title="Ubah" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-pu-navy-600 hover:bg-pu-navy-100">
                                            <span class="sr-only">Ubah</span>
                                            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 20h4L19 9l-4-4L4 16zM13.5 6.5l4 4"/></svg>
                                        </a>
                                    @endcan
                                    @can('work.delete')
                                        <button type="button" wire:click="confirmDelete('{{ $work->id }}')" title="Hapus" class="inline-flex h-8 w-8 items-center justify-center rounded-lg text-red-600 hover:bg-red-50">
                                            <span class="sr-only">Hapus</span>
                                            <svg class="h-[18px] w-[18px]" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round" viewBox="0 0 24 24"><path d="M4 7h16M9 7V4h6v3M6 7l1 13h10l1-13M10 11v6M14 11v6"/></svg>
                                        </button>
                                    @endcan
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-4 py-6 text-center text-gray-400 italic">Belum ada data pekerjaan.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div>
            {{ $works->links() }}
        </div>
    </div>
</div>

@if ($confirmingDeleteId)
    <div class="fixed inset-0 z-50 overflow-y-auto px-4 py-6 sm:px-0">
        <div class="fixed inset-0 bg-gray-500/75" wire:click="cancelDelete"></div>

        <div class="relative mb-6 bg-white rounded-lg overflow-hidden shadow-xl sm:max-w-md sm:mx-auto p-6">
            <h3 class="text-lg font-medium text-gray-900">Hapus pekerjaan ini?</h3>
            <p class="mt-2 text-sm text-gray-500">Tindakan ini tidak bisa dibatalkan.</p>

            @if ($deleteError)
                <p class="mt-3 text-sm text-red-600">{{ $deleteError }}</p>
            @endif

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" wire:click="cancelDelete" class="inline-flex items-center px-4 py-2 bg-white border border-gray-300 rounded-md font-semibold text-xs text-gray-700 uppercase tracking-widest shadow-sm hover:bg-gray-50">
                    Batal
                </button>
                <button type="button" wire:click="delete" class="inline-flex items-center px-4 py-2 bg-red-600 border border-transparent rounded-md font-semibold text-xs text-white uppercase tracking-widest hover:bg-red-500">
                    Hapus
                </button>
            </div>
        </div>
    </div>
@endif
</div>

