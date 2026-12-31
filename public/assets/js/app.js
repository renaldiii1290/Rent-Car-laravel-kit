document.addEventListener('DOMContentLoaded', () => {
  const menuToggle = document.getElementById('menuToggle');
  const navLinks = document.getElementById('navLinks');
  if (menuToggle && navLinks) menuToggle.addEventListener('click', () => navLinks.classList.toggle('open'));

  const today = new Date();
  const localDate = new Date(today.getTime() - today.getTimezoneOffset() * 60000).toISOString().slice(0, 10);
  ['pickup', 'bookingStart'].forEach(id => {
    const el = document.getElementById(id);
    if (el) { el.min = localDate; if (!el.value) el.value = localDate; }
  });
  const start = document.getElementById('bookingStart');
  const end = document.getElementById('bookingEnd');
  if (start && end) {
    end.min = start.value;
    start.addEventListener('change', () => { end.min = start.value; if (end.value < start.value) end.value = start.value; });
  }
  const pickup = document.getElementById('pickup');
  const ret = document.getElementById('return');
  if (pickup && ret) {
    ret.min = pickup.value || localDate;
    pickup.addEventListener('change', () => { ret.min = pickup.value; if (ret.value && ret.value < pickup.value) ret.value = pickup.value; });
  }

  const search = document.getElementById('carSearch');
  const trans = document.getElementById('transFilter');
  const cards = [...document.querySelectorAll('.searchable-car')];
  const empty = document.getElementById('noCars');
  function filterCars() {
    const q = (search?.value || '').toLowerCase();
    const t = trans?.value || '';
    let visible = 0;
    cards.forEach(card => {
      const show = card.dataset.name.includes(q) && (!t || card.dataset.trans === t);
      card.hidden = !show; if (show) visible++;
    });
    if (empty) empty.hidden = visible !== 0;
  }
  search?.addEventListener('input', filterCars);
  trans?.addEventListener('change', filterCars);
});