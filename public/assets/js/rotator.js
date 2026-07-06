(function () {
  const el = document.getElementById("rotateText");
  if (!el) return;

  const items = [
    "Set Text Performances",
    "Revision Workshops",
    "Drama Clinics",
    "Festival & Competition Prep",
    "Teacher Support Packages"
  ];

  let i = 0;
  el.textContent = items[i];

  setInterval(() => {
    i = (i + 1) % items.length;
    el.textContent = items[i];
  }, 2500);
})();