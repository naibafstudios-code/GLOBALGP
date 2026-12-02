/**
 * POWERCode Admin - Analytics Interactive Charts Engine
 * Vanilla JS - Pure SVG Rendering - Dynamic CSS Variable Theming
 *
 * @package POWERCode_Admin
 * @version 3.0.0
 */

document.addEventListener('DOMContentLoaded', function() {
  'use strict';

  var chartSvg = document.getElementById('analytics-svg-chart');
  var tooltip  = document.getElementById('analytics-chart-tooltip');
  if (!chartSvg) return;

  var currentTimeline = window.powerCodeInitialTimeline || [];

  // Obtener colores dinámicos desde las variables CSS del Admin Theme
  function getThemeColors() {
    var style = getComputedStyle(document.documentElement);
    var primary = style.getPropertyValue('--pc-color-primary').trim() || '#6366f1';
    var accent  = style.getPropertyValue('--pc-color-accent').trim() || '#818cf8';
    var border  = style.getPropertyValue('--pc-border-default').trim() || '#e2e8f0';
    var text    = style.getPropertyValue('--pc-text-muted').trim() || '#64748b';
    return { primary: primary, accent: accent, border: border, text: text };
  }

  // Renderizador SVG matemático de curvas suaves (Catmull-Rom / Bézier)
  function renderChart(timeline) {
    if (!chartSvg || !timeline || timeline.length === 0) return;

    var colors = getThemeColors();
    var width  = 900;
    var height = 280;
    var padding = { top: 30, right: 30, bottom: 40, left: 40 };

    var drawWidth  = width - padding.left - padding.right;
    var drawHeight = height - padding.top - padding.bottom;

    // Calcular valores máximos
    var maxVal = 10;
    timeline.forEach(function(d) {
      if (d.pageviews > maxVal) maxVal = d.pageviews;
      if (d.visitors > maxVal) maxVal = d.visitors;
    });
    maxVal = Math.ceil(maxVal * 1.15); // Espacio superior de holgura

    var n = timeline.length;
    var stepX = n > 1 ? drawWidth / (n - 1) : drawWidth;

    var pointsViews = [];
    var pointsVisitors = [];

    timeline.forEach(function(d, i) {
      var x = padding.left + (n === 1 ? drawWidth / 2 : i * stepX);
      var yViews = padding.top + drawHeight - ((d.pageviews / maxVal) * drawHeight);
      var yVis   = padding.top + drawHeight - ((d.visitors / maxVal) * drawHeight);

      pointsViews.push({ x: x, y: yViews, data: d });
      pointsVisitors.push({ x: x, y: yVis, data: d });
    });

    // Generar ruta suavizada SVG
    function createSmoothPath(pts) {
      if (pts.length === 0) return '';
      if (pts.length === 1) return 'M ' + pts[0].x + ' ' + pts[0].y;

      var d = 'M ' + pts[0].x + ' ' + pts[0].y;
      for (var i = 0; i < pts.length - 1; i++) {
        var p0 = pts[i === 0 ? 0 : i - 1];
        var p1 = pts[i];
        var p2 = pts[i + 1];
        var p3 = pts[i + 2] ? pts[i + 2] : p2;

        var cp1x = p1.x + (p2.x - p0.x) / 6;
        var cp1y = p1.y + (p2.y - p0.y) / 6;
        var cp2x = p2.x - (p3.x - p1.x) / 6;
        var cp2y = p2.y - (p3.y - p1.y) / 6;

        d += ' C ' + cp1x + ' ' + cp1y + ', ' + cp2x + ' ' + cp2y + ', ' + p2.x + ' ' + p2.y;
      }
      return d;
    }

    var pathViews = createSmoothPath(pointsViews);
    var pathVisitors = createSmoothPath(pointsVisitors);

    // Ruta de relleno con degradado para Pageviews
    var areaViews = pathViews + ' L ' + pointsViews[pointsViews.length - 1].x + ' ' + (padding.top + drawHeight) +
                    ' L ' + pointsViews[0].x + ' ' + (padding.top + drawHeight) + ' Z';

    // Construcción del contenido SVG
    var svgHTML = '';

    // Definición de degradados
    svgHTML += '<defs>';
    svgHTML += '  <linearGradient id="viewsGradient" x1="0" y1="0" x2="0" y2="1">';
    svgHTML += '    <stop offset="0%" stop-color="' + colors.primary + '" stop-opacity="0.32" />';
    svgHTML += '    <stop offset="100%" stop-color="' + colors.primary + '" stop-opacity="0.0" />';
    svgHTML += '  </linearGradient>';
    svgHTML += '</defs>';

    // Líneas de cuadrícula horizontales
    var gridSteps = 4;
    for (var g = 0; g <= gridSteps; g++) {
      var gy = padding.top + (drawHeight / gridSteps) * g;
      var gVal = Math.round(maxVal - (maxVal / gridSteps) * g);
      svgHTML += '<line x1="' + padding.left + '" y1="' + gy + '" x2="' + (width - padding.right) + '" y2="' + gy + '" stroke="' + colors.border + '" stroke-dasharray="4,4" opacity="0.6" />';
      svgHTML += '<text x="' + (padding.left - 8) + '" y="' + (gy + 4) + '" fill="' + colors.text + '" font-size="10" text-anchor="end" font-family="sans-serif">' + gVal + '</text>';
    }

    // Etiquetas de fechas eje X
    pointsViews.forEach(function(pt, idx) {
      if (n <= 10 || idx % Math.ceil(n / 7) === 0 || idx === n - 1) {
        svgHTML += '<text x="' + pt.x + '" y="' + (height - 14) + '" fill="' + colors.text + '" font-size="10.5" text-anchor="middle" font-family="sans-serif">' + pt.data.label + '</text>';
      }
    });

    // Área con gradiente
    svgHTML += '<path d="' + areaViews + '" fill="url(#viewsGradient)" />';

    // Línea de Páginas Vistas
    svgHTML += '<path d="' + pathViews + '" fill="none" stroke="' + colors.primary + '" stroke-width="3" stroke-linecap="round" stroke-linejoin="round" />';

    // Línea de Visitantes Únicos
    svgHTML += '<path d="' + pathVisitors + '" fill="none" stroke="' + colors.accent + '" stroke-width="2.5" stroke-dasharray="5,5" stroke-linecap="round" />';

    // Puntos interactivos
    pointsViews.forEach(function(pt, idx) {
      svgHTML += '<circle class="chart-point" data-index="' + idx + '" cx="' + pt.x + '" cy="' + pt.y + '" r="5" fill="' + colors.primary + '" stroke="#ffffff" stroke-width="2" style="cursor:pointer; transition:r 0.15s ease;" />';
    });

    chartSvg.innerHTML = svgHTML;

    // Vincular Tooltips interactivos
    var circles = chartSvg.querySelectorAll('.chart-point');
    circles.forEach(function(c) {
      c.addEventListener('mouseenter', function(e) {
        c.setAttribute('r', '7');
        var idx = parseInt(c.getAttribute('data-index'), 10);
        var item = timeline[idx];
        if (!item || !tooltip) return;

        tooltip.innerHTML = '<div style="font-weight:700; margin-bottom:4px; border-bottom:1px solid rgba(0,0,0,0.08); padding-bottom:3px;">' + item.date + '</div>' +
                            '<div style="color:' + colors.primary + '; font-weight:600;"><i class="fa-solid fa-eye"></i> Páginas vistas: ' + item.pageviews + '</div>' +
                            '<div style="color:' + colors.accent + '; font-weight:600;"><i class="fa-solid fa-user"></i> Visitantes únicos: ' + item.visitors + '</div>';

        var svgRect = chartSvg.getBoundingClientRect();
        var cx = parseFloat(c.getAttribute('cx'));
        var cy = parseFloat(c.getAttribute('cy'));

        var posX = (cx / 900) * svgRect.width;
        var posY = (cy / 280) * svgRect.height;

        tooltip.style.left = posX + 'px';
        tooltip.style.top  = posY + 'px';
        tooltip.style.opacity = '1';
      });

      c.addEventListener('mouseleave', function() {
        c.setAttribute('r', '5');
        if (tooltip) tooltip.style.opacity = '0';
      });
    });
  }

  // Renderizado inicial
  renderChart(currentTimeline);

  // 2. Conmutador de Rangos (Hoy / 7 días / 30 días)
  var rangeBtns = document.querySelectorAll('.analytics-range-btn');
  rangeBtns.forEach(function(btn) {
    btn.addEventListener('click', function() {
      var days = btn.getAttribute('data-days');
      if (!days || !window.powerCodeAnalyticsData) return;

      rangeBtns.forEach(function(b) { b.classList.remove('active'); });
      btn.classList.add('active');

      var fd = new FormData();
      fd.append('action', 'powercode_analytics_data');
      fd.append('days', days);
      fd.append('nonce', window.powerCodeAnalyticsData.nonce);

      fetch(window.powerCodeAnalyticsData.ajaxUrl, { method: 'POST', body: fd })
        .then(function(res) { return res.json(); })
        .then(function(res) {
          if (res.success && res.data) {
            updateDashboard(res.data);
          }
        })
        .catch(function(err) {
          console.warn('Analytics fetch error:', err);
        });
    });
  });

  // Actualización dinámica de todos los componentes visuales
  function updateDashboard(data) {
    // 1. KPI Cards
    if (data.summary) {
      var elVis = document.getElementById('kpi-unique-visitors');
      var elViews = document.getElementById('kpi-total-views');
      var elTop = document.getElementById('kpi-top-page');
      var elTopV = document.getElementById('kpi-top-page-views');
      var elAvg = document.getElementById('kpi-avg-views');

      if (elVis) elVis.textContent = data.summary.unique_visitors.toLocaleString();
      if (elViews) elViews.textContent = data.summary.total_views.toLocaleString();
      if (elTop) {
        elTop.textContent = data.summary.top_page;
        elTop.setAttribute('title', data.summary.top_page);
      }
      if (elTopV) elTopV.textContent = data.summary.top_page_views.toLocaleString() + ' visitas registradas';
      if (elAvg) elAvg.textContent = data.summary.avg_views;
    }

    // 2. Gráfica
    if (data.timeline) {
      renderChart(data.timeline);
    }

    // 3. Tabla de Top Páginas
    var tbody = document.querySelector('#analytics-top-pages-table tbody');
    if (tbody && data.top_pages) {
      if (data.top_pages.length === 0) {
        tbody.innerHTML = '<tr><td colspan="4" style="text-align:center; padding:32px; color:var(--pc-text-muted);">Sin visitas en este período.</td></tr>';
      } else {
        var html = '';
        data.top_pages.forEach(function(p, i) {
          html += '<tr>';
          html += '  <td class="rank-col">' + (i + 1) + '</td>';
          html += '  <td class="title-col">';
          html += '    <a href="' + p.url + '" target="_blank" class="page-link" title="' + p.page_title + '">' + p.page_title + '</a>';
          html += '    <span class="type-badge">' + (p.post_type || 'PAGE').toUpperCase() + '</span>';
          html += '  </td>';
          html += '  <td class="views-col">' + p.views.toLocaleString() + '</td>';
          html += '  <td class="bar-col">';
          html += '    <div class="analytics-progress-track">';
          html += '      <div class="analytics-progress-bar" style="width:' + p.percentage + '%;"></div>';
          html += '    </div>';
          html += '    <span class="progress-label">' + p.percentage + '%</span>';
          html += '  </td>';
          html += '</tr>';
        });
        tbody.innerHTML = html;
      }
    }

    // 4. Referrers
    var refWrap = document.getElementById('analytics-referrers-list');
    if (refWrap && data.referrers) {
      if (data.referrers.length === 0) {
        refWrap.innerHTML = '<p style="font-size:13px; color:var(--pc-text-muted); margin:12px 0;">Todo el tráfico en este período es directo.</p>';
      } else {
        var refHtml = '';
        data.referrers.forEach(function(r) {
          refHtml += '<div class="referrer-item">';
          refHtml += '  <span class="referrer-name"><i class="fa-solid fa-arrow-right-to-bracket" style="color:var(--pc-color-primary); margin-right:8px;"></i>' + r.referrer_domain + '</span>';
          refHtml += '  <span class="referrer-badge">' + parseInt(r.views, 10).toLocaleString() + ' vistas</span>';
          refHtml += '</div>';
        });
        refWrap.innerHTML = refHtml;
      }
    }

    // 5. Dispositivos
    var devWrap = document.getElementById('analytics-devices-wrap');
    if (devWrap && data.devices) {
      var devLabels = {
        desktop: { name: 'Computadoras de Escritorio', icon: 'fa-desktop' },
        mobile:  { name: 'Teléfonos Móviles', icon: 'fa-mobile-screen' },
        tablet:  { name: 'Tablets', icon: 'fa-tablet-screen-button' }
      };

      var devHtml = '';
      ['desktop', 'mobile', 'tablet'].forEach(function(k) {
        var d = data.devices[k] || { count: 0, percentage: 0 };
        var info = devLabels[k];
        devHtml += '<div class="device-row">';
        devHtml += '  <div class="device-info"><i class="fa-solid ' + info.icon + '"></i><span>' + info.name + '</span></div>';
        devHtml += '  <div class="device-stats"><span class="device-count">' + d.count.toLocaleString() + ' (' + d.percentage + '%)</span></div>';
        devHtml += '  <div class="analytics-progress-track" style="grid-column:1 / -1; margin-top:4px;">';
        devHtml += '    <div class="analytics-progress-bar" style="width:' + d.percentage + '%;"></div>';
        devHtml += '  </div>';
        devHtml += '</div>';
      });
      devWrap.innerHTML = devHtml;
    }
  }

});
