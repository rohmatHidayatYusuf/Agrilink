document.addEventListener('DOMContentLoaded', () => {
  const dataEl = document.getElementById('saprotanProductsData');
  if (!dataEl) return;

  let products = [];
  let csrfConfig = { name: '', hash: '' };
  let orderActionUrl = '';
  let baseSaprotanUrl = '';

  try {
    const payload = JSON.parse(dataEl.textContent || '{}');
    products = Array.isArray(payload.products) ? payload.products : [];
    csrfConfig = payload.csrf || { name: '', hash: '' };
    orderActionUrl = payload.orderUrl || '';
    baseSaprotanUrl = payload.baseUrl || window.location.pathname;
  } catch (err) {
    console.error('Gagal memuat data produk saprotan:', err);
  }

  const productMap = new Map(products.map((p) => [String(p.id), p]));

  const gridSection = document.getElementById('saprotanGridSection');
  const detailView = document.getElementById('saprotanDetailView');
  const skeletonGrid = document.getElementById('saprotanSkeleton');
  const productGrid = document.getElementById('saprotanProductGrid');

  // Detail elements
  const detailBackBtn = document.getElementById('detailBackBtn');
  const detailBreadcrumbHome = document.getElementById('detailBreadcrumbHome');
  const detailBreadcrumbCategory = document.getElementById('detailBreadcrumbCategory');
  const detailBreadcrumbName = document.getElementById('detailBreadcrumbName');
  const detailMainImg = document.getElementById('detailMainImg');
  const detailMainPlaceholder = document.getElementById('detailMainPlaceholder');
  const detailPlaceholderSvg = document.getElementById('detailPlaceholderSvg');
  const detailPlaceholderLabel = document.getElementById('detailPlaceholderLabel');
  const detailCategoryBadge = document.getElementById('detailCategoryBadge');
  const detailThumbStrip = document.getElementById('detailThumbStrip');
  const detailShareBtn = document.getElementById('detailShareBtn');

  const detailCatPill = document.getElementById('detailCatPill');
  const detailProductName = document.getElementById('detailProductName');
  const detailStatStock = document.getElementById('detailStatStock');
  const detailStatUnit = document.getElementById('detailStatUnit');
  const detailPrice = document.getElementById('detailPrice');
  const detailUnit = document.getElementById('detailUnit');
  const detailSupplierName = document.getElementById('detailSupplierName');
  const detailProductId = document.getElementById('detailProductId');
  const detailEstimateId = document.getElementById('detailEstimateId');
  const detailShippingAddress = document.getElementById('detailShippingAddress');
  const detailQuantityInput = document.getElementById('detailQuantityInput');
  const detailQtyAvail = document.getElementById('detailQtyAvail');
  const detailQtyError = document.getElementById('detailQtyError');
  const detailSubtotal = document.getElementById('detailSubtotal');
  const qtyDecreaseBtn = document.getElementById('qtyDecreaseBtn');
  const qtyIncreaseBtn = document.getElementById('qtyIncreaseBtn');
  const addToCartBtn = document.getElementById('addToCartBtn');
  const detailOrderForm = document.getElementById('detailOrderForm');

  const detailSpecCategory = document.getElementById('detailSpecCategory');
  const detailSpecSupplier = document.getElementById('detailSpecSupplier');
  const detailSpecUnit = document.getElementById('detailSpecUnit');
  const detailSpecStock = document.getElementById('detailSpecStock');
  const detailDescription = document.getElementById('detailDescription');

  // Cart elements
  const cartOpenBtn = document.getElementById('saprotanCartBtn');
  const cartBadge = document.getElementById('cartBadgeCount');
  const cartModal = document.getElementById('modalKeranjangSaprotan');
  const cartItemsWrap = document.getElementById('cartItemsContainer');

  const toastEl = document.getElementById('saprotanToast');
  let toastTimer = null;
  let activeProduct = null;

  const CART_KEY = 'agrilink_saprotan_cart_v1';

  const CATEGORY_THEMES = {
    Benih: {
      bg: '#f0fdf4',
      stroke: '#15803d',
      svg: '<path d="M12 22V9"/><path d="M12 10c0-5 4-7 8-7 0 4-2 8-8 7z"/><path d="M12 14c0-5-4-7-8-7 0 4 2 8 8 7z"/>',
    },
    Pupuk: {
      bg: '#ecfdf5',
      stroke: '#16a34a',
      svg: '<path d="M6 7h12l1.2 13H4.8L6 7z"/><path d="M9 7V5a3 3 0 0 1 6 0v2"/><path d="M9 13h6"/><path d="M12 10v6"/>',
    },
    Pestisida: {
      bg: '#f0f9ff',
      stroke: '#0284c7',
      svg: '<path d="M10 2v4"/><path d="M8 6h8v3l2 3v8a2 2 0 0 1-2 2H8a2 2 0 0 1-2-2v-8l2-3V6z"/><path d="M14 4h4"/>',
    },
    Alat: {
      bg: '#fffbeb',
      stroke: '#d97706',
      svg: '<path d="M14.7 6.3a1 1 0 0 0 0 1.4l1.6 1.6a1 1 0 0 0 1.4 0l3.77-3.77a6 6 0 0 1-7.94 7.94l-6.91 6.91a2.12 2.12 0 0 1-3-3l6.91-6.91a6 6 0 0 1 7.94-7.94l-3.76 3.76z"/>',
    },
  };

  function showToast(message) {
    if (!toastEl) return;
    toastEl.textContent = message;
    toastEl.classList.add('is-visible');
    clearTimeout(toastTimer);
    toastTimer = setTimeout(() => {
      toastEl.classList.remove('is-visible');
    }, 2600);
  }

  function formatRupiah(num) {
    const rounded = Math.round(Number(num) || 0);
    return 'Rp' + rounded.toLocaleString('id-ID');
  }

  function formatStock(val) {
    const num = Number(val) || 0;
    if (Number.isInteger(num)) {
      return num.toLocaleString('id-ID');
    }
    return num.toLocaleString('id-ID', { maximumFractionDigits: 2 });
  }

  function escapeHtml(str) {
    const div = document.createElement('div');
    div.textContent = str == null ? '' : String(str);
    return div.innerHTML;
  }

  function showSkeletonDuringNavigation() {
    if (skeletonGrid && productGrid) {
      productGrid.hidden = true;
      skeletonGrid.hidden = false;
    }
  }

  function hideSkeleton() {
    if (skeletonGrid && productGrid) {
      skeletonGrid.hidden = true;
      productGrid.hidden = false;
    }
  }

  window.addEventListener('pageshow', hideSkeleton);

  // Show loading skeleton briefly when searching or switching category
  const searchForm = document.getElementById('saprotanSearchForm');
  if (searchForm) {
    searchForm.addEventListener('submit', () => {
      showSkeletonDuringNavigation();
    });
  }

  document.querySelectorAll('[data-category-chip]').forEach((chip) => {
    chip.addEventListener('click', () => {
      showSkeletonDuringNavigation();
    });
  });

  function renderGalleryThumbnails(product, imageUrl) {
    if (!detailThumbStrip) return;
    detailThumbStrip.innerHTML = '';

    const theme = CATEGORY_THEMES[product.category] || CATEGORY_THEMES.Benih;
    const frames = [];

    if (imageUrl) {
      frames.push({ type: 'img', src: imageUrl, label: 'Foto Produk' });
    }
    frames.push({ type: 'placeholder', bg: theme.bg, stroke: theme.stroke, svg: theme.svg, label: product.category });
    frames.push({ type: 'placeholder', bg: '#f0fdf4', stroke: '#15803d', svg: theme.svg, label: 'Asli' });
    frames.push({ type: 'placeholder', bg: '#f8fafc', stroke: '#475569', svg: '<path d="M21 16V8a2 2 0 0 0-1-1.73l-7-4a2 2 0 0 0-2 0l-7 4A2 2 0 0 0 3 8v8a2 2 0 0 0 1 1.73l7 4a2 2 0 0 0 2 0l7-4A2 2 0 0 0 21 16z"/>', label: 'Kemasan' });

    frames.slice(0, 4).forEach((frame, index) => {
      const btn = document.createElement('button');
      btn.type = 'button';
      btn.className = 'sp-thumb-item' + (index === 0 ? ' is-active' : '');
      btn.setAttribute('aria-label', frame.label);

      if (frame.type === 'img') {
        btn.innerHTML = `<img src="${escapeHtml(frame.src)}" alt="${escapeHtml(product.name)}">`;
      } else {
        btn.style.background = frame.bg;
        btn.style.color = frame.stroke;
        btn.innerHTML = `<svg viewBox="0 0 24 24" class="sp-icon" style="width:24px;height:24px;">${frame.svg}</svg>`;
      }

      btn.addEventListener('click', () => {
        detailThumbStrip.querySelectorAll('.sp-thumb-item').forEach((t) => t.classList.remove('is-active'));
        btn.classList.add('is-active');

        if (frame.type === 'img') {
          detailMainImg.src = frame.src;
          detailMainImg.style.display = 'block';
          detailMainPlaceholder.style.display = 'none';
        } else {
          detailMainImg.style.display = 'none';
          detailMainPlaceholder.style.display = 'flex';
          detailMainPlaceholder.style.background = frame.bg;
          detailMainPlaceholder.style.color = frame.stroke;
          detailPlaceholderSvg.innerHTML = frame.svg;
          detailPlaceholderLabel.textContent = frame.label;
        }
      });

      detailThumbStrip.appendChild(btn);
    });
  }

  function validateAndSyncQuantity() {
    if (!activeProduct || !detailQuantityInput) return true;
    const stock = Number(activeProduct.stock) || 0;
    const price = Number(activeProduct.price) || 0;
    let qty = parseFloat(detailQuantityInput.value);

    if (Number.isNaN(qty) || qty <= 0) {
      detailQtyError.textContent = 'Jumlah minimal adalah 0.01 ' + activeProduct.unit;
      detailQtyError.hidden = false;
      detailSubtotal.textContent = formatRupiah(0);
      return false;
    }

    if (qty > stock) {
      detailQtyError.textContent = `Jumlah melebihi stok tersedia (${formatStock(stock)} ${activeProduct.unit}).`;
      detailQtyError.hidden = false;
      detailSubtotal.textContent = formatRupiah(qty * price);
      return false;
    }

    detailQtyError.hidden = true;
    detailSubtotal.textContent = formatRupiah(qty * price);
    return true;
  }

  function openProductDetail(productId, pushState = true) {
    const product = productMap.get(String(productId));
    if (!product || !detailView || !gridSection) return;

    activeProduct = product;
    const stock = Number(product.stock) || 0;
    const stockText = `${formatStock(stock)} ${product.unit}`;
    const theme = CATEGORY_THEMES[product.category] || CATEGORY_THEMES.Benih;
    const imageUrl = product.image_url || '';

    detailBreadcrumbCategory.textContent = product.category;
    detailBreadcrumbName.textContent = product.name;
    detailCategoryBadge.textContent = product.category;
    detailCatPill.textContent = product.category;
    detailProductName.textContent = product.name;
    detailStatStock.textContent = stockText;
    detailStatUnit.textContent = product.unit;
    detailPrice.textContent = formatRupiah(product.price);
    detailUnit.textContent = '/ ' + product.unit;
    detailSupplierName.textContent = product.supplier_name || '-';
    detailProductId.value = product.id;
    detailQtyAvail.textContent = `Tersedia ${stockText}`;

    detailQuantityInput.max = String(stock);
    detailQuantityInput.value = stock >= 1 ? '1' : String(stock);
    detailQtyError.hidden = true;

    detailSpecCategory.textContent = product.category;
    detailSpecSupplier.textContent = product.supplier_name || '-';
    detailSpecUnit.textContent = product.unit;
    detailSpecStock.textContent = stockText;
    detailDescription.textContent = product.description && product.description.trim() !== ''
      ? product.description
      : 'Produk sarana produksi pertanian resmi dari supplier terverifikasi AgriLink.';

    if (imageUrl) {
      detailMainImg.src = imageUrl;
      detailMainImg.alt = product.name;
      detailMainImg.style.display = 'block';
      detailMainPlaceholder.style.display = 'none';
      detailMainImg.onerror = () => {
        detailMainImg.style.display = 'none';
        detailMainPlaceholder.style.display = 'flex';
      };
    } else {
      detailMainImg.style.display = 'none';
      detailMainPlaceholder.style.display = 'flex';
      detailMainPlaceholder.style.background = theme.bg;
      detailMainPlaceholder.style.color = theme.stroke;
      detailPlaceholderSvg.innerHTML = theme.svg;
      detailPlaceholderLabel.textContent = product.category;
    }

    renderGalleryThumbnails(product, imageUrl);
    validateAndSyncQuantity();

    gridSection.hidden = true;
    detailView.hidden = false;
    window.scrollTo({ top: 0, behavior: 'smooth' });

    if (pushState) {
      const url = new URL(window.location.href);
      url.searchParams.set('product', String(product.id));
      window.history.pushState({ productId: product.id }, '', url.toString());
    }
  }

  function closeProductDetail(pushState = true) {
    if (!detailView || !gridSection) return;
    activeProduct = null;
    detailView.hidden = true;
    gridSection.hidden = false;

    if (pushState) {
      const url = new URL(window.location.href);
      url.searchParams.delete('product');
      window.history.pushState({}, '', url.toString());
    }
  }

  // Bind ProductCard clicks & Enter key
  document.querySelectorAll('[data-product-trigger]').forEach((card) => {
    const id = card.getAttribute('data-product-trigger');
    card.addEventListener('click', () => openProductDetail(id, true));
    card.addEventListener('keydown', (e) => {
      if (e.key === 'Enter' || e.key === ' ') {
        e.preventDefault();
        openProductDetail(id, true);
      }
    });
  });

  if (detailBackBtn) {
    detailBackBtn.addEventListener('click', () => closeProductDetail(true));
  }

  if (detailBreadcrumbHome) {
    detailBreadcrumbHome.addEventListener('click', (e) => {
      e.preventDefault();
      closeProductDetail(true);
    });
  }

  window.addEventListener('popstate', () => {
    const url = new URL(window.location.href);
    const pid = url.searchParams.get('product');
    if (pid && productMap.has(pid)) {
      openProductDetail(pid, false);
    } else {
      closeProductDetail(false);
    }
  });

  // Stepper controls
  if (qtyDecreaseBtn) {
    qtyDecreaseBtn.addEventListener('click', () => {
      if (!activeProduct) return;
      const current = parseFloat(detailQuantityInput.value) || 1;
      const next = Math.max(1, Math.floor(current - 1));
      detailQuantityInput.value = String(next);
      validateAndSyncQuantity();
    });
  }

  if (qtyIncreaseBtn) {
    qtyIncreaseBtn.addEventListener('click', () => {
      if (!activeProduct) return;
      const stock = Number(activeProduct.stock) || 0;
      const current = parseFloat(detailQuantityInput.value) || 0;
      const next = Math.min(stock, current + 1);
      detailQuantityInput.value = String(Number.isInteger(next) ? next : next.toFixed(2));
      validateAndSyncQuantity();
    });
  }

  if (detailQuantityInput) {
    detailQuantityInput.addEventListener('input', validateAndSyncQuantity);
  }

  if (detailOrderForm) {
    detailOrderForm.addEventListener('submit', (e) => {
      e.preventDefault();
      if (!validateAndSyncQuantity() || !activeProduct) {
        detailQuantityInput.focus();
        return;
      }
      const qty = parseFloat(detailQuantityInput.value || '1');
      const checkoutUrl = baseSaprotanUrl.replace(/\/petani\/saprotan.*$/, `/petani/checkout?product_id=${encodeURIComponent(activeProduct.id)}&qty=${encodeURIComponent(qty)}`);
      window.location.href = checkoutUrl;
    });
  }

  // Share button
  if (detailShareBtn) {
    detailShareBtn.addEventListener('click', async () => {
      const shareUrl = window.location.href;
      try {
        if (navigator.share && activeProduct) {
          await navigator.share({
            title: activeProduct.name,
            text: `Lihat ${activeProduct.name} di Saprotan Marketplace`,
            url: shareUrl,
          });
          return;
        }
      } catch (_) {
        // Fallback to clipboard
      }

      try {
        await navigator.clipboard.writeText(shareUrl);
        showToast('Tautan produk berhasil disalin!');
      } catch (_) {
        showToast('Salin tautan dari address bar browser Anda.');
      }
    });
  }

  // Cart persistence & Drawer
  function loadCart() {
    try {
      const raw = localStorage.getItem(CART_KEY);
      const parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch (_) {
      return [];
    }
  }

  function saveCart(items) {
    localStorage.setItem(CART_KEY, JSON.stringify(items));
    updateCartBadge(items);
  }

  const cartCheckoutBtn = document.getElementById('cartCheckoutBtn');
  if (cartCheckoutBtn) {
    cartCheckoutBtn.addEventListener('click', async () => {
      const items = loadCart();
      if (!Array.isArray(items) || items.length === 0) {
        showToast('Keranjang belanja masih kosong.');
        return;
      }
      cartCheckoutBtn.disabled = true;
      cartCheckoutBtn.textContent = 'Memproses...';
      try {
        const syncUrl = baseSaprotanUrl.replace(/\/petani\/saprotan.*$/, '/petani/cart/sync');
        const checkoutUrl = baseSaprotanUrl.replace(/\/petani\/saprotan.*$/, '/petani/checkout');
        const res = await fetch(syncUrl, {
          method: 'POST',
          headers: { 'Content-Type': 'application/json' },
          body: JSON.stringify({ items }),
        });
        const data = await res.json();
        if (data && data.ok) {
          window.location.href = checkoutUrl;
        } else {
          showToast('Gagal menyinkronkan keranjang.');
        }
      } catch (err) {
        showToast('Terjadi kesalahan jaringan.');
      } finally {
        cartCheckoutBtn.disabled = false;
        cartCheckoutBtn.textContent = 'Checkout Sekarang';
      }
    });
  }

  function updateCartBadge(items = loadCart()) {
    if (!cartBadge) return;
    cartBadge.textContent = String(items.length);
  }

  function renderCartItems() {
    if (!cartItemsWrap) return;
    const items = loadCart();

    if (items.length === 0) {
      cartItemsWrap.innerHTML = `
        <div style="text-align:center; padding: 28px 12px; color:#6b7280;">
          <p style="margin-bottom:6px; font-weight:600; color:#374151;">Keranjang masih kosong</p>
          <p style="font-size:12px;">Pilih produk saprotan dan klik "Masukkan Keranjang".</p>
        </div>
      `;
      return;
    }

    cartItemsWrap.innerHTML = items.map((item, idx) => {
      const subtotal = Number(item.price) * Number(item.quantity);
      const addressVal = item.shipping_address || '';
      const estVal = item.estimate_id || '';
      return `
        <div class="sp-cart-item" data-cart-index="${idx}">
          <div class="sp-cart-item-head">
            <div>
              <div class="sp-cart-item-title">${escapeHtml(item.name)}</div>
              <div class="sp-cart-item-meta">
                Supplier: ${escapeHtml(item.supplier_name)} &bull;
                ${formatStock(item.quantity)} ${escapeHtml(item.unit)} &times; ${formatRupiah(item.price)}
                = <strong style="color:#15803d;">${formatRupiah(subtotal)}</strong>
              </div>
            </div>
            <button type="button" class="sp-cart-remove-btn" data-cart-remove="${idx}">Hapus</button>
          </div>
          <form action="${escapeHtml(orderActionUrl)}" method="post" class="sp-cart-checkout-form">
            <input type="hidden" name="${escapeHtml(csrfConfig.name)}" value="${escapeHtml(csrfConfig.hash)}">
            <input type="hidden" name="product_id" value="${escapeHtml(item.product_id)}">
            <input type="hidden" name="estimate_id" value="${escapeHtml(estVal)}">
            <input type="hidden" name="quantity" value="${escapeHtml(item.quantity)}">
            <div style="margin-bottom:8px;">
              <input
                type="text"
                name="shipping_address"
                class="sp-input"
                placeholder="Alamat pengiriman wajib diisi..."
                value="${escapeHtml(addressVal)}"
                required
              >
            </div>
            <div class="sp-cart-item-actions">
              <button type="button" class="sp-btn sp-btn-outline-green" style="height:34px; font-size:12px; flex:0 0 auto; padding:0 12px;" data-cart-detail="${escapeHtml(item.product_id)}">
                Detail
              </button>
              <button type="submit" class="sp-btn sp-btn-solid-green" style="height:34px; font-size:12px; flex:1;" data-cart-submit="${idx}">
                Pesan Sekarang
              </button>
            </div>
          </form>
        </div>
      `;
    }).join('');

    cartItemsWrap.querySelectorAll('[data-cart-remove]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const idx = Number(btn.getAttribute('data-cart-remove'));
        const next = loadCart().filter((_, i) => i !== idx);
        saveCart(next);
        renderCartItems();
      });
    });

    cartItemsWrap.querySelectorAll('[data-cart-detail]').forEach((btn) => {
      btn.addEventListener('click', () => {
        const pid = btn.getAttribute('data-cart-detail');
        if (cartModal) cartModal.classList.remove('active');
        if (productMap.has(String(pid))) {
          openProductDetail(pid, true);
        } else {
          window.location.href = `${baseSaprotanUrl}?product=${encodeURIComponent(pid)}`;
        }
      });
    });

    cartItemsWrap.querySelectorAll('.sp-cart-checkout-form').forEach((form, idx) => {
      form.addEventListener('submit', () => {
        const next = loadCart().filter((_, i) => i !== idx);
        saveCart(next);
      });
    });
  }

  if (addToCartBtn) {
    addToCartBtn.addEventListener('click', () => {
      if (!activeProduct || !validateAndSyncQuantity()) {
        detailQuantityInput?.focus();
        return;
      }

      const qty = parseFloat(detailQuantityInput.value);
      const estId = detailEstimateId ? detailEstimateId.value : '';
      const addr = detailShippingAddress ? detailShippingAddress.value.trim() : '';

      const items = loadCart();
      const existingIndex = items.findIndex(
        (it) => String(it.product_id) === String(activeProduct.id) && String(it.estimate_id || '') === String(estId)
      );

      if (existingIndex >= 0) {
        const combined = Math.min(Number(activeProduct.stock), Number(items[existingIndex].quantity) + qty);
        items[existingIndex].quantity = combined;
        if (addr !== '') items[existingIndex].shipping_address = addr;
      } else {
        items.push({
          product_id: activeProduct.id,
          name: activeProduct.name,
          supplier_name: activeProduct.supplier_name,
          price: Number(activeProduct.price),
          unit: activeProduct.unit,
          quantity: qty,
          estimate_id: estId,
          shipping_address: addr,
        });
      }

      saveCart(items);
      showToast(`${activeProduct.name} ditambahkan ke keranjang.`);
    });
  }

  if (cartOpenBtn && cartModal) {
    cartOpenBtn.addEventListener('click', () => {
      renderCartItems();
      cartModal.classList.add('active');
    });
  }

  updateCartBadge();

  // Check initial URL ?product=<id>
  const initialUrl = new URL(window.location.href);
  const initialPid = initialUrl.searchParams.get('product');
  if (initialPid && productMap.has(initialPid)) {
    openProductDetail(initialPid, false);
  }
});
