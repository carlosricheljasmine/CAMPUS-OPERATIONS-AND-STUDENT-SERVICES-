document.addEventListener("DOMContentLoaded", () => {
  const selects = document.querySelectorAll(".filter-box select");
  const valTotal = document.getElementById("val-total");
  const valRecovery = document.getElementById("val-recovery");
  const valUnclaimed = document.getElementById("val-unclaimed");
  const valMatches = document.getElementById("val-matches");

  const barLib = document.getElementById("bar-lib");
  const barCls = document.getElementById("bar-cls");
  const barCaf = document.getElementById("bar-caf");
  const barGym = document.getElementById("bar-gym");

  function syncFilters() {
    const isFiltered = Array.from(selects).some((s) => s.value !== "all");

    if (!isFiltered) {
      // Exact placeholder dashes and bar heights matching the picture
      valTotal.textContent = "—";
      valRecovery.textContent = "—";
      valUnclaimed.textContent = "—";
      valMatches.textContent = "—";
      barLib.style.height = "112px";
      barCls.style.height = "140px";
      barCaf.style.height = "84px";
      barGym.style.height = "56px";
    } else {
      valTotal.textContent = "128";
      valRecovery.textContent = "67.2%";
      valUnclaimed.textContent = "42";
      valMatches.textContent = "18";
      barLib.style.height = "95px";
      barCls.style.height = "124px";
      barCaf.style.height = "70px";
      barGym.style.height = "48px";
    }
  }

  selects.forEach((sel) => sel.addEventListener("change", syncFilters));
});
