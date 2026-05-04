/* Dashboard Charts — initialized after DOM ready */
function initCharts(abs, proj, exp, dept) {
  const M = '#7B1D2F', MID = '#8E233A', LIGHT = '#B85572';

  /* 1. Absensi Bar */
  new Chart(document.getElementById('chartAbs'), {
    type: 'bar',
    data: {
      labels: abs.map(r => r.bulan),
      datasets: [
        { label: 'Hadir', data: abs.map(r => r.hadir), backgroundColor: '#10B981', borderRadius: 4 },
        { label: 'Izin',  data: abs.map(r => r.izin),  backgroundColor: '#F59E0B', borderRadius: 4 },
        { label: 'Alpha', data: abs.map(r => r.alpha), backgroundColor: '#EF4444', borderRadius: 4 }
      ]
    },
    options: { responsive: true, maintainAspectRatio: false, plugins: { legend: { position: 'bottom' } }, scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#F5ECE2' } } } }
  });

  /* 2. Project Donut */
  const colorMap = { Planning: '#3B82F6', Ongoing: '#F59E0B', Finished: '#10B981', Overdue: '#EF4444' };
  const total = proj.reduce((s, r) => s + parseInt(r.total), 0);
  new Chart(document.getElementById('chartProj'), {
    type: 'doughnut',
    data: {
      labels: proj.map(r => r.status),
      datasets: [{ data: proj.map(r => r.total), backgroundColor: proj.map(r => colorMap[r.status] || '#9CA3AF'), borderWidth: 0, hoverOffset: 8 }]
    },
    options: {
      responsive: true, maintainAspectRatio: false, cutout: '65%',
      plugins: {
        legend: { position: 'bottom' },
        tooltip: { callbacks: { label: ctx => ` ${ctx.label}: ${ctx.raw} (${Math.round(ctx.raw/total*100)}%)` } }
      }
    },
    plugins: [{
      id: 'center', beforeDraw(c) {
        const { width: w, height: h, ctx: x } = c;
        x.save(); x.font = 'bold 28px Plus Jakarta Sans'; x.fillStyle = M;
        x.textAlign = 'center'; x.textBaseline = 'middle';
        x.fillText(total, w/2, h/2 - 10);
        x.font = '12px Plus Jakarta Sans'; x.fillStyle = '#9A7060';
        x.fillText('Total Project', w/2, h/2 + 16); x.restore();
      }
    }]
  });

  /* 3. Pengeluaran Line */
  new Chart(document.getElementById('chartExp'), {
    type: 'line',
    data: {
      labels: exp.map(r => r.bulan),
      datasets: [{
        label: 'Pengeluaran', data: exp.map(r => r.total),
        borderColor: M, backgroundColor: 'rgba(123,29,47,0.08)',
        fill: true, tension: 0.4, pointBackgroundColor: M, pointRadius: 5
      }]
    },
    options: {
      responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false }, tooltip: { callbacks: { label: ctx => ' Rp ' + parseInt(ctx.raw).toLocaleString('id-ID') } } },
      scales: { x: { grid: { display: false } }, y: { beginAtZero: true, grid: { color: '#F5ECE2' }, ticks: { callback: v => 'Rp ' + (v/1e6).toFixed(1) + 'jt' } } }
    }
  });

  /* 4. Dept Horizontal Bar */
  new Chart(document.getElementById('chartDept'), {
    type: 'bar',
    data: {
      labels: dept.map(r => r.dept_name),
      datasets: [{ label: 'Karyawan', data: dept.map(r => r.total), backgroundColor: dept.map((_, i) => `hsl(${350 - i * 8},60%,${38 + i * 3}%)`) , borderRadius: 4 }]
    },
    options: {
      indexAxis: 'y', responsive: true, maintainAspectRatio: false,
      plugins: { legend: { display: false } },
      scales: { x: { beginAtZero: true, grid: { color: '#F5ECE2' } }, y: { grid: { display: false } } }
    }
  });
}
