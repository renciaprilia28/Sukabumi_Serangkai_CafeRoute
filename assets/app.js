
document.addEventListener('DOMContentLoaded', () => {

    // MENGAMBIL ELEMENT PETA
    const el = document.getElementById('routeMap');

    // MEMERIKSA ELEMENT DAN LEAFLET
    if (!el || !window.L) return;

    // MENGAMBIL DATA TITIK RUTE
    const pts = window.routePoints || [];

    // MEMERIKSA DATA TITIK
    if (!pts.length) return;

    // MEMBUAT PETA
    const map = L.map('routeMap').setView(
        [pts[0].lat, pts[0].lng],
        13
    );

    // MENAMBAHKAN TILE LAYER OPENSTREETMAP
    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(map);

    // MENYIAPKAN KOORDINAT RUTE
    const latlngs = [];

    // MENAMBAHKAN MARKER SETIAP TITIK
    pts.forEach((p, i) => {

        const ll = [
            Number(p.lat),
            Number(p.lng)
        ];

        latlngs.push(ll);

        L.marker(ll)
            .addTo(map)
            .bindPopup(
                (
                    i === 0
                        ? 'Titik awal: '
                        : 'Destinasi ' + i + ': '
                ) + p.name
            );

    });

    // MEMBUAT GARIS PENGHUBUNG RUTE
    if (latlngs.length > 1) {

        L.polyline(
            latlngs,
            {
                color: '#b66b43',
                weight: 4,
                dashArray: '8 8'
            }
        ).addTo(map);

    }

    // MENYESUAIKAN ZOOM DENGAN SEMUA TITIK
    map.fitBounds(
        latlngs,
        {
            padding: [30, 30]
        }
    );

});
