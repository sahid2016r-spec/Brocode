'use strict';
(() => {
  const toggle = document.querySelector('.menu-toggle');
  const nav = document.querySelector('#main-nav');
  const closeNav = () => { nav.classList.remove('is-open'); toggle.setAttribute('aria-expanded', 'false'); toggle.setAttribute('aria-label', 'Open navigation'); };
  if (toggle && nav) {
    toggle.addEventListener('click', () => { const open = toggle.getAttribute('aria-expanded') !== 'true'; toggle.setAttribute('aria-expanded', String(open)); toggle.setAttribute('aria-label', open ? 'Close navigation' : 'Open navigation'); nav.classList.toggle('is-open', open); });
    document.addEventListener('keydown', event => { if (event.key === 'Escape' && nav.classList.contains('is-open')) { closeNav(); toggle.focus(); } });
    document.addEventListener('click', event => { if (!nav.contains(event.target) && !toggle.contains(event.target)) closeNav(); });
    nav.querySelectorAll('a').forEach(link => link.addEventListener('click', closeNav));
    window.matchMedia('(min-width: 681px)').addEventListener('change', closeNav);
  }
  const grid = document.querySelector('#product-grid');
  if (!grid) return;
  const products = [
    { id: 'coffee', name: 'Cappuccino', price: 650, category: 'drinks', emoji: '☕' },
    { id: 'croissant', name: 'Croissant', price: 450, category: 'food', emoji: '🥐' },
    { id: 'juice', name: 'Orange juice', price: 550, category: 'drinks', emoji: '🍊' },
    { id: 'sandwich', name: 'Sandwich', price: 850, category: 'food', emoji: '🥪' },
    { id: 'cookie', name: 'Choc cookie', price: 300, category: 'extras', emoji: '🍪' },
    { id: 'tea', name: 'Ceylon tea', price: 350, category: 'drinks', emoji: '🍵' }
  ];
  const cart = new Map();
  let category = 'all';
  let saleNumber = 0;
  const money = amount => 'Rs. ' + amount.toLocaleString('en-LK');
  const search = document.querySelector('#product-search');
  const receipt = document.querySelector('#receipt');
  const checkout = document.querySelector('#checkout');
  const renderProducts = () => {
    const matches = products.filter(product => (category === 'all' || product.category === category) && product.name.toLowerCase().includes(search.value.trim().toLowerCase()));
    grid.innerHTML = matches.map(product => `<button type="button" class="product-card" data-product="${product.id}" aria-label="Add ${product.name}, ${money(product.price)}"><span class="product-art" aria-hidden="true">${product.emoji}</span><strong>${product.name}</strong><span>${money(product.price)}<b aria-hidden="true">+</b></span></button>`).join('');
    document.querySelector('#no-products').hidden = matches.length > 0;
  };
  const total = () => products.reduce((sum, product) => sum + product.price * (cart.get(product.id) || 0), 0);
  const renderCart = () => {
    const items = products.filter(product => cart.has(product.id));
    document.querySelector('#cart-items').innerHTML = items.length ? items.map(product => `<div class="cart-item"><span class="cart-emoji" aria-hidden="true">${product.emoji}</span><div class="cart-item-name"><strong>${product.name}</strong><small>${money(product.price * cart.get(product.id))}</small></div><div class="quantity-controls"><button type="button" data-adjust="${product.id}" data-delta="-1" aria-label="Remove one ${product.name}">−</button><span>${cart.get(product.id)}</span><button type="button" data-adjust="${product.id}" data-delta="1" aria-label="Add one ${product.name}" ${cart.get(product.id) >= 99 ? 'disabled' : ''}>+</button></div></div>`).join('') : '<p class="empty-cart">A fresh start.<br><small>Tap a product to add it here.</small></p>';
    const count = [...cart.values()].reduce((sum, value) => sum + value, 0);
    document.querySelector('#cart-count').textContent = `${count} item${count === 1 ? '' : 's'}`;
    document.querySelector('#subtotal').textContent = money(total());
    document.querySelector('#total').textContent = money(total());
    checkout.disabled = count === 0;
  };
  grid.addEventListener('click', event => { const button = event.target.closest('[data-product]'); if (!button) return; const id = button.dataset.product; cart.set(id, Math.min((cart.get(id) || 0) + 1, 99)); receipt.hidden = true; renderCart(); });
  document.querySelector('#cart-items').addEventListener('click', event => {
    const button = event.target.closest('[data-adjust]'); if (!button) return;
    const id = button.dataset.adjust; const delta = Number(button.dataset.delta); const quantity = (cart.get(id) || 0) + delta;
    if (quantity <= 0) cart.delete(id); else cart.set(id, Math.min(quantity, 99));
    renderCart();
    const replacement = document.querySelector(`[data-adjust="${id}"][data-delta="${delta}"]:not(:disabled)`);
    (replacement || document.querySelector(`[data-product="${id}"]`) || search).focus();
  });
  search.addEventListener('input', renderProducts);
  document.querySelectorAll('[data-category]').forEach(button => button.addEventListener('click', () => {
    category = button.dataset.category;
    document.querySelectorAll('[data-category]').forEach(item => { const active = item === button; item.classList.toggle('active', active); item.setAttribute('aria-pressed', String(active)); }); renderProducts();
  }));
  const reset = () => { cart.clear(); category = 'all'; search.value = ''; receipt.hidden = true; document.querySelectorAll('[data-category]').forEach(button => { const active = button.dataset.category === 'all'; button.classList.toggle('active', active); button.setAttribute('aria-pressed', String(active)); }); renderProducts(); renderCart(); };
  document.querySelector('#reset-demo').addEventListener('click', reset);
  checkout.addEventListener('click', () => {
    if (!cart.size) return;
    saleNumber++;
    const amount = total(); const count = [...cart.values()].reduce((sum, qty) => sum + qty, 0);
    const summary = products.filter(product => cart.has(product.id)).map(product => `${cart.get(product.id)} × ${product.name}`).join(' · ');
    cart.clear(); renderCart();
    receipt.innerHTML = `<strong>Sample sale complete ✓</strong><p>DEMO-${String(saleNumber).padStart(3, '0')} · ${count} items · ${money(amount)}</p><p>${summary}</p><p>No payment was collected. This receipt is a preview.</p><button type="button" class="text-button" id="new-sale">Start another sample sale →</button>`;
    receipt.hidden = false; receipt.focus();
    document.querySelector('#new-sale').addEventListener('click', () => { reset(); search.focus(); });
  });
  renderProducts(); renderCart();
})();
