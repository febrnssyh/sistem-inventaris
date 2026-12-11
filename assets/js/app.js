(() => {
  'use strict';

  /* 1. Mobile Sidebar Drawer + Desktop Collapse */
  const appShell = document.getElementById('appShell');
  const sidebar = document.getElementById('appSidebar');
  const sidebarBackdrop = document.getElementById('sidebarBackdrop');
  const openMenuBtn = document.getElementById('openMenuBtn');
  const closeMenuBtn = document.getElementById('closeMenuBtn');
  const collapseSidebarBtn = document.getElementById('collapseSidebarBtn');

  const openDrawer = () => {
    if (!sidebar || !sidebarBackdrop) return;
    sidebar.classList.add('is-open');
    sidebarBackdrop.classList.add('is-open');
    openMenuBtn?.setAttribute('aria-expanded', 'true');
    closeMenuBtn?.focus();
  };

  const closeDrawer = () => {
    if (!sidebar || !sidebarBackdrop) return;
    sidebar.classList.remove('is-open');
    sidebarBackdrop.classList.remove('is-open');
    openMenuBtn?.setAttribute('aria-expanded', 'false');
    openMenuBtn?.focus();
  };

  openMenuBtn?.addEventListener('click', openDrawer);
  closeMenuBtn?.addEventListener('click', closeDrawer);
  sidebarBackdrop?.addEventListener('click', closeDrawer);

  if (appShell && collapseSidebarBtn) {
    const saved = window.localStorage.getItem('wm_sidebar_collapsed');
    if (saved === '1') {
      appShell.classList.add('is-sidebar-collapsed');
      collapseSidebarBtn.setAttribute('aria-expanded', 'false');
    }
    collapseSidebarBtn.addEventListener('click', () => {
      const collapsed = appShell.classList.toggle('is-sidebar-collapsed');
      collapseSidebarBtn.setAttribute('aria-expanded', collapsed ? 'false' : 'true');
      window.localStorage.setItem('wm_sidebar_collapsed', collapsed ? '1' : '0');
    });
  }

  /* 2. Password Visibility Toggle */
  document.querySelectorAll('[data-toggle-password]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const targetId = btn.getAttribute('data-toggle-password');
      const input = targetId ? document.getElementById(targetId) : null;
      if (!input) return;
      const showing = input.type === 'text';
      input.type = showing ? 'password' : 'text';
      btn.setAttribute('aria-pressed', showing ? 'false' : 'true');
      btn.setAttribute('aria-label', showing ? 'Tampilkan password' : 'Sembunyikan password');
    });
  });

  /* 3. Dismissible Flash Alerts */
  document.querySelectorAll('[data-dismiss-alert]').forEach((btn) => {
    btn.addEventListener('click', () => {
      btn.closest('.alert')?.remove();
    });
  });

  /* 4. Accessible Modals (Escape, backdrop click, focus return) */
  let activeModal = null;
  let lastTrigger = null;

  const openModal = (modalEl, triggerEl) => {
    if (!modalEl) return;
    activeModal = modalEl;
    lastTrigger = triggerEl || document.activeElement;
    modalEl.classList.add('is-open');
    modalEl.setAttribute('aria-hidden', 'false');
    const firstFocusable = modalEl.querySelector('input:not([type="hidden"]), select, button');
    firstFocusable?.focus();
  };

  const closeModal = () => {
    if (!activeModal) return;
    activeModal.classList.remove('is-open');
    activeModal.setAttribute('aria-hidden', 'true');
    const toFocus = lastTrigger;
    activeModal = null;
    lastTrigger = null;
    if (toFocus && typeof toFocus.focus === 'function') {
      toFocus.focus();
    }
  };

  document.querySelectorAll('[data-open-modal]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-open-modal');
      const modalEl = id ? document.getElementById(id) : null;
      if (!modalEl) return;

      if (id === 'editProductModal') {
        const setVal = (fieldId, attr) => {
          const el = document.getElementById(fieldId);
          if (el) el.value = btn.getAttribute(attr) || '';
        };
        setVal('edit_id', 'data-id');
        setVal('edit_kode', 'data-kode');
        setVal('edit_nama', 'data-nama');
        setVal('edit_kategori', 'data-kategori');
        setVal('edit_harga', 'data-harga');
        setVal('edit_stok', 'data-stok');
        setVal('edit_satuan', 'data-satuan');
      }

      if (id === 'deleteConfirmModal') {
        const actionInput = document.getElementById('delete_action_input');
        const idInput = document.getElementById('delete_id_input');
        const labelEl = document.getElementById('delete_item_label');
        if (actionInput) actionInput.value = btn.getAttribute('data-delete-action') || '';
        if (idInput) idInput.value = btn.getAttribute('data-delete-id') || '';
        if (labelEl) labelEl.textContent = btn.getAttribute('data-delete-label') || 'data ini';
      }

      openModal(modalEl, btn);
    });
  });

  document.querySelectorAll('[data-close-modal]').forEach((btn) => {
    btn.addEventListener('click', closeModal);
  });

  document.querySelectorAll('.modal-backdrop').forEach((backdrop) => {
    backdrop.addEventListener('click', (event) => {
      if (event.target === backdrop) {
        closeModal();
      }
    });
  });

  document.addEventListener('keydown', (event) => {
    if (event.key === 'Escape') {
      if (activeModal) {
        closeModal();
      } else if (sidebar?.classList.contains('is-open')) {
        closeDrawer();
      }
    }
  });

  /* 5. Client-Side Search & Filter for Tables and Product Catalog */
  const setupFilter = (searchId, filterId, itemSelector, emptyId) => {
    const searchEl = document.getElementById(searchId);
    const filterEl = document.getElementById(filterId);
    const items = Array.from(document.querySelectorAll(itemSelector));
    const emptyEl = emptyId ? document.getElementById(emptyId) : null;

    if (!items.length || (!searchEl && !filterEl)) return;

    const apply = () => {
      const q = (searchEl?.value || '').trim().toLowerCase();
      const f = (filterEl?.value || '').trim().toLowerCase();
      let visible = 0;

      items.forEach((item) => {
        const text = (item.getAttribute('data-search') || item.textContent || '').toLowerCase();
        const cat = (item.getAttribute('data-filter') || '').toLowerCase();
        const matchQ = !q || text.includes(q);
        const matchF = !f || cat === f;
        const show = matchQ && matchF;
        item.hidden = !show;
        if (show) visible += 1;
      });

      if (emptyEl) {
        emptyEl.hidden = visible > 0;
      }
    };

    searchEl?.addEventListener('input', apply);
    filterEl?.addEventListener('change', apply);
  };

  setupFilter('productSearch', 'productFilter', '[data-product-row]', 'productSearchEmpty');
  setupFilter('userSearch', 'userRoleFilter', '[data-user-row]', 'userSearchEmpty');
  setupFilter('catalogSearch', 'catalogCategory', '[data-catalog-card]', 'catalogSearchEmpty');

  /* 6. Member Shopping List (localStorage backed) */
  const CART_KEY = 'wm_member_cart_v1';
  const loadCart = () => {
    try {
      const raw = window.localStorage.getItem(CART_KEY);
      const parsed = raw ? JSON.parse(raw) : [];
      return Array.isArray(parsed) ? parsed : [];
    } catch {
      return [];
    }
  };
  const saveCart = (cart) => {
    window.localStorage.setItem(CART_KEY, JSON.stringify(cart));
  };
  const formatRupiah = (n) => 'Rp ' + Number(n || 0).toLocaleString('id-ID');

  const updateCartBadges = () => {
    const cart = loadCart();
    const totalQty = cart.reduce((sum, item) => sum + item.qty, 0);
    document.querySelectorAll('[data-cart-count]').forEach((badge) => {
      badge.textContent = String(totalQty);
      badge.hidden = totalQty === 0;
    });
  };

  const renderCartTable = () => {
    const tbody = document.getElementById('cartTableBody');
    const emptyBox = document.getElementById('cartEmptyState');
    const summaryBox = document.getElementById('cartSummaryBar');
    const totalEl = document.getElementById('cartGrandTotal');
    if (!tbody) return;

    const cart = loadCart();
    tbody.innerHTML = '';

    if (cart.length === 0) {
      if (emptyBox) emptyBox.hidden = false;
      if (summaryBox) summaryBox.hidden = true;
      updateCartBadges();
      return;
    }

    if (emptyBox) emptyBox.hidden = true;
    if (summaryBox) summaryBox.hidden = false;

    let grandTotal = 0;
    cart.forEach((item) => {
      const subtotal = item.harga * item.qty;
      grandTotal += subtotal;
      const tr = document.createElement('tr');
      tr.innerHTML = `
        <td>
          <strong>${escapeHtml(item.nama)}</strong>
          <div class="product-code">${escapeHtml(item.kode)}</div>
        </td>
        <td class="col-num">${formatRupiah(item.harga)}</td>
        <td>
          <div class="row-actions" style="justify-content:flex-start;">
            <button type="button" class="btn btn-secondary btn-sm" data-cart-dec="${escapeHtml(item.id)}" aria-label="Kurangi jumlah ${escapeHtml(item.nama)}">-</button>
            <span class="tabular-nums" style="min-width:2rem;text-align:center;display:inline-flex;align-items:center;justify-content:center;font-weight:600;">${item.qty}</span>
            <button type="button" class="btn btn-secondary btn-sm" data-cart-inc="${escapeHtml(item.id)}" aria-label="Tambah jumlah ${escapeHtml(item.nama)}">+</button>
          </div>
        </td>
        <td class="col-num"><strong>${formatRupiah(subtotal)}</strong></td>
        <td class="col-num">
          <button type="button" class="btn btn-ghost-danger btn-sm" data-cart-remove="${escapeHtml(item.id)}">Hapus</button>
        </td>
      `;
      tbody.appendChild(tr);
    });

    if (totalEl) totalEl.textContent = formatRupiah(grandTotal);
    updateCartBadges();
  };

  const escapeHtml = (str) =>
    String(str)
      .replaceAll('&', '&amp;')
      .replaceAll('<', '&lt;')
      .replaceAll('>', '&gt;')
      .replaceAll('"', '&quot;');

  document.querySelectorAll('[data-add-to-cart]').forEach((btn) => {
    btn.addEventListener('click', () => {
      const id = btn.getAttribute('data-id') || '';
      const kode = btn.getAttribute('data-kode') || '';
      const nama = btn.getAttribute('data-nama') || '';
      const harga = Number(btn.getAttribute('data-harga') || 0);
      const maxStok = Number(btn.getAttribute('data-stok') || 0);
      if (!id || maxStok <= 0) return;

      const cart = loadCart();
      const existing = cart.find((item) => item.id === id);
      if (existing) {
        if (existing.qty < maxStok) existing.qty += 1;
      } else {
        cart.push({ id, kode, nama, harga, maxStok, qty: 1 });
      }
      saveCart(cart);
      updateCartBadges();

      const originalText = btn.textContent;
      btn.textContent = 'Masuk Daftar Belanja';
      setTimeout(() => {
        btn.textContent = originalText;
      }, 1100);
    });
  });

  document.addEventListener('click', (event) => {
    const target = event.target.closest('[data-cart-inc], [data-cart-dec], [data-cart-remove], #clearCartBtn');
    if (!target) return;

    if (target.id === 'clearCartBtn') {
      saveCart([]);
      renderCartTable();
      return;
    }

    const cart = loadCart();
    const incId = target.getAttribute('data-cart-inc');
    const decId = target.getAttribute('data-cart-dec');
    const remId = target.getAttribute('data-cart-remove');

    if (incId) {
      const item = cart.find((i) => i.id === incId);
      if (item && (!item.maxStok || item.qty < item.maxStok)) item.qty += 1;
    } else if (decId) {
      const idx = cart.findIndex((i) => i.id === decId);
      if (idx !== -1) {
        cart[idx].qty -= 1;
        if (cart[idx].qty <= 0) cart.splice(idx, 1);
      }
    } else if (remId) {
      const idx = cart.findIndex((i) => i.id === remId);
      if (idx !== -1) cart.splice(idx, 1);
    }

    saveCart(cart);
    renderCartTable();
  });

  updateCartBadges();
  renderCartTable();
})();
