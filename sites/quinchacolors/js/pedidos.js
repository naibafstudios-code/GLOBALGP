import { initSiteChrome, formatCOP, openWhatsApp, showToast } from './common.js?v=20261202c';

/**
 * Quincha Colors — Custom Order Builder + National Shipping (Servientrega / Interrapidísimo / Soatá Store)
 */

const UNIT_PRICES = {
  'Camiseta Algodón': 38000,
  'Camiseta Oversize': 45000,
  'Camiseta Polo': 48000,
  'Buzo con Capota (Hoodie)': 89000,
  'Chaqueta Bomber': 125000,
  'Gorra Personalizada': 32000,
  'Pocillo 11oz Clásico': 22000,
  'Pocillo Mágico Negro': 28000,
  'Llavero Personalizado': 8500
};

document.addEventListener('DOMContentLoaded', () => {
  initSiteChrome();

  const cartList = document.getElementById('order-cart-list');
  if (!cartList) return;

  const cart = [];

  const elProd = document.getElementById('ord-product');
  const elSize = document.getElementById('ord-size');
  const elColor = document.getElementById('ord-color');
  const elZone = document.getElementById('ord-zone');
  const elQty = document.getElementById('ord-qty');
  const elDesignNote = document.getElementById('ord-design-note');
  const elTotal = document.getElementById('order-total-display');
  const shippingAddrGroup = document.getElementById('shipping-address-fields');

  function renderCart() {
    cartList.innerHTML = '';
    if (cart.length === 0) {
      cartList.innerHTML = `<div style="padding:18px;text-align:center;color:var(--ink-muted);font-size:0.88rem;background:var(--surface-subtle);border-radius:14px;border:1px dashed var(--border-subtle);">
        <i class="fa-solid fa-bag-shopping" style="display:block;font-size:1.4rem;margin-bottom:6px;color:var(--purple-primary);"></i>
        Agrega uno o más productos a tu pedido personalizado.
      </div>`;
      elTotal.textContent = '$0 COP';
      return;
    }

    let subtotal = 0;
    cart.forEach((item, idx) => {
      const extraBack = item.zone.includes('Ambos') ? 8000 : 0;
      const lineTotal = (UNIT_PRICES[item.product] + extraBack) * item.qty;
      subtotal += lineTotal;

      const row = document.createElement('div');
      row.className = 'cart-item';
      row.innerHTML = `
        <div class="cart-item-info">
          <strong>${item.qty}x ${item.product} (${item.size})</strong>
          <span>Color: ${item.color} • ${item.zone}${item.note ? ' • ' + item.note : ''}</span>
        </div>
        <div style="display:flex;align-items:center;gap:10px;">
          <strong style="font-size:0.86rem;color:var(--purple-deep);white-space:nowrap;">${formatCOP(lineTotal)}</strong>
          <button type="button" class="cart-remove" data-idx="${idx}" aria-label="Quitar"><i class="fa-solid fa-trash-can"></i></button>
        </div>
      `;
      cartList.appendChild(row);
    });

    cartList.querySelectorAll('.cart-remove').forEach((btn) => {
      btn.addEventListener('click', () => {
        cart.splice(parseInt(btn.dataset.idx, 10), 1);
        renderCart();
      });
    });

    elTotal.textContent = formatCOP(subtotal);
  }

  document.getElementById('btn-add-item').addEventListener('click', () => {
    const qty = Math.max(1, parseInt(elQty.value, 10) || 1);
    cart.push({
      product: elProd.value,
      size: elSize.value,
      color: elColor.value,
      zone: elZone.value,
      qty,
      note: elDesignNote.value.trim()
    });
    elDesignNote.value = '';
    renderCart();
    showToast('Producto agregado a tu pedido');
  });

  // Toggle address fields depending on pickup vs shipping
  document.querySelectorAll('input[name="shipping-method"]').forEach((radio) => {
    radio.addEventListener('change', () => {
      const isPickup = radio.value.includes('Recoger en tienda');
      shippingAddrGroup.style.display = isPickup ? 'none' : 'flex';
    });
  });

  // Submit full custom order to WhatsApp
  document.getElementById('custom-order-form').addEventListener('submit', (e) => {
    e.preventDefault();

    // If cart empty, auto-include currently selected item
    if (cart.length === 0) {
      cart.push({
        product: elProd.value,
        size: elSize.value,
        color: elColor.value,
        zone: elZone.value,
        qty: Math.max(1, parseInt(elQty.value, 10) || 1),
        note: elDesignNote.value.trim()
      });
      renderCart();
    }

    const name = document.getElementById('cust-name').value.trim();
    const phone = document.getElementById('cust-phone').value.trim();
    const shipping = document.querySelector('input[name="shipping-method"]:checked').value;
    const dept = document.getElementById('ship-dept').value;
    const city = document.getElementById('ship-city').value.trim();
    const addr = document.getElementById('ship-address').value.trim();

    const itemsLines = cart.map(
      (it, i) =>
        `${i + 1}. ${it.qty}x ${it.product} | Talla: ${it.size} | Color: ${it.color} | ${it.zone}${it.note ? ` | Idea: ${it.note}` : ''}`
    );

    const isPickup = shipping.includes('Recoger en tienda');
    const shippingBlock = isPickup
      ? `- Entrega: ${shipping} (Carrera 5 #10-72, Soatá, Boyacá)`
      : `- Envío Nacional: ${shipping}\n- Destino: ${city || 'Por confirmar'}, ${dept}\n- Dirección / Oficina: ${addr || 'Por confirmar'}`;

    const msg = [
      'Hola Quincha Colors, quiero realizar el siguiente *Pedido Personalizado*:',
      '',
      `*Cliente:* ${name} (${phone})`,
      '',
      '*Detalle de Productos:*',
      ...itemsLines,
      '',
      `*Total referencial:* ${elTotal.textContent}`,
      '',
      '*Datos de Entrega / Envío:*',
      shippingBlock,
      '',
      'Adjunto por aquí mi logo o imagen para confirmar el pedido.'
    ].join('\n');

    openWhatsApp(msg);
    showToast('Abriendo WhatsApp con tu pedido completo...');
  });

  renderCart();
});
