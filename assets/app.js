// assets/app.js
document.addEventListener('DOMContentLoaded', () => {
  const dtPickers = document.querySelectorAll('input[type="datetime-local"]');
  dtPickers.forEach((el)=>{
    // Ensure min datetime is now
    const now = new Date();
    const pad = n => n.toString().padStart(2,'0');
    const local = `${now.getFullYear()}-${pad(now.getMonth()+1)}-${pad(now.getDate())}T${pad(now.getHours())}:${pad(now.getMinutes())}`;
    if (!el.value) el.value = local;
    el.min = local;
  });
});
