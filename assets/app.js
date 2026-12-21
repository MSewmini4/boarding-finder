// Hide success messages after 3 seconds
setTimeout(() => {
  document.querySelectorAll('.alert-success').forEach(a => a.remove());
}, 3000);