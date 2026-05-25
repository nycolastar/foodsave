document.addEventListener('DOMContentLoaded', () => {
    const mapData = document.getElementById('mapData');

    if (!mapData || typeof L === 'undefined') {
        return;
    }

    const foods = JSON.parse(mapData.dataset.foods || '[]');
    const isOng = mapData.dataset.isOng === '1';
    const markersByAddress = {};
    const foodGroups = groupFoodsByAddress(foods);

    const map = L.map('map').setView([-23.55052, -46.633308], 13);

    L.tileLayer(
        'https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png',
        {
            attribution: '&copy; OpenStreetMap'
        }
    ).addTo(map);

    if (navigator.geolocation) {
        navigator.geolocation.getCurrentPosition(pos => {
            const lat = pos.coords.latitude;
            const lng = pos.coords.longitude;

            map.setView([lat, lng], 14);

            const userIcon = L.divIcon({
                className: '',
                html: `<div class="user-dot"></div>`,
                iconSize: [18, 18],
                iconAnchor: [9, 9]
            });

            L.marker([lat, lng], { icon: userIcon })
                .addTo(map)
                .bindPopup('Voce esta aqui');
        });
    }

    document.getElementById('counter').textContent =
        foods.length +
        (foods.length === 1
            ? ' alimento disponivel'
            : ' alimentos disponiveis');

    document.getElementById('locationsCount').textContent = foodGroups.length;

    document.getElementById('closePanelBtn').addEventListener('click', closePanel);

    loadFoodMarkers();

    function openPanel(group) {
        document.getElementById('panelName').textContent = group.restaurant;
        document.getElementById('panelAddr').textContent = group.address;
        document.getElementById('panelFoodList').innerHTML = group.items.map(renderPanelFood).join('');
        document.getElementById('sidePanel').classList.add('open');
    }

    function closePanel() {
        document.getElementById('sidePanel').classList.remove('open');
    }

    async function geocodeAddress(address) {
        const query = encodeURIComponent(address);
        const response = await fetch(
            `https://nominatim.openstreetmap.org/search?q=${query}&format=json&limit=1`
        );
        const data = await response.json();

        if (!data.length) {
            return null;
        }

        return {
            lat: parseFloat(data[0].lat),
            lng: parseFloat(data[0].lon)
        };
    }

    async function geocodeCep(cep) {
        const cleanCep = String(cep || '').replace(/\D/g, '');

        if (cleanCep.length !== 8) {
            return null;
        }

        const response = await fetch(`https://viacep.com.br/ws/${cleanCep}/json/`);
        const data = await response.json();

        if (data.erro || !data.localidade || !data.uf) {
            return null;
        }

        return geocodeAddress(`${data.logradouro || ''}, ${data.localidade}, ${data.uf}, Brasil`);
    }

    function createMarker(group) {
        const icon = L.divIcon({
            className: '',
            html: `
                <div class="pin-wrap">
                    <div class="pin-body">
                        <span class="material-symbols-outlined">restaurant</span>
                        ${group.items.length > 1 ? `<em>${group.items.length}</em>` : ''}
                    </div>
                    <div class="pin-tail"></div>
                </div>
            `,
            iconSize: [42, 54],
            iconAnchor: [21, 54]
        });

        const marker = L.marker([group.lat, group.lng], { icon }).addTo(map);
        marker.bindPopup(`<strong>${escapeHtml(group.restaurant)}</strong><br>${group.items.length} alimento(s) disponivel(is)`);
        marker.on('click', () => openPanel(group));
        markersByAddress[group.key] = marker;
    }

    function renderLocationsList() {
        const list = document.getElementById('locationsList');

        if (!foodGroups.length) {
            list.innerHTML = '<p class="map-empty">Nenhum alimento disponivel.</p>';
            return;
        }

        list.innerHTML = foodGroups.map(group => `
            <button class="map-location-item" type="button" data-key="${escapeHtml(group.key)}">
                <strong>${escapeHtml(group.restaurant)}</strong>
                <span>${group.items.length} alimento(s) disponivel(is)</span>
                <small>${escapeHtml(group.address)}</small>
            </button>
        `).join('');

        list.querySelectorAll('.map-location-item').forEach(button => {
            button.addEventListener('click', () => {
                const group = foodGroups.find(item => item.key === button.dataset.key);
                const marker = markersByAddress[button.dataset.key];

                if (group && group.lat && group.lng) {
                    map.setView([group.lat, group.lng], 16);
                }

                if (marker) {
                    marker.openPopup();
                }

                if (group) {
                    openPanel(group);
                }
            });
        });
    }

    async function loadFoodMarkers() {
        renderLocationsList();

        const bounds = [];

        for (const group of foodGroups) {
            try {
                let coords = await geocodeAddress(group.searchAddress);

                if (!coords) {
                    await delay(450);
                    coords = await geocodeCep(group.cep);
                }

                if (!coords) {
                    coords = getCityFallback(group, bounds.length);
                }

                if (!coords) {
                    continue;
                }

                group.lat = coords.lat;
                group.lng = coords.lng;
                bounds.push([group.lat, group.lng]);
                createMarker(group);
                await delay(450);
            } catch (error) {
                console.log(error);
            }
        }

        if (bounds.length) {
            map.fitBounds(bounds, { padding: [60, 60], maxZoom: 15 });
        }
    }

    function escapeHtml(value) {
        return String(value)
            .replace(/&/g, '&amp;')
            .replace(/</g, '&lt;')
            .replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;')
            .replace(/'/g, '&#039;');
    }

    function groupFoodsByAddress(items) {
        const groups = {};

        items.forEach(food => {
            const key = food.restaurant + '|' + food.address;

            if (!groups[key]) {
                groups[key] = {
                    key,
                    restaurant: food.restaurant,
                    address: food.address,
                    searchAddress: food.searchAddress,
                    cep: food.cep,
                    cidade: food.cidade,
                    uf: food.uf,
                    items: []
                };
            }

            groups[key].items.push(food);
        });

        return Object.values(groups);
    }

    function renderPanelFood(food) {
        return `
            <div class="food-item panel-food-card">
                <div class="food-emoji">
                    <span class="material-symbols-outlined">restaurant</span>
                </div>

                <div class="panel-food-content">
                    <div class="food-name">${escapeHtml(food.name)}</div>
                    <div class="food-info">${escapeHtml(String(food.qty))} unidade(s) - retirar ate ${escapeHtml(food.deadline)}</div>

                    ${isOng ? `
                        <form method="POST" action="functions.php" class="panel-schedule-form">
                            <input type="hidden" name="action" value="agendarColeta">
                            <input type="hidden" name="alimento_id" value="${escapeHtml(String(food.id))}">
                            <button class="btn-agendar" type="submit">Agendar coleta</button>
                        </form>
                    ` : ''}
                </div>
            </div>
        `;
    }

    function getCityFallback(group, index) {
        const cityKey = normalizeText(group.cidade);
        const fallback = {
            'sorocaba': [-23.5017, -47.4581],
            'cerquilho': [-23.1665, -47.7436],
            'pilar do sul': [-23.8136, -47.7161],
            'votorantim': [-23.5467, -47.4378]
        }[cityKey];

        if (!fallback) {
            return null;
        }

        const offset = ((index % 6) - 2.5) * 0.006;

        return {
            lat: fallback[0] + offset,
            lng: fallback[1] - offset
        };
    }

    function normalizeText(value) {
        return String(value || '')
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .toLowerCase()
            .trim();
    }

    function delay(ms) {
        return new Promise(resolve => setTimeout(resolve, ms));
    }
});
