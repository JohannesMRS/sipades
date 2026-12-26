@extends('layouts.page')
@section('title', 'Realisasi Anggaran')
@section('content')
@php
  // Ringkasan tahun awal dirender di server, jadi angka tetap terbaca tanpa JavaScript; skrip memperbaruinya saat filter berubah
  $initialYear = array_key_exists((string) request('tahun'), $budget['years']) ? request('tahun') : array_key_first($budget['years']);
  $activities = collect($budget['years'][$initialYear]['activities'] ?? []);
  $totalBudget = $activities->sum(fn ($a) => $a[2]);
  $totalRealized = $activities->sum(fn ($a) => $a[3]);
  $percent = $totalBudget ? round($totalRealized / $totalBudget * 1000) / 10 : 0;
  $rupiah = fn ($amount) => "Rp\u{00A0}".number_format($amount, 0, ',', '.');
@endphp
<x-page-hero title="Realisasi Anggaran" text="Pantau penggunaan anggaran desa: berapa yang direncanakan, berapa yang sudah terpakai, dan berapa yang tersisa." />

<section class="section bg-[var(--bg)]">
  <div class="container-x">
    <div class="flex justify-end">
      <label class="flex items-center gap-2 text-muted">Tahun anggaran
        <select id="f-y" class="field !w-auto">@foreach(array_keys($budget['years']) as $y)<option value="{{ $y }}" @selected((string) $y === (string) $initialYear)>{{ $y }}</option>@endforeach</select>
      </label>
    </div>

    <section class="panel p-5 sm:p-8 mt-4 grid lg:grid-cols-[5fr_7fr] gap-6 lg:gap-10 lg:items-end" aria-label="Ringkasan realisasi anggaran">
      <div>
        <p class="text-muted">Persentase Realisasi <span id="s-year">{{ $initialYear }}</span></p>
        <p id="s-p" class="font-display font-extrabold text-primary-deep leading-tight text-[clamp(2.25rem,5vw,3.5rem)] tabular-nums">{{ str_replace('.', ',', (string) $percent) }}%</p>
        <div class="mt-4 h-3 rounded-full bg-tint overflow-hidden"><div id="s-meter" class="h-full rounded-full bg-primary" style="width:{{ min($percent, 100) }}%"></div></div>
        <p id="n-updated" class="mt-3 text-sm text-muted">@if($budget['years'][$initialYear]['updated'] ?? null)Data diperbarui {{ $budget['years'][$initialYear]['updated'] }} oleh Pemerintah Desa.@endif</p>
      </div>
      <dl class="grid sm:grid-cols-3 gap-4 sm:gap-0 border-t lg:border-t-0 lg:border-l border-[var(--line)] pt-5 lg:pt-0 tabular-nums">
        @foreach([['Total Anggaran', 'a', 'text-primary-deep', $totalBudget], ['Total Realisasi', 'r', 'text-primary-deep', $totalRealized], ['Sisa Anggaran', 's', 'text-[var(--warn-text)]', $totalBudget - $totalRealized]] as [$label, $id, $tone, $amount])
          <div class="sm:px-5 sm:first:pl-0 lg:first:pl-5">
            <dt class="text-muted">{{ $label }}</dt>
            <dd id="s-{{ $id }}" class="font-display font-bold text-lg xl:text-xl whitespace-nowrap {{ $tone }}">{{ $rupiah($amount) }}</dd>
          </div>
        @endforeach
      </dl>
    </section>

    <div class="panel p-5 sm:p-6 mt-6">
      <h2 class="font-bold text-lg text-primary-deep">Anggaran dan Realisasi per Bidang</h2>
      <dl class="mt-3 mb-5 grid sm:grid-cols-3 gap-2 text-sm text-muted">
        <div><dt class="font-semibold text-[var(--ink)] inline">Anggaran:</dt> target atau batas dana yang direncanakan.</div>
        <div><dt class="font-semibold text-[var(--ink)] inline">Realisasi:</dt> dana yang sudah dibayarkan.</div>
        <div><dt class="font-semibold text-[var(--ink)] inline">Sisa:</dt> anggaran dikurangi realisasi.</div>
      </dl>
      <div class="mb-4 flex flex-wrap gap-4 text-sm">
        <span class="flex items-center gap-2"><i class="size-3 rounded-sm bg-[var(--chart-budget)]"></i>Anggaran</span>
        <span class="flex items-center gap-2"><i class="size-3 rounded-sm bg-[var(--chart-realized)]"></i>Realisasi</span>
      </div>
      <div class="relative h-[30rem] sm:h-96"><canvas id="c-field" data-chart role="img" aria-label="Grafik batang horizontal anggaran dan realisasi per bidang"></canvas></div>
      <details class="mt-4">
        <summary class="cursor-pointer font-semibold text-primary min-h-11 flex items-center">Lihat sebagai tabel</summary>
        <table class="rt"><thead><tr><th>Bidang</th><th class="!text-right">Anggaran</th><th class="!text-right">Realisasi</th><th class="!text-right">%</th></tr></thead><tbody id="field-table"></tbody></table>
      </details>
    </div>

    <div class="panel p-4 sm:p-6 mt-6">
      <div class="flex flex-wrap items-center justify-between gap-3">
        <h2 class="font-bold text-lg text-primary-deep">Rincian Realisasi per Kegiatan</h2>
        <div class="flex flex-wrap gap-2">
          <button id="dl-xls" class="btn btn-ghost">Unduh Excel</button>
          <button id="dl-pdf" class="btn btn-primary">Cetak / Simpan PDF</button>
          @if(count($reportPdfs) > 0)
          <a id="dl-official-pdf" href="" target="_blank" rel="noopener" class="btn btn-primary hidden">Unduh Laporan Resmi (PDF)</a>
          @endif
        </div>
      </div>
      <div class="mt-4 grid sm:grid-cols-2 lg:grid-cols-[1fr_1fr_1fr_auto] gap-3">
        <input id="f-q" type="search" class="field" placeholder="Cari nama kegiatan" aria-label="Cari nama kegiatan">
        <select id="f-b" class="field" aria-label="Filter bidang"><option value="">Semua bidang</option>@foreach($budget['bidang'] as $k => $n)<option value="{{ $k }}">{{ $n }}</option>@endforeach</select>
        <select id="f-s" class="field" aria-label="Filter status"><option value="">Semua status</option><option>Belum Dimulai</option><option>Sedang Berjalan</option><option>Selesai</option></select>
        <button id="f-reset" type="button" class="btn btn-ghost hidden">Hapus filter</button>
      </div>
      <div class="mt-5">
        <table class="rt">
          <thead><tr><th>No.</th><th>Nama Kegiatan</th><th>Bidang</th><th class="!text-right">Anggaran</th><th class="!text-right">Realisasi</th><th class="!text-right">Sisa</th><th>%</th><th>Status</th></tr></thead>
          <tbody id="rows"></tbody>
        </table>
        <p id="empty" class="hidden text-center text-muted py-8">Tidak ada kegiatan yang cocok dengan filter.</p>
      </div>
      <div id="pager" class="mt-4 flex flex-wrap items-center justify-between gap-3 text-sm"></div>
    </div>

    <x-budget-contact class="mt-8" />
  </div>
</section>
<div id="print" class="hidden print:block p-6 text-sm"></div>
@endsection

@push('scripts')
<script>
const D = @json($budget['years']), BID = @json($budget['bidang']);
const REPORT_PDFS = @json($reportPdfs);
const PER = 10, st = { p: 1 };
// Filter state lives in the URL (?tahun=&q=&bidang=&status=&halaman=), so a filtered view can be shared or bookmarked
const params = new URLSearchParams(location.search);
if (D[params.get('tahun')]) q('#f-y').value = params.get('tahun');
q('#f-q').value = params.get('q') || '';
if (BID[params.get('bidang')]) q('#f-b').value = params.get('bidang');
if (['Belum Dimulai', 'Sedang Berjalan', 'Selesai'].includes(params.get('status'))) q('#f-s').value = params.get('status');
st.p = Math.max(1, parseInt(params.get('halaman'), 10) || 1);
function saveState() {
  const next = new URLSearchParams();
  [['tahun', q('#f-y').selectedIndex > 0 ? q('#f-y').value : ''],['q', q('#f-q').value.trim()], ['bidang', q('#f-b').value], ['status', q('#f-s').value], ['halaman', st.p > 1 ? st.p : '']]
    .forEach(([k, v]) => { if (v) next.set(k, v); });
  history.replaceState(null, '', next.toString() ? `?${next}` : location.pathname);
  q('#f-reset').classList.toggle('hidden', !(q('#f-q').value.trim() || q('#f-b').value || q('#f-s').value));
}
const set = (id, v) => q('#' + id).textContent = v;
const yr = () => q('#f-y').value;
const acts = () => D[yr()].activities;
function updateOfficialPdf() {
  const link = q('#dl-official-pdf');
  if (!link) return;

  const path = REPORT_PDFS[yr()];
  link.classList.toggle('hidden', !path);

  if (path) link.href = path;
}
const filtered = () => acts().filter(x =>
  x[0].toLowerCase().includes(q('#f-q').value.trim().toLowerCase()) &&
  (!q('#f-b').value || x[1] == q('#f-b').value) && (!q('#f-s').value || x[4] === q('#f-s').value));

function summary() {
  const A = acts(), b = sum(A, x => x[2]), r = sum(A, x => x[3]);
  set('s-a', rp(b)); set('s-r', rp(r)); set('s-s', rp(b - r)); set('s-p', pcText(r, b));
  set('s-year', yr());
  const updated = D[yr()].updated; set('n-updated', updated ? `Data diperbarui ${updated} oleh Pemerintah Desa.` : '');
  q('#s-meter').style.width = Math.min(pc(r, b), 100) + '%';
  const fields = Object.entries(BID).map(([k, n]) => { const rows = A.filter(x => x[1] == k); return [n, sum(rows, x => x[2]), sum(rows, x => x[3])]; });
  q('#field-table').innerHTML = fields.map(f => `<tr><td data-label="Bidang" class="rt-title">${esc(f[0])}</td><td data-label="Anggaran" class="md:text-right tabular-nums">${rp(f[1])}</td><td data-label="Realisasi" class="md:text-right tabular-nums">${rp(f[2])}</td><td data-label="%" class="md:text-right tabular-nums">${pcText(f[2], f[1])}</td></tr>`).join('');
  whenCharts(charts => charts.budgetBarChart(q('#c-field'), { labels: fields.map(f => f[0]), budget: fields.map(f => f[1]), realized: fields.map(f => f[2]), horizontal: true }));
}
function table() {
  const F = filtered(), pages = Math.max(1, Math.ceil(F.length / PER));
  st.p = Math.min(st.p, pages);
  const start = (st.p - 1) * PER;
  q('#rows').innerHTML = F.slice(start, start + PER).map((x, i) => `<tr>
    <td data-label="No." class="max-md:hidden">${start + i + 1}</td><td data-label="Kegiatan" class="rt-title font-medium">${esc(x[0])}<span class="md:hidden block text-muted text-sm font-normal">${esc(BID[x[1]])}</span></td><td data-label="Bidang" class="max-md:hidden">${esc(BID[x[1]])}</td>
    <td data-label="Anggaran" class="md:text-right tabular-nums">${rp(x[2])}</td><td data-label="Realisasi" class="md:text-right tabular-nums">${rp(x[3])}</td><td data-label="Sisa" class="md:text-right tabular-nums">${rp(x[2] - x[3])}</td>
    <td data-label="%">${progressCell(pc(x[3], x[2]))}</td><td data-label="Status">${statusLabel(x[4])}</td></tr>`).join('');
  saveState();
  q('#empty').classList.toggle('hidden', F.length > 0);
  q('#pager').innerHTML = pagerHtml({ page: st.p, pages, start, shown: Math.min(PER, F.length - start), total: F.length, noun: 'kegiatan' });
}
q('#pager').addEventListener('click', e => { const b = e.target.closest('[data-go]'); if (b && !b.disabled) { st.p = +b.dataset.go; table(); q('#rows').scrollIntoView({ block: 'center' }); } });
['f-q', 'f-b', 'f-s'].forEach(id => q('#' + id).addEventListener('input', () => { st.p = 1; table(); }));
q('#f-reset').addEventListener('click', () => { q('#f-q').value = ''; q('#f-b').value = ''; q('#f-s').value = ''; st.p = 1; table(); q('#f-q').focus(); });
q('#f-y').addEventListener('change', () => { st.p = 1; summary(); table(); updateOfficialPdf(); });
updateOfficialPdf();

// Download: Excel (CSV) and PDF (print dialog), using the currently filtered rows
q('#dl-xls').addEventListener('click', () => {
  const head = ['No', 'Nama Kegiatan', 'Bidang', 'Anggaran', 'Realisasi', 'Sisa Anggaran', 'Persentase (%)', 'Status'];
  const lines = filtered().map((x, i) => [i + 1, x[0], BID[x[1]], x[2], x[3], x[2] - x[3], pc(x[3], x[2]), x[4]]);
  const csv = 'sep=;\n' + [head, ...lines].map(r => r.map(c => `"${String(c).replace(/"/g, '""')}"`).join(';')).join('\n');
  const a = document.createElement('a');
  a.href = URL.createObjectURL(new Blob(['\ufeff' + csv], { type: 'text/csv;charset=utf-8' }));
  a.download = `laporan-realisasi-anggaran-${yr()}.csv`; a.click(); URL.revokeObjectURL(a.href);
});
q('#dl-pdf').addEventListener('click', () => {
  const F = filtered();
  q('#print').innerHTML = `<h1 style="font-size:18px;font-weight:700">Laporan Realisasi Anggaran Desa ${yr()}</h1>
  <table style="width:100%;border-collapse:collapse;font-size:11px"><thead><tr>${['No', 'Kegiatan', 'Bidang', 'Anggaran', 'Realisasi', 'Sisa', '%', 'Status'].map(h => `<th style="border:1px solid #999;padding:4px;text-align:left">${h}</th>`).join('')}</tr></thead><tbody>
  ${F.map((x, i) => `<tr>${[i + 1, x[0], BID[x[1]], rp(x[2]), rp(x[3]), rp(x[2] - x[3]), pcText(x[3], x[2]), x[4]].map(c => `<td style="border:1px solid #999;padding:4px">${esc(c)}</td>`).join('')}</tr>`).join('')}
  </tbody></table>`;
  window.print();
});
summary(); table(); updateOfficialPdf();
</script>
@endpush
