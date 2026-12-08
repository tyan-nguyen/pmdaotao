<?php

use yii\helpers\Html;

/* @var $this yii\web\View */
/* @var $model app\modules\taisan\models\TaiSan */

$coords = $model->getToaDoCoords();
$hasCoords = $coords !== null;
$lat = $hasCoords ? $coords['lat'] : 9.934682;
$lng = $hasCoords ? $coords['lng'] : 106.342656;
$tenViTri = $model->getTenViTriHienThi() ?: 'Chưa xác định';
$mapDomId = 'map-tai-san-google-' . (int)$model->id;
?>

<style>
    .tai-san-ban-do-vi-tri .leaflet-popup-content {
        width: auto !important;
        min-width: 220px;
        max-width: 340px;
        margin: 12px 26px 12px 14px;
        word-wrap: break-word;
        overflow-wrap: break-word;
    }
</style>

<div class="tai-san-ban-do-vi-tri">
    <div class="alert alert-light border d-flex flex-wrap justify-content-between align-items-center py-2 px-3 mb-2 gap-2">
        <div>
            <div class="fw-bold text-primary">
                <i class="fa fa-cube me-1"></i>
                <?= Html::encode($model->ma_tai_san ? ($model->ma_tai_san . ' - ' . $model->ten_tai_san) : $model->ten_tai_san) ?>
            </div>
            <div class="small text-muted">
                <strong>Vị trí:</strong> <?= Html::encode($tenViTri) ?>
                <?php if ($hasCoords): ?>
                    &nbsp;|&nbsp; <strong>Tọa độ:</strong> <code><?= Html::encode($coords['raw']) ?></code>
                <?php endif; ?>
            </div>
        </div>
        <?php if ($hasCoords): ?>
            <a href="https://www.google.com/maps?q=<?= urlencode($coords['lat'] . ',' . $coords['lng']) ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-sm btn-outline-success">
                <i class="fa fa-external-link-alt me-1"></i> Mở trên Google Maps
            </a>
        <?php endif; ?>
    </div>

    <?php if (!$hasCoords): ?>
        <div class="alert alert-warning py-2 mb-2">
            <i class="fa fa-exclamation-triangle me-1"></i>
            Tài sản / vị trí này chưa được cập nhật tọa độ GPS. Bản đồ đang hiển thị khu vực mặc định.
        </div>
    <?php endif; ?>

    <div id="<?= Html::encode($mapDomId) ?>" style="height: 460px; width: 100%; border-radius: 8px; border: 1px solid #cbd5e1; background: #e5e7eb;"></div>
</div>

<script>
    (function() {
        var mapId = <?= json_encode($mapDomId) ?>;
        var lat = <?= json_encode($lat) ?>;
        var lng = <?= json_encode($lng) ?>;
        var hasCoords = <?= json_encode($hasCoords) ?>;
        var popupTitle = <?= json_encode($model->ten_tai_san) ?>;
        var popupViTri = <?= json_encode($tenViTri) ?>;
        var popupCoord = <?= json_encode($hasCoords ? $coords['raw'] : 'Chưa có tọa độ') ?>;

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

        function renderGoogleMapPopup() {
            var el = document.getElementById(mapId);
            if (!el) return;

            if (el._leafletMapInstance) {
                try { el._leafletMapInstance.remove(); } catch (e) {}
            }
            if (el._leaflet_id) {
                el._leaflet_id = null;
            }

            var map = L.map(mapId).setView([lat, lng], hasCoords ? 17 : 14);
            el._leafletMapInstance = map;

            // Bản đồ nền Google Maps (Road & Hybrid Vệ tinh) + OpenStreetMap dự phòng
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
            if (hasCoords) {
                marker = L.marker([lat, lng]).addTo(map);
                var safeHtml = '<div style="min-width:210px; max-width:320px;">' +
                    '<div class="fw-bold text-primary mb-1">' + $('<div>').text(popupTitle).html() + '</div>' +
                    '<div class="small"><strong>Vị trí:</strong> ' + $('<div>').text(popupViTri).html() + '</div>' +
                    '<div class="small text-muted"><strong>Tọa độ:</strong> ' + $('<div>').text(popupCoord).html() + '</div>' +
                    '</div>';
                marker.bindPopup(safeHtml, {
                    minWidth: 230,
                    maxWidth: 350,
                    autoPan: true
                });
            }

            function fixSize() {
                if (map) {
                    map.invalidateSize();
                    map.setView([lat, lng], hasCoords ? 17 : 14);
                    if (marker) {
                        marker.openPopup();
                        var p = marker.getPopup();
                        if (p) {
                            p.update();
                        }
                    }
                }
            }
            setTimeout(fixSize, 250);
            setTimeout(fixSize, 600);
            $('#ajaxCrudModal2, #ajaxCrudModal').one('shown.bs.modal', fixSize);
        }

        ensureLeaflet(renderGoogleMapPopup);
    })();
</script>
