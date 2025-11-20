<!doctype html>
<html>

<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>🎁 Подарок для вас</title>
    @vite(['resources/js/app.js', 'resources/css/app.css'])
    <style>
        .wheel-segment img {
            pointer-events: none;
        }
    </style>
</head>

<body class="bg-gradient-to-b from-gray-50 to-indigo-50">
    <div class="min-h-screen flex items-center justify-center p-6">
        <div class="w-full max-w-4xl bg-white rounded-3xl shadow-2xl p-8">
            <header class="flex flex-col lg:flex-row items-center justify-between mb-8">
                <h1 class="text-4xl font-extrabold text-indigo-700 mb-4 lg:mb-0">🎁 Подарок для вас</h1>
                <a href="/" class="text-indigo-600 hover:underline text-lg">На главную</a>
            </header>

            <div id="gift-widget" class="flex flex-col lg:flex-row gap-10 items-center justify-center">
                <div id="wheel" class="w-72 h-72 lg:w-96 lg:h-96 rounded-full bg-gradient-to-br from-yellow-300 to-red-400 relative overflow-hidden shadow-2xl flex items-center justify-center">
                    <div id="wheel-inner" class="w-full h-full relative"></div>
                    <div id="wheel-pointer" class="absolute -top-3 left-1/2 transform -translate-x-1/2 w-0 h-0 border-l-[12px] border-r-[12px] border-b-[24px] border-b-gray-900"></div>
                </div>

                <div class="w-full max-w-md">
                    <div id="productCard" class="hidden border border-gray-200 rounded-2xl p-5 flex flex-col gap-4 items-center bg-white shadow">
                        <img id="productImage" src="https://via.placeholder.com/150?text=No+image" alt="" class="w-32 h-32 object-cover rounded-xl shadow-sm">
                        <div class="text-center">
                            <h3 id="productName" class="font-semibold text-xl text-gray-900"></h3>
                            <div id="productPrice" class="text-gray-600 mt-1"></div>
                        </div>

                        <form id="emailForm" class="w-full flex gap-2 mt-4">
                            <input id="emailInput" type="email" required placeholder="Ваш email" class="border rounded-lg px-3 py-2 flex-1 focus:outline-none focus:ring-2 focus:ring-indigo-300">
                            <button id="sendBtn" class="px-4 py-2 bg-green-600 text-white rounded-lg hover:bg-green-700 transition">Получить письмо</button>
                        </form>
                    </div>

                    <div id="message" class="mt-4 text-sm text-green-700 text-center"></div>
                    <div id="error" class="mt-4 text-sm text-red-600 text-center"></div>

                    <div class="mt-6 text-center">
                        <button id="spinBtn" class="px-8 py-3 bg-indigo-600 text-white rounded-full shadow-lg hover:bg-indigo-700 transition text-lg">Крутить барабан</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        (function () {
            window._gift_products = [];

            async function loadProducts() {
                try {
                    const res = await window.axios.get('/gift/products');
                    window._gift_products = res.data.products || [];
                    renderWheel(window._gift_products);
                } catch (e) {
                    console.error('Не удалось загрузить продукты для колеса', e);
                }
            }

            // Рисуем колесо
            function renderWheel(products) {
                const wheelInner = document.getElementById('wheel-inner');
                wheelInner.innerHTML = '';
                const N = products.length || 1;
                const rect = wheelInner.getBoundingClientRect();
                const size = Math.min(rect.width, rect.height) || 300; // fallback
                const center = size / 2;
                const imgSize = Math.min(72, Math.floor(size * 0.18));
                const radius = center - imgSize - 8;

                products.forEach((p, i) => {
                    const img = document.createElement('img');
                    img.src = p.image_url || 'https://via.placeholder.com/150?text=No+image';
                    img.alt = p.name || '';
                    img.style.width = imgSize + 'px';
                    img.style.height = imgSize + 'px';
                    img.style.objectFit = 'cover';
                    img.style.borderRadius = '8px';
                    img.style.position = 'absolute';
                    const angle = (i * (2 * Math.PI / N)) - Math.PI / 2;
                    const x = center + radius * Math.cos(angle) - imgSize / 2;
                    const y = center + radius * Math.sin(angle) - imgSize / 2;
                    img.style.left = x + 'px';
                    img.style.top = y + 'px';
                    wheelInner.appendChild(img);
                });
            }

            loadProducts();

            const spinBtn = document.getElementById('spinBtn');
            const productCard = document.getElementById('productCard');
            const productImage = document.getElementById('productImage');
            const productName = document.getElementById('productName');
            const productPrice = document.getElementById('productPrice');
            const emailForm = document.getElementById('emailForm');
            const emailInput = document.getElementById('emailInput');
            const sendBtn = document.getElementById('sendBtn');
            const message = document.getElementById('message');
            const error = document.getElementById('error');
            let currentProduct = null;

            function formatPrice(p) { return Number(p).toFixed(2); }

            spinBtn.addEventListener('click', async () => {
                message.textContent = '';
                error.textContent = '';
                spinBtn.disabled = true;
                spinBtn.textContent = 'Крутим...';

                const wheelInner = document.getElementById('wheel-inner');

                try {
                    const res = await window.axios.post('/gift/pick');
                    const picked = res.data.product;
                    const idx = (window._gift_products || []).findIndex(p => p.id === picked.id);
                    const N = (window._gift_products || []).length || 1;
                    const segAngle = 360 / N;
                    const spins = 8;
                    const target = spins * 360 + (360 - (idx * segAngle + segAngle / 2));

                    wheelInner.style.transition = 'none';
                    wheelInner.style.transform = 'rotate(0deg)';

                    setTimeout(() => {
                        wheelInner.style.transition = 'transform 3s cubic-bezier(.17,.67,.83,.67)';
                        wheelInner.style.transform = 'rotate(' + target + 'deg)';
                    }, 50);

                    function onTransitionEnd() {
                        wheelInner.removeEventListener('transitionend', onTransitionEnd);
                        spinBtn.disabled = false;
                        spinBtn.textContent = 'Крутить барабан';

                        currentProduct = picked;
                        productImage.src = currentProduct.image_url || 'https://via.placeholder.com/150?text=No+image';
                        productName.textContent = currentProduct.name || '';
                        productPrice.textContent = 'Цена: ' + formatPrice(currentProduct.price) + ' руб.';
                        productCard.classList.remove('hidden');
                        emailForm.classList.remove('hidden');
                    }

                    wheelInner.addEventListener('transitionend', onTransitionEnd);

                } catch (e) {
                    spinBtn.disabled = false;
                    spinBtn.textContent = 'Крутить барабан';
                    error.textContent = e.response?.data?.error || 'Ошибка при выборе подарка';
                }
            });

            emailForm.addEventListener('submit', async function (e) {
                e.preventDefault();
                message.textContent = '';
                error.textContent = '';
                sendBtn.disabled = true;
                sendBtn.textContent = 'Отправляем...';
                try {
                    await window.axios.post('/gift/send', {
                        product_id: currentProduct.id,
                        email: emailInput.value
                    });
                    message.textContent = 'Письмо отправлено!';
                } catch (e) {
                    error.textContent = e.response?.data?.error || 'Ошибка отправки письма';
                } finally {
                    sendBtn.disabled = false;
                    sendBtn.textContent = 'Получить письмо';
                }
            });

        })();
    </script>
</body>

</html>
