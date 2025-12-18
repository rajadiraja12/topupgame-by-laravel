@extends('layout.main')
@section('container')

<img srcset="https://en.moonton.com/upload/image/20241226/a714fd53e997d556cb5310b20a013301.png" class="w-full h-auto rounded-lg" alt="image description">
<br>
<center>
<div id="loading" style="display: none">
    <h2>Loading...</h2>
    <img src="https://media.tenor.com/On7kvXhzml4AAAAj/loading-gif.gif" alt="Loading..." /> <!-- Ganti dengan URL GIF loading yang Anda inginkan -->
</div>
</center>
<div class="mt-4">
    <div class="w-full p-4 bg-gray-900 border border-gray-200 rounded-lg shadow-sm sm:p-8 dark:bg-gray-800 dark:border-gray-700">
    <h3 class="text-lg text-white font-semibold">Masukan UserID dan ServerID Akun Game Anda :</h3>
    <hr class="h-px my-2 bg-white border-1 dark:bg-gray-700">
    <div class="grid grid-cols-1 lg:grid-cols-2 gap-4">
        <input type="text" id="user_id" placeholder="User  ID" required class="border rounded-lg p-2 w-full mb-2">
        <input type="text" id="server_id" placeholder="Server ID" required class="border rounded-lg p-2 w-full mb-2">
    </div>
    </div>
    <br>
<div id="products" class="grid grid-cols-2 md:grid-cols-5 lg:grid-cols-6 gap-4">
    @foreach($products as $product)
        <div class="product-card border rounded-lg shadow-lg p-4 flex flex-col items-center">
            <img src="{{ ('logo/'.$product->tumbnail) }}" alt="{{ $product->game }}" class="w-full h-32 object-cover rounded-lg mb-2">
            <h2 class="text-lg text-white font-semibold">{{ $product->name }}</h2>
            <p class="text-white">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
            <button id="button-{{ $product->id }}" onclick="selectProduct('{{ $product->id }}', this)" class="select-button mt-2 bg-blue-500 text-white rounded-lg px-4 py-2">Select</button>
        </div>
    @endforeach
</div>
    <br>
    <div class="w-full p-4 bg-gray-900 border border-gray-200 rounded-lg shadow-sm sm:p-8 dark:bg-gray-800 dark:border-gray-700">
    <h3 class="text-lg text-white font-semibold">Masukan No Whatsapp Anda :</h3>
    <hr class="h-px my-2 bg-white border-1 dark:bg-gray-700">
    <input type="text" id="whatsapp" placeholder="WhatsApp" required class="border rounded-lg p-2 w-full mb-2">
    <button onclick="buy()" class="bg-green-500 text-white rounded-lg px-4 py-2">Lanjut Bayar</button>
    </div>
</div>

<script>
  let selectedProductId = null;

  function selectProduct(productId, button) {
      // Reset semua tombol
      const buttons = document.querySelectorAll('.select-button');
      buttons.forEach(btn => {
          btn.classList.remove('bg-green-500', 'hover:bg-green-600'); // Kembalikan ke warna default
          btn.classList.add('bg-blue-500', 'hover:bg-blue-600'); // Kembalikan ke warna default
      });

      // Set tombol yang dipilih
      selectedProductId = productId;
      button.classList.remove('bg-blue-500', 'hover:bg-blue-600'); // Hapus warna default
      button.classList.add('bg-green-500', 'hover:bg-green-600'); // Tambahkan warna terpilih
      showModal();
  }

  function showModal() {
      const modalHTML = `
        <div id="popup-modal" tabindex="-1" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow-sm">
                    <div class="p-4 text-center">
                        <h3 class="mb-5 text-lg font-normal text-gray-500">Product dengan ID ${selectedProductId} Dipilih</h3>
                        <button onclick="hideModal()" class="text-white bg-red-600 hover:bg-red-800 font-medium rounded-lg text-sm px-5 py-2.5">Iyaa</button>
                    </div>
                </div>
            </div>
        </div>
      `;
      document.body.insertAdjacentHTML('beforeend', modalHTML);
  }

  function hideModal() {
      const modal = document.getElementById('popup-modal');
      if (modal) {
          modal.remove();
      }
  }
  
  function showModal1() {
      const modalHTML1 = `
        <div id="popup-modal1" tabindex="-1" class="fixed inset-0 z-50 flex items-center justify-center bg-black bg-opacity-50">
            <div class="relative p-4 w-full max-w-md max-h-full">
                <div class="relative bg-white rounded-lg shadow-sm">
                    <div class="p-4 text-center">
                        <h3 class="mb-5 text-lg font-normal text-gray-500">Data tidak boleh ada yang kosong</h3>
                        <button onclick="hideModal1()" class="text-white bg-red-600 hover:bg-red-800 font-medium rounded-lg text-sm px-5 py-2.5">Iyaa</button>
                    </div>
                </div>
            </div>
        </div>
      `;
      document.body.insertAdjacentHTML('beforeend', modalHTML1);
  }

  function hideModal1() {
      const modal = document.getElementById('popup-modal1');
      if (modal) {
          modal.remove();
      }
  }

  async function buy() {
      const userId = document.getElementById('user_id').value;
      const serverId = document.getElementById('server_id').value;
      const whatsapp = document.getElementById('whatsapp').value;

      if (!selectedProductId || !userId || !serverId || !whatsapp) {
            showModal1();
          return;
      }

      document.getElementById('loading').style.display = 'block';
      const response = await fetch('/checkout', {
          method: 'POST',
          headers: {
              'Content-Type': 'application/json',
              'X-CSRF-TOKEN': '{{ csrf_token() }}'
          },
          body: JSON.stringify({ 
              product_id: selectedProductId,
              user_id: userId,
              server_id: serverId,
              whatsapp: whatsapp
          })
      });
      const data = await response.json();
      document.getElementById('loading').style.display = 'none';
      if (data.snapToken) {
          window.snap.pay(data.snapToken, {
              onSuccess: function(result) {
                alert('Pembayaran Selesai'); 
              },
              onPending: function(result) {
                  alert('Harus Membayar dulu'); 
              },
              onError: function(result) {
                  alert('Gagal'); 
              }
          });
      } else {
          alert('Failed to get payment token');
      }
  }
</script>
<script src="https://app.sandbox.midtrans.com/snap/snap.js" data-client-key="{{ env('MIDTRANS_SERVER_KEY') }}"></script>
@endsection