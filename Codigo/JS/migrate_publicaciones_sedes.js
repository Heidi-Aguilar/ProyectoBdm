// migrate_publicaciones_sedes.js
// Run once in the browser to migrate publicacionesForo_paises_sede -> publicacionesForo_sedes
(function migratePublicaciones() {
  const oldKey = 'publicacionesForo_paises_sede';
  const newKey = 'publicacionesForo_sedes';
  try {
    const oldRaw = localStorage.getItem(oldKey);
    if (!oldRaw) {
      // nothing to migrate
      return;
    }
    let oldArr = [];
    try { oldArr = JSON.parse(oldRaw) || []; } catch(e) { oldArr = []; }
    let newArr = [];
    try { newArr = JSON.parse(localStorage.getItem(newKey) || '[]') || []; } catch(e) { newArr = []; }
    // Merge without duplicating by id
    const ids = new Set(newArr.map(p => p && p.id));
    let added = 0;
    oldArr.forEach(p => {
      if (!p) return;
      if (!ids.has(p.id)) {
        newArr.push(p);
        ids.add(p.id);
        added++;
      }
    });
    // Save merged array and remove old key
    localStorage.setItem(newKey, JSON.stringify(newArr));
    localStorage.removeItem(oldKey);
    // Notify other tabs by writing a small key and via BroadcastChannel
    try { localStorage.setItem('publicaciones_migrated_at', Date.now().toString()); } catch(e){}
    try{ if(typeof BroadcastChannel!=='undefined'){ const bc=new BroadcastChannel('users_channel'); bc.postMessage({type:'publicaciones_migrated', migrated: added}); bc.close(); } }catch(e){}
    console.log('Migration complete:', added, 'items moved from', oldKey, 'to', newKey);
  } catch (err) {
    console.warn('Migration error:', err);
  }
})();
