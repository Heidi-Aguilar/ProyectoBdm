// Gestión de publicaciones de foros en el panel admin
// Simulación: las publicaciones se leen de localStorage['publicacionesForo'] (array de objetos)
// Cada objeto: {usuario, contenido, categoria, fecha, id}

document.addEventListener('DOMContentLoaded', function() {
  const tbody = document.getElementById('tbody-publicaciones');
  if (!tbody) return;

  function cargarPublicaciones() {
    tbody.innerHTML = '';
    let publicaciones = [];
    try {
      // Support multiple foro keys: any key starting with publicacionesForo
      for (let i=0;i<localStorage.length;i++){
        const key = localStorage.key(i);
        if (!key) continue;
        if (key.indexOf('publicacionesForo') === 0) {
          try {
            const arr = JSON.parse(localStorage.getItem(key) || '[]');
            if (Array.isArray(arr)) publicaciones = publicaciones.concat(arr.map(p => Object.assign({}, p, {_foro: key})));
          } catch(e) { }
        }
      }
    } catch (e) { publicaciones = []; }
    publicaciones.forEach(pub => {
      const tr = document.createElement('tr');
      // Prefer authorEmail if present, otherwise try to match pub.usuario
      let displayName = 'Anónimo';
      try {
        const users = JSON.parse(localStorage.getItem('app_users_v1') || '[]');
        if (pub.authorEmail) {
          const u = users.find(u => u.email && u.email.toLowerCase() === (pub.authorEmail||'').toLowerCase());
          if (u) displayName = u.name || ((u.firstNames||'') + ' ' + (u.apellidoP||'')).trim() || pub.authorEmail;
          else displayName = pub.authorEmail;
        } else if (pub.usuario) {
          const u = users.find(u => (u.email && u.email.toLowerCase() === (pub.usuario||'').toLowerCase()) || (u.name && u.name.toLowerCase() === (pub.usuario||'').toLowerCase()));
          if (u) displayName = u.name || ((u.firstNames||'') + ' ' + (u.apellidoP||'')).trim() || pub.usuario;
          else displayName = pub.usuario;
        }
      } catch (e) { displayName = pub.usuario || 'Anónimo'; }

      tr.innerHTML = `
        <td>${displayName}</td>
        <td>${pub.contenido}</td>
        <td>${pub.categoria || '-'}</td>
        <td>${pub.fecha}</td>
        <td>
          <button class="btn-eliminar-pub btn-delete" data-id="${pub.id}" data-foro="${pub._foro||''}" title="Eliminar publicación" aria-label="Eliminar publicación">Eliminar</button>
        </td>
      `;
      tbody.appendChild(tr);
    });
  }

  cargarPublicaciones();

  tbody.addEventListener('click', function(e) {
    if (e.target.classList.contains('btn-eliminar-pub')) {
      const id = e.target.getAttribute('data-id');
      const foroKey = e.target.getAttribute('data-foro');
      if (foroKey) {
        try {
          let publicaciones = JSON.parse(localStorage.getItem(foroKey) || '[]');
          publicaciones = publicaciones.filter(pub => String(pub.id) !== String(id));
          localStorage.setItem(foroKey, JSON.stringify(publicaciones));
        } catch (err) { /* ignore */ }
      } else {
        // If no foro provided, search through publicacionesForo_* keys
        for (let i=0;i<localStorage.length;i++){
          const key = localStorage.key(i);
          if (!key || key.indexOf('publicacionesForo') !== 0) continue;
          try {
            let publicaciones = JSON.parse(localStorage.getItem(key) || '[]');
            const newArr = publicaciones.filter(pub => String(pub.id) !== String(id));
            if (newArr.length !== publicaciones.length) {
              localStorage.setItem(key, JSON.stringify(newArr));
              break;
            }
          } catch (err) { }
        }
      }
      cargarPublicaciones();
    }
  });
});
