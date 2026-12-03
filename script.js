document.addEventListener("DOMContentLoaded", () => {
  // Bar Chart: Loss Incidents by Campus Zone (Placeholder)
  const barCtx = document.getElementById("zoneBarChart").getContext("2d");
  const zoneBarChart = new Chart(barCtx, {
    type: "bar",
    data: {
      labels: ["Library", "Classrooms", "Cafeteria", "Gym"],
      datasets: [
        {
          data: [78, 96, 58, 39],
          backgroundColor: ["#1e88e5", "#2e7d32", "#fb8c00", "#8e24aa"],
          borderRadius: 2,
          barPercentage: 0.52,
          categoryPercentage: 0.85,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: (ctx) => `Incidents: ${ctx.parsed.y} (Placeholder)`,
          },
        },
      },
      scales: {
        x: {
          grid: { display: false, drawBorder: false },
          border: { display: false },
          ticks: {
            color: "#344054",
            font: { family: "Inter", size: 12 },
          },
        },
        y: {
          display: false,
          beginAtZero: true,
          max: 110,
        },
      },
    },
  });

  // Donut Chart: Recovery Status Breakdown (Placeholder)
  const donutCtx = document.getElementById("statusDonutChart").getContext("2d");
  const statusDonutChart = new Chart(donutCtx, {
    type: "doughnut",
    data: {
      labels: ["Claimed", "Matched / Pending", "Unclaimed"],
      datasets: [
        {
          data: [44, 34, 22],
          backgroundColor: ["#2e7d32", "#1e88e5", "#fb8c00"],
          borderWidth: 0,
          hoverOffset: 4,
        },
      ],
    },
    options: {
      responsive: true,
      maintainAspectRatio: false,
      cutout: "60%",
      plugins: {
        legend: { display: false },
        tooltip: {
          callbacks: {
            label: (ctx) => `${ctx.label}: ${ctx.parsed}%`,
          },
        },
      },
    },
  });

  // Optional Interactive Filter Simulation (keeps placeholder "—" on "all" just like mockup)
  const filterSelects = document.querySelectorAll(".filters select");
  const kpiTotal = document.getElementById("kpi-total");
  const kpiRecovery = document.getElementById("kpi-recovery");
  const kpiUnclaimed = document.getElementById("kpi-unclaimed");
  const kpiMatches = document.getElementById("kpi-matches");

  function updateDashboardState() {
    const anyFiltered = Array.from(filterSelects).some((sel) => sel.value !== "all");

    if (!anyFiltered) {
      // Exact initial placeholder state matching the mockup
      kpiTotal.textContent = "—";
      kpiRecovery.textContent = "—";
      kpiUnclaimed.textContent = "—";
      kpiMatches.textContent = "—";
      zoneBarChart.data.datasets[0].data = [78, 96, 58, 39];
      statusDonutChart.data.datasets[0].data = [44, 34, 22];
    } else {
      // Sample dynamic numbers when filters are tested
      kpiTotal.textContent = "142";
      kpiRecovery.textContent = "68.3%";
      kpiUnclaimed.textContent = "45";
      kpiMatches.textContent = "19";
      zoneBarChart.data.datasets[0].data = [45, 52, 28, 17];
      statusDonutChart.data.datasets[0].data = [50, 30, 20];
    }

    zoneBarChart.update();
    statusDonutChart.update();
  }

  filterSelects.forEach((select) => {
    select.addEventListener("change", updateDashboardState);
  });
});
