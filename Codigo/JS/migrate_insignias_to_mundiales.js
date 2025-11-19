// migrate_insignias_to_mundiales.js
// Move data stored under 'insigniasData' to 'mundialesData' (merge unique by name/url)
(function migrateInsignias() {
  const oldKey = 'insigniasData';
  const newKey = 'mundialesData';
  try {
    const oldRaw = localStorage.getItem(oldKey);
    if (!oldRaw) return; // nothing to migrate
    let oldArr = [];
    try { oldArr = JSON.parse(oldRaw) || []; } catch(e) { oldArr = []; }
    let newArr = [];
    try { newArr = JSON.parse(localStorage.getItem(newKey) || '[]') || []; } catch(e) { newArr = []; }
    const seen = new Set(newArr.map(x => (x && (x.name || '') + '|' + (x.imgUrl || '') ).toString()));
    let added = 0;
    oldArr.forEach(item => {
      if (!item) return;
      const key = (item.name || '') + '|' + (item.imgUrl || '');
      if (!seen.has(key)) {
        newArr.push(item);
        seen.add(key);
        added++;
      }
    });
    localStorage.setItem(newKey, JSON.stringify(newArr));
    localStorage.removeItem(oldKey);
    try { localStorage.setItem('mundiales_migrated_at', Date.now().toString()); } catch(e){}
    try{ if(typeof BroadcastChannel!=='undefined'){ const bc=new BroadcastChannel('users_channel'); bc.postMessage({type:'mundiales_migrated', migrated: added}); bc.close(); } }catch(e){}
    console.log('Insignias -> Mundiales migration complete:', added, 'items moved');
  } catch(err) {
    console.warn('Insignias migration error:', err);
  }
})();
