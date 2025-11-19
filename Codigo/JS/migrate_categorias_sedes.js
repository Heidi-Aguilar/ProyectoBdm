// migrate_categorias_sedes.js
// Migrate categoriasForo_paises_sede -> categoriasForo_sedes (merge unique)
(function migrateCategorias() {
  const oldKey = 'categoriasForo_paises_sede';
  const newKey = 'categoriasForo_sedes';
  try {
    const oldRaw = localStorage.getItem(oldKey);
    if (!oldRaw) return; // nothing to migrate
    let oldArr = [];
    try { oldArr = JSON.parse(oldRaw) || []; } catch(e) { oldArr = []; }
    let newArr = [];
    try { newArr = JSON.parse(localStorage.getItem(newKey) || '[]') || []; } catch(e) { newArr = []; }
    const set = new Set(newArr.map(x => String(x).toLowerCase()));
    let added = 0;
    oldArr.forEach(item => {
      if (!item) return;
      const key = String(item).trim();
      if (!set.has(key.toLowerCase())) {
        newArr.push(key);
        set.add(key.toLowerCase());
        added++;
      }
    });
    localStorage.setItem(newKey, JSON.stringify(newArr));
    localStorage.removeItem(oldKey);
    try { localStorage.setItem('categorias_migrated_at', Date.now().toString()); } catch(e){}
    try{ if(typeof BroadcastChannel!=='undefined'){ const bc=new BroadcastChannel('users_channel'); bc.postMessage({type:'categorias_migrated', migrated: added}); bc.close(); } }catch(e){}
    console.log('Categoria migration complete:', added, 'items moved from', oldKey, 'to', newKey);
  } catch(err) {
    console.warn('Categoria migration error:', err);
  }
})();
