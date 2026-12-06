/* Front Office — Fetch API vers l'API REST (api.php) */
const csrf = document.querySelector('meta[name="csrf"]').content;
const money = v => Number(v).toLocaleString('fr-FR', { minimumFractionDigits: 3, maximumFractionDigits: 3 }) + ' ' + APP.currency;
const esc = s => String(s ?? '').replace(/[&<>"']/g, c => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));
const $ = (s, r = document) => r.querySelector(s);

async function api(path, { method = 'GET', body, params } = {}) {
  const qs = new URLSearchParams({ path, ...(params || {}) });
  const res = await fetch('api.php?' + qs, {
    method, credentials: 'same-origin',
    headers: { 'Content-Type': 'application/json', 'X-CSRF-Token': csrf },
    body: body ? JSON.stringify(body) : undefined,
  });
  const data = await res.json().catch(() => ({}));
  if (!res.ok) { const err = new Error(data.error || 'Erreur'); err.status = res.status; err.data = data; throw err; }
  return data;
}

function toast(msg, type = 'dark') {
  const el = document.createElement('div');
  el.className = `toast align-items-center text-bg-${type} border-0`;
  el.innerHTML = `<div class="d-flex"><div class="toast-body">${esc(msg)}</div><button class="btn-close btn-close-white me-2 m-auto" data-bs-dismiss="toast"></button></div>`;
  $('#toasts').appendChild(el);
  const t = new bootstrap.Toast(el, { delay: 2600 }); t.show();
  el.addEventListener('hidden.bs.toast', () => el.remove());
}
const setBadge = n => { $('#cart-count').textContent = n; };

/* ---------- Ajout au panier (catalogue + détail) ---------- */
document.addEventListener('click', async e => {
  const btn = e.target.closest('[data-add]'); if (!btn) return;
  const qty = btn.dataset.qtyInput ? parseInt($(btn.dataset.qtyInput).value, 10) || 1 : 1;
  btn.disabled = true;
  try {
    const c = await api('cart/items', { method: 'POST', body: { product_id: +btn.dataset.add, quantite: qty } });
    setBadge(c.count); toast(c.message, 'success');
  } catch (err) { toast(err.message, 'danger'); }
  btn.disabled = false;
});

/* ---------- Catalogue : filtres + pagination ---------- */
if ($('#products')) {
  const st = { q: $('#f-q').value, category: new URLSearchParams(location.search).get('category') || 0, promo: $('#filters').dataset.promo === '1', dispo: false, sort: '', page: 1 };
  let timer, seq = 0;
  const card = p => `
    <div class="col"><div class="card product-card h-100">
      ${p.promo ? `<span class="badge-promo">-${p.discount}%</span>` : ''}
      <a href="index.php?r=shop/show&id=${p.id}"><img src="${esc(p.photo_url)}" class="card-img-top" alt="${esc(p.designation)}" loading="lazy"></a>
      <div class="card-body d-flex flex-column">
        <small class="text-muted">${esc(p.category)}</small>
        <a class="text-decoration-none text-body fw-semibold mb-1" href="index.php?r=shop/show&id=${p.id}">${esc(p.designation)}</a>
        <div class="mb-2"><span class="price">${money(p.prix_final)}</span>${p.promo ? `<del class="text-muted small ms-1">${money(p.prix)}</del>` : ''}</div>
        ${p.available ? `<button class="btn btn-accent btn-sm mt-auto" data-add="${p.id}"><i class="bi bi-cart-plus"></i> Ajouter</button>`
                      : `<button class="btn btn-secondary btn-sm mt-auto" disabled>Indisponible</button>`}
      </div></div></div>`;

  async function load() {
    const my = ++seq;
    $('#products').innerHTML = '<div class="col-12"><div class="skeleton"></div></div>';
    const params = { page: st.page };
    if (st.q) params.q = st.q; if (+st.category) params.category = st.category; if (st.promo) params.promo = 1; if (st.dispo) params.dispo = 1; if (st.sort) params.sort = st.sort;
    try {
      const r = await api('products', { params });
      if (my !== seq) return;
      $('#result-count').textContent = `(${r.total})`;
      $('#products').innerHTML = r.items.length ? r.items.map(card).join('') : '<div class="col-12"><div class="alert alert-info">Aucun produit ne correspond à votre recherche.</div></div>';
      $('#pager').innerHTML = r.pages > 1 ? Array.from({ length: r.pages }, (_, i) =>
        `<li class="page-item ${i + 1 === r.page ? 'active' : ''}"><button class="page-link" data-page="${i + 1}">${i + 1}</button></li>`).join('') : '';
    } catch (err) { $('#products').innerHTML = `<div class="col-12"><div class="alert alert-danger">${esc(err.message)}</div></div>`; }
  }
  const refresh = () => { st.page = 1; load(); };
  $('#f-q').addEventListener('input', e => { st.q = e.target.value.trim(); clearTimeout(timer); timer = setTimeout(refresh, 300); });
  $('#f-promo').addEventListener('change', e => { st.promo = e.target.checked; refresh(); });
  $('#f-dispo').addEventListener('change', e => { st.dispo = e.target.checked; refresh(); });
  $('#f-sort').addEventListener('change', e => { st.sort = e.target.value; refresh(); });
  $('#f-cats').addEventListener('click', e => {
    const b = e.target.closest('[data-cat]'); if (!b) return;
    st.category = b.dataset.cat; document.querySelectorAll('#f-cats .list-group-item').forEach(x => x.classList.toggle('active', x === b)); refresh();
  });
  $('#pager').addEventListener('click', e => { const b = e.target.closest('[data-page]'); if (b) { st.page = +b.dataset.page; load(); scrollTo({ top: 0, behavior: 'smooth' }); } });
  load();
}

/* ---------- Panier ---------- */
if ($('#cart-lines')) {
  const render = c => {
    $('#cart-empty').classList.toggle('d-none', c.lines.length > 0);
    $('#cart-box').classList.toggle('d-none', c.lines.length === 0);
    $('#cart-lines').innerHTML = c.lines.map(l => `
      <tr data-id="${l.id}">
        <td><div class="d-flex align-items-center gap-2"><img class="cart-img" src="${esc(l.photo_url)}" alt=""><a href="index.php?r=shop/show&id=${l.id}" class="text-decoration-none text-body">${esc(l.designation)}</a></div></td>
        <td class="text-end">${money(l.prix)}</td>
        <td><input type="number" class="form-control form-control-sm qty" min="1" max="${l.stock}" value="${l.quantite}"></td>
        <td class="text-end fw-semibold">${money(l.montant)}</td>
        <td class="text-end"><button class="btn btn-sm btn-outline-danger rm" aria-label="Supprimer"><i class="bi bi-trash"></i></button></td></tr>`).join('');
    $('#cart-items').textContent = c.count; $('#cart-total').textContent = money(c.total); setBadge(c.count);
  };
  const wrap = fn => async (...a) => { try { render(await fn(...a)); } catch (err) { toast(err.message, 'danger'); api('cart').then(render); } };
  const update = wrap((id, q) => api(`cart/items/${id}`, { method: 'PUT', body: { quantite: q } }));
  const remove = wrap(id => api(`cart/items/${id}`, { method: 'DELETE' }));
  $('#cart-lines').addEventListener('change', e => { if (e.target.matches('.qty')) update(e.target.closest('tr').dataset.id, parseInt(e.target.value, 10) || 1); });
  $('#cart-lines').addEventListener('click', e => { const b = e.target.closest('.rm'); if (b) remove(b.closest('tr').dataset.id); });
  $('#btn-checkout').addEventListener('click', async e => {
    if (!APP.logged) { toast('Connectez-vous pour valider votre commande.', 'warning'); return setTimeout(() => location.href = APP.loginUrl, 900); }
    e.target.disabled = true;
    try { const r = await api('orders', { method: 'POST' }); toast(r.message, 'success'); setTimeout(() => location.href = 'index.php?r=order/mine', 1200); }
    catch (err) { toast(err.message, 'danger'); e.target.disabled = false; if (err.status === 401) location.href = APP.loginUrl; }
  });
  api('cart').then(render);
}
