// Sample dataset for interactive demonstration when toggling out of Placeholder Mode
const sampleRecords = [
  { id: 'R-101', campus: 'Main Campus', zone: 'Library', category: 'Drinkware', time: 'Afternoon (12PM–5PM)', term: 'Fall 2026', status: 'Matched / Pending', item: 'Tumbler • Library', score: '94% (High)' },
  { id: 'R-102', campus: 'Main Campus', zone: 'Classrooms', category: 'ID / Cards', time: 'Morning (8AM–12PM)', term: 'Fall 2026', status: 'Matched / Pending', item: 'Student ID • Room 204', score: '91% (High)' },
  { id: 'R-103', campus: 'North Campus', zone: 'Cafeteria', category: 'Accessories', time: 'Afternoon (12PM–5PM)', term: 'Fall 2026', status: 'Unclaimed', item: 'Umbrella • Cafeteria', score: '76% (Moderate)' },
  { id: 'R-104', campus: 'Engineering Quad', zone: 'Classrooms', category: 'Electronics', time: 'Evening (5PM–10PM)', term: 'Fall 2026', status: 'Claimed', item: 'USB-C Charger • Lab 3B', score: '88% (High)' },
  { id: 'R-105', campus: 'Main Campus', zone: 'Library', category: 'Electronics', time: 'Evening (5PM–10PM)', term: 'Spring 2026', status: 'Claimed', item: 'Wireless Earbuds • 3F Quiet Zone', score: '84% (High)' },
  { id: 'R-106', campus: 'North Campus', zone: 'Gym', category: 'Drinkware', time: 'Morning (8AM–12PM)', term: 'Spring 2026', status: 'Claimed', item: 'Hydro Flask • Locker Room', score: '79% (Moderate)' },
  { id: 'R-107', campus: 'Main Campus', zone: 'Classrooms', category: 'ID / Cards', time: 'Afternoon (12PM–5PM)', term: 'Fall 2026', status: 'Claimed', item: 'Access Keycard • Lecture Hall A', score: '95% (High)' },
  { id: 'R-108', campus: 'Engineering Quad', zone: 'Cafeteria', category: 'Accessories', time: 'Morning (8AM–12PM)', term: 'Spring 2026', status: 'Unclaimed', item: 'Denim Jacket • North Dining', score: '68% (Moderate)' }
];

let isPlaceholderMode = true;

// Initialize Zone Bar Chart
const zoneCtx = document.getElementById('zoneBarChart').getContext('2d');
const zoneBarChart = new Chart(zoneCtx, {
  type: 'bar',
  data: {
    labels: ['Library', 'Classrooms', 'Cafeteria', 'Gym'],
    datasets: [{
      data: [62, 78, 46, 31],
      backgroundColor: ['#1976d2', '#2e7d32', '#f57c00', '#8e24aa'],
      borderRadius: 2,
      barPercentage: 0.55,
      categoryPercentage: 0.75
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    plugins: {
      legend: { display: false },
      tooltip: { enabled: true }
    },
    scales: {
      x: {
        grid: { display: false },
        border: { display: false },
        ticks: {
          color: '#334155',
          font: { size: 12, family: 'Inter' }
        }
      },
      y: {
        display: false,
        beginAtZero: true,
        max: 90
      }
    }
  }
});

// Initialize Recovery Status Donut Chart
const statusCtx = document.getElementById('statusDonutChart').getContext('2d');
const statusDonutChart = new Chart(statusCtx, {
  type: 'doughnut',
  data: {
    labels: ['Claimed', 'Matched / Pending', 'Unclaimed'],
    datasets: [{
      data: [45, 34, 21],
      backgroundColor: ['#2e7d32', '#1976d2', '#f57c00'],
      borderWidth: 0,
      hoverOffset: 4
    }]
  },
  options: {
    responsive: true,
    maintainAspectRatio: false,
    cutout: '60%',
    rotation: 280,
    plugins: {
      legend: { display: false }
    }
  }
});

// DOM Elements
const toggleModeBtn = document.getElementById('toggleModeBtn');
const filters = ['campusFilter', 'zoneFilter', 'categoryFilter', 'timeFilter', 'termFilter'];

function renderDashboard() {
  if (isPlaceholderMode) {
    toggleModeBtn.textContent = 'Mode: Placeholder View';
    document.getElementById('kpiTotalReports').textContent = '—';
    document.getElementById('kpiRecoveryRate').textContent = '—';
    document.getElementById('kpiUnclaimed').textContent = '—';
    document.getElementById('kpiSmartMatches').textContent = '—';

    document.getElementById('zoneChartTitle').textContent = 'Loss Incidents by Campus Zone (Placeholder)';
    document.getElementById('statusChartTitle').textContent = 'Recovery Status Breakdown (Placeholder)';
    document.getElementById('queueTitle').textContent = 'Smart Item Matching Queue (Sample Layout)';

    zoneBarChart.data.datasets[0].data = [62, 78, 46, 31];
    zoneBarChart.options.scales.y.max = 90;
    zoneBarChart.update();

    statusDonutChart.data.datasets[0].data = [45, 34, 21];
    statusDonutChart.update();
    document.getElementById('donutCenterLabel').textContent = '100%';

    document.getElementById('matchingTableBody').innerHTML = `
      <tr>
        <td>M-01</td>
        <td>Tumbler • Library</td>
        <td>High (Placeholder)</td>
      </tr>
      <tr>
        <td>M-02</td>
        <td>Student ID • Room 204</td>
        <td>High (Placeholder)</td>
      </tr>
      <tr>
        <td>M-03</td>
        <td>Umbrella • Cafeteria</td>
        <td>Moderate (Placeholder)</td>
      </tr>
    `;
    return;
  }

  // Live Interactive Mode
  toggleModeBtn.textContent = 'Mode: Live Sample Data';
  const campusVal = document.getElementById('campusFilter').value;
  const zoneVal = document.getElementById('zoneFilter').value;
  const categoryVal = document.getElementById('categoryFilter').value;
  const timeVal = document.getElementById('timeFilter').value;
  const termVal = document.getElementById('termFilter').value;

  const filtered = sampleRecords.filter(r => {
    return (campusVal === 'all' || r.campus === campusVal) &&
           (zoneVal === 'all' || r.zone === zoneVal) &&
           (categoryVal === 'all' || r.category === categoryVal) &&
           (timeVal === 'all' || r.time === timeVal) &&
           (termVal === 'all' || r.term === termVal);
  });

  const total = filtered.length;
  const claimed = filtered.filter(r => r.status === 'Claimed').length;
  const matched = filtered.filter(r => r.status === 'Matched / Pending').length;
  const unclaimed = filtered.filter(r => r.status === 'Unclaimed').length;
  const rate = total > 0 ? Math.round((claimed / total) * 100) + '%' : '0%';

  document.getElementById('kpiTotalReports').textContent = total;
  document.getElementById('kpiRecoveryRate').textContent = rate;
  document.getElementById('kpiUnclaimed').textContent = unclaimed;
  document.getElementById('kpiSmartMatches').textContent = matched;

  document.getElementById('zoneChartTitle').textContent = 'Loss Incidents by Campus Zone';
  document.getElementById('statusChartTitle').textContent = 'Recovery Status Breakdown';
  document.getElementById('queueTitle').textContent = 'Smart Item Matching Queue';

  const zones = ['Library', 'Classrooms', 'Cafeteria', 'Gym'];
  const zoneCounts = zones.map(z => filtered.filter(r => r.zone === z).length);
  zoneBarChart.data.datasets[0].data = zoneCounts;
  zoneBarChart.options.scales.y.max = Math.max(...zoneCounts, 4) + 1;
  zoneBarChart.update();

  statusDonutChart.data.datasets[0].data = total > 0 ? [claimed, matched, unclaimed] : [1, 1, 1];
  statusDonutChart.update();
  document.getElementById('donutCenterLabel').textContent = total > 0 ? `${total} Items` : '0 Items';

  const tbody = document.getElementById('matchingTableBody');
  if (filtered.length === 0) {
    tbody.innerHTML = '<tr><td colspan="3">No records match the selected filters.</td></tr>';
  } else {
    tbody.innerHTML = filtered.slice(0, 4).map((item, idx) => `
      <tr>
        <td>M-0${idx + 1}</td>
        <td>${item.item}</td>
        <td>${item.score}</td>
      </tr>
    `).join('');
  }
}

toggleModeBtn.addEventListener('click', () => {
  isPlaceholderMode = !isPlaceholderMode;
  renderDashboard();
});

filters.forEach(id => {
  document.getElementById(id).addEventListener('change', () => {
    if (isPlaceholderMode) {
      isPlaceholderMode = false;
    }
    renderDashboard();
  });
});
