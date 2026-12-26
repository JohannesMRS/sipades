@extends('layouts.page')
@section('title', 'APBDes')
@section('content')
@php
  // Ringkasan tahun awal dirender di server, jadi angka tetap terbaca tanpa JavaScript; skrip memperbaruinya saat tahun diganti
  $initialYear = array_key_exists((string) request('tahun'), $budget['years']) ? request('tahun') : array_key_first($budget['years']);
  $yearData = $budget['years'][$initialYear] ?? [];
  $sumOf = fn ($rows, $index) => collect($rows)->sum(fn ($row) => $row[$index]);
  $incomeBudget = $sumOf($yearData['income'] ?? [], 2);
  $expenseBudget = $sumOf($yearData['activities'] ?? [], 2);
  $financing = collect($yearData['financing'] ?? []);
  $financingIn = $sumOf($financing->where(0, 'Penerimaan'), 2);
  $financingOut = $sumOf($financing->where(0, 'Pengeluaran'), 2);
  $rupiah = fn ($amount) => "Rp\u{00A0}".number_format($amount, 0, ',', '.');
  $compact = fn ($amount) => abs($amount) >= 1_000_000_000
      ? rtrim(rtrim(number_format($amount / 1_000_000_000, 2, ',', '.'), '0'), ',').' miliar'
      : number_format($amount / 1_000_000, 0, ',', '.').' juta';
  $initial = [
      'inc' => $rupiah($incomeBudget),
      'exp' => $rupiah($expenseBudget),
      'n-inc' => "Realisasi Rp\u{00A0}".$compact($sumOf($yearData['income'] ?? [], 3)),
      'n-exp' => "Realisasi Rp\u{00A0}".$compact($sumOf($yearData['activities'] ?? [], 3)),
  ];
@endphp
<x-page-hero title="APBDes" text="Anggaran Pendapatan dan Belanja Desa: dari mana dana desa berasal dan untuk apa dana tersebut digunakan." />

<section class="section bg-[var(--bg)]">
  <div class="container-x grid gap-6">
    <div class="flex justify-end">
      <label class="flex items-center gap-2 text-muted">Tahun anggaran
        <select id="year" class="field !w-auto">@foreach(array_keys($budget['years']) as $y)<option value="{{ $y }}" @selected((string) $y === (string) $initialYear)>{{ $y }}</option>@endforeach</select>
      </label>
    </div>

    {{-- Ringkasan: pendapatan dan belanja berdampingan sebagai angka utama, pembiayaan sebagai penjelas selisih --}}
    <section class="panel p-5 sm:p-8 grid lg:grid-cols-[8fr_4fr] gap-6 lg:gap-10 lg:items-end" aria-label="Ringkasan APBDes">
      <div>
        <dl class="grid sm:grid-cols-2 gap-x-10 gap-y-5 tabular-nums">
          @foreach([['Pendapatan', 'inc'], ['Belanja', 'exp']] as [$label, $id])
            <div>
              <dt class="text-muted">{{ $label }}</dt>
              <dd id="s-{{ $id }}" class="font-display font-extrabold text-primary-deep leading-tight text-[clamp(1.6rem,3vw,2.4rem)] whitespace-nowrap">{{ $initial[$id] }}</dd>
              <dd id="n-{{ $id }}" class="text-sm text-muted">{{ $initial['n-'.$id] }}</dd>
            </div>
          @endforeach
        </dl>
        <p id="n-gap" class="mt-4 text-muted">@if($expenseBudget > $incomeBudget)Belanja lebih besar Rp&nbsp;{{ $compact($expenseBudget - $incomeBudget) }}; selisihnya ditutup dari pembiayaan.@endif</p>
        <p id="n-updated" class="mt-1 text-sm text-muted">@if($yearData['updated'] ?? null)Data diperbarui {{ $yearData['updated'] }} oleh Pemerintah Desa.@endif</p>
      </div>
      <dl class="border-t lg:border-t-0 lg:border-l border-[var(--line)] pt-5 lg:pt-0 lg:pl-8 tabular-nums">
        <dt class="text-muted">Pembiayaan (Netto)</dt>
        <dd id="s-fin" class="font-display font-bold text-xl text-primary-deep whitespace-nowrap">Rp&nbsp;{{ $compact($financingIn - $financingOut) }}</dd>
        <dd id="n-fin" class="text-sm text-muted">Penerimaan {{ $compact($financingIn) }} − pengeluaran {{ $compact($financingOut) }}</dd>
      </dl>
    </section>

    {{-- Arti istilah anggaran dalam bahasa warga, pola yang sama dengan halaman Realisasi --}}
    <dl class="panel p-5 sm:p-6 grid sm:grid-cols-2 lg:grid-cols-3 gap-x-8 gap-y-3 text-sm text-muted">
      @foreach([
        ['Pendapatan', 'uang yang diterima desa dalam satu tahun.'],
        ['Belanja', 'uang yang dipakai desa untuk kegiatan dan pembangunan.'],
        ['Pembiayaan (Netto)', 'dana di luar pendapatan dan belanja, misalnya sisa dana tahun lalu atau penyertaan modal ke BUMDes; netto berarti penerimaan dikurangi pengeluarannya.'],
        ['Pendapatan Transfer', 'dana dari pemerintah, seperti Dana Desa dan Alokasi Dana Desa.'],
        ['PADes', 'pendapatan dari desa sendiri, misalnya hasil usaha dan sewa aset desa.'],
      ] as [$term, $meaning])
        <div><dt class="font-semibold text-[var(--ink)] inline">{{ $term }}:</dt> <dd class="inline">{{ $meaning }}</dd></div>
      @endforeach
    </dl>

    <div class="grid lg:grid-cols-[5fr_7fr] gap-6">
      <section class="panel p-5 sm:p-8">
        <h2 class="font-bold text-lg text-primary-deep">Sumber Pendapatan</h2>
        <p class="text-sm text-muted">Dari mana dana desa <span data-year-label></span> berasal</p>
        <div class="mt-5 grid sm:grid-cols-[11rem_1fr] gap-5 items-center">
          <div class="relative aspect-square max-w-52 mx-auto w-full">
            <canvas id="c-income" data-chart role="img" aria-label="Diagram donat sumber pendapatan desa"></canvas>
            <div class="pointer-events-none absolute inset-0 grid place-content-center text-center">
              <b id="income-total" class="font-display text-lg text-primary-deep tabular-nums"></b>
              <span class="text-sm text-muted">pendapatan</span>
            </div>
          </div>
          <ul id="income-key" class="grid gap-2 text-sm"></ul>
        </div>
      </section>

      <section class="panel p-5 sm:p-8">
        <h2 class="font-bold text-lg text-primary-deep">Perbandingan Anggaran dan Realisasi</h2>
        <div class="mt-2 flex flex-wrap gap-5 text-sm">
          <span class="flex items-center gap-2"><i class="size-3 rounded-sm bg-[var(--chart-budget)]"></i>Anggaran</span>
          <span class="flex items-center gap-2"><i class="size-3 rounded-sm bg-[var(--chart-realized)]"></i>Realisasi</span>
        </div>
        <div class="relative h-72 mt-4"><canvas id="c-compare" data-chart role="img" aria-label="Grafik batang anggaran dan realisasi untuk pendapatan, belanja, dan pembiayaan"></canvas></div>
        <details class="mt-4">
          <summary class="cursor-pointer font-semibold text-primary min-h-11 flex items-center">Lihat sebagai tabel</summary>
          <table class="rt"><thead><tr><th>Uraian</th><th class="!text-right">Anggaran</th><th class="!text-right">Realisasi</th></tr></thead><tbody id="compare-table"></tbody></table>
        </details>
      </section>
    </div>

    <section class="panel p-5 sm:p-8">
      <h2 class="font-bold text-lg text-primary-deep">Rincian Pendapatan Desa</h2>
      <table class="rt mt-4">
        <thead><tr><th>Uraian</th><th class="!text-right">Anggaran</th><th class="!text-right">Realisasi</th><th class="!text-right">%</th></tr></thead>
        <tbody id="income"></tbody>
      </table>
    </section>

    <section class="panel p-5 sm:p-8">
      <h2 class="font-bold text-lg text-primary-deep">Rincian Belanja Desa</h2>
      <table class="rt mt-4">
        <thead><tr><th>Bidang</th><th class="!text-right">Anggaran</th><th class="!text-right">Realisasi</th><th class="!text-right">%</th></tr></thead>
        <tbody id="expense"></tbody>
      </table>
    </section>

    <x-budget-contact />
  </div>
</section>
@endsection

@push('scripts')
<script>
const D = @json($budget['years']), BID = @json($budget['bidang']);
const set = (id, v) => q('#' + id).textContent = v;
const pctText = pcText;
// Income rows grouped by source (PADes, transfer, other), largest first inside each group
const GROUP_ORDER = ['Pendapatan Asli Desa (PADes)', 'Pendapatan Transfer', 'Pendapatan Lain-lain'];
const groupRank = g => { const i = GROUP_ORDER.indexOf(g); return i === -1 ? GROUP_ORDER.length : i; };
const row = (name, sub, b, r, strong = false) => `<tr class="${strong ? 'font-bold' : ''}">
  <td data-label="Uraian" class="rt-title">${esc(name)}${sub ? `<br><span class="text-muted text-sm font-normal">${esc(sub)}</span>` : ''}</td>
  <td data-label="Anggaran" class="md:text-right tabular-nums">${rp(b)}</td>
  <td data-label="Realisasi" class="md:text-right tabular-nums">${rp(r)}</td>
  <td data-label="%" class="md:text-right tabular-nums">${pctText(r, b)}</td></tr>`;

/** Income sources for the doughnut: the five largest items, the rest folded into "Lainnya". */
function incomeShares(income) {
  const items = income.map(x => [x[1], x[2]]).sort((a, b) => b[1] - a[1]);
  if (items.length <= 6) return items;
  return [...items.slice(0, 5), ['Lainnya', sum(items.slice(5), x => x[1])]];
}

function draw(y) {
  const d = D[y], I = d.income, F = d.financing, A = d.activities;
  const ib = sum(I, x => x[2]), ir = sum(I, x => x[3]);
  const eb = sum(A, x => x[2]), er = sum(A, x => x[3]);
  const fs = t => [sum(F.filter(x => x[0] === t), x => x[2]), sum(F.filter(x => x[0] === t), x => x[3])];
  const [pb, pr] = fs('Penerimaan'), [kb, kr] = fs('Pengeluaran');
  const fb = pb - kb, fr = pr - kr;

  set('n-updated', d.updated ? `Data diperbarui ${d.updated} oleh Pemerintah Desa.` : '');
  set('s-inc', rp(ib)); set('n-inc', `Realisasi Rp\u00A0${cm(ir)}`);
  set('s-exp', rp(eb)); set('n-exp', `Realisasi Rp\u00A0${cm(er)}`);
  set('n-gap', eb > ib ? `Belanja lebih besar Rp\u00A0${cm(eb - ib)}; selisihnya ditutup dari pembiayaan.` : '');
  set('s-fin', 'Rp\u00A0' + cm(fb)); set('n-fin', `Penerimaan ${cm(pb)} − pengeluaran ${cm(kb)}`);
  qa('[data-year-label]').forEach(el => el.textContent = y);

  const compare = [['Pendapatan', ib, ir], ['Belanja', eb, er], ['Pembiayaan (netto)', fb, fr]];
  q('#compare-table').innerHTML = compare.map(c => `<tr><td data-label="Uraian" class="rt-title">${c[0]}</td><td data-label="Anggaran" class="md:text-right tabular-nums">${rp(c[1])}</td><td data-label="Realisasi" class="md:text-right tabular-nums">${rp(c[2])}</td></tr>`).join('');

  const shares = incomeShares(I);
  set('income-total', 'Rp\u00A0' + cm(ib));
  whenCharts(charts => {
    charts.shareDoughnutChart(q('#c-income'), { labels: shares.map(s => s[0]), values: shares.map(s => s[1]) });
    charts.budgetBarChart(q('#c-compare'), { labels: compare.map(c => c[0]), budget: compare.map(c => c[1]), realized: compare.map(c => c[2]) });
    q('#income-key').innerHTML = shares.map((s, i) => `<li class="grid grid-cols-[.75rem_1fr_auto] gap-2.5 items-center"><i class="size-3 rounded-sm" style="background:${charts.seriesColor(i)}"></i><span>${esc(s[0])}</span><span class="text-muted tabular-nums">${ib ? Math.round(s[1] / ib * 100) : 0}%</span></li>`).join('');
  });

  q('#income').innerHTML = [...I].sort((a, b) => groupRank(a[0]) - groupRank(b[0]) || b[2] - a[2]).map(x => row(x[1], x[0], x[2], x[3])).join('') + row('Jumlah', '', ib, ir, true);
  q('#expense').innerHTML = Object.entries(BID).map(([k, n]) => {
    const rows = A.filter(x => x[1] == k);
    return row(n, '', sum(rows, x => x[2]), sum(rows, x => x[3]));
  }).join('') + row('Jumlah Belanja', '', eb, er, true);
}
// The chosen year stays in the URL (?tahun=2026) so the view can be shared
q('#year').addEventListener('change', e => { draw(e.target.value); history.replaceState(null, '', `?tahun=${encodeURIComponent(e.target.value)}`); });
draw(q('#year').value);
</script>
@endpush
