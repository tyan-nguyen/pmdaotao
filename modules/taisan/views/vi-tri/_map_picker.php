<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $mapId string */
/* @var $inputSelector string */
/* @var $initialCoords string|null */
/* @var $height int */
/* @var $onPickJs string|null */

$mapId = $mapId ?? 'map-picker-default';
$inputSelector = $inputSelector ?? '#toa-do-input';
$initialCoords = $initialCoords ?? '';
$height = $height ?? 320;
$onPickJs = $onPickJs ?? null;
?>

<div class="leaflet-picker-box border rounded p-2 bg-light" id="<?= Html::encode($mapId) ?>-box">
    <div class="d-flex flex-wrap justify-content-between align-items-center mb-2 gap-2">
        <small class="text-muted">
            <i class="fa fa-map-marker-alt text-danger me-1"></i>
            Nhấp chuột lên bản đồ hoặc kéo ghim để chọn tọa độ.
        </small>
        <div class="btn-group btn-group-sm">
            <button type="button" class="btn btn-outline-primary btn-gps-current" data-map-id="<?= Html::encode($mapId) ?>">
                <i class="fa fa-crosshairs me-1"></i> Vị trí hiện tại
            </button>
            <button type="button" class="btn btn-outline-danger btn-gps-clear" data-map-id="<?= Html::encode($mapId) ?>">
                <i class="fa fa-times me-1"></i> Xóa tọa độ
            </button>
        </div>
    </div>
    <div id="<?= Html::encode($mapId) ?>" style="height: <?= (int)$height ?>px; width: 100%; border-radius: 6px; border: 1px solid #cbd5e1; background: #e5e7eb;"></div>
</div>

<script>
    (function() {
        var mapId = <?= json_encode($mapId) ?>;
        var inputSel = <?= json_encode($inputSelector) ?>;
        var initCoords = <?= json_encode((string)$initialCoords) ?>;

        if (!document.getElementById('leaflet-css-cdn')) {
            var link = document.createElement('link');
            link.id = 'leaflet-css-cdn';
            link.rel = 'stylesheet';
            link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
            document.head.appendChild(link);
        }

        function ensureLeaflet(cb) {
            if (typeof L !== 'undefined') {
                cb();
                return;
            }
            var existing = document.getElementById('leaflet-js-cdn');
            if (existing) {
                existing.addEventListener('load', cb);
                return;
            }
            var script = document.createElement('script');
            script.id = 'leaflet-js-cdn';
            script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
            script.onload = cb;
            document.head.appendChild(script);
        }

        function parseCoords(str) {
            if (!str) return null;
            var parts = String(str).split(',');
            if (parts.length !== 2) return null;
            var lat = parseFloat(parts[0].trim());
            var lng = parseFloat(parts[1].trim());
            if (isNaN(lat) || isNaN(lng)) return null;
            return [lat, lng];
        }

        window.TaiSanMapInstances = window.TaiSanMapInstances || {};

        function initPickerMap() {
            var container = document.getElementById(mapId);
            if (!container) return;

            if (window.TaiSanMapInstances[mapId] && window.TaiSanMapInstances[mapId].map) {
                try {
                    window.TaiSanMapInstances[mapId].map.remove();
                } catch (e) {}
            }
            if (container._leaflet_id) {
                container._leaflet_id = null;
            }

            var currentVal = $(inputSel).val() || initCoords;
            var parsed = parseCoords(currentVal);
            var defaultLat = 9.934682;
            var defaultLng = 106.342656;
            var center = parsed || [defaultLat, defaultLng];

            var map = L.map(mapId).setView(center, parsed ? 16 : 14);

            var googleRoad = L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: '&copy; Google Maps'
            });
            var googleHybrid = L.tileLayer('https://{s}.google.com/vt/lyrs=y&x={x}&y={y}&z={z}', {
                maxZoom: 20,
                subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
                attribution: '&copy; Google Maps Vệ tinh'
            });
            var osmLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            });

            googleRoad.addTo(map);
            L.control.layers({
                "Google Bản đồ": googleRoad,
                "Google Vệ tinh": googleHybrid,
                "OpenStreetMap": osmLayer
            }, null, { position: 'topright' }).addTo(map);

            var marker = null;

            function setMarker(lat, lng, triggerCallback) {
                var coordStr = Number(lat).toFixed(6) + ', ' + Number(lng).toFixed(6);
                if (!marker) {
                    marker = L.marker([lat, lng], { draggable: true }).addTo(map);
                    marker.on('dragend', function(ev) {
                        var pos = ev.target.getLatLng();
                        setMarker(pos.lat, pos.lng, true);
                    });
                } else {
                    marker.setLatLng([lat, lng]);
                }
                marker.bindPopup('<strong>Tọa độ đã chọn:</strong><br>' + coordStr).openPopup();
                $(inputSel).val(coordStr).trigger('change');
                if (triggerCallback) {
                    <?php if ($onPickJs): ?>
                    (<?= $onPickJs ?>)(coordStr);
                    <?php endif; ?>
                }
            }

            if (parsed) {
                setMarker(parsed[0], parsed[1], false);
            }

            map.on('click', function(e) {
                setMarker(e.latlng.lat, e.latlng.lng, true);
            });

            window.TaiSanMapInstances[mapId] = {
                map: map,
                setMarker: setMarker,
                clearMarker: function() {
                    if (marker) {
                        map.removeLayer(marker);
                        marker = null;
                    }
                    $(inputSel).val('').trigger('change');
                },
                invalidate: function() {
                    map.invalidateSize();
                }
            };

            setTimeout(function() { map.invalidateSize(); }, 250);
            setTimeout(function() { map.invalidateSize(); }, 600);
        }

        ensureLeaflet(initPickerMap);

        $(document).off('shown.bs.modal.map_' + mapId).on('shown.bs.modal.map_' + mapId, function() {
            if (window.TaiSanMapInstances[mapId]) {
                setTimeout(function() { window.TaiSanMapInstances[mapId].invalidate(); }, 150);
            }
        });

        $(document).off('click.gpsCur_' + mapId, '.btn-gps-current[data-map-id="' + mapId + '"]')
            .on('click.gpsCur_' + mapId, '.btn-gps-current[data-map-id="' + mapId + '"]', function() {
                if (!navigator.geolocation) {
                    alert('Trình duyệt không hỗ trợ định vị GPS.');
                    return;
                }
                navigator.geolocation.getCurrentPosition(function(pos) {
                    var inst = window.TaiSanMapInstances[mapId];
                    if (inst) {
                        inst.setMarker(pos.coords.latitude, pos.coords.longitude, true);
                        inst.map.setView([pos.coords.latitude, pos.coords.longitude], 17);
                    }
                }, function(err) {
                    alert('Không thể lấy vị trí hiện tại: ' + err.message);
                });
            });

        $(document).off('click.gpsClr_' + mapId, '.btn-gps-clear[data-map-id="' + mapId + '"]')
            .on('click.gpsClr_' + mapId, '.btn-gps-clear[data-map-id="' + mapId + '"]', function() {
                var inst = window.TaiSanMapInstances[mapId];
                if (inst) {
                    inst.clearMarker();
                } else {
                    $(inputSel).val('');
                }
            });
    })();
</script>
