// Estimates improve the cashier interface; the server is authoritative.
'use strict';
const saleForm = document.querySelector('#saleForm');
if (saleForm) {
  const radios = [...saleForm.querySelectorAll('[name="product_id"]')];
  const quantity = saleForm.querySelector('#sq');
  const confirm = saleForm.querySelector('#confirm');
  const maxCents = 9999999999n;
  let submitting = false;
  function peso(cents) { return '₱' + (cents / 100n).toLocaleString('en-PH') + '.' + String(cents % 100n).padStart(2, '0'); }
  function updateSale() {
    const selected = radios.find(input => input.checked && !input.disabled);
    const count = /^[1-9][0-9]*$/.test(quantity.value) ? Number(quantity.value) : 0;
    let error = '';
    const stock = selected ? Number(selected.dataset.stock) : 0;
    const cents = selected ? BigInt(selected.dataset.cents) : 0n;
    const validCount = Number.isSafeInteger(count) && count > 0 && count <= 2147483647;
    const total = validCount ? cents * BigInt(count) : 0n;
    if (!selected) error = 'Choose an available product.';
    else if (!validCount) error = 'Enter a positive whole-number quantity.';
    else if (count > stock) error = 'Not enough stock. Only ' + stock + ' units are available.';
    else if (total > maxCents) error = 'The total exceeds ₱99,999,999.99. Reduce the quantity.';
    quantity.max = selected ? String(stock) : '2147483647';
    saleForm.querySelector('#qErr').textContent = selected ? error : '';
    saleForm.querySelector('#qtyBox').classList.toggle('is-invalid', !!error && !!selected);
    const displayedTotal = peso(error ? 0n : total);
    saleForm.querySelector('#total').textContent = displayedTotal;
    saleForm.querySelector('#total').style.fontSize = displayedTotal.length > 11 ? '1.25rem' : '';
    saleForm.querySelector('#uPrice').textContent = selected ? peso(cents) : '—';
    saleForm.querySelector('#uStock').textContent = selected ? stock + ' units' : '—';
    const head = saleForm.querySelector('#tHead');
    head.replaceChildren();
    const title = document.createElement('div');
    title.className = selected ? 'fw-bold' : 'empty-hint';
    title.textContent = selected ? selected.closest('.pos-tile').querySelector('.t-name').textContent : 'No product selected';
    head.append(title);
    const low = saleForm.querySelector('#lowNote');
    low.classList.toggle('d-none', !selected || stock > Number(saleForm.dataset.threshold));
    low.textContent = selected ? 'Low stock: ' + stock + ' units available.' : '';
    saleForm.querySelectorAll('[data-step]').forEach(button => {
      button.disabled = submitting || !selected || (Number(button.dataset.step) < 0 && count <= 1) || (Number(button.dataset.step) > 0 && count >= stock);
    });
    confirm.disabled = submitting || !!error;
    return !error;
  }
  radios.forEach(input => input.addEventListener('change', () => { quantity.value = '1'; updateSale(); }));
  quantity.addEventListener('input', updateSale);
  saleForm.querySelectorAll('[data-step]').forEach(button => button.addEventListener('click', () => {
    quantity.value = String(Math.max(1, (Number(quantity.value) || 0) + Number(button.dataset.step))); updateSale();
  }));
  saleForm.querySelector('#tileSearch').addEventListener('input', event => {
    let visible = 0;
    radios.forEach(input => { const tile = input.closest('.pos-tile'); const show = tile.textContent.toLowerCase().includes(event.target.value.toLowerCase()); tile.classList.toggle('d-none', !show); if(show) visible++; });
    saleForm.querySelector('#pickerEmpty').classList.toggle('d-none', visible > 0);
  });
  saleForm.addEventListener('submit', event => {
    if (submitting || !updateSale()) { event.preventDefault(); return; }
    submitting = true; confirm.disabled = true; confirm.classList.add('btn-loading');
    confirm.insertAdjacentHTML('afterbegin', '<span class="spinner-border spinner-border-sm" aria-hidden="true"></span>');
  });
  updateSale();
}
