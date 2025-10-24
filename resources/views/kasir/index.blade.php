@extends('layouts.main')
@section('title', 'Kasir')

@section('content')

{{-- Flash message --}}
@if(session('success')) <div class="alert alert-success">{{ session('success') }}</div> @endif
@if(session('info'))    <div class="alert alert-info">{{ session('info') }}</div> @endif
@if(session('error'))   <div class="alert alert-danger">{{ session('error') }}</div> @endif

<form action="{{ route('kasir.store') }}" method="POST">
  @csrf

  <div class="grid-kasir">
    {{-- Kolom kiri: Produk --}}
    <div class="card">
      <div class="card-header">
        <div class="card-title">
          <h3>Produk</h3>
          <p>Pilih item untuk ditambahkan ke keranjang</p>
        </div>
      </div>

      <div class="produk-toolbar">
        <input type="text" id="cariProduk" class="form-input" placeholder="Cari produk…">
      </div>

      <div class="produk-grid" id="gridProduk">
        @foreach($products as $p)
          <div class="produk-card"
               data-id="{{ $p->id }}"
               data-name="{{ Str::lower($p->name) }}"
               data-price="{{ $p->price }}">
            <div class="produk-main">
              <div class="produk-avatar">{{ strtoupper(mb_substr($p->name,0,1)) }}</div>
              <div class="produk-info">
                <div class="produk-name">{{ $p->name }}</div>
                <div class="produk-price">Rp {{ number_format($p->price,0,',','.') }}</div>
              </div>
            </div>
            <div class="produk-qty">
              <button type="button" class="btn btn-primary btn-sm btn-tambah" data-id="{{ $p->id }}">Tambah</button>
            </div>
          </div>
        @endforeach
      </div>
    </div>

    {{-- Kolom kanan: Keranjang + Pembayaran --}}
    <div class="card card--sticky">
      <div class="card-header">
        <div class="card-title">
          <h3>Pembayaran</h3>
          <p>Pilih metode pembayaran</p>
        </div>
      </div>

      <div class="card-subtitle" style="font-size:14px; color:#6b7280; margin-bottom:8px;">Keranjang</div>

      <div id="ringkasanKeranjang" class="order-list" style="max-height:320px; overflow:auto; margin-bottom:12px;">
        <p class="text-muted" style="color:#6b7280;">Memuat keranjang…</p>
      </div>

      <div class="order-footer" style="margin-bottom:12px;">
        <span class="order-total">Total: <span id="grandTotal">Rp 0</span></span>
        <button type="button" class="btn btn-sm" id="btnKosongkan">Kosongkan</button>
      </div>

      <div class="kasir-form-inline" style="margin-bottom:12px;">
        <select name="metode" class="form-input">
          <option value="qris">QRIS (disarankan)</option>
          <option value="va_bca">VA BCA</option>
          <option value="va_bri">VA BRI</option>
          <option value="va_bni">VA BNI</option>
        </select>
      </div>

      <button type="submit" class="btn btn-primary btn-block">
  Proses Pembayaran
</button>
      {{-- di card Pembayaran, letakkan di bawah tombol "Proses Pembayaran" --}}
<p id="indikatorTransaksi" class="demo-info" style="margin-top:8px;display:none;"></p>
    </div>
  </div>
</form>

{{-- ===== JS minimal: hanya panggil API & render ===== --}}
<script>
  const CSRF = document.querySelector('meta[name="csrf-token"]').getAttribute('content');

  async function api(url, method='GET', body=null) {
    const opt = { method, headers: { 'X-CSRF-TOKEN': CSRF, 'Accept':'application/json', 'Content-Type':'application/json' } };
    if (body) opt.body = JSON.stringify(body);
    const res = await fetch(url, opt);
    return await res.json();
  }

  function renderKeranjang(data){
    const box = document.getElementById('ringkasanKeranjang');
    const totalEl = document.getElementById('grandTotal');
    box.innerHTML = '';
    if (!data.items || data.items.length === 0) {
      box.innerHTML = '<p class="text-muted" style="color:#6b7280;">Belum ada item dipilih.</p>';
      totalEl.textContent = 'Rp 0';
      return;
    }
    data.items.forEach(i => {
      const row = document.createElement('div');
      row.className = 'order-item';
      row.innerHTML = `
        <div class="order-header">
          <div>
            <div class="order-id">${i.name}</div>
            <div class="order-customer">x${i.qty} • ${i.price_text}</div>
          </div>
          <div>
            <button type="button" class="btn btn-sm aksi" data-act="kurang" data-id="${i.product_id}">−</button>
            <button type="button" class="btn btn-sm aksi" data-act="tambah" data-id="${i.product_id}">+</button>
            <button type="button" class="btn btn-sm aksi" data-act="hapus"  data-id="${i.product_id}">Hapus</button>
          </div>
        </div>
        <div class="order-footer">
          <span class="order-total">${i.line_total_text}</span>
          <span class="order-time"></span>
        </div>
      `;
      box.appendChild(row);
    });
    totalEl.textContent = data.subtotal_text;

    // bind tombol aksi
    box.querySelectorAll('.aksi').forEach(btn => {
      btn.addEventListener('click', async () => {
        const id = parseInt(btn.dataset.id, 10);
        const act = btn.dataset.act;
        if (act === 'tambah')  renderKeranjang(await api(`{{ route('kasir.cart.tambah') }}`, 'POST', {product_id:id}));
        if (act === 'kurang')  renderKeranjang(await api(`{{ route('kasir.cart.kurang') }}`, 'POST', {product_id:id}));
        if (act === 'hapus')   renderKeranjang(await api(`{{ route('kasir.cart.hapus') }}`, 'DELETE', {product_id:id}));
      });
    });
  }

  async function muatKeranjangAwal(){
    renderKeranjang(await api(`{{ route('kasir.cart.data') }}`));
  }

  // tombol tambah di kartu produk
  document.querySelectorAll('.btn-tambah').forEach(btn => {
    btn.addEventListener('click', async (e) => {
      e.stopPropagation();
      const id = parseInt(btn.dataset.id, 10);
      const data = await api(`{{ route('kasir.cart.tambah') }}`, 'POST', {product_id:id});
      renderKeranjang(data);
    });
  });

  // kosongkan
  document.getElementById('btnKosongkan').addEventListener('click', async () => {
    renderKeranjang(await api(`{{ route('kasir.cart.kosongkan') }}`, 'POST', {}));
  });

  // pencarian
  const inputCari = document.getElementById('cariProduk');
  inputCari.addEventListener('input', () => {
    const q = inputCari.value.trim().toLowerCase();
    document.querySelectorAll('.produk-card').forEach(card => {
      const name = card.dataset.name || '';
      card.style.display = name.includes(q) ? '' : 'none';
    });
  });

  // load awal
  muatKeranjangAwal();
</script>

<script>
  @if (session('order_id'))
  (function(){
    const lbl = document.getElementById('indikatorTransaksi');
    lbl.style.display = 'block';
    let done = false;

    async function cek(){
      if (done) return;
      try{
        const res = await fetch("{{ route('kasir.orders.show', ['order' => session('order_id')]) }}", { headers:{'Accept':'application/json'} });
        const d = await res.json();

        if (d.status === 'paid') {
          lbl.textContent = 'Status: Lunas ✅';
          try { await api(`{{ route('kasir.cart.kosongkan') }}`, 'POST', {}); } catch (e) {}
          // refresh keranjang di UI
          renderKeranjang(await api(`{{ route('kasir.cart.data') }}`));
          done = true;
          return;
        }
        if (d.status === 'expired')   { lbl.textContent = 'Status: Kedaluwarsa ❌'; done = true; return; }
        if (d.status === 'cancelled') { lbl.textContent = 'Status: Dibatalkan ❌';  done = true; return; }

        lbl.textContent = 'Status: Menunggu pembayaran…';
        setTimeout(cek, 1500);
      }catch(e){
        setTimeout(cek, 2500);
      }
    }
    cek();
  })();
  @endif
</script>
@endsection
