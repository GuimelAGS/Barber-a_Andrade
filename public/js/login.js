const $ = s => document.querySelector(s);
const tabs = { client: [$('#t-client'), $('#f-client')], admin: [$('#t-admin'), $('#f-admin')] };

function show(k) {
  for (const n in tabs) {
    const on = n === k;
    tabs[n][0].setAttribute('aria-selected', on);
    tabs[n][1].hidden = !on;
  }
}

tabs.client[0].onclick = () => show('client');
tabs.admin[0].onclick = () => show('admin');

if (document.body.dataset.tab === 'admin') show('admin');

$('.eye').onclick = e => {
  const p = $('#pass'), h = p.type === 'password';
  p.type = h ? 'text' : 'password';
  e.target.textContent = h ? 'Ocultar' : 'Ver';
};