const csrf = document.querySelector('input[name="csrf"]').value;
const editor = document.getElementById('editor');
let dirty = false, uploading = 0;
const markDirty = () => { if (!editor) return; dirty = true; document.getElementById('dirty').hidden = false; };

document.getElementById('menuBtn').addEventListener('click', () => document.getElementById('side').classList.toggle('open'));

document.addEventListener('click', (e) => {
  const toggle = e.target.closest('.row-toggle');
  if (toggle) { const body = toggle.closest('.row').querySelector('.row-body'); body.hidden = !body.hidden; return; }
  const btn = e.target.closest('[data-act]');
  if (!btn) return;
  const act = btn.dataset.act;
  if (act === 'add') {
    const list = btn.closest('.list');
    const holder = document.createElement('div');
    holder.innerHTML = list.querySelector('template').innerHTML.replaceAll('__i__', list.dataset.next++);
    const row = holder.firstElementChild;
    row.querySelector('.row-body').hidden = false;
    list.querySelector('.rows').appendChild(row);
    row.scrollIntoView({ behavior: 'smooth', block: 'center' });
  } else {
    const row = btn.closest('.row');
    if (act === 'del') { if (!confirm('මේ item එක මකන්නද?')) return; row.remove(); }
    if (act === 'up' && row.previousElementSibling) row.parentNode.insertBefore(row, row.previousElementSibling);
    if (act === 'down' && row.nextElementSibling) row.parentNode.insertBefore(row.nextElementSibling, row);
  }
  markDirty();
});

// The server saves rows in the order they appear in the form
document.addEventListener('input', (e) => {
  if (!editor || !editor.contains(e.target)) return;
  markDirty();
  const body = e.target.closest('.row-body');
  if (body && e.target.name && e.target.name.endsWith('[' + body.dataset.title + ']'))
    body.closest('.row').querySelector('.row-title').textContent = e.target.value || 'අලුත් item එක';
});

document.addEventListener('change', async (e) => {
  if (!e.target.classList.contains('uploader') || !e.target.files[0]) return;
  const input = e.target, box = input.closest('.image');
  const data = new FormData();
  data.append('csrf', csrf); data.append('action', 'upload'); data.append('image', input.files[0]);
  uploading++; input.disabled = true;
  try {
    const res = await fetch('index.php', { method: 'POST', body: data });
    const json = await res.json().catch(() => ({}));
    if (!res.ok || !json.path) throw new Error(json.error || 'Upload එක අසාර්ථකයි. නැවත login වී උත්සාහ කරන්න.');
    box.querySelector('.image-url').value = json.path;
    const img = box.querySelector('.preview'); img.src = '../' + json.path; img.hidden = false;
    markDirty();
  } catch (err) { alert(err.message); }
  finally { uploading--; input.disabled = false; input.value = ''; }
});

document.addEventListener('submit', (e) => {
  if (e.target.dataset.confirm && !confirm(e.target.dataset.confirm)) e.preventDefault();
  if (e.target === editor) {
    if (uploading) { e.preventDefault(); alert('Photo upload වෙනකම් පොඩ්ඩක් ඉන්න.'); return; }
    dirty = false;
  }
});
window.addEventListener('beforeunload', (e) => { if (dirty) e.preventDefault(); });

const search = document.getElementById('search');
if (search) search.addEventListener('input', () => {
  const q = search.value.toLowerCase();
  document.querySelectorAll('.entry').forEach(el => el.hidden = !el.textContent.toLowerCase().includes(q));
});
