@props(['budget' => null, 'links' => []])
<section id="layanan" class="lp lp-trans">
  <div class="lp-x">
    <div>
      <h2 class="lp-m">Layanan &amp; Transparansi Publik</h2>
      @if($budget)
        @php $percent = str_replace('.', ',', (string) $budget['percent']); @endphp
        <p class="lp-trans-pengantar lp-m">Ringkasan anggaran desa tahun berjalan, langsung dari data APBDes.</p>
        <p class="lp-persen lp-m">{{ $percent }}%</p>
        <div class="lp-meter" role="img" aria-label="{{ $percent }} persen belanja terealisasi"><span style="--isi: {{ min($budget['percent'], 100) / 100 }}"></span></div>
        <p class="lp-trans-ket">Belanja desa yang sudah terealisasi, tahun anggaran {{ $budget['year'] }}</p>
        <dl>
          @foreach(['Pendapatan' => 'income', 'Belanja' => 'expense', 'Terealisasi' => 'realized'] as $label => $key)
            <div><dt>{{ $label }}</dt><dd>{{ $budget[$key] }}</dd></div>
          @endforeach
        </dl>
        <div class="lp-trans-catatan">
          <p><strong>Realisasi:</strong> dana yang sudah dibayarkan.</p>
          @if($budget['has_gap'])<p>Selisih belanja ditutup dari pembiayaan desa.</p>@endif
          @if($budget['updated'])<p>Data diperbarui {{ $budget['updated'] }} oleh Pemerintah Desa.</p>@endif
        </div>
      @endif
    </div>
    <ul class="lp-tautan">
      @foreach($links as $link)
        <li class="lp-m" style="--i: {{ $loop->index }}">
          <a href="{{ url($link['url']) }}">
            <span><span class="lp-tautan-judul">{{ $link['title'] }}</span><span>{{ $link['text'] }}</span></span>
            <svg width="32" height="32" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" aria-hidden="true"><path d="M4 12h16M14 6l6 6-6 6"/></svg>
          </a>
        </li>
      @endforeach
    </ul>
  </div>
</section>
