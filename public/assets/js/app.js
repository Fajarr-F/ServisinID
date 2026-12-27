function initNavToggle() {
  const toggle = document.getElementById('nav-toggle');
  const nav = document.getElementById('main-nav');
  if (!toggle || !nav) return;

  toggle.addEventListener('click', () => {
    const open = nav.classList.toggle('is-open');
    toggle.setAttribute('aria-expanded', String(open));
    toggle.textContent = open ? 'Tutup' : 'Menu';
  });

  nav.querySelectorAll('a').forEach(link => {
    link.addEventListener('click', () => {
      nav.classList.remove('is-open');
      toggle.setAttribute('aria-expanded', 'false');
      toggle.textContent = 'Menu';
    });
  });
}

function initServiceFilter() {
  const buttons = document.querySelectorAll('[data-filter-category]');
  const rows = document.querySelectorAll('[data-service-category]');
  if (!buttons.length || !rows.length) return;

  buttons.forEach(btn => {
    btn.addEventListener('click', () => {
      const target = btn.dataset.filterCategory;
      buttons.forEach(b => b.classList.toggle('is-active', b === btn));
      let visibleIndex = 1;
      rows.forEach(row => {
        const match = target === 'all' || row.dataset.serviceCategory === target;
        row.classList.toggle('hidden', !match);
        if (match) {
          const idxEl = row.querySelector('.service-index');
          if (idxEl) idxEl.textContent = String(visibleIndex).padStart(2, '0');
          visibleIndex++;
        }
      });
    });
  });
}

function createMap(id, lat, lng, zoom, options = {}) {
  const map = L.map(id, { ...options }).setView([lat, lng], zoom);
  L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
    attribution: '&copy; OpenStreetMap'
  }).addTo(map);
  return map;
}

function setOrderLocation(map, marker, lat, lng) {
  const point = L.latLng(lat, lng);
  if (marker) marker.setLatLng(point);
  else marker = L.marker(point, { draggable: true }).addTo(map);
  marker.on('dragend', event => {
    const position = event.target.getLatLng();
    document.getElementById('latitude').value = position.lat;
    document.getElementById('longitude').value = position.lng;
  });
  document.getElementById('latitude').value = lat;
  document.getElementById('longitude').value = lng;
  map.setView(point, 15);
  return marker;
}

function initPublicMaps() {
  const bangil = [-7.592958, 112.789999];
  const hero = createMap('hero-map', bangil[0], bangil[1], 13, {
    zoomControl: false,
    scrollWheelZoom: false,
    doubleClickZoom: false,
    boxZoom: false,
    keyboard: false,
    dragging: false,
    touchZoom: false
  });
  L.circle(bangil, { radius: 5000, color: '#0d6e52', weight: 1.5, fillColor: '#0d6e52', fillOpacity: 0.09 }).addTo(hero);
  L.marker(bangil).addTo(hero).bindPopup('Workshop & kantor pusat ServisinID - Bangil');

  // Letakkan hasil ekspor GeoJSON batas desa/kelurahan dari QGIS di
  // public/assets/geojson/desa-bangil.geojson (proyeksi/CRS disarankan EPSG:4326).
  fetch('/assets/geojson/desa-bangil.geojson')
    .then(response => (response.ok ? response.json() : null))
    .then(data => {
      if (!data) return;
      L.geoJSON(data, {
        style: {
          color: '#2e594d',
          weight: 1.2,
          fillColor: '#0d6e52',
          fillOpacity: 0.07
        },
        onEachFeature: (feature, layer) => {
          const properties = feature.properties || {};
          const name = properties.NAMOBJ || properties.DESA || properties.name;
          if (name) layer.bindTooltip(String(name), { sticky: true, direction: 'top' });
          layer.on('click', () => {
            const points = Array.isArray(window.servisinOrderLocations) ? window.servisinOrderLocations : [];
            const contained =
              typeof turf !== 'undefined'
                ? points.filter(point => {
                    if (point.longitude == null || point.latitude == null) return false;
                    const turfPoint = turf.point([Number(point.longitude), Number(point.latitude)]);
                    return turf.booleanPointInPolygon(turfPoint, feature);
                  })
                : [];
            const maintenanceCount = contained.filter(point => point.category === 'maintenance').length;
            const areaName = name ? String(name) : 'Wilayah tidak bernama';
            layer
              .bindPopup(
                '<strong>' +
                  areaName +
                  '</strong><br>' +
                  'Riwayat Servis: ' +
                  contained.length +
                  '<br>' +
                  'Riwayat Maintenance: ' +
                  maintenanceCount
              )
              .openPopup();
          });
        }
      }).addTo(hero);
    })
    .catch(() => {});

  const orderMap = createMap('order-map', bangil[0], bangil[1], 13);
  let marker = L.marker(bangil, { draggable: true }).addTo(orderMap);
  document.getElementById('latitude').value = bangil[0];
  document.getElementById('longitude').value = bangil[1];
  marker.on('dragend', event => {
    const position = event.target.getLatLng();
    document.getElementById('latitude').value = position.lat;
    document.getElementById('longitude').value = position.lng;
  });
  orderMap.on('click', event => {
    marker = setOrderLocation(orderMap, marker, event.latlng.lat, event.latlng.lng);
  });

  const detectLocation = () => {
    if (!navigator.geolocation) {
      orderMap.setView(bangil, 13);
      return;
    }
    navigator.geolocation.getCurrentPosition(
      position => {
        marker = setOrderLocation(orderMap, marker, position.coords.latitude, position.coords.longitude);
      },
      () => orderMap.setView(bangil, 13),
      { enableHighAccuracy: true, timeout: 10000, maximumAge: 300000 }
    );
  };
  detectLocation();
  document.getElementById('use-location')?.addEventListener('click', detectLocation);

  const select = document.getElementById('service-select');
  const estimateEl = document.getElementById('estimate-value');
  const estimateLegacy = document.getElementById('estimate');
  if (select) {
    select.addEventListener('change', () => {
      const opt = select.options[select.selectedIndex];
      const price = Number(opt.dataset.price || 0);
      const formatted = 'Rp ' + price.toLocaleString('id-ID');
      if (estimateEl) estimateEl.textContent = formatted;
      else if (estimateLegacy) estimateLegacy.textContent = 'Estimasi awal: ' + formatted;
    });
  }
}

document.addEventListener('DOMContentLoaded', () => {
  initNavToggle();
  initServiceFilter();
});
